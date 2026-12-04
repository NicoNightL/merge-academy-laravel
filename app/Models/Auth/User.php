<?php

namespace App\Models\Auth;

use App\Models\Commerce\Order;
use App\Models\Commerce\Payment;
use App\Models\Gamification\Achievement;
use App\Models\Gamification\UserAchievement;
use App\Models\Gamification\UserActivityDay;
use App\Models\Gamification\UserSectionStat;
use App\Models\Gamification\XpEvent;
use App\Models\Learning\Comment;
use App\Models\Learning\Enrollment;
use App\Models\Learning\LessonProgress;
use App\Models\Learning\Submission;
use App\Models\Service\Certificate;
use App\Models\Service\SocialAccount;
use App\Models\Service\UserPreference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Orchid\Screen\AsSource;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use AsSource, HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $guard = 'web';

    public function getGuardName(): string
    {
        return 'web';
    }

    /**
     * Get the user presenter.
     *
     * @return \App\Orchid\Presenters\UserPresenter
     */
    public function presenter(): \App\Orchid\Presenters\UserPresenter
    {
        return new \App\Orchid\Presenters\UserPresenter($this);
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_type',
        'avatar_value',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function socialAccounts()
    {
        return $this->hasMany(SocialAccount::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function activeEnrollments()
    {
        return $this->hasMany(Enrollment::class)->where('status', 'active');
    }

    public function lessonProgress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function xpEvents()
    {
        return $this->hasMany(XpEvent::class);
    }

    public function sectionStats()
    {
        return $this->hasMany(UserSectionStat::class);
    }

    public function activityDays()
    {
        return $this->hasMany(UserActivityDay::class);
    }

    public function achievements()
    {
        return $this->belongsToMany(Achievement::class, 'user_achievements')
            ->withPivot('unlocked_at', 'progress')
            ->withTimestamps();
    }

    public function userAchievements()
    {
        return $this->hasMany(UserAchievement::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function preferences()
    {
        return $this->hasOne(UserPreference::class);
    }

    // Accessors
    public function getTotalXpAttribute(): int
    {
        return $this->sectionStats->sum('total_xp');
    }

    public function getCurrentStreakAttribute(): int
    {
        return $this->sectionStats->max('streak_days') ?? 0;
    }

    // Scopes
    public function scopeWithStats($query)
    {
        return $query->with(['sectionStats', 'activityDays']);
    }

    // Accessors
    public function getRoleNameAttribute(): ?string
    {
        $roles = $this->getRoleNames();
        if ($roles->isEmpty()) {
            return null;
        }

        // Priority order for role display
        $priority = ['super-admin', 'admin', 'instructor', 'moderator', 'student'];

        foreach ($priority as $role) {
            if ($roles->contains($role)) {
                return match ($role) {
                    'super-admin' => 'Супер-администратор',
                    'admin' => 'Администратор',
                    'instructor' => 'Преподаватель',
                    'moderator' => 'Модератор',
                    'student' => 'Студент',
                    default => $role,
                };
            }
        }

        return $roles->first();
    }

    

    
    // Avatar accessor
    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->avatar_type === 'image' && $this->avatar_value) {
            return asset('storage/uploads/avatars/' . $this->avatar_value);
        }
        
        if ($this->avatar_type === 'gravatar' && $this->email) {
            $email = strtolower(trim($this->email));
            $hash = md5($email);
            return 'https://www.gravatar.com/avatar/' . $hash . '?d=mp&s=200';
        }
        
        return null;
    }
    
    public function getAvatarInitialsAttribute(): string
    {
        $name = $this->name ?? $this->email ?? 'User';
        $parts = explode(' ', trim($name));
        if (count($parts) >= 2) {
            return strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
        }
        return strtoupper(mb_substr($parts[0], 0, 2));
    }

// Orchid Access methods (replacing UserAccess trait)

    /**
     * Check if user has a specific permission.
     * Uses Spatie's hasPermissionTo.
     */
    public function hasAccess(string $permission, bool $cache = true): bool
    {
        return $this->hasPermissionTo($permission);
    }

    /**
     * Check if user has any of the given permissions.
     * Uses Spatie's hasAnyPermission.
     */
    public function hasAnyAccess($permissions, bool $cache = true): bool
    {
        if (empty($permissions)) {
            return true;
        }

        return $this->hasAnyPermission($permissions);
    }

    /**
     * Check if user has a specific role.
     * Uses Spatie's hasRole.
     */
    public function inRole($role): bool
    {
        return $this->hasRole($role);
    }
}
