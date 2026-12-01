<?php

use App\Http\Controllers\Web\AuthController;
use App\Models\Gamification\UserAchievement;
use App\Models\Gamification\XpEvent;
use App\Models\Learning\Enrollment;
use App\Models\Learning\LessonProgress;
use Illuminate\Support\Facades\Route;

// Orchid Platform routes (includes auth)
if (config('platform.auth', true)) {
    Route::middleware(['web'])->group(function () {
        require base_path('vendor/orchid/platform/routes/auth.php');
    });
}

// Platform (Orchid Admin Panel)
Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    require __DIR__.'/platform.php';
});

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Password reset
    Route::get('/password/reset', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/password/email', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [AuthController::class, 'reset'])->name('password.update');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $tracks = Enrollment::with('track.section')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->get()
            ->pluck('track')
            ->unique('id');

        $stats = [
            'tracks' => $tracks->count(),
            'lessons_completed' => LessonProgress::whereHas('enrollment', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('status', 'completed')->count(),
            'xp' => XpEvent::where('user_id', $user->id)->sum('xp_amount'),
            'achievements' => UserAchievement::where('user_id', $user->id)->count(),
        ];

        return view('dashboard', compact('tracks', 'stats'));
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
