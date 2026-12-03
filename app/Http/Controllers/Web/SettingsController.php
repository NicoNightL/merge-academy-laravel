<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

use App\Models\Auth\User;
use App\Models\Service\UserPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display settings overview page.
     */
    public function index()
    {
        return view('settings.index');
    }

    /**
     * Display profile settings.
     */
    public function profile()
    {
        $user = Auth::user();
        $preferences = $user->preferences()->firstOrCreate([]);
        
        return view('settings.profile', compact('user', 'preferences'));
    }

    /**
     * Update profile settings.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if ($request->has('bio')) {
            $preferences = $user->preferences()->firstOrCreate([]);
            $preferences->bio = $validated['bio'];
            $preferences->save();
        }

        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar_type === 'image' && $user->avatar_value) {
                Storage::disk('public')->delete('uploads/avatars/' . $user->avatar_value);
            }
            
            $file = $request->file('avatar');
            $filename = 'avatar_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/avatars', $filename, 'public');
            
            $user->avatar_type = 'image';
            $user->avatar_value = $filename;
        }

        $user->save();

        return redirect()->route('settings.profile')
            ->with('success', 'Профиль успешно обновлён');
    }

    /**
     * Display account settings.
     */
    public function account()
    {
        $user = Auth::user();
        
        return view('settings.account', compact('user'));
    }

    /**
     * Update account settings.
     */
    public function updateAccount(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'username' => 'nullable|string|max:50|unique:users,username,' . $user->id . '|alpha_dash',
            'language' => 'nullable|string|in:ru,en',
            'timezone' => 'nullable|string|max:50',
        ]);

        $preferences = $user->preferences()->firstOrCreate([]);
        
        if ($request->has('username')) {
            $user->username = $validated['username'];
            $user->save();
        }
        
        $preferences->language = $validated['language'] ?? $preferences->language;
        $preferences->timezone = $validated['timezone'] ?? $preferences->timezone;
        $preferences->save();

        return redirect()->route('settings.account')
            ->with('success', 'Настройки аккаунта обновлены');
    }

    /**
     * Display notification settings.
     */
    public function notifications()
    {
        $user = Auth::user();
        $preferences = $user->preferences()->firstOrCreate([]);
        
        return view('settings.notifications', compact('user', 'preferences'));
    }

    /**
     * Update notification settings.
     */
    public function updateNotifications(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'email_newsletter' => 'boolean',
            'email_course_updates' => 'boolean',
            'email_achievements' => 'boolean',
            'email_mentions' => 'boolean',
            'email_comments' => 'boolean',
            'push_newsletter' => 'boolean',
            'push_course_updates' => 'boolean',
            'push_achievements' => 'boolean',
            'push_mentions' => 'boolean',
            'push_comments' => 'boolean',
            'digest_frequency' => 'nullable|string|in:daily,weekly,never',
        ]);

        $preferences = $user->preferences()->firstOrCreate([]);
        $preferences->notification_preferences = $validated;
        $preferences->save();

        return redirect()->route('settings.notifications')
            ->with('success', 'Настройки уведомлений обновлены');
    }

    /**
     * Display appearance settings.
     */
    public function appearance()
    {
        $user = Auth::user();
        $preferences = $user->preferences()->firstOrCreate([]);
        
        return view('settings.appearance', compact('user', 'preferences'));
    }

    /**
     * Update appearance settings.
     */
    public function updateAppearance(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'theme' => 'nullable|string|in:light,dark,system',
            'compact_mode' => 'boolean',
            'animations' => 'boolean',
        ]);

        $preferences = $user->preferences()->firstOrCreate([]);
        $preferences->theme = $validated['theme'] ?? $preferences->theme;
        $preferences->compact_mode = $validated['compact_mode'] ?? $preferences->compact_mode;
        $preferences->animations = $validated['animations'] ?? $preferences->animations;
        $preferences->save();

        return redirect()->route('settings.appearance')
            ->with('success', 'Настройки внешнего вида обновлены');
    }

    /**
     * Display security settings.
     */
    public function security()
    {
        $user = Auth::user();
        
        return view('settings.security', compact('user'));
    }

    /**
     * Update security settings (password, 2FA, sessions).
     */
    public function updateSecurity(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'current_password' => 'required_with:password|current_password',
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'two_factor_enabled' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
            $user->save();
            
            // Revoke other sessions
            Auth::logoutOtherDevices($validated['current_password']);
        }

        if ($request->has('two_factor_enabled')) {
            // 2FA logic would go here
            $preferences = $user->preferences()->firstOrCreate([]);
            $preferences->two_factor_enabled = $validated['two_factor_enabled'];
            $preferences->save();
        }

        return redirect()->route('settings.security')
            ->with('success', 'Настройки безопасности обновлены');
    }

    /**
     * Delete account.
     */
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'password_confirmation' => 'required|current_password',
            'confirm_delete' => 'required|accepted',
        ]);

        // Delete avatar
        if ($user->avatar_type === 'image' && $user->avatar_value) {
            Storage::disk('public')->delete('uploads/avatars/' . $user->avatar_value);
        }

        // Logout and delete
        Auth::logout();
        $user->delete();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Ваш аккаунт был удалён. Надеемся увидеть вас снова!');
    }
}
