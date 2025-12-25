<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'pekerjaan' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:255'],
            'bio_profil' => ['nullable', 'string'],
            'gambar_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'background_profil' => ['required', 'integer', 'between:1,12'],
        ];
    }
}
