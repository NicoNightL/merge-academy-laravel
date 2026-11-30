<?php

namespace App\Services;

use App\Models\Auth\User;
use App\Models\Learning\Lesson;
use App\Models\Learning\LessonProgress;
use Illuminate\Http\Request;

class LessonService
{
    public function getAll(?Request $request = null)
    {
        $query = Lesson::query()->with('module.track');

        if ($request && $request->has('module_id')) {
            $query->where('module_id', $request->module_id);
        }

        if ($request && $request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request && $request->boolean('published')) {
            $query->where('status', 'published');
        }

        return $query->orderBy('sort_order')->get();
    }

    public function getPaginated(?Request $request = null, int $perPage = 15)
    {
        $query = Lesson::query()->with('module.track');

        if ($request && $request->has('module_id')) {
            $query->where('module_id', $request->module_id);
        }

        if ($request && $request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request && $request->boolean('published')) {
            $query->where('status', 'published');
        }

        if ($request && $request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('sort_order')->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Lesson
    {
        return Lesson::where('slug', $slug)
            ->with(['module.track', 'quizQuestions.options', 'codeTask.languages.judge0Language', 'codeTask.tests'])
            ->first();
    }

    public function create(array $data): Lesson
    {
        return Lesson::create($data);
    }

    public function update(Lesson $lesson, array $data): Lesson
    {
        $lesson->update($data);

        return $lesson->fresh();
    }

    public function delete(Lesson $lesson): void
    {
        $lesson->delete();
    }

    public function reorder(array $lessons): void
    {
        foreach ($lessons as $lessonData) {
            Lesson::where('id', $lessonData['id'])
                ->update(['sort_order' => $lessonData['sort_order']]);
        }
    }

    public function getUserProgress(User $user, Lesson $lesson): ?LessonProgress
    {
        $enrollment = $user->enrollments()
            ->where('track_id', $lesson->module->track_id)
            ->where('status', 'active')
            ->first();

        if (! $enrollment) {
            return null;
        }

        return LessonProgress::where('enrollment_id', $enrollment->id)
            ->where('lesson_id', $lesson->id)
            ->first();
    }

    public function canUserAccess(User $user, Lesson $lesson): bool
    {
        if (! $lesson->is_published) {
            return $user->can('lessons.view');
        }

        if ($lesson->is_free_preview) {
            return true;
        }

        $enrollment = $user->enrollments()
            ->where('track_id', $lesson->module->track_id)
            ->where('status', 'active')
            ->first();

        return $enrollment !== null || $user->can('lessons.view');
    }

    public function getNextLesson(Lesson $lesson): ?Lesson
    {
        return Lesson::where('module_id', $lesson->module_id)
            ->where('sort_order', '>', $lesson->sort_order)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->first();
    }

    public function getPreviousLesson(Lesson $lesson): ?Lesson
    {
        return Lesson::where('module_id', $lesson->module_id)
            ->where('sort_order', '<', $lesson->sort_order)
            ->where('status', 'published')
            ->orderByDesc('sort_order')
            ->first();
    }
}
