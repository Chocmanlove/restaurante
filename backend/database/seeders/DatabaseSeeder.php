<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([SalonSeeder::class, CartaSeeder::class, ImagenSeeder::class, LocalSeeder::class, AjusteReservaSeeder::class, PersonalSeeder::class]);
    }
}
