
@if (session('success'))
    <div class="clientes-exito" role="status">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="clientes-error" role="alert">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST"
      action="{{ $accion }}"
      class="clientes-formulario">

    @csrf

    <div class="clientes-campo campo-completo">

        <label for="name">
            Nombre completo *
        </label>

        <input
            type="text"
            name="name"
            id="name"
            value="{{ old('name') }}"
            placeholder="Ingrese el nombre completo"
            maxlength="255"
            autocomplete="name"
            required
        >

    </div>

    <div class="clientes-campo">

        <label for="username">
            Nombre de usuario *
        </label>

        <input
            type="text"
            name="username"
            id="username"
            value="{{ old('username') }}"
            placeholder="Ingrese el nombre de usuario"
            minlength="4"
            maxlength="30"
            pattern="[A-Za-z0-9]+"
            title="Ingrese entre 4 y 30 letras o números, sin espacios."
            autocomplete="off"
            autocapitalize="none"
            spellcheck="false"
            required
        >

    </div>

    <div class="clientes-campo">

        <label for="numero_documento">
            Número de identificación *
        </label>

    <input
        type="text"
        name="numero_documento"
        id="numero_documento"
        value="{{ old('numero_documento') }}"
        placeholder="Ingrese el número de identificación"
        inputmode="numeric"
        maxlength="10"
        pattern="[0-9]{1,10}"
        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
        title="Ingrese únicamente números, máximo 10 dígitos."
        required
    >

    </div>

    <div class="clientes-campo campo-completo">

        <label for="telefono">
            Número de teléfono *
        </label>

        <input
            type="tel"
            name="telefono"
            id="telefono"
            value="{{ old('telefono') }}"
            placeholder="Ingrese los 10 dígitos del teléfono"
            inputmode="numeric"
            maxlength="10"
            pattern="[0-9]{10}"
            title="El teléfono debe contener exactamente 10 dígitos."
            autocomplete="tel-national"
            required
        >

    </div>

    <div class="clientes-campo">

        <label for="password">
            Contraseña *
        </label>

        <input
            type="password"
            name="password"
            id="password"
            placeholder="Mínimo 8 caracteres"
            minlength="8"
            autocomplete="new-password"
            required
        >

    </div>

    <div class="clientes-campo">

        <label for="password_confirmation">
            Confirmar contraseña *
        </label>

        <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            placeholder="Confirme la contraseña"
            minlength="8"
            autocomplete="new-password"
            required
        >

    </div>

    <div class="clientes-informacion campo-completo">

        <div>
            <label>ID del administrador</label>
            <p>Generado automáticamente</p>
        </div>

    </div>

    <div class="clientes-botones campo-completo">

        <a href="{{ $cancelar }}"
           class="clientes-btn secundario">
            Cancelar
        </a>

        <button type="submit"
                class="clientes-btn principal">
            Crear administrador
        </button>

    </div>

</form>
