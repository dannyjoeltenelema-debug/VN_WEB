<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class CarruselFotosTest extends TestCase
{
    public function test_sin_fotos_muestra_tres_marcadores_con_puntos_y_boton_de_pausa(): void
    {
        config()->set('fotos.maternal', ['nombre' => 'Maternal', 'fotos' => []]);

        $vista = $this->blade('<x-carrusel-fotos seccion="maternal" />');

        $vista->assertSeeInOrder(['Foto: Maternal 1/3', 'Foto: Maternal 2/3', 'Foto: Maternal 3/3']);
        $vista->assertSee('data-carrusel-fotos', false);
        $vista->assertSee('data-intervalo="5000"', false);
        $vista->assertSee('carousel-fade', false);
        $vista->assertSee('aria-label="Pausar"', false);
        $this->assertSame(3, substr_count((string) $vista, 'data-bs-slide-to='));
        $vista->assertDontSee('data-bs-slide="prev"', false);
        $vista->assertDontSee('data-bs-slide="next"', false);
    }

    public function test_con_fotos_solo_la_primera_carga_de_inmediato_y_todas_llevan_alt_y_medidas(): void
    {
        config()->set('fotos.hero', ['nombre' => 'Inicio', 'fotos' => [
            ['archivo' => 'hero/01.jpg', 'alt' => 'Estudiantes en el aula', 'ancho' => 1200, 'alto' => 1000],
            ['archivo' => 'hero/02.jpg', 'alt' => 'Taller técnico', 'ancho' => 1200, 'alto' => 1000],
            ['archivo' => 'hero/03.jpg', 'alt' => 'Patio de la escuela', 'ancho' => 1200, 'alto' => 1000],
        ]]);

        $html = (string) $this->blade('<x-carrusel-fotos seccion="hero" variante="hero" />');

        preg_match_all('/<img [^>]+>/', $html, $imagenes);

        $this->assertCount(3, $imagenes[0]);
        $this->assertStringNotContainsString('loading="lazy"', $imagenes[0][0]);
        $this->assertStringContainsString('loading="lazy"', $imagenes[0][1]);
        $this->assertStringContainsString('loading="lazy"', $imagenes[0][2]);

        foreach ($imagenes[0] as $imagen) {
            $this->assertMatchesRegularExpression('/alt="[^"]+"/', $imagen);
            $this->assertStringContainsString('width="1200"', $imagen);
            $this->assertStringContainsString('height="1000"', $imagen);
        }

        $this->assertStringContainsString('src="'.asset('img/fotos/hero/01.jpg').'"', $html);
        $this->assertStringNotContainsString('Foto: Inicio', $html);
    }

    public function test_con_una_sola_foto_no_muestra_puntos_ni_avance_automatico(): void
    {
        config()->set('fotos.nosotros', ['nombre' => 'Nuestra institución', 'fotos' => [
            ['archivo' => 'nosotros/01.jpg', 'alt' => 'Fachada', 'ancho' => 1200, 'alto' => 800],
        ]]);

        $vista = $this->blade('<x-carrusel-fotos seccion="nosotros" variante="ancha" />');

        $vista->assertSee('alt="Fachada"', false);
        $vista->assertDontSee('data-carrusel-fotos', false);
        $vista->assertDontSee('data-bs-slide-to', false);
        $vista->assertDontSee('aria-label="Pausar"', false);
    }

    public function test_todas_las_secciones_configuradas_tienen_nombre_y_carpeta(): void
    {
        foreach (self::seccionesDeMedios(config('fotos')) as $seccion => $datos) {
            $this->assertNotEmpty($datos['nombre'] ?? null, "La sección {$seccion} no tiene nombre.");
            $this->assertIsArray($datos['fotos']);
            $this->assertDirectoryExists(public_path('img/fotos/'.str_replace('.', '/', $seccion)));
        }
    }

    public function test_cada_medio_configurado_esta_bien_escrito_y_su_archivo_existe(): void
    {
        foreach (self::seccionesDeMedios(config('fotos')) as $seccion => $datos) {
            $this->assertTrue(array_is_list($datos['fotos']), "En {$seccion}, cada elemento debe ir entre sus propios corchetes: ['archivo' => ..., 'alt' => ..., 'ancho' => ..., 'alto' => ...].");

            foreach ($datos['fotos'] as $posicion => $medio) {
                $referencia = "{$seccion}, elemento ".($posicion + 1);

                $this->assertIsArray($medio, "{$referencia}: debe ser un arreglo entre corchetes.");
                $this->assertIsInt($medio['ancho'] ?? null, "{$referencia}: falta el ancho en píxeles.");
                $this->assertIsInt($medio['alto'] ?? null, "{$referencia}: falta el alto en píxeles.");

                if (($medio['tipo'] ?? 'foto') === 'video') {
                    $this->assertStringEndsWith('.galeria', $seccion, "{$referencia}: los videos solo van en las secciones de galería.");
                    $this->assertArchivoExiste('videos/'.$medio['archivo'], $referencia);
                    if (isset($medio['poster'])) {
                        $this->assertArchivoExiste('img/fotos/'.$medio['poster'], "{$referencia} (poster)");
                    }
                    $this->assertNotEmpty($medio['descripcion'] ?? null, "{$referencia}: falta la descripción del video.");

                    continue;
                }

                $this->assertSame('foto', $medio['tipo'] ?? 'foto', "{$referencia}: tipo no válido (foto o video).");
                $this->assertArchivoExiste('img/fotos/'.$medio['archivo'], $referencia);
                $this->assertNotEmpty($medio['alt'] ?? null, "{$referencia}: falta el texto alt.");
                $this->assertContains($medio['encuadre'] ?? 'centro', ['arriba', 'centro', 'abajo'], "{$referencia}: encuadre no válido.");

                [$anchoReal, $altoReal] = getimagesize(public_path('img/fotos/'.$medio['archivo']));
                $this->assertSame([$anchoReal, $altoReal], [$medio['ancho'], $medio['alto']], "{$referencia}: el ancho y alto no coinciden con la imagen real.");
            }
        }
    }

    public function test_las_paginas_con_fotos_cargan_el_modulo_y_el_estilo_una_sola_vez(): void
    {
        $html = $this->get(route('oferta-academica'))->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'js/modulos/carrusel-fotos/main.js'));
        $this->assertSame(1, substr_count($html, 'css/componentes/carrusel-fotos.css'));
        $this->assertStringContainsString('<script type="module"', $html);
        $this->assertSame(4, substr_count($html, 'id="carrusel-fotos-niveles-'));
    }

    /**
     * Recorre config/fotos.php y devuelve cada sección (arreglo con "fotos") con su clave en notación de puntos.
     *
     * @param  array<string, mixed>  $grupo
     * @return array<string, array{nombre?: string, fotos: array<int|string, mixed>}>
     */
    private static function seccionesDeMedios(array $grupo, string $prefijo = ''): array
    {
        $secciones = [];

        foreach ($grupo as $clave => $valor) {
            $ruta = $prefijo === '' ? (string) $clave : "{$prefijo}.{$clave}";

            if (is_array($valor) && array_key_exists('fotos', $valor)) {
                $secciones[$ruta] = $valor;
            } elseif (is_array($valor)) {
                $secciones += self::seccionesDeMedios($valor, $ruta);
            }
        }

        return $secciones;
    }

    /**
     * Comprueba que el archivo exista respetando mayúsculas y minúsculas,
     * como en el servidor Linux del hosting (Windows no las distingue).
     */
    private function assertArchivoExiste(string $rutaPublica, string $referencia): void
    {
        $ruta = public_path($rutaPublica);

        $this->assertFileExists($ruta, "{$referencia}: no existe {$rutaPublica} (revisa el nombre y la extensión).");
        $this->assertContains(basename($ruta), scandir(dirname($ruta)), "{$referencia}: el nombre de {$rutaPublica} no coincide en mayúsculas y minúsculas con el archivo real.");
    }
}
