<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoProjectSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori (firstOrCreate agar aman dijalankan berulang)
        $catWeb = Category::firstOrCreate(
            ['slug' => 'web-application'],
            ['name' => 'Web Application']
        );
        $catMobile = Category::firstOrCreate(
            ['slug' => 'mobile-application'],
            ['name' => 'Mobile Application']
        );
        $catDesign = Category::firstOrCreate(
            ['slug' => 'ui-ux-design'],
            ['name' => 'UI/UX Design']
        );
        $catData = Category::firstOrCreate(
            ['slug' => 'data-science'],
            ['name' => 'Data Science']
        );

        // 2. Teknologi / Tag
        $techLaravel = Technology::firstOrCreate(['slug' => 'laravel'], ['name' => 'Laravel']);
        $techMysql = Technology::firstOrCreate(['slug' => 'mysql'], ['name' => 'MySQL']);
        $techBootstrap = Technology::firstOrCreate(['slug' => 'bootstrap'], ['name' => 'Bootstrap']);
        $techTailwind = Technology::firstOrCreate(['slug' => 'tailwind-css'], ['name' => 'Tailwind CSS']);
        $techKotlin = Technology::firstOrCreate(['slug' => 'kotlin'], ['name' => 'Kotlin']);
        $techFigma = Technology::firstOrCreate(['slug' => 'figma'], ['name' => 'Figma']);

        // 3. Minimal 8 project published dengan kategori sama (Web Application),
        //    tag sama (Laravel), dan judul mengandung kata "Sistem"
        $sistemProjects = [
            [
                'judul'             => 'Sistem Informasi Manajemen Laboratorium',
                'short_description' => 'Sistem inventaris dan peminjaman alat laboratorium berbasis Laravel.',
                'deskripsi'         => 'Aplikasi web untuk melacak inventaris alat, jadwal praktikum, dan peminjaman bahan laboratorium secara terpusat.',
                'project_date'      => '2026-10-15',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'techs'             => [$techLaravel->id, $techMysql->id, $techBootstrap->id],
            ],
            [
                'judul'             => 'Sistem Reservasi Kamar Hotel Online',
                'short_description' => 'Aplikasi pemesanan kamar hotel dengan filter ketersediaan tanggal.',
                'deskripsi'         => 'Sistem perhotelan berbasis Laravel untuk manajemen tipe kamar, reservasi tamu, dan laporan okupansi bulanan.',
                'project_date'      => '2026-09-20',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'techs'             => [$techLaravel->id, $techBootstrap->id, $techMysql->id],
            ],
            [
                'judul'             => 'Sistem Inventaris Barang Gudang',
                'short_description' => 'Pemantauan stok masuk, keluar, dan mutasi barang gudang.',
                'deskripsi'         => 'Sistem pencatatan stok gudang real-time dengan notifikasi batas minimum persediaan dan ekspor laporan.',
                'project_date'      => '2026-08-12',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'techs'             => [$techLaravel->id, $techMysql->id],
            ],
            [
                'judul'             => 'Sistem Akademik Mahasiswa Terpadu',
                'short_description' => 'Portal KRS, jadwal kuliah, dan transkrip nilai mahasiswa.',
                'deskripsi'         => 'Sistem informasi akademik untuk pengelolaan mata kuliah, pengisian KRS online, dan rekap nilai semester.',
                'project_date'      => '2026-07-18',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'techs'             => [$techLaravel->id, $techTailwind->id, $techMysql->id],
            ],
            [
                'judul'             => 'Sistem Antrean Klinik Kesehatan',
                'short_description' => 'Pendaftaran pasien dan pemanggilan nomor antrean poli klinik.',
                'deskripsi'         => 'Aplikasi manajemen antrean pasien rawat jalan dengan layar monitor poli dan riwayat kunjungan.',
                'project_date'      => '2026-06-25',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'techs'             => [$techLaravel->id, $techBootstrap->id],
            ],
            [
                'judul'             => 'Sistem Kasir dan Penjualan POS',
                'short_description' => 'Aplikasi point of sale untuk transaksi harian UMKM.',
                'deskripsi'         => 'Sistem kasir berbasis web dengan perhitungan diskon otomatis, cetak struk, dan rekap penjualan harian.',
                'project_date'      => '2026-05-30',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'techs'             => [$techLaravel->id, $techMysql->id, $techBootstrap->id],
            ],
            [
                'judul'             => 'Sistem Absensi Karyawan Berbasis Web',
                'short_description' => 'Rekap kehadiran harian, pengajuan cuti, dan laporan bulanan.',
                'deskripsi'         => 'Sistem kepegawaian untuk pencatatan jam masuk/pulang, persetujuan izin cuti, dan rekapitulasi absensi.',
                'project_date'      => '2026-04-14',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'techs'             => [$techLaravel->id, $techTailwind->id],
            ],
            [
                'judul'             => 'Sistem Perpustakaan Digital Kampus',
                'short_description' => 'Katalog buku, peminjaman, dan pelacakan denda keterlambatan.',
                'deskripsi'         => 'Aplikasi perpustakaan kampus dengan pencarian judul/penulis, histori peminjaman anggota, dan pengembalian buku.',
                'project_date'      => '2026-03-10',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'techs'             => [$techLaravel->id, $techMysql->id],
            ],
        ];

        $galleryTargetProject = null;

        foreach ($sistemProjects as $index => $item) {
            $slug = Str::slug($item['judul']);
            $project = Project::firstOrCreate(
                ['slug' => $slug],
                [
                    'judul'             => $item['judul'],
                    'category_id'       => $catWeb->id,
                    'kategori'          => $catWeb->name,
                    'short_description' => $item['short_description'],
                    'deskripsi'         => $item['deskripsi'],
                    'project_date'      => $item['project_date'],
                    'tautan'            => $item['tautan'],
                    'status'            => 'published',
                ]
            );

            $project->technologies()->syncWithoutDetaching($item['techs']);

            if ($index === 0) {
                $galleryTargetProject = $project;
            }
        }

        // 4. Project beragam dengan kategori & teknologi lain
        $diverseProjects = [
            [
                'judul'             => 'Aplikasi Mobile Pelacak Jadwal Kereta',
                'category'          => $catMobile,
                'short_description' => 'Aplikasi Android Kotlin untuk jadwal keberangkatan kereta.',
                'deskripsi'         => 'Aplikasi mobile berbasis Kotlin dan REST API untuk memantau jadwal kereta antarkota secara praktis.',
                'project_date'      => '2026-10-02',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'status'            => 'published',
                'techs'             => [$techKotlin->id],
            ],
            [
                'judul'             => 'Desain UI/UX Aplikasi Pembelajaran Daring',
                'category'          => $catDesign,
                'short_description' => 'Prototipe interaktif platform e-learning dengan Figma.',
                'deskripsi'         => 'Perancangan wireframe, design system, dan prototipe interaktif untuk aplikasi kelas daring mahasiswa.',
                'project_date'      => '2026-09-08',
                'tautan'            => 'https://figma.com',
                'status'            => 'published',
                'techs'             => [$techFigma->id],
            ],
            [
                'judul'             => 'Dashboard Analitik Evaluasi Proyek Scrum',
                'category'          => $catData,
                'short_description' => 'Visualisasi metrik progres sprint dan estimasi man-days.',
                'deskripsi'         => 'Dashboard analitik untuk memantau burn-down chart, progres sprint, dan performa tim pengembang.',
                'project_date'      => '2026-10-28',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'status'            => 'published',
                'techs'             => [$techTailwind->id, $techMysql->id],
            ],
            [
                'judul'             => 'Aplikasi Catatan Keuangan Pribadi Mobile',
                'category'          => $catMobile,
                'short_description' => 'Pencatatan pemasukan dan pengeluaran harian di Android.',
                'deskripsi'         => 'Aplikasi Android Kotlin untuk mengelola anggaran bulanan, kategori pengeluaran, dan grafik ringkasan.',
                'project_date'      => '2026-08-05',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'status'            => 'published',
                'techs'             => [$techKotlin->id],
            ],
            [
                'judul'             => 'Redesign Antarmuka Portal Berita Daerah',
                'category'          => $catDesign,
                'short_description' => 'Pembaruan tata letak dan tipografi portal berita lokal.',
                'deskripsi'         => 'Studi kasus UI/UX di Figma untuk meningkatkan keterbacaan artikel dan navigasi kategori berita.',
                'project_date'      => '2026-07-22',
                'tautan'            => 'https://figma.com',
                'status'            => 'published',
                'techs'             => [$techFigma->id],
            ],
            [
                'judul'             => 'Visualisasi Data Kunjungan Wisatawan Regional',
                'category'          => $catData,
                'short_description' => 'Laporan interaktif tren kunjungan wisatawan per bulan.',
                'deskripsi'         => 'Dashboard analisis data pariwisata untuk memetakan lonjakan kunjungan musiman dan okupansi penginapan.',
                'project_date'      => '2026-06-11',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'status'            => 'published',
                'techs'             => [$techLaravel->id, $techMysql->id],
            ],
            [
                'judul'             => 'Portal Layanan Pengaduan Masyarakat Online',
                'category'          => $catWeb,
                'short_description' => 'Kanal pelaporan warga dengan pelacakan status tiket.',
                'deskripsi'         => 'Aplikasi web Laravel untuk menerima laporan warga, lampiran bukti foto, dan pembaruan status penanganan.',
                'project_date'      => '2026-05-19',
                'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
                'status'            => 'published',
                'techs'             => [$techLaravel->id, $techBootstrap->id, $techMysql->id],
            ],
        ];

        foreach ($diverseProjects as $item) {
            $slug = Str::slug($item['judul']);
            $project = Project::firstOrCreate(
                ['slug' => $slug],
                [
                    'judul'             => $item['judul'],
                    'category_id'       => $item['category']->id,
                    'kategori'          => $item['category']->name,
                    'short_description' => $item['short_description'],
                    'deskripsi'         => $item['deskripsi'],
                    'project_date'      => $item['project_date'],
                    'tautan'            => $item['tautan'],
                    'status'            => $item['status'],
                ]
            );

            $project->technologies()->syncWithoutDetaching($item['techs']);
        }

        // 5. Galeri gambar untuk minimal 1 project (demo halaman detail)
        if ($galleryTargetProject) {
            $galleryFiles = [
                ['path' => 'projects/gallery/demo-1.png', 'caption' => 'Tampilan Dashboard Utama', 'rgb' => [59, 130, 246]],
                ['path' => 'projects/gallery/demo-2.png', 'caption' => 'Halaman Manajemen Data', 'rgb' => [16, 185, 129]],
                ['path' => 'projects/gallery/demo-3.png', 'caption' => 'Laporan dan Rekapitulasi', 'rgb' => [99, 102, 241]],
            ];

            foreach ($galleryFiles as $order => $file) {
                if (!Storage::disk('public')->exists($file['path'])) {
                    Storage::disk('public')->put(
                        $file['path'],
                        $this->createPlaceholderPng(640, 360, ...$file['rgb'])
                    );
                }

                ProjectImage::firstOrCreate(
                    [
                        'project_id' => $galleryTargetProject->id,
                        'image'      => $file['path'],
                    ],
                    [
                        'caption'    => $file['caption'],
                        'sort_order' => $order + 1,
                    ]
                );
            }
        }

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');
    }

    private function createPlaceholderPng(int $width, int $height, int $r, int $g, int $b): string
    {
        $chunk = fn (string $type, string $data): string =>
            pack('N', strlen($data)) . $type . $data . pack('N', crc32($type . $data));

        $ihdr = pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0);
        $row = "\x00" . str_repeat(chr($r) . chr($g) . chr($b), $width);
        $idat = gzcompress(str_repeat($row, $height));

        return "\x89PNG\r\n\x1a\n"
            . $chunk('IHDR', $ihdr)
            . $chunk('IDAT', $idat)
            . $chunk('IEND', '');
    }
}
