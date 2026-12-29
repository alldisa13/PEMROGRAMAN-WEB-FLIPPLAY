<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Cek role pengguna yang sudah terautentikasi.
     *
     * role:creator       -> hanya creator
     * role:creator,user  -> salah satu dari keduanya
     *
     * Middleware ini WAJIB dijalankan setelah auth:api, karena
     * pengguna harus dikenali dulu sebelum role-nya bisa diperiksa.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth('api')->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return $next($request);
    }
}
