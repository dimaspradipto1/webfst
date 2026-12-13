<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Checkrole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 1. Admin memiliki akses penuh ke seluruh rute admin
        if ($user->isAdmin()) {
            return $next($request);
        }

        // 2. Tentukan pola rute yang diizinkan berdasarkan multi-role
        $allowedPatterns = ['dashboard', 'user.my-profile', 'user.update-my-*', 'logout'];

        if ($user->hasExactRole('penulis')) {
            $allowedPatterns[] = 'news.*';
            $allowedPatterns[] = 'pengumuman.*';
            $allowedPatterns[] = 'agenda.*';
        }

        if ($user->hasExactRole('organisasi')) {
            $allowedPatterns[] = 'organisasi-mahasiswa.*';
        }

        if ($user->hasExactRole('laboran')) {
            $allowedPatterns[] = 'lab.*';
        }

        if ($user->bisaKelolaSaran()) {
            $allowedPatterns[] = 'saran.*';
        }

        // Akun khusus Saran (pemegang jabatan, Tata Usaha, pengelola prodi): beranda = Kotak Masuk Saran
        $hanyaSaran = $user->bisaKelolaSaran() && ! $user->hasExactRole('laboran') && ! $user->hasExactRole('penulis') && ! $user->hasExactRole('organisasi');
        if ($hanyaSaran && $request->routeIs('dashboard')) {
            return redirect()->route('saran.index');
        }

        $isAllowed = false;
        foreach ($allowedPatterns as $pattern) {
            if ($request->routeIs($pattern)) {
                $isAllowed = true;
                break;
            }
        }

        if (! $isAllowed) {
            if ($hanyaSaran) {
                return redirect()->route('saran.index')->with('error', 'Akses dibatasi. Akun Anda hanya memiliki izin untuk mengelola Saran & Masukan.');
            }
            if ($user->hasExactRole('laboran') && ! $user->hasExactRole('penulis') && ! $user->hasExactRole('organisasi')) {
                return redirect()->route('lab.index')->with('error', 'Akses dibatasi. Akun Anda hanya memiliki izin untuk mengelola Laboratorium.');
            }
            if ($user->hasExactRole('organisasi') && ! $user->hasExactRole('penulis')) {
                return redirect()->route('organisasi-mahasiswa.index')->with('error', 'Akses dibatasi. Akun Anda hanya memiliki izin untuk mengelola Organisasi Mahasiswa.');
            }
            if ($user->hasExactRole('penulis')) {
                return redirect()->route('news.index')->with('error', 'Akses dibatasi. Akun Anda hanya memiliki izin untuk mengelola Berita & Pengumuman.');
            }

            return redirect()->route('dashboard')->with('error', 'Akses dibatasi untuk akun Anda.');
        }

        return $next($request);
    }
}
