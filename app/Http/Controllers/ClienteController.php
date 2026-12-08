<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\UniqueConstraintViolationException;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make([
            'estado' => $request->input('estado', 'Activo'),
            'buscar_por' => $request->input('buscar_por', 'nombre'),
            'busqueda' => $request->input('busqueda'),
        ], [
            'estado' => 'required|in:Activo,Inactivo,Todos',
            'buscar_por' => 'required|in:nombre,documento',
            'busqueda' => 'nullable|string|max:255',
        ], [
            'estado.in' => 'El estado seleccionado no es válido.',
            'buscar_por.in' => 'El criterio de búsqueda no es válido.',
            'busqueda.string' => 'Ingrese un texto de búsqueda válido.',
            'busqueda.max' => 'La búsqueda no puede superar los 255 caracteres.',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('clientes.index')
                ->withErrors($validator)
                ->withInput();
        }

        $datos = $validator->validated();

        $estado = $datos['estado'];
        $buscarPor = $datos['buscar_por'];
        $busqueda = trim($datos['busqueda'] ?? '');

        $consulta = Cliente::query();

        if ($estado !== 'Todos') {
            $consulta->where('estado_actividad', $estado);
        }

        if ($busqueda !== '') {

            if ($buscarPor === 'nombre') {

                $texto = addcslashes($busqueda, '\\%_');

                $consulta->where(
                    'nombre_completo',
                    'ilike',
                    '%' . $texto . '%'
                );

            } else {

                $consulta->where('numero_documento', $busqueda);

            }
        }

        $clientes = $consulta
            ->orderBy('nombre_completo')
            ->orderBy('id_cliente')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact(
            'clientes',
            'estado',
            'buscarPor',
            'busqueda'
        ));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([

            'nombre_completo' => [
                'required',
                'string',
                'max:255',
                'regex:/\A\p{L}[\p{L}\p{M} ]*\z/u',
            ],

            'numero_documento' => [
                'bail',
                'required',
                'string',
                'regex:/\A[0-9]+\z/',
                'max:10',
                'unique:clientes,numero_documento',
            ],

            'telefono' => [
                'required',
                'string',
                'regex:/\A[0-9]{1,10}\z/',
            ],

            'correo_electronico' => [
                'required',
                'email',
                'max:255',
            ],

        ], [

            'nombre_completo.required' =>
                'Debe ingresar el nombre completo.',

            'nombre_completo.regex' =>
                'El nombre completo solo puede contener letras y espacios.',

            'numero_documento.required' =>
                'Debe ingresar el número de documento.',

            'numero_documento.regex' =>
                'El número de documento solo puede contener números.',

            'numero_documento.max' =>
                'El número de documento no puede superar los 10 dígitos.',

            'numero_documento.unique' =>
                'Ya existe un cliente registrado con ese número de documento.',

            'telefono.required' =>
                'Debe ingresar el número de teléfono.',

            'telefono.regex' =>
                'El teléfono solo puede contener números y un máximo de 10 dígitos.',

            'correo_electronico.required' =>
                'Debe ingresar el correo electrónico.',

            'correo_electronico.email' =>
                'El correo electrónico no tiene un formato válido.',

            'max' =>
                'El campo supera la longitud permitida.',

            'string' =>
                'El campo debe contener texto válido.',

        ]);

        try {

            $cliente = Cliente::create($datos);

        } catch (UniqueConstraintViolationException $e) {

            return back()
                ->withInput()
                ->withErrors([
                    'numero_documento' =>
                        'Ya existe un cliente registrado con ese número de documento.',
                ]);

        }

        return redirect()
            ->route('clientes.create')
            ->with(
                'success',
                'Cliente registrado correctamente. ID asignado: '
                . $cliente->id_cliente
            );
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $datos = $request->validate([

            'nombre_completo' => [
                'required',
                'string',
                'max:255',
                'regex:/\A\p{L}[\p{L}\p{M} ]*\z/u',
            ],

            'telefono' => [
                'required',
                'string',
                'regex:/\A[0-9]{1,10}\z/',
            ],

            'correo_electronico' => [
                'required',
                'email',
                'max:255',
            ],

            'estado_actividad' => [
                'required',
                'in:Activo,Inactivo',
            ],

        ], [

            'nombre_completo.required' =>
                'Debe ingresar el nombre completo.',

            'nombre_completo.regex' =>
                'El nombre completo solo puede contener letras y espacios.',

            'telefono.required' =>
                'Debe ingresar el número de teléfono.',

            'telefono.regex' =>
                'El teléfono solo puede contener números y un máximo de 10 dígitos.',

            'correo_electronico.required' =>
                'Debe ingresar el correo electrónico.',

            'correo_electronico.email' =>
                'El correo electrónico no tiene un formato válido.',

            'estado_actividad.required' =>
                'Debe seleccionar el estado de actividad.',

            'estado_actividad.in' =>
                'El estado de actividad debe ser Activo o Inactivo.',

            'max' =>
                'El campo supera la longitud permitida.',

            'string' =>
                'El campo debe contener texto válido.',

        ]);

        $estadoAnterior = $cliente->estado_actividad;

        $cliente->nombre_completo = $datos['nombre_completo'];
        $cliente->telefono = $datos['telefono'];
        $cliente->correo_electronico = $datos['correo_electronico'];
        $cliente->estado_actividad = $datos['estado_actividad'];

        $cliente->save();

        $mensaje = 'Cliente actualizado correctamente.';

        if ($estadoAnterior !== $cliente->estado_actividad) {

            if ($cliente->estado_actividad === 'Inactivo') {

                $mensaje = 'Cliente inactivado correctamente. Su información permanece almacenada.';

            } else {

                $mensaje = 'Cliente reactivado correctamente.';

            }
        }

        return redirect()
            ->route('clientes.index')
            ->with('success', $mensaje);
    }
}