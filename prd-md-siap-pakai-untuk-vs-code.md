# Product Requirements Document (PRD) — FurniAR UMKM (WebAR)

## 1. Deskripsi Proyek

Aplikasi web katalog **Augmented Reality (WebAR)** ringan untuk produk furniture UMKM. Aplikasi ini dirancang sebagai media simulasi visualisasi produk 3D berskala 1:1 langsung dari browser *smartphone* (tanpa instalasi APK) sekaligus instrumen pengumpulan data survei penelitian (*Augmented Reality $\rightarrow$ Pengalaman Konsumen $\rightarrow$ Minat Beli*).

## 2. Tujuan Teknis

* Menampilkan katalog produk furniture UMKM dan detail spesifikasi.
* Memungkinkan pengguna melihat model 3D (`.glb`/`.usdz`) dan menempatkannya di ruang nyata menggunakan `<model-viewer>` (ARCore/ARKit).
* Mencatat durasi sesi AR dan menyediakan form kuesioner skala Likert (1–5) yang terintegrasi database.
* Menyediakan fitur ekspor data responden ke format `.csv` untuk kebutuhan analisis **SEM-PLS (SmartPLS)**.

## 3. Tech Stack

* **Backend:** PHP 8.2+, Laravel 11
* **Database:** MySQL / SQLite (untuk development cepat di VS Code)
* **Frontend:** Blade Template, Tailwind CSS, Alpine.js (opsional)
* **AR Engine:** Google `<model-viewer>` (via CDN)
* **3D Assets:** Format `.glb` (Android/Web) & `.usdz` (iOS), ukuran maks. 5 MB per file

## 4. Struktur Database (Skema Tabel)

### `products`

* `id` (bigint, PK)
* `name` (string) — nama produk furniture
* `umkm_name` (string) — nama mitra UMKM
* `whatsapp_number` (string) — nomor WA tujuan pesanan
* `price` (decimal)
* `dimensions` (string) — contoh: `120 x 60 x 75 cm`
* `description` (text)
* `thumbnail_path` (string)
* `model_glb_path` (string) — path file `.glb`
* `model_usdz_path` (string, nullable) — path file `.usdz`
* `created_at`, `updated_at`

### `ar_sessions`

* `id` (bigint, PK)
* `product_id` (foreignId -> products.id)
* `session_token` (string) — identifikasi anonim
* `duration_seconds` (integer, default 0)
* `device_type` (string, nullable)
* `created_at`, `updated_at`

### `survey_responses`

* `id` (bigint, PK)
* `ar_session_id` (foreignId -> ar_sessions.id, nullable)
* `product_id` (foreignId -> products.id, nullable)
* `respondent_age` (string)
* `respondent_gender` (string)
* `answers` (json) — menyimpan skor skala Likert (1–5) untuk indikator AR, Pengalaman Konsumen, dan Minat Beli
* `created_at`, `updated_at`

## 5. Rencana Route (`routes/web.php`)

* `GET /` — Halaman katalog produk furniture UMKM
* `GET /products/{product}` — Halaman detail produk + penampil 3D & tombol **AR**
* `POST /api/ar-sessions` — Mencatat mulai/durasi sesi AR secara anonim
* `GET /survey/{product?}` — Halaman form kuesioner penelitian (skala Likert 1–5)
* `POST /survey` — Simpan hasil kuesioner ke database
* `GET /admin/products` — CRUD produk & unggah file `.glb`/`.usdz`
* `GET /admin/export-csv` — Unduh seluruh data `survey_responses` dalam format `.csv`

## 6. Spesifikasi Komponen `<model-viewer>`

Setiap halaman detail produk wajib merender tag berikut agar otomatis mendukung WebAR di Android dan iOS:

```html
<script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.5.0/model-viewer.min.js"></script>

<model-viewer
  src="{{ asset('storage/' . $product->model_glb_path) }}"
  ios-src="{{ $product->model_usdz_path ? asset('storage/' . $product->model_usdz_path) : '' }}"
  alt="{{ $product->name }}"
  ar
  ar-modes="webxr scene-viewer quick-look"
  camera-controls
  auto-rotate
  shadow-intensity="1"
  class="w-full h-96 bg-gray-100 rounded-xl">
  <button slot="ar-button" class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow">
    Lihat di Ruang Anda (AR)
  </button>
</model-viewer>
```

## 7. Checklist Pengembangan (Task Breakdown)

* \[ \] Inisialisasi proyek Laravel & konfigurasi `.env` + `php artisan storage:link`
* \[ \] Buat migration & model (`Product`, `ArSession`, `SurveyResponse`)
* \[ \] Buat Seeder 3–5 produk dummy furniture UMKM
* \[ \] Buat `ProductController` & tampilan Blade katalog + detail `<model-viewer>`
* \[ \] Buat `SurveyController` & form kuesioner skala Likert 1–5
* \[ \] Buat tombol **Hubungi UMKM via WhatsApp** dengan pesan otomatis nama produk
* \[ \] Buat endpoint `/admin/export-csv` menggunakan `streamDownload` PHP
* \[ \] Uji coba WebAR menggunakan HP Android (Chrome) / iOS (Safari) via HTTPS (ngrok/cloudflared saat lokal)