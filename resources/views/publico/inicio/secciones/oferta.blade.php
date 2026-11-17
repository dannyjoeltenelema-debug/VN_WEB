<section class="vn-seccion vn-seccion--gris" aria-labelledby="titulo-oferta">
    <div class="vn-contenedor vn-pila">
        <x-encabezado-seccion etiqueta="Oferta académica" titulo="Un camino completo de formación" id="titulo-oferta">
            <x-slot:accion>
                <x-boton :href="route('oferta-academica')" variante="contorno">Ver oferta completa</x-boton>
            </x-slot:accion>
        </x-encabezado-seccion>

        @include('publico.partials.tarjetas-niveles')
    </div>
</section>
