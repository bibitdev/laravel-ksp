<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SimpananRequest extends FormRequest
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
            'anggota_id'     => ['required', 'exists:anggotas,id'],
            'jenis_simpanan' => ['required', 'in:pokok,wajib,sukarela'],
            'jumlah'         => ['required', 'numeric', 'min:1000'],
            'tanggal_simpan' => ['required', 'date'],
            'keterangan'     => ['nullable', 'string'],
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
            'anggota_id'     => 'Anggota',
            'jenis_simpanan' => 'Jenis Simpanan',
            'jumlah'         => 'Jumlah Simpanan',
            'tanggal_simpan' => 'Tanggal Simpan',
            'keterangan'     => 'Keterangan',
        ];
    }
}
