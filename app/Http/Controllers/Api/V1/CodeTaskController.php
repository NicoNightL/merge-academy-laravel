<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCodeTaskRequest;
use App\Http\Requests\UpdateCodeTaskRequest;
use App\Http\Resources\CodeTaskCollection;
use App\Http\Resources\CodeTaskResource;
use App\Http\Resources\SubmissionResource;
use App\Models\Learning\CodeTask;
use App\Services\Judge0Service;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class CodeTaskController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = CodeTask::query()->with(['lesson', 'languages.judge0Language']);

        if ($request->has('lesson_id')) {
            $query->where('lesson_id', $request->lesson_id);
        }

        $codeTasks = $query->paginate($request->get('per_page', 15));

        return new CodeTaskCollection($codeTasks);
    }

    public function store(StoreCodeTaskRequest $request)
    {
        $codeTask = CodeTask::create($request->validated());

        return new CodeTaskResource($codeTask->load(['lesson', 'languages.judge0Language', 'tests']));
    }

    public function show(CodeTask $codeTask)
    {
        $this->authorize('view', $codeTask);

        return new CodeTaskResource($codeTask->load(['lesson', 'languages.judge0Language', 'tests']));
    }

    public function update(UpdateCodeTaskRequest $request, CodeTask $codeTask)
    {
        $this->authorize('update', $codeTask);

        $codeTask->update($request->validated());

        return new CodeTaskResource($codeTask->load(['lesson', 'languages.judge0Language', 'tests']));
    }

    public function destroy(CodeTask $codeTask)
    {
        $this->authorize('delete', $codeTask);

        $codeTask->delete();

        return response()->noContent();
    }

    public function run(Request $request, CodeTask $codeTask)
    {
        $this->authorize('run', $codeTask);

        $validated = $request->validate([
            'code' => 'required|string',
            'language_id' => 'required|exists:judge0_languages,id',
        ]);

        $submission = Submission::create([
            'user_id' => auth()->id(),
            'code_task_id' => $codeTask->id,
            'code' => $validated['code'],
            'language_id' => $validated['language_id'],
            'status' => 'pending',
        ]);

        try {
            $judge0Service = app(Judge0Service::class);
            $judge0Service->runSubmission($submission);

            return response()->json([
                'message' => 'Code execution completed',
                'submission' => new SubmissionResource($submission->load('testResults')),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Code execution failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
