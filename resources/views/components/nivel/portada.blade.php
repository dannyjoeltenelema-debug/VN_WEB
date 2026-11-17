{{-- Bloque A. Portada del nivel: edad, título serif, frase y bajada; a la derecha, carrusel de fotos grande. --}}
@props(['nivel'])

<section class="vn-seccion vn-seccion--hueso vn-nivel-portada" aria-labelledby="titulo-nivel">
    <div class="vn-contenedor vn-dos-columnas">
        <div class="vn-dos-columnas__textos vn-nivel-portada__textos">
            <span class="vn-chip vn-chip--verde vn-chip--compacto vn-nivel-portada__edad">
                {{ $nivel['edad'] }}
                @if ($nivel['grados'])
                    · {{ $nivel['grados'] }}
                @endif
            </span>
            <h1 id="titulo-nivel" class="vn-nivel-portada__titulo">{{ $nivel['nombre'] }}</h1>
            <p class="vn-nivel-portada__frase">{{ $nivel['frase'] }}</p>
            <p class="vn-parrafo">{{ $nivel['bajada'] }}</p>
        </div>

        <x-carrusel-fotos :seccion="$nivel['medios'].'.portada'" variante="hero" />
    </div>
</section>
