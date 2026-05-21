# Pràctica: API REST amb Laravel en 1 hora

> **Curs:** IAW · ASIX 2A/2B
> **Durada:** 60 minuts
> **Domini:** Pokémon (continuïtat amb `pokemon_demo` del curs)

Aquest pack conté **tot** el necessari per fer una pràctica de Laravel d'una hora: el projecte ja instal·lat, guies per al professor i l'alumne, una chuleta i una col·lecció Postman.

---

## Què faràs

Construir una **API REST JSON** completa (CRUD) sobre una taula `pokemons`, refent en Laravel el mateix que el `pokemon_demo` del curs feia en PHP vainilla — i veient que el codi es redueix dràsticament.

## Arrencar en 2 minuts

> Necessites **XAMPP** corrent (Apache + MySQL) i res més. Composer i Node **no** calen: `vendor/` ve inclòs.

1. **Inicia XAMPP** (Apache + MySQL).
2. **Crea la base de dades** a phpMyAdmin: `api_pokemon` (collation `utf8mb4_unicode_ci`).
3. **Obre una terminal** dins de `Laravel/api-pokemon/`.
4. Copia `.env.example` a `.env`:
   ```powershell
   Copy-Item .env.example .env
   ```
5. Genera la clau de l'aplicació:
   ```powershell
   D:\xampp\php\php.exe artisan key:generate
   ```
6. Executa les migracions i el seeder:
   ```powershell
   D:\xampp\php\php.exe artisan migrate --seed
   ```
7. Arrenca el servidor:
   ```powershell
   D:\xampp\php\php.exe artisan serve
   ```
8. Obre http://127.0.0.1:8000/api/pokemons — hauries de veure els 5 pokémons en JSON (un cop completis el controller!).

## Guia ràpida

| Vols… | Llegeix |
|-------|---------|
| Impartir la classe | [`GUIA-PROFESOR.md`](GUIA-PROFESOR.md) |
| Seguir la pràctica com a alumne | [`GUIA-ALUMNO.md`](GUIA-ALUMNO.md) |
| Una chuleta de comandes | [`CHEATSHEET.md`](CHEATSHEET.md) |
| Veure PHP vainilla vs Laravel | [`COMPARATIVA-PHP-LARAVEL.md`](COMPARATIVA-PHP-LARAVEL.md) |
| Provar l'API amb Postman | [`postman/PokemonAPI.postman_collection.json`](postman/PokemonAPI.postman_collection.json) |
| Saber per què el pack és així | [`SPEC.md`](SPEC.md) |

## Estructura del pack

```
Laravel/
├── README.md                  ← ets aquí
├── SPEC.md                    ← decisions de disseny
├── GUIA-PROFESOR.md           ← guió temporitzat 0–60 min
├── GUIA-ALUMNO.md             ← passos numerats
├── CHEATSHEET.md              ← chuleta d'una pàgina
├── COMPARATIVA-PHP-LARAVEL.md ← taula comparativa
├── postman/                   ← col·lecció Postman
└── api-pokemon/               ← projecte Laravel (amb vendor/ inclòs)
```

## Què es deixa fora (i és per a la propera classe)

- 🔐 Autenticació amb **Laravel Sanctum**
- 🎨 **API Resources** (transformadors de resposta)
- 📄 **Paginació** d'`index`
- ✅ **Tests** automatitzats amb PHPUnit/Pest
- 🚀 Desplegament a producció

---

*Material del curs IAW · 2025-26*
