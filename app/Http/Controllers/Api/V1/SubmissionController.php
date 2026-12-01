<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubmissionRequest;
use App\Http\Resources\SubmissionCollection;
use App\Http\Resources\SubmissionResource;
use App\Models\Learning\CodeTask;
use App\Models\Learning\Submission;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Submission::where('user_id', $request->user()->id)
            ->with(['lesson', 'codeTask'])
            ->latest();

        if ($request->has('lesson_id')) {
            $query->where('lesson_id', $request->lesson_id);
        }

        $submissions = $query->paginate($request->get('per_page', 15));

        return new SubmissionCollection($submissions);
    }

    public function store(StoreSubmissionRequest $request)
    {
        $codeTask = CodeTask::findOrFail($request->code_task_id);
        $this->authorize('run', $codeTask);

        // This would create a submission and queue it for Judge0 execution
        // For now, return a placeholder response
        return response()->json([
            'message' => 'Submission created and queued for execution',
            'submission_id' => null,
        ], 202);
    }

    public function show(Submission $submission)
    {
        $this->authorize('view', $submission);

        return new SubmissionResource($submission->load(['testResults', 'reviews.reviewer']));
    }
}
