<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $mediaItems = [
            [
                'judul' => 'Jejak Cahaya',
                'tipe' => 'film',
                'genre' => 'Drama, Adventure',
                'tahun_rilis' => 2021,
                'rating' => 8.2,
                'durasi_menit' => 116,
            ],
            [
                'judul' => 'Orbit Terakhir',
                'tipe' => 'film',
                'genre' => 'Sci-Fi, Adventure',
                'tahun_rilis' => 2024,
                'rating' => 8.6,
                'durasi_menit' => 132,
            ],
            [
                'judul' => 'Kota Tanpa Bayangan',
                'tipe' => 'serial',
                'genre' => 'Mystery, Drama',
                'tahun_rilis' => 2023,
                'rating' => 8.1,
                'jumlah_episode' => 8,
            ],
            [
                'judul' => 'Dapur Tengah Malam',
                'tipe' => 'serial',
                'genre' => 'Comedy',
                'tahun_rilis' => 2022,
                'rating' => 7.7,
                'jumlah_episode' => 10,
            ],
        ];

        foreach ($mediaItems as $item) {
            Media::firstOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}
