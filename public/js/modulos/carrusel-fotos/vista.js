/**
 * Carrusel de fotos: funciones de lectura y actualización del DOM.
 */

/**
 * Indica si el usuario pidió reducir el movimiento en su sistema.
 *
 * @returns {boolean}
 */
export function prefiereMovimientoReducido() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

/**
 * Muestra en el botón la acción disponible: "Pausar" mientras avanza, "Reanudar" si está detenido.
 *
 * @param {HTMLButtonElement} boton
 * @param {boolean} pausado
 */
export function mostrarEstadoPausa(boton, pausado) {
    boton.setAttribute('aria-label', pausado ? 'Reanudar' : 'Pausar');

    const icono = boton.querySelector('.bi');
    icono.classList.toggle('bi-pause-fill', !pausado);
    icono.classList.toggle('bi-play-fill', pausado);
}

/**
 * Indica si el foco llegó con el teclado (no con un clic del mouse).
 *
 * @param {Element} elemento
 * @returns {boolean}
 */
export function tieneFocoDeTeclado(elemento) {
    return elemento.matches(':focus-visible');
}
