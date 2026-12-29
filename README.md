# Laravel Blade Boilerplate

Boilerplate aplikasi berbasis Laravel dengan manajemen hak akses, serta fitur ekspor dan impor dokumen.

## Teknologi & Package

- **Laravel** — Framework utama aplikasi.
- **Maatwebsite Excel** (`maatwebsite/excel`) — Impor dan ekspor file Excel.
- **Laravel DomPDF** (`barryvdh/laravel-dompdf`) — Pembuatan dokumen PDF.

## Fitur Utama

- Manajemen Role dan Permission.
- Impor dan ekspor Excel.
- Pembuatan dokumen PDF.
- Struktur aplikasi berbasis Domain-Driven Design (DDD).
- Pemisahan lapisan aplikasi dengan pendekatan Concentric Architecture.
- Pengelolaan respons API dan exception secara terstruktur.

## Instalasi

```bash
git clone <repository-url>
cd <project-directory>

composer install

cp .env.example .env

php artisan migrate

php artisan serve
```

Sesuaikan konfigurasi database dan environment pada file `.env` sebelum menjalankan migrasi.