<footer class="vn-footer">
    <div class="vn-contenedor vn-footer__contenido">
        <div class="vn-footer__columnas">
            <div class="vn-footer__columna">
                <div class="vn-footer__marca">
                    <span class="vn-footer__logo">
                        <img src="{{ asset('img/logo-vida-nueva.png') }}" alt="Logo Unidad Educativa Vida Nueva" width="42" height="42">
                    </span>
                    <span class="vn-footer__nombre">{{ config('institucion.nombre_corto') }}</span>
                </div>
                <p class="vn-footer__lema">{{ config('institucion.lema') }}</p>
            </div>

            <nav class="vn-footer__columna" aria-labelledby="footer-institucion">
                <h2 id="footer-institucion" class="vn-footer__titulo">Institución</h2>
                <ul class="vn-footer__lista">
                    <li><a href="{{ route('nosotros') }}" class="vn-footer__enlace">Nosotros</a></li>
                    <li><a href="{{ route('oferta-academica') }}" class="vn-footer__enlace">Oferta académica</a></li>
                    <li><a href="{{ route('inicio') }}#admisiones" class="vn-footer__enlace">Admisiones</a></li>
                    <li><a href="{{ route('exploradores') }}" class="vn-footer__enlace">Exploradores Vida Nueva</a></li>
                </ul>
            </nav>

            <nav class="vn-footer__columna" aria-labelledby="footer-servicios">
                <h2 id="footer-servicios" class="vn-footer__titulo">Servicios</h2>
                <ul class="vn-footer__lista">
                    <li><a href="{{ route('citas.agendar') }}" class="vn-footer__enlace">Agendar cita</a></li>
                    <li><a href="{{ route('trabaja-con-nosotros') }}" class="vn-footer__enlace">Trabaja con nosotros</a></li>
                    <li><a href="{{ route('anuncios') }}" class="vn-footer__enlace">Anuncios</a></li>
                </ul>
            </nav>

            <div class="vn-footer__columna">
                <h2 class="vn-footer__titulo">Contacto</h2>
                @foreach (config('institucion.sucursales') as $sucursal)
                    <span class="vn-footer__dato">{{ $sucursal['ciudad'] }}: {{ $sucursal['telefono'] }}</span>
                @endforeach
                <span class="vn-footer__dato">{{ config('institucion.correo') }}</span>

                <ul class="vn-footer__redes">
                    @foreach (config('institucion.redes') as $red)
                        <li>
                            @if ($red['url'])
                                <a href="{{ $red['url'] }}" class="vn-footer__red" aria-label="{{ $red['nombre'] }}" target="_blank" rel="noopener noreferrer">
                                    <i class="bi bi-{{ $red['icono'] }}" aria-hidden="true"></i>
                                </a>
                            @else
                                <span class="vn-footer__red" role="img" aria-label="{{ $red['nombre'] }} (enlace pendiente)">
                                    <i class="bi bi-{{ $red['icono'] }}" aria-hidden="true"></i>
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="vn-footer__legal">
            <span>© {{ date('Y') }} {{ config('institucion.nombre') }}. Todos los derechos reservados.</span>
            <span>Quito · Cojimíes · Ecuador</span>
        </div>
    </div>
</footer>
