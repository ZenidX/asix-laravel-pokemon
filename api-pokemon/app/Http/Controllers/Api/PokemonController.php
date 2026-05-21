<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pokemon;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    /**
     * GET /api/pokemons
     * Llista tots els pokémons.
     */
    public function index()
    {
        // TODO (en classe, min 20-25):
        //   Retorna TOTS els pokémons. Laravel convertirà la col·lecció a JSON automàticament.
        //   Pista: Pokemon::all()
    }

    /**
     * POST /api/pokemons
     * Crea un nou pokémon.
     */
    public function store(Request $request)
    {
        // TODO (en classe, min 25-30):
        //   1) Valida les dades amb $request->validate([...])
        //      - nom: requerit, string, max 100
        //      - tipus: requerit, string, max 50
        //      - nivell: requerit, integer, entre 1 i 100
        //   2) Crea el pokémon amb Pokemon::create($dades)
        //   3) Retorna response()->json($pokemon, 201)
    }

    /**
     * GET /api/pokemons/{id}
     * Mostra un pokémon pel seu ID.
     */
    public function show(string $id)
    {
        // TODO (en classe, min 30-35):
        //   Retorna el pokémon amb aquest ID. Si no existeix, 404 automàtic.
        //   Pista: Pokemon::findOrFail($id)
    }

    /**
     * PUT/PATCH /api/pokemons/{id}
     * Actualitza un pokémon.
     */
    public function update(Request $request, string $id)
    {
        // TODO (alumne sol, min 45-55):
        //   1) Troba el pokémon: $pokemon = Pokemon::findOrFail($id);
        //   2) Valida amb regla 'sometimes' perquè els camps no siguin obligatoris
        //   3) $pokemon->update($dades);
        //   4) Retorna el pokémon actualitzat
    }

    /**
     * DELETE /api/pokemons/{id}
     * Elimina un pokémon.
     */
    public function destroy(string $id)
    {
        // TODO (alumne sol, min 45-55):
        //   1) Troba el pokémon: Pokemon::findOrFail($id)
        //   2) Crida ->delete()
        //   3) Retorna response()->noContent() (codi HTTP 204)
    }
}
