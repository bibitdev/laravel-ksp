<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DokumenRequest extends FormRequest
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

        return [
            'anggota_id'         => ['required', 'exists:anggotas,id'],
            'kategori_dokumen_id' => ['required', 'exists:kategori_dokumens,id'],
            'nama_dokumen'       => ['required', 'string', 'max:255'],
            'deskripsi'          => ['nullable', 'string'],
            'tanggal_upload'     => ['required', 'date'],
            'file'               => [$isUpdate ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:10240'],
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
            'anggota_id'         => 'Anggota',
            'kategori_dokumen_id' => 'Kategori Dokumen',
            'nama_dokumen'       => 'Nama Dokumen',
            'deskripsi'          => 'Deskripsi',
            'tanggal_upload'     => 'Tanggal Upload',
            'file'               => 'File Dokumen',
        ];
    }
}
