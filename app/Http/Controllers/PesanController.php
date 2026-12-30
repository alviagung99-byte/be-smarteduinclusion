<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePesanRequest;
use App\Models\DetailPesan;
use App\Models\Pesan;
use App\Models\User;
use Illuminate\Http\Request;

class PesanController extends Controller
{
    /**
     * Daftar kontak yang bisa dihubungi (Guru <-> Orang Tua).
     */
    public function kontak(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['orang_tua', 'guru'])) {
            return response()->json([
                'message' => 'Fitur pesan hanya untuk Orang Tua dan Guru.',
            ], 403);
        }

        $targetRole = $user->role === 'orang_tua' ? 'guru' : 'orang_tua';

        $kontak = User::where('role', $targetRole)
            ->select('id', 'name', 'email', 'role')
            ->orderBy('name')
            ->get();

        return response()->json([
            'data' => $kontak,
        ]);
    }

    /**
     * Daftar ruang chat (inbox) milik user yang sedang login.
     * Menampilkan pesan terakhir dan jumlah pesan yang belum dibaca.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['orang_tua', 'guru'])) {
            return response()->json([
                'message' => 'Fitur pesan hanya untuk Orang Tua dan Guru.',
            ], 403);
        }

        $daftarPesan = Pesan::with([
            'orangTuaUser:id,name,role',
            'guruUser:id,name,role',
            'siswa:id,nama_lengkap,kelas',
            'pesanTerakhir.pengirim:id,name,role',
        ])
            ->withCount([
                'detailPesan as belum_dibaca_count' => function ($q) use ($user) {
                    $q->where('pengirim_id', '!=', $user->id)
                        ->where('sudah_dibaca', false);
                },
            ])
            ->where(function ($q) use ($user) {
                $q->where('orang_tua_user_id', $user->id)
                    ->orWhere('guru_user_id', $user->id);
            })
            ->latest('updated_at')
            ->get();

        return response()->json([
            'data' => $daftarPesan,
        ]);
    }

    /**
     * Mengirim pesan baru.
     * Jika ruang chat belum ada, otomatis dibuatkan terlebih dahulu.
     */
    public function store(StorePesanRequest $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['orang_tua', 'guru'])) {
            return response()->json([
                'message' => 'Hanya Orang Tua dan Guru yang dapat mengirim pesan.',
            ], 403);
        }

        $validated = $request->validated();
        $penerima = User::find($validated['penerima_id']);

        $roleTujuan = $user->role === 'orang_tua' ? 'guru' : 'orang_tua';
        if ($penerima->role !== $roleTujuan) {
            return response()->json([
                'message' => "Pesan hanya dapat dikirim ke {$roleTujuan}.",
            ], 422);
        }

        $orangTuaUserId = $user->role === 'orang_tua' ? $user->id : $penerima->id;
        $guruUserId = $user->role === 'guru' ? $user->id : $penerima->id;

        $pesan = Pesan::firstOrCreate(
            [
                'orang_tua_user_id' => $orangTuaUserId,
                'guru_user_id' => $guruUserId,
            ],
            [
                'siswa_id' => $validated['siswa_id'] ?? null,
            ]
        );

        if ($request->filled('siswa_id') && $pesan->siswa_id !== (int) $validated['siswa_id']) {
            $pesan->update(['siswa_id' => $validated['siswa_id']]);
        }

        $detail = $pesan->detailPesan()->create([
            'pengirim_id' => $user->id,
            'isi_pesan' => $validated['isi_pesan'],
            'sudah_dibaca' => false,
        ]);

        return response()->json([
            'message' => 'Pesan berhasil dikirim.',
            'data' => $detail->load('pengirim:id,name,role'),
        ], 201);
    }

    /**
     * Membuka isi ruang chat dan menandai semua pesan dari lawan bicara sebagai sudah dibaca.
     */
    public function show(Request $request, Pesan $pesan)
    {
        $user = $request->user();

        if ($pesan->orang_tua_user_id !== $user->id && $pesan->guru_user_id !== $user->id) {
            return response()->json([
                'message' => 'Anda tidak berhak membuka percakapan ini.',
            ], 403);
        }

        // Tandai semua pesan dari lawan bicara sebagai sudah dibaca
        $pesan->detailPesan()
            ->where('pengirim_id', '!=', $user->id)
            ->where('sudah_dibaca', false)
            ->update(['sudah_dibaca' => true]);

        $pesan->load([
            'orangTuaUser:id,name,role',
            'guruUser:id,name,role',
            'siswa:id,nama_lengkap,kelas',
            'detailPesan' => fn ($q) => $q->with('pengirim:id,name,role')->orderBy('id', 'asc'),
        ]);

        return response()->json([
            'data' => $pesan,
        ]);
    }

    /**
     * Menghapus satu isi pesan (hanya pengirim yang bisa menghapus pesannya sendiri).
     */
    public function destroy(Request $request, DetailPesan $detailPesan)
    {
        $user = $request->user();

        if ($detailPesan->pengirim_id !== $user->id) {
            return response()->json([
                'message' => 'Anda hanya dapat menghapus pesan yang Anda kirim.',
            ], 403);
        }

        $detailPesan->delete();

        return response()->json([
            'message' => 'Pesan berhasil dihapus.',
        ]);
    }
}
