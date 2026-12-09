<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\CoinPackage;
use App\Models\CoinTopUp;
use App\Models\Genre;
use App\Models\Series;
use App\Models\UnlockedEpisode;
use App\Models\User;
use App\Models\Watchlist;
use App\Models\WatchProgress;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $genres = collect([
            ['name' => 'Romantis', 'slug' => 'romantis'],
            ['name' => 'Thriller', 'slug' => 'thriller'],
            ['name' => 'Aksi', 'slug' => 'aksi'],
            ['name' => 'Komedi', 'slug' => 'komedi'],
            ['name' => 'Misteri', 'slug' => 'misteri'],
        ])->mapWithKeys(function (array $item) {
            $genre = Genre::firstOrCreate(['slug' => $item['slug']], $item);
            return [$item['slug'] => $genre];
        });

        $seriesList = [
            [
                'genre_id' => $genres['romantis']->id,
                'title' => 'Janji di Senja Jakarta',
                'slug' => 'janji-di-senja-jakarta',
                'description' => 'Dua arsitek muda yang bersaing memperebutkan proyek gedung ikonik justru dipertemukan kembali oleh rahasia masa lalu di sudut kafe tua Jakarta.',
                'thumbnail' => 'images/trending-1.png',
                'age_rating' => '13+',
                'release_year' => '2026',
                'is_trending' => true,
                'is_top_choice' => true,
                'episodes' => [
                    ['episode_number' => 1, 'title' => 'Pertemuan Tak Terduga', 'description' => 'Presentasi proyek berubah menjadi reuni canggung setelah lima tahun berpisah.', 'is_locked' => false, 'unlock_cost' => 0],
                    ['episode_number' => 2, 'title' => 'Sketsa yang Hilang', 'description' => 'Dokumen desain penting mendadak lenyap menjelang tenggat waktu.', 'is_locked' => false, 'unlock_cost' => 0],
                    ['episode_number' => 3, 'title' => 'Hujan di Sudirman', 'description' => 'Kebenaran tentang alasan perpisahan lima tahun lalu mulai terungkap.', 'is_locked' => true, 'unlock_cost' => 15],
                    ['episode_number' => 4, 'title' => 'Keputusan Final', 'description' => 'Keduanya harus memilih antara ambisi karier atau perasaan yang tersisa.', 'is_locked' => true, 'unlock_cost' => 20],
                ],
            ],
            [
                'genre_id' => $genres['thriller']->id,
                'title' => 'Bayangan di Lantai 13',
                'slug' => 'bayangan-di-lantai-13',
                'description' => 'Seorang auditor malam menemukan transaksi mencurigakan di perusahaan teknologi terbesar, memicu perburuan tanpa henti sepanjang malam.',
                'thumbnail' => 'images/trending-2.png',
                'age_rating' => '17+',
                'release_year' => '2026',
                'is_trending' => true,
                'is_top_choice' => false,
                'episodes' => [
                    ['episode_number' => 1, 'title' => 'Shift Malam Pertama', 'description' => 'Akses kartu keamanan membawa Nando ke ruang arsip yang terkunci.', 'is_locked' => false, 'unlock_cost' => 0],
                    ['episode_number' => 2, 'title' => 'Rekaman CCTV 02:14', 'description' => 'Rekaman kamera pengawas menunjukkan sosok tak dikenal di ruang server.', 'is_locked' => true, 'unlock_cost' => 10],
                    ['episode_number' => 3, 'title' => 'Kode Akses Terakhir', 'description' => 'Waktu tersisa 30 menit sebelum server perusahaan di-reset total.', 'is_locked' => true, 'unlock_cost' => 20],
                ],
            ],
            [
                'genre_id' => $genres['aksi']->id,
                'title' => 'Misi Pelabuhan Sunda',
                'slug' => 'misi-pelabuhan-sunda',
                'description' => 'Mantan petugas keamanan maritim terpaksa kembali turun tangan saat sindikat penyelundupan menyandera kapal kargo keluarganya.',
                'thumbnail' => 'images/trending-3.png',
                'age_rating' => '17+',
                'release_year' => '2025',
                'is_trending' => true,
                'is_top_choice' => true,
                'episodes' => [
                    ['episode_number' => 1, 'title' => 'Sinyal Darurat', 'description' => 'Panggilan radio tengah malam memicu misi penyelamatan nekat.', 'is_locked' => false, 'unlock_cost' => 0],
                    ['episode_number' => 2, 'title' => 'Kontainer Nomor 88', 'description' => 'Penyergapan di dermaga utara membuka petunjuk baru tentang dalang utama.', 'is_locked' => true, 'unlock_cost' => 15],
                    ['episode_number' => 3, 'title' => 'Pelarian Terakhir', 'description' => 'Pertarungan penentuan di atas kapal sebelum fajar menyingsing.', 'is_locked' => true, 'unlock_cost' => 25],
                ],
            ],
            [
                'genre_id' => $genres['komedi']->id,
                'title' => 'Kontrakan Penuh Drama',
                'slug' => 'kontrakan-penuh-drama',
                'description' => 'Empat mahasiswa tingkat akhir berpacu menyelesaikan tugas akhir sambil menghadapi ibu kos super disiplin dan tetangga yang penuh kejutan.',
                'thumbnail' => 'images/short-drama-1.png',
                'age_rating' => 'SU',
                'release_year' => '2026',
                'is_trending' => false,
                'is_top_choice' => true,
                'episodes' => [
                    ['episode_number' => 1, 'title' => 'Listrik Padam Saat Demo', 'description' => 'Presentasi proyek nyaris gagal gara-gara colokan rice cooker.', 'is_locked' => false, 'unlock_cost' => 0],
                    ['episode_number' => 2, 'title' => 'Operasi Rapat Rahasia', 'description' => 'Mencari sponsor dadakan demi menyelamatkan acara kampus.', 'is_locked' => false, 'unlock_cost' => 0],
                    ['episode_number' => 3, 'title' => 'Sidang Penentuan', 'description' => 'Hari sidang tiba dengan kejutan tak terduga dari dosen penguji.', 'is_locked' => true, 'unlock_cost' => 10],
                ],
            ],
            [
                'genre_id' => $genres['misteri']->id,
                'title' => 'Surat dari Villa Kabut',
                'slug' => 'surat-dari-villa-kabut',
                'description' => 'Undangan reuni keluarga di dataran tinggi berubah mencekam ketika setiap tamu menerima amplop berisi rahasia masing-masing.',
                'thumbnail' => 'images/top-choice-1.png',
                'age_rating' => '13+',
                'release_year' => '2025',
                'is_trending' => false,
                'is_top_choice' => true,
                'episodes' => [
                    ['episode_number' => 1, 'title' => 'Tamu Ketujuh', 'description' => 'Semua tamu tiba sebelum badai memutus akses jalan utama.', 'is_locked' => false, 'unlock_cost' => 0],
                    ['episode_number' => 2, 'title' => 'Kunci Ruang Bawah', 'description' => 'Laci meja kerja kakek menyimpan peta tersembunyi.', 'is_locked' => true, 'unlock_cost' => 15],
                ],
            ],
            [
                'genre_id' => $genres['romantis']->id,
                'title' => 'Resep Rahasia Nusantara',
                'slug' => 'resep-rahasia-nusantara',
                'description' => 'Chef restoran modern dan pewaris warung tradisional berkolaborasi memenangkan kompetisi kuliner nasional.',
                'thumbnail' => 'images/short-drama-2.png',
                'age_rating' => 'SU',
                'release_year' => '2026',
                'is_trending' => false,
                'is_top_choice' => false,
                'episodes' => [
                    ['episode_number' => 1, 'title' => 'Bumbu Warisan', 'description' => 'Perdebatan teknik memasak berubah menjadi kolaborasi apik.', 'is_locked' => false, 'unlock_cost' => 0],
                    ['episode_number' => 2, 'title' => 'Babak Final Kuliner', 'description' => 'Satu hidangan terakhir menentukan masa depan restoran mereka.', 'is_locked' => true, 'unlock_cost' => 10],
                ],
            ],
        ];

        $createdSeries = [];
        foreach ($seriesList as $data) {
            $episodes = $data['episodes'];
            unset($data['episodes']);

            $series = Series::updateOrCreate(['slug' => $data['slug']], $data);
            $createdSeries[$series->slug] = $series;

            foreach ($episodes as $ep) {
                $series->episodes()->updateOrCreate(
                    ['episode_number' => $ep['episode_number']],
                    array_merge($ep, ['video' => 'videos/drama-1.mp4'])
                );
            }
        }

        Banner::updateOrCreate(
            ['title' => 'Tayang Perdana: Janji di Senja Jakarta'],
            [
                'image' => 'images/banner.png',
                'link' => '/series/janji-di-senja-jakarta',
            ]
        );

        Banner::updateOrCreate(
            ['title' => 'Pilihan Editor: Misi Pelabuhan Sunda'],
            [
                'image' => 'images/top-choice-2.png',
                'link' => '/series/misi-pelabuhan-sunda',
            ]
        );

        $packages = [
            ['title' => 'Paket Hemat 50 Koin', 'coin_amount' => 50, 'bonus_amount' => 5, 'price' => 15000, 'is_active' => true],
            ['title' => 'Paket Populer 120 Koin', 'coin_amount' => 120, 'bonus_amount' => 20, 'price' => 30000, 'is_active' => true],
            ['title' => 'Paket Marathon 300 Koin', 'coin_amount' => 300, 'bonus_amount' => 60, 'price' => 70000, 'is_active' => true],
            ['title' => 'Paket Sultan 700 Koin', 'coin_amount' => 700, 'bonus_amount' => 180, 'price' => 150000, 'is_active' => true],
        ];

        $createdPackages = [];
        foreach ($packages as $pkg) {
            $createdPackages[] = CoinPackage::firstOrCreate(['title' => $pkg['title']], $pkg);
        }

        $member = User::where('email', 'user@dramabang.com')->first();
        if ($member && count($createdPackages) >= 2) {
            CoinTopUp::firstOrCreate(
                ['code' => 'TOPUP-DEMO001'],
                [
                    'user_id' => $member->id,
                    'coin_package_id' => $createdPackages[1]->id,
                    'coin_amount' => 140,
                    'amount' => $createdPackages[1]->price,
                    'status' => 'success',
                    'payment_method' => 'QRIS',
                    'promo_code' => 'DRAMABARU',
                ]
            );

            CoinTopUp::firstOrCreate(
                ['code' => 'TOPUP-DEMO002'],
                [
                    'user_id' => $member->id,
                    'coin_package_id' => $createdPackages[0]->id,
                    'coin_amount' => 55,
                    'amount' => $createdPackages[0]->price,
                    'status' => 'pending',
                    'payment_method' => 'Transfer Bank',
                ]
            );

            $lockedEp = $createdSeries['janji-di-senja-jakarta']->episodes()->where('episode_number', 3)->first();
            if ($lockedEp) {
                UnlockedEpisode::firstOrCreate([
                    'user_id' => $member->id,
                    'episode_id' => $lockedEp->id,
                ]);
            }

            $ep1 = $createdSeries['janji-di-senja-jakarta']->episodes()->where('episode_number', 1)->first();
            if ($ep1) {
                WatchProgress::updateOrCreate(
                    [
                        'user_id' => $member->id,
                        'series_episode_id' => $ep1->id,
                    ],
                    [
                        'last_watched_at' => '00:01:25',
                        'is_completed' => false,
                    ]
                );
            }

            Watchlist::firstOrCreate([
                'user_id' => $member->id,
                'series_id' => $createdSeries['janji-di-senja-jakarta']->id,
            ]);
            Watchlist::firstOrCreate([
                'user_id' => $member->id,
                'series_id' => $createdSeries['bayangan-di-lantai-13']->id,
            ]);
        }
    }
}
