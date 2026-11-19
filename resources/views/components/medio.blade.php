{{--
    Un elemento de galería: foto, video corto o marcador si aún no hay medio real.
    medio: elemento de config/fotos.php (o null). Foto: archivo, alt, ancho, alto, encuadre.
           Video: tipo "video", archivo (en public/videos), descripcion, ancho, alto y poster opcional
           (en public/img/fotos; sin poster se muestra el primer cuadro del video).
    marcador: texto que se muestra cuando no hay medio ("Foto: Maternal – galería", "Video: Maternal").
    marcadorVideo: true si el espacio está pensado para un video (cambia el ícono del marcador).
    grande: elemento principal del mosaico de galería.
    La reproducción de los videos la controla public/js/modulos/video-galeria/main.js.
--}}
@props([
    'medio' => null,
    'marcador',
    'marcadorVideo' => false,
    'grande' => false,
])

@once
    @push('estilos')
        <link rel="stylesheet" href="{{ asset('css/componentes/medio.css') }}">
    @endpush
@endonce

@if ($medio && ($medio['tipo'] ?? 'foto') === 'video')
    @once
        @push('scripts')
            <script type="module" src="{{ asset('js/modulos/video-galeria/main.js') }}"></script>
        @endpush
    @endonce

    <figure {{ $attributes->class(['vn-medio', 'vn-medio--grande' => $grande, 'vn-medio--video']) }} data-video-galeria>
        <video
            class="vn-medio__contenido" width="{{ $medio['ancho'] }}" height="{{ $medio['alto'] }}" aria-label="{{ $medio['descripcion'] }}" muted loop playsinline
            @isset($medio['poster'])
                poster="{{ asset('img/fotos/'.$medio['poster']) }}" preload="none"
            @else
                preload="metadata"
            @endisset
        >
            <source src="{{ asset('videos/'.$medio['archivo']) }}" type="video/mp4">
        </video>
        <button type="button" class="vn-medio__pausa" data-video-pausa aria-label="Reanudar">
            <i class="bi bi-play-fill" aria-hidden="true"></i>
        </button>
    </figure>
@elseif ($medio)
    <figure {{ $attributes->class(['vn-medio', 'vn-medio--grande' => $grande]) }}>
        <img src="{{ asset('img/fotos/'.$medio['archivo']) }}" alt="{{ $medio['alt'] }}" width="{{ $medio['ancho'] }}" height="{{ $medio['alto'] }}" @class(['vn-medio__contenido', 'vn-medio__contenido--'.($medio['encuadre'] ?? 'centro')]) loading="lazy" decoding="async">
    </figure>
@else
    <figure {{ $attributes->class(['vn-medio', 'vn-medio--grande' => $grande, 'vn-medio--marcador']) }} role="img" aria-label="Espacio reservado. {{ $marcador }}">
        <i @class(['bi', 'bi-camera-video' => $marcadorVideo, 'bi-image' => ! $marcadorVideo]) aria-hidden="true"></i>
        <span>{{ $marcador }}</span>
    </figure>
@endif
