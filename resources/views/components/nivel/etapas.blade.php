{{-- Bloque C. Etapas del nivel: tarjetas compactas con nombre, grado y edad, y una frase. --}}
@props(['nivel'])

<section class="vn-seccion vn-seccion--gris" aria-labelledby="titulo-etapas">
    <div class="vn-contenedor vn-pila">
        <x-encabezado-seccion :etiqueta="$nivel['nombre']" titulo="Etapas" id="titulo-etapas" />

        <ul @class(['vn-rejilla', 'vn-rejilla--niveles' => count($nivel['etapas']) >= 4, 'vn-rejilla--amplia' => count($nivel['etapas']) < 4])>
            @foreach ($nivel['etapas'] as $etapa)
                <x-tarjeta elemento="li" :titulo="$etapa['nombre']" :etiqueta="$etapa['detalle']" compacta>
                    <p>{{ $etapa['texto'] }}</p>
                </x-tarjeta>
            @endforeach
        </ul>
    </div>
</section>
