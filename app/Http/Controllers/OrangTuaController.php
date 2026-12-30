<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrangTuaRequest;
use App\Http\Requests\UpdateOrangTuaRequest;
use App\Models\OrangTua;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrangTuaController extends Controller
{
    public function index()
    {
        $data = OrangTua::with(['user:id,name,email,role', 'siswa:id,orang_tua_id,nis,nama_lengkap,kelas'])->get();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function store(StoreOrangTuaRequest $request)
    {
        $validated = $request->validated();

        $orangTua = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'role' => 'orang_tua',
                'password' => $validated['password'],
            ]);

            return OrangTua::create([
                'user_id' => $user->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'no_telepon' => $validated['no_telepon'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'pekerjaan' => $validated['pekerjaan'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'Data orang tua berhasil ditambahkan.',
            'data' => $orangTua->load('user:id,name,email,role'),
        ], 201);
    }

    public function show(OrangTua $orangTua)
    {
        return response()->json([
            'data' => $orangTua->load(['user:id,name,email,role', 'siswa:id,orang_tua_id,nis,nama_lengkap,kelas']),
        ]);
    }

    public function update(UpdateOrangTuaRequest $request, OrangTua $orangTua)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $orangTua) {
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
                $orangTua->user->update($userData);
            }

            $orangTua->update([
                'nama_lengkap' => $validated['nama_lengkap'] ?? $orangTua->nama_lengkap,
                'no_telepon' => array_key_exists('no_telepon', $validated) ? $validated['no_telepon'] : $orangTua->no_telepon,
                'alamat' => array_key_exists('alamat', $validated) ? $validated['alamat'] : $orangTua->alamat,
                'pekerjaan' => array_key_exists('pekerjaan', $validated) ? $validated['pekerjaan'] : $orangTua->pekerjaan,
            ]);
        });

        return response()->json([
            'message' => 'Data orang tua berhasil diperbarui.',
            'data' => $orangTua->fresh()->load('user:id,name,email,role'),
        ]);
    }

    public function destroy(OrangTua $orangTua)
    {
        // Menghapus user akan otomatis menghapus data orang_tua (cascade on delete)
        $orangTua->user()->delete();

        return response()->json([
            'message' => 'Data orang tua berhasil dihapus.',
        ]);
    }
}
