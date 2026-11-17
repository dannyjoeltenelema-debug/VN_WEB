@extends('layouts.publico')

@section('titulo', 'Contacto')
@section('descripcion', 'Teléfonos, correo y redes sociales de la Unidad Educativa Vida Nueva en Quito y Cojimíes.')

@section('contenido')
    @include('publico.partials.cabecera-pagina', [
        'etiqueta' => 'Contacto',
        'titulo' => 'Estamos para ayudarte',
        'parrafo' => 'Comunícate con la sede más cercana o escríbenos a nuestro correo institucional.',
    ])

    <section class="vn-seccion" aria-labelledby="titulo-sedes-contacto">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Sedes" titulo="Teléfonos y direcciones" id="titulo-sedes-contacto" />

            @include('publico.partials.tarjetas-sucursales')
        </div>
    </section>

    <section class="vn-seccion vn-seccion--gris" aria-labelledby="titulo-canales">
        <div class="vn-contenedor vn-pila">
            <x-encabezado-seccion etiqueta="Otros canales" titulo="Correo y redes sociales" id="titulo-canales" />

            <div class="vn-rejilla vn-rejilla--amplia">
                <x-tarjeta titulo="Correo institucional" icono="envelope">
                    <p>{{ config('institucion.correo') }}</p>
                </x-tarjeta>

                <x-tarjeta titulo="Redes sociales" icono="chat-heart" tono="ocre">
                    <ul class="vn-datos">
                        @foreach (config('institucion.redes') as $red)
                            <li>
                                <i class="bi bi-{{ $red['icono'] }}" aria-hidden="true"></i>
                                @if ($red['url'])
                                    <a href="{{ $red['url'] }}" target="_blank" rel="noopener noreferrer">{{ $red['nombre'] }}</a>
                                @else
                                    <span>{{ $red['nombre'] }} <span class="vn-marcador">[enlace pendiente]</span></span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </x-tarjeta>
            </div>
        </div>
    </section>
@endsection
