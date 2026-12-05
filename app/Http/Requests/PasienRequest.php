<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PasienRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $acuan = config('klinik.tanggal_acuan') ?? date('Y-m-d');

        return [
            'nama'          => ['required', 'string', 'max:100'],
            'tgl_lahir'     => ['required', 'date', 'before_or_equal:' . $acuan],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'alamat'        => ['required', 'string', 'max:200'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama'          => 'Nama',
            'tgl_lahir'     => 'Tanggal lahir',
            'jenis_kelamin' => 'Jenis kelamin',
            'alamat'        => 'Alamat',
        ];
    }

    public function messages(): array
    {
        return [
            'required'                  => ':attribute wajib diisi.',
            'max'                       => ':attribute maksimal :max karakter.',
            'date'                      => ':attribute bukan tanggal yang valid.',
            'in'                        => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'tgl_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi tanggal acuan (:date).',
        ];
    }
}