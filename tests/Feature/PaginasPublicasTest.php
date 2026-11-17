<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PaginasPublicasTest extends TestCase
{
    /**
     * @return array<string, array{0: string}>
     */
    public static function rutasPublicas(): array
    {
        return [
            'inicio' => ['inicio'],
            'nosotros' => ['nosotros'],
            'exploradores' => ['exploradores'],
            'sucursales' => ['sucursales'],
            'admisiones' => ['admisiones'],
            'oferta académica' => ['oferta-academica'],
            'contacto' => ['contacto'],
            'anuncios (próximamente)' => ['anuncios'],
            'agendar cita (próximamente)' => ['citas.agendar'],
            'trabaja con nosotros (próximamente)' => ['trabaja-con-nosotros'],
        ];
    }

    #[DataProvider('rutasPublicas')]
    public function test_la_pagina_responde_con_un_solo_h1_y_el_layout_publico(string $ruta): void
    {
        $respuesta = $this->get(route($ruta));

        $respuesta->assertOk();
        $this->assertSame(1, substr_count($respuesta->getContent(), '<h1'));
        $respuesta->assertSee('<meta name="csrf-token"', false);
        $respuesta->assertSee('<main id="contenido">', false);
    }

    public function test_las_rutas_de_funcionalidades_futuras_muestran_proximamente(): void
    {
        $this->get('/citas/agendar')->assertOk()->assertSee('Próximamente');
        $this->get('/trabaja-con-nosotros')->assertOk()->assertSee('Próximamente');
        $this->get('/anuncios')->assertOk()->assertSee('Próximamente');
    }

    public function test_el_inicio_no_muestra_el_carrusel_si_no_hay_anuncios(): void
    {
        $this->get(route('inicio'))
            ->assertOk()
            ->assertViewHas('anuncios', fn ($anuncios): bool => $anuncios->isEmpty())
            ->assertDontSee('Lo más reciente en Vida Nueva')
            ->assertDontSee('id="carrusel-anuncios"', false);
    }

    public function test_los_botones_principales_apuntan_a_citas_y_empleo(): void
    {
        $this->get(route('inicio'))
            ->assertSee('href="'.route('citas.agendar').'"', false)
            ->assertSee('href="'.route('trabaja-con-nosotros').'"', false);
    }

    public function test_las_tarjetas_de_niveles_muestran_edad_y_texto_en_orden(): void
    {
        foreach (['inicio', 'oferta-academica'] as $ruta) {
            $this->get(route($ruta))->assertSeeInOrder([
                '1 a 3 años', 'Maternal', 'Sus primeros pasos fuera de casa',
                '3 a 5 años', 'Educación Inicial', 'Juego, curiosidad y descubrimiento',
                '5 a 14 años', 'Educación General Básica', 'De Preparatoria a 10.º año',
                '15 a 17 años', 'Bachillerato Técnico', 'Tres años que los preparan',
            ]);
        }
    }

    public function test_el_hero_usa_el_carrusel_de_fotos_debajo_de_las_tarjetas_flotantes(): void
    {
        $this->get(route('inicio'))
            ->assertSeeInOrder(['id="carrusel-fotos-hero"', 'vn-hero__flotante--arriba', 'vn-hero__flotante--abajo'], false)
            ->assertDontSee('vn-foto--', false);
    }

    public function test_la_pagina_welcome_de_laravel_ya_no_existe(): void
    {
        $this->assertFalse(view()->exists('welcome'));
        $this->get('/')->assertViewIs('publico.inicio.index');
    }
}
