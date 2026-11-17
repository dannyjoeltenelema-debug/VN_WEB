@extends('layouts.publico')

@section('titulo', 'Admisiones')
@section('descripcion', 'Proceso de admisión de la Unidad Educativa Vida Nueva: pasos, requisitos y fechas.')

@section('contenido')
    @include('publico.partials.cabecera-pagina', [
        'etiqueta' => 'Admisiones',
        'titulo' => 'Así es el proceso de admisión',
        'parrafo' => '[Pasos de ejemplo: confirmar con Secretaría]',
    ])

    <section class="vn-seccion" aria-labelledby="titulo-pasos">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Paso a paso" titulo="Cuatro pasos para formar parte de Vida Nueva" id="titulo-pasos" />

            @include('publico.partials.pasos-admision')
        </div>
    </section>

    <section class="vn-seccion vn-seccion--gris" aria-labelledby="titulo-requisitos">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Requisitos" titulo="Documentos y fechas" id="titulo-requisitos" />

            <div class="vn-rejilla vn-rejilla--amplia">
                <x-tarjeta titulo="Requisitos" icono="file-earmark-text">
                    <ul class="vn-datos">
                        <li><i class="bi bi-check2" aria-hidden="true"></i> <span class="vn-marcador">[Requisito 1]</span></li>
                        <li><i class="bi bi-check2" aria-hidden="true"></i> <span class="vn-marcador">[Requisito 2]</span></li>
                        <li><i class="bi bi-check2" aria-hidden="true"></i> <span class="vn-marcador">[Requisito 3]</span></li>
                    </ul>
                </x-tarjeta>

                <x-tarjeta titulo="Fechas importantes" icono="calendar-event" tono="ocre">
                    <p class="vn-marcador">[Periodo de inscripciones, entrevistas y matrículas]</p>
                </x-tarjeta>
            </div>

            <p class="vn-parrafo">¿Tienes preguntas sobre el proceso? <a href="{{ route('contacto') }}">Comunícate con nosotros</a>.</p>
        </div>
    </section>
@endsection
