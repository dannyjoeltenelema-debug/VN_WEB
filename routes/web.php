<?php

declare(strict_types=1);

use App\Http\Controllers\Publico\InicioController;
use App\Http\Controllers\Publico\PaginaController;
use Illuminate\Support\Facades\Route;

/*
| Sitio público
*/
Route::get('/', InicioController::class)->name('inicio');

Route::controller(PaginaController::class)->group(function (): void {
    Route::get('/nosotros', 'nosotros')->name('nosotros');
    Route::get('/exploradores', 'exploradores')->name('exploradores');
    Route::get('/sucursales', 'sucursales')->name('sucursales');
    Route::get('/admisiones', 'admisiones')->name('admisiones');
    Route::get('/oferta-academica', 'ofertaAcademica')->name('oferta-academica');
    Route::get('/oferta-academica/{nivel}', 'nivel')
        ->whereIn('nivel', array_keys(config('oferta_academica.niveles')))
        ->name('oferta-academica.nivel');
    Route::get('/contacto', 'contacto')->name('contacto');
});

/*
| Funcionalidades cuya interfaz se construye en la Fase 3: por ahora muestran "Próximamente".
*/
Route::view('/anuncios', 'publico.proximamente.index', ['titulo' => 'Anuncios'])->name('anuncios');
Route::view('/citas/agendar', 'publico.proximamente.index', ['titulo' => 'Agendar cita'])->name('citas.agendar');
Route::view('/trabaja-con-nosotros', 'publico.proximamente.index', ['titulo' => 'Trabaja con nosotros'])->name('trabaja-con-nosotros');
