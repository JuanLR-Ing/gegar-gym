@extends('layouts.gegar')

@section('ubicacion', 'Clientes / Registrar cliente')

@section('contenido')

<section class="clientes-modulo">

    <div class="panel-dashboard">

        <h2>Registrar cliente</h2>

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
              action="{{ route('clientes.store') }}"
              class="clientes-formulario">

            @csrf

            <div class="clientes-campo campo-completo">

                <label for="nombre_completo">
                    Nombre completo *
                </label>

                <input
                    type="text"
                    name="nombre_completo"
                    id="nombre_completo"
                    value="{{ old('nombre_completo') }}"
                    placeholder="Ingrese el nombre completo"
                    maxlength="255"
                    pattern="\p{L}[\p{L}\p{M} ]*"
                    oninput="this.value = this.value.replace(/[^\p{L}\p{M} ]/gu, '')"
                    title="Ingrese únicamente letras y espacios."
                    required
                >

            </div>

            <div class="clientes-campo">

                <label for="numero_documento">
                    Número de documento *
                </label>

                <input
                    type="text"
                    name="numero_documento"
                    id="numero_documento"
                    value="{{ old('numero_documento') }}"
                    placeholder="Ingrese el documento"
                    inputmode="numeric"
                    maxlength="30"
                    pattern="[0-9]+"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    title="Ingrese únicamente números."
                    required
                >

            </div>

            <div class="clientes-campo">

                <label for="telefono">
                    Teléfono *
                </label>

                <input
                    type="tel"
                    name="telefono"
                    id="telefono"
                    value="{{ old('telefono') }}"
                    placeholder="Ingrese el teléfono"
                    inputmode="numeric"
                    maxlength="10"
                    pattern="[0-9]{1,10}"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                    title="Ingrese únicamente números, máximo 10 dígitos."
                    required
                >

            </div>

            <div class="clientes-campo campo-completo">

                <label for="correo_electronico">
                    Correo electrónico *
                </label>

                <input
                    type="email"
                    name="correo_electronico"
                    id="correo_electronico"
                    value="{{ old('correo_electronico') }}"
                    placeholder="Ingrese el correo electrónico"
                    maxlength="255"
                    required
                >

            </div>

            <div class="clientes-informacion campo-completo">

                <div>

                    <label>ID del cliente</label>

                    <p>Generado automáticamente</p>

                </div>

                <div>

                    <label>Estado inicial</label>

                    <p>Activo</p>

                </div>

                <div>

                    <label>Fecha de registro</label>

                    <p>Generada automáticamente</p>

                </div>

            </div>

            <div class="clientes-botones campo-completo">

                <a href="{{ route('clientes.index') }}"
                   class="clientes-btn secundario">

                    Cancelar

                </a>

                <button type="submit"
                        class="clientes-btn principal">

                    Registrar cliente

                </button>

            </div>

        </form>

    </div>

</section>

@endsection