{{-- Bloque G. Cierre: enlace al proceso de admisión y botones a los otros niveles. --}}
@props(['otrosNiveles'])

<section class="vn-seccion vn-seccion--hueso" aria-labelledby="titulo-otros-niveles">
    <div class="vn-contenedor vn-nivel-cierre">
        <x-boton :href="route('inicio').'#admisiones'" variante="enlace-ocre" icono="arrow-right">Ver proceso de admisión</x-boton>

        <nav class="vn-nivel-cierre__niveles" aria-labelledby="titulo-otros-niveles">
            <h2 id="titulo-otros-niveles" class="vn-nivel-cierre__titulo">Conoce otros niveles</h2>
            <ul class="vn-chips">
                @foreach ($otrosNiveles as $clave => $otro)
                    <li><x-boton :href="route('oferta-academica.nivel', $clave)" variante="contorno">{{ $otro['nombre'] }}</x-boton></li>
                @endforeach
            </ul>
        </nav>
    </div>
</section>
