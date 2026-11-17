/**
 * Carrusel de fotos: arranque.
 *
 * Inicializa cada elemento con [data-carrusel-fotos] usando el Carousel de Bootstrap:
 * - avanza cada data-intervalo milisegundos;
 * - cada carrusel de la página empieza con un desfase distinto para que no cambien a la vez;
 * - se pausa al pasar el mouse o al recibir foco con el teclado;
 * - el botón [data-carrusel-pausa] detiene o reanuda el avance;
 * - con prefers-reduced-motion no avanza solo (el botón queda en "Reanudar").
 */
import { mostrarEstadoPausa, prefiereMovimientoReducido, tieneFocoDeTeclado } from './vista.js';

const INTERVALO_PREDETERMINADO = 5000;

/**
 * @param {HTMLElement} elemento
 * @param {number} desfase Milisegundos de espera antes de empezar a avanzar.
 */
function iniciarCarrusel(elemento, desfase) {
    const intervalo = Number(elemento.dataset.intervalo) || INTERVALO_PREDETERMINADO;
    const carrusel = window.bootstrap.Carousel.getOrCreateInstance(elemento, {
        interval: intervalo,
        ride: false,
        pause: false,
    });
    const boton = elemento.querySelector('[data-carrusel-pausa]');

    const estado = {
        iniciado: false,
        pausadoPorUsuario: prefiereMovimientoReducido(),
        mouseEncima: false,
        focoDentro: false,
    };

    const actualizar = () => {
        const detenido = !estado.iniciado || estado.pausadoPorUsuario || estado.mouseEncima || estado.focoDentro;

        if (detenido) {
            carrusel.pause();
        } else {
            carrusel.cycle();
        }
    };

    mostrarEstadoPausa(boton, estado.pausadoPorUsuario);

    boton.addEventListener('click', () => {
        estado.pausadoPorUsuario = !estado.pausadoPorUsuario;

        // Reanudar es una petición explícita: tiene prioridad sobre la pausa por mouse o foco.
        if (!estado.pausadoPorUsuario) {
            estado.mouseEncima = false;
            estado.focoDentro = false;
        }

        mostrarEstadoPausa(boton, estado.pausadoPorUsuario);
        actualizar();
    });

    elemento.addEventListener('mouseenter', () => {
        estado.mouseEncima = true;
        actualizar();
    });

    elemento.addEventListener('mouseleave', () => {
        estado.mouseEncima = false;
        actualizar();
    });

    elemento.addEventListener('focusin', (evento) => {
        if (tieneFocoDeTeclado(evento.target)) {
            estado.focoDentro = true;
            actualizar();
        }
    });

    elemento.addEventListener('focusout', (evento) => {
        if (!elemento.contains(evento.relatedTarget)) {
            estado.focoDentro = false;
            actualizar();
        }
    });

    window.setTimeout(() => {
        estado.iniciado = true;
        actualizar();
    }, desfase);
}

function iniciarCarruselesDeFotos() {
    if (!window.bootstrap) {
        return;
    }

    const carruseles = [...document.querySelectorAll('[data-carrusel-fotos]')];

    carruseles.forEach((elemento, posicion) => {
        const intervalo = Number(elemento.dataset.intervalo) || INTERVALO_PREDETERMINADO;
        const desfase = Math.round((posicion * intervalo) / carruseles.length);

        iniciarCarrusel(elemento, desfase);
    });
}

iniciarCarruselesDeFotos();
