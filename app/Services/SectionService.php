<?php

namespace App\Services;

use App\Models\Catalog\Section;
use Illuminate\Http\Request;

class SectionService
{
    public function getAll(?Request $request = null)
    {
        $query = Section::query()->withCount('tracks');

        if ($request && $request->boolean('active')) {
            $query->where('is_active', true);
        }

        return $query->orderBy('sort_order')->get();
    }

    public function getPaginated(?Request $request = null, int $perPage = 15)
    {
        $query = Section::query()->withCount('tracks');

        if ($request && $request->boolean('active')) {
            $query->where('is_active', true);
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

    public function findBySlug(string $slug): ?Section
    {
        return Section::where('slug', $slug)->with('tracks')->first();
    }

    public function create(array $data): Section
    {
        return Section::create($data);
    }

    public function update(Section $section, array $data): Section
    {
        $section->update($data);

        return $section->fresh();
    }

    public function delete(Section $section): void
    {
        $section->delete();
    }

    public function reorder(array $sections): void
    {
        foreach ($sections as $sectionData) {
            Section::where('id', $sectionData['id'])
                ->update(['sort_order' => $sectionData['sort_order']]);
        }
    }

    public function getActiveSections(): array
    {
        return Section::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'title', 'slug', 'icon', 'color'])
            ->toArray();
    }
}
