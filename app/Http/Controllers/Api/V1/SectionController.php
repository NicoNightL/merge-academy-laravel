<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSectionRequest;
use App\Http\Requests\UpdateSectionRequest;
use App\Http\Resources\SectionCollection;
use App\Http\Resources\SectionResource;
use App\Models\Catalog\Section;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Section::query()->with('tracks');

        if ($request->boolean('active')) {
            $query->where('is_active', true);
        }

        $sections = $query->orderBy('sort_order')->paginate($request->get('per_page', 15));

        return new SectionCollection($sections);
    }

    public function store(StoreSectionRequest $request)
    {
        $section = Section::create($request->validated());

        return new SectionResource($section->load('tracks'));
    }

    public function show(Section $section)
    {
        return new SectionResource($section->load('tracks'));
    }

    public function update(UpdateSectionRequest $request, Section $section)
    {
        $section->update($request->validated());

        return new SectionResource($section->load('tracks'));
    }

    public function destroy(Section $section)
    {
        $section->delete();

        return response()->noContent();
    }

    public function reorder(Request $request)
    {
        $this->authorize('reorder', Section::class);

        $request->validate([
            'sections' => 'required|array',
            'sections.*.id' => 'required|exists:sections,id',
            'sections.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->sections as $sectionData) {
            Section::where('id', $sectionData['id'])->update(['sort_order' => $sectionData['sort_order']]);
        }

        return response()->json(['message' => 'Sections reordered successfully']);
    }
}
