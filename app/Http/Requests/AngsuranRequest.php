<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AngsuranRequest extends FormRequest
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
            'pinjaman_id'      => ['required', 'exists:pinjamans,id'],
            'jumlah_angsuran'  => ['required', 'numeric', 'min:0'],
            'tanggal_angsuran' => ['required', 'date'],
            'denda'            => ['nullable', 'numeric', 'min:0'],
            'keterangan'       => ['nullable', 'string'],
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
            'pinjaman_id'      => 'Pinjaman',
            'jumlah_angsuran'  => 'Jumlah Angsuran',
            'tanggal_angsuran' => 'Tanggal Pembayaran',
            'denda'            => 'Denda',
            'keterangan'       => 'Keterangan',
        ];
    }
}
