@extends('layouts.publico')

@section('titulo', 'Inicio')
@section('descripcion', 'Unidad Educativa Particular Técnica Cristiana Vida Nueva: educación inicial, básica y bachillerato técnico con valores cristianos en Quito y Cojimíes.')

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/paginas/inicio.css') }}">
@endpush

@section('contenido')
    @include('publico.inicio.secciones.hero')

    @if ($anuncios->isNotEmpty())
        <section class="vn-seccion vn-seccion--gris" aria-labelledby="titulo-anuncios">
            <div class="vn-contenedor vn-pila vn-pila--compacta">
                <x-encabezado-seccion etiqueta="Anuncios" titulo="Lo más reciente en Vida Nueva" id="titulo-anuncios">
                    <x-slot:accion>
                        <x-boton :href="route('anuncios')" variante="enlace" icono="arrow-right">Ver todos los anuncios</x-boton>
                    </x-slot:accion>
                </x-encabezado-seccion>

                <x-carrusel-anuncios :anuncios="$anuncios" />
            </div>
        </section>
    @endif

    @include('publico.inicio.secciones.pilares')
    @include('publico.inicio.secciones.oferta')
    @include('publico.inicio.secciones.admisiones')
    @include('publico.inicio.secciones.exploradores')
    @include('publico.inicio.secciones.sucursales')
@endsection
