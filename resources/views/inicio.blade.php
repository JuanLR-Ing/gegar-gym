
@extends('layouts.gegar')

@section('ubicacion', 'Inicio')

@section('contenido')

<section id="panel-inicio" class="panel-inicio">

    <div class="panel-dashboard">

        <h2>Alertas de vencimiento de membresías</h2>

        <div class="contenedor-alertas">

            <div class="alerta-membresia alerta-amarilla">

                <h3>Próximas a vencer</h3>

                <p>Pendiente de implementación.</p>

            </div>

            <div class="alerta-membresia alerta-roja">

                <h3>Vencidas</h3>

                <p>Pendiente de implementación.</p>

            </div>

        </div>

    </div>

<div class="panel-dashboard">

    <h2>Productos por agotarse</h2>

    <div class="panel-productos">

        <img src="{{ asset('icons/box.png') }}" alt="">

        <p>Pendiente de implementación.</p>

    </div>

</div>

</section>

<script>
    document.querySelectorAll('.opcion-submenu, #crear-admin')
        .forEach(function (opcion) {
            opcion.addEventListener('click', function () {
                document.getElementById('panel-inicio').hidden = true;
            });
        });
</script>

@endsection
