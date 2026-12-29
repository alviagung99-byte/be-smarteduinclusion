<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffTu
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'staff_tu') {
            return response()->json([
                'message' => 'Akses ditolak. Hanya Staff TU yang dapat mengelola akun pengguna.',
            ], 403);
        }

        return $next($request);
    }
}
