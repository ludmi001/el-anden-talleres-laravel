const movimientoReducido = window.matchMedia('(prefers-reduced-motion: reduce)');

if (!movimientoReducido.matches && 'IntersectionObserver' in window) {
    const entrada = new IntersectionObserver((elementos, observador) => {
        elementos.forEach(({ target, isIntersecting }) => {
            if (isIntersecting) {
                target.classList.add('revelado');
                observador.unobserve(target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.contenido section, .contenido .taller, .contenido .experiencia, .contenido .gestion-tabla, .contenido .gestion-editor')
        .forEach((elemento) => entrada.observe(elemento));
}

const selectorFoto = document.querySelector('[data-foto-taller]');

if (selectorFoto) {
    const vista = document.querySelector('[data-vista-foto]');
    const original = vista.getAttribute('src');
    let temporal;

    selectorFoto.addEventListener('change', () => {
        if (temporal) {
            URL.revokeObjectURL(temporal);
        }

        const archivo = selectorFoto.files[0];
        temporal = archivo ? URL.createObjectURL(archivo) : null;
        const origen = temporal ?? original;

        if (origen) {
            vista.src = origen;
        } else {
            vista.removeAttribute('src');
        }

        vista.hidden = !origen;
    });
}
