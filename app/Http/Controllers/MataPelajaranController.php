<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMataPelajaranRequest;
use App\Http\Requests\UpdateMataPelajaranRequest;
use App\Models\MataPelajaran;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $data = MataPelajaran::all();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function store(StoreMataPelajaranRequest $request)
    {
        $mataPelajaran = MataPelajaran::create($request->validated());

        return response()->json([
            'message' => 'Data mata pelajaran berhasil ditambahkan.',
            'data' => $mataPelajaran,
        ], 201);
    }

    public function show(MataPelajaran $mataPelajaran)
    {
        return response()->json([
            'data' => $mataPelajaran,
        ]);
    }

    public function update(UpdateMataPelajaranRequest $request, MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->update($request->validated());

        return response()->json([
            'message' => 'Data mata pelajaran berhasil diperbarui.',
            'data' => $mataPelajaran->fresh(),
        ]);
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->delete();

        return response()->json([
            'message' => 'Data mata pelajaran berhasil dihapus.',
        ]);
    }
}
