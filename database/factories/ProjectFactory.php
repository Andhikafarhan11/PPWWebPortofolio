<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $awalan = [
            'Sistem Informasi', 'Aplikasi Mobile', 'Platform E-Commerce',
            'Dashboard Analitik', 'Manajemen Inventaris', 'Sistem Absensi Online',
            'Portal Berita Terintegrasi', 'Aplikasi Kasir Pintar', 'Sistem Rekam Medis',
            'Platform Reservasi Tiket', 'Aplikasi Manajemen Aset', 'Sistem Arsip Digital',
        ];

        $bidang = [
            'Rumah Sakit', 'Sekolah Menengah', 'Perguruan Tinggi', 'Pemerintah Desa',
            'Klinik Pratama', 'Toko Retail', 'Perusahaan Logistik', 'Perpustakaan Daerah',
            'Badan Usaha Milik Desa', 'Bengkel Kendaraan', 'Restoran Terpadu',
        ];

        $judulAcak = $awalan[array_rand($awalan)] . ' ' . $bidang[array_rand($bidang)];

        return [
            'judul'             => $judulAcak,
            'slug'              => Str::slug($judulAcak) . '-' . $this->faker->unique()->numberBetween(1, 99999),
            'category_id'       => null,
            'thumbnail'         => null,
            'kategori'          => $this->faker->randomElement(['Web Development', 'Mobile App', 'UI/UX Design', 'Sistem Informasi']),
            'short_description' => 'Ringkasan singkat ' . strtolower($judulAcak) . '.',
            'deskripsi'         => 'Pengembangan ' . strtolower($judulAcak) . ' yang dirancang menggunakan arsitektur modern untuk mendukung efisiensi operasional dan pengolahan data terpusat.',
            'gambar'            => null,
            'tautan'            => 'https://github.com/Andhikafarhan11/PPWWebPortofolio',
            'project_url'       => null,
            'repository_url'    => null,
            'project_date'      => $this->faker->date(),
            'is_featured'       => false,
            'status'            => 'published',
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }
}
