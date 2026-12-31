<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'          => 'sometimes|required|string|max:255',
            'tipe'           => 'sometimes|required|in:film,serial',
            'genre'          => 'sometimes|required|string|max:100',
            'tahun_rilis'    => 'sometimes|required|integer|min:1900|max:2030',
            'rating'         => 'nullable|numeric|min:0|max:10',
            'durasi_menit'   => 'nullable|integer|min:1',
            'jumlah_episode' => 'nullable|integer|min:1',
            'poster'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
