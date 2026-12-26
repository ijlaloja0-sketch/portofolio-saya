# Portofolio Roja Ijlal — Versi Laravel

Website portofolio **Roja Ijlal** bertema **Neo-Brutalism** yang dibangun ulang menggunakan **Laravel 13** (PHP 8.4) dengan struktur MVC dan Blade template yang rapi.

## Fitur & Struktur

- **`routes/web.php`** — Route `/` (`PortofolioController@index`) dan redirect `/portofolio` → `/`.
- **`app/Http/Controllers/PortofolioController.php`** — Mengirim data portofolio dari `config/portofolio.php` ke view Blade.
- **`config/portofolio.php`** — Satu tempat untuk mengubah data profil, email, kampus, navigasi, ticker/marquee, riwayat pendidikan, dan daftar kegiatan.
- **`resources/views/layouts/app.blade.php`** — Layout utama (meta/OG tags, favicon, CSS/JS lewat helper `asset()`).
- **`resources/views/partials/`** — Partial Blade: `ticker.blade.php`, `header.blade.php`, `footer.blade.php`.
- **`resources/views/portofolio.blade.php`** — Konten utama (Hero, Marquee, Tentang, Pendidikan, Kegiatan, Kontak).
- **`public/assets/`** — Salinan CSS, JavaScript, font lokal (`Archivo Black`, `Plus Jakarta Sans`, `Space Mono`), favicon, dan foto.
- **`tests/Feature/PortofolioTest.php`** — Pengujian otomatis halaman portofolio dan redirect route.

## Cara Menjalankan

```powershell
cd laravel-portofolio
php artisan serve
```

Lalu buka `http://localhost:8000` di browser.

> Jika baru pertama kali menjalankan di komputer lain:
> ```powershell
> composer install
> copy .env.example .env
> php artisan key:generate
> php artisan migrate
> php artisan serve
> ```

## Kustomisasi Data

Cukup edit **`config/portofolio.php`** untuk mengganti:
- Nama, kampus, jurusan, fokus, dan teks stiker
- Alamat email kontak (`profile.email`)
- Daftar navigasi, ticker, dan marquee
- Riwayat pendidikan (`education`)
- Konten & foto kegiatan (`hiking` dan `activities`)

Setelah mengubah file CSS/JS di `public/assets/`, naikkan nilai `meta.asset_version` di `config/portofolio.php` agar browser memuat file terbaru.

## Pengujian

```powershell
php artisan test
```
