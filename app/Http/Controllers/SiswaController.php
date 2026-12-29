<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index()
    {
        $data = Siswa::with(['user:id,name,email,role', 'orangTua:id,nama_lengkap,no_telepon', 'dataKelas:id,nama_kelas,tingkat,tahun_ajaran'])->get();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function store(StoreSiswaRequest $request)
    {
        $validated = $request->validated();

        $siswa = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'role' => 'siswa',
                'password' => $validated['password'],
            ]);

            return Siswa::create([
                'user_id' => $user->id,
                'orang_tua_id' => $validated['orang_tua_id'] ?? null,
                'kelas_id' => $validated['kelas_id'] ?? null,
                'nis' => $validated['nis'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'level' => $validated['level'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'Data siswa berhasil ditambahkan.',
            'data' => $siswa->load(['user:id,name,email,role', 'orangTua:id,nama_lengkap,no_telepon', 'dataKelas:id,nama_kelas,tingkat,tahun_ajaran']),
        ], 201);
    }

    public function show(Siswa $siswa)
    {
        return response()->json([
            'data' => $siswa->load(['user:id,name,email,role', 'orangTua:id,nama_lengkap,no_telepon', 'dataKelas:id,nama_kelas,tingkat,tahun_ajaran']),
        ]);
    }

    public function update(UpdateSiswaRequest $request, Siswa $siswa)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $siswa) {
            $userData = [];
            if (isset($validated['nama_lengkap'])) {
                $userData['name'] = $validated['nama_lengkap'];
            }
            if (isset($validated['email'])) {
                $userData['email'] = $validated['email'];
            }
            if (!empty($validated['password'])) {
                $userData['password'] = $validated['password'];
            }
            if (!empty($userData)) {
                $siswa->user->update($userData);
            }

            $siswa->update([
                'orang_tua_id' => array_key_exists('orang_tua_id', $validated) ? $validated['orang_tua_id'] : $siswa->orang_tua_id,
                'kelas_id' => array_key_exists('kelas_id', $validated) ? $validated['kelas_id'] : $siswa->kelas_id,
                'nis' => $validated['nis'] ?? $siswa->nis,
                'nama_lengkap' => $validated['nama_lengkap'] ?? $siswa->nama_lengkap,
                'level' => array_key_exists('level', $validated) ? $validated['level'] : $siswa->level,
                'tanggal_lahir' => array_key_exists('tanggal_lahir', $validated) ? $validated['tanggal_lahir'] : $siswa->tanggal_lahir,
                'jenis_kelamin' => array_key_exists('jenis_kelamin', $validated) ? $validated['jenis_kelamin'] : $siswa->jenis_kelamin,
                'alamat' => array_key_exists('alamat', $validated) ? $validated['alamat'] : $siswa->alamat,
            ]);
        });

        return response()->json([
            'message' => 'Data siswa berhasil diperbarui.',
            'data' => $siswa->fresh()->load(['user:id,name,email,role', 'orangTua:id,nama_lengkap,no_telepon', 'dataKelas:id,nama_kelas,tingkat,tahun_ajaran']),
        ]);
    }

    public function updateLevel(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'level' => ['present', 'nullable', 'in:dasar,menengah,lanjut'],
        ]);

        $siswa->update(['level' => $validated['level']]);

        return response()->json([
            'message' => 'Level siswa berhasil diperbarui.',
            'data' => $siswa->fresh()->load(['user:id,name,email,role', 'orangTua:id,nama_lengkap,no_telepon']),
        ]);
    }

    public function destroy(Siswa $siswa)
    {
        // Menghapus user akan otomatis menghapus data siswa (cascade on delete)
        $siswa->user()->delete();

        return response()->json([
            'message' => 'Data siswa berhasil dihapus.',
        ]);
    }
}
