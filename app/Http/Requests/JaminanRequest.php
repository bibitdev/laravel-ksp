<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JaminanRequest extends FormRequest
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
        $isUpdate = $this->isMethod('patch') || $this->isMethod('put');

        $jaminanId = $this->route('jaminan')?->id;

        return [
            'pinjaman_id'   => [
                'required',
                'exists:pinjamans,id',
                Rule::unique('jaminans', 'pinjaman_id')->ignore($jaminanId),
            ],
            'jenis_jaminan' => ['required', 'string', 'max:100'],
            'nama_jaminan'  => ['required', 'string', 'max:255'],
            'nilai_taksir'  => ['nullable', 'numeric', 'min:0'],
            'keterangan'    => ['nullable', 'string'],
            'file'          => [$isUpdate ? 'nullable' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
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
            'pinjaman_id'   => 'Pinjaman',
            'jenis_jaminan' => 'Jenis Jaminan',
            'nama_jaminan'  => 'Nama Jaminan',
            'nilai_taksir'  => 'Nilai Taksir',
            'keterangan'    => 'Keterangan',
            'file'          => 'File Dokumen Jaminan',
        ];
    }
}
