{{--
    Botón en forma de píldora. Con "href" se dibuja como enlace; sin él, como <button>.
    variante: primario (ocre) | secundario (verde) | contorno | suave (beige) | enlace | enlace-ocre
    tamano: normal | grande | compacto
    icono: Bootstrap Icons sin el prefijo "bi-"; va después del texto, o antes con iconoAlInicio.
--}}
@props([
    'href' => null,
    'variante' => 'primario',
    'tamano' => 'normal',
    'icono' => null,
    'iconoAlInicio' => false,
    'tipo' => 'button',
])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['vn-boton', 'vn-boton--'.$variante, 'vn-boton--'.$tamano => $tamano !== 'normal']) }}>
        @if ($icono && $iconoAlInicio)
            <i class="bi bi-{{ $icono }}" aria-hidden="true"></i>
        @endif
        {{ $slot }}
        @if ($icono && ! $iconoAlInicio)
            <i class="bi bi-{{ $icono }}" aria-hidden="true"></i>
        @endif
    </a>
@else
    <button type="{{ $tipo }}" {{ $attributes->class(['vn-boton', 'vn-boton--'.$variante, 'vn-boton--'.$tamano => $tamano !== 'normal']) }}>
        @if ($icono && $iconoAlInicio)
            <i class="bi bi-{{ $icono }}" aria-hidden="true"></i>
        @endif
        {{ $slot }}
        @if ($icono && ! $iconoAlInicio)
            <i class="bi bi-{{ $icono }}" aria-hidden="true"></i>
        @endif
    </button>
@endif
