<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DokterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_dokter' => ['required', 'string', 'max:100'],
            'spesialis'   => ['required', 'string', 'max:50'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_dokter' => 'Nama dokter',
            'spesialis'   => 'Spesialis',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
        ];
    }
}
