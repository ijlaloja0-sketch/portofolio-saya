# Portofolio Roja Ijlal — Tema Brutalism

Website portofolio untuk **Roja Ijlal**, mahasiswa Ilmu Komputer di Universitas Bina Bangsa Getsempena yang ingin menjadi developer dan sedang belajar membangun web dengan Laravel.

Desain dikembangkan ulang dari file asli `Downloads/portofolio.blade.php` (tidak diubah) menjadi dua versi dengan isi yang sama:

| File | Kegunaan |
| --- | --- |
| `index.html` + folder `assets/` | Versi statis multi-file. Cukup klik dua kali `index.html` di browser, tanpa server. |
| `portofolio.blade.php` | Versi Laravel satu file (CSS, JS, font, favicon sudah di dalamnya). Hanya butuh gambar di `public/images/` (5 foto). |

---

## 1. Memahami file asli `portofolio.blade.php`

File asli (59 baris) adalah **satu halaman HTML statis** dengan CSS inline di dalam `<style>`. Meskipun berekstensi `.blade.php`, file itu **belum memakai fitur Blade sama sekali**: tidak ada `@extends`, `@section`, `{{ }}`, atau `@php`. Jadi file itu bisa dipanggil Laravel sebagai view, tetapi belum memanfaatkan helper seperti `asset()`.

Isi dan strukturnya:

- **Header hijau** (`--court: #0f6b4f`) berisi navigasi jangkar `#tentang`, `#pendidikan`, `#hobi`, judul `<h1>Roja Ijlal</h1>`, dan tagline "Mahasiswa Ilmu Komputer yang ingin menjadi developer."
- **Section Tentang saya** — satu paragraf perkenalan (Ilmu Komputer, Universitas Bina Bangsa Getsempena, ingin menjadi developer, sedang belajar Laravel).
- **Section Riwayat pendidikan** — daftar 4 item: Universitas Bina Bangsa Getsempena (Ilmu Komputer), SMK Negeri 1 Aceh Barat Daya, SMP Negeri 2 Lama Inong, SD Negeri 1 Meulaboh.
- **Section Hobi** — satu kalimat: suka bermain badminton dan jogging.
- **Variabel warna**: `--bg #f3f7f5`, `--ink #10261f`, `--court #0f6b4f`, `--line #cbdcd4`. Font `system-ui`, lebar konten maksimal 760px.

Yang sudah bagus: ringan, semantik dasar rapi (header, main, section, h2, ul), sudah ada meta viewport dan judul responsif `clamp()`.
Yang belum ada: foto diri, bagian kontak, status tautan navigasi aktif, menu mobile, JavaScript, meta description, skip link, dan tampilan hobi yang menarik. Semua itu ditambahkan di versi baru **tanpa mengarang fakta baru** — data tetap sesuai file asli dan foto lampiran.

**Tambahan dari pemilik (revisi Brutalism):** bagian Hobi diperluas menjadi **Kegiatan** (`#kegiatan`) berisi tiga aktivitas dengan bahasa yang profesional:

1. **Hiking** — kartu utama dengan dua foto dokumentasi (panorama lembah dan hutan berkabut) serta nilai yang dilatih: daya tahan, fokus, konsistensi.
2. **Lari Casual** — pelari santai untuk kebugaran, stamina, dan keseimbangan pikiran. Kartu oranye dengan **foto asli** selfie saat berlari di jalan pedesaan (rasio 4:5, dipotong agar wajah, baju, dan sepatu tetap masuk bingkai).
3. **Badminton** — melatih refleks, fokus, dan sportivitas sekaligus menjaga kebugaran. Kartu hijau dengan **foto asli** saat bermain badminton di lapangan indoor (rasio 4:5, dipotong lebih dekat ke pemain).

Kedua kartu memakai foto portrait penuh di bagian atas (rasio 4:5) dengan bilah caption hitam (`LARI PAGI — 02`, `DI LAPANGAN — 03`), lalu ikon, nomor, judul, dan teks di badan kartu berwarna oranye/hijau. Saat kartu di-hover, foto membesar halus 4%.

Tautan navigasi "Hobi" di header dan footer diganti menjadi "Kegiatan" (`#kegiatan`).

---

