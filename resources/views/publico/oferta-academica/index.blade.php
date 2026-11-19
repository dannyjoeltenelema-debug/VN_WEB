@extends('layouts.publico')

@section('titulo', 'Oferta académica')
@section('descripcion', 'Maternal, Educación Inicial, Educación General Básica y Bachillerato Técnico en la Unidad Educativa Vida Nueva.')

@section('contenido')
    @include('publico.partials.cabecera-pagina', [
        'etiqueta' => 'Oferta académica',
        'titulo' => 'Un camino completo de formación',
        'parrafo' => 'Acompañamos a cada estudiante desde sus primeros años hasta el bachillerato técnico.',
    ])

    <section class="vn-seccion" aria-labelledby="titulo-niveles">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Niveles" titulo="Elige un nivel para conocerlo" id="titulo-niveles" />

            @include('publico.partials.tarjetas-niveles')

            <div>
                <x-boton :href="route('inicio').'#admisiones'" variante="contorno" icono="arrow-right">Ver proceso de admisión</x-boton>
            </div>
        </div>
    </section>
@endsection
