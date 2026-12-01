<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Http\Resources\EnrollmentCollection;
use App\Http\Resources\EnrollmentResource;
use App\Models\Catalog\Track;
use App\Models\Learning\Enrollment;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Enrollment::where('user_id', $request->user()->id)
            ->with('track.section')
            ->latest();

        $enrollments = $query->paginate($request->get('per_page', 15));

        return new EnrollmentCollection($enrollments);
    }

    public function store(StoreEnrollmentRequest $request)
    {
        $track = Track::findOrFail($request->track_id);
        $user = $request->user();

        $this->authorize('enroll', $track);

        // Check if already enrolled
        $existing = Enrollment::where('user_id', $user->id)
            ->where('track_id', $track->id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Already enrolled'], 409);
        }

        $enrollment = Enrollment::create([
            'user_id' => $user->id,
            'track_id' => $track->id,
            'status' => 'active',
            'progress' => 0,
            'completed_lessons' => 0,
            'total_lessons' => $track->modules->flatMap->lessons->count(),
            'started_at' => now(),
            'expires_at' => $request->expires_at,
        ]);

        return new EnrollmentResource($enrollment->load('track.section'));
    }

    public function show(Enrollment $enrollment)
    {
        $this->authorize('view', $enrollment);

        return new EnrollmentResource($enrollment->load('track.section'));
    }

    public function update(UpdateEnrollmentRequest $request, Enrollment $enrollment)
    {
        $this->authorize('update', $enrollment);

        $enrollment->update($request->validated());

        return new EnrollmentResource($enrollment->load('track.section'));
    }

    public function cancel(Enrollment $enrollment)
    {
        $this->authorize('cancel', $enrollment);

        $enrollment->update(['status' => 'cancelled']);

        return new EnrollmentResource($enrollment->load('track.section'));
    }

    public function progress(Enrollment $enrollment)
    {
        $this->authorize('progress', $enrollment);

        return response()->json([
            'progress' => $enrollment->progress,
            'completed_lessons' => $enrollment->completed_lessons,
            'total_lessons' => $enrollment->total_lessons,
        ]);
    }
}
