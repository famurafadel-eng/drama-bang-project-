# Naskah Presentasi DramaBang (1 Orang — On Point)

> **Catatan Persiapan Sebelum Presentasi:**
> - Pastikan server aktif di `http://127.0.0.1:8080`
> - Siapkan 2 tab browser: Tab 1 (`http://127.0.0.1:8080/`) dan Tab 2 (`http://127.0.0.1:8080/admin/login`)

---

### [STEP 1] Pembukaan & Halaman Beranda
- **Aksi Layar:** Tampilkan halaman awal `http://127.0.0.1:8080/`. Gulir sebentar ke filter genre, *Sedang Trending*, dan *Semua Katalog Drama*. Coba klik salah satu filter genre (misal **Romantis**) atau ketik `Jakarta` di kotak pencarian, lalu klik **Reset Filter**.
- **Naskah Baca:**
  > "Selamat pagi/siang Bapak/Ibu Dosen dan teman-teman. Kami mempresentasikan **DramaBang**, web streaming drama pendek ala Netflix berbasis **Laravel 13**, **Filament 5**, dan **Tailwind CSS**, dengan **12 tabel database** serta sistem **transaksi koin**.
  > Di halaman **Beranda** ini terdapat *Hero Banner*, filter berdasarkan **Genre**, fitur **Pencarian** judul/sinopsis, daftar **Sedang Trending**, **Pilihan Editor**, dan seluruh katalog drama."

---

### [STEP 2] Detail Series & Pemutar Video Episode Gratis
- **Aksi Layar:** Klik series **Janji di Senja Jakarta**, lalu klik tombol **Putar** pada **Eps 1 (Gratis)**. Putar video sebentar.
- **Naskah Baca:**
  > "Saat series dibuka, tampil sinopsis, genre, rating usia, dan daftar episode. Episode awal berstatus **Gratis** sehingga bisa langsung ditonton lewat pemutar video HTML5."

---

### [STEP 3] Login Penonton & Fitur Lanjutkan Menonton
- **Aksi Layar:** Klik **Masuk** di kanan atas (`/login`). Login dengan `user@dramabang.com` / `password`. Setelah kembali ke Beranda, tunjukkan saldo koin di pojok kanan atas dan baris **Lanjutkan Menonton**.
- **Naskah Baca:**
  > "Sekarang saya masuk sebagai akun penonton (`user@dramabang.com`). Pengguna baru yang mendaftar lewat menu *Daftar* otomatis mendapat bonus **25 Koin**. Setelah login, saldo koin langsung tampil di navbar dan muncul baris **Lanjutkan Menonton** dari progres tontonan yang tersimpan otomatis."

---

### [STEP 4] Transaksi Buka Episode Terkunci (Koin) & Watchlist
- **Aksi Layar:** Buka lagi **Janji di Senja Jakarta** -> klik **Simpan ke Daftar Saya** -> klik **Buka** pada **Eps 4 (20 Koin)** -> klik **Buka Sekarang (20 Koin)**. Tunjukkan saldo koin berkurang dan video langsung bisa diputar. Lalu klik menu **Daftar Saya** di navbar.
- **Naskah Baca:**
  > "Untuk episode berbayar seperti Episode 4 seharga **20 Koin**, sistem menjalankan transaksi database atomik: mengecek saldo di tabel `wallets`, memotong 20 koin, dan mencatat akses ke tabel `unlocked_episodes`. Progres video tersimpan otomatis ke `watch_progress`, dan series juga bisa disimpan ke menu **Daftar Saya** (`watchlists`)."

---

### [STEP 5] Transaksi Top Up Koin, Bonus Harian & Promo
- **Aksi Layar:** Klik **Top Up Koin** di navbar (`/top-up`).
  1. Klik **Klaim Bonus Harian (+15 Koin)** (jika belum diklaim hari ini).
  2. Pilih paket koin, isi kode promo `DRAMABARU`, pilih mode **Buat Tagihan Pending (Verifikasi Admin)**, lalu klik **Proses Transaksi Top Up**. Tunjukkan muncul baris baru berstatus `pending` di **Riwayat Top Up Koin**.
- **Naskah Baca:**
  > "Di halaman **Top Up Koin**, pengguna bisa klaim **Bonus Harian +15 Koin** sekali sehari, melihat riwayat pembelian episode, dan melakukan transaksi top-up paket koin dengan metode bayar pilihan serta kode promo `DRAMABARU` untuk tambahan **+20 Koin**.
  > Di sini saya membuat transaksi baru dengan mode **Pending** agar nanti bisa dikonfirmasi oleh admin, dan transaksi langsung tercatat dengan kode unik di tabel `coin_top_ups`."

---

### [STEP 6] Panel Admin Filament & Verifikasi Transaksi
- **Aksi Layar:** Pindah ke Tab 2 (`/admin/login`), login dengan `admin@dramabang.com` / `password`.
  1. Tunjukkan **Dasbor** (4 kartu statistik).
  2. Klik menu **Top Up Koin** -> klik **Konfirmasi** pada transaksi `pending` tadi.
  3. Klik sekilas menu **Pembelian Episode** dan **Series** untuk menunjukkan pengelolaan data.
- **Naskah Baca:**
  > "Terakhir di sisi **Panel Admin** (`/admin`), hanya akun ber-role `admin` yang bisa masuk. Di **Dasbor** tampil ringkasan jumlah pengguna, katalog drama, pendapatan top-up sukses, dan episode terbuka.
  > Pada menu **Top Up Koin**, admin bisa memverifikasi transaksi `pending` tadi dengan klik **Konfirmasi**, maka status berubah menjadi `success` dan saldo koin pengguna otomatis bertambah. Admin juga bisa mengelola data **Series & Episode**, **Genre**, **Banner Promo**, **Harga Koin**, **Riwayat Pembelian Episode**, **Users**, dan **Wallets**."

---

### [STEP 7] Penutup
- **Aksi Layar:** Kembali sebentar ke Tab Beranda atau Refresh `/top-up` untuk menunjukkan saldo bertambah.
- **Naskah Baca:**
  > "Sekian demo aplikasi **DramaBang** dari kelompok kami. Seluruh source code sudah di-upload ke GitHub dan dokumentasi lengkap serta prompt AI dilampirkan di laporan. Terima kasih."
