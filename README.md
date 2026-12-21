# FurniAR UMKM (WebAR)

Katalog furniture UMKM berbasis WebAR: tampilkan model 3D berskala ruang nyata langsung dari browser HP
(tanpa instalasi aplikasi), dengan kuesioner penelitian Likert 1–5 dan ekspor CSV untuk SmartPLS/SEM-PLS.

Alur penelitian: **Augmented Reality → Pengalaman Konsumen → Minat Beli**

## Tech stack

- PHP 8.2+, Laravel 11, Blade + Tailwind CSS (Vite)
- Database SQLite (default, untuk development) — bisa diganti MySQL di `.env`
- Google `<model-viewer>` 3.5.0 untuk 3D/WebAR (`.glb` Android/Web, `.usdz` iOS, maks. 5 MB/file)

## Menjalankan di lokal (Windows/XAMPP/Laragon)

```powershell
composer install
npm install
npm run build
copy .env.example .env   # sudah tersedia; jika baru, isi APP_KEY dengan: php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Lalu buka <http://localhost:8000>.

Database awal terisi 5 produk dummy (Seeder). File model/thumbnail dummy berada di
`storage/app/public/models/` dan `storage/app/public/thumbnails/` — ganti lewat halaman Admin.

## Fitur & route

| Route | Keterangan |
|---|---|
| `GET /` | Katalog produk (dengan pencarian nama/UMKM) |
| `GET /products/{product}` | Detail produk + penampil 3D `<model-viewer>` + tombol AR + WhatsApp |
| `GET /ar/katalog` | Mode Katalog AR (MindAR): sorot foto produk di kertas/katalog → model 3D muncul di atasnya dengan kartu nama/harga/WA; model bisa digeser, diputar, diperbesar. Target saat ini dikompilasi dari foto 20 produk pertama (`public/targets/catalog-targets.mind`) |
| `POST /api/ar-sessions` | Catat sesi AR anonim & durasinya (dikirim otomatis oleh halaman detail) |
| `GET /survey/{product?}` | Kuesioner Likert 1–5 sesuai proposal: AR (X, eksogen), Pengalaman Konsumen (Z, mediasi), Minat Beli (Y, endogen) — AR1–AR4, PK1–PK4, MB1–MB4 + usia, jenis kelamin, dan screening purposive (pernah memakai/melihat AR & konsumen furniture UMKM) |
| `POST /survey` | Simpan jawaban ke `survey_responses` (JSON) |
| `GET /admin/products` | CRUD produk & unggah `.glb`/`.usdz`/thumbnail |
| `GET /admin/export-csv` | Unduh semua respons survei sebagai CSV datar (kolom AR1…MB4) untuk SmartPLS |

Catatan: halaman Admin terproteksi **login** di `/admin/login`. Akun awal (setelah
`php artisan db:seed --class=AdminUserSeeder`): `admin@furniar.id` / `admin123` — ganti lewat
`ADMIN_EMAIL`/`ADMIN_PASSWORD` di `.env` sebelum dipakai di luar pengembangan.

## Uji WebAR di HP (wajib HTTPS)

WebAR (`scene-viewer`/`quick-look`) hanya bekerja lewat HTTPS. Saat `php artisan serve`, expose server
dengan tunnel, misalnya:

```powershell
ngrok http 8000
# atau: cloudflared tunnel --url http://localhost:8000
```

Buka URL `https://…` dari HP Android (Chrome) / iOS (Safari). Pastikan ukuran model sesuai metrik aslinya
(katalog mencantumkan dimensi) agar skala AR 1:1.

> Agar URL model/thumbnail yang dirender mengarah ke tunnel (bukan `localhost`), sesuaikan `APP_URL`
> di `.env` dengan URL tunnel, lalu jalankan `php artisan config:clear`.

## Ekspor untuk SmartPLS

Buka `/admin/export-csv` — file berisi satu baris per responden dengan kolom indikator yang sudah datar
(`AR1`–`AR4`, `PK1`–`PK4`, `MB1`–`MB4`) plus `product_id`, durasi sesi AR, usia, dan jenis kelamin,
siap diimpor langsung ke SmartPLS.

## Kredit model dummy

Model 3D dummy oleh [vinish.dev](https://vinish.dev/free-3d-models/) (CC BY 4.0).
Thumbnail dummy dari Unsplash. Gantikan keduanya dengan aset asli mitra UMKM.
