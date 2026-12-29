<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuru
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'guru') {
            return response()->json([
                'message' => 'Akses ditolak. Hanya Guru yang dapat mengelola modul.',
            ], 403);
        }

        return $next($request);
    }
}
