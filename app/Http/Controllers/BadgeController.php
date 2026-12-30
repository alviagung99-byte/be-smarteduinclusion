<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBadgeRequest;
use App\Http\Requests\UpdateBadgeRequest;
use App\Models\Badge;

class BadgeController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Badge::orderBy('syarat_nilai')->get(),
        ]);
    }

    public function store(StoreBadgeRequest $request)
    {
        $validated = $request->validated();

        $badge = Badge::create([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'ikon' => $validated['ikon'] ?? null,
            'syarat_jenis' => $validated['syarat_jenis'],
            'syarat_nilai' => $validated['syarat_nilai'],
            'poin_bonus' => $validated['poin_bonus'] ?? 0,
        ]);

        return response()->json([
            'message' => 'Badge berhasil ditambahkan.',
            'data' => $badge,
        ], 201);
    }

    public function show(Badge $badge)
    {
        return response()->json([
            'data' => $badge,
        ]);
    }

    public function update(UpdateBadgeRequest $request, Badge $badge)
    {
        $badge->update($request->validated());

        return response()->json([
            'message' => 'Badge berhasil diperbarui.',
            'data' => $badge->fresh(),
        ]);
    }

    public function destroy(Badge $badge)
    {
        $badge->delete();

        return response()->json([
            'message' => 'Badge berhasil dihapus.',
        ]);
    }
}
