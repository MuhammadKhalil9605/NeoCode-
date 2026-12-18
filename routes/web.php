<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])
        ->middleware('throttle:auth-login')
        ->name('login.store');

    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])
        ->middleware('throttle:auth-register')
        ->name('register.store');
});

$missionOrder = ['misi-1', 'misi-2', 'misi-3'];

Route::middleware('auth')->group(function () use ($missionOrder) {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::get('/misi', function (Request $request) use ($missionOrder) {
        $completed = array_values(array_intersect($missionOrder, (array) session('completed_missions', [])));

        $unlocked = ['misi-1'];
        if (in_array('misi-1', $completed, true)) {
            $unlocked[] = 'misi-2';
        }
        if (in_array('misi-2', $completed, true)) {
            $unlocked[] = 'misi-3';
        }

        return view('missions.index', [
            'studentName' => $request->user()?->name ?? session('student_name', 'Mahasiswa'),
            'independenceScore' => (int) session('independence_score', 70),
            'completedMissions' => $completed,
            'unlockedMissions' => $unlocked,
        ]);
    })->name('missions.index');

    Route::get('/misi/{slug}', function (Request $request, string $slug) use ($missionOrder) {
        abort_unless(in_array($slug, $missionOrder, true), 404);

        $completed = array_values(array_intersect($missionOrder, (array) session('completed_missions', [])));
        $unlocked = ['misi-1'];
        if (in_array('misi-1', $completed, true)) {
            $unlocked[] = 'misi-2';
        }
        if (in_array('misi-2', $completed, true)) {
            $unlocked[] = 'misi-3';
        }

        if (! in_array($slug, $unlocked, true)) {
            $highestUnlocked = end($unlocked);

            return redirect()->route('missions.show', ['slug' => $highestUnlocked]);
        }

        return view('missions.show', [
            'activeSlug' => $slug,
            'studentName' => $request->user()?->name ?? session('student_name', 'Mahasiswa'),
            'completedMissions' => $completed,
            'unlockedMissions' => $unlocked,
            'independenceScore' => (int) session('independence_score', 65),
        ]);
    })->name('missions.show');

    Route::post('/misi/{slug}/selesai', function (Request $request, string $slug) use ($missionOrder) {
        abort_unless(in_array($slug, $missionOrder, true), 404);

        $completed = array_values(array_intersect($missionOrder, (array) session('completed_missions', [])));
        if (! in_array($slug, $completed, true)) {
            $completed[] = $slug;
        }

        $score = max(0, min(100, (int) $request->input('score', session('independence_score', 70))));

        $request->session()->put('completed_missions', $completed);
        $request->session()->put('independence_score', $score);

        $unlocked = ['misi-1'];
        if (in_array('misi-1', $completed, true)) {
            $unlocked[] = 'misi-2';
        }
        if (in_array('misi-2', $completed, true)) {
            $unlocked[] = 'misi-3';
        }

        return response()->json([
            'completed' => $completed,
            'unlocked' => $unlocked,
            'score' => $score,
        ]);
    })->name('missions.complete');
});
