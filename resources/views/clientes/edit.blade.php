@extends('layouts.gegar')

@section('ubicacion', 'Clientes / Modificar datos del cliente')

@section('contenido')

<section class="clientes-modulo">

    <div class="panel-dashboard">

        <h2>Modificar datos del cliente</h2>

        @if ($errors->any())

            <div class="clientes-error" role="alert">

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>

        @endif

        <form method="POST"
              action="{{ route('clientes.update', $cliente) }}"
              class="clientes-formulario"
              data-estado-original="{{ $cliente->estado_actividad }}"
              onsubmit="return confirmarEdicionCliente(this);">

            @csrf
            @method('PUT')

            <div class="clientes-campo campo-completo">

                <label for="nombre_completo">
                    Nombre completo *
                </label>

                <input
                    type="text"
                    name="nombre_completo"
                    id="nombre_completo"
                    value="{{ old('nombre_completo', $cliente->nombre_completo) }}"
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
                    Número de documento
                </label>

                <input
                    type="text"
                    id="numero_documento"
                    value="{{ $cliente->numero_documento }}"
                    readonly
                    class="clientes-solo-lectura"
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
                    value="{{ old('telefono', $cliente->telefono) }}"
                    placeholder="Ingrese el teléfono"
                    inputmode="numeric"
                    maxlength="10"
                    pattern="[0-9]{1,10}"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                    title="Ingrese únicamente números, máximo 10 dígitos."
                    required
                >

            </div>

            <div class="clientes-campo">

                <label for="correo_electronico">
                    Correo electrónico *
                </label>

                <input
                    type="email"
                    name="correo_electronico"
                    id="correo_electronico"
                    value="{{ old('correo_electronico', $cliente->correo_electronico) }}"
                    placeholder="Ingrese el correo electrónico"
                    maxlength="255"
                    required
                >

            </div>

            <div class="clientes-campo">

                <label for="estado_actividad">
                    Estado de actividad *
                </label>

                <select name="estado_actividad"
                        id="estado_actividad"
                        required>

                    <option value="Activo"
                        @selected(old('estado_actividad', $cliente->estado_actividad) === 'Activo')>

                        Activo

                    </option>

                    <option value="Inactivo"
                        @selected(old('estado_actividad', $cliente->estado_actividad) === 'Inactivo')>

                        Inactivo

                    </option>

                </select>

            </div>

            <div class="clientes-informacion campo-completo">

                <div>

                    <label>ID del cliente</label>

                    <p>{{ $cliente->id_cliente }}</p>

                </div>

                <div>

                    <label>Fecha de registro</label>

                    <p>
                        {{ $cliente->fecha_registro->format('d/m/Y') }}
                    </p>

                </div>

                <div>

                    <label>Estado actual</label>

                    <p>

                        <span class="clientes-estado {{ $cliente->estado_actividad === 'Activo' ? 'activo' : 'inactivo' }}">

                            {{ $cliente->estado_actividad }}

                        </span>

                    </p>

                </div>

            </div>

            <div class="clientes-botones campo-completo">

                <a href="{{ route('clientes.index') }}"
                   class="clientes-btn secundario">

                    Cancelar

                </a>

                <button type="submit"
                        class="clientes-btn principal">

                    Guardar cambios

                </button>

            </div>

        </form>

    </div>

</section>

<script>

    function confirmarEdicionCliente(formulario) {

        const estadoOriginal = formulario.dataset.estadoOriginal;

        const estadoNuevo =
            formulario.elements.estado_actividad.value;

        if (estadoOriginal !== estadoNuevo) {

            if (estadoNuevo === 'Inactivo') {

                return confirm(
                    '¿Está seguro de inactivar este cliente? ' +
                    'Dejará de aparecer en el listado de activos, ' +
                    'pero su información permanecerá almacenada.'
                );

            }

            return confirm(
                '¿Está seguro de reactivar este cliente? ' +
                'Volverá a aparecer en el listado de activos.'
            );

        }

        return confirm(
            '¿Está seguro de guardar los cambios del cliente?'
        );

    }

</script>

@endsection