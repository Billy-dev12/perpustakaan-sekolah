<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_anggota' => 'required|exists:anggota,id',
            'id_buku' => 'required|exists:buku,id',
        ];
    }

    public function messages(): array
    {
        return [
            'id_anggota.required' => 'Pilih anggota yang meminjam.',
            'id_anggota.exists' => 'Data anggota tidak valid.',
            'id_buku.required' => 'Pilih buku yang akan dipinjam.',
            'id_buku.exists' => 'Data buku tidak valid.',
        ];
    }
}
