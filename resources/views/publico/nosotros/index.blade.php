@extends('layouts.publico')

@section('titulo', 'Nosotros')
@section('descripcion', 'Historia, misión, visión y valores de la Unidad Educativa Particular Técnica Cristiana Vida Nueva.')

@section('contenido')
    @include('publico.partials.cabecera-pagina', [
        'etiqueta' => 'Institucional',
        'titulo' => 'Nosotros',
        'parrafo' => '[Presentación breve de la institución: quiénes somos y a quién servimos]',
    ])

    <section class="vn-seccion" aria-labelledby="titulo-historia">
        <div class="vn-contenedor vn-dos-columnas">
            <x-carrusel-fotos seccion="nosotros" variante="ancha" />

            <div class="vn-dos-columnas__textos">
                <x-encabezado-seccion etiqueta="Nuestra historia" titulo="[Año de fundación] años formando líderes" id="titulo-historia" />
                <p class="vn-parrafo vn-marcador">[Reseña histórica de la institución: fundación, fundadores e hitos principales]</p>
                <p class="vn-parrafo vn-marcador">[Crecimiento: apertura del bachillerato técnico y de la sede Cojimíes]</p>
            </div>
        </div>
    </section>

    <section class="vn-seccion vn-seccion--gris" aria-labelledby="titulo-mision">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Identidad" titulo="Misión y visión" id="titulo-mision" />

            <div class="vn-rejilla vn-rejilla--amplia">
                <x-tarjeta titulo="Misión" icono="bullseye">
                    <p class="vn-marcador">[Texto oficial de la misión]</p>
                </x-tarjeta>

                <x-tarjeta titulo="Visión" icono="eye" tono="ocre">
                    <p class="vn-marcador">[Texto oficial de la visión]</p>
                </x-tarjeta>
            </div>
        </div>
    </section>

    <section class="vn-seccion" aria-labelledby="titulo-valores">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Nuestra propuesta" titulo="Tres pilares que guían nuestra formación" id="titulo-valores" />

            @include('publico.partials.pilares')
        </div>
    </section>
@endsection
