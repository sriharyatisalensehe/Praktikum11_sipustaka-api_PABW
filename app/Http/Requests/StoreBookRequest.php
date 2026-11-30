<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'penulis' => ['required', 'string', 'max:150'],
            'penerbit' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'integer', 'min:1000', 'max:2100'],
            'stok' => ['required', 'integer', 'min:0'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'cover.max' => 'Ukuran file cover maksimal 2 MB (2048 KB).',
            'cover.mimes' => 'Format file cover harus jpg, jpeg, atau png.',
            'cover.image' => 'File cover harus berupa gambar.',
            'cover.uploaded' => 'File cover gagal diunggah, periksa ukuran file.',
        ];
    }
}