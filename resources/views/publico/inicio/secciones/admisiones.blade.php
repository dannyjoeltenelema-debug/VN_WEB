<section id="admisiones" class="vn-seccion vn-seccion--ancla" aria-labelledby="titulo-admisiones">
    <div class="vn-contenedor vn-pila">
        <x-encabezado-seccion :etiqueta="config('admisiones.etiqueta')" :titulo="config('admisiones.titulo')" id="titulo-admisiones">
            {{ config('admisiones.bajada') }}
        </x-encabezado-seccion>

        <ol class="vn-rejilla vn-rejilla--pasos">
            @foreach (config('admisiones.pasos') as $paso)
                <x-tarjeta elemento="li" :numero="$loop->iteration" :titulo="$paso['titulo']" :tono="$loop->last ? 'ocre' : 'verde'" nivel-titulo="h3" compacta>
                    @if ($paso['telefono_secretaria'] ?? false)
                        <p>
                            {{ $paso['texto'] }}
                            <a href="tel:{{ config('institucion.secretaria.telefono_enlace') }}">{{ config('institucion.secretaria.telefono') }}</a>
                            {{ $paso['texto_final'] }}
                        </p>
                    @else
                        <p>{{ $paso['texto'] }}</p>
                    @endif
                </x-tarjeta>
            @endforeach
        </ol>

        <div class="vn-admision-contacto">
            <p class="vn-admision-contacto__texto">{{ config('admisiones.contacto.texto') }}</p>
            <x-boton :href="'tel:'.config('institucion.secretaria.telefono_enlace')" variante="contorno" icono="telephone" icono-al-inicio>
                {{ config('admisiones.contacto.boton') }} · {{ config('institucion.secretaria.telefono') }}
            </x-boton>
        </div>
    </div>
</section>
