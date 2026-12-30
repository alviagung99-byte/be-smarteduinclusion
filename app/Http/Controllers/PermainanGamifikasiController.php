<?php

namespace App\Http\Controllers;

use App\Http\Requests\MainTantanganRequest;
use App\Models\BadgeSiswa;
use App\Models\ProgresGamifikasiSiswa;
use App\Models\RiwayatPermainan;
use App\Models\RiwayatPoinSiswa;
use App\Models\Siswa;
use App\Models\TantanganGamifikasi;
use App\Services\GamifikasiService;
use Illuminate\Http\Request;

class PermainanGamifikasiController extends Controller
{
    public function kerjakan(
        MainTantanganRequest $request,
        TantanganGamifikasi $tantangan,
        GamifikasiService $service
    ) {
        $user = $request->user();

        if ($user->role !== 'siswa' || !$user->siswa) {
            return response()->json([
                'message' => 'Akses ditolak. Hanya siswa yang dapat memainkan tantangan.',
            ], 403);
        }

        if (!$tantangan->is_aktif || !$tantangan->aktivitas?->is_aktif) {
            return response()->json([
                'message' => 'Tantangan atau aktivitas sedang tidak aktif.',
            ], 422);
        }

        $validated = $request->validated();

        $hasil = $service->prosesPermainan(
            $user->siswa,
            $tantangan,
            $validated['jawaban'],
            $validated['durasi_detik'] ?? null
        );

        return response()->json([
            'message' => 'Permainan selesai diproses.',
            'data' => [
                'riwayat' => $hasil['riwayat'],
                'progres' => $hasil['progres'],
                'total_poin_siswa' => $user->siswa->fresh()->total_poin_gamifikasi,
                'badge_baru' => $hasil['badge_baru'],
            ],
        ], 201);
    }

    public function ringkasan(Request $request)
    {
        $siswa = $this->resolveTargetSiswa($request);
        if ($siswa instanceof \Illuminate\Http\JsonResponse) {
            return $siswa;
        }

        $progres = ProgresGamifikasiSiswa::with('aktivitas:id,jenis,nama,tingkat_kesulitan')
            ->where('siswa_id', $siswa->id)
            ->get();

        $badge = BadgeSiswa::with('badge')
            ->where('siswa_id', $siswa->id)
            ->latest('diperoleh_pada')
            ->get();

        return response()->json([
            'data' => [
                'siswa' => $siswa->only(['id', 'nis', 'nama_lengkap', 'level', 'total_poin_gamifikasi']),
                'progres_aktivitas' => $progres,
                'badge_diraih' => $badge,
            ],
        ]);
    }

    public function progres(Request $request)
    {
        $user = $request->user();
        $query = ProgresGamifikasiSiswa::with([
            'siswa:id,nis,nama_lengkap',
            'aktivitas:id,jenis,nama,tingkat_kesulitan',
        ]);

        if ($user->role === 'siswa') {
            if (!$user->siswa) {
                return response()->json(['message' => 'Data siswa tidak ditemukan.'], 404);
            }
            $query->where('siswa_id', $user->siswa->id);
        } elseif ($user->role === 'orang_tua') {
            $anakIds = $user->orangTua ? $user->orangTua->siswa()->pluck('id') : collect();
            if ($request->filled('siswa_id') && !$anakIds->contains((int) $request->siswa_id)) {
                return response()->json(['message' => 'Anda tidak berhak melihat progres siswa ini.'], 403);
            }
            $query->whereIn('siswa_id', $request->filled('siswa_id') ? [(int) $request->siswa_id] : $anakIds);
        } elseif ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function riwayatPermainan(Request $request)
    {
        $user = $request->user();
        $query = RiwayatPermainan::with([
            'siswa:id,nis,nama_lengkap',
            'tantangan:id,aktivitas_gamifikasi_id,judul,tingkat_kesulitan,poin_dasar',
            'tantangan.aktivitas:id,jenis,nama',
        ])->latest();

        if ($user->role === 'siswa') {
            if (!$user->siswa) {
                return response()->json(['message' => 'Data siswa tidak ditemukan.'], 404);
            }
            $query->where('siswa_id', $user->siswa->id);
        } elseif ($user->role === 'orang_tua') {
            $anakIds = $user->orangTua ? $user->orangTua->siswa()->pluck('id') : collect();
            if ($request->filled('siswa_id') && !$anakIds->contains((int) $request->siswa_id)) {
                return response()->json(['message' => 'Anda tidak berhak melihat riwayat siswa ini.'], 403);
            }
            $query->whereIn('siswa_id', $request->filled('siswa_id') ? [(int) $request->siswa_id] : $anakIds);
        } elseif ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function riwayatPoin(Request $request)
    {
        $user = $request->user();
        $query = RiwayatPoinSiswa::with('siswa:id,nis,nama_lengkap')->latest();

        if ($user->role === 'siswa') {
            if (!$user->siswa) {
                return response()->json(['message' => 'Data siswa tidak ditemukan.'], 404);
            }
            $query->where('siswa_id', $user->siswa->id);
        } elseif ($user->role === 'orang_tua') {
            $anakIds = $user->orangTua ? $user->orangTua->siswa()->pluck('id') : collect();
            if ($request->filled('siswa_id') && !$anakIds->contains((int) $request->siswa_id)) {
                return response()->json(['message' => 'Anda tidak berhak melihat riwayat poin siswa ini.'], 403);
            }
            $query->whereIn('siswa_id', $request->filled('siswa_id') ? [(int) $request->siswa_id] : $anakIds);
        } elseif ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function badgeSiswa(Request $request)
    {
        $siswa = $this->resolveTargetSiswa($request);
        if ($siswa instanceof \Illuminate\Http\JsonResponse) {
            return $siswa;
        }

        $badges = BadgeSiswa::with('badge')
            ->where('siswa_id', $siswa->id)
            ->latest('diperoleh_pada')
            ->get();

        return response()->json([
            'data' => $badges,
        ]);
    }

    private function resolveTargetSiswa(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'siswa') {
            if (!$user->siswa) {
                return response()->json(['message' => 'Data siswa tidak ditemukan.'], 404);
            }
            if ($request->filled('siswa_id') && (int) $request->siswa_id !== $user->siswa->id) {
                return response()->json(['message' => 'Anda tidak berhak melihat data siswa lain.'], 403);
            }
            return $user->siswa;
        }

        $request->validate(['siswa_id' => ['required', 'exists:siswa,id']]);
        $siswa = Siswa::find($request->siswa_id);

        if ($user->role === 'orang_tua' && $siswa->orang_tua_id !== $user->orangTua?->id) {
            return response()->json(['message' => 'Anda tidak berhak melihat data siswa ini.'], 403);
        }

        return $siswa;
    }
}
