<section class="vn-seccion vn-seccion--hueso vn-hero">
    <div class="vn-contenedor vn-hero__contenido">
        <div class="vn-hero__textos">
            <span class="vn-chip vn-chip--verde vn-hero__etiqueta">
                <i class="bi bi-mortarboard" aria-hidden="true"></i>
                Educación técnica con valores cristianos
            </span>

            <h1 class="vn-hero__titulo">Formando líderes con <span class="vn-hero__resaltado">excelencia académica</span> y valores sólidos</h1>

            <p class="vn-parrafo vn-parrafo--grande vn-hero__parrafo">Acompañamos a cada estudiante desde sus primeros años hasta el bachillerato técnico, con una formación que une conocimiento, tecnología y fe.</p>

            <div class="vn-hero__botones">
                <x-boton :href="route('citas.agendar')" tamano="grande" icono="arrow-right">Agendar una cita</x-boton>
                <x-boton :href="route('oferta-academica')" variante="suave" tamano="grande">Ver oferta académica</x-boton>
            </div>

            <dl class="vn-hero__cifras">
                @foreach (config('institucion.cifras') as $cifra)
                    <div class="vn-hero__cifra">
                        <dt class="vn-hero__cifra-texto">{{ $cifra['texto'] }}</dt>
                        <dd class="vn-hero__cifra-valor">{{ $cifra['valor'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="vn-hero__visual">
            <x-carrusel-fotos seccion="hero" variante="hero" />

            <div class="vn-hero__flotante vn-hero__flotante--arriba">
                <span class="vn-hero__flotante-icono vn-hero__flotante-icono--ocre">
                    <i class="bi bi-display" aria-hidden="true"></i>
                </span>
                <span class="vn-hero__flotante-textos">
                    <span class="vn-hero__flotante-etiqueta">Bachillerato técnico</span>
                    <strong class="vn-hero__flotante-titulo">Preparados para el futuro</strong>
                </span>
            </div>

            <div class="vn-hero__flotante vn-hero__flotante--abajo">
                <span class="vn-hero__flotante-icono">
                    <i class="bi bi-book" aria-hidden="true"></i>
                </span>
                <span class="vn-hero__flotante-textos">
                    <span class="vn-hero__flotante-etiqueta">Formación cristiana</span>
                    <strong class="vn-hero__flotante-titulo">Valores para la vida</strong>
                </span>
            </div>
        </div>
    </div>
</section>
