<?php

declare(strict_types=1);

/*
| Medios (fotos y videos cortos) del sitio público.
|
| Cada sección es un arreglo con:
| - nombre: texto del marcador ("Foto: {nombre} 1/3") y de la etiqueta accesible.
| - fotos:  lista de elementos en el orden en que se muestran. Cada elemento va entre sus propios corchetes.
|
| La clave de la sección indica su carpeta: 'hero' → public/img/fotos/hero/,
| 'niveles.maternal.portada' → public/img/fotos/niveles/maternal/portada/.
|
| Foto (tipo por defecto):
|     ['archivo' => 'hero/01.jpg', 'alt' => 'Estudiantes en el laboratorio', 'ancho' => 1200, 'alto' => 1000, 'encuadre' => 'arriba'],
|     archivo: ruta dentro de public/img/fotos. alt: descripción para lectores de pantalla.
|     ancho y alto: tamaño real en píxeles. encuadre (opcional): arriba | centro | abajo.
|
| Video corto (solo en las secciones "galeria"):
|     ['tipo' => 'video', 'archivo' => 'niveles/maternal/recreo.mp4', 'poster' => 'niveles/maternal/galeria/recreo.jpg',
|      'descripcion' => 'Niños jugando en el recreo', 'ancho' => 1280, 'alto' => 720],
|     archivo: ruta dentro de public/videos. poster: imagen de portada dentro de public/img/fotos.
|
| Mientras una sección no tenga elementos, se muestran marcadores con el estilo de espacio de foto.
*/
return [

    'hero' => [
        'nombre' => 'Inicio',
        'fotos' => [
            ['archivo' => 'hero/hero12.jpg', 'alt' => 'Banda de Guerra', 'ancho' => 1204, 'alto' => 964, 'encuadre' => 'abajo'],
        ],
    ],

    'nosotros' => [
        'nombre' => 'Nuestra institución',
        'fotos' => [],
    ],

    'exploradores' => [
        'nombre' => 'Club Exploradores',
        'fotos' => [
            ['archivo' => 'exploradores/Exploradores1.jpeg', 'alt' => 'Exploradores junto a la bandera del club y la bandera del Ecuador', 'ancho' => 1204, 'alto' => 1600, 'encuadre' => 'arriba'],
            ['archivo' => 'exploradores/Exploradores2.jpeg', 'alt' => 'Dirigente coloca la pañoleta a un explorador pequeño', 'ancho' => 1204, 'alto' => 1600, 'encuadre' => 'arriba'],
            ['archivo' => 'exploradores/Exploradores3.jpeg', 'alt' => 'Docente coloca la pañoleta verde a un estudiante durante la investidura', 'ancho' => 1204, 'alto' => 1600, 'encuadre' => 'arriba'],
            ['archivo' => 'exploradores/Exploradores4.jpeg', 'alt' => 'Dirigente coloca la pañoleta a una exploradora en el patio', 'ancho' => 1204, 'alto' => 1600, 'encuadre' => 'arriba'],
            ['archivo' => 'exploradores/Exploradores5.jpeg', 'alt' => 'Docentes y dirigentes en la ceremonia de juramento del club', 'ancho' => 1204, 'alto' => 1600, 'encuadre' => 'arriba'],
        ],
    ],

    'sucursal-quito' => [
        'nombre' => 'Sede Quito',
        'fotos' => [],
    ],

    'sucursal-cojimies' => [
        'nombre' => 'Sede Cojimíes',
        'fotos' => [],
    ],

    /*
    | Niveles educativos (contenido en config/oferta_academica.php).
    | portada: carrusel de la tarjeta del nivel y de la portada de su página.
    | galeria: mosaico de 5 elementos (el primero es el grande); admite fotos y videos.
    */
    'niveles' => [

        'maternal' => [
            'portada' => [
                'nombre' => 'Maternal – portada',
                'fotos' => [
                    ['archivo' => 'niveles/maternal/portada/Maternal1.jpeg', 'alt' => 'Niño sentado en el aula de Maternal, decorada con dibujos infantiles', 'ancho' => 1204, 'alto' => 1600, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/maternal/portada/Maternal2.jpeg', 'alt' => 'Área de juego de Maternal con piscina de pelotas y corral de colores', 'ancho' => 1204, 'alto' => 1600, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/maternal/portada/Maternal3.jpeg', 'alt' => 'Rincón de juego de Maternal con corral, colchonetas y piscina de pelotas', 'ancho' => 1204, 'alto' => 1600, 'encuadre' => 'abajo'],
                ],
            ],
            'galeria' => [
                'nombre' => 'Maternal – galería',
                'fotos' => [],
            ],
        ],

        'inicial' => [
            'portada' => [
                'nombre' => 'Educación Inicial – portada',
                'fotos' => [],
            ],
            'galeria' => [
                'nombre' => 'Educación Inicial – galería',
                'fotos' => [],
            ],
        ],

        'basica' => [
            'portada' => [
                'nombre' => 'Educación General Básica – portada',
                'fotos' => [],
            ],
            'galeria' => [
                'nombre' => 'Educación General Básica – galería',
                'fotos' => [],
            ],
        ],

        'bachillerato' => [
            'portada' => [
                'nombre' => 'Bachillerato Técnico – portada',
                'fotos' => [],
            ],
            'galeria' => [
                'nombre' => 'Bachillerato Técnico – galería',
                'fotos' => [],
            ],
            'produccion' => [
                'nombre' => 'Bachillerato Técnico – producción',
                'fotos' => [],
            ],
            'figuras' => [
                'soporte-informatico' => [
                    'nombre' => 'Soporte Informático',
                    'fotos' => [],
                ],
                'electromecanica-automotriz' => [
                    'nombre' => 'Electromecánica Automotriz',
                    'fotos' => [],
                ],
                'mecatronica' => [
                    'nombre' => 'Mecatrónica',
                    'fotos' => [],
                ],
                'gestion-financiera-contable' => [
                    'nombre' => 'Gestión Financiera y Contable',
                    'fotos' => [],
                ],
            ],
        ],

    ],

];
