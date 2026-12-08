<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdministradorRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->routeIs('administradores.inicial.store')) {
            return $this->user() === null
                && ! User::query()->exists();
        }

        return $this->routeIs('administradores.store')
            && $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        foreach (['name', 'numero_documento'] as $campo) {
            $valor = $this->input($campo);

            if (is_string($valor)) {
                $this->merge([
                    $campo => trim($valor),
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'name' => [
                'bail',
                'required',
                'string',
                'max:255',
            ],

            'username' => [
                'bail',
                'required',
                'string',
                'regex:/\A[A-Za-z0-9]+\z/',
                'min:4',
                'max:30',
                Rule::unique('users', 'username'),
            ],

            'numero_documento' => [
                'bail',
                'required',
                'string',
                'regex:/\A[0-9]+\z/',
                'max:10',
            Rule::unique('users', 'numero_documento'),
            ],

            'telefono' => [
                'bail',
                'required',
                'string',
                'regex:/\A[0-9]{10}\z/',
            ],

            'password' => [
                'bail',
                'required',
                'string',
                'min:8',
                function ($attribute, $value, $fail) {
                    if (config('hashing.driver') === 'bcrypt'
                        && strlen($value) > 72) {
                        $fail('La contraseña excede la longitud máxima permitida.');
                    }
                },
            ],

            'password_confirmation' => [
                'bail',
                'required',
                'string',
                'same:password',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' =>
                'Debe diligenciar todos los campos.',

            'string' =>
                'El valor ingresado no es válido.',

            'name.max' =>
                'El nombre completo no puede superar los 255 caracteres.',

            'username.regex' =>
                'El nombre de usuario solo puede contener letras y números.',

            'username.min' =>
                'El nombre de usuario debe tener entre 4 y 30 caracteres.',

            'username.max' =>
                'El nombre de usuario debe tener entre 4 y 30 caracteres.',

            'username.unique' =>
                'El nombre de usuario ya está registrado.',

            'numero_documento.regex' =>
                'El número de identificación solo puede contener números.',

            'numero_documento.max' =>
                'El número de identificación no puede superar los 10 dígitos.',

            'numero_documento.unique' =>
                'El número de identificación ya está registrado.',

            'telefono.regex' =>
                'El número de teléfono debe contener exactamente 10 dígitos.',

            'password.min' =>
                'La contraseña debe tener al menos 8 caracteres.',

            'password_confirmation.same' =>
                'La contraseña y su confirmación no coinciden.',
        ];
    }
}
