# DramaBang — Platform Streaming Drama Pendek

Aplikasi web streaming drama pendek berbasis **Laravel 13** dan **Filament 5** dengan sistem dompet koin, pembelian/buka episode berbayar, transaksi top up koin, klaim bonus harian, watchlist, serta penyimpanan progres tontonan.

## Fitur Utama
- **Katalog Drama & Filter:** Hero banner carousel, pencarian judul/sinopsis, filter berdasarkan genre, daftar Trending, Top Choice, dan Lanjutkan Menonton.
- **Detail Series & Pemutar Video:** Pemutar video HTML5 dengan penyimpanan progres tontonan otomatis (`watch_progress`) serta navigasi antar-episode.
- **Sistem Dompet & Transaksi Koin:**
  - Bonus **25 Koin** otomatis saat pendaftaran pengguna baru.
  - **Klaim Bonus Harian (+15 Koin/hari)** melalui tabel `coin_claims`.
  - **Top Up Koin (`coin_top_ups`):** Pilihan paket koin, metode pembayaran (`QRIS`, `Transfer Bank`, `E-Wallet`), kode promo `DRAMABARU` (+20 koin ekstra), mode bayar langsung maupun tagihan `pending` yang diverifikasi admin.
  - **Buka Episode Terkunci (`unlocked_episodes`):** Transaksi atomik memotong saldo `wallets` dan membuka akses episode.
- **Daftar Saya (`watchlists`):** Menyimpan series favorit pengguna.
- **Panel Admin Filament (`/admin`):** Manajemen User, Wallet, Paket Koin, Verifikasi Top Up Koin (Konfirmasi/Tolak), Riwayat Pembelian Episode, Genre, Series & Episode, Banner Promo, serta Dashboard Statistik.

## Struktur Tabel Database Utama
1. `users` — Data akun pengguna dan peran (`admin`, `user`)
2. `wallets` — Saldo koin masing-masing pengguna
3. `coin_packages` — Daftar paket koin beserta harga dan bonus
4. `coin_top_ups` — Data transaksi top up koin (`code`, `amount`, `status`, `payment_method`, `promo_code`)
5. `coin_claims` — Riwayat klaim bonus koin harian pengguna
6. `genres` — Kategori genre drama
7. `series` — Data judul drama/series
8. `series_episodes` — Daftar episode, file video, status kunci, dan biaya koin
9. `unlocked_episodes` — Data transaksi pembukaan episode berbayar oleh pengguna
10. `watch_progress` — Progres waktu tonton terakhir tiap episode
11. `watchlists` — Daftar drama favorit pengguna
12. `banners` — Banner sorotan pada halaman beranda

## Instalasi Lokal
```bash
git clone <url-repo-github>
cd drama-bang-project
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Akun Demo
- **Admin (`/admin`):** `admin@dramabang.com` / `password`
- **Penonton:** `user@dramabang.com` / `password`

## Menjalankan Pengujian
```bash
php artisan test
```
