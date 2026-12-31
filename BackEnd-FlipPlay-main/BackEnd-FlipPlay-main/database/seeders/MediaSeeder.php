<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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
                'poster' => 'posters/jejak-cahaya.svg',
            ],
            [
                'judul' => 'Orbit Terakhir',
                'tipe' => 'film',
                'genre' => 'Sci-Fi, Adventure',
                'tahun_rilis' => 2024,
                'rating' => 8.6,
                'durasi_menit' => 132,
                'poster' => 'posters/orbit-terakhir.svg',
            ],
            [
                'judul' => 'Kota Tanpa Bayangan',
                'tipe' => 'serial',
                'genre' => 'Mystery, Drama',
                'tahun_rilis' => 2023,
                'rating' => 8.1,
                'jumlah_episode' => 8,
                'poster' => 'posters/kota-tanpa-bayangan.svg',
            ],
            [
                'judul' => 'Dapur Tengah Malam',
                'tipe' => 'serial',
                'genre' => 'Comedy',
                'tahun_rilis' => 2022,
                'rating' => 7.7,
                'jumlah_episode' => 10,
                'poster' => 'posters/dapur-tengah-malam.svg',
            ],
        ];

        foreach ($mediaItems as $item) {
            Storage::disk('public')->put(
                $item['poster'],
                File::get(database_path('seeders/'.$item['poster']))
            );

            $media = Media::firstOrCreate(
                ['judul' => $item['judul']],
                $item
            );

            if (! $media->poster) {
                $media->poster = $item['poster'];
                $media->save();
            }
        }
    }
}
