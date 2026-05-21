# Comparativa — PHP vainilla vs Laravel

> Mateixa funcionalitat (CRUD complet de Pokémons) en els dos enfocaments.

## Resum executiu

| Aspecte                       | PHP vainilla (`pokemon_demo`) | Laravel (`api-pokemon`)  |
|-------------------------------|-------------------------------|--------------------------|
| Línies de codi del CRUD       | ~250                          | ~30                      |
| Fitxers tocats per al CRUD    | 6–8                           | 2 (controller + ruta)    |
| Validació de dades            | Manual amb `if`/`empty`       | `$request->validate(...)` |
| Connexió a BD                 | `config/database.php` manual  | `.env` + Eloquent        |
| Escape SQL                    | Prepared statements PDO       | Automàtic per Eloquent   |
| Format de resposta            | HTML mesclat amb PHP          | JSON automàtic           |
| Gestió d'errors 404           | `if ($result === false)`...   | `findOrFail()`           |
| Estructura de fitxers         | Lliure (caos potencial)       | Convencions estrictes    |

---

## 1. Connexió a la BD

### PHP vainilla
```php
// pokemon_demo/config/database.php
$host = 'localhost';
$dbname = 'pokemon_demo';
$user = 'root';
$pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
```

### Laravel
```env
# .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=api_pokemon
DB_USERNAME=root
DB_PASSWORD=
```
**Res més.** El framework s'encarrega de la connexió.

---

## 2. Llistar tots els pokémons (GET)

### PHP vainilla
```php
<?php
require 'config/database.php';

$stmt = $pdo->query("SELECT * FROM pokemons");
$pokemons = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($pokemons);
```
**7 línies útils + maneig d'errors.**

### Laravel
```php
public function index()
{
    return Pokemon::all();
}
```
**1 línia.** La conversió a JSON i la capçalera són automàtiques.

---

## 3. Mostrar un pokémon (GET amb ID)

### PHP vainilla
```php
$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    http_response_code(400);
    echo json_encode(['error' => 'ID invàlid']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM pokemons WHERE id = ?");
$stmt->execute([$id]);
$pokemon = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pokemon) {
    http_response_code(404);
    echo json_encode(['error' => 'No trobat']);
    exit;
}

header('Content-Type: application/json');
echo json_encode($pokemon);
```
**~14 línies.**

### Laravel
```php
public function show(string $id)
{
    return Pokemon::findOrFail($id);
}
```
**1 línia.** El 404 i el JSON són automàtics.

---

## 4. Crear un pokémon (POST)

### PHP vainilla
```php
$dades = json_decode(file_get_contents('php://input'), true);

// Validació manual
if (empty($dades['nom']) || strlen($dades['nom']) > 100) {
    http_response_code(422);
    echo json_encode(['error' => 'Nom requerit (max 100)']);
    exit;
}
if (empty($dades['tipus']) || strlen($dades['tipus']) > 50) {
    http_response_code(422);
    echo json_encode(['error' => 'Tipus requerit (max 50)']);
    exit;
}
if (!isset($dades['nivell']) || !is_int($dades['nivell'])
    || $dades['nivell'] < 1 || $dades['nivell'] > 100) {
    http_response_code(422);
    echo json_encode(['error' => 'Nivell entre 1 i 100']);
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO pokemons (nom, tipus, nivell) VALUES (?, ?, ?)"
);
$stmt->execute([$dades['nom'], $dades['tipus'], $dades['nivell']]);

$id = $pdo->lastInsertId();
$stmt = $pdo->prepare("SELECT * FROM pokemons WHERE id = ?");
$stmt->execute([$id]);

http_response_code(201);
echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
```
**~25 línies de validació + INSERT + SELECT.**

### Laravel
```php
public function store(Request $request)
{
    $dades = $request->validate([
        'nom' => 'required|string|max:100',
        'tipus' => 'required|string|max:50',
        'nivell' => 'required|integer|min:1|max:100',
    ]);

    $pokemon = Pokemon::create($dades);
    return response()->json($pokemon, 201);
}
```
**8 línies.** Validació declarativa, errors 422 automàtics.

---

## 5. Eliminar un pokémon (DELETE)

### PHP vainilla
```php
$id = $_GET['id'] ?? null;
if (!$id) { http_response_code(400); exit; }

$stmt = $pdo->prepare("SELECT * FROM pokemons WHERE id = ?");
$stmt->execute([$id]);
if (!$stmt->fetch()) {
    http_response_code(404);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM pokemons WHERE id = ?");
$stmt->execute([$id]);
http_response_code(204);
```

### Laravel
```php
public function destroy(string $id)
{
    Pokemon::findOrFail($id)->delete();
    return response()->noContent();
}
```

---

## Per què Laravel "estalvia" tant de codi?

1. **Convenció sobre configuració** — la taula `pokemons` es mapeja sola al model `Pokemon`. No cal explicar-li res.
2. **ORM (Eloquent)** — generes consultes en PHP llegible, no escrius SQL.
3. **Validació declarativa** — descrius **què** vols validar, no **com** comprovar-ho.
4. **Conversió automàtica a JSON** — qualsevol retorn d'un controller esdevé JSON quan la petició és AJAX/API.
5. **Routing** — `apiResource` genera 5 rutes amb una línia.
6. **Excepcions com a respostes HTTP** — `findOrFail` llança una excepció que Laravel converteix en 404 sense que tu hi facis res.

## Quan **NO** usar Laravel?

- Scripts d'una sola pàgina o petits utilitàries (over-engineering).
- Entorns sense Composer/PHP modern.
- Quan el rendiment cru és crític i pots permetre's escriure PHP optimitzat a mà.

## Següents passos

- **Sanctum** — afegir autenticació per token al CRUD.
- **API Resources** — controlar exactament què apareix al JSON.
- **Pagination** — `Pokemon::paginate(15)` en comptes de `::all()`.
- **Tests** — escriure tests automàtics amb PHPUnit/Pest.