## 2. Tema UI/UX: Brutalism

Diterapkan *neo-brutalism* yang terbaca jelas namun tetap rapi:

- **Warna**: kertas krem `#f2eee3`, tinta `#111110`, hijau stabilo `#c8f53c`, oranye `#ff5b2e`, biru listrik `#2d4bff` (hanya untuk outline fokus).
- **Bentuk**: garis tepi 3px, bayangan keras tanpa blur (`6px 6px 0`), sudut tajam tanpa `border-radius`, pola titik di area hero.
- **Tipografi**: `Archivo Black` untuk judul besar (huruf kapital, garis luar/*outline* pada nama "Ijlal"), `Plus Jakarta Sans` untuk teks isi, `Space Mono` untuk label, nomor, tombol, dan navigasi.
- **Komponen khas**: ticker atas, pita marquee hijau, kartu foto bergaya jendela file (`roja_ijlal.jpg`), stiker miring "Calon Developer" dan "Sedang Belajar Laravel", tabel fakta bergaris, daftar pendidikan gelap yang berubah hijau saat di-hover, kartu **Hiking** lebar dengan galeri dua foto berbingkai, kartu **Lari Casual** (oranye) & **Badminton** (hijau) dengan foto portrait dan bilah caption hitam, bagian kontak hijau stabilo, header yang berubah hitam saat digulir.
- **Interaksi**: menu mobile (tutup dengan Escape / klik di luar / klik tautan), tautan navigasi aktif mengikuti bagian yang dibaca, tombol kembali ke atas (sembunyi saat footer terlihat), animasi *reveal* saat digulir, tahun footer otomatis.
- **Aksesibilitas**: skip link, `:focus-visible` kontras tinggi di semua latar, `aria-expanded`/`aria-label` pada tombol menu, `aria-hidden` pada elemen dekoratif, teks alternatif foto, dan `prefers-reduced-motion` — bila pengguna memilih kurangi gerakan, ticker/marquee menjadi pita teks diam yang tersusun rapi dan semua konten langsung terlihat. Tanpa JavaScript pun seluruh konten tetap tampil.

---

## 3. Struktur folder

```
Default Project/
├─ index.html                  ← versi statis (buka langsung di browser)
├─ portofolio.blade.php        ← versi Laravel satu file
├─ README.md
└─ assets/
   ├─ css/style.css            ← seluruh gaya (token warna & font di bagian atas)
   ├─ js/main.js               ← interaksi tanpa library
   ├─ img/roja-ijlal.jpg       ← foto profil (dari lampiran)
   ├─ img/kegiatan-hiking-1.jpg ← foto hiking: panorama lembah (900×1200)
   ├─ img/kegiatan-hiking-2.jpg ← foto hiking: hutan berkabut (900×1200)
   ├─ img/kegiatan-lari-casual.jpg  ← foto lari casual (1000×1250, rasio 4:5)
   ├─ img/kegiatan-badminton.jpg    ← foto badminton (1000×1250, rasio 4:5)
   ├─ img/favicon.svg          ← favicon "R" hijau stabilo
   └─ fonts/                   ← font self-hosted (woff2, subset latin)
```

---

## 4. Cara membuka versi statis

Klik dua kali `index.html`, atau kalau ingin lewat server lokal:

```powershell
# jalankan di folder proyek
python -m http.server 8000
# lalu buka http://localhost:8000
```

Semua aset (font, foto, CSS, JS) lokal, jadi tidak butuh internet.

---

## 5. Cara memakai di Laravel

1. Salin `portofolio.blade.php` ke `resources/views/portofolio.blade.php`.
2. Salin kelima foto dari `assets/img/` ke `public/images/`: `roja-ijlal.jpg`, `kegiatan-hiking-1.jpg`, `kegiatan-hiking-2.jpg`, `kegiatan-lari-casual.jpg`, `kegiatan-badminton.jpg`.
3. Tambahkan route di `routes/web.php`:

   ```php
   use Illuminate\Support\Facades\Route;

   Route::view('/portofolio', 'portofolio');

   // atau kalau ingin langsung di halaman utama:
   // Route::view('/', 'portofolio');
   ```

4. Buka `http://localhost:8000/portofolio` (sesuaikan dengan server Laravel-mu). Jika tampilan belum berubah setelah diedit, jalankan `php artisan view:clear`.

Yang sudah diurus oleh file Blade:

- CSS, JavaScript, ketiga font (tertanam sebagai data URI), dan favicon (data URI) — tidak perlu file aset lain.
- Gambar memakai `{{ asset('images/...') }}` (foto profil, dua foto hiking, foto lari casual, dan foto badminton).
- Tahun footer memakai `{{ date('Y') }}`.
- Email kontak memakai variabel `$email` di blok `@php` paling atas file.
- Komentar HTML diganti komentar Blade `{{-- --}}` agar tidak ikut terkirim ke browser.

> Catatan: di mesin ini belum ada PHP/Laravel untuk merender file Blade secara langsung. Struktur Blade sudah diperiksa (hanya `@php`/`@endphp` sebagai direktif, tidak ada `{{` liar di CSS/JS, `@media`/`@font-face`/`@keyframes` aman karena bukan direktif Blade), tetapi uji tampil di Laravel tetap disarankan.

---

## 6. Kustomisasi

### Email

Email kontak yang terpasang: **`ijlaloja0@gmail.com`** (dipakai pada tombol "Kirim Email" dan tautan email di bagian Kontak).

- **Versi statis** — bila alamat berganti, ganti 3 tempat di `index.html`: dua tautan `mailto:` dan satu teks yang tampil di bagian Kontak (ditandai komentar `<!-- Email kontak: ... -->`).
- **Versi Laravel** — cukup ganti satu tempat di blok `@php` bagian atas `portofolio.blade.php`:

  ```php
  $email = 'ijlaloja0@gmail.com'; // ganti di sini bila email berubah
  ```

### Warna & font

Semua warna dan font diatur lewat variabel di bagian atas `assets/css/style.css` (di `portofolio.blade.php` ada di dalam `<style>`):

```css
--paper: #f2eee3;   /* latar kertas */
--ink: #111110;     /* teks & garis */
--lime: #c8f53c;    /* aksen utama */
--orange: #ff5b2e;  /* aksen kedua */
--blue: #2d4bff;    /* outline fokus */
--font-display / --font-sans / --font-mono
```

Setelah mengubah `style.css` atau `main.js` pada versi statis, naikkan angka `?v=5` di `index.html` agar browser tidak memakai cache lama.

### Isi & foto

- Teks ada di `index.html` (lalu disalin ke versi Blade; jika mengubah versi statis, salin perubahannya ke `portofolio.blade.php` atau bangun ulang).
- Ganti foto di `assets/img/roja-ijlal.jpg` (dan `public/images/roja-ijlal.jpg` untuk Laravel). Rasio yang dipakai 4:5; atribut `width="1152" height="1536"` boleh disesuaikan.
- Foto kegiatan hiking ada di `assets/img/kegiatan-hiking-1.jpg` dan `kegiatan-hiking-2.jpg` (rasio 3:4, `width="900" height="1200"`). Teks kegiatan ada di bagian `#kegiatan` pada `index.html`.
- Foto kartu Lari Casual dan Badminton ada di `assets/img/kegiatan-lari-casual.jpg` dan `kegiatan-badminton.jpg` (rasio 4:5, `width="1000" height="1250"`, hasil potong dari foto asli pemilik). Kalau ingin mengganti foto, timpa file dengan nama yang sama (disarankan rasio 4:5) atau ubah `src` pada `<figure class="hobby-figure">` di `index.html`, lalu salin ke `public/images/` dan bangun ulang file Blade.

---

## 7. Font & lisensi

Ketiga font berlisensi **SIL Open Font License 1.1** (boleh dipakai gratis, termasuk komersial) dan disimpan lokal di `assets/fonts/`:

| Font | Peran | Berkas |
| --- | --- | --- |
| Archivo Black | Judul & angka besar | `archivo-black-latin.woff2` |
| Plus Jakarta Sans | Teks isi (variable 200–800) | `plus-jakarta-sans-latin.woff2` |
| Space Mono 700 | Label, tombol, navigasi | `space-mono-700-latin.woff2` |

Berkas berupa subset latin; untuk karakter di luar latin (misalnya aksara Arab/Jawi) browser akan memakai font cadangan sistem.
