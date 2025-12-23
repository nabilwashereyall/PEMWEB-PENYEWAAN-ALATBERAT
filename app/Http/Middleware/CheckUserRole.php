<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserRole
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login menggunakan Auth
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Ambil role dari user yang sedang login
        $role = Auth::user()->role; // assuming the user model has a 'role' field

        // Jika role adalah 'user', hanya bisa akses rute tertentu
        if ($role === 'user') {
            $allowedRoutes = [
                'customer-order.index',
                'customer-order.store',
                'home',
                'logout',
            ];

            $currentRouteName = $request->route()->getName();

            // Jika rute bukan yang diizinkan, redirect ke customer-order
            if (!in_array($currentRouteName, $allowedRoutes)) {
                return redirect('/customer-order')->with('error', 'Anda tidak memiliki akses ke halaman ini');
            }
        }

        return $next($request);
    }
}
