<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Crida tots els seeders de l'aplicació.
     */
    public function run(): void
    {
        $this->call([
            PokemonSeeder::class,
        ]);
    }
}
