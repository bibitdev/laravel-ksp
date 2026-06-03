<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnggotaRequest extends FormRequest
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
        // route('anggota') bisa berupa object Anggota (route model binding)
        $anggotaId = optional($this->route('anggota'))->id;

        return [
            'nik'               => ['required', 'string', 'size:16', 'unique:anggotas,nik,' . $anggotaId],
            'nama'              => ['required', 'string', 'max:255'],
            'tempat_lahir'      => ['required', 'string', 'max:100'],
            'tanggal_lahir'     => ['required', 'date', 'before:today'],
            'jenis_kelamin'     => ['required', 'in:L,P'],
            'alamat'            => ['required', 'string'],
            'telepon'           => ['required', 'string', 'max:15'],
            'pekerjaan'         => ['nullable', 'string', 'max:100'],
            'foto'              => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'tanggal_bergabung' => ['required', 'date'],
            'status'            => ['required', 'in:aktif,nonaktif'],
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
            'nik'               => 'NIK',
            'nama'              => 'Nama Lengkap',
            'tempat_lahir'      => 'Tempat Lahir',
            'tanggal_lahir'     => 'Tanggal Lahir',
            'jenis_kelamin'     => 'Jenis Kelamin',
            'alamat'            => 'Alamat',
            'telepon'           => 'Nomor Telepon',
            'pekerjaan'         => 'Pekerjaan',
            'foto'              => 'Foto',
            'tanggal_bergabung' => 'Tanggal Bergabung',
            'status'            => 'Status Keanggotaan',
        ];
    }
}
