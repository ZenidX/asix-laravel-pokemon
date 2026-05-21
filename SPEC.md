# SPEC — Pràctica Laravel API en 1 hora

**Data:** 2026-05-21
**Curs:** IAW · ASIX 2A/2B
**Durada:** 60 minuts
**Format:** Pack únic auto-contingut a `D:\Xavi\ProjectsITIC\ASIX-IAW\Laravel\`

---

## 1. Objectiu didàctic

A la fi de la sessió, l'alumnat ha de ser capaç de:

1. Entendre què és una **API REST JSON** i en què es diferencia d'una aplicació PHP tradicional amb HTML.
2. Implementar un **CRUD complet** (`index`, `show`, `store`, `update`, `destroy`) sobre un model de Laravel.
3. Provar els endpoints amb **Postman** o `curl`.
4. Comparar quantitativament el codi PHP vainilla (`pokemon_demo` del curs) amb la versió Laravel.

## 2. Públic i prerequisits

- Alumnat ASIX 2A/2B que ja ha treballat:
  - PHP procedural + PDO
  - Cookies i sessions
  - Un projecte final amb CRUD (Snake, jocs, etc.)
- **No** se suposa coneixement previ de:
  - Composer (no caldrà: `vendor/` ve inclòs)
  - Frameworks MVC
  - Eloquent o ORM
  - Postman (es pot fer amb `curl` si no està instal·lat)

## 3. Entorn tècnic

| Component | Versió/Ubicació |
|-----------|-----------------|
| PHP | 8.2.12 (XAMPP a `D:\xampp\php\`) |
| MySQL | XAMPP, port 3306, usuari `root` sense contrasenya |
| Laravel | 11.x |
| Composer | **NO requerit** per l'alumne (vendor/ inclòs al pack) |
| Docker/Sail | **No** s'utilitza (conflicte amb Apache de XAMPP) |
| Base de dades | `api_pokemon` (l'alumne la crea buida via phpMyAdmin) |

## 4. Decisions clau

1. **`vendor/` inclòs al pack** → arrencada en zero passos de Composer; el preu és que el pack pesa ~50 MB.
2. **Idioma del material:** **català**. El codi va en anglès estàndar Laravel.
3. **Estat inicial del projecte:** model + migració + seeder **complets**; controller amb **TODOs buits**; ruta `apiResource` **comentada**. La feina de classe és omplir el controller i activar la ruta.
4. **Domini:** Pokémon (continuïtat amb `pokemon_demo` del curs).
5. **Sense autenticació** (no Sanctum). Es deixa com a pas següent al cierre.
6. **Tot dins de `Laravel/`** — res a `docs/superpowers/` ni a altres carpetes del repo.

## 5. Estructura del pack

```
Laravel/
├── README.md                       # Portada: què és, com arrencar en 2 min
├── SPEC.md                         # Aquest document
├── GUIA-PROFESOR.md                # Guion temporitzat 0–60 min
├── GUIA-ALUMNO.md                  # Passos numerats per a l'alumne
├── CHEATSHEET.md                   # 1 pàgina: artisan + curl + rutes
├── COMPARATIVA-PHP-LARAVEL.md      # Taula PHP vainilla vs Laravel
├── composer.phar                   # Per si cal regenerar el pack (no l'alumne)
├── postman/
│   └── PokemonAPI.postman_collection.json
└── api-pokemon/                    # Projecte Laravel pre-instal·lat
    ├── app/
    │   ├── Models/Pokemon.php                       # COMPLET
    │   └── Http/Controllers/Api/PokemonController.php  # ESQUELET amb TODOs
    ├── database/
    │   ├── migrations/xxxx_create_pokemons_table.php  # COMPLETA
    │   └── seeders/PokemonSeeder.php                  # COMPLET (5 pokemons)
    ├── routes/api.php                                  # apiResource COMENTAT
    ├── .env.example                                    # apuntant a MySQL XAMPP
    ├── vendor/                                         # INCLÒS
    └── (resta de Laravel)
```

## 6. Esquema de la BD

Taula `pokemons`:

| Camp | Tipus | Notes |
|------|-------|-------|
| `id` | bigint unsigned, PK, auto-increment | |
| `nom` | varchar(100) | not null |
| `tipus` | varchar(50) | not null (Foc, Aigua, Planta, Elèctric…) |
| `nivell` | unsignedTinyInteger | default 1 |
| `created_at` | timestamp | gestionat per Laravel |
| `updated_at` | timestamp | gestionat per Laravel |

Seeder amb 5 pokemons clàssics: Pikachu (Elèctric, 25), Charmander (Foc, 10), Squirtle (Aigua, 10), Bulbasaur (Planta, 10), Mewtwo (Psíquic, 70).

## 7. Endpoints de l'API

| Mètode | URL | Acció | Estat inicial |
|--------|-----|-------|---------------|
| GET    | `/api/pokemons`         | Llistar tots         | TODO buit |
| GET    | `/api/pokemons/{id}`    | Mostrar un           | TODO buit |
| POST   | `/api/pokemons`         | Crear                | TODO buit |
| PUT    | `/api/pokemons/{id}`    | Actualitzar          | TODO buit (alumne sol) |
| DELETE | `/api/pokemons/{id}`    | Eliminar             | TODO buit (alumne sol) |

## 8. Repartiment temporal (60 min)

| Min   | Bloc                          | Què passa |
|-------|-------------------------------|-----------|
| 0–5   | Hook                          | "Refem el `pokemon_demo` en 5 línies" + demo del resultat final |
| 5–10  | Setup express                 | Copiar `.env.example`→`.env`, crear BD a phpMyAdmin, `migrate --seed`, `serve` |
| 10–20 | Model + Migració + Seeder     | Revisar el codi ja escrit, explicar Eloquent i convencions |
| 20–35 | Implementar `index`, `show`, `store` | En directe al controller |
| 35–45 | Activar `apiResource` + Postman | Descomentar ruta i provar els 3 endpoints |
| 45–55 | `update` + `destroy` + `validate()` | Els alumnes ho fan sols |
| 55–60 | Cierre + comparativa          | Llegir `COMPARATIVA-PHP-LARAVEL.md`, anunciar Sanctum/Resources per al següent dia |

## 9. Criteri d'èxit

El pack està complet quan:

- L'alumne pot copiar `Laravel/` al seu disc, executar **3 ordres** (crear BD, `migrate --seed`, `serve`) i tenir `GET /api/pokemons` retornant els 5 pokemons en JSON.
- El professor pot impartir la classe llegint `GUIA-PROFESOR.md` sense improvisar.
- El controller, en estat inicial, té tots els mètodes amb TODOs en català explicant exactament què fer.

## 10. Fora d'abast (no es fa avui)

- Autenticació (Sanctum, JWT)
- Form Requests
- API Resources / Transformers
- Paginació
- Tests automatitzats
- Desplegament a producció

Es deixen mencionats al cierre com a "següents passos".
