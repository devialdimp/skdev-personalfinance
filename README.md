# SKDev Personal Finance

**SKDev Personal Finance** adalah aplikasi berbasis web yang dirancang untuk membantu pengelolaan keuangan pribadi, khususnya dalam pencatatan peminjam, transaksi, hutang, piutang, serta monitoring dan pelaporan keuangan secara terstruktur.

Aplikasi ini dikembangkan menggunakan Laravel dengan antarmuka yang dirancang untuk memudahkan pengguna dalam mengelola dan memantau aktivitas keuangan.

## ✨ Fitur Utama

- **Dashboard** – Menampilkan ringkasan dan informasi keuangan.
- **Manajemen Peminjam** – Mengelola data peminjam.
- **Manajemen Transaksi** – Mencatat dan mengelola transaksi keuangan.
- **Manajemen Hutang** – Mengelola data dan pencatatan hutang.
- **Manajemen Piutang** – Mengelola data piutang serta mencetak surat perjanjian.
- **Monitoring & Laporan** – Memantau aktivitas keuangan dan mencetak laporan.
- **Manajemen Profil** – Melihat dan memperbarui informasi profil serta verifikasi password.
- **Autentikasi** – Fitur login, logout, dan pembatasan akses berdasarkan status autentikasi.

## 🛠️ Tech Stack

- **Backend:** PHP 8.2+, Laravel 11
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
- **Development Tools:** Visual Studio Code, Laragon, Composer

## 📋 Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP >= 8.2
- Composer
- MySQL
- Web Browser

## 🚀 Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/USERNAME/skdev-personalfinance.git
   ```

2. Masuk ke direktori proyek:

   ```bash
   cd skdev-personalfinance
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Salin file environment:

   ```bash
   cp .env.example .env
   ```

   Untuk Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Konfigurasikan database pada file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sistemkeuangandevmp
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

8. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

9. Buka aplikasi melalui browser:

   ```text
   http://127.0.0.1:8000
   ```

## 📁 Struktur Fitur

```text
app/
├── Http/
│   └── Controllers/
│       ├── Dashboard/
│       ├── Master/
│       ├── HutangPiutang/
│       ├── Transaksi/
│       ├── MonitoringLaporan/
│       ├── Login/
│       └── Profile/
```

## 🔒 Keamanan

- Autentikasi pengguna.
- Pembatasan akses halaman berdasarkan middleware.
- Verifikasi password untuk aktivitas tertentu.
- Proteksi halaman yang membutuhkan autentikasi.

## 👨‍💻 Developer

**DEVMP Solutions**

Full-Stack Web Developer

- GitHub: [@devialdimp](https://github.com/devialdimp)

---

<p align="center">
  Developed by <strong>DEVMP Solutions/Devialdi Maisa Putra</strong>
</p>
