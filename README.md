# HY Karaoke & Lounge

Aplikasi web **Sistem Informasi Manajemen, Reservasi Online, & Point of Sale (POS)** untuk **HY Karaoke & Lounge**. Proyek ini dibangun dengan **Laravel 13** dan mencakup portal publik pelanggan (katalog kamar, katalog F&B/Miras, pencarian lagu, promo, serta formulir reservasi online dengan pre-order dan integrasi WhatsApp), panel operasional **Kasir/POS**, serta panel eksekutif **Owner**.

---

## Tech Stack & Arsitektur

- **Backend:** PHP `^8.3` (teruji pada PHP 8.4), Laravel Framework `^13.17`
- **Frontend:** Laravel Blade Templates, Tailwind CSS (CDN + Vite `@tailwindcss/vite` `^4.0.0`), Font Awesome `6.5.1`, SweetAlert2 `11`, Google Fonts (*Plus Jakarta Sans*), Vanilla JavaScript
- **Build Tool:** Vite `^8.0.0` (`laravel-vite-plugin` `^3.1`)
- **Database:** MySQL (Laragon / Produksi) atau SQLite (pengembangan lokal / testing)
- **Media / Image Upload:** Cloudinary (unsigned upload langsung dari browser pada panel Owner)
- **Deployment:** Vercel (`vercel-php@0.8.0` melalui `api/index.php` dan `vercel.json`)

---

## Fitur Utama Berdasarkan Role

### 1. Pelanggan / Publik
- **Beranda (`/`):** Menampilkan highlight promo aktif, kategori ruangan karaoke, paket bundling, koleksi *Spirits & Miras* unggulan, dan pencarian lagu cepat.
- **Daftar Kamar (`/rooms`):** Informasi tipe kamar (*Small, Medium, Large, VIP*), kapasitas, fasilitas, dan tarif per jam.
- **Katalog Menu & Miras (`/menu`):** Daftar menu F&B, *softdrinks*, serta minuman beralkohol dengan filter kategori, pencarian kata kunci, badge kadar alkohol (`ABV`), satuan kemasan, gambar produk, dan tombol pre-order.
- **Song Finder (`/song-finder`):** Pencarian database lagu berdasarkan judul, artis, genre, dan bahasa.
- **Promo (`/promos`):** Daftar promo aktif yang tersedia.
- **Reservasi Online & Pre-Order (`/reservation`):**
  - Pemilihan kamar reguler atau paket bundling, tanggal, jam mulai, dan durasi sewa.
  - Opsi add-on **Pemandu Lagu (LC)** dengan pemilihan personel favorit, pembatasan durasi/kuota otomatis, dan kalkulasi biaya real-time sesuai tarif masing-masing personel.
  - Pre-order makanan, minuman, dan miras dengan pengurangan stok otomatis saat reservasi disimpan.
  - Ringkasan estimasi biaya real-time dan halaman sukses reservasi dengan format pesan konfirmasi **WhatsApp** otomatis.

### 2. Kasir / Operasional (`/kasir/*` — middleware `role:kasir`)
- **Dashboard Kasir (`/kasir/dashboard`):** Ringkasan operasional harian kasir.
- **Room Monitoring Grid (`/kasir/rooms`):** Check-in tamu *walk-in*, tambah order F&B ke kamar aktif, penugasan LC, perpanjangan durasi sewa (*extend*), dan pembaruan status kamar.
- **Live Companion Tracker (`/kasir/companions`):** Pemantauan dan pembaruan status ketersediaan Pemandu Lagu (LC).
- **Manajemen Reservasi (`/kasir/reservations`):** Konfirmasi kedatangan atau pembatalan reservasi online dari pelanggan.
- **POS & Checkout (`/kasir/pos`, `/kasir/checkout`, `/kasir/receipt/{id}`):** Transaksi kasir di tempat dan cetak struk thermal.
- **Manajemen Shift (`/kasir/shifts`):** Buka shift kasir, pencatatan kas masuk/keluar (*cash movement*), dan tutup shift.

### 3. Owner / Admin (`/owner/*` — middleware `role:owner`)
- **Dashboard Eksekutif (`/owner/dashboard`):** Ringkasan performa bisnis dan operasional.
- **Master Data Produk F&B & Miras (`/owner/products`):** Tambah, edit, dan hapus produk; unggah foto produk langsung ke Cloudinary; pengaturan harga modal (COGS), harga jual, margin profit, stok fisik, dan batas minimum alert stok.
- **Master Data Kamar (`/owner/rooms`):** Pengelolaan data kamar, kapasitas, tarif, serta *override* hold/block kamar.
- **Master Data Paket Bundling (`/owner/packages`):** Pengaturan paket gabungan sewa kamar, jam LC, dan item F&B.
- **Master Data & Performa LC (`/owner/companions`):** Pengelolaan data pemandu lagu, tarif per jam, dan persentase komisi.
- **Manajemen User (`/owner/users`):** Pengelolaan akun pengguna (Kasir & staf).
- **Laporan Keuangan (`/owner/reports` & `/owner/reports/export-csv`):** Analisis pendapatan, margin produk F&B/Miras, dan ekspor laporan ke CSV.

---

## Struktur Direktori Utama

