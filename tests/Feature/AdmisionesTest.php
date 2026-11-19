<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class AdmisionesTest extends TestCase
{
    public function test_el_inicio_muestra_los_cuatro_pasos_de_admision_en_orden(): void
    {
        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('id="admisiones"', false)
            ->assertSee('vn-seccion--ancla', false)
            ->assertSeeInOrder([
                'Así es el proceso de admisión',
                'Cuatro pasos para formar parte de la familia Vida Nueva.',
                'Solicita información',
                'Entrega la documentación',
                'Entrevista y evaluación',
                'Matrícula',
                '¿Tienes dudas sobre la admisión?',
            ])
            ->assertDontSee('[Pasos de ejemplo', false);
    }

    public function test_el_telefono_de_secretaria_es_un_enlace_tel_en_el_paso_y_en_la_franja(): void
    {
        $html = $this->get(route('inicio'))->getContent();

        $this->assertStringContainsString('<a href="tel:+593996066580">099 606 6580</a>', $html);
        $this->assertMatchesRegularExpression('/<a href="tel:\+593996066580" class="vn-boton vn-boton--contorno">\s*<i class="bi bi-telephone" aria-hidden="true"><\/i>\s*Llamar a Secretaría · 099 606 6580/', $html);
        $this->assertStringNotContainsString('Ver proceso completo y requisitos', $html);
    }

    public function test_la_pagina_de_admisiones_ya_no_existe(): void
    {
        $this->assertFalse(app('router')->has('admisiones'));
        $this->assertFalse(view()->exists('publico.admisiones.index'));
        $this->get('/admisiones')->assertNotFound();
    }

    public function test_los_enlaces_de_admisiones_apuntan_a_la_seccion_del_inicio_desde_cualquier_pagina(): void
    {
        $ancla = 'href="'.route('inicio').'#admisiones"';

        foreach (['inicio', 'nosotros', 'contacto', 'oferta-academica'] as $ruta) {
            $html = $this->get(route($ruta))->getContent();

            $this->assertMatchesRegularExpression('/<a href="'.preg_quote(route('inicio'), '/').'#admisiones" class="vn-navbar__enlace">Admisiones<\/a>/', $html, "Navbar en {$ruta}");
            $this->assertStringContainsString($ancla.' class="vn-footer__enlace">Admisiones', $html, "Footer en {$ruta}");
        }

        $this->get(route('oferta-academica.nivel', 'maternal'))->assertSee($ancla, false);
    }
}
