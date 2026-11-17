/**
 * Galería de videos: funciones de lectura y actualización del DOM.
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
 * Muestra en el botón la acción disponible: "Pausar" mientras se reproduce, "Reanudar" si está detenido.
 *
 * @param {HTMLButtonElement} boton
 * @param {boolean} reproduciendo
 */
export function mostrarEstadoReproduccion(boton, reproduciendo) {
    boton.setAttribute('aria-label', reproduciendo ? 'Pausar' : 'Reanudar');

    const icono = boton.querySelector('.bi');
    icono.classList.toggle('bi-pause-fill', reproduciendo);
    icono.classList.toggle('bi-play-fill', !reproduciendo);
}
