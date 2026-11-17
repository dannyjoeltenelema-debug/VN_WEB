{{--
    Bloque E. Galería en mosaico: 1 elemento grande y 4 pequeños (2 columnas en celular).
    Cada elemento es foto o video (config/fotos.php → niveles.{nivel}.galeria); sin medio, muestra un marcador.
    El primer espacio está pensado para un video.
--}}
@props([
    'nivel',
    'gris' => false,
])

<section @class(['vn-seccion', 'vn-seccion--gris' => $gris]) aria-labelledby="titulo-galeria">
    <div class="vn-contenedor vn-pila">
        <x-encabezado-seccion :etiqueta="$nivel['nombre']" titulo="Galería" id="titulo-galeria" />

        <div class="vn-nivel-galeria">
            @foreach (range(0, 4) as $posicion)
                <x-medio
                    :medio="config('fotos.'.$nivel['medios'].'.galeria.fotos.'.$posicion)"
                    :marcador="$loop->first ? 'Video: '.$nivel['nombre'] : 'Foto: '.$nivel['nombre'].' – galería'"
                    :marcador-video="$loop->first"
                    :grande="$loop->first" />
            @endforeach
        </div>
    </div>
</section>
