# BiblioLaravel — What I Had Done

A full-featured **Laravel 12 library management application** with web CRUD, real-time search, multilingual support, REST API, and email notifications.

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 12, Eloquent ORM |
| Authentication | Laravel Breeze + Sanctum |
| Reactive UI | Livewire 4 |
| Frontend | Blade, Alpine.js, Tailwind CSS |
| Build Tool | Vite |
| Testing | Pest |
| Dev Env | Laravel Sail (Docker) |

---

## Database Schema

### Tables Created via Migrations

| Migration File | Table(s) |
|----------------|---------|
| `0001_01_01_000000` | `users`, `password_reset_tokens`, `sessions` |
| `0001_01_01_000001` | `cache`, `cache_locks` |
| `0001_01_01_000002` | `jobs`, `job_batches`, `failed_jobs` |
| `2025_12_31_164259` | `personal_access_tokens` (Sanctum) |
| `2025_11_04_171321` | `books` |
| `2026_02_10_164916` | `categories` |
| `2026_02_10_164924` | `tags` |
| `2026_02_10_164930` | `types` |
| `2026_05_19_111451` | `book_tag` (pivot, many-to-many) |

### `books` Table Columns
`id`, `designation` (unique), `description`, `type` (default: Texte), `langue` (default: Francais), `editeur` (default: Anonyme), `categorie` (default: Nouveau), `prix` (double, default: 0), `auteur` (default: Anonyme), `cover` (default: no_cover.jpg), `timestamps`

### `book_tag` Pivot
`book_id` (FK → books, cascade delete), `tag_id` (FK → tags, cascade delete). Composite PK.

---

## Models

### `Book`
- Fillable: designation, description, prix, auteur, cover, type, langue, editeur, categorie
- Relationships: `tags()` → `belongsToMany(Tag::class)`
- Scopes: `scopeWithCategorie`, `scopeWithType`, `scopeWithTags`

### `User`
- Traits: `HasFactory`, `Notifiable`, `HasApiTokens` (Sanctum)
- Fillable: name, email, password
- Casts: email_verified_at → datetime, password → hashed

### `Tag`
- Relationships: `books()` → `belongsToMany(Book::class)`

### `Categorie`, `Type`
- Simple models with `HasFactory`

---

## Controllers

### `BookController` (Web CRUD)
| Method | Action |
|--------|--------|
| `index()` | List all books |
| `create()` | Show create form |
| `store()` | Save book + upload cover to `storage/covers/` |
| `show($id)` | Book detail page |
| `edit($id)` | Edit form |
| `update($book)` | Update book + replace cover if new one uploaded |
| `destroy($book)` | Delete book + remove cover file |

Cover upload: validated (jpeg/jpg/png/gif), stored as `{timestamp}_{random16}.{ext}`.  
All write actions are logged with user IP.

### `BookApiController` (REST API)
Same CRUD as above but returns JSON. All actions logged with "by API" suffix.

### `MailBookController`
- Single `__invoke($book)` → sends book info email to authenticated user via `BookMail` mailable.

### `ProfileController` (Breeze)
- Edit profile, update name/email, change password, delete account.

### `Auth\ApiAuthController`
| Method | Endpoint | Action |
|--------|---------|--------|
| `register()` | POST /api/register | Create user + return Sanctum token |
| `login()` | POST /api/login | Authenticate + return Sanctum token |
| `logout()` | POST /api/logout | Revoke current token |

---

## Routes

### Web Routes (`routes/web.php`)

```
GET  /                          → index view
GET  /lang/{locale}             → switch language        [switchLanguage]
GET  /about                     → about view
GET  /contact                   → contact view
GET  /search                    → Livewire Search page   [book.search]

Resource /book → BookController (7 RESTful routes)
  GET    /book                  → book.index
  GET    /book/create           → book.create
  POST   /book                  → book.store
  GET    /book/{id}             → book.show
  GET    /book/{id}/edit        → book.edit
  PUT    /book/{id}             → book.update
  DELETE /book/{id}             → book.destroy

[auth middleware]
  GET    /dashboard             → dashboard view
  GET    /profile               → profile.edit
  PATCH  /profile               → profile.update
  DELETE /profile               → profile.destroy
  POST   /sendBook/{book}       → book.sendBookViaEmail
```

### API Routes (`routes/api.php`)

