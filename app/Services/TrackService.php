<?php

namespace App\Services;

use App\Models\Catalog\Module;
use App\Models\Catalog\Track;
use App\Models\Learning\Lesson;
use Illuminate\Http\Request;

class TrackService
{
    public function getAll(?Request $request = null)
    {
        $query = Track::query()
            ->with(['section', 'modules.lessons'])
            ->where('status', 'published');

        if ($request && $request->has('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        if ($request && $request->boolean('free')) {
            $query->where('is_free', true);
        }

        if ($request && $request->has('kind')) {
            $query->where('kind', $request->kind);
        }

        return $query->orderBy('sort_order')->get();
    }

    public function getPaginated(?Request $request = null, int $perPage = 15)
    {
        $query = Track::query()
            ->with(['section', 'modules.lessons'])
            ->where('status', 'published');

        if ($request && $request->has('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        if ($request && $request->boolean('free')) {
            $query->where('is_free', true);
        }

        if ($request && $request->has('kind')) {
            $query->where('kind', $request->kind);
        }

        if ($request && $request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('sort_order')->paginate($perPage);
    }

    public function findBySlug(string $slug): ?Track
    {
        return Track::where('slug', $slug)
            ->with(['section', 'modules.lessons', 'instructor'])
            ->first();
    }

    public function create(array $data): Track
    {
        return Track::create($data);
    }

    public function update(Track $track, array $data): Track
    {
        $track->update($data);

        return $track->fresh();
    }

    public function publish(Track $track): Track
    {
        $track->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return $track->fresh();
    }

    public function archive(Track $track): Track
    {
        $track->update(['status' => 'archived']);

        return $track->fresh();
    }

    public function delete(Track $track): void
    {
        $track->delete();
    }

    public function reorder(array $tracks): void
    {
        foreach ($tracks as $trackData) {
            Track::where('id', $trackData['id'])
                ->update(['sort_order' => $trackData['sort_order']]);
        }
    }

    public function getTrackStats(Track $track): array
    {
        $totalLessons = Module::where('track_id', $track->id)
            ->with('lessons')
            ->get()
            ->flatMap->lessons
            ->count();

        $publishedLessons = Lesson::whereHas('module', fn ($q) => $q->where('track_id', $track->id))
            ->where('status', 'published')
            ->count();

        return [
            'total_modules' => $track->modules()->count(),
            'total_lessons' => $totalLessons,
            'published_lessons' => $publishedLessons,
            'estimated_hours' => $track->estimated_hours,
            'level' => $track->level,
            'is_free' => $track->is_free,
            'price' => $track->price,
        ];
    }

    public function canUserEnroll(User $user, Track $track): bool
    {
        if (! $track->is_published) {
            return false;
        }

        if ($track->is_free) {
            return true;
        }

        // Check if user has purchased
        return $user->orders()
            ->whereHas('items', fn ($q) => $q->where('purchasable_type', 'App\Models\Catalog\Track')
                ->where('purchasable_id', $track->id))
            ->where('status', 'paid')
            ->exists();
    }
}
