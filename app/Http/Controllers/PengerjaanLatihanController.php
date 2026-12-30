<?php

namespace App\Http\Controllers;

use App\Http\Requests\KerjakanLatihanRequest;
use App\Models\HasilLatihan;
use App\Models\LatihanSoal;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengerjaanLatihanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = HasilLatihan::with(['materi:id,modul_id,judul,level', 'siswa:id,nis,nama_lengkap'])
            ->latest();

        if ($user->role === 'siswa') {
            $siswa = $user->siswa;
            if (!$siswa) {
                return response()->json(['message' => 'Data siswa tidak ditemukan.'], 404);
            }
            $query->where('siswa_id', $siswa->id);
        } elseif ($user->role === 'orang_tua') {
            $orangTua = $user->orangTua;
            $anakIds = $orangTua ? $orangTua->siswa()->pluck('id') : collect();

            if ($request->filled('siswa_id')) {
                if (!$anakIds->contains((int) $request->siswa_id)) {
                    return response()->json(['message' => 'Anda tidak berhak melihat hasil latihan siswa ini.'], 403);
                }
                $query->where('siswa_id', $request->siswa_id);
            } else {
                $query->whereIn('siswa_id', $anakIds);
            }
        } elseif ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->siswa_id);
        }

        if ($request->filled('materi_id')) {
            $query->where('materi_id', $request->materi_id);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(KerjakanLatihanRequest $request)
    {
        $user = $request->user();

        if ($user->role !== 'siswa' || !$user->siswa) {
            return response()->json([
                'message' => 'Akses ditolak. Hanya siswa yang dapat mengerjakan latihan.',
            ], 403);
        }

        $siswa = $user->siswa;
        $validated = $request->validated();

        $daftarSoal = LatihanSoal::with('pilihanJawaban')
            ->where('materi_id', $validated['materi_id'])
            ->get()
            ->keyBy('id');

        if ($daftarSoal->isEmpty()) {
            return response()->json([
                'message' => 'Materi ini belum memiliki latihan soal.',
            ], 422);
        }

        $jumlahBenar = 0;
        $totalPoin = 0;
        $maksimalPoin = $daftarSoal->sum('poin');
        $detailJawaban = [];

        foreach ($validated['jawaban'] as $item) {
            $soal = $daftarSoal->get($item['latihan_soal_id']);
            if (!$soal) {
                return response()->json([
                    'message' => 'Soal tidak sesuai dengan materi yang dipilih.',
                ], 422);
            }

            $pilihan = $soal->pilihanJawaban->firstWhere('id', $item['pilihan_jawaban_id']);
            if (!$pilihan) {
                return response()->json([
                    'message' => 'Pilihan jawaban tidak sesuai dengan soal.',
                ], 422);
            }

            $benar = (bool) $pilihan->is_benar;
            $poinDidapat = $benar ? $soal->poin : 0;

            if ($benar) {
                $jumlahBenar++;
                $totalPoin += $poinDidapat;
            }

            $detailJawaban[] = [
                'latihan_soal_id' => $soal->id,
                'pilihan_jawaban_id' => $pilihan->id,
                'is_benar' => $benar,
                'poin_didapat' => $poinDidapat,
            ];
        }

        $nilai = $maksimalPoin > 0 ? (int) round(($totalPoin / $maksimalPoin) * 100) : 0;

        $hasil = DB::transaction(function () use ($siswa, $validated, $daftarSoal, $jumlahBenar, $totalPoin, $maksimalPoin, $nilai, $detailJawaban) {
            $hasilLatihan = HasilLatihan::create([
                'siswa_id' => $siswa->id,
                'materi_id' => $validated['materi_id'],
                'jumlah_soal' => $daftarSoal->count(),
                'jumlah_benar' => $jumlahBenar,
                'total_poin' => $totalPoin,
                'maksimal_poin' => $maksimalPoin,
                'nilai' => $nilai,
            ]);

            foreach ($detailJawaban as $detail) {
                $hasilLatihan->jawabanSiswa()->create($detail);
            }

            return $hasilLatihan;
        });

        return response()->json([
            'message' => 'Latihan soal berhasil dikerjakan.',
            'data' => $hasil->load([
                'materi:id,modul_id,judul,level',
                'jawabanSiswa.latihanSoal:id,pertanyaan,poin',
                'jawabanSiswa.pilihanJawaban:id,teks_pilihan,is_benar',
            ]),
        ], 201);
    }

    public function show(Request $request, HasilLatihan $hasilLatihan)
    {
        $user = $request->user();

        if ($user->role === 'siswa' && $hasilLatihan->siswa_id !== $user->siswa?->id) {
            return response()->json(['message' => 'Anda tidak berhak melihat hasil latihan ini.'], 403);
        }

        if ($user->role === 'orang_tua') {
            $anakIds = $user->orangTua ? $user->orangTua->siswa()->pluck('id') : collect();
            if (!$anakIds->contains($hasilLatihan->siswa_id)) {
                return response()->json(['message' => 'Anda tidak berhak melihat hasil latihan ini.'], 403);
            }
        }

        return response()->json([
            'data' => $hasilLatihan->load([
                'siswa:id,nis,nama_lengkap',
                'materi:id,modul_id,judul,level',
                'jawabanSiswa.latihanSoal:id,pertanyaan,poin',
                'jawabanSiswa.pilihanJawaban:id,teks_pilihan,is_benar',
            ]),
        ]);
    }
}
