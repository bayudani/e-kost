# e-kost — Agent Guide

## Quick start

```bash
cp .env.example .env && php artisan key:generate
composer install && npm install
npm run build
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Dev commands

| Command | Purpose |
|---|---|
| `npm run dev` | Vite dev server with HMR |
| `npm run build` | Production Vite build |
| `php artisan serve` | Laravel dev server |
| `php artisan migrate --seed` | Migrate + seed demo data |
| `php artisan make:livewire <Name>` | Create Livewire component |
| `php artisan storage:link` | Link `public/storage` |
| `./vendor/bin/phpunit` | Run all tests |
| `./vendor/bin/phpunit tests/Feature/<Test>` | Single test file |
| `./vendor/bin/phpunit --filter <method>` | Single test method |
| `./vendor/bin/pint` | Format PHP code (Laravel Pint) |

Tests **do not use** `RefreshDatabase` by default — only `ProfileTest` does. Most tests require DB state. Run `migrate --seed` first.

## Architecture

**Laravel 10 + Livewire 4 (full SFC) + Tailwind CSS 3 + Alpine.js 3**

- **No router-based controllers** — all pages are full-page Livewire components.
- The only exception: `ApiChatController` (AJAX endpoints for real-time chat), `ProfileController` (Breeze scaffold), and auth controllers (Breeze).
- Custom `role` middleware (`app/Http/Middleware/RoleMiddleware.php`) registered as `'role'` alias in `Kernel.php`. Route groups use `middleware:['auth', 'role:admin|penjual|pembeli']`.

### Roles & routing

Routes are in `routes/web.php`. Three role-based groups under prefix/name:

| Role | Prefix | Default redirect |
|---|---|---|
| `admin` | `/admin` | `admin.user` |
| `penjual` | `/penjual` | `penjual.barang` |
| `pembeli` | `/pembeli` | `pembeli.katalog` |

The `/'` and `/dashboard` routes redirect based on `auth()->user()->role`.

### Models (5 total)

| Model | Table | Key fields |
|---|---|---|
| `User` | `users` | `role` (enum: admin/pembeli/penjual), bank fields (`no_hp`, `nama_bank`, `no_rekening`, `atas_nama`) |
| `Kategori` | `kategoris` | `nama_kategori` (enum: elektronik/non elektronik) |
| `Barang` | `barangs` | `kategori_id`, `user_id`, `status` (enum: tersedia/terjual) |
| `Chat` | `chats` | `id_pengirim`, `id_penerima`, `id_barang`, `is_read`, `pesan` |
| `Transaksi` | `transaksis` | `id_barang`, `id_pembeli`, `id_penjual`, `metode_pembayaran` (COD/Transfer), `status_transaksi` (5 states) |

### Real-time chat

Chat uses a **polling approach**: `ApiChatController@fetch` (GET) and `ApiChatController@send` (POST) at `/api/chat/*`. The frontend polls `fetch` via JS. The controller auto-marks messages as `is_read = true` when fetched.

### Deploy

Vercel-based (`vercel.json`): PHP 8.2 via `vercel-php`, static assets from `/public`. Routes: `/build/*`, `/storage/*`, `/images/*` served statically; everything else hits `api/index.php`. Vendor excluded from Vercel via `.vercelignore`.

### Seeder

`DatabaseSeeder` creates 3 users (admin/ulla/rilla), 2 categories, 2 barang, 2 chat messages, and 3 transaksi records. All passwords are `password`.

## Style notes

- Code comments are in **Indonesian** (Bahasa). Keep this pattern for new code.
- `.editorconfig`: 4-space indent, LF line endings, UTF-8.
- Laravel Pint for formatting.
- No PHP type-checker (Phpstan/Psalm) configured.
