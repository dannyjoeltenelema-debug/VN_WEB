<?php

declare(strict_types=1);

/*
| Sección "Admisiones" del Inicio (única ubicación del proceso de admisión en el sitio).
|
| pasos: en orden. Cada paso tiene titulo y texto. Si el paso menciona el teléfono de Secretaría,
| texto es la parte anterior al número y texto_final la posterior; el número sale de
| config/institucion.php → secretaria.
*/
return [

    'etiqueta' => 'Admisiones',

    'titulo' => 'Así es el proceso de admisión',

    'bajada' => 'Cuatro pasos para formar parte de la familia Vida Nueva.',

    'pasos' => [
        [
            'titulo' => 'Solicita información',
            'texto' => 'Acércate a Secretaría General o llama al',
            'telefono_secretaria' => true,
            'texto_final' => 'para conocer los requisitos del nivel al que deseas ingresar.',
        ],
        [
            'titulo' => 'Entrega la documentación',
            'texto' => 'Presenta en Secretaría los documentos y requisitos solicitados por la institución.',
        ],
        [
            'titulo' => 'Entrevista y evaluación',
            'texto' => 'Con la documentación aprobada, el estudiante mantiene entrevistas con los departamentos de la institución y se firman las actas de compromiso.',
        ],
        [
            'titulo' => 'Matrícula',
            'texto' => 'El estudiante se registra en el sistema académico de la institución y queda formalizada su matrícula definitiva.',
        ],
    ],

    'contacto' => [
        'texto' => '¿Tienes dudas sobre la admisión?',
        'boton' => 'Llamar a Secretaría',
    ],

];
