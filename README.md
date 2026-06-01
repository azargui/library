# BiblioLaravel

A library management web application built with Laravel 12. Supports full book CRUD via a web UI and a REST API, reactive search with Livewire, bilingual interface (FR/EN), book activity logging, and email sharing.

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 12, PHP 8.3 |
| Auth | Laravel Breeze (web) + Sanctum (API) |
| Frontend | Blade, Tailwind CSS, Livewire |
| Database | MySQL |
| Testing | Pest (feature), Laravel Dusk (browser) |

---

## Prerequisites

- PHP >= 8.2
- Composer
- Node.js >= 18 + npm
- MySQL
- Google Chrome (required for Dusk browser tests)

---

## Installation

```bash
# 1. Install PHP dependencies
composer install

# 2. Install JS dependencies and build assets
npm install && npm run build

# 3. Create the environment file
cp .env.example .env

# 4. Generate the application key
php artisan key:generate
```

### Configure `.env`

Open `.env` and set your database credentials:

```env
DB_DATABASE=bibliolaravel
DB_USERNAME=root
DB_PASSWORD=your_password
```

For email (development — logs to `storage/logs/laravel.log` by default):

```env
MAIL_MAILER=log
```

### Set up the database

```bash
# Run migrations
php artisan migrate

# Seed the database (books, categories, types, tags)
php artisan db:seed

# Link public storage (for book cover images)
php artisan storage:link
```

---

## Running the Project

Open two terminals:

```bash
# Terminal 1 — Laravel dev server
php artisan serve

# Terminal 2 — Vite asset watcher
npm run dev
```

The application is available at **http://localhost:8000**.

---

## Pages

| URL | Description |
|-----|-------------|
| `/` | Home |
| `/book` | Book list |
| `/book/create` | Add a new book |
| `/book/{id}` | Book detail |
| `/book/{id}/edit` | Edit a book |
| `/search` | Reactive search (Livewire) with category/type/tag filters |
| `/register` | Register |
| `/login` | Login |

Switch language: visit `/lang/fr` or `/lang/en`.

---

## REST API

All book endpoints require a Bearer token. Use `rest_client.http` with the VS Code REST Client extension to run all requests interactively.

### Authentication

```http
# Register
POST /api/register
Content-Type: application/json

{ "name": "Alice", "email": "alice@example.com", "password": "password123", "password_confirmation": "password123" }

# Login
POST /api/login
Content-Type: application/json

{ "email": "alice@example.com", "password": "password123" }
# → returns { "token": "..." }

# Logout
POST /api/logout
Authorization: Bearer <token>
```

### Books (protected)

| Method | URL | Description |
|--------|-----|-------------|
| `GET` | `/api/books` | List all books |
| `GET` | `/api/books/{id}` | Get a book |
| `POST` | `/api/books` | Create a book |
| `PUT` | `/api/books/{id}` | Update a book |
| `DELETE` | `/api/books/{id}` | Delete a book |

Required fields for create / update: `designation`, `auteur`, `editeur`, `prix`, `type`.

---

## Running Tests

### Feature tests (Pest)

These run against an in-memory SQLite database — no server needed.

```bash
# Run all feature tests
php artisan test

# Run a specific file
php artisan test tests/Feature/BookApiTest.php
php artisan test tests/Feature/BookWebTest.php
php artisan test tests/Feature/ApiAuthTest.php
php artisan test tests/Feature/BookActivityTest.php
```

**Test coverage (55 tests):**

| File | Tests | What it covers |
|------|-------|----------------|
| `ApiAuthTest.php` | 13 | Register, login, logout, `GET /api/user` |
| `BookApiTest.php` | 18 | Full CRUD + 401 on all routes + validation |
| `BookWebTest.php` | 19 | Web CRUD, flash messages, form validation, mail, search |
| `BookActivityTest.php` | 11 | Event dispatch, DB logging, file logging |

### Browser tests (Laravel Dusk)

Dusk drives a real Chrome browser. The dev server must be running first.

```bash
# Terminal 1 — start the dev server
php artisan serve

# Terminal 2 — run Dusk tests
php artisan dusk tests/Browser/BookCreationTest.php

# Run all Dusk tests
php artisan dusk
```

**Dusk tests (`BookCreationTest.php` — 5 tests):**

| Test | What it verifies |
|------|-----------------|
| `can create a book with valid data` | Fills the form, submits, checks redirect and flash message |
| `shows validation errors when form is submitted empty` | Checks all 5 required-field error messages |
| `shows a validation error for a duplicate designation` | Checks unique constraint error message |
| `old input is preserved after a failed submission` | Checks `old()` values are re-filled after failure |
| `created book appears on the book index page` | Checks the new book title is visible in the list |

> **Note:** Dusk requires ChromeDriver matching your installed Chrome version.
> If they get out of sync after a Chrome update, run:
> ```bash
> php artisan dusk:chrome-driver --detect
> ```

---

## Project Structure

```
app/
├── Events/           BookActivityEvent
├── Listeners/        ProcessBookActivityLog
├── Livewire/         Search  (reactive search page)
├── Mail/             BookMail
├── Models/           Book, BookLog, Categorie, Tag, Type, User
└── Http/Controllers/
    ├── BookController.php          Web CRUD
    ├── BookApiController.php       API CRUD
    ├── MailBookController.php      Email sharing
    └── Auth/ApiAuthController.php  API token auth

database/
├── factories/    BookFactory, UserFactory …
├── migrations/
└── seeders/      BooksTableSeeder, CategoriesTableSeeder, TypesTableSeeder, TagsTableSeeder

tests/
├── Feature/      Pest feature tests (ApiAuthTest, BookApiTest, BookWebTest, BookActivityTest)
└── Browser/      Laravel Dusk browser tests (BookCreationTest)

lang/
├── en/books.php
└── fr/books.php

rest_client.http  All API requests (VS Code REST Client)
```
