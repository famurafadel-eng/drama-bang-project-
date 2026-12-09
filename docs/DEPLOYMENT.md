# Panduan Hosting Online (Nilai Plus Tugas Akhir)

Proyek **DramaBang** siap di-deploy ke layanan hosting online (Shared Hosting cPanel, VPS, atau PaaS seperti Railway / Render / Laravel Cloud).

## 1. Persiapan Environment Produksi (`.env`)
```env
APP_NAME="DramaBang"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=user_database
DB_PASSWORD=password_database
```

## 2. Langkah Deploy di Shared Hosting / cPanel
1. Upload seluruh file proyek (kecuali `node_modules` & `.git`) atau clone dari repository GitHub.
2. Arahkan Document Root domain/subdomain ke folder `public/`.
3. Pastikan PHP versi **8.3+** aktif beserta ekstensi `intl`, `pdo_mysql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `zip`.
4. Jalankan perintah berikut melalui Terminal / SSH:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan optimize
   ```

## 3. Langkah Deploy di Railway / PaaS (Menggunakan `Procfile`)
1. Push repository proyek ke **GitHub**.
2. Buat proyek baru di Railway/PaaS dan hubungkan repository GitHub tersebut.
3. Tambahkan service **MySQL** (atau tetap gunakan SQLite untuk demo ringan).
4. Isi Environment Variables (`APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan variabel `DB_*`).
5. File `Procfile` sudah disediakan untuk menjalankan migrasi, seeder, symlink storage, dan web server otomatis.
