# Guia del professor — API Laravel en 1 hora

> Document per a tu, professor. Conté: què projectes, què dius, què escrius en directe, què demanes als alumnes i les solucions als TODOs.

---

## Abans de classe (checklist 5 min)

- [ ] Els alumnes han copiat la carpeta `Laravel/` al seu disc.
- [ ] XAMPP instal·lat a `D:\xampp` (Apache + MySQL engegats).
- [ ] Postman instal·lat (o que sàpiguen usar `curl` des de PowerShell).
- [ ] Tu mateix has fet l'arrencada un cop per assegurar que el pack rutlla a la teva màquina (3 ordres: `Copy-Item .env.example .env` → `key:generate` → `migrate --seed`).

---

## Min 0–5 · Hook — "Refem el `pokemon_demo` en 5 línies"

**Què dir** (en català, ràpid):

> Recordeu el `pokemon_demo` del curs? Aquell que teníem amb HTML, formularis, `mysqli`, sessions… Avui anem a refer exactament el mateix però sense HTML: una **API REST en JSON**. I ho farem en 5 línies de codi per cada operació, gràcies a un framework que es diu **Laravel**.

**Què projectes:**

Obre Postman ja preparat amb la col·lecció **PokemonAPI** i fes córrer la petició **GET — Llistar pokémons** contra una versió teva ja completada. Que vegin un JSON amb 5 pokémons en pantalla. Tanca Postman.

> Això és el que tindreu al final de la classe.

**Sense entrar en detalls** anuncia:

- Models = "objectes PHP que representen taules"
- Migracions = "scripts SQL en codi PHP"
- Controllers = "el que reb la petició i decideix què respondre"
- Routes = "qui crida a quin controller"

---

## Min 5–10 · Setup express

**Què fan els alumnes** (a la vegada que tu, en directe):

1. Obrir phpMyAdmin (`http://localhost/phpmyadmin`) i crear la BD **`api_pokemon`** (collation `utf8mb4_unicode_ci`).
2. Obrir terminal (PowerShell) dins de `Laravel/api-pokemon/`.
3. Executar:
   ```powershell
   Copy-Item .env.example .env
   D:\xampp\php\php.exe artisan key:generate
   D:\xampp\php\php.exe artisan migrate --seed
   D:\xampp\php\php.exe artisan serve
   ```

**Què expliques mentre ho fan:**

- `.env` és el fitxer de configuració de cada màquina. **Mai es puja a Git.**
- `key:generate` crea una clau de xifratge única.
- `migrate --seed` executa les migracions (`CREATE TABLE`) **i** els seeders (dades de prova).
- `serve` arrenca un servidor PHP integrat (no cal Apache per a desenvolupar).

**Comprovació:** que diguin en veu alta el missatge `Server running on [http://127.0.0.1:8000]`.

> 💡 Si algú té error `Unknown database 'api_pokemon'`, no ha creat la BD a phpMyAdmin.

---

## Min 10–20 · Tour pel codi (Model, Migració, Seeder)

**Obre i projecta, en aquest ordre:**

### 1. `app/Models/Pokemon.php`

> Aquesta és una classe que **representa** una fila de la taula `pokemons`. No conté SQL enlloc.

Subratlla:
- `protected $table = 'pokemons';` — el nom de la taula.
- `protected $fillable` — quins camps permetem que es modifiquin amb `create()`/`update()` (protecció contra **mass assignment**).
- *No hi ha cap mètode CRUD aquí.* Eloquent els hereta del pare. Magia.

### 2. `database/migrations/xxxx_create_pokemons_table.php`

> Això és un `CREATE TABLE` però en codi PHP. La gràcia: puc enviar-lo a un company i executar `migrate` i tindrà la mateixa estructura que jo.

Subratlla:
- `$table->id();` → PK bigint auto-increment + nom `id` per convenció.
- `$table->string('nom', 100);` → `VARCHAR(100) NOT NULL`.
- `$table->unsignedTinyInteger('nivell')->default(1);` → `TINYINT UNSIGNED DEFAULT 1`.
- `$table->timestamps();` → afegeix `created_at` i `updated_at` automàticament.

### 3. `database/seeders/PokemonSeeder.php`

> Els seeders són per omplir la BD amb dades de prova. Cada cop que fem `migrate --seed` re-omplim.

