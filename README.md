# Samah Edris Academy

Bilingual (Arabic/English) academy platform: Laravel 13 API, Vue 3 + TypeScript, Tailwind CSS 4, MySQL.
The specification is `SAMAH_EDRIS_ACADEMY_MASTER_HANDOFF.md`.

**Status:** Stage 2 of 18 (database). There is no login, API feature or academic screen yet.

## Setup on Windows 11 + Laragon

Needs PHP 8.3+ (extensions: mbstring, openssl, pdo_mysql, curl, fileinfo, zip), Composer 2,
Node.js 22.12+ or 24, Git and MySQL 8.0.16+. Check with `php -v`, `node -v` and `mysql --version` in the Laragon
terminal; an older Laragon bundle may need a newer PHP or Node added.

1. Put the project in `C:\laragon\www\samah-edris-academy` and start Laragon.
2. Create the database: `mysql -u root -e "CREATE DATABASE samah_academy CHARACTER SET utf8mb4"`
3. In the Laragon terminal:

```bat
copy .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
npm ci
npm run build
```

4. Reload Laragon and open http://samah-edris-academy.test (set the virtual host document root to `public`).
   Without a virtual host, run `php artisan serve` and set `APP_URL` in `.env` to `http://127.0.0.1:8000`.

`composer.lock` and `package-lock.json` are committed: use `composer install` and `npm ci`, not `update`.

Seeding adds the six grades, four roles and permissions. It creates no accounts and no curriculum.

## Checks

The tests erase their database, so they use a separate one and refuse any name not ending in `_test`:
`mysql -u root -e "CREATE DATABASE samah_academy_test CHARACTER SET utf8mb4"`

```
php artisan test
vendor/bin/pint --test
npm run typecheck
npm test
npm run build
```
