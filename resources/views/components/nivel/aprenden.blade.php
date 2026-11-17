{{-- Bloque B. "Así aprenden": 3 ítems con ícono en círculo y una frase corta. --}}
@props(['nivel'])

<section class="vn-seccion" aria-labelledby="titulo-aprenden">
    <div class="vn-contenedor vn-pila">
        <x-encabezado-seccion :etiqueta="$nivel['nombre']" titulo="Así aprenden" id="titulo-aprenden" />

        <ul class="vn-nivel-aprenden">
            @foreach ($nivel['aprenden'] as $item)
                <li class="vn-nivel-aprenden__item">
                    <span @class(['vn-nivel-aprenden__icono', 'vn-nivel-aprenden__icono--ocre' => $loop->iteration === 2])>
                        <i class="bi bi-{{ $item['icono'] }}" aria-hidden="true"></i>
                    </span>
                    <span class="vn-nivel-aprenden__texto">{{ $item['texto'] }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
