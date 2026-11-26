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
|     ['tipo' => 'video', 'archivo' => 'niveles/maternal/recreo.mp4', 'descripcion' => 'Niños jugando en el recreo', 'ancho' => 1280, 'alto' => 720],
|     archivo: ruta dentro de public/videos. Póngalo primero en la lista: ocupa el espacio grande de la galería.
|     poster (opcional): imagen de portada dentro de public/img/fotos; sin ella se ve el primer cuadro del video.
|
| Mientras una sección no tenga elementos, se muestran marcadores con el estilo de espacio de foto.
*/
return [

    'hero' => [
        'nombre' => 'Inicio',
        'fotos' => [
            ['archivo' => 'hero/40anosVN.jpg', 'alt' => '40 años', 'ancho' => 1000, 'alto' => 747, 'encuadre' => 'abajo'],
            ['archivo' => 'hero/hero12.jpg', 'alt' => 'Banda de Guerra', 'ancho' => 1204, 'alto' => 964, 'encuadre' => 'abajo'],
        ],
    ],

    'nosotros' => [
        'nombre' => 'Nuestra institución',
        'fotos' => [
            ['archivo' => 'nosotros/40anosVN.jpg', 'alt' => '40 años', 'ancho' => 1000, 'alto' => 747, 'encuadre' => 'abajo'],

        ],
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
        'fotos' => [
            ['archivo' => 'sucursal-quito/MatrizVN1.jpg', 'alt' => 'Fachada de la sede Quito de la Unidad Educativa Vida Nueva', 'ancho' => 1024, 'alto' => 768, 'encuadre' => 'arriba'],

        ],
    ],

    'sucursal-cojimies' => [
        'nombre' => 'Sede Cojimíes',
        'fotos' => [
            ['archivo' => 'sucursal-cojimies/CojimiesVN.jpg', 'alt' => 'Sede Cojimíes de la Unidad Educativa Vida Nueva', 'ancho' => 1280, 'alto' => 832, 'encuadre' => 'arriba'],

        ],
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
                    ['archivo' => 'niveles/maternal/portada/Maternal3.jpg', 'alt' => 'Rincón de juego de Maternal con corral, colchonetas y piscina de pelotas', 'ancho' => 465, 'alto' => 617, 'encuadre' => 'abajo'],
                ],
            ],
            'galeria' => [
                'nombre' => 'Maternal – galería',
                'fotos' => [
                    ['tipo' => 'video', 'archivo' => 'niveles/maternal/videoM1.mp4', 'descripcion' => 'Video de actividades en Maternal', 'ancho' => 1920, 'alto' => 1080],
                    ['archivo' => 'niveles/maternal/galeria/maternal1.jpg', 'alt' => 'Niño sentado en el aula de Maternal, decorada con dibujos infantiles', 'ancho' => 465, 'alto' => 617, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/maternal/galeria/maternal2.jpg', 'alt' => 'Niños de Maternal en el aula', 'ancho' => 465, 'alto' => 617, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/maternal/galeria/maternal3.jpg', 'alt' => 'Niños de Maternal en el aula', 'ancho' => 465, 'alto' => 617, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/maternal/galeria/maternal4.jpg', 'alt' => 'Niños de Maternal en el aula', 'ancho' => 465, 'alto' => 617, 'encuadre' => 'abajo'],

                ],
            ],
        ],

        'inicial' => [
            'portada' => [
                'nombre' => 'Educación Inicial – portada',
                'fotos' => [
                    ['archivo' => 'niveles/inicial/portada/Iniciales1.jpeg', 'alt' => 'Niños de Educación Inicial en clase', 'ancho' => 1198, 'alto' => 1600, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/inicial/portada/Iniciales2.jpg', 'alt' => 'Niños de Educación Inicial en clase', 'ancho' => 1536, 'alto' => 1159, 'encuadre' => 'abajo'],

                ],
            ],
            'galeria' => [
                'nombre' => 'Educación Inicial – galería',
                'fotos' => [
                    ['tipo' => 'video', 'archivo' => 'niveles/inicial/inicial1.mp4', 'descripcion' => 'Video de actividades en Educación Inicial', 'ancho' => 1920, 'alto' => 1080],
                    ['archivo' => 'niveles/inicial/galeria/inicial1.jpg', 'alt' => 'Niños de Educación Inicial en clase', 'ancho' => 1198, 'alto' => 1600, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/inicial/galeria/inicial2.jpg', 'alt' => 'Niños de Educación Inicial en clase', 'ancho' => 1600, 'alto' => 1204, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/inicial/galeria/inicial3.jpg', 'alt' => 'Niños de Educación Inicial en clase', 'ancho' => 1600, 'alto' => 1204, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/inicial/galeria/inicial4.jpg', 'alt' => 'Niños de Educación Inicial en clase', 'ancho' => 1600, 'alto' => 1204, 'encuadre' => 'abajo'],

                ],
            ],
        ],

        'basica' => [
            'portada' => [
                'nombre' => 'Educación General Básica – portada',
                'fotos' => [
                    ['archivo' => 'niveles/basica/portada/basica1.jpg', 'alt' => 'Estudiantes de Educación General Básica', 'ancho' => 463, 'alto' => 417, 'encuadre' => 'abajo'],

                ],
            ],
            'galeria' => [
                'nombre' => 'Educación General Básica – galería',
                'fotos' => [
                    ['tipo' => 'video', 'archivo' => 'niveles/basica/video.mp4', 'descripcion' => 'Video de actividades en Educación General Básica', 'ancho' => 1920, 'alto' => 1080],

                ],
            ],
        ],

        'bachillerato' => [
            'portada' => [
                'nombre' => 'Bachillerato Técnico – portada',
                'fotos' => [
                    ['archivo' => 'niveles/bachillerato/portada/3ro_portada1.jpg', 'alt' => 'Estudiantes de Bachillerato Técnico', 'ancho' => 1024, 'alto' => 765, 'encuadre' => 'abajo'],

                ],
            ],
            'galeria' => [
                'nombre' => 'Bachillerato Técnico – galería',
                'fotos' => [
                    ['archivo' => 'niveles/bachillerato/galeria/bachillerato1.jpg', 'alt' => 'Estudiantes de Bachillerato Técnico', 'ancho' => 1599, 'alto' => 899, 'encuadre' => 'abajo'],
                    ['archivo' => 'niveles/bachillerato/galeria/bachillerato2.jpg', 'alt' => 'Estudiantes de Bachillerato Técnico', 'ancho' => 1204, 'alto' => 1134, 'encuadre' => 'abajo'],
                ],
            ],
            'figuras' => [
                'soporte-informatico' => [
                    'nombre' => 'Soporte Informático',
                    'fotos' => [
                        ['archivo' => 'niveles/bachillerato/figuras/soporte-informatico/informatica.jpeg', 'alt' => 'Estudiantes de Soporte Informático en el laboratorio', 'ancho' => 1079, 'alto' => 1019, 'encuadre' => 'abajo'],

                    ],
                ],
                'electromecanica-automotriz' => [
                    'nombre' => 'Electromecánica Automotriz',
                    'fotos' => [
                        ['archivo' => 'niveles/bachillerato/figuras/electromecanica-automotriz/automotriz1.jpeg', 'alt' => 'Estudiantes de Electromecánica Automotriz en el taller', 'ancho' => 720, 'alto' => 681, 'encuadre' => 'abajo'],

                    ],
                ],
                'mecatronica' => [
                    'nombre' => 'Mecatrónica',
                    'fotos' => [],
                ],
                'gestion-financiera-contable' => [
                    'nombre' => 'Gestión Financiera y Contable',
                    'fotos' => [
                        ['archivo' => 'niveles/bachillerato/figuras/gestion-financiera-contable/contabilidad1.jpg', 'alt' => 'Estudiantes de Gestión Financiera y Contable', 'ancho' => 1600, 'alto' => 1204, 'encuadre' => 'abajo'],
                        ['archivo' => 'niveles/bachillerato/figuras/gestion-financiera-contable/contabilidad2.jpg', 'alt' => 'Estudiantes de Gestión Financiera y Contable', 'ancho' => 1280, 'alto' => 963, 'encuadre' => 'abajo'],

                    ],
                ],
            ],
        ],

    ],

];
