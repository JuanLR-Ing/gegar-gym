<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id('id_cliente');
            $table->string('nombre_completo', 255);
            $table->string('numero_documento', 30)->unique();
            $table->string('telefono', 30);
            $table->string('correo_electronico', 255);
            $table->enum('estado_actividad', ['Activo', 'Inactivo'])
                  ->default('Activo');
            $table->date('fecha_registro')
                  ->default(DB::raw('CURRENT_DATE'));
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};