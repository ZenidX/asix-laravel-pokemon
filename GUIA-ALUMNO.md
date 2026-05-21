# Guia de l'alumne — API Laravel en 1 hora

> Aquest document explica, pas a pas, el que has de fer durant la classe.
> Si et perds, mira la **chuleta** [`CHEATSHEET.md`](CHEATSHEET.md).

---

## Abans de començar

- **XAMPP** ha d'estar instal·lat a `D:\xampp` amb **Apache** i **MySQL** engegats.
- Has d'haver copiat la carpeta `Laravel/` al teu disc.

> 💡 Si tens XAMPP en una altra ubicació, substitueix `D:\xampp\php\php.exe` per la teva ruta a `php.exe` en totes les comandes.

---

## Pas 1 — Crear la base de dades (1 min)

1. Obre **phpMyAdmin** (http://localhost/phpmyadmin).
2. Clica **Bases de dades** → **Crea una base de dades**.
3. Nom: `api_pokemon` · Collation: `utf8mb4_unicode_ci` → **Crea**.

## Pas 2 — Configurar Laravel (2 min)

Obre una terminal dins de `Laravel/api-pokemon/` i executa:

```powershell
Copy-Item .env.example .env
D:\xampp\php\php.exe artisan key:generate
```

Això crea el teu `.env` i hi escriu una `APP_KEY` única.

## Pas 3 — Migrar i omplir la BD (1 min)

```powershell
D:\xampp\php\php.exe artisan migrate --seed
```

Hauries de veure que es crea la taula `pokemons` i s'hi afegeixen 5 pokémons.

> 🔎 **Comprovació:** mira a phpMyAdmin que la taula `pokemons` té 5 files.

## Pas 4 — Arrencar el servidor (10 s)

```powershell
D:\xampp\php\php.exe artisan serve
```

Sortida esperada:
```
INFO  Server running on [http://127.0.0.1:8000].
```

**Deixa aquesta terminal oberta** durant tota la classe.

## Pas 5 — Provar la ruta inicial

Obre el navegador a:
```
http://127.0.0.1:8000/api/pokemons
```

Veuràs **`[]`** (array buit) o un error 404 perquè la ruta encara està comentada. Això és normal. Anem a programar.

---

## Pas 6 — Conèixer el codi ja escrit (5 min)

Mentre el professor explica, obre aquests fitxers amb el teu editor:

### `app/Models/Pokemon.php`
Aquest és l'**Eloquent Model**. És l'equivalent a totes les funcions `seleccionar_pokemon()`, `crear_pokemon()`, etc. que vam fer en PHP vainilla, però **gratis**.

### `database/migrations/xxxx_create_pokemons_table.php`
Equivalent a un script `CREATE TABLE`, però en codi PHP. L'avantatge: pots compartir-lo amb qualsevol i tothom tindrà la mateixa estructura.

### `database/seeders/PokemonSeeder.php`
Inserts predefinits per omplir la BD amb dades de prova.

### `routes/api.php`
On declares les **URLs** de la teva API. Ara mateix la ruta `apiResource` està **comentada**.

### `app/Http/Controllers/Api/PokemonController.php`
Aquí està la teva feina: 5 mètodes buits amb comentaris `TODO`.

---

## Pas 7 — Implementar `index` (3 min)

Obre `app/Http/Controllers/Api/PokemonController.php` i busca el mètode `index()`.

```php
public function index()
{
    // TODO: retorna TOTS els pokémons en format JSON
    return Pokemon::all();
}
```

Laravel converteix automàticament la col·lecció a JSON. **Una línia.**

## Pas 8 — Implementar `show` (2 min)

```php
public function show(string $id)
{
    // TODO: retorna UN pokémon pel seu ID, o 404 si no existeix
    return Pokemon::findOrFail($id);
}
```

`findOrFail` és la clau: si l'ID no existeix, Laravel respon automàticament amb un **404 JSON**.

## Pas 9 — Implementar `store` (5 min)

```php
public function store(Request $request)
{
    // TODO: valida les dades i crea un nou pokémon
    $dades = $request->validate([
        'nom' => 'required|string|max:100',
        'tipus' => 'required|string|max:50',
        'nivell' => 'required|integer|min:1|max:100',
    ]);

    $pokemon = Pokemon::create($dades);

    return response()->json($pokemon, 201);
}
```

Si les dades no compleixen les regles, Laravel respon automàticament amb un **422 JSON** amb els errors.

## Pas 10 — Activar les rutes (30 s)

Edita `routes/api.php` i **descomenta** la línia:

```php
Route::apiResource('pokemons', PokemonController::class);
```

Guarda. Laravel reflecteix els canvis al moment, no cal reiniciar.

## Pas 11 — Provar amb Postman o curl (5 min)

### Opció A — Postman

1. Obre Postman.
2. Importa `Laravel/postman/PokemonAPI.postman_collection.json`.
3. Executa la petició **GET — Llistar pokémons**.

### Opció B — curl (terminal nova)

```powershell
# Llistar tots
curl http://127.0.0.1:8000/api/pokemons

# Mostrar un
curl http://127.0.0.1:8000/api/pokemons/1

# Crear-ne un nou
curl -X POST http://127.0.0.1:8000/api/pokemons `
  -H "Content-Type: application/json" `
  -H "Accept: application/json" `
  -d '{\"nom\":\"Eevee\",\"tipus\":\"Normal\",\"nivell\":15}'
```

---

## Pas 12 — Reptes finals (10 min, sol)

Ara és el teu torn. Implementa `update` i `destroy` **sense mirar la solució**.

### Repte 1 — `update(Request $request, string $id)`
- Troba el pokémon pel seu ID (`findOrFail`).
- Valida les dades **com a `store`** però amb la regla `sometimes` perquè els camps no siguin obligatoris.
- Crida `$pokemon->update($dades)`.
- Retorna el pokémon actualitzat.

### Repte 2 — `destroy(string $id)`
- Troba el pokémon pel seu ID.
- Crida `$pokemon->delete()`.
- Retorna `response()->noContent()` (codi HTTP 204).

> Si te'n surts, prova de cridar `PUT /api/pokemons/1` i `DELETE /api/pokemons/1` amb Postman.

---

## Cierre

Mira [`COMPARATIVA-PHP-LARAVEL.md`](COMPARATIVA-PHP-LARAVEL.md) i compara amb el `pokemon_demo` del curs. **Estem fent el mateix amb 10× menys codi.**

## Problemes habituals

| Error | Solució |
|-------|---------|
| `SQLSTATE[HY000] [1049] Unknown database` | No has creat la BD `api_pokemon` a phpMyAdmin (Pas 1). |
| `SQLSTATE[HY000] [2002] No connection` | MySQL de XAMPP no està engegat. |
| `Class "App\Http\Controllers\Api\PokemonController" not found` | Comprova el `use` a `routes/api.php`. |
| `404 Not Found` a `/api/pokemons` | La ruta `apiResource` està encara comentada (Pas 10). |
| `419 PAGE EXPIRED` en POST | Falta capçalera `Accept: application/json` o estàs cridant la ruta web en comptes de `/api`. |
| `405 Method Not Allowed` | Estàs usant GET on hauries d'usar POST/PUT/DELETE. |
