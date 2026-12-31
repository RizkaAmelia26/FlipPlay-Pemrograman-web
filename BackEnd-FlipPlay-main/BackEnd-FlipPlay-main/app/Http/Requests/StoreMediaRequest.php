<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'          => 'required|string|max:255',
            'tipe'           => 'required|in:film,serial',
            'genre'          => 'required|string|max:100',
            'tahun_rilis'    => 'required|integer|min:1900|max:2030',
            'rating'         => 'nullable|numeric|min:0|max:10',
            'durasi_menit'   => 'required_if:tipe,film|nullable|integer|min:1',
            'jumlah_episode' => 'required_if:tipe,serial|nullable|integer|min:1',
            'poster'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
