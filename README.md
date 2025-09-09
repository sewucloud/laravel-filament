# Laravel Filament — Setup Guide

Panduan singkat untuk menyiapkan proyek Laravel dengan Filament Panel.

## Instalasi

1) Buat project Laravel

```
composer create-project laravel/laravel laravel-filament 12.*
cd laravel-filament
```

2) Install Filament Panel

```
composer require filament/filament:4.*
php artisan filament:install --panels
```

3) Konfigurasi environment (.env)

Isi konfigurasi database (contoh PostgreSQL) dan pengaturan aplikasi/sesi:

```
# Database
DB_CONNECTION=pgsql
DB_HOST=svc-postgres-a-xx.live.svc.cluster.local
DB_PORT=5432
DB_DATABASE=db_xxxxxx
DB_USERNAME=user_xxxxxx
DB_PASSWORD=xxxxxxxxxxxx

# Session
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
SESSION_SAME_SITE=lax
SESSION_COOKIE=laravel-filament

# App
APP_NAME="Laravel Filament"
APP_ENV=production
APP_KEY=
APP_DEBUG=true
APP_URL=
ASSET_URL=/
```

Opsional namun direkomendasikan, isi `APP_KEY` dengan:

```
php artisan key:generate
```

4) Jalankan migrasi awal dan buat user Filament

```
php artisan migrate
php artisan make:filament-user
# contoh: name: John Doe, username: john.doe@gmail.com, password: 123456
```

5) Buat model Employee beserta migrasinya

```
php artisan make:model Employee -m
```

Lengkapi file migration dan model sesuai kebutuhan, lalu jalankan migrasi:

```
php artisan migrate
```

6) Generate Filament Resource untuk Employee

```
php artisan make:filament-resource Employee --generate
```

7) Publish asset Livewire (jika diperlukan)

```
php artisan livewire:publish --assets
```

## Konfigurasi Tambahan

- Force HTTPS saat production di `app/Providers/AppServiceProvider.php`:

```php
use Illuminate\Support\Facades\URL;

public function boot(): void
{
    if (env('APP_ENV') === 'production') {
        URL::forceScheme('https');
    }
}
```

- Batasi akses ke Panel (contoh: hanya email `@gmail.com`) di `app/Models/User.php`:

```php
use Filament\Panel;

public function canAccessPanel(Panel $panel): bool
{
    return str_ends_with($this->email, '@gmail.com');
}
```

## Packaging (opsional)

Jika perlu mengarsipkan (zip) project `laravel-filament`, Anda bisa mengecualikan file berikut untuk memperkecil ukuran:

- `.editorconfig`
- `.env.example`
- `.gitattributes`
- `.gitignore`