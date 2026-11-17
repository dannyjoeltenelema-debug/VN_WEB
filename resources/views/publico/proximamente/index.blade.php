@extends('layouts.publico')

@section('titulo', $titulo)

@section('contenido')
    <section class="vn-seccion vn-seccion--hueso vn-cabecera-pagina">
        <div class="vn-contenedor vn-pila vn-pila--compacta">
            <x-encabezado-seccion nivel="h1" etiqueta="Próximamente" :titulo="$titulo">
                Estamos preparando esta sección. Muy pronto estará disponible.
            </x-encabezado-seccion>

            <div>
                <x-boton :href="route('inicio')" variante="secundario">Volver al inicio</x-boton>
            </div>
        </div>
    </section>
@endsection
