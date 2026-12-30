<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTantanganGamifikasiRequest;
use App\Http\Requests\UpdateTantanganGamifikasiRequest;
use App\Models\ProgresGamifikasiSiswa;
use App\Models\TantanganGamifikasi;
use Illuminate\Http\Request;

class TantanganGamifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = TantanganGamifikasi::with('aktivitas:id,jenis,nama,tingkat_kesulitan')
            ->orderBy('urutan');

        if ($request->filled('aktivitas_gamifikasi_id')) {
            $query->where('aktivitas_gamifikasi_id', $request->aktivitas_gamifikasi_id);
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

    public function rekomendasi(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'siswa' || !$user->siswa) {
            return response()->json([
                'message' => 'Hanya siswa yang dapat mengakses rekomendasi tantangan.',
            ], 403);
        }

        $request->validate([
            'aktivitas_gamifikasi_id' => ['required', 'exists:aktivitas_gamifikasi,id'],
        ]);

        $siswa = $user->siswa;
        $aktivitasId = (int) $request->aktivitas_gamifikasi_id;

        $progres = ProgresGamifikasiSiswa::where('siswa_id', $siswa->id)
            ->where('aktivitas_gamifikasi_id', $aktivitasId)
            ->first();

        $levelDigunakan = $progres?->level_saat_ini ?? ($siswa->level ?? 'dasar');

        $tantangan = TantanganGamifikasi::with('aktivitas:id,jenis,nama')
            ->where('aktivitas_gamifikasi_id', $aktivitasId)
            ->where('tingkat_kesulitan', $levelDigunakan)
            ->where('is_aktif', true)
            ->orderBy('urutan')
            ->get();

        // Fallback ke level dasar jika tantangan di level saat ini belum tersedia
        if ($tantangan->isEmpty() && $levelDigunakan !== 'dasar') {
            $levelDigunakan = 'dasar';
            $tantangan = TantanganGamifikasi::with('aktivitas:id,jenis,nama')
                ->where('aktivitas_gamifikasi_id', $aktivitasId)
                ->where('tingkat_kesulitan', 'dasar')
                ->where('is_aktif', true)
                ->orderBy('urutan')
                ->get();
        }

        return response()->json([
            'level_digunakan' => $levelDigunakan,
            'data' => $tantangan,
        ]);
    }

    public function store(StoreTantanganGamifikasiRequest $request)
    {
        $guru = $request->user()->guru;
        if (!$guru) {
            return response()->json(['message' => 'Data guru tidak ditemukan.'], 403);
        }

        $validated = $request->validated();

        $tantangan = TantanganGamifikasi::create([
            'aktivitas_gamifikasi_id' => $validated['aktivitas_gamifikasi_id'],
            'guru_id' => $guru->id,
            'judul' => $validated['judul'],
            'instruksi' => $validated['instruksi'] ?? null,
            'tingkat_kesulitan' => $validated['tingkat_kesulitan'] ?? 'dasar',
            'data_soal' => $validated['data_soal'],
            'jawaban_benar' => $validated['jawaban_benar'],
            'poin_dasar' => $validated['poin_dasar'] ?? 20,
            'urutan' => $validated['urutan'] ?? 1,
            'is_aktif' => $validated['is_aktif'] ?? true,
        ]);

        return response()->json([
            'message' => 'Tantangan gamifikasi berhasil ditambahkan.',
            'data' => $tantangan->load('aktivitas:id,jenis,nama'),
        ], 201);
    }

    public function show(TantanganGamifikasi $tantangan)
    {
        return response()->json([
            'data' => $tantangan->load('aktivitas:id,jenis,nama,tingkat_kesulitan'),
        ]);
    }

    public function update(UpdateTantanganGamifikasiRequest $request, TantanganGamifikasi $tantangan)
    {
        $guru = $request->user()->guru;
        if (!$guru || ($tantangan->guru_id !== null && $tantangan->guru_id !== $guru->id)) {
            return response()->json([
                'message' => 'Anda tidak berhak mengubah tantangan ini.',
            ], 403);
        }

        $tantangan->update($request->validated());

        return response()->json([
            'message' => 'Tantangan gamifikasi berhasil diperbarui.',
            'data' => $tantangan->fresh()->load('aktivitas:id,jenis,nama'),
        ]);
    }

    public function destroy(Request $request, TantanganGamifikasi $tantangan)
    {
        $guru = $request->user()->guru;
        if (!$guru || ($tantangan->guru_id !== null && $tantangan->guru_id !== $guru->id)) {
            return response()->json([
                'message' => 'Anda tidak berhak menghapus tantangan ini.',
            ], 403);
        }

        $tantangan->delete();

        return response()->json([
            'message' => 'Tantangan gamifikasi berhasil dihapus.',
        ]);
    }
}
