# Website CMS Sekolah

### Laravel 12 + PHP 8.4 + Bootstrap 5 + Full CMS

---

## 📋 Tentang Project

Tech Stack project menggunakan:

- **PHP 8.4**
- **Laravel 12**
- **Bootstrap 5.3**
- **MySQL / MariaDB**
- **TinyMCE** (rich text editor)
- **Swiper.js** (slider/carousel)
- **Fancybox** (lightbox galeri)

---

## ⚙️ Instalasi

### Prasyarat

- PHP 8.4+
- Composer 2.x
- MySQL 8.0+ / MariaDB 10.6+
- Node.js (opsional, untuk asset build)

### Langkah Manual

```bash
# Install dependencies
composer install

# Salin file environment
cp .env.example .env

# Generate app key
php artisan key:generate

# Edit konfigurasi database di .env
nano .env

# Buat database
mysql -u root -p -e "CREATE DATABASE portal_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Jalankan migrasi + seeder
php artisan migrate --seed

# Buat symlink storage
php artisan storage:link

# Buat direktori upload
mkdir -p storage/app/public/{banners,news,galleries,teachers,achievements,downloads,testimonials,alumni}

# Jalankan server
php artisan serve
```

---

## ✨ Fitur Unggulan

- ✅ **Desain identik** dengan website asli (warna, layout, navigasi)
- ✅ **Responsive** — Bootstrap 5, mobile-friendly
- ✅ **CMS lengkap** — semua konten bisa dikelola tanpa coding
- ✅ **Slider otomatis** dengan Swiper.js
- ✅ **Lightbox galeri** dengan Fancybox
- ✅ **Rich text editor** TinyMCE untuk berita & halaman
- ✅ **Visitor tracker** — statistik real-time
- ✅ **Polling** interaktif dengan cookie-based deduplication
- ✅ **PPDB Online** — form pendaftaran + manajemen status
- ✅ **WhatsApp float button** terintegrasi
- ✅ **Upload file** gambar & dokumen dengan validasi
- ✅ **Breadcrumb** navigasi di semua halaman
- ✅ **Pagination** di semua daftar
- ✅ **Search** di berita dan data PPDB

---

## 🛠️ Teknologi yang Digunakan

| Komponen     | Library/Version          |
| ------------ | ------------------------ |
| Backend      | Laravel 12, PHP 8.4      |
| Frontend CSS | Bootstrap 5.3            |
| Icons        | Font Awesome 6.5         |
| Slider       | Swiper.js 11             |
| Lightbox     | Fancybox 5               |
| Editor       | TinyMCE 6                |
| Font         | Google Fonts (Open Sans) |

---

---

# 🚀 Instalasi Berhasil

---

## ✅ Status

Aplikasi berhasil diinstal dan siap digunakan.

---

## ▶️ Menjalankan Server

```bash
php artisan serve
```

---

## 🌐 Akses Aplikasi

| Halaman     | URL                                    |
|-------------|----------------------------------------|
| Website     | http://localhost:8000                  |
| Admin CMS   | http://localhost:8000/admin/login      |

---

## 🔐 Kredensial Login Admin

| Field    | Value              |
|----------|--------------------|
| Email    | admin@admin.co.id  |
| Password | `password`         |

---

## ⚠️ Peringatan

> **Segera ganti password default setelah login pertama kali!**

---


_Dikembangkan dengan Laravel 12 & Bootstrap 5_
