# Rotiku - Aplikasi Pemesanan Roti

Aplikasi pemesanan roti berbasis website (E-Commerce) yang dibangun menggunakan kerangka kerja (framework) **Laravel** dan panel admin **Filament**.

## 🚀 Persyaratan Sistem (Prerequisites)
Sebelum menjalankan aplikasi ini di perangkat (PC/Laptop) yang baru, pastikan perangkat tersebut sudah menginstal perangkat lunak (software) berikut:

1. **PHP** (Minimal versi 8.2 atau yang lebih baru)
2. **Composer** (Untuk mengelola *package* PHP)
3. **MySQL / MariaDB** (Bisa didapatkan dengan menginstal **XAMPP** atau **Laragon**)
4. **Git** (Untuk menarik *source code* dari GitHub)
5. **Node.js & NPM** (Opsional, jika ada perubahan pada *asset* frontend)

---

## 🛠️ Panduan Instalasi (Setup Guide)

Ikuti langkah-langkah di bawah ini secara berurutan untuk menjalankan project ini di komputer baru Anda:

### 1. Clone Repository (Unduh Kode)
Buka terminal/Command Prompt/Git Bash, lalu jalankan perintah berikut:
```bash
git clone https://github.com/ZyxxBoy/Rama_roti.git
cd Rama_roti
```

### 2. Instal Dependensi PHP (Composer)
Jalankan perintah ini untuk mengunduh semua *library* pendukung Laravel dan Filament:
```bash
composer install
```

### 3. Buat File Konfigurasi Lingkungan (`.env`)
Salin file `.env.example` dan ubah namanya menjadi `.env`:
```bash
cp .env.example .env
```
*(Di Windows Anda bisa *copy-paste* file `.env.example` secara manual dan me-rename hasil copy-nya menjadi `.env`)*

### 4. Konfigurasi Database
1. Buka aplikasi **XAMPP Control Panel** dan nyalakan modul **Apache** dan **MySQL**.
2. Buka browser dan pergi ke `http://localhost/phpmyadmin`.
3. Buat database baru bernama: **`rotiku_db`** (Pastikan nama ini sama persis dengan yang ada di baris `DB_DATABASE` pada file `.env`).

### 5. Buat Kunci Aplikasi (App Key)
Jalankan perintah ini di terminal untuk memberikan tingkat enkripsi unik pada aplikasi:
```bash
php artisan key:generate
```

### 6. Jalankan Migrasi Database
Untuk membuat struktur tabel di dalam database, jalankan perintah ini:
```bash
php artisan migrate
```
*(Jika muncul pilihan untuk membuat database jika belum ada, tekan `yes` / `Enter`)*

### 7. Tautkan Penyimpanan Media (Storage Link)
Karena kita menggunakan gambar/foto untuk produk, kita harus menautkan direktori penyimpanan agar gambar bisa diakses publik:
```bash
php artisan storage:link
```

### 8. Buat Akun Admin (Opsional)
Jika Anda membutuhkan akun Super Admin baru untuk masuk ke dashboard Filament, buat menggunakan perintah:
```bash
php artisan make:filament-user
```
*(Ikuti instruksi di layar: masukkan nama, email, dan password Anda)*

### 9. Jalankan Server Lokal
Langkah terakhir, nyalakan server pengembangan Laravel:
```bash
php artisan serve
```

Aplikasi Anda kini sudah bisa diakses di browser melalui alamat:
- **Toko Depan**: `http://127.0.0.1:8000`
- **Dashboard Admin**: `http://127.0.0.1:8000/admin`

🎉 Selamat mencoba!
