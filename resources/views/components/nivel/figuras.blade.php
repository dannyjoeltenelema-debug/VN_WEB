{{--
    Bloque D. Figuras profesionales: una tarjeta con carrusel por figura
    y, debajo, el bloque destacado de Producción (texto + carrusel).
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

        @if ($nivel['produccion'])
            <div class="vn-nivel-produccion vn-dos-columnas">
                <div class="vn-dos-columnas__textos">
                    <x-encabezado-seccion :etiqueta="$nivel['nombre']" :titulo="$nivel['produccion']['titulo']" />
                    <p class="vn-parrafo vn-parrafo--grande">{{ $nivel['produccion']['texto'] }}</p>
                </div>

                <x-carrusel-fotos :seccion="$nivel['medios'].'.produccion'" variante="ancha" />
            </div>
        @endif
    </div>
</section>
