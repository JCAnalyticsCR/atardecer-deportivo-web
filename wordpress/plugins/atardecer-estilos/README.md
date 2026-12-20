# Atardecer Estilos

El plugin sincroniza la hoja de estilos de GitHub Pages con el sitio público que usa el tema **Atardecer Pizarra**. Requiere WordPress 7.0 o superior, PHP 8.3 o superior, WP-Cron y salida HTTPS a `jcanalyticscr.github.io`.

## Instalación única para el propietario del sitio

1. Guardá una copia de seguridad. Si ya pegaste una copia de Escarlata en **CSS adicional**, guardala aparte y quitá solo ese bloque duplicado. Los estilos personalizados posteriores tienen prioridad.
2. [Descargá atardecer-estilos-1.0.0.zip](https://github.com/JCAnalyticsCR/atardecer-deportivo-web/releases/download/atardecer-estilos-v1.0.0/atardecer-estilos-1.0.0.zip). Usá el ZIP del plugin, no el código fuente completo del repositorio.
3. En WordPress, abrí **Plugins → Añadir plugin → Subir plugin**, elegí el ZIP, instalalo y activalo. Mantené activo el tema `atardecer-pizarra`.
4. Purgá la caché de página si existe. Abrí la portada en una ventana privada y comprobá la cabecera escarlata, el Baúl vino y el texto blanco de Anúnciese.

## Cambios posteriores

Editá únicamente [style.css en main](https://github.com/JCAnalyticsCR/atardecer-deportivo-web/blob/main/wordpress/theme/atardecer-pizarra/style.css) y publicá el cambio en GitHub. Comprobá el [resultado en Pages](https://jcanalyticscr.github.io/atardecer-deportivo-web/) y la [hoja publicada](https://jcanalyticscr.github.io/atardecer-deportivo-web/wordpress/theme/atardecer-pizarra/style.css). Quienes pueden publicar en esa rama pueden alterar la apariencia del sitio.

El plugin consulta la hoja al activarse y cada 15 minutos mediante WP-Cron. El tráfico y las cachés de Pages, del sitio o del CDN pueden demorar los cambios. Si hay caché de página, configurá su vencimiento o purgala después de la sincronización. La descarga no bloquea las visitas normales.

Solo se sincroniza CSS compatible con el HTML instalado. No se actualizan noticias, plantillas, PHP, JavaScript ni el administrador. Conservá la cabecera del tema y los selectores principales. El límite es 512 KiB. Evitá `@import`, HTML y rutas HTTP. Las rutas relativas parten del directorio de la hoja en Pages. Usá `assets/imagen.webp` para los recursos del tema. El sitio debe permitir estilos en línea.

## Respaldo y reversión

Si falla la descarga o la hoja no supera las comprobaciones básicas, se conserva la última copia aceptada. Sin copia, sigue el CSS del tema instalado. Para volver de inmediato al diseño instalado, desactivá el plugin y purgá la caché de página. Esto elimina la copia sincronizada y la tarea programada. Para revertir un cambio de diseño en ambos sitios, revertí el cambio de `style.css` en GitHub.
