@extends('components.layouts.base')
@section('titulo', 'productos_index')
@section('contenido')

    <h1 class="mb-4">Aquí se mostrará la relación de productos desde la VISTA</h1>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            @component('components.cart')
                @slot('titulo', 'productos en el carrito A')
                @slot('Descripcion', 5)
                @slot('imagen', asset('img/imagen_a.jpg'))
            @endcomponent
        </div>
        <div class="col-md-4">
            @component('components.cart')
                @slot('titulo', 'productos en el carrito B')
                @slot('Descripcion', 5)
                @slot('imagen', asset('img/imagen_b.jpg'))
            @endcomponent
        </div>
        <div class="col-md-4">
            @component('components.cart')
                @slot('titulo', 'productos en el carrito C')
                @slot('Descripcion', 5)
                @slot('imagen', asset('img/imagen_c.jpg'))
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            @component('components.cart')
                @slot('titulo', 'productos en el carrito D')
                @slot('Descripcion', 10)
                @slot('imagen', asset('img/imagen_d.jpg'))
            @endcomponent
        </div>
        <div class="col-md-4">
            @component('components.cart')
                @slot('titulo', 'productos en el carrito E')
                @slot('Descripcion', 15)
                @slot('imagen', asset('img/imagen_e.jpg'))
            @endcomponent
        </div>
        <div class="col-md-4">
            @component('components.cart')
                @slot('titulo', 'productos en el carrito F')
                @slot('Descripcion', 20)
                @slot('imagen', asset('img/imagen_f.jpg'))
            @endcomponent
        </div>
    </div>
</div>

@endsection
