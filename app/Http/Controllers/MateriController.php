<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMateriRequest;
use App\Http\Requests\UpdateMateriRequest;
use App\Models\Materi;
use App\Models\Modul;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $query = Materi::with('modul:id,guru_id,kode_mapel,nama_modul')->orderBy('urutan');

        if ($request->filled('modul_id')) {
            $query->where('modul_id', $request->modul_id);
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function adaptif(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'siswa') {
            $siswa = $user->siswa;
            if (!$siswa) {
                return response()->json(['message' => 'Data siswa tidak ditemukan.'], 404);
            }
            if ($request->filled('siswa_id') && (int) $request->siswa_id !== $siswa->id) {
                return response()->json(['message' => 'Anda tidak berhak melihat materi siswa lain.'], 403);
            }
        } else {
            $request->validate(['siswa_id' => 'required|exists:siswa,id']);
            $siswa = Siswa::find($request->siswa_id);
        }

        if ($user->role === 'orang_tua' && $siswa->orang_tua_id !== $user->orangTua?->id) {
            return response()->json(['message' => 'Anda tidak berhak melihat materi siswa ini.'], 403);
        }

        // Jika siswa belum punya level, otomatis diarahkan ke level dasar
        $levelDigunakan = $siswa->level ?? 'dasar';

        $query = Materi::with('modul:id,guru_id,kode_mapel,nama_modul')
            ->where('level', $levelDigunakan)
            ->orderBy('urutan');

        if ($request->filled('modul_id')) {
            $query->where('modul_id', $request->modul_id);
        }

        $materi = $query->get();

        // Jika materi untuk level siswa belum tersedia, fallback ke level dasar
        if ($materi->isEmpty() && $levelDigunakan !== 'dasar') {
            $levelDigunakan = 'dasar';
            $fallbackQuery = Materi::with('modul:id,guru_id,kode_mapel,nama_modul')
                ->where('level', 'dasar')
                ->orderBy('urutan');

            if ($request->filled('modul_id')) {
                $fallbackQuery->where('modul_id', $request->modul_id);
            }

            $materi = $fallbackQuery->get();
        }

        return response()->json([
            'level_siswa' => $siswa->level,
            'level_digunakan' => $levelDigunakan,
            'data' => $materi,
        ]);
    }

    public function store(StoreMateriRequest $request)
    {
        $guru = $request->user()->guru;
        $validated = $request->validated();

        $modul = Modul::find($validated['modul_id']);
        if (!$guru || !$modul || $modul->guru_id !== $guru->id) {
            return response()->json([
                'message' => 'Anda tidak berhak menambahkan materi ke modul ini.',
            ], 403);
        }

        $data = [
            'modul_id' => $validated['modul_id'],
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'konten' => $validated['konten'] ?? null,
            'urutan' => $validated['urutan'] ?? 1,
            'level' => $validated['level'] ?? 'dasar',
            'gambar' => $request->hasFile('gambar') ? $request->file('gambar')->store('materi/gambar', 'public') : null,
            'video' => $request->hasFile('video') ? $request->file('video')->store('materi/video', 'public') : null,
            'audio' => $request->hasFile('audio') ? $request->file('audio')->store('materi/audio', 'public') : null,
        ];

        $materi = Materi::create($data);

        return response()->json([
            'message' => 'Data materi berhasil ditambahkan.',
            'data' => $materi->load('modul:id,guru_id,kode_mapel,nama_modul'),
        ], 201);
    }

    public function show(Materi $materi)
    {
        return response()->json([
            'data' => $materi->load('modul:id,guru_id,kode_mapel,nama_modul'),
        ]);
    }

    public function update(UpdateMateriRequest $request, Materi $materi)
    {
        $guru = $request->user()->guru;

        if (!$guru || $materi->modul->guru_id !== $guru->id) {
            return response()->json([
                'message' => 'Anda tidak berhak mengubah materi ini.',
            ], 403);
        }

        $validated = $request->validated();

        if (isset($validated['modul_id']) && $validated['modul_id'] != $materi->modul_id) {
            $modulBaru = Modul::find($validated['modul_id']);
            if (!$modulBaru || $modulBaru->guru_id !== $guru->id) {
                return response()->json([
                    'message' => 'Anda tidak berhak memindahkan materi ke modul ini.',
                ], 403);
            }
        }

        foreach (['gambar', 'video', 'audio'] as $field) {
            if ($request->hasFile($field)) {
                if ($materi->$field) {
                    Storage::disk('public')->delete($materi->$field);
                }
                $validated[$field] = $request->file($field)->store("materi/{$field}", 'public');
            }
        }

        $materi->update($validated);

        return response()->json([
            'message' => 'Data materi berhasil diperbarui.',
            'data' => $materi->fresh()->load('modul:id,guru_id,kode_mapel,nama_modul'),
        ]);
    }

    public function destroy(Request $request, Materi $materi)
    {
        $guru = $request->user()->guru;

        if (!$guru || $materi->modul->guru_id !== $guru->id) {
            return response()->json([
                'message' => 'Anda tidak berhak menghapus materi ini.',
            ], 403);
        }

        foreach (['gambar', 'video', 'audio'] as $field) {
            if ($materi->$field) {
                Storage::disk('public')->delete($materi->$field);
            }
        }

        $materi->delete();

        return response()->json([
            'message' => 'Data materi berhasil dihapus.',
        ]);
    }
}
