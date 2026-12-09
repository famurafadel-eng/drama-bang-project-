# LAPORAN FINAL PROJECT PEMROGRAMAN WEB (LARAVEL)
## DramaBang — Platform Streaming Drama Pendek dengan Sistem Transaksi Koin

---

### 1. Identitas Kelompok *(Maksimal 3 Orang)*
> **Catatan:** Silakan lengkapi Nama, NIM, dan deskripsi kerja tiap anggota sebelum dicetak.

| No | Nama Lengkap | NIM | Deskripsi Kerja |
|---|---|---|---|
| 1 | *[Isi Nama Anggota 1]* | *[Isi NIM 1]* | Perancangan database, migrasi, seeder, serta konfigurasi backend & panel admin Filament |
| 2 | *[Isi Nama Anggota 2]* | *[Isi NIM 2]* | Pengembangan logika transaksi koin (top-up, bonus harian, promo, buka episode) & controller |
| 3 | *[Isi Nama Anggota 3]* | *[Isi NIM 3]* | Perancangan antarmuka frontend (Blade & Tailwind CSS), pengujian, dan penyusunan laporan |

### 2. Informasi Proyek & Repository
- **Topik Tugas:** Topik 6 — Web Nonton seperti Netflix (Streaming Drama Pendek)
- **Framework:** Laravel 13 + Filament 5 + Tailwind CSS
- **Link Repository GitHub:** `https://github.com/<username-github>/drama-bang-project` *(Isi setelah push ke GitHub)*
- **Link Hosting Online (Nilai Plus):** `https://<domain-anda>` *(Opsional setelah deploy, lihat `docs/DEPLOYMENT.md`)*

---

### 3. Struktur Database & Data Transaksi
Aplikasi memiliki **12 tabel utama** (memenuhi ketentuan minimal 3 tabel):

1. `users`: Data akun pengguna (`admin` dan `user`), email, password ter-hash, serta foto profil.
2. `wallets`: Saldo koin (`coin_balance`) yang dimiliki setiap pengguna.
3. `coin_packages`: Daftar paket pembelian koin beserta bonus koin dan harga (`Rp`).
4. `coin_top_ups` *(Tabel Transaksi)*: Mencatat transaksi top-up koin dengan kode unik (`TOPUP-...`), jumlah koin, total harga, metode pembayaran (`QRIS`, `Transfer Bank`, `E-Wallet`), kode promo, dan status (`pending`, `success`, `failed`).
5. `coin_claims` *(Tabel Transaksi Bonus)*: Mencatat klaim bonus koin harian (+15 koin per hari per pengguna).
6. `genres`: Kategori genre drama.
7. `series`: Data serial drama, judul, slug, sinopsis, thumbnail, rating usia, tahun rilis, flag trending dan top choice.
8. `series_episodes`: Daftar episode tiap series beserta file video, status kunci (`is_locked`), dan biaya buka (`unlock_cost`).
9. `unlocked_episodes` *(Tabel Transaksi Koin)*: Mencatat transaksi pembukaan episode berbayar oleh pengguna.
10. `watch_progress`: Menyimpan timestamp tontonan terakhir (`last_watched_at`) dan status selesai (`is_completed`).
11. `watchlists`: Menyimpan daftar drama favorit pengguna (**Daftar Saya**).
12. `banners`: Data banner sorotan utama pada beranda.

---

### 4. Perubahan Tampilan & Logika Program (Orisinalitas)
Sesuai ketentuan tugas agar berbeda dari referensi/kelompok lain:
- **Perubahan Tampilan:** Menggunakan tema *Dark Cinema* (`#07070c`, aksen crimson `#e11d48` & gold `#f59e0b`) dengan layout responsif desktop dan mobile, hero banner slider otomatis, filter genre interaktif, serta navigasi pencarian cepat.
- **Perubahan & Penambahan Logika Program:**
  1. Bonus registrasi otomatis **+25 Koin** saat pengguna baru mendaftar.
  2. Fitur **Klaim Bonus Harian (+15 Koin/hari)** berbasis validasi tanggal unik di database (`coin_claims`).
  3. Transaksi top-up mendukung **kode promo `DRAMABARU`** (+20 Koin ekstra), pilihan metode pembayaran, serta dua mode checkout (Simulasi Otomatis maupun Tagihan `pending` yang dikonfirmasi admin melalui Filament dengan `DB::transaction` + `lockForUpdate`).
  4. Pembukaan episode berbayar menggunakan transaksi database atomik untuk mencegah saldo minus atau duplikasi pemotongan koin.
  5. Penyimpanan progres tontonan HTML5 secara otomatis dan fitur **Daftar Saya (`watchlists`)**.

