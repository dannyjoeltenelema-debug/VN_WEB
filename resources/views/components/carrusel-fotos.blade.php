{{--
    Carrusel automático de fotos (Bootstrap carousel con desvanecido, sin flechas).
    Las fotos se definen en config/fotos.php por sección (admite secciones anidadas: seccion="niveles.maternal.portada");
    si no hay, muestra 3 diapositivas de marcador. Solo admite fotos: los videos van en la galería (<x-medio>).
    El avance, el desfase, la pausa y el movimiento reducido los controla
    public/js/modulos/carrusel-fotos/main.js a partir de los atributos data-*.
    variante: hero | tarjeta | ancha
--}}
@props([
    'seccion',
    'variante' => 'tarjeta',
    'intervalo' => 5000,
])

@once
    @push('estilos')
        <link rel="stylesheet" href="{{ asset('css/componentes/carrusel-fotos.css') }}">
    @endpush
    @push('scripts')
        <script type="module" src="{{ asset('js/modulos/carrusel-fotos/main.js') }}"></script>
    @endpush
@endonce

<div id="carrusel-fotos-{{ str_replace('.', '-', $seccion) }}"
    {{ $attributes->class(['vn-carrusel-fotos', 'vn-carrusel-fotos--'.$variante, 'carousel', 'slide', 'carousel-fade']) }}
    role="region"
    aria-roledescription="carrusel"
    aria-label="Fotos: {{ config("fotos.$seccion.nombre") }}"
    @if (count(config("fotos.$seccion.fotos")) !== 1) data-carrusel-fotos data-intervalo="{{ $intervalo }}" @endif>
    <div class="carousel-inner">
        @forelse (config("fotos.$seccion.fotos") as $foto)
            <div @class(['carousel-item', 'active' => $loop->first]) aria-roledescription="diapositiva" aria-label="{{ $loop->iteration }} de {{ $loop->count }}">
                <img src="{{ asset('img/fotos/'.$foto['archivo']) }}" alt="{{ $foto['alt'] }}" width="{{ $foto['ancho'] }}" height="{{ $foto['alto'] }}" @class(['vn-carrusel-fotos__imagen', 'vn-carrusel-fotos__imagen--'.($foto['encuadre'] ?? 'centro')]) @unless ($loop->first) loading="lazy" @endunless decoding="async">
            </div>
        @empty
            @foreach (range(1, 3) as $numero)
                <div @class(['carousel-item', 'active' => $loop->first]) aria-roledescription="diapositiva" aria-label="{{ $numero }} de 3">
                    <div class="vn-foto" role="img" aria-label="Espacio para fotografía: {{ config("fotos.$seccion.nombre") }} {{ $numero }} de 3">
                        <i class="bi bi-image" aria-hidden="true"></i>
                        <span>Foto: {{ config("fotos.$seccion.nombre") }} {{ $numero }}/3</span>
                    </div>
                </div>
            @endforeach
        @endforelse
    </div>

    @if (count(config("fotos.$seccion.fotos")) !== 1)
        <div class="carousel-indicators vn-carrusel-fotos__puntos">
            @foreach (range(1, count(config("fotos.$seccion.fotos")) ?: 3) as $numero)
                <button type="button" data-bs-target="#carrusel-fotos-{{ str_replace('.', '-', $seccion) }}" data-bs-slide-to="{{ $loop->index }}" @class(['active' => $loop->first]) @if ($loop->first) aria-current="true" @endif aria-label="Ir a la foto {{ $numero }}"></button>
            @endforeach
        </div>

        <button type="button" class="vn-carrusel-fotos__pausa" data-carrusel-pausa aria-label="Pausar">
            <i class="bi bi-pause-fill" aria-hidden="true"></i>
        </button>
    @endif
</div>
