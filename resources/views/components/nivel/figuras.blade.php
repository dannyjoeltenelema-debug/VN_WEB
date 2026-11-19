{{--
    Bloque D. Figuras profesionales: una tarjeta con carrusel por figura.
--}}
@props(['nivel'])

<section class="vn-seccion vn-seccion--gris" aria-labelledby="titulo-figuras">
    <div class="vn-contenedor vn-pila">
        <x-encabezado-seccion :etiqueta="$nivel['nombre']" titulo="Figuras profesionales" id="titulo-figuras" />

        <ul class="vn-rejilla vn-rejilla--niveles">
            @foreach ($nivel['figuras'] as $clave => $figura)
                <x-tarjeta elemento="li" :titulo="$figura['nombre']" compacta>
                    <x-slot:media>
                        <x-carrusel-fotos :seccion="$nivel['medios'].'.figuras.'.$clave" />
                    </x-slot:media>
                    <p>{{ $figura['texto'] }}</p>
                </x-tarjeta>
            @endforeach
        </ul>
    </div>
</section>
