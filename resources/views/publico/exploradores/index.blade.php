@extends('layouts.publico')

@section('titulo', 'Exploradores Vida Nueva')
@section('descripcion', 'Club Exploradores Vida Nueva: campamentos, excursiones y actividades al aire libre que fortalecen el liderazgo y la fe.')

@section('contenido')
    @include('publico.partials.cabecera-pagina', [
        'etiqueta' => 'Club interno',
        'titulo' => 'Exploradores Vida Nueva',
        'parrafo' => 'Un espacio donde nuestros estudiantes aprenden fuera del aula y crecen en liderazgo, compañerismo y fe.',
    ])

    <section class="vn-seccion vn-seccion--hueso-calido" aria-labelledby="titulo-club">
        <div class="vn-contenedor vn-dos-columnas">
            <x-carrusel-fotos seccion="exploradores" variante="ancha" />

            <div class="vn-dos-columnas__textos">
                <x-encabezado-seccion etiqueta="El club" titulo="Aprender explorando" id="titulo-club" />
                <p class="vn-parrafo vn-parrafo--grande">Campamentos, caminatas y actividades al aire libre que fortalecen el liderazgo, el compañerismo y la fe.</p>
                <p class="vn-parrafo vn-marcador">[Historia del club y a qué edades está dirigido]</p>

                @include('publico.partials.actividades-exploradores')
            </div>
        </div>
    </section>

    <section class="vn-seccion" aria-labelledby="titulo-actividades">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Actividades" titulo="Lo que hacemos en el club" id="titulo-actividades" />

            <div class="vn-rejilla vn-rejilla--pasos">
                <x-tarjeta titulo="Campamentos" icono="fire" compacta>
                    <p class="vn-marcador">[Descripción de los campamentos]</p>
                </x-tarjeta>
                <x-tarjeta titulo="Excursiones" icono="compass" tono="ocre" compacta>
                    <p class="vn-marcador">[Descripción de las excursiones]</p>
                </x-tarjeta>
                <x-tarjeta titulo="Liderazgo" icono="flag" compacta>
                    <p class="vn-marcador">[Cómo se forma el liderazgo]</p>
                </x-tarjeta>
                <x-tarjeta titulo="Servicio comunitario" icono="people" tono="ocre" compacta>
                    <p class="vn-marcador">[Proyectos de servicio]</p>
                </x-tarjeta>
            </div>
        </div>
    </section>

    <section class="vn-seccion vn-seccion--gris" aria-labelledby="titulo-unirse">
        <div class="vn-contenedor vn-dos-columnas">
            <div class="vn-dos-columnas__textos">
                <x-encabezado-seccion etiqueta="Participa" titulo="¿Cómo unirse al club?" id="titulo-unirse" />
                <p class="vn-parrafo vn-marcador">[Requisitos, horarios de reunión y responsable del club]</p>
            </div>

            <div class="vn-insignia vn-insignia--compacta">
                <img src="{{ asset('img/logo-exploradores.png') }}" alt="Insignia del Club Exploradores Vida Nueva" class="vn-insignia__imagen" width="256" height="256">
            </div>
        </div>
    </section>
@endsection
