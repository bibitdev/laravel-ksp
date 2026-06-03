<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PinjamanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'anggota_id'      => ['required', 'exists:anggotas,id'],
            'jumlah_pinjaman' => ['required', 'numeric', 'min:100000'],
            'bunga_persen'    => ['required', 'numeric', 'min:0', 'max:100'],
            'tenor_bulan'     => ['required', 'integer', 'min:1', 'max:120'],
            'tanggal_pengajuan' => ['required', 'date'],
            'tujuan_pinjaman' => ['nullable', 'string'],
            'keterangan'      => ['nullable', 'string'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'anggota_id'      => 'Anggota',
            'jumlah_pinjaman' => 'Jumlah Pinjaman',
            'bunga_persen'    => 'Bunga (%)',
            'tenor_bulan'     => 'Tenor (Bulan)',
            'tanggal_pengajuan' => 'Tanggal Pengajuan',
            'tujuan_pinjaman' => 'Tujuan Pinjaman',
            'keterangan'      => 'Keterangan',
        ];
    }
}
