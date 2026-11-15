<?php
/**
 * NAME: Rian FIrmansyah
 * NIM: 3202416045
 * DATE: 13/11/2026
 */
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MahasiswaRequest;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $param = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(['nim', 'nama', 'email'])],
            'arah' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $mahasiswa = Mahasiswa::query()
            ->when($param['q'] ?? null, function ($query, $q) {
                $query->whereAny(['nim', 'nama', 'email'], 'like', "%{$q}%");  
            })
            ->orderBy($param['sort'] ?? 'nama', $param['arah'] ?? 'asc')
            ->orderBy('id')
            ->paginate($param['per_page'] ?? 10)
            ->withQueryString();

        return MahasiswaResource::collection($mahasiswa);
    }

    public function store(MahasiswaRequest $request): JsonResponse
    {
        $mahasiswa = Mahasiswa::create($request->validated());

        return MahasiswaResource::make($mahasiswa)
            ->additional(['message' => 'Data Mahasiswa berhasil ditambahkan.'])
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('api.v1.mahasiswa.show', $mahasiswa));
    }

    public function show(Mahasiswa $mahasiswa): MahasiswaResource
    {
        return MahasiswaResource::make($mahasiswa);
    }

    public function update(MahasiswaRequest $request, Mahasiswa $mahasiswa): MahasiswaResource
    {
        $mahasiswa->update($request->validated());

        return MahasiswaResource::make($mahasiswa)
            ->additional(['message' => 'Data mahasiswa berhasil diperbarui.']);
    }

    public function destroy(Mahasiswa $mahasiswa): Response|JsonResponse
    {
        try {
            $mahasiswa->delete();
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Data mahasiswa tidak dapat dihapus: masih dipakai data lain.'
            ], 409);
        }

        return response()->noContent();
    }
}
