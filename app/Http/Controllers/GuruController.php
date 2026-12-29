<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuruRequest;
use App\Http\Requests\UpdateGuruRequest;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index()
    {
        $data = Guru::with('user:id,name,email,role')->get();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function store(StoreGuruRequest $request)
    {
        $validated = $request->validated();

        $guru = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'role' => 'guru',
                'password' => $validated['password'],
            ]);

            return Guru::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'] ?? null,
                'nama_lengkap' => $validated['nama_lengkap'],
                'no_telepon' => $validated['no_telepon'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'Data guru berhasil ditambahkan.',
            'data' => $guru->load('user:id,name,email,role'),
        ], 201);
    }

    public function show(Guru $guru)
    {
        return response()->json([
            'data' => $guru->load('user:id,name,email,role'),
        ]);
    }

    public function update(UpdateGuruRequest $request, Guru $guru)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $guru) {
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
                $guru->user->update($userData);
            }

            $guru->update([
                'nip' => array_key_exists('nip', $validated) ? $validated['nip'] : $guru->nip,
                'nama_lengkap' => $validated['nama_lengkap'] ?? $guru->nama_lengkap,
                'no_telepon' => array_key_exists('no_telepon', $validated) ? $validated['no_telepon'] : $guru->no_telepon,
                'alamat' => array_key_exists('alamat', $validated) ? $validated['alamat'] : $guru->alamat,
            ]);
        });

        return response()->json([
            'message' => 'Data guru berhasil diperbarui.',
            'data' => $guru->fresh()->load('user:id,name,email,role'),
        ]);
    }

    public function destroy(Guru $guru)
    {
        // Menghapus user akan otomatis menghapus data guru (cascade on delete)
        $guru->user()->delete();

        return response()->json([
            'message' => 'Data guru berhasil dihapus.',
        ]);
    }
}
