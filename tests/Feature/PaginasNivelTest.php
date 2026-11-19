<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PaginasNivelTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function niveles(): array
    {
        return [
            'maternal' => ['maternal', 'Sus primeros pasos, en un lugar donde se sienten en casa.'],
            'inicial' => ['inicial', 'Aquí la curiosidad se convierte en aprendizaje.'],
            'básica' => ['basica', 'Diez años para descubrir todo lo que son capaces de lograr.'],
            'bachillerato' => ['bachillerato', 'Salen preparados para la universidad y para el trabajo.'],
        ];
    }

    #[DataProvider('niveles')]
    public function test_la_pagina_del_nivel_responde_con_su_portada_y_bloques_comunes(string $nivel, string $frase): void
    {
        $respuesta = $this->get(route('oferta-academica.nivel', $nivel));

        $respuesta->assertOk()
            ->assertViewIs('publico.oferta-academica.nivel')
            ->assertSee($frase)
            ->assertSeeInOrder(['Así aprenden', 'Galería', 'vn-nivel-valores', 'Ver proceso de admisión'], false)
            ->assertSee('href="'.route('inicio').'#admisiones"', false);

        $this->assertSame(1, substr_count($respuesta->getContent(), '<h1'));
    }

    #[DataProvider('niveles')]
    public function test_el_cierre_enlaza_a_los_otros_tres_niveles(string $nivel): void
    {
        $html = $this->get(route('oferta-academica.nivel', $nivel))->getContent();

        foreach (array_keys(config('oferta_academica.niveles')) as $otro) {
            $enlace = 'href="'.route('oferta-academica.nivel', $otro).'"';

            if ($otro === $nivel) {
                $this->assertStringNotContainsString($enlace, $html);
            } else {
                $this->assertStringContainsString($enlace, $html);
            }
        }
    }

    public function test_un_nivel_inexistente_responde_404(): void
    {
        $this->get('/oferta-academica/secundaria')->assertNotFound();
        $this->get('/oferta-academica/MATERNAL')->assertNotFound();
    }

    public function test_las_tarjetas_de_inicio_enlazan_a_la_pagina_de_su_nivel(): void
    {
        $respuesta = $this->get(route('inicio'));

        foreach (array_keys(config('oferta_academica.niveles')) as $nivel) {
            $respuesta->assertSee('href="'.route('oferta-academica.nivel', $nivel).'"', false);
        }
    }

    public function test_solo_se_muestran_los_bloques_que_el_nivel_tiene(): void
    {
        $this->get(route('oferta-academica.nivel', 'maternal'))
            ->assertDontSee('Etapas')
            ->assertDontSee('Figuras profesionales')
            ->assertSee('Acompañamos a los padres en la adaptación y celebramos juntos cada avance.');

        $this->get(route('oferta-academica.nivel', 'basica'))
            ->assertSeeInOrder(['Etapas', '1.º EGB · 5 años', 'Preparatoria', 'Básica Elemental', 'Básica Media', 'Básica Superior'])
            ->assertDontSee('Figuras profesionales')
            ->assertDontSee('Acompañamos a los padres');

        $this->get(route('oferta-academica.nivel', 'bachillerato'))
            ->assertDontSee('Etapas')
            ->assertSeeInOrder(['15 a 17 años', '1.º a 3.º'])
            ->assertSeeInOrder(['Figuras profesionales', 'Soporte Informático', 'Electromecánica Automotriz', 'Mecatrónica', 'Gestión Financiera y Contable'])
            ->assertDontSee('vn-nivel-produccion', false)
            ->assertDontSee('encargos reales');
    }

    public function test_la_galeria_muestra_cinco_espacios_con_marcadores_de_foto_y_video(): void
    {
        config()->set('fotos.niveles.inicial.galeria.fotos', []);

        $html = $this->get(route('oferta-academica.nivel', 'inicial'))->getContent();

        $this->assertSame(5, substr_count($html, 'class="vn-medio'));
        $this->assertSame(1, substr_count($html, 'Video: Educación Inicial</span>'));
        $this->assertSame(4, substr_count($html, 'Foto: Educación Inicial – galería</span>'));
    }

    public function test_un_video_de_galeria_se_dibuja_silenciado_con_poster_y_boton_de_pausa(): void
    {
        config()->set('fotos.niveles.inicial.galeria.fotos', [
            ['tipo' => 'video', 'archivo' => 'niveles/inicial/recreo.mp4', 'poster' => 'niveles/inicial/galeria/recreo.jpg', 'descripcion' => 'Niños jugando en el recreo', 'ancho' => 1280, 'alto' => 720],
        ]);

        $html = $this->get(route('oferta-academica.nivel', 'inicial'))->getContent();

        $this->assertMatchesRegularExpression('/<video[^>]+muted loop playsinline\s+poster="[^"]+" preload="none"/', $html);
        $this->assertStringContainsString('poster="'.asset('img/fotos/niveles/inicial/galeria/recreo.jpg').'"', $html);
        $this->assertStringContainsString('src="'.asset('videos/niveles/inicial/recreo.mp4').'"', $html);
        $this->assertStringContainsString('aria-label="Niños jugando en el recreo"', $html);
        $this->assertStringContainsString('data-video-pausa aria-label="Reanudar"', $html);
        $this->assertSame(1, substr_count($html, 'js/modulos/video-galeria/main.js'));
        $this->assertSame(4, substr_count($html, 'Foto: Educación Inicial – galería</span>'));
    }

    public function test_un_video_sin_poster_muestra_su_primer_cuadro(): void
    {
        config()->set('fotos.niveles.inicial.galeria.fotos', [
            ['tipo' => 'video', 'archivo' => 'niveles/inicial/recreo.mp4', 'descripcion' => 'Niños jugando en el recreo', 'ancho' => 1280, 'alto' => 720],
        ]);

        $html = $this->get(route('oferta-academica.nivel', 'inicial'))->getContent();

        $this->assertStringContainsString('preload="metadata"', $html);
        $this->assertStringNotContainsString('poster=', $html);
    }

    public function test_cada_nivel_tiene_sus_secciones_de_medios_configuradas(): void
    {
        foreach (config('oferta_academica.niveles') as $clave => $nivel) {
            $this->assertIsArray(config('fotos.'.$nivel['medios'].'.portada.fotos'), "Falta {$nivel['medios']}.portada en config/fotos.php");
            $this->assertIsArray(config('fotos.'.$nivel['medios'].'.galeria.fotos'), "Falta {$nivel['medios']}.galeria en config/fotos.php");
            $this->assertDirectoryExists(public_path('videos/niveles/'.$clave));

            foreach (array_keys($nivel['figuras']) as $figura) {
                $this->assertIsArray(config('fotos.'.$nivel['medios'].'.figuras.'.$figura.'.fotos'), "Falta la figura {$figura} en config/fotos.php");
            }
        }
    }
}
