<?php
/**
 * Plugin Name: Atardecer Deportivo — Estilos desde GitHub Pages
 * Description: Sincroniza el CSS público de Atardecer Pizarra y conserva la última versión válida.
 * Version: 1.0.0
 * Requires at least: 7.0
 * Requires PHP: 8.3
 * Update URI: false
 */

namespace Atardecer\Estilos;

defined( 'ABSPATH' ) || exit;

const SOURCE = 'https://jcanalyticscr.github.io/atardecer-deportivo-web/wordpress/theme/atardecer-pizarra/style.css';
const CACHE  = 'atardecer_estilos_css';
const EVENT  = 'atardecer_estilos_actualizar';
const LIMIT  = 524288;

// El CSS se imprime dentro del HTML. Mantener las rutas relativas a la hoja original.
function prepare_css( string $css ): string {
	$css = trim( $css );
	if ( strlen( $css ) > LIMIT || ! preg_match( '//u', $css )
		|| ! preg_match( '~^/\*\s*Theme Name:\s*Atardecer Pizarra\s*[\r\n]~', $css )
		|| ! str_contains( $css, ':root' ) || ! str_contains( $css, '.site-header' )
		|| ! str_contains( $css, '.site-footer' ) || ! str_ends_with( $css, '}' )
		|| substr_count( $css, '{' ) !== substr_count( $css, '}' )
		|| preg_match( '~[<\x00]|@import\b|javascript\s*:|expression\s*\(~i', $css ) ) {
		return '';
	}

	$valid = true;
	$result = preg_replace_callback(
		'~\burl\(\s*(?:"([^"]*)"|\'([^\']*)\'|([^()]*))\s*\)~i',
		static function ( $match ) use ( &$valid ) {
			$url = trim( $match[1] ?? $match[2] ?? $match[3] ?? '' );
			if ( preg_match( '~^(?:data:image/|https://|\#)~i', $url ) ) {
				return $match[0];
			}
			if ( '' === $url || preg_match( '~^(?:[a-z][a-z0-9+.-]*:|//)|["\\\\]~i', $url ) ) {
				$valid = false;
				return $match[0];
			}
			$base = str_starts_with( $url, '/' ) ? 'https://jcanalyticscr.github.io' : dirname( SOURCE ) . '/';
			return 'url("' . $base . $url . '")';
		},
		$css, -1, $count, PREG_UNMATCHED_AS_NULL
	);
	return $valid && $count === preg_match_all( '~\burl\(~i', $css ) ? ( $result ?? '' ) : '';
}

function refresh(): void {
	$response = wp_safe_remote_get( SOURCE, array(
		'timeout'             => 8,
		'redirection'         => 0,
		'limit_response_size' => LIMIT + 1,
		'headers'             => array( 'Accept' => 'text/css', 'Cache-Control' => 'no-cache' ),
	) );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response )
		|| ! preg_match( '~^text/css(?:;|$)~i', wp_remote_retrieve_header( $response, 'content-type' ) ) ) {
		return;
	}
	$body = wp_remote_retrieve_body( $response );
	if ( strlen( $body ) > LIMIT ) {
		return;
	}
	$css = prepare_css( $body );
	if ( '' !== $css && $css !== get_option( CACHE, '' ) ) {
		update_option( CACHE, $css, false );
	}
}

add_filter( 'cron_schedules', static function ( $schedules ) {
	$schedules['atardecer_15min'] = array( 'interval' => 900, 'display' => 'Cada 15 minutos' );
	return $schedules;
} );
add_action( EVENT, __NAMESPACE__ . '\refresh' );

function schedule(): void {
	if ( ! wp_next_scheduled( EVENT ) ) {
		wp_schedule_event( time() + 900, 'atardecer_15min', EVENT );
	}
}
register_activation_hook( __FILE__, static function () {
	schedule();
	refresh();
} );
register_deactivation_hook( __FILE__, static function () {
	wp_clear_scheduled_hook( EVENT );
	delete_option( CACHE );
} );

// Después del tema. Conservar dependencias, orden y CSS personalizado del sitio.
add_action( 'wp_enqueue_scripts', static function () {
	if ( is_admin() || is_feed() || 'atardecer-pizarra' !== get_stylesheet()
		|| ! wp_style_is( 'ad-style', 'enqueued' ) || wp_style_is( 'ad-style', 'done' ) ) {
		return;
	}
	schedule();
	$css = get_option( CACHE, '' );
	$style = wp_styles()->registered['ad-style'] ?? null;
	if ( ! $style || ! is_string( $css ) || '' === $css || str_contains( $css, '<' ) ) {
		return;
	}
	// Evitar que selectores de versiones anteriores sobrevivan por especificidad.
	$style->extra['after'] = array_merge( array( $css ), $style->extra['after'] ?? array() );
	$style->src = false;
}, 100 );
