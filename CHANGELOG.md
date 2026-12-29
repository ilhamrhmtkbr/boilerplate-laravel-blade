# Changelog

Seluruh perubahan penting pada proyek ini akan didokumentasikan dalam file ini.

Format changelog mengikuti prinsip [Keep a Changelog](https://keepachangelog.com/en/1.1.0), dengan versioning berdasarkan [Semantic Versioning](https://semver.org/).

## [2.0.0] - 2026-12-29

### Notes
- Integrasi Slack membutuhkan konfigurasi `LOG_SLACK_WEBHOOK_URL` pada `.env`. Pengiriman notifikasi Slack belum diuji.
- `LOG_LEVEL=error` membatasi pencatatan log berdasarkan level yang dikonfigurasi.
- Contoh `DB::transaction()` pada Create Action masih berupa komentar dan belum menjadi implementasi otomatis.
- Contoh transaksi sebaiknya dihasilkan pada folder terpisah.

### Added
- Integrasi `spatie/laravel-permission` untuk manajemen Role dan Permission.
- Middleware `SetApiLocale` untuk pengaturan bahasa respons API.
- Dukungan terjemahan bahasa Indonesia melalui `lang/id.json` dan `lang/id/validation.php`.
- `ApiResponseTest` untuk pengujian respons API.
- Dukungan integrasi Slack logging melalui konfigurasi Laravel logging.

### Changed
- Perombakan arsitektur DDD menggunakan pendekatan Concentric Architecture.
- Penyempurnaan dependency direction antarlapisan.
- Perbaikan mekanisme komunikasi Application dan Infrastructure.
- Penyempurnaan `ResponseApiHelper` untuk pengelolaan respons API.
- Penyempurnaan exception handling dan error handling.
- Penyempurnaan struktur dan implementasi boilerplate.
- Penyederhanaan struktur generator dengan menghilangkan lima file Command dan Query terpisah untuk setiap entity.
- Perubahan pola Action agar menerima argumen secara langsung.
- Penyesuaian Controller terhadap pola Action terbaru.
- Penyesuaian `ApiResponse`, `ApiExceptionRenderer`, `ModuleServiceProvider`, dan `config/ddd.php`.
- Perbaikan keamanan informasi error: respons HTTP 500 hanya menampilkan pesan `"Server error."`, termasuk ketika `APP_DEBUG=true`.
- Detail error internal tetap tersedia melalui file log.
- Penyederhanaan pesan resource not found agar tidak mengekspos nama entity dan ID.
- Penyesuaian pesan validasi agar lebih konsisten dan mendukung penerjemahan.
- Penyempurnaan konfigurasi bahasa API dengan `API_LOCALE`, menggunakan bahasa Inggris (`en`) sebagai default dan mendukung bahasa Indonesia (`id`).

### Breaking Changes
- Perubahan struktur dan pola implementasi arsitektur dari versi 1.x.
- Penyesuaian implementasi aplikasi diperlukan agar sesuai dengan arsitektur terbaru.
- Perubahan pola implementasi Action dan Controller.
- Penghapusan struktur Command dan Query terpisah dari generator lama.
- Penyesuaian konfigurasi dan mekanisme komunikasi antarlapisan.
- Penyesuaian implementasi aplikasi diperlukan agar kompatibel dengan arsitektur dan pola generator terbaru.

## [1.0.0] - 2026-05-22

### Added
- Rilis awal Laravel API Sanctum Boilerplate.
- Fondasi struktur aplikasi awal.