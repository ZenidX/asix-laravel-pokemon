<?php

namespace Database\Seeders;

use App\Models\Pokemon;
use Illuminate\Database\Seeder;

class PokemonSeeder extends Seeder
{
    /**
     * Omple la taula pokemons amb 5 pokémons clàssics.
     */
    public function run(): void
    {
        $pokemons = [
            ['nom' => 'Pikachu',    'tipus' => 'Elèctric', 'nivell' => 25],
            ['nom' => 'Charmander', 'tipus' => 'Foc',      'nivell' => 10],
            ['nom' => 'Squirtle',   'tipus' => 'Aigua',    'nivell' => 10],
            ['nom' => 'Bulbasaur',  'tipus' => 'Planta',   'nivell' => 10],
            ['nom' => 'Mewtwo',     'tipus' => 'Psíquic',  'nivell' => 70],
        ];

        foreach ($pokemons as $p) {
            Pokemon::create($p);
        }
    }
}
