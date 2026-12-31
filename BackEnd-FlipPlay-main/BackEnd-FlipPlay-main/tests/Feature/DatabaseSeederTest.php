<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_adds_sample_media_once(): void
    {
        Storage::fake('public');

        $this->seed();
        $this->seed();

        $this->assertSame(4, Media::count());
        $this->assertSame(1, User::where('email', 'test@example.com')->count());
        $this->assertDatabaseHas('media', [
            'judul' => 'Jejak Cahaya',
            'tipe' => 'film',
            'durasi_menit' => 116,
        ]);
        $this->assertDatabaseHas('media', [
            'judul' => 'Kota Tanpa Bayangan',
            'tipe' => 'serial',
            'jumlah_episode' => 8,
            'poster' => 'posters/kota-tanpa-bayangan.svg',
        ]);
        Storage::disk('public')->assertExists('posters/jejak-cahaya.svg');
    }
}
