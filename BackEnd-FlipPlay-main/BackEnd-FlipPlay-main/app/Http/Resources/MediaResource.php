<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'judul'          => $this->judul,
            'tipe'           => $this->tipe,
            'genre'          => $this->genre,
            'tahun_rilis'    => $this->tahun_rilis,
            'rating'         => (float) $this->rating,
            'poster_url'     => $this->poster ? asset(Storage::url($this->poster)) : null,
            'durasi_menit'   => $this->when($this->tipe === 'film', $this->durasi_menit),
            'jumlah_episode' => $this->when($this->tipe === 'serial', $this->jumlah_episode),
            'dikoleksi_oleh' => $this->whenLoaded('users', function () {
                return $this->users->map(function ($user) {
                    return [
                        'id'            => $user->id,
                        'nama'          => $user->name,
                        'status_tonton' => $user->pivot->status_tonton,
                    ];
                });
            }),
            'dibuat_pada'    => $this->created_at?->toDateTimeString(),
        ];
    }
}
