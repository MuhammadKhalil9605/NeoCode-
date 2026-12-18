<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.index', [
            'mode' => 'login',
        ]);
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        $request->session()->put('student_name', $request->user()->name);

        return redirect()->intended(route('missions.index'));
    }

    public function showRegister(): View
    {
        return view('auth.index', [
            'mode' => 'register',
        ]);
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $user = DB::transaction(fn (): User => User::create([
                'name' => $validated['name'],
                'npm' => $validated['npm'],
                'username' => $validated['username'],
                'password' => $validated['password'],
            ]));
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'username' => 'Username atau NPM tersebut sudah terdaftar.',
            ]);
        }

        event(new Registered($user));

        return redirect()
            ->route('login')
            ->withInput(['username' => $user->username])
            ->with('status', 'Pendaftaran berhasil. Silakan masuk menggunakan username dan kata sandi Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda telah keluar dari akun.');
    }
}
