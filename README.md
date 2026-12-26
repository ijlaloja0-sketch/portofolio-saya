# Portofolio Roja Ijlal

Website portofolio **Roja Ijlal** (mahasiswa Ilmu Komputer, Universitas Bina Bangsa Getsempena) dengan tema **Neo-Brutalism**.

## Struktur Repository

```text
portofolio-saya/
├── laravel-portofolio/   # Versi utama — proyek Laravel 13 lengkap (animasi terbaru)
└── versi-statis/         # Versi arsip — HTML statis (index.html + assets/) & Blade satu file
```

## Menjalankan Versi Laravel (Utama)

```bash
cd laravel-portofolio
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Lalu buka `http://127.0.0.1:8000` di browser. Dokumentasi lengkap ada di [`laravel-portofolio/README.md`](laravel-portofolio/README.md).

## Membuka Versi Statis

Buka langsung `versi-statis/index.html` di browser tanpa server. Dokumentasi lengkap ada di [`versi-statis/README.md`](versi-statis/README.md).
