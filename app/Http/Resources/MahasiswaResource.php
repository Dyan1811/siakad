<?php
/**
 * NAMA: Rian Firmansyah
 * NIM: 3202416045
 * DATE: 13/11/2026
 */
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{
    /** Bentuk JSON satu mahasiswa. Hanya kolom di sini yang dikirim ke klien. */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nim' => $this->nim,
            'nama' => $this->nama,
            'gender' => $this->jenis_kelamin,
            'email' => $this->email,
            'angkatan' => $this->angkatan,
            'prodi' => $this->program_studi,
            'dibuat_pada' => $this->created_at?->toIso8601String(),
            'diperbarui_pada' => $this->updated_at?->toIso8601String(),
        ];
    }
}
