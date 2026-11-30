<?php

namespace App\Services;

use App\Models\Auth\User;
use App\Models\Catalog\Module;
use App\Models\Catalog\Track;
use App\Models\Learning\Enrollment;
use App\Models\Learning\Lesson;
use App\Models\Learning\LessonProgress;
use Illuminate\Support\Carbon;

class EnrollmentService
{
    public function enroll(User $user, Track $track, ?Carbon $expiresAt = null): Enrollment
    {
        // Check if already enrolled
        $existing = Enrollment::where('user_id', $user->id)
            ->where('track_id', $track->id)
            ->first();

        if ($existing) {
            if ($existing->status === 'cancelled') {
                $existing->update([
                    'status' => 'active',
                    'started_at' => now(),
                    'expires_at' => $expiresAt,
                ]);

                return $existing->fresh();
            }

            return $existing;
        }

        $totalLessons = Module::where('track_id', $track->id)
            ->with('lessons')
            ->get()
            ->flatMap->lessons
            ->count();

        return Enrollment::create([
            'user_id' => $user->id,
            'track_id' => $track->id,
            'status' => 'active',
            'progress' => 0,
            'completed_lessons' => 0,
            'total_lessons' => $totalLessons,
            'started_at' => now(),
            'expires_at' => $expiresAt,
        ]);
    }

    public function getProgress(Enrollment $enrollment): array
    {
        $completedLessons = LessonProgress::where('enrollment_id', $enrollment->id)
            ->where('status', 'completed')
            ->count();

        $progress = $enrollment->total_lessons > 0
            ? round(($completedLessons / $enrollment->total_lessons) * 100, 2)
            : 0;

        return [
            'progress' => $progress,
            'completed_lessons' => $completedLessons,
            'total_lessons' => $enrollment->total_lessons,
        ];
    }

    public function updateProgress(Enrollment $enrollment): void
    {
        $progress = $this->getProgress($enrollment);

        $enrollment->update([
            'progress' => $progress['progress'],
            'completed_lessons' => $progress['completed_lessons'],
        ]);

        // Check if track is completed
        if ($progress['completed_lessons'] >= $enrollment->total_lessons && $enrollment->status === 'active') {
            $enrollment->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            // Trigger certificate generation
            app(CertificateService::class)->generateForEnrollment($enrollment);
        }
    }

    public function completeLesson(User $user, Lesson $lesson, Enrollment $enrollment): LessonProgress
    {
        $progress = LessonProgress::firstOrCreate(
            ['enrollment_id' => $enrollment->id, 'lesson_id' => $lesson->id],
            [
                'user_id' => $user->id,
                'status' => 'completed',
                'completed_at' => now(),
            ]
        );

        if ($progress->status !== 'completed') {
            $progress->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
        }

        $this->updateProgress($enrollment);

        return $progress;
    }

    public function startLesson(User $user, Lesson $lesson, Enrollment $enrollment): LessonProgress
    {
        return LessonProgress::firstOrCreate(
            ['enrollment_id' => $enrollment->id, 'lesson_id' => $lesson->id],
            [
                'user_id' => $user->id,
                'status' => 'in_progress',
                'started_at' => now(),
            ]
        );
    }

    public function getNextLesson(Enrollment $enrollment): ?Lesson
    {
        $completedLessonIds = LessonProgress::where('enrollment_id', $enrollment->id)
            ->where('status', 'completed')
            ->pluck('lesson_id');

        return Lesson::whereHas('module', fn ($q) => $q->where('track_id', $enrollment->track_id))
            ->where('status', 'published')
            ->whereNotIn('id', $completedLessonIds)
            ->orderBy('sort_order')
            ->first();
    }

    public function cancelEnrollment(Enrollment $enrollment): void
    {
        $enrollment->update(['status' => 'cancelled']);
    }

    public function expireEnrollments(): int
    {
        return Enrollment::where('status', 'active')
            ->where('expires_at', '<', now())
            ->update(['status' => 'expired']);
    }

    public function getUserEnrollments(User $user, ?string $status = null)
    {
        $query = Enrollment::where('user_id', $user->id)
            ->with('track.section')
            ->latest();

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get();
    }

    public function isEnrolled(User $user, Track $track): bool
    {
        return Enrollment::where('user_id', $user->id)
            ->where('track_id', $track->id)
            ->where('status', 'active')
            ->exists();
    }

    public function getEnrollmentStats(User $user): array
    {
        $enrollments = Enrollment::where('user_id', $user->id)->get();

        return [
            'total' => $enrollments->count(),
            'active' => $enrollments->where('status', 'active')->count(),
            'completed' => $enrollments->where('status', 'completed')->count(),
            'expired' => $enrollments->where('status', 'expired')->count(),
            'cancelled' => $enrollments->where('status', 'cancelled')->count(),
        ];
    }
}
