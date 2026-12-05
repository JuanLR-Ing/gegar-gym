<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEGAR GYM</title>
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
               class="{{ request()->routeIs('gegar.inicio') ? 'seleccionado' : '' }}">

                <img src="{{ asset('icons/house.png') }}" alt="">
                Inicio

            </a>

            @php

                $enClientes = request()->routeIs('clientes.*');

                $opcionCliente = match (true) {

                    request()->routeIs('clientes.create') =>
                        'Registrar cliente',

                    request()->routeIs('clientes.index', 'clientes.edit') =>
                        'Consultar clientes',

                    default => null,
                };

                $rutasClientes = [

                    'Registrar cliente' =>
                        route('clientes.create'),

                    'Consultar clientes' =>
                        route('clientes.index'),

                ];

                $modulos = [

                    'Clientes' => [
                        'icono' => 'user-group.png',
                        'opciones' => [
                            'Registrar cliente',
                            'Consultar clientes',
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

                <details class="modulo"
                         name="menu-gegar"
                         @if ($nombre === 'Clientes' && $enClientes) open @endif>

                    <summary>

                        <img src="{{ asset('icons/' . $modulo['icono']) }}" alt="">

                        <span>{{ $nombre }}</span>

                        <span class="flecha"></span>

                    </summary>

                    <div class="submenu">

                        @foreach ($modulo['opciones'] as $opcion)

                            @if ($nombre === 'Clientes')

                                <a href="{{ $rutasClientes[$opcion] }}"
                                   class="opcion-submenu {{ $opcionCliente === $opcion ? 'seleccionado' : '' }}">

                                    {{ $opcion }}

                                </a>

                            @else

                                <button type="button"
                                        class="opcion-submenu"
                                        data-modulo="{{ $nombre }}">

                                    {{ $opcion }}

                                </button>

                            @endif

                        @endforeach

                    </div>

                </details>

            @endforeach

        </nav>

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

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit">
                    Cerrar sesión
                </button>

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

<script>

    function limpiarSeleccionMenu() {

        document.querySelectorAll(
            '.contenedor-navegacion .seleccionado'
        ).forEach(function (elemento) {

            elemento.classList.remove('seleccionado');

        });

    }

    function ocultarContenidoActual() {

        document.querySelectorAll(
            '#panel-inicio, .clientes-modulo'
        ).forEach(function (panel) {

            panel.hidden = true;

        });

    }

    document.querySelectorAll('button.opcion-submenu')
        .forEach(function (opcion) {

            opcion.addEventListener('click', function () {

                limpiarSeleccionMenu();

                opcion.classList.add('seleccionado');

                document.querySelector('.ubicacion span').textContent =
                    opcion.dataset.modulo + ' / ' + opcion.textContent.trim();

                ocultarContenidoActual();

            });

        });

    document.getElementById('crear-admin')
        .addEventListener('click', function () {

            limpiarSeleccionMenu();

            document.querySelectorAll('.modulo[open]')
                .forEach(function (modulo) {

                    modulo.open = false;

                });

            document.querySelector('.ubicacion span').textContent =
                'Crear usuario administrador';

            document.getElementById('menu-usuario').open = false;

            ocultarContenidoActual();

        });

</script>

</body>
</html>