Mostra la llista de 5 pokémons i pregunta: *"De quin tipus voleu que afegeixi un sisè?"* (interactiu, no l'afegim ara).

---

## Min 20–35 · Implementar `index`, `show`, `store` en directe

**Obre `app/Http/Controllers/Api/PokemonController.php`** i projecta-ho.

### `index()` — Llistar tots (3 min)

Lectura del TODO en veu alta, després escriu:

```php
public function index()
{
    return Pokemon::all();
}
```

**Pregunta retòrica:** *"On és el `header('Content-Type: application/json')`? On és el `json_encode`?"*
Resposta: Laravel ho fa sol perquè la petició porta `Accept: application/json`.

> Encara no podem provar-ho perquè la **ruta** està comentada. Paciència.

### `show($id)` — Mostrar un (3 min)

```php
public function show(string $id)
{
    return Pokemon::findOrFail($id);
}
```

**Pregunta retòrica:** *"Què passa si l'ID no existeix?"*
Resposta: `findOrFail` llança una `ModelNotFoundException` que Laravel converteix automàticament en una resposta **404 amb JSON** (`{"message": "..."}`).

### `store(Request $request)` — Crear (8 min)

Aquest sí que mereix una mica més. Escriu lent:

```php
public function store(Request $request)
{
    $dades = $request->validate([
        'nom'    => 'required|string|max:100',
        'tipus'  => 'required|string|max:50',
        'nivell' => 'required|integer|min:1|max:100',
    ]);

    $pokemon = Pokemon::create($dades);

    return response()->json($pokemon, 201);
}
```

**Tres conceptes a destacar:**
1. **Validació declarativa**: dius **què**, no **com**.
2. Si falla, Laravel respon amb **422** + JSON dels errors. Sense que tu facis res.
3. `Pokemon::create($dades)` insereix a la BD i et retorna l'objecte. `201` és el codi HTTP correcte per "Recurs creat".

---

## Min 35–45 · Activar la ruta i provar amb Postman

**Obre `routes/api.php`** i descomenta la línia:

```php
Route::apiResource('pokemons', PokemonController::class);
```

**Què expliques:**

> Aquesta línia és **5 rutes** alhora. Mira:

Executa a la terminal:
```powershell
D:\xampp\php\php.exe artisan route:list --path=api
```

Surten les 5 rutes (`GET`, `POST`, `GET /{id}`, `PUT`, `DELETE`).

**Ara obre Postman**, importa `Laravel/postman/PokemonAPI.postman_collection.json` i prova en aquest ordre:

1. **GET Llistar pokémons** → veuràs els 5 en JSON.
2. **GET Mostrar un pokémon** (id=1) → Pikachu.
3. **POST Crear un pokémon** (Eevee) → 201 amb el pokémon creat (id=6).
4. **POST Crear pokémon — INVÀLID** → 422 amb els errors. **Atura't aquí i ensenya el JSON d'errors.**
5. (encara no funcionen `PUT` i `DELETE` perquè no estan implementats).

> 💬 Pregunta de comprensió: *"Veieu el camp `errors` al 422? Algú té idea de quina part del codi PHP genera això?"*
> Resposta esperada: ningú. **El framework.** Aquest és el valor d'usar Laravel.

---

## Min 45–55 · Reptes finals (alumne sol)

**Què dius:**

> Ara és el vostre torn. Heu d'implementar `update` i `destroy`. Mireu els TODOs del controller. Si us encalleu, mireu la **chuleta** o la **GUIA-ALUMNO.md**.

**Què fas:**
- Passes pels llocs a comprovar.
- Pregunta sovint: *"Quin codi HTTP retorna `noContent()`?"* (204).
- Si veus que algú va molt avançat: que provi de fer `PATCH` enlloc de `PUT` (Laravel ho admet automàticament).

**Solució `update`** (per si has de salvar algú):
```php
public function update(Request $request, string $id)
{
    $pokemon = Pokemon::findOrFail($id);

    $dades = $request->validate([
        'nom'    => 'sometimes|string|max:100',
        'tipus'  => 'sometimes|string|max:50',
        'nivell' => 'sometimes|integer|min:1|max:100',
    ]);

    $pokemon->update($dades);

    return $pokemon;
}
```

**Solució `destroy`:**
```php
public function destroy(string $id)
{
    Pokemon::findOrFail($id)->delete();
    return response()->noContent();
}
```

---

## Min 55–60 · Cierre i comparativa

**Obre `Laravel/COMPARATIVA-PHP-LARAVEL.md`** i projecta la taula resum.

**Què dius:**

> Mireu això: el que en `pokemon_demo` ens va costar **6 fitxers i 250 línies**, en Laravel són **30 línies en 2 fitxers**. I a més tenim:
> - Validació automàtica
> - 404 automàtic
> - JSON automàtic
> - Escape SQL automàtic
> - Separació en capes (model, controller, ruta)

**Anuncia els següents passos** (no els fem avui):

- 🔐 **Sanctum** — afegir tokens d'autenticació per protegir les rutes.
- 🎨 **API Resources** — controlar exactament què apareix al JSON (ocultar `created_at`, renombrar camps, etc.).
- 📄 **Pagination** — `Pokemon::paginate(15)` enlloc de `Pokemon::all()`.
- ✅ **Tests** — escriure proves automàtiques.

**Acabes amb una pregunta oberta:**

> *"Quina diferència més gran heu vist entre fer una API i fer una web tradicional amb HTML?"*

---

## Trampes habituals i com salvar-les en directe

| Símptoma | Causa probable | Solució |
|----------|----------------|---------|
| `SQLSTATE[HY000] [1049] Unknown database 'api_pokemon'` | No s'ha creat la BD a phpMyAdmin | Crear-la i tornar a `migrate --seed` |
| `SQLSTATE[HY000] [2002]` | MySQL de XAMPP aturat | Engegar-lo des del panell XAMPP |
| `404` a `/api/pokemons` | La ruta `apiResource` està comentada | Descomentar a `routes/api.php` |
| `419 PAGE EXPIRED` en POST | Falta `Accept: application/json` | Afegir capçalera a Postman |
| `405 Method Not Allowed` | URL correcta, mètode HTTP incorrecte | Comprovar GET/POST/PUT/DELETE |
| `MassAssignmentException` | Camp no llistat a `$fillable` | Afegir el camp a `$fillable` al model |
| Pikachu mostra `Eleï¿½ctric` | Encoding del MySQL ≠ utf8mb4 | Recrear BD amb `CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci` |
| `Class "Api\PokemonController" not found` | `use` malament a `routes/api.php` | Comprovar `use App\Http\Controllers\Api\PokemonController;` |

---

## Possible feedback per fer-ne una segona sessió

- Si la majoria acaba abans del minut 45 → afegir `index` amb filtre per `tipus` (query string).
- Si la majoria acaba **molt** abans → introduir `php artisan make:resource PokemonResource` i transformar la resposta.
- Si la majoria s'encalla amb `store` → repassar **mass assignment** i `$fillable` (és el típic dolor).
