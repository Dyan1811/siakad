<?php
/**
 * NAME: Rian Firmansyah
 * NIM: 3202416045
 * DATE: 13/11/2024
 */
namespace App\Http\Requests;


use App\Models\Mahasiswa;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MahasiswaRequest extends FormRequest
{
    /** Otorisasi ditangani middleware role:admin pada route. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // null saat tambah (POST), model mahasiswa saat ubah (PUT/PATCH)
        $id = $this->route('mahasiswa')?->id;

        $wajib = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'nim' => [...$wajib, 'string', 'max:15',
                Rule::unique(Mahasiswa::class, 'nim')->ignore($id)],
            'nama' => [...$wajib, 'string', 'max:100'],
            'jenis_kelamin' => [...$wajib, 'string', 'max:10'],
            'email' => [...$wajib, 'email', 'max:100',
                Rule::unique(Mahasiswa::class, 'email')->ignore($id)],
            'angkatan' => [...$wajib, 'string', 'max:20'],
            'program_studi' => [...$wajib, 'string', 'max:100'],
        ];
    }

    public function messages(): array 
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM maksimal 15 karakter.',
            'nim.unique' => 'NIM sudah dipakai Mahasiswa lain.',
            'nama.required' => 'Nama Mahasiswa Wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'jenis_kelamin.required' => 'Jenis Kelamin wajib diisi.',
            'jenis_kelamin.max' => 'Jenis Kelamin maksimal 10 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format Email tidak valid.',
            'email.unique' => 'Email sudah dipakai mahasiswa lain.',
            'email.max' => 'Email maksimal 100 karakter.',
            'angkatan.required' => 'Angkatan wajib diisi.',
            'angkatan.max' => 'Angkatan maksimal 20 karakter.',
            'program_studi.required' => 'Program Studi wajib diisi.',
            'program_studi.max' => 'Program Studi maksimal 100 karakter.', 
        ];
    }
}
