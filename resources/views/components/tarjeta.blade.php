{{--
    Tarjeta: radio 20 px, borde de 1 px, sin sombra.
    Opcionales: icono (Bootstrap Icons) con tono verde|ocre, numero de paso, insignia (texto a la derecha del título),
    etiqueta (texto pequeño sobre el título, p. ej. la edad de un nivel).
    Slots: media (foto arriba, sin margen) y pie (enlace o botón al final).
    elemento: article | li (para listas de pasos).
--}}
@props([
    'titulo',
    'icono' => null,
    'tono' => 'verde',
    'numero' => null,
    'insignia' => null,
    'insigniaTono' => 'verde',
    'etiqueta' => null,
    'nivelTitulo' => 'h3',
    'compacta' => false,
    'elemento' => 'article',
    'media' => null,
    'pie' => null,
])

@once
    @push('estilos')
        <link rel="stylesheet" href="{{ asset('css/componentes/tarjeta.css') }}">
    @endpush
@endonce

<{{ $elemento }} {{ $attributes->class(['vn-tarjeta', 'vn-tarjeta--compacta' => $compacta]) }}>
    @if ($media)
        {{ $media }}
    @endif

    <div class="vn-tarjeta__cuerpo">
        @if ($icono)
            <span @class(['vn-tarjeta__icono', 'vn-tarjeta__icono--ocre' => $tono === 'ocre'])>
                <i class="bi bi-{{ $icono }}" aria-hidden="true"></i>
            </span>
        @endif

        @if ($numero)
            <span @class(['vn-tarjeta__numero', 'vn-tarjeta__numero--ocre' => $tono === 'ocre']) aria-hidden="true">{{ $numero }}</span>
        @endif

        @if ($etiqueta)
            <span class="vn-chip vn-chip--verde vn-chip--compacto vn-tarjeta__etiqueta">{{ $etiqueta }}</span>
        @endif

        <div class="vn-tarjeta__cabecera">
            <{{ $nivelTitulo }} class="vn-tarjeta__titulo">
                @if ($numero)
                    <span class="visually-hidden">Paso {{ $numero }}:</span>
                @endif
                {{ $titulo }}
            </{{ $nivelTitulo }}>

            @if ($insignia)
                <span @class(['vn-chip', 'vn-chip--compacto', 'vn-chip--verde' => $insigniaTono === 'verde', 'vn-chip--gris' => $insigniaTono === 'gris'])>{{ $insignia }}</span>
            @endif
        </div>

        @if ($slot->isNotEmpty())
            <div class="vn-tarjeta__texto">{{ $slot }}</div>
        @endif

        @if ($pie)
            <div class="vn-tarjeta__pie">{{ $pie }}</div>
        @endif
    </div>
</{{ $elemento }}>
