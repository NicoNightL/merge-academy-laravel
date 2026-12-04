<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\SettingsController;
use App\Models\Catalog\Track;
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
})->name('home');

// Authorization page
Route::get('/authorization', function () {
    return view('auth.authorization', [
        'title' => 'Вход / Регистрация',
        'subtitle' => 'Войдите или зарегистрируйтесь',
        'formRoute' => request()->get('tab') === 'register' ? 'register' : 'login',
    ]);
})->name('authorization');

// Newsletter subscription
Route::post('/newsletter/subscribe', function () {
    // Newsletter subscription logic here
    return response()->json(['message' => 'Спасибо за подписку!']);
})->name('newsletter.subscribe');

// Public routes
Route::get('/courses', function () {
    $courses = Track::with('section')->where('is_published', true)->paginate(12);

    return view('courses.list', compact('courses'));
})->name('courses.list');

Route::get('/courses/{course}', function (Track $course) {
    return view('courses.detail', compact('course'));
})->name('courses.detail');

Route::get('/tasks', function () {
    return view('tasks.index');
})->name('tasks.index');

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
        
        // Tracks where user is enrolled (student)
        $enrolledTracks = Enrollment::with('track.section')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->get()
            ->pluck('track')
            ->unique('id');

        // Tracks where user is creator - with counts
        $createdTracks = Track::with('section')
            ->withCount(['enrollments', 'modules'])
            ->where('creator_id', $user->id)
            ->get();

        $stats = [
            'tracks' => $enrolledTracks->count(),
            'lessons_completed' => LessonProgress::whereHas('enrollment', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('status', 'completed')->count(),
            'xp' => XpEvent::where('user_id', $user->id)->sum('xp_amount'),
            'achievements' => UserAchievement::where('user_id', $user->id)->count(),
            'created_tracks' => $createdTracks->count(),
            'published_tracks' => $createdTracks->where('is_published', true)->count(),
            'draft_tracks' => $createdTracks->where('is_published', false)->count(),
            'total_students' => $createdTracks->sum('enrollments_count') ?? 0,
        ];

        // Get active role from query parameter or default based on user's roles
        $validRoles = ['student', 'creator', 'instructor', 'moderator', 'admin'];
        $activeRole = request()->get('role');
        
        if (!$activeRole || !in_array($activeRole, $validRoles)) {
            // Default to first available role based on user's roles
            $userRoles = $user->getRoleNames()->toArray();
            $rolePriority = ['creator', 'instructor', 'moderator', 'admin', 'student'];
            
            $activeRole = 'student'; // fallback
            foreach ($rolePriority as $role) {
                if (in_array($role, $userRoles) && in_array($role, $validRoles)) {
                    $activeRole = $role;
                    break;
                }
            }
        }

        return view('dashboard', compact('enrolledTracks', 'createdTracks', 'stats', 'activeRole'));
    })->name('dashboard');

    // Settings routes
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::get('/settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::get('/settings/account', [SettingsController::class, 'account'])->name('settings.account');
    Route::put('/settings/account', [SettingsController::class, 'updateAccount'])->name('settings.account.update');
    Route::get('/settings/notifications', [SettingsController::class, 'notifications'])->name('settings.notifications');
    Route::put('/settings/notifications', [SettingsController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::get('/settings/appearance', [SettingsController::class, 'appearance'])->name('settings.appearance');
    Route::put('/settings/appearance', [SettingsController::class, 'updateAppearance'])->name('settings.appearance.update');
    Route::get('/settings/security', [SettingsController::class, 'security'])->name('settings.security');
    Route::put('/settings/security', [SettingsController::class, 'updateSecurity'])->name('settings.security.update');
    Route::delete('/settings/account', [SettingsController::class, 'deleteAccount'])->name('settings.account.delete');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
