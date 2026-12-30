<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLatihanSoalRequest;
use App\Http\Requests\UpdateLatihanSoalRequest;
use App\Models\LatihanSoal;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LatihanSoalController extends Controller
{
    public function index(Request $request)
    {
        $query = LatihanSoal::with(['pilihanJawaban', 'materi:id,modul_id,judul,level'])
            ->orderBy('urutan');

        if ($request->filled('materi_id')) {
            $query->where('materi_id', $request->materi_id);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(StoreLatihanSoalRequest $request)
    {
        $guru = $request->user()->guru;
        $validated = $request->validated();

        $materi = Materi::with('modul')->find($validated['materi_id']);
        if (!$guru || !$materi || !$materi->modul || $materi->modul->guru_id !== $guru->id) {
            return response()->json([
                'message' => 'Anda tidak berhak menambahkan latihan soal ke materi ini.',
            ], 403);
        }

        $gambarPath = $request->hasFile('gambar')
            ? $request->file('gambar')->store('latihan_soal/gambar', 'public')
            : null;

        $latihanSoal = DB::transaction(function () use ($validated, $gambarPath) {
            $soal = LatihanSoal::create([
                'materi_id' => $validated['materi_id'],
                'pertanyaan' => $validated['pertanyaan'],
                'gambar' => $gambarPath,
                'urutan' => $validated['urutan'] ?? 1,
                'poin' => $validated['poin'] ?? 10,
            ]);

            foreach ($validated['pilihan_jawaban'] as $pilihan) {
                $soal->pilihanJawaban()->create([
                    'teks_pilihan' => $pilihan['teks_pilihan'],
                    'is_benar' => (bool) $pilihan['is_benar'],
                ]);
            }

            return $soal;
        });

        return response()->json([
            'message' => 'Data latihan soal berhasil ditambahkan.',
            'data' => $latihanSoal->load(['pilihanJawaban', 'materi:id,modul_id,judul,level']),
        ], 201);
    }

    public function show(LatihanSoal $latihanSoal)
    {
        return response()->json([
            'data' => $latihanSoal->load(['pilihanJawaban', 'materi:id,modul_id,judul,level']),
        ]);
    }

    public function update(UpdateLatihanSoalRequest $request, LatihanSoal $latihanSoal)
    {
        $guru = $request->user()->guru;

        if (!$guru || $latihanSoal->materi->modul->guru_id !== $guru->id) {
            return response()->json([
                'message' => 'Anda tidak berhak mengubah latihan soal ini.',
            ], 403);
        }

        $validated = $request->validated();

        if (isset($validated['materi_id']) && (int) $validated['materi_id'] !== $latihanSoal->materi_id) {
            $materiBaru = Materi::with('modul')->find($validated['materi_id']);
            if (!$materiBaru || !$materiBaru->modul || $materiBaru->modul->guru_id !== $guru->id) {
                return response()->json([
                    'message' => 'Anda tidak berhak memindahkan latihan soal ke materi ini.',
                ], 403);
            }
        }

        if ($request->hasFile('gambar')) {
            if ($latihanSoal->gambar) {
                Storage::disk('public')->delete($latihanSoal->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('latihan_soal/gambar', 'public');
        }

        DB::transaction(function () use ($latihanSoal, $validated) {
            $dataSoal = collect($validated)->only(['materi_id', 'pertanyaan', 'gambar', 'urutan', 'poin'])->toArray();
            if (!empty($dataSoal)) {
                $latihanSoal->update($dataSoal);
            }

            if (isset($validated['pilihan_jawaban'])) {
                $latihanSoal->pilihanJawaban()->delete();
                foreach ($validated['pilihan_jawaban'] as $pilihan) {
                    $latihanSoal->pilihanJawaban()->create([
                        'teks_pilihan' => $pilihan['teks_pilihan'],
                        'is_benar' => (bool) $pilihan['is_benar'],
                    ]);
                }
            }
        });

        return response()->json([
            'message' => 'Data latihan soal berhasil diperbarui.',
            'data' => $latihanSoal->fresh()->load(['pilihanJawaban', 'materi:id,modul_id,judul,level']),
        ]);
    }

    public function destroy(Request $request, LatihanSoal $latihanSoal)
    {
        $guru = $request->user()->guru;

        if (!$guru || $latihanSoal->materi->modul->guru_id !== $guru->id) {
            return response()->json([
                'message' => 'Anda tidak berhak menghapus latihan soal ini.',
            ], 403);
        }

        if ($latihanSoal->gambar) {
            Storage::disk('public')->delete($latihanSoal->gambar);
        }

        $latihanSoal->delete();

        return response()->json([
            'message' => 'Data latihan soal berhasil dihapus.',
        ]);
    }
}
