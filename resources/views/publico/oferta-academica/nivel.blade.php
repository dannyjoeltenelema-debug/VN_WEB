{{--
    Página de un nivel educativo (/oferta-academica/{nivel}). Una sola plantilla para los 4 niveles.
    Contenido: config/oferta_academica.php. Medios: config/fotos.php → niveles.{nivel}.
    Los bloques que el nivel no tiene (etapas, figuras, producción) no se muestran.
--}}
@extends('layouts.publico')

@section('titulo', $nivel['nombre'])
@section('descripcion', $nivel['frase'].' '.$nivel['bajada'])

@push('estilos')
    <link rel="stylesheet" href="{{ asset('css/paginas/nivel.css') }}">
@endpush

@section('contenido')
    <x-nivel.portada :nivel="$nivel" />

    <x-nivel.aprenden :nivel="$nivel" />

    @if ($nivel['etapas'])
        <x-nivel.etapas :nivel="$nivel" />
    @endif

    @if ($nivel['figuras'])
        <x-nivel.figuras :nivel="$nivel" />
    @endif

    <x-nivel.galeria :nivel="$nivel" :gris="! $nivel['etapas'] && ! $nivel['figuras']" />

    <x-nivel.valores :nivel="$nivel" />

    <x-nivel.cierre :otros-niveles="$otrosNiveles" />
@endsection
