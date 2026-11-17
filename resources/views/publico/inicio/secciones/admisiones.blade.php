<section class="vn-seccion" aria-labelledby="titulo-admisiones">
    <div class="vn-contenedor vn-pila">
        <x-encabezado-seccion etiqueta="Admisiones" titulo="Así es el proceso de admisión" id="titulo-admisiones">
            [Pasos de ejemplo: confirmar con Secretaría]
        </x-encabezado-seccion>

        @include('publico.partials.pasos-admision')

        <div>
            <x-boton :href="route('admisiones')" variante="contorno">Ver proceso completo y requisitos</x-boton>
        </div>
    </div>
</section>
