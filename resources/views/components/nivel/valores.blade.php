{{-- Bloque F. Franja verde botella con la frase de valores (serif, blanca) y una segunda línea opcional de familia. --}}
@props(['nivel'])

<section class="vn-seccion vn-nivel-valores" aria-label="Valores">
    <div class="vn-contenedor vn-nivel-valores__contenido">
        <span class="vn-nivel-valores__linea" aria-hidden="true"></span>
        <p class="vn-nivel-valores__frase">{{ $nivel['valores'] }}</p>

        @if ($nivel['familia'])
            <p class="vn-nivel-valores__familia">{{ $nivel['familia'] }}</p>
        @endif
    </div>
</section>
