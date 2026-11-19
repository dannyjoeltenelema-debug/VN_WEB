<?php

declare(strict_types=1);

/*
| Datos institucionales que se muestran en el sitio público.
| Los valores [entre corchetes] son marcadores pendientes que entregará la institución.
*/
return [

    'nombre' => 'Unidad Educativa Particular Técnica Cristiana “Vida Nueva”',

    'nombre_corto' => 'U.E. Particular Técnica Cristiana Vida Nueva',

    'lema' => 'Formando líderes con excelencia académica y valores sólidos.',

    'correo' => '[Correo institucional]',

    /*
    | Secretaría General: único lugar donde se define su teléfono.
    | telefono: texto visible. telefono_enlace: formato internacional para los enlaces tel:.
    */
    'secretaria' => [
        'telefono' => '099 606 6580',
        'telefono_enlace' => '+593996066580',
    ],

    'cifras' => [
        ['valor' => '900+', 'texto' => 'Estudiantes'],
        ['valor' => '50+', 'texto' => 'Profesionales'],
        ['valor' => '40+', 'texto' => 'Años de trayectoria'],
    ],

    'sucursales' => [
        [
            'clave' => 'quito',
            'ciudad' => 'Quito',
            'atiende_citas' => true,
            'direccion' => '[Dirección de la sede Quito]',
            'telefono' => '[Teléfono]',
            'correo' => '[Correo]',
            'horario' => '[Horario de atención de la sede Quito]',
            'mapa_url' => null,
        ],
        [
            'clave' => 'cojimies',
            'ciudad' => 'Cojimíes',
            'atiende_citas' => false,
            'direccion' => '[Dirección de la sede Cojimíes]',
            'telefono' => '[Teléfono]',
            'correo' => '[Correo]',
            'horario' => '[Horario de atención de la sede Cojimíes]',
            'mapa_url' => null,
        ],
    ],

    /*
    | Redes sociales: con url null se muestran sin enlace hasta tener la dirección real.
    */
    'redes' => [
        ['nombre' => 'Facebook', 'icono' => 'facebook', 'url' => null],
        ['nombre' => 'Instagram', 'icono' => 'instagram', 'url' => null],
        ['nombre' => 'WhatsApp', 'icono' => 'whatsapp', 'url' => null],
    ],

];
