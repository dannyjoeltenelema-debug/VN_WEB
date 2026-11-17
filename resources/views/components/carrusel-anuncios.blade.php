{{--
    Carrusel de anuncios vigentes (Bootstrap carousel, sin JavaScript propio).
    Recibe una colección; cada anuncio expone: titulo, imagen_url y enlace_url (opcional).
    Si la colección está vacía no se dibuja nada.
--}}
@props([
    'anuncios',
    'id' => 'carrusel-anuncios',
])

@if ($anuncios->isNotEmpty())
    @once
        @push('estilos')
            <link rel="stylesheet" href="{{ asset('css/componentes/carrusel-anuncios.css') }}">
        @endpush
    @endonce

    <div id="{{ $id }}" {{ $attributes->class(['vn-carrusel', 'carousel', 'slide']) }} data-bs-ride="carousel" aria-roledescription="carrusel" aria-label="Anuncios">
        <div class="carousel-inner">
            @foreach ($anuncios as $anuncio)
                <div @class(['carousel-item', 'active' => $loop->first]) aria-roledescription="diapositiva" aria-label="{{ $loop->iteration }} de {{ $loop->count }}">
                    @if ($anuncio->enlace_url)
                        <a href="{{ $anuncio->enlace_url }}">
                            <img src="{{ $anuncio->imagen_url }}" alt="{{ $anuncio->titulo }}" class="vn-carrusel__imagen">
                        </a>
                    @else
                        <img src="{{ $anuncio->imagen_url }}" alt="{{ $anuncio->titulo }}" class="vn-carrusel__imagen">
                    @endif
                </div>
            @endforeach
        </div>

        @if ($anuncios->count() > 1)
            <button type="button" class="carousel-control-prev vn-carrusel__flecha vn-carrusel__flecha--anterior" data-bs-target="#{{ $id }}" data-bs-slide="prev">
                <i class="bi bi-chevron-left" aria-hidden="true"></i>
                <span class="visually-hidden">Anuncio anterior</span>
            </button>
            <button type="button" class="carousel-control-next vn-carrusel__flecha vn-carrusel__flecha--siguiente" data-bs-target="#{{ $id }}" data-bs-slide="next">
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
                <span class="visually-hidden">Anuncio siguiente</span>
            </button>

            <div class="carousel-indicators vn-carrusel__puntos">
                @foreach ($anuncios as $anuncio)
                    <button type="button" data-bs-target="#{{ $id }}" data-bs-slide-to="{{ $loop->index }}" @class(['active' => $loop->first]) @if ($loop->first) aria-current="true" @endif aria-label="Ir al anuncio {{ $loop->iteration }}"></button>
                @endforeach
            </div>
        @endif
    </div>
@endif