```text
karoke/
├── api/                         # Entrypoint serverless PHP untuk Vercel (api/index.php)
├── app/
│   ├── Http/Controllers/        # AuthController, CustomerController, KasirController, OwnerController
│   └── Models/                  # Booking, BookingCompanion, BookingItem, CashierShift, CashMovement,
│                                # Companion, Package, PackageItem, Product, Promo, Room, Sale, SaleItem, Song, User
├── config/                      # Konfigurasi aplikasi (termasuk Cloudinary di config/services.php)
├── database/
│   ├── migrations/              # Skema tabel sistem karaoke & Laravel default
│   └── seeders/                 # DatabaseSeeder untuk data awal
├── public/                      # Aset publik, gambar produk lokal, dan hasil build Vite
├── resources/
│   └── views/
│       ├── auth/                # Halaman login & register
│       ├── customer/            # Beranda, rooms, menu, songs, promos, reservation, reservation_success
│       ├── kasir/               # Dashboard, rooms_grid, companions, reservations, pos, shifts, thermal_receipt
│       ├── owner/               # Dashboard, products, rooms, packages, companions, users, reports
│       ├── layouts/             # layouts/app.blade.php (publik) & layouts/admin.blade.php (kasir/owner)
│       └── partials/            # Komponen UI bersama (seperti stepper.blade.php)
├── routes/
│   └── web.php                  # Definisi seluruh route publik, kasir, dan owner
├── tests/                       # Pengujian fitur & unit (PHPUnit)
├── composer.json                # Dependensi PHP & skrip Laravel
├── package.json                 # Dependensi frontend & skrip Vite
└── vercel.json                  # Konfigurasi routing & environment runtime Vercel
```

---

## Panduan Instalasi & Menjalankan Secara Lokal (Windows / Laragon)

### Prasyarat
- **Laragon** (atau PHP `>= 8.3`, Composer, MySQL, dan Node.js/NPM)
- **Git**

### Langkah Instalasi

1. **Clone repositori** ke direktori web Laragon (misalnya `C:\laragon\www\karoke`):
   ```powershell
   git clone <url-repositori-anda> C:\laragon\www\karoke
   cd C:\laragon\www\karoke
   ```

2. **Install dependensi PHP & frontend**:
   ```powershell
   composer install
   npm install
   npm run build
   ```

3. **Salin file environment dan buat application key**:
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database** pada file `.env` (sesuaikan untuk MySQL di Laragon, atau gunakan SQLite jika ingin cepat mencoba), lalu buat database `karaoke_db` di MySQL/Laragon jika menggunakan MySQL.

5. **Jalankan migrasi dan seeder**:
   ```powershell
   php artisan migrate --seed
   ```

6. **Jalankan server lokal**:
   ```powershell
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://localhost:8000` (atau melalui virtual host Laragon seperti `http://karoke.test`).

---

## Akun Demo (Hasil `DatabaseSeeder`)

Setelah menjalankan `php artisan migrate --seed`, Anda dapat masuk melalui `/login` (tersedia juga tombol *Quick Demo Login 1-Klik* di halaman login) menggunakan akun berikut:

| Role | Username | Email | Password | Akses |
|---|---|---|---|---|
| **Owner** | `owner` | `owner@karaoke.com` | `password123` | Dashboard eksekutif, master data, user, laporan |
| **Kasir** | `kasir` *(atau `kasir2`)* | `kasir1@karaoke.com` *(atau `kasir2@karaoke.com`)* | `password123` | POS, monitoring room, LC tracker, reservasi, shift |
| **Customer** | `budi` | `budi@gmail.com` | `password123` | Reservasi online & riwayat akses pelanggan |

---

## Konfigurasi Environment (`.env`)

Berikut variabel environment utama yang digunakan aplikasi (isi nilai sesuai lingkungan masing-masing tanpa menyimpan kredensial asli ke repositori):

| Variabel | Keterangan | Contoh / Default |
|---|---|---|
| `APP_NAME` | Nama aplikasi | `HY Karaoke Lounge` |
| `APP_ENV` | Lingkungan aplikasi (`local` / `production`) | `local` |
| `APP_KEY` | Kunci enkripsi Laravel (hasil `php artisan key:generate`) | `base64:...` |
| `APP_DEBUG` | Mode debug (`true` saat development, `false` di produksi) | `true` |
| `APP_URL` | URL dasar aplikasi | `http://localhost:8000` |
| `DB_CONNECTION` | Driver database (`mysql` atau `sqlite`) | `mysql` |
| `DB_HOST` | Host server database | `127.0.0.1` |
| `DB_PORT` | Port database | `3306` |
| `DB_DATABASE` | Nama database | `karaoke_db` |
| `DB_USERNAME` | Username database | `root` |
| `DB_PASSWORD` | Password database | *(kosongkan jika default Laragon)* |
| `SESSION_DRIVER` | Driver sesi (`database` di lokal, `cookie` di Vercel) | `database` |
| `CACHE_STORE` | Driver cache (`database` di lokal, `array` di Vercel) | `database` |
| `FILESYSTEM_DISK` | Disk penyimpanan file | `local` |
| `CLOUDINARY_CLOUD_NAME` | Nama cloud Cloudinary untuk upload gambar produk di panel Owner | `<cloud-name-anda>` |
| `CLOUDINARY_UPLOAD_PRESET` | Nama *unsigned upload preset* Cloudinary | `<upload-preset-anda>` |

> **Catatan Deployment Vercel:** Pengaturan `APP_CONFIG_CACHE`, `VIEW_COMPILED_PATH` (`/tmp`), `CACHE_STORE=array`, `SESSION_DRIVER=cookie`, dan `LOG_CHANNEL=stderr` sudah dikonfigurasi di `vercel.json`. Pastikan variabel database dan Cloudinary turut diatur pada *Environment Variables* di dashboard Vercel.
