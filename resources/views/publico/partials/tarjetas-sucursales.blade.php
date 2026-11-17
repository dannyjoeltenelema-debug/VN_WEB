<div class="vn-rejilla vn-rejilla--amplia">
    @foreach (config('institucion.sucursales') as $sucursal)
        <x-tarjeta :titulo="$sucursal['ciudad']" :insignia="$sucursal['atiende_citas'] ? 'Atiende citas en línea' : 'Atención presencial'" :insignia-tono="$sucursal['atiende_citas'] ? 'verde' : 'gris'">
            <ul class="vn-datos">
                <li><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $sucursal['direccion'] }}</li>
                <li><i class="bi bi-telephone" aria-hidden="true"></i> {{ $sucursal['telefono'] }}</li>
                <li><i class="bi bi-envelope" aria-hidden="true"></i> {{ $sucursal['correo'] }}</li>
                <li><i class="bi bi-clock" aria-hidden="true"></i> {{ $sucursal['horario'] }}</li>
            </ul>

            <x-slot:pie>
                @if ($sucursal['mapa_url'])
                    <x-boton :href="$sucursal['mapa_url']" variante="enlace" icono="box-arrow-up-right" target="_blank" rel="noopener noreferrer">Cómo llegar</x-boton>
                @else
                    <span class="vn-marcador">[Enlace de Google Maps: cómo llegar]</span>
                @endif
            </x-slot:pie>
        </x-tarjeta>
    @endforeach
</div>
