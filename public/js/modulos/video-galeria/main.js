/**
 * Galería de videos: arranque.
 *
 * Para cada elemento [data-video-galeria]:
 * - reproduce el video solo mientras está visible en pantalla (IntersectionObserver) y lo pausa al salir;
 * - con prefers-reduced-motion no se reproduce solo: el usuario lo inicia con el botón;
 * - el botón [data-video-pausa] pausa o reanuda; la pausa manual se respeta aunque el video vuelva a verse.
 */
import { mostrarEstadoReproduccion, prefiereMovimientoReducido } from './vista.js';

const UMBRAL_VISIBLE = 0.5;

/**
 * @param {HTMLElement} contenedor
 * @param {IntersectionObserver|null} observador
 * @param {WeakMap<Element, object>} estados
 */
function iniciarVideo(contenedor, observador, estados) {
    const video = contenedor.querySelector('video');
    const boton = contenedor.querySelector('[data-video-pausa]');

    const estado = {
        video,
        visible: false,
        pausadoPorUsuario: prefiereMovimientoReducido(),
    };
    estados.set(contenedor, estado);

    video.addEventListener('play', () => mostrarEstadoReproduccion(boton, true));
    video.addEventListener('pause', () => mostrarEstadoReproduccion(boton, false));

    boton.addEventListener('click', () => {
        estado.pausadoPorUsuario = !video.paused;

        if (video.paused) {
            reproducir(video);
        } else {
            video.pause();
        }
    });

    mostrarEstadoReproduccion(boton, false);

    if (observador) {
        observador.observe(contenedor);
    }
}

/**
 * play() devuelve una promesa que se rechaza si el navegador bloquea la reproducción;
 * en ese caso el video queda en pausa y el botón sigue en "Reanudar".
 *
 * @param {HTMLVideoElement} video
 */
function reproducir(video) {
    video.play().catch(() => {});
}

function iniciarGaleriaDeVideos() {
    const contenedores = document.querySelectorAll('[data-video-galeria]');
    const estados = new WeakMap();

    const observador = 'IntersectionObserver' in window
        ? new IntersectionObserver((entradas) => {
            entradas.forEach((entrada) => {
                const estado = estados.get(entrada.target);
                estado.visible = entrada.isIntersecting;

                if (estado.visible && !estado.pausadoPorUsuario) {
                    reproducir(estado.video);
                } else if (!estado.visible) {
                    estado.video.pause();
                }
            });
        }, { threshold: UMBRAL_VISIBLE })
        : null;

    contenedores.forEach((contenedor) => iniciarVideo(contenedor, observador, estados));
}

iniciarGaleriaDeVideos();
