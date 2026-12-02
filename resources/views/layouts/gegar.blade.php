<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantalla de inicio</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

    <div class="layout">


        <aside class="sidebar">

            <div class="titulo">
                <div>GEGAR <span>GYM</span></div>
            </div>


<nav class="contenedor-navegacion">

    <a href="{{ route('gegar.inicio') }}"
       class="seleccionado">
        <img src="{{ asset('icons/house.png') }}" alt="">
        Inicio
    </a>

    @php
        $modulos = [
            'Clientes' => [
                'icono' => 'user-group.png',
                'opciones' => [
                    'Registrar cliente',
                    'Consultar clientes',
                    'Modificar datos del cliente',
                ],
            ],
            'Membresías' => [
                'icono' => 'credit-card.png',
                'opciones' => [
                    'Registrar tipo de membresía',
                    'Modificar tipo de membresía',
                    'Registrar nueva membresía',
                    'Renovar membresía',
                    'Modificar membresía del cliente',
                    'Recordatorios por WhatsApp',
                ],
            ],
            'Pagos' => [
                'icono' => 'wallet-minimal.png',
                'opciones' => [
                    'Registrar pago de membresía',
                    'Consultar historial de pagos',
                    'Anular pago de membresía',
                ],
            ],
            'Inventario' => [
                'icono' => 'box.png',
                'opciones' => [
                    'Registrar producto',
                    'Modificar producto',
                    'Consultar inventario',
                    'Registrar ingreso de mercancía',
                    'Modificar ingreso de mercancía',
                ],
            ],
            'Ventas' => [
                'icono' => 'shopping-cart.png',
                'opciones' => [
                    'Registrar venta',
                    'Consultar historial de ventas',
                    'Anular venta',
                ],
            ],
            'Gastos' => [
                'icono' => 'receipt-pound-sterling.png',
                'opciones' => [
                    'Registrar gasto',
                    'Consultar gastos',
                    'Modificar gasto',
                ],
            ],

            'Reportes' => [
            'icono' => 'square-chart-gantt.png',
            'opciones' => [
            'Ingresos y ganancias',
            'Generar reporte diario',
            'Generar reporte semanal',
            'Generar reporte mensual',
            'Consultar nuevos miembros por periodo',
            'Identificar meses de mayor afiliación',
            ],
    ],

        ];
    @endphp

    @foreach ($modulos as $nombre => $modulo)

        <details class="modulo" name="menu-gegar">

            <summary>
                <img src="{{ asset('icons/' . $modulo['icono']) }}" alt="">
                <span>{{ $nombre }}</span>
                <span class="flecha"></span>
            </summary>

            <div class="submenu">

                @foreach ($modulo['opciones'] as $opcion)

                    <button type="button"
                            class="opcion-submenu"
                            data-modulo="{{ $nombre }}">
                        {{ $opcion }}
                    </button>

                @endforeach

            </div>

        </details>

    @endforeach

</nav>

<script>
    document.querySelectorAll('.opcion-submenu').forEach(function (opcion) {
        opcion.addEventListener('click', function () {

            document.querySelectorAll(
                '.contenedor-navegacion .seleccionado'
            ).forEach(function (elemento) {
                elemento.classList.remove('seleccionado');
            });

            opcion.classList.add('seleccionado');

            document.querySelector('.ubicacion span').textContent =
                opcion.dataset.modulo + ' / ' + opcion.textContent.trim();

        });
    });
</script>




        </aside>

        <header class="encabezado">

            <div class="ubicacion">
                <span>@yield('ubicacion', 'Inicio')</span>
            </div>

            <div class="sesion">


<details class="menu-usuario" id="menu-usuario">

    <summary class="perfil">
        <img src="{{ asset('icons/circle-user-round.png') }}" alt="">
        <span>{{ auth()->user()->username }}</span>
        <span class="flecha-usuario"></span>
    </summary>

    <div class="opciones-usuario">
        <button type="button" id="crear-admin">
            Crear usuario administrador
        </button>
    </div>

</details>

<script>
    document.getElementById('crear-admin').addEventListener('click', function () {

        document.querySelectorAll('.contenedor-navegacion .seleccionado')
            .forEach(function (elemento) {
                elemento.classList.remove('seleccionado');
            });

        document.querySelectorAll('.modulo[open]')
            .forEach(function (modulo) {
                modulo.open = false;
            });

        document.querySelector('.ubicacion span').textContent =
            'Crear usuario administrador';

        document.getElementById('menu-usuario').open = false;
    });
</script>


                <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
                </form>

            </div>

        </header>



<main class="contenido-principal">

    @yield('contenido')

</main>

<footer class="pie-sistema">

    <p>
        Copyright © 2026 – GEGAR GYM. Todos los derechos reservados.
    </p>

    <p>
        Sistema de gestión administrativa de gimnasios | Versión 1.0
    </p>

</footer>






    </div>



</body>
</html>