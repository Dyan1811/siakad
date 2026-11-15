<?php

/**
 * NAME :Rian Firmansyah
 * NIM  : 3202416045
 * DATE : 15/11/2026
 */

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Http\Requests\DosenRequest;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class DosenController extends Controller
{
    public function index(): View
    {
        return view('dosen.index');
    }

    Public function data(): JsonResponse
    {
        // Hanya kolom yang dibutuhkan tabel yang diambil dari database
        $query = Dosen::query()->select(['id', 'nidn', 'nama', 'email', 'telepon', 'alamat','jabatan_fungsional']);

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('aksi', function (Dosen $dosen) {
                return view('dosen._aksi', compact('dosen'))->render();
            })
            ->rawColumns(['aksi'])
            ->toJson();
    }

    public function create(): View
    {
        return view('dosen.create', ['dosen' => new Dosen()]);
    }

    public function store(DosenRequest $request): RedirectResponse
    {
        $dosen = Dosen::create($request->validated());

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data Dosen ' . $dosen->nama . ' berhasil ditambahkan.');
    }

    public function show(Dosen $dosen): View
    {
        return view('dosen.show', compact('dosen'));
    }

    public function edit(Dosen $dosen): View
    {
        return view('dosen.edit', compact('dosen'));
    }

    public function update(DosenRequest $request, Dosen $dosen): RedirectResponse
    {
        $dosen->update($request->validated());

        return redirect()
            ->route('dosen.index')
            ->with('success', 'Data Dosen ' . $dosen->nama . ' berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen): JsonResponse
    {
        try {
            $dosen->delete();
        } catch (QueryException $e) {
            // misal masih dirujuk foreign key dari tabel lain
            return response()->json([
                'message' => 'Data dosen tidak dapat dihapus: masih dipakai data lain.'
            ], 409);
        }

        return response()->json([
            'message' => 'Data dosen ' . $dosen->nama . ' berhasil dihapus.',
        ]);
    }
}