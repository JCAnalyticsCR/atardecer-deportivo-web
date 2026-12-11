// Abre y cierra el menú móvil y el buscador.
document.querySelectorAll('[data-toggle]').forEach((btn) => {
	const target = document.getElementById(btn.dataset.toggle);
	if (!target) return;
	btn.addEventListener('click', () => {
		const open = target.classList.toggle('is-open');
		btn.setAttribute('aria-expanded', String(open));
		if (open) target.querySelector('input')?.focus();
	});
});

// Cinta de patrocinadores: las imágenes fuera de la vista horizontal no se cargarían a tiempo con el
// lazy-load nativo (quedan recortadas), así que se piden todas juntas cuando la sección se acerca.
const cinta = document.querySelector('.sponsors__marquee');
if (cinta && 'IntersectionObserver' in window) {
	const io = new IntersectionObserver((entries) => {
		if (!entries[0].isIntersecting) return;
		cinta.querySelectorAll('img[loading="lazy"]').forEach((img) => { img.loading = 'eager'; });
		io.disconnect();
	}, { rootMargin: '50%' });
	io.observe(cinta);
}

// Modo navideño: copos también en los bloques oscuros, siempre detrás del texto y nunca sobre las fotos.
// Cada capa se anima solo mientras se ve; con "reducir movimiento" el CSS la deja quieta.
if (document.body.classList.contains('is-navidad')) {
	const capas = [...document.querySelectorAll('.site-header > .nieve')];
	const oscuros = '.section--dark, .section--dark .card__body, .hero__box, .opinion, .cta, .site-footer, .archive-head, .baul';
	const sola = '.card__body, .hero__box, .opinion';
	document.querySelectorAll(oscuros).forEach((el) => {
		const capa = document.createElement('div');
		capa.className = 'nieve' + (el.matches(sola) ? ' nieve--sola' : '');
		capa.setAttribute('aria-hidden', 'true');
		if (getComputedStyle(el).position === 'static') el.style.position = 'relative';
		el.style.isolation = 'isolate';
		el.prepend(capa);
		capas.push(capa);
	});
	if ('IntersectionObserver' in window) {
		const io = new IntersectionObserver((entries) => {
			entries.forEach((e) => e.target.classList.toggle('is-on', e.isIntersecting));
		});
		capas.forEach((c) => io.observe(c));
	} else {
		capas.forEach((c) => c.classList.add('is-on'));
	}
}
