<section class="vn-seccion vn-seccion--hueso-calido" aria-labelledby="titulo-exploradores">
    <div class="vn-contenedor vn-dos-columnas">
        <x-carrusel-fotos seccion="exploradores" variante="ancha" />

        <div class="vn-dos-columnas__textos">
            <x-encabezado-seccion etiqueta="Club interno" titulo="Exploradores Vida Nueva" id="titulo-exploradores" />

            <p class="vn-parrafo vn-parrafo--grande">Un espacio donde nuestros estudiantes aprenden fuera del aula: campamentos, caminatas y actividades al aire libre que fortalecen el liderazgo, el compañerismo y la fe.</p>

            @include('publico.partials.actividades-exploradores')

            <div>
                <x-boton :href="route('exploradores')" variante="secundario">Conocer el club</x-boton>
            </div>
        </div>
    </div>
</section>
