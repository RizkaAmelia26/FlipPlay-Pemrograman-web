<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'judul',
        'tipe',
        'genre',
        'tahun_rilis',
        'rating',
        'poster',
        'durasi_menit',
        'jumlah_episode',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'media_user')
                    ->withPivot('status_tonton')
                    ->withTimestamps();
    }
}
