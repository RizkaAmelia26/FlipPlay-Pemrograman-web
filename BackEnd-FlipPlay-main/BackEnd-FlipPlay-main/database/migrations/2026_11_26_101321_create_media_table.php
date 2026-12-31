<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('tipe', ['film', 'serial']);
            $table->string('genre');
            $table->integer('tahun_rilis');
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->integer('durasi_menit')->nullable(); // Khusus Film
            $table->integer('jumlah_episode')->nullable(); // Khusus Serial
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
