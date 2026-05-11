<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnggotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('anggota');

        return [
            'nis' => 'required|unique:anggota,nis,' . ($id ? $id->id : ''),
            'nama_anggota' => 'required',
            'kelas' => 'required',
        ];
    }
}
