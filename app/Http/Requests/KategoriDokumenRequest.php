<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KategoriDokumenRequest extends FormRequest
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
        // route model binding bisa return object, ambil ID-nya
        $id = optional($this->route('kategori_dokumen'))->id;

        return [
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_dokumens,nama_kategori,' . $id],
            'keterangan'    => ['nullable', 'string'],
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
            'nama_kategori' => 'Nama Kategori',
            'keterangan'    => 'Keterangan',
        ];
    }
}
