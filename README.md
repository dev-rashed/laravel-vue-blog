# Laravel Vue Blog

A full-stack blog built with **Laravel 8** (REST API) and **Vue 2** (single-page frontend). Posts are managed through a JSON API and rendered/edited from the Vue UI.

> Legacy stack note: Laravel 8 / Vue 2 / Laravel Mix. Kept as a working example of the Laravel + Vue SPA pattern; new projects would use current Laravel + Vue 3/Inertia or Nuxt.

## Features

- Post model with slug auto-generation (unique slugs), excerpt, body, `published_at`
- REST API: `GET/POST /api/posts`, `GET/PUT/DELETE /api/posts/{id}` with request validation and pagination
- Only published posts are listed
- Vue 2 UI: list, create, edit and delete posts against the API
- Factory + seeder with sample posts
- Feature tests for the API (list/create/validation/update/delete)

## Setup

Requirements: PHP 7.3+/8.0, Composer, Node.js, MySQL (or SQLite).

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_* in .env, then:
php artisan migrate --seed
npm install
npm run dev
php artisan serve
```

Open http://127.0.0.1:8000 — the Vue app loads posts from `/api/posts`.

## Tests

```bash
php artisan test
```

## Author

Md Rashedul Islam — [Nuxt IT](https://nuxtit.com) · [GitHub](https://github.com/dev-rashed)
