const carrusel = document.querySelector('[data-carrusel]');

if (carrusel) {
    const fotos = Array.from(carrusel.querySelectorAll('.portada-foto'));
    const movimientoReducido = window.matchMedia('(prefers-reduced-motion: reduce)');
    let actual = 0;

    window.setInterval(() => {
        if (document.hidden || movimientoReducido.matches) {
            return;
        }

        fotos[actual].classList.remove('visible');
        fotos[actual].setAttribute('aria-hidden', 'true');
        actual = (actual + 1) % fotos.length;
        fotos[actual].classList.add('visible');
        fotos[actual].removeAttribute('aria-hidden');
    }, 5500);
}
