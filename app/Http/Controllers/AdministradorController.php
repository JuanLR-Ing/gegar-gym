<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdministradorRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AdministradorController extends Controller
{
    public function createInitial(Request $request)
    {
        abort_if(
            $request->user() !== null ||
            User::query()->exists(),
            403,
            'El registro inicial de administradores no está disponible.'
        );

        return view('administradores.inicial');
    }

    public function storeInitial(
        StoreAdministradorRequest $request
    ) {
        $administrador = $this->registrarAdministrador(
            $request,
            true
        );

        return redirect()
            ->route('gegar.login')
            ->with(
                'success',
                'Usuario administrador creado correctamente. '
                . 'Identificador: '
                . $administrador->id
                . '.'
            );
    }

    public function create(Request $request)
    {
        abort_unless(
            $request->user() !== null,
            403
        );

        return view('administradores.create');
    }

    public function store(
        StoreAdministradorRequest $request
    ) {
        $administrador = $this->registrarAdministrador(
            $request,
            false
        );

        return redirect()
            ->route('administradores.create')
            ->with(
                'success',
                'Usuario administrador creado correctamente. '
                . 'Identificador: '
                . $administrador->id
                . '.'
            );
    }

    private function registrarAdministrador(
        StoreAdministradorRequest $request,
        bool $registroInicial
    ): User {
        $datos = $request->validated();

        $passwordHash = Hash::make(
            $datos['password']
        );

        try {
            return DB::transaction(function () use (
                $request,
                $datos,
                $passwordHash,
                $registroInicial
            ) {
                DB::statement(
                    'LOCK TABLE users IN SHARE ROW EXCLUSIVE MODE'
                );

                if ($registroInicial) {
                    abort_if(
                        $request->user() !== null ||
                        User::query()->exists(),
                        403,
                        'El registro inicial de administradores no está disponible.'
                    );
                } else {
                    abort_unless(
                        $request->user() !== null &&
                        User::whereKey(
                            $request->user()->id
                        )->exists(),
                        403
                    );
                }

                if (
                    User::where(
                        'username',
                        $datos['username']
                    )->exists()
                ) {
                    throw ValidationException::withMessages([
                        'username' =>
                            'El nombre de usuario ya está registrado.',
                    ]);
                }

                if (
                    User::where(
                        'numero_documento',
                        $datos['numero_documento']
                    )->exists()
                ) {
                    throw ValidationException::withMessages([
                        'numero_documento' =>
                            'El número de identificación ya está registrado.',
                    ]);
                }

                return User::create([
                    'name' => $datos['name'],
                    'username' => $datos['username'],
                    'numero_documento' =>
                        $datos['numero_documento'],
                    'telefono' => $datos['telefono'],
                    'password' => $passwordHash,
                ]);
            });
        } catch (QueryException $exception) {
            Log::error(
                'Error al registrar usuario administrador.',
                [
                    'sqlstate' =>
                        $exception->errorInfo[0] ?? null,
                ]
            );

            throw ValidationException::withMessages([
                'registro' =>
                    'No fue posible crear el usuario administrador. Inténtelo nuevamente.',
            ]);
        }
    }
}
