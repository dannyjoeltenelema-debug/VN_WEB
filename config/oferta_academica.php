<?php

declare(strict_types=1);

/*
| Oferta académica: única fuente del contenido de los niveles.
| La usan las tarjetas de Inicio, la página Oferta académica y la página de cada nivel
| (/oferta-academica/{nivel}, donde {nivel} es la clave de este arreglo).
|
| Por nivel:
| - nombre, edad, grados (opcional): datos que se muestran en la etiqueta de edad y el título.
| - resumen: texto de la tarjeta (Inicio y Oferta académica).
| - frase y bajada: portada de la página del nivel.
| - aprenden: 3 ítems con ícono de Bootstrap Icons (sin el prefijo "bi-") y una frase corta.
| - etapas: subniveles (nombre, grado y edad, frase). Vacío = el bloque no se muestra.
| - figuras: figuras profesionales (solo Bachillerato). Cada una tiene su carrusel en
|   config/fotos.php → niveles.bachillerato.figuras.{clave}.
| - produccion: bloque destacado (titulo y texto) o null.
| - valores: frase de la franja verde. familia: segunda línea opcional.
| - medios: prefijo de las secciones en config/fotos.php (portada, galeria, …).
|   Las carpetas siguen la misma ruta: public/img/fotos/niveles/{nivel}/{bloque}/.
|
| Regla de oro: ningún texto supera 2 líneas seguidas en pantalla.
*/
return [

    'niveles' => [

        'maternal' => [
            'nombre' => 'Maternal',
            'edad' => '1 a 3 años',
            'grados' => null,
            'resumen' => 'Sus primeros pasos fuera de casa, en un ambiente cálido y seguro donde aprenden jugando y se sienten queridos.',
            'frase' => 'Sus primeros pasos, en un lugar donde se sienten en casa.',
            'bajada' => 'Desde el año de edad, o antes si ya caminan solos.',
            'aprenden' => [
                ['icono' => 'music-note-beamed', 'texto' => 'Juegan, cantan y escuchan cuentos'],
                ['icono' => 'stars', 'texto' => 'Estimulamos sus sentidos y sus primeras palabras'],
                ['icono' => 'person-arms-up', 'texto' => 'Ganan independencia en lo cotidiano'],
            ],
            'etapas' => [],
            'figuras' => [],
            'produccion' => null,
            'valores' => 'Aprenden a compartir, a esperar su turno y a sentirse amados por Dios.',
            'familia' => 'Acompañamos a los padres en la adaptación y celebramos juntos cada avance.',
            'medios' => 'niveles.maternal',
        ],

        'inicial' => [
            'nombre' => 'Educación Inicial',
            'edad' => '3 a 5 años',
            'grados' => null,
            'resumen' => 'Juego, curiosidad y descubrimiento para desarrollar el lenguaje, la creatividad y la confianza que necesitan para llegar a la escuela.',
            'frase' => 'Aquí la curiosidad se convierte en aprendizaje.',
            'bajada' => 'Preparamos para la escuela sin apurar la infancia.',
            'aprenden' => [
                ['icono' => 'puzzle', 'texto' => 'Juego dirigido y rincones de aprendizaje'],
                ['icono' => 'palette', 'texto' => 'Arte, música y experiencias que pueden tocar'],
                ['icono' => 'chat-heart', 'texto' => 'Confianza para expresarse frente a otros'],
            ],
            'etapas' => [
                ['nombre' => 'Inicial 1', 'detalle' => '3 a 4 años', 'texto' => 'Exploran, amplían su vocabulario y fortalecen su motricidad.'],
                ['nombre' => 'Inicial 2', 'detalle' => '4 a 5 años', 'texto' => 'Primeros pasos hacia la lectura, la escritura y los números.'],
            ],
            'figuras' => [],
            'produccion' => null,
            'valores' => 'Respeto, gratitud y honestidad, aprendidos con historias bíblicas.',
            'familia' => null,
            'medios' => 'niveles.inicial',
        ],

        'basica' => [
            'nombre' => 'Educación General Básica',
            'edad' => '5 a 14 años',
            'grados' => null,
            'resumen' => 'De Preparatoria a 10.º año aprenden a leer, razonar e investigar, con docentes que acompañan su crecimiento académico y personal.',
            'frase' => 'Diez años para descubrir todo lo que son capaces de lograr.',
            'bajada' => 'De Preparatoria a 10.º año, en cuatro etapas.',
            'aprenden' => [
                ['icono' => 'lightbulb', 'texto' => 'Clases donde preguntan, proponen y resuelven'],
                ['icono' => 'globe-americas', 'texto' => 'Proyectos conectados con la vida real'],
                ['icono' => 'laptop', 'texto' => 'La tecnología como herramienta de aprendizaje'],
            ],
            'etapas' => [
                ['nombre' => 'Preparatoria', 'detalle' => '1.º EGB · 5 años', 'texto' => 'Del juego al aula: primeras letras y números.'],
                ['nombre' => 'Básica Elemental', 'detalle' => '2.º a 4.º EGB · 6 a 8 años', 'texto' => 'Leer, escribir y calcular con seguridad.'],
                ['nombre' => 'Básica Media', 'detalle' => '5.º a 7.º EGB · 9 a 11 años', 'texto' => 'Comprender, razonar e investigar en equipo.'],
                ['nombre' => 'Básica Superior', 'detalle' => '8.º a 10.º EGB · 12 a 14 años', 'texto' => 'Pensamiento crítico, proyectos y orientación vocacional.'],
            ],
            'figuras' => [],
            'produccion' => null,
            'valores' => 'Formamos carácter: honestidad, respeto y servicio, con principios cristianos para decidir bien.',
            'familia' => null,
            'medios' => 'niveles.basica',
        ],

        'bachillerato' => [
            'nombre' => 'Bachillerato Técnico',
            'edad' => '15 a 17 años',
            'grados' => '1.º a 3.º',
            'resumen' => 'Tres años que los preparan para la universidad y el trabajo, con formación técnica y principios cristianos que guían sus decisiones.',
            'frase' => 'Salen preparados para la universidad y para el trabajo.',
            'bajada' => 'Título de bachiller técnico en tres años.',
            'aprenden' => [
                ['icono' => 'journal-bookmark', 'texto' => 'Asignaturas generales y módulos técnicos'],
                ['icono' => 'tools', 'texto' => 'Producción: trabajos reales dentro de la institución'],
                ['icono' => 'briefcase', 'texto' => 'Prácticas en empresas antes de graduarse'],
            ],
            'etapas' => [],
            'figuras' => [
                'soporte-informatico' => ['nombre' => 'Soporte Informático', 'texto' => 'Mantenimiento de equipos, redes y atención a usuarios.'],
                'electromecanica-automotriz' => ['nombre' => 'Electromecánica Automotriz', 'texto' => 'Diagnóstico y reparación de los sistemas del vehículo.'],
                'mecatronica' => ['nombre' => 'Mecatrónica', 'texto' => 'Mecánica, electrónica y automatización en un solo perfil.'],
                'gestion-financiera-contable' => ['nombre' => 'Gestión Financiera y Contable', 'texto' => 'Contabilidad, finanzas y gestión administrativa.'],
            ],
            'produccion' => [
                'titulo' => 'Producción',
                'texto' => 'Desde el colegio trabajan en encargos reales dentro de la institución. Aprenden haciendo, con clientes y resultados de verdad.',
            ],
            'valores' => 'Profesionales competentes y personas íntegras, con liderazgo ético y vocación de servicio.',
            'familia' => null,
            'medios' => 'niveles.bachillerato',
        ],

    ],

];
