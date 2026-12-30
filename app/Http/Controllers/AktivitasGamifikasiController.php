<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAktivitasGamifikasiRequest;
use App\Http\Requests\UpdateAktivitasGamifikasiRequest;
use App\Models\AktivitasGamifikasi;
use Illuminate\Http\Request;

class AktivitasGamifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = AktivitasGamifikasi::query()->orderBy('id');

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('tingkat_kesulitan')) {
            $query->where('tingkat_kesulitan', $request->tingkat_kesulitan);
        }

        if ($request->has('is_aktif')) {
            $query->where('is_aktif', filter_var($request->is_aktif, FILTER_VALIDATE_BOOLEAN));
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(StoreAktivitasGamifikasiRequest $request)
    {
        $validated = $request->validated();

        $aktivitas = AktivitasGamifikasi::create([
            'jenis' => $validated['jenis'],
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'tingkat_kesulitan' => $validated['tingkat_kesulitan'] ?? 'dasar',
            'is_aktif' => $validated['is_aktif'] ?? true,
        ]);

        return response()->json([
            'message' => 'Aktivitas gamifikasi berhasil ditambahkan.',
            'data' => $aktivitas,
        ], 201);
    }

    public function show(AktivitasGamifikasi $aktivitas)
    {
        return response()->json([
            'data' => $aktivitas->load('tantangan'),
        ]);
    }

    public function update(UpdateAktivitasGamifikasiRequest $request, AktivitasGamifikasi $aktivitas)
    {
        $aktivitas->update($request->validated());

        return response()->json([
            'message' => 'Aktivitas gamifikasi berhasil diperbarui.',
            'data' => $aktivitas->fresh(),
        ]);
    }

    public function updateKesulitan(Request $request, AktivitasGamifikasi $aktivitas)
    {
        $validated = $request->validate([
            'tingkat_kesulitan' => ['required', 'in:dasar,menengah,lanjut'],
        ]);

        $aktivitas->update([
            'tingkat_kesulitan' => $validated['tingkat_kesulitan'],
        ]);

        return response()->json([
            'message' => 'Tingkat kesulitan aktivitas berhasil diperbarui.',
            'data' => $aktivitas->fresh(),
        ]);
    }

    public function destroy(AktivitasGamifikasi $aktivitas)
    {
        $aktivitas->delete();

        return response()->json([
            'message' => 'Aktivitas gamifikasi berhasil dihapus.',
        ]);
    }
}
