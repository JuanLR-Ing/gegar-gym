@extends('layouts.gegar')

@section('ubicacion', 'Clientes / Consultar clientes')

@section('contenido')

<section class="clientes-modulo">

    <div class="panel-dashboard">

        <h2>Consultar clientes</h2>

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

        <form method="GET"
              action="{{ route('clientes.index') }}"
              class="clientes-buscador">

            <div class="clientes-campo">

                <label for="buscar_por">
                    Buscar por
                </label>

                <select name="buscar_por" id="buscar_por">

                    <option value="nombre"
                        @selected($buscarPor === 'nombre')>

                        Nombre del cliente

                    </option>

                    <option value="documento"
                        @selected($buscarPor === 'documento')>

                        Número de documento

                    </option>

                </select>

            </div>

            <div class="clientes-campo">

                <label for="busqueda">
                    Búsqueda
                </label>

                <input
                    type="text"
                    name="busqueda"
                    id="busqueda"
                    value="{{ $busqueda }}"
                    placeholder="Ingrese nombre o documento"
                    maxlength="255"
                >

            </div>

            <div class="clientes-campo">

                <label for="estado">
                    Estado del cliente
                </label>

                <select name="estado" id="estado">

                    <option value="Activo"
                        @selected($estado === 'Activo')>

                        Activos

                    </option>

                    <option value="Inactivo"
                        @selected($estado === 'Inactivo')>

                        Inactivos

                    </option>

                    <option value="Todos"
                        @selected($estado === 'Todos')>

                        Todos

                    </option>

                </select>

            </div>

            <button type="submit"
                    class="clientes-btn principal">

                Buscar

            </button>

            <a href="{{ route('clientes.index') }}"
               class="clientes-btn secundario">

                Limpiar

            </a>

        </form>

        <div class="clientes-tabla-contenedor">

            <table class="clientes-tabla">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nombre completo</th>
                        <th>Documento</th>
                        <th>Teléfono</th>
                        <th>Correo electrónico</th>
                        <th>Estado</th>
                        <th>Fecha de registro</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($clientes as $cliente)

                        <tr>

                            <td>
                                {{ $cliente->id_cliente }}
                            </td>

                            <td>
                                {{ $cliente->nombre_completo }}
                            </td>

                            <td>
                                {{ $cliente->numero_documento }}
                            </td>

                            <td>
                                {{ $cliente->telefono }}
                            </td>

                            <td>
                                {{ $cliente->correo_electronico }}
                            </td>

                            <td>

                                <span class="clientes-estado {{ $cliente->estado_actividad === 'Activo' ? 'activo' : 'inactivo' }}">

                                    {{ $cliente->estado_actividad }}

                                </span>

                            </td>

                            <td>
                                {{ $cliente->fecha_registro->format('d/m/Y') }}
                            </td>

                            <td>

                                <div class="clientes-acciones">

                                    <a href="{{ route('clientes.edit', $cliente) }}"
                                       class="clientes-btn secundario">

                                        Editar

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="clientes-vacio">

                                @if ($busqueda !== '')

                                    No se encontraron clientes con los criterios seleccionados.

                                @elseif ($estado === 'Activo')

                                    No hay clientes activos registrados.

                                @elseif ($estado === 'Inactivo')

                                    No hay clientes inactivos registrados.

                                @else

                                    No hay clientes registrados.

                                @endif

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="clientes-paginacion">

            <span>
                Clientes encontrados: {{ $clientes->total() }}
            </span>

            <div class="clientes-acciones">

                @if (!$clientes->onFirstPage())

                    <a href="{{ $clientes->previousPageUrl() }}"
                       class="clientes-btn secundario">

                        Anterior

                    </a>

                @endif

                <span>

                    Página {{ $clientes->currentPage() }}
                    de {{ $clientes->lastPage() }}

                </span>

                @if ($clientes->hasMorePages())

                    <a href="{{ $clientes->nextPageUrl() }}"
                       class="clientes-btn secundario">

                        Siguiente

                    </a>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection