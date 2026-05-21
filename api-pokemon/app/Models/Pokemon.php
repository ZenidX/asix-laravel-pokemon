<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pokemon extends Model
{
    use HasFactory;

    /**
     * Nom de la taula a la BD.
     * Per defecte Laravel buscaria "pokemen" (plural anglès estrany del singular Pokemon),
     * així que li ho diem explícitament.
     */
    protected $table = 'pokemons';

    /**
     * Camps que es poden assignar massivament amb create() o update().
     */
    protected $fillable = [
        'nom',
        'tipus',
        'nivell',
    ];

    /**
     * Conversió automàtica de tipus.
     */
    protected $casts = [
        'nivell' => 'integer',
    ];
}
