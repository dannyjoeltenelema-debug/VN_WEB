@extends('layouts.publico')

@section('titulo', 'Sucursales')
@section('descripcion', 'Sedes de la Unidad Educativa Vida Nueva en Quito y Cojimíes: dirección, teléfonos y horarios de atención.')

@section('contenido')
    @include('publico.partials.cabecera-pagina', [
        'etiqueta' => 'Institucional',
        'titulo' => 'Dos sedes, una misma misión',
        'parrafo' => 'Estamos en Quito y en Cojimíes. Conoce la dirección y los datos de contacto de cada sede.',
    ])

    <section class="vn-seccion" aria-labelledby="titulo-sedes">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Sedes" titulo="Dónde encontrarnos" id="titulo-sedes" />

            @include('publico.partials.tarjetas-sucursales')
        </div>
    </section>

    <section class="vn-seccion vn-seccion--gris" aria-labelledby="titulo-fotos-sedes">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Instalaciones" titulo="Conoce nuestras sedes" id="titulo-fotos-sedes" />

            <div class="vn-rejilla vn-rejilla--amplia">
                @foreach (config('institucion.sucursales') as $sucursal)
                    <x-carrusel-fotos :seccion="'sucursal-'.$sucursal['clave']" variante="ancha" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
