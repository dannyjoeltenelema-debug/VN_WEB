{{--
    Botón en forma de píldora. Con "href" se dibuja como enlace; sin él, como <button>.
    variante: primario (ocre) | secundario (verde) | contorno | suave (beige) | enlace | enlace-ocre
    tamano: normal | grande | compacto
--}}
@props([
    'href' => null,
    'variante' => 'primario',
    'tamano' => 'normal',
    'icono' => null,
    'tipo' => 'button',
])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['vn-boton', 'vn-boton--'.$variante, 'vn-boton--'.$tamano => $tamano !== 'normal']) }}>
        {{ $slot }}
        @if ($icono)
            <i class="bi bi-{{ $icono }}" aria-hidden="true"></i>
        @endif
    </a>
@else
    <button type="{{ $tipo }}" {{ $attributes->class(['vn-boton', 'vn-boton--'.$variante, 'vn-boton--'.$tamano => $tamano !== 'normal']) }}>
        {{ $slot }}
        @if ($icono)
            <i class="bi bi-{{ $icono }}" aria-hidden="true"></i>
        @endif
    </button>
@endif
