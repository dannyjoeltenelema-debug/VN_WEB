<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class CabecerasSeguridadTest extends TestCase
{
    public function test_las_paginas_publicas_envian_las_cabeceras_de_seguridad(): void
    {
        $this->get(route('inicio'))
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_la_politica_de_contenido_solo_permite_el_sitio_y_los_cdn_usados(): void
    {
        $politica = $this->get(route('inicio'))->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("default-src 'self'", $politica);
        $this->assertStringContainsString("script-src 'self' https://cdn.jsdelivr.net", $politica);
        $this->assertStringContainsString("media-src 'self'", $politica);
        $this->assertStringContainsString("frame-ancestors 'none'", $politica);
        $this->assertStringContainsString("object-src 'none'", $politica);
        $this->assertStringNotContainsString("'unsafe-inline'", $politica);
        $this->assertStringNotContainsString("'unsafe-eval'", $politica);
    }

    public function test_los_recursos_de_cdn_llevan_integrity_y_crossorigin(): void
    {
        $html = $this->get(route('inicio'))->getContent();

        preg_match_all('/<(?:link|script)[^>]+cdn\.jsdelivr\.net[^>]*>/', $html, $recursos);

        $this->assertCount(3, $recursos[0]);

        foreach ($recursos[0] as $etiqueta) {
            $this->assertMatchesRegularExpression('/integrity="sha384-[A-Za-z0-9+\/=]+"/', $etiqueta);
            $this->assertStringContainsString('crossorigin="anonymous"', $etiqueta);
        }
    }
}