```
POST /api/register              → ApiAuthController@register (public)
POST /api/login                 → ApiAuthController@login    (public)

[auth:sanctum middleware]
  GET    /api/user              → authenticated user JSON
  POST   /api/logout            → ApiAuthController@logout

apiResource /api/books → BookApiController
  GET    /api/books             → index
  POST   /api/books             → store
  GET    /api/books/{id}        → show
  PATCH  /api/books/{id}        → update
  DELETE /api/books/{id}        → destroy
```

### Auth Routes (`routes/auth.php` — Breeze)
Standard Breeze routes: register, login, logout, forgot-password, reset-password, verify-email, confirm-password, change-password.

---

## Livewire Component — `Search`

**File:** `app/Livewire/Search.php`  
**View:** `resources/views/livewire/search.blade.php`

Real-time filtering with `wire:model.live` bindings:

| Property | Type | Purpose |
|----------|------|---------|
| `$current_categorie` | string | Filter by category (default: 'all') |
| `$current_type` | string | Filter by type |
| `$current_tags` | array | Filter by multiple tags |
| `$sortBy` | string | Sort: prix / created_at / designation |

- Pagination: 10 books per page (`WithPagination`)
- Pagination resets on every filter/sort change
- Sort direction: descending for `created_at`, ascending for others

---

## Views Structure

```
resources/views/
├── index.blade.php             Homepage (hero, categories, search box)
├── about.blade.php
├── contact.blade.php
├── dashboard.blade.php
├── layouts/
│   ├── app.blade.php           Main authenticated layout
│   ├── guest.blade.php         Auth layout
│   └── navigation.blade.php   Top navigation bar
├── partials/
│   ├── header.blade.php
│   └── footer.blade.php
├── book/
│   ├── index.blade.php         Book grid with view/edit/delete buttons
│   ├── create.blade.php        Book creation form
│   ├── edit.blade.php          Book edit form
│   └── show.blade.php          Book detail + buy + send-via-email buttons
├── livewire/
│   └── search.blade.php        Advanced search UI
├── auth/                       Breeze auth views (6 files)
├── profile/                    Profile edit + partials (3 files)
├── mails/
│   ├── layout.blade.php        Email base layout
│   └── sendbook.blade.php      Book info email template
└── components/                 Reusable UI components (alerts, buttons, inputs, modals, etc.)
```

---

## Authentication

- **Web:** Session-based via Breeze (login, register, logout, email verification, password reset, password confirmation)
- **API:** Token-based via Sanctum (`personal_access_tokens` table)
- **Middleware used:** `auth`, `guest`, `verified`, `auth:sanctum`

---

## Email Feature

- `BookMail` mailable class
- Template: `resources/views/mails/sendbook.blade.php`
- Triggered by `POST /sendBook/{book}` (auth required)
- Sends book details (designation, author, publisher, price, description, cover) to the authenticated user's email

---

## Multilingual Support

- Languages: **English** and **French**
- Translation files in `lang/en/` and `lang/fr/`
- Language switch via `GET /lang/{locale}` → sets locale in session
- Middleware `SetLocale` applies locale from session on every request
- All UI text uses `__('key')` translation helper

---

## REST API Testing

A `rest_client.http` file at the project root contains ready-to-use examples:
- Login and retrieve a Sanctum Bearer token
- Authenticated GET /api/books
- Authenticated POST /api/books (create a book)

---

## Git History Summary

| Commit | Description |
|--------|-------------|
| `dc1709f` | Add sending product info on email |
| `49bedf2` | Add language (multilingual support) |
| `a3f2d7e` | Add category, tag, type models + setup Breeze auth |
| `d28544d` | Before Breeze (pre-auth state) |
| `d8a14a5` | Add CRUD, flash messages, and cover CRUD |

---

## Features Summary

1. **Book CRUD** — create/read/update/delete with cover image upload
2. **Real-time Search** — Livewire component with category, type, tag filters and multi-sort
3. **User Auth** — Breeze scaffolding (session-based web + token-based API)
4. **REST API** — Full book CRUD + register/login/logout with Sanctum tokens
5. **Email** — Send book info to authenticated user's email
6. **Multilingual** — EN/FR with dynamic language switcher
7. **Responsive UI** — Tailwind CSS + Alpine.js + Blade components
8. **Many-to-Many Tags** — Books ↔ Tags pivot table with Livewire filter support
