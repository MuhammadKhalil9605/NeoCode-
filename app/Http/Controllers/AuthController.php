<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.index', [
            'mode' => 'login',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $email = trim((string) $request->input('email', ''));
        $fallbackName = $email !== ''
            ? Str::of(Str::before($email, '@'))->replace(['.', '_', '-'], ' ')->title()->toString()
            : 'Mahasiswa';

        $request->session()->put('student_name', $fallbackName);

        return redirect()->route('missions.index');
    }

    public function showRegister(): View
    {
        return view('auth.index', [
            'mode' => 'register',
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $name = trim((string) $request->input('name', ''));
        $request->session()->put('student_name', $name !== '' ? $name : 'Mahasiswa');

        return redirect()->route('missions.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('student_name');

        return redirect()->route('home');
    }
}
