<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Pastikan hanya user dengan role "admin" yang bisa mengakses route tertentu.
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            // Autentikasi user berdasarkan token JWT
            $user = JWTAuth::parseToken()->authenticate();
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Token tidak valid atau tidak ditemukan.',
                'error' => $e->getMessage()
            ], 401);
        }

        // Cek apakah user adalah admin
        if ($user->role !== 'admin') {
            return response()->json([
                'message' => 'Akses ditolak. Hanya admin yang dapat melakukan tindakan ini.'
            ], 403);
        }

        // Lanjutkan request
        return $next($request);
    }
}
