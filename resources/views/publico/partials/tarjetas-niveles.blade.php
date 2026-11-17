{{-- Tarjetas de los niveles educativos (Inicio y Oferta académica). Contenido: config/oferta_academica.php --}}
<div class="vn-rejilla vn-rejilla--niveles">
    @foreach (config('oferta_academica.niveles') as $clave => $nivel)
        <x-tarjeta :titulo="$nivel['nombre']" :etiqueta="$nivel['edad']" compacta>
            <x-slot:media>
                <x-carrusel-fotos :seccion="$nivel['medios'].'.portada'" />
            </x-slot:media>
            <p>{{ $nivel['resumen'] }}</p>
            <x-slot:pie>
                <x-boton :href="route('oferta-academica.nivel', $clave)" variante="enlace-ocre" icono="arrow-right" :aria-label="'Conocer más sobre '.$nivel['nombre']">Conocer más</x-boton>
            </x-slot:pie>
        </x-tarjeta>
    @endforeach
</div>
