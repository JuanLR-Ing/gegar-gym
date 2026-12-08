<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <main>

        <div class="contenedor-login">

            <div class="encabezado">
                <div class="logo">
                    GEGAR <span>GYM</span>
                </div>
                
                <h1>Iniciar sesión</h1>
                <p>Accede al sistema de gestión Gegar Gym</p>
            </div>



@if (session('success'))

    <div role="status"
         style="background: #dcfce7;
                color: #166534;
                padding: 12px;
                border-radius: 8px;
                margin-bottom: 20px;">

        {{ session('success') }}

    </div>

@endif

<form class="formulario" id="formulario-login"
      method="POST" action="{{ route('login.store') }}" novalidate>

    @csrf

    <div id="errores-login" role="alert"
         style="background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; font-size: 14px; white-space: pre-line;"
         @if (!$errors->any()) hidden @endif>

        @php
            $mensajes = [
                __('auth.failed') => 'Nombre de usuario o contraseña incorrectos.',
                __('validation.required', ['attribute' => 'username']) => 'El nombre de usuario es obligatorio.',
                __('validation.required', ['attribute' => 'password']) => 'La contraseña es obligatoria.',
            ];
        @endphp

        @foreach ($errors->all() as $error)
            <div>{{ $mensajes[$error] ?? $error }}</div>
        @endforeach
    </div>

    <div class="campo">
        <label for="username">
            Nombre de usuario <span>*</span>
        </label>

        <div class="contenedor-input">
            <img src="{{ asset('icons/user.png') }}" alt="">

            <input type="text"
                   id="username"
                   name="username"
                   value="{{ old('username') }}"
                   placeholder="Ingrese su nombre de usuario"
                   autocomplete="username"
                   autocapitalize="none"
                   spellcheck="false"
                   required>
        </div>
    </div>

    <div class="campo">
        <label for="password">
            Contraseña <span>*</span>
        </label>

        <div class="contenedor-input campo-password">
            <img src="{{ asset('icons/lock.png') }}" alt="">

            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Ingrese su contraseña"
                   autocomplete="current-password"
                   required>

            <button type="button"
                    aria-label="Mostrar contraseña"
                    onclick="
                        const campo = document.getElementById('password');
                        campo.type = campo.type === 'password' ? 'text' : 'password';
                        this.setAttribute('aria-label', campo.type === 'text' ? 'Ocultar contraseña' : 'Mostrar contraseña');
                    ">
                <img src="{{ asset('icons/eye.png') }}" alt="">
            </button>
        </div>
    </div>
<a href="#">¿Olvidó su contraseña?</a>

<button type="submit">Iniciar sesión</button>

</form>

@if ($registroInicialDisponible ?? false)

    <div style="margin-top: 20px;">

        <p style="color: #64748b; font-size: 14px;">
            No existen administradores registrados.
        </p>

        <a href="{{ route('administradores.inicial.create') }}"
           style="color: #17253a; font-weight: bold;">

            Crear primer administrador

        </a>

    </div>

@endif

<script>
    const formulario = document.getElementById('formulario-login');
    const usuario = document.getElementById('username');
    const contrasena = document.getElementById('password');
    const errores = document.getElementById('errores-login');

    const pegadoInvalido = new Set();

    function mostrarErrores(mensajes) {
        errores.textContent = mensajes.join('\n');
        errores.hidden = mensajes.length === 0;
    }

    [usuario, contrasena].forEach(function (campo) {
        campo.addEventListener('input', function () {
            pegadoInvalido.delete(campo);
            mostrarErrores([]);
        });

        campo.addEventListener('paste', function (evento) {
            const texto = evento.clipboardData.getData('text');

            if (/[\r\n\t]/.test(texto)) {
                evento.preventDefault();
                pegadoInvalido.add(campo);
                mostrarErrores([
                    'La entrada no puede contener tabulaciones ni saltos de línea.'
                ]);
            }
        });
    });

    formulario.addEventListener('submit', function (evento) {
        const mensajes = [];
        const nombre = usuario.value;
        const clave = contrasena.value;

        if (nombre === '') {
            mensajes.push('El nombre de usuario es obligatorio.');
        } else if (/\s/.test(nombre)) {
            mensajes.push('El nombre de usuario no puede contener espacios.');
        } else if (/[^A-Za-z0-9]/.test(nombre)) {
            mensajes.push('El nombre de usuario solo puede contener letras y números.');
        } else if (nombre.length < 4 || nombre.length > 30) {
            mensajes.push('El nombre de usuario debe tener entre 4 y 30 caracteres.');
        }

        if (clave === '') {
            mensajes.push('La contraseña es obligatoria.');
        }

        if (pegadoInvalido.size > 0) {
            mensajes.push('Corrija la entrada que contiene caracteres no permitidos.');
        }

        if (mensajes.length > 0) {
            evento.preventDefault();
            mostrarErrores(mensajes);
        } else {
            mostrarErrores([]);
        }
    });
</script>



            <footer class="pie-login">
                <p>Sistema de gestión Gegar Gym</p>
            </footer>
            

            




        </div>


    </main>

</body>
</html>