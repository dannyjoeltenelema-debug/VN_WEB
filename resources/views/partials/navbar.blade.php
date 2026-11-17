<header class="vn-navbar">
    <nav class="vn-navbar__barra" aria-label="Principal">
        <a href="{{ route('inicio') }}" class="vn-navbar__marca">
            <img src="{{ asset('img/logo-vida-nueva.png') }}" alt="Logo Unidad Educativa Vida Nueva" class="vn-navbar__logo" width="48" height="48">
            <span class="vn-navbar__nombre">
                <span class="vn-navbar__nombre-superior">Unidad Educativa</span>
                <span class="vn-navbar__nombre-principal">Vida Nueva</span>
            </span>
        </a>

        <button type="button" class="vn-navbar__hamburguesa" data-bs-toggle="collapse" data-bs-target="#menu-principal" aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir menú">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>

        <div id="menu-principal" class="vn-navbar__menu collapse">
            <div class="vn-navbar__contenido">
                <ul class="vn-navbar__enlaces">
                    <li>
                        <a href="{{ route('inicio') }}" @class(['vn-navbar__enlace', 'vn-navbar__enlace--activo' => request()->routeIs('inicio')]) @if (request()->routeIs('inicio')) aria-current="page" @endif>Inicio</a>
                    </li>
                    <li class="vn-navbar__desplegable">
                        <button type="button" @class(['vn-navbar__enlace', 'vn-navbar__desplegable-boton', 'vn-navbar__enlace--activo' => request()->routeIs('nosotros', 'exploradores', 'sucursales')]) data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            Institucional
                            <i class="bi bi-chevron-down" aria-hidden="true"></i>
                        </button>
                        <ul class="vn-navbar__submenu dropdown-menu">
                            <li><a href="{{ route('nosotros') }}" @class(['vn-navbar__subenlace', 'vn-navbar__subenlace--activo' => request()->routeIs('nosotros')]) @if (request()->routeIs('nosotros')) aria-current="page" @endif>Nosotros</a></li>
                            <li><a href="{{ route('exploradores') }}" @class(['vn-navbar__subenlace', 'vn-navbar__subenlace--activo' => request()->routeIs('exploradores')]) @if (request()->routeIs('exploradores')) aria-current="page" @endif>Exploradores Vida Nueva</a></li>
                            <li><a href="{{ route('sucursales') }}" @class(['vn-navbar__subenlace', 'vn-navbar__subenlace--activo' => request()->routeIs('sucursales')]) @if (request()->routeIs('sucursales')) aria-current="page" @endif>Sucursales</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('admisiones') }}" @class(['vn-navbar__enlace', 'vn-navbar__enlace--activo' => request()->routeIs('admisiones')]) @if (request()->routeIs('admisiones')) aria-current="page" @endif>Admisiones</a>
                    </li>
                    <li>
                        <a href="{{ route('oferta-academica') }}" @class(['vn-navbar__enlace', 'vn-navbar__enlace--activo' => request()->routeIs('oferta-academica', 'oferta-academica.*')]) @if (request()->routeIs('oferta-academica', 'oferta-academica.*')) aria-current="page" @endif>Oferta académica</a>
                    </li>
                    <li>
                        <a href="{{ route('anuncios') }}" @class(['vn-navbar__enlace', 'vn-navbar__enlace--activo' => request()->routeIs('anuncios')]) @if (request()->routeIs('anuncios')) aria-current="page" @endif>Anuncios</a>
                    </li>
                    <li>
                        <a href="{{ route('contacto') }}" @class(['vn-navbar__enlace', 'vn-navbar__enlace--activo' => request()->routeIs('contacto')]) @if (request()->routeIs('contacto')) aria-current="page" @endif>Contacto</a>
                    </li>
                </ul>

                <div class="vn-navbar__acciones">
                    <x-boton :href="route('trabaja-con-nosotros')" variante="contorno" tamano="compacto">Trabaja con nosotros</x-boton>
                    <x-boton :href="route('citas.agendar')" tamano="compacto" class="vn-navbar__accion-cita">Agendar cita</x-boton>
                </div>
            </div>
        </div>
    </nav>
</header>
