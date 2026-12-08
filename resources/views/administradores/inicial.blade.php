
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Configuración inicial - GEGAR GYM</title>

    <link rel="stylesheet"
          href="{{ asset('css/dashboard.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/login.css') }}">

</head>

<body>

    <main style="padding: 24px 0;">

        <div class="contenedor-login"
             style="max-width: 680px;">

            <div class="encabezado"
                 style="display: block; padding: 0;">

                <div class="logo">
                    GEGAR <span>GYM</span>
                </div>

                <h1>Configuración inicial</h1>

                <p>
                    No existen administradores registrados.
                    Cree la primera cuenta para comenzar
                    a utilizar el sistema.
                </p>

            </div>

            <section class="clientes-modulo"
                     style="padding: 20px 0 0; text-align: left;">

                @include('administradores.formulario', [
                    'accion' => route('administradores.inicial.store'),
                    'cancelar' => route('gegar.login')
                ])

            </section>

            <footer class="pie-login">

                <p>Sistema de gestión Gegar Gym</p>

            </footer>

        </div>

    </main>

</body>

</html>
