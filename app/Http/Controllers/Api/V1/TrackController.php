<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrackRequest;
use App\Http\Requests\UpdateTrackRequest;
use App\Http\Resources\TrackCollection;
use App\Http\Resources\TrackResource;
use App\Models\Catalog\Track;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Track::query()
            ->with(['section', 'modules.lessons'])
            ->published();

        if ($request->has('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        if ($request->boolean('free')) {
            $query->where('is_free', true);
        }

        if ($request->has('kind')) {
            $query->where('kind', $request->kind);
        }

        $tracks = $query->orderBy('sort_order')->paginate($request->get('per_page', 15));

        return new TrackCollection($tracks);
    }

    public function store(StoreTrackRequest $request)
    {
        $track = Track::create($request->validated());

        return new TrackResource($track->load(['section', 'modules.lessons']));
    }

    public function show(Track $track)
    {
        $this->authorize('view', $track);

        return new TrackResource($track->load(['section', 'modules.lessons', 'instructor']));
    }

    public function update(UpdateTrackRequest $request, Track $track)
    {
        $this->authorize('update', $track);

        $track->update($request->validated());

        return new TrackResource($track->load(['section', 'modules.lessons']));
    }

    public function destroy(Track $track)
    {
        $this->authorize('delete', $track);

        $track->delete();

        return response()->noContent();
    }

    public function publish(Request $request, Track $track)
    {
        $this->authorize('publish', $track);

        $track->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        return new TrackResource($track->load('section'));
    }

    public function reorder(Request $request)
    {
        $this->authorize('reorder', Track::class);

        $request->validate([
            'tracks' => 'required|array',
            'tracks.*.id' => 'required|exists:tracks,id',
            'tracks.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->tracks as $trackData) {
            Track::where('id', $trackData['id'])->update(['sort_order' => $trackData['sort_order']]);
        }

        return response()->json(['message' => 'Tracks reordered successfully']);
    }
}
