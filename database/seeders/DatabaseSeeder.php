<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command?->info(
            'Los administradores se registran desde GEGAR GYM.'
        );
    }
}
