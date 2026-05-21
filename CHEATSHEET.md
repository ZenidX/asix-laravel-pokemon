# Chuleta — Laravel API

> Una pàgina amb tot el que necessites durant la pràctica.

## Comandes Artisan essencials

> Totes s'executen des de dins de `api-pokemon/`. Reemplaça `D:\xampp\php\php.exe` per la teva ruta si XAMPP està en una altra carpeta.

| Comanda | Què fa |
|---------|--------|
| `php artisan serve` | Arrenca el servidor de desenvolupament a http://127.0.0.1:8000 |
| `php artisan migrate --seed` | Crea les taules i hi insereix dades de prova |
| `php artisan migrate:fresh --seed` | **BORRA** la BD i la recrea des de zero (útil quan t'has equivocat) |
| `php artisan key:generate` | Genera la `APP_KEY` del fitxer `.env` |
| `php artisan route:list` | Llista totes les rutes de l'aplicació |
| `php artisan make:model X` | Crea un model |
| `php artisan make:controller X --api --model=X` | Crea un controller de tipus API resource |
| `php artisan make:migration crear_taula_X` | Crea una migració |
| `php artisan make:seeder XSeeder` | Crea un seeder |

## Rutes generades per `apiResource`

Amb una sola línia:
```php
Route::apiResource('pokemons', PokemonController::class);
```

Laravel crea automàticament:

| Mètode HTTP | URL                   | Controller    | Nom de la ruta     |
|-------------|-----------------------|---------------|--------------------|
| GET         | `/api/pokemons`       | `index`       | `pokemons.index`   |
| POST        | `/api/pokemons`       | `store`       | `pokemons.store`   |
| GET         | `/api/pokemons/{id}`  | `show`        | `pokemons.show`    |
| PUT/PATCH   | `/api/pokemons/{id}`  | `update`      | `pokemons.update`  |
| DELETE      | `/api/pokemons/{id}`  | `destroy`     | `pokemons.destroy` |

## Eloquent — operacions CRUD més habituals

```php
// CREATE
$p = Pokemon::create(['nom' => 'Eevee', 'tipus' => 'Normal', 'nivell' => 15]);

// READ
$tots = Pokemon::all();                      // tots
$un = Pokemon::find(1);                      // pot retornar null
$un = Pokemon::findOrFail(1);                // retorna 404 si no existeix
$forts = Pokemon::where('nivell', '>', 50)->get();
$primer = Pokemon::where('tipus', 'Foc')->first();

// UPDATE
$p->nivell = 20;
$p->save();
// o en una línia:
$p->update(['nivell' => 20]);

// DELETE
$p->delete();
// o sense carregar-lo:
Pokemon::destroy(1);
```

## Validació

```php
$dades = $request->validate([
    'nom'    => 'required|string|max:100',
    'tipus'  => 'required|string|max:50',
    'nivell' => 'required|integer|min:1|max:100',
]);
```

Regles útils:
- `required`, `sometimes`, `nullable`
- `string`, `integer`, `boolean`, `array`
- `max:N`, `min:N`, `between:M,N`
- `unique:taula,columna`, `exists:taula,columna`
- `in:Foc,Aigua,Planta`

Si la validació falla → Laravel retorna **HTTP 422** amb els errors en JSON.

## Codis HTTP que retornem

| Codi | Quan | Com |
|------|------|-----|
| 200 OK | GET correcte | `return $dades;` |
| 201 Created | POST correcte | `return response()->json($p, 201);` |
| 204 No Content | DELETE correcte | `return response()->noContent();` |
| 404 Not Found | ID inexistent | `findOrFail()` ho fa sol |
| 422 Unprocessable Entity | Validació falla | `validate()` ho fa sol |

## Provar amb curl (PowerShell)

```powershell
# Llistar
curl http://127.0.0.1:8000/api/pokemons

# Mostrar un
curl http://127.0.0.1:8000/api/pokemons/1

# Crear (atenció a les cometes escapades amb \)
curl -X POST http://127.0.0.1:8000/api/pokemons `
  -H "Content-Type: application/json" `
  -H "Accept: application/json" `
  -d '{\"nom\":\"Eevee\",\"tipus\":\"Normal\",\"nivell\":15}'

# Actualitzar
curl -X PUT http://127.0.0.1:8000/api/pokemons/1 `
  -H "Content-Type: application/json" `
  -H "Accept: application/json" `
  -d '{\"nivell\":99}'

# Eliminar
curl -X DELETE http://127.0.0.1:8000/api/pokemons/1
```

## Estructura d'un controller API

```php
<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pokemon;
use Illuminate\Http\Request;

class PokemonController extends Controller
{
    public function index()  { /* GET    /api/pokemons       */ }
    public function store(Request $r) { /* POST   /api/pokemons */ }
    public function show($id) { /* GET    /api/pokemons/{id}  */ }
    public function update(Request $r, $id) { /* PUT /api/pokemons/{id} */ }
    public function destroy($id) { /* DELETE /api/pokemons/{id} */ }
}
```
