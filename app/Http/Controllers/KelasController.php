<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKelasRequest;
use App\Http\Requests\UpdateKelasRequest;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::with('waliKelas:id,nip,nama_lengkap')
            ->withCount('siswa')
            ->orderBy('nama_kelas');

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(StoreKelasRequest $request)
    {
        $kelas = Kelas::create($request->validated());

        return response()->json([
            'message' => 'Data kelas berhasil ditambahkan.',
            'data' => $kelas->load('waliKelas:id,nip,nama_lengkap'),
        ], 201);
    }

    public function show(Kelas $kelas)
    {
        return response()->json([
            'data' => $kelas->load([
                'waliKelas:id,nip,nama_lengkap',
                'siswa:id,kelas_id,nis,nama_lengkap,kelas,level,jenis_kelamin',
            ]),
        ]);
    }

    public function update(UpdateKelasRequest $request, Kelas $kelas)
    {
        $validated = $request->validated();
        $kelas->update($validated);

        // Jika nama kelas berubah, ikut perbarui kolom teks kelas di tabel siswa
        if (isset($validated['nama_kelas'])) {
            $kelas->siswa()->update(['kelas' => $kelas->nama_kelas]);
        }

        return response()->json([
            'message' => 'Data kelas berhasil diperbarui.',
            'data' => $kelas->fresh()->load('waliKelas:id,nip,nama_lengkap'),
        ]);
    }

    public function destroy(Kelas $kelas)
    {
        // Kosongkan kolom teks kelas di siswa sebelum menghapus kelas
        $kelas->siswa()->update(['kelas' => null]);
        $kelas->delete();

        return response()->json([
            'message' => 'Data kelas berhasil dihapus.',
        ]);
    }

    public function tambahSiswa(Request $request, Kelas $kelas)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
        ]);

        $siswa = Siswa::find($validated['siswa_id']);
        $siswa->update([
            'kelas_id' => $kelas->id,
        ]);

        return response()->json([
            'message' => 'Siswa berhasil ditambahkan ke kelas.',
            'data' => $siswa->fresh()->load('dataKelas:id,nama_kelas,tingkat,tahun_ajaran'),
        ]);
    }

    public function hapusSiswa(Kelas $kelas, Siswa $siswa)
    {
        if ($siswa->kelas_id !== $kelas->id) {
            return response()->json([
                'message' => 'Siswa tidak berada di kelas ini.',
            ], 404);
        }

        $siswa->update([
            'kelas_id' => null,
        ]);

        return response()->json([
            'message' => 'Siswa berhasil dikeluarkan dari kelas.',
        ]);
    }
}
