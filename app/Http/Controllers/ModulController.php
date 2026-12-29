<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreModulRequest;
use App\Http\Requests\UpdateModulRequest;
use App\Models\Modul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModulController extends Controller
{
    public function index()
    {
        $data = Modul::with(['guru:id,nama_lengkap,mata_pelajaran', 'mataPelajaran:kode_mapel,nama_mapel'])->get();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function store(StoreModulRequest $request)
    {
        $guru = $request->user()->guru;

        if (!$guru) {
            return response()->json([
                'message' => 'Profil guru tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validated();

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('modul', 'public');
        }

        $modul = Modul::create([
            'guru_id' => $guru->id,
            'kode_mapel' => $validated['kode_mapel'],
            'nama_modul' => $validated['nama_modul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'gambar' => $gambarPath,
        ]);

        return response()->json([
            'message' => 'Data modul berhasil ditambahkan.',
            'data' => $modul->load(['guru:id,nama_lengkap,mata_pelajaran', 'mataPelajaran:kode_mapel,nama_mapel']),
        ], 201);
    }

    public function show(Modul $modul)
    {
        return response()->json([
            'data' => $modul->load(['guru:id,nama_lengkap,mata_pelajaran', 'mataPelajaran:kode_mapel,nama_mapel']),
        ]);
    }

    public function update(UpdateModulRequest $request, Modul $modul)
    {
        $guru = $request->user()->guru;

        if (!$guru || $modul->guru_id !== $guru->id) {
            return response()->json([
                'message' => 'Anda tidak berhak mengubah modul ini.',
            ], 403);
        }

        $validated = $request->validated();

        if ($request->hasFile('gambar')) {
            if ($modul->gambar) {
                Storage::disk('public')->delete($modul->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('modul', 'public');
        }

        $modul->update($validated);

        return response()->json([
            'message' => 'Data modul berhasil diperbarui.',
            'data' => $modul->fresh()->load(['guru:id,nama_lengkap,mata_pelajaran', 'mataPelajaran:kode_mapel,nama_mapel']),
        ]);
    }

    public function destroy(Request $request, Modul $modul)
    {
        $guru = $request->user()->guru;

        if (!$guru || $modul->guru_id !== $guru->id) {
            return response()->json([
                'message' => 'Anda tidak berhak menghapus modul ini.',
            ], 403);
        }

        if ($modul->gambar) {
            Storage::disk('public')->delete($modul->gambar);
        }

        $modul->delete();

        return response()->json([
            'message' => 'Data modul berhasil dihapus.',
        ]);
    }
}
