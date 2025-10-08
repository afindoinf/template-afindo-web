# 🚀 Afindo Starter - Panduan Instalasi

Selamat datang di proyek Afindo Starter! Panduan ini akan membantu Anda untuk melakukan instalasi dan konfigurasi awal proyek Laravel ini dengan mudah.

## 📋 Prasyarat

Sebelum memulai, pastikan Anda telah memiliki:
- [PHP](https://www.php.net/) (versi sesuai dengan requirement project)
- [Composer](https://getcomposer.org/)
- [MySQL](https://www.mysql.com/) atau database server lainnya
- [Git](https://git-scm.com/)
- Web server (Apache/Nginx) atau gunakan built-in Laravel server

## 🛠️ Langkah-langkah Instalasi

### 1. Clone Repository
```bash
git clone [repository-url] afindo-starter
cd afindo-starter
```

### 2. Install Dependencies
```bash
composer install
```
> **Catatan:** Pastikan versi PHP di komputer Anda sesuai dengan requirement project.

### 3. Konfigurasi Environment
1. Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   
2. Konfigurasi file `.env` dengan pengaturan yang sesuai:
   ```env
   APP_NAME=AfindoStarter
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost
   
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=username_database
   DB_PASSWORD=password_database

   SESSION_DRIVER=file
   ```
   Pastikan SESSION_DRIVER disetting ke file. Untuk menghindari crash saat login (akan diperbaiki untuk versi selanjutnya)

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Jalankan Migrasi Database
```bash
php artisan migrate
```
> **Penting:** Pastikan konfigurasi database di file `.env` sudah benar sebelum menjalankan migrasi..


### 6. Jalankan Seeding Database
```bash
php artisan db:seed
```
> **Penting:** Pastikan konfigurasi database sudah benar dan tabel di database sudah dibuat sebelum menjalankan seeding.


### 7. Jalankan Server Development
Anda bisa memilih salah satu cara berikut:

**Menggunakan Built-in Server Laravel:**
```bash
php artisan serve
```

**Atau melalui Composer:**
```bash
composer run dev
```

**Jika menggunakan XAMPP/MAMP:**
- Letakkan folder project di dalam direktori `htdocs`
- Akses melalui browser: `http://localhost/afindo-starter`

## 🚨 Troubleshooting

### Jika terjadi error saat instalasi:
1. Pastikan semua dependensi PHP yang diperlukan sudah terinstall
2. Periksa kembali konfigurasi database di file `.env`
3. Pastikan database sudah dibuat di MySQL
4. Jika menemui error permission seperti pada storage dan bootstrap/cache, jalankan:
   ```bash
   chmod -R 775 storage/
   chmod -R 775 bootstrap/cache/
   ```

## 🤝 Kontribusi
Jika Anda menemukan kesalahan atau memiliki saran perbaikan, jangan ragu untuk membuat issue atau pull request.

## 📞 Bantuan
Jika Anda mengalami kesulitan atau memiliki pertanyaan, silakan hubungi:
- Manager Development
- Tim IT Pengurus

---

<div align="center">
  <p>Dibuat dengan ❤️ oleh Tim Pengembang Afindo</p>
  <p>© 2025 Afindo. All rights reserved.</p>
</div>
