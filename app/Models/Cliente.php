<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $primaryKey = 'id_cliente';

    public $timestamps = false;

    protected $fillable = [
        'nombre_completo',
        'numero_documento',
        'telefono',
        'correo_electronico',
    ];

    protected function casts(): array
    {
        return [
            'fecha_registro' => 'date',
        ];
    }
}