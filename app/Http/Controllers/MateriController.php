<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMateriRequest;
use App\Http\Requests\UpdateMateriRequest;
use App\Models\Materi;
use App\Models\Modul;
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

        return response()->json([
            'data' => $query->get(),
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
