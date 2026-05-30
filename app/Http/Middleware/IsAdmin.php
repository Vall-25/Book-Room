<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login DAN memiliki role 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Izinkan masuk
        }

        // Jika bukan admin, tendang balik ke halaman home customer dengan pesan eror
        return redirect('/home')->with('error', 'Anda tidak memiliki akses Admin!');
    }
}