---

### 5. Tampilan Web Per Halaman

1. **Halaman Beranda (`/`)**
   ![Beranda](screenshots/01-beranda.png)

2. **Halaman Detail Series (`/series/janji-di-senja-jakarta`)**
   ![Detail Series](screenshots/02-detail-series.png)

3. **Halaman Pemutar Video Episode (`/series/janji-di-senja-jakarta/episode/1`)**
   ![Pemutar Video](screenshots/03-watch-episode.png)

4. **Halaman Login Pengguna (`/login`)**
   ![Login Pengguna](screenshots/04-login.png)

5. **Halaman Registrasi Pengguna (`/register`)**
   ![Register Pengguna](screenshots/05-register.png)

6. **Halaman Login Admin (`/admin/login`)**
   ![Login Admin](screenshots/06-admin-login.png)

7. **Halaman Top Up Koin & Riwayat Transaksi (`/top-up`)**
   ![Top Up Koin](screenshots/07-top-up.png)

8. **Halaman Daftar Saya / Watchlist (`/watchlist`)**
   ![Watchlist](screenshots/08-watchlist.png)

9. **Halaman Profil & Riwayat Tontonan (`/profil`)**
   ![Profil Pengguna](screenshots/09-profil.png)

10. **Dashboard Panel Admin (`/admin`)**
    ![Dashboard Admin](screenshots/10-admin-dashboard.png)

11. **Manajemen Transaksi Top Up Koin di Panel Admin (`/admin/coin-top-ups`)**
    ![Admin Top Up Koin](screenshots/11-admin-top-ups.png)

---

### 6. Lampiran Prompt AI yang Digunakan
Berikut daftar prompt yang digunakan selama pengembangan proyek menggunakan AI:

1. `"coba kamu pelajari dulu, pdf ini prosedurnya"` — Menganalisis ketentuan tugas kelompok, syarat minimal 3 tabel, data transaksi, laporan print, GitHub, dan aturan orisinalitas.
2. `"yap benar sekali"` — Memeriksa kesesuaian struktur proyek Laravel + Filament yang ada dengan ketentuan tugas.
3. `"kamu saja yg jalan kan di komputer saya bisa?"` & `"gas kamu aja yg atur saya ngikut"` — Mengonfigurasi environment PHP 8.5, database SQLite, migrasi, seeder, dan menjalankan server lokal.
4. `"gas kamu lanjutin, saya buka mau tapi menu nya loading doang pas milih top up coin dan lain lain karena belum ada isi kan? kamu lengkapi semua, saya setuju jangan minta persetujuan saya terus"` — Mendiagnosis masalah ekstensi PHP `intl` pada Filament, melengkapi resource admin (`BannerResource`, `UnlockedEpisodeResource`, `AdminStatsOverview`, aksi konfirmasi Top Up), membuat seeder lengkap, membangun seluruh halaman frontend (Beranda, Detail Series, Pemutar Video, Unlock Episode, Top Up & Promo, Bonus Harian, Watchlist, Profil, Login/Register), serta menulis pengujian otomatis Pest.
5. `"gas poin 1,2,3"` — Menginisialisasi repository Git untuk upload ke GitHub, mengambil screenshot seluruh halaman web, menyusun laporan siap cetak beserta lampiran prompt AI, dan menyiapkan panduan serta konfigurasi hosting (`Procfile` & `docs/DEPLOYMENT.md`).
