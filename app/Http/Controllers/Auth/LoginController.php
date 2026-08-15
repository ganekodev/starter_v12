<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Tentukan halaman tujuan setelah user berhasil login.
     * RouteServiceProvider::HOME sudah dihapus di Laravel 12.
     *
     * @var string
     */
    protected string $redirectTo = '/home'; // Ubah sesuai halaman dashboard Anda

    /**
     * Tentukan key login utama (email).
     */
    public function username(): string
    {
        return 'email';
    }

    /**
     * Logika custom login dengan pengecekan status 'active'.
     */
    public function login(Request $request): Response
    {
        $this->validateLogin($request);

        // Proteksi Throttling (pembatasan percobaan login salah)
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $credentials = $this->credentials($request);

        // 1. Validasi kecocokan email dan password
        if ($this->guard()->validate($credentials)) {
            
            // 2. Cari data user berdasarkan email
            $user = User::where('email', $request->email)->first();

            // 3. Pastikan akun berstatus 'active' sebelum login
            if ($user && $user->status === 'active' && $this->attemptLogin($request)) {
                return $this->sendLoginResponse($request);
            }

            // Jika password benar tetapi status akun tidak aktif
            $this->incrementLoginAttempts($request);
            
            return redirect()->back()
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    'active' => 'Your account has been deactivated. Please contact administrator.'
                ]);
        }

        // Jika email atau password salah
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }
}
