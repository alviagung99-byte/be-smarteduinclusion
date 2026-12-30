<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStaffTuRequest;
use App\Http\Requests\UpdateStaffTuRequest;
use App\Models\StaffTu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffTuController extends Controller
{
    public function index()
    {
        $data = StaffTu::with('user:id,name,email,role')->get();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function store(StoreStaffTuRequest $request)
    {
        $validated = $request->validated();

        $staffTu = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'role' => 'staff_tu',
                'password' => $validated['password'],
            ]);

            return StaffTu::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'] ?? null,
                'nama_lengkap' => $validated['nama_lengkap'],
                'jabatan' => $validated['jabatan'] ?? null,
                'no_telepon' => $validated['no_telepon'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'Data staff TU berhasil ditambahkan.',
            'data' => $staffTu->load('user:id,name,email,role'),
        ], 201);
    }

    public function show(StaffTu $staffTu)
    {
        return response()->json([
            'data' => $staffTu->load('user:id,name,email,role'),
        ]);
    }

    public function update(UpdateStaffTuRequest $request, StaffTu $staffTu)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $staffTu) {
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
                $staffTu->user->update($userData);
            }

            $staffTu->update([
                'nip' => array_key_exists('nip', $validated) ? $validated['nip'] : $staffTu->nip,
                'nama_lengkap' => $validated['nama_lengkap'] ?? $staffTu->nama_lengkap,
                'jabatan' => array_key_exists('jabatan', $validated) ? $validated['jabatan'] : $staffTu->jabatan,
                'no_telepon' => array_key_exists('no_telepon', $validated) ? $validated['no_telepon'] : $staffTu->no_telepon,
                'alamat' => array_key_exists('alamat', $validated) ? $validated['alamat'] : $staffTu->alamat,
            ]);
        });

        return response()->json([
            'message' => 'Data staff TU berhasil diperbarui.',
            'data' => $staffTu->fresh()->load('user:id,name,email,role'),
        ]);
    }

    public function destroy(Request $request, StaffTu $staffTu)
    {
        if ($staffTu->user_id === $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri.',
            ], 403);
        }

        // Menghapus user akan otomatis menghapus data staff_tu (cascade on delete)
        $staffTu->user()->delete();

        return response()->json([
            'message' => 'Data staff TU berhasil dihapus.',
        ]);
    }
}
