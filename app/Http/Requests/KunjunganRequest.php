<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KunjunganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $acuan = config('klinik.tanggal_acuan') ?? date('Y-m-d');

        // Aturan bisnis: biaya > 0 dan tanggal kunjungan tidak boleh melewati tanggal acuan
        $aturan = [
            'id_dokter'     => ['required', 'exists:dokter,id_dokter'],
            'tgl_kunjungan' => ['required', 'date', 'before_or_equal:' . $acuan],
            'diagnosa'      => ['required', 'string', 'max:150'],
            'biaya'         => ['required', 'numeric', 'integer', 'gt:0', 'max:2147483647'],
        ];

        // Koreksi (PUT): pasien tidak diubah. Registrasi (POST): pasien lama atau pasien baru.
        if ($this->isMethod('PUT')) {
            return $aturan;
        }

        return $aturan + [
            'mode_pasien'   => ['required', 'in:lama,baru'],
            'id_pasien'     => ['required_if:mode_pasien,lama', 'nullable', 'exists:pasien,id_pasien'],
            'nama'          => ['required_if:mode_pasien,baru', 'nullable', 'string', 'max:100'],
            'tgl_lahir'     => ['required_if:mode_pasien,baru', 'nullable', 'date', 'before_or_equal:' . $acuan],
            'jenis_kelamin' => ['required_if:mode_pasien,baru', 'nullable', 'in:L,P'],
            'alamat'        => ['required_if:mode_pasien,baru', 'nullable', 'string', 'max:200'],
        ];
    }

    public function attributes(): array
    {
        return [
            'id_pasien'     => 'Pasien',
            'id_dokter'     => 'Dokter',
            'tgl_kunjungan' => 'Tanggal kunjungan',
            'diagnosa'      => 'Diagnosa',
            'biaya'         => 'Biaya',
            'nama'          => 'Nama pasien',
            'tgl_lahir'     => 'Tanggal lahir',
            'jenis_kelamin' => 'Jenis kelamin',
            'alamat'        => 'Alamat',
        ];
    }

    public function messages(): array
    {
        return [
            'required'                     => ':attribute wajib diisi.',
            'required_if'                  => ':attribute wajib diisi.',
            'exists'                       => ':attribute tidak ditemukan.',
            'max'                          => ':attribute maksimal :max karakter.',
            'date'                         => ':attribute bukan tanggal yang valid.',
            'biaya.numeric'                => 'Biaya harus berupa angka.',
            'biaya.integer'                => 'Biaya harus berupa bilangan bulat (rupiah).',
            'biaya.gt'                     => 'Biaya harus lebih besar dari 0.',
            'biaya.max'                    => 'Biaya terlalu besar.',
            'tgl_kunjungan.before_or_equal' => 'Tanggal kunjungan tidak boleh melebihi tanggal acuan (:date).',
            'tgl_lahir.before_or_equal'    => 'Tanggal lahir tidak boleh melebihi tanggal acuan (:date).',
        ];
    }
}
