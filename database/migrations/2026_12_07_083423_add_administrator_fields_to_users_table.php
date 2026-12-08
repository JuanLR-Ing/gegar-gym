
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('numero_documento', 30)
                ->nullable()
                ->unique();

            $table->string('telefono', 10)
                ->nullable();

            $table->string('email', 255)
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email', 255)
                ->nullable(false)
                ->change();

            $table->dropUnique(['numero_documento']);

            $table->dropColumn([
                'numero_documento',
                'telefono',
            ]);
        });
    }
};
