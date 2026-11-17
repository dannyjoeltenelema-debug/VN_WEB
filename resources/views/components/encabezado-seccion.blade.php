{{--
    Encabezado de sección: etiqueta superior, título y párrafo opcional (slot).
    nivel: h2 (secciones) | h1 (encabezado de página, título serif).
    Slot "accion": enlace o botón alineado a la derecha.
    id: se aplica al título, para usarlo en aria-labelledby de la sección.
--}}
@props([
    'etiqueta' => null,
    'titulo',
    'id' => null,
    'nivel' => 'h2',
    'centrado' => false,
    'accion' => null,
])

@once
    @push('estilos')
        <link rel="stylesheet" href="{{ asset('css/componentes/encabezado-seccion.css') }}">
    @endpush
@endonce

<div {{ $attributes->class(['vn-encabezado', 'vn-encabezado--centrado' => $centrado]) }}>
    <div class="vn-encabezado__textos">
        @if ($etiqueta)
            <span class="vn-encabezado__etiqueta">{{ $etiqueta }}</span>
        @endif

        @if ($nivel === 'h1')
            <h1 @if ($id) id="{{ $id }}" @endif class="vn-encabezado__titulo vn-encabezado__titulo--pagina">{{ $titulo }}</h1>
        @else
            <h2 @if ($id) id="{{ $id }}" @endif class="vn-encabezado__titulo">{{ $titulo }}</h2>
        @endif

        @if ($slot->isNotEmpty())
            <p class="vn-encabezado__parrafo">{{ $slot }}</p>
        @endif
    </div>

    @if ($accion)
        <div class="vn-encabezado__accion">{{ $accion }}</div>
    @endif
</div>
