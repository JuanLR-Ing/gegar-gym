
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {

            DB::statement("
                ALTER TABLE public.clientes
                ADD CONSTRAINT clientes_numero_documento_check
                CHECK (numero_documento ~ '^[0-9]{1,10}$')
            ");

            DB::statement("
                ALTER TABLE public.users
                ADD CONSTRAINT users_numero_documento_check
                CHECK (numero_documento ~ '^[0-9]{1,10}$')
            ");

            DB::statement("
                ALTER TABLE public.clientes
                ALTER COLUMN numero_documento TYPE VARCHAR(10)
            ");

            DB::statement("
                ALTER TABLE public.users
                ALTER COLUMN numero_documento TYPE VARCHAR(10)
            ");

        });
    }

    public function down(): void
    {
        DB::transaction(function () {

            DB::statement("
                ALTER TABLE public.clientes
                DROP CONSTRAINT clientes_numero_documento_check
            ");

            DB::statement("
                ALTER TABLE public.users
                DROP CONSTRAINT users_numero_documento_check
            ");

            DB::statement("
                ALTER TABLE public.clientes
                ALTER COLUMN numero_documento TYPE VARCHAR(30)
            ");

            DB::statement("
                ALTER TABLE public.users
                ALTER COLUMN numero_documento TYPE VARCHAR(30)
            ");

        });
    }
};
