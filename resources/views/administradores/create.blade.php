
@extends('layouts.gegar')

@section('ubicacion', 'Crear usuario administrador')

@section('contenido')

<section class="clientes-modulo administradores-modulo">

    <div class="panel-dashboard">

        <h2>Crear usuario administrador</h2>

        <p class="clientes-descripcion">
            Diligencie los datos para registrar un nuevo
            administrador del sistema.
        </p>

        @include('administradores.formulario', [
            'accion' => route('administradores.store'),
            'cancelar' => route('gegar.inicio')
        ])

    </div>

</section>

@endsection
