<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Http\Resources\LessonCollection;
use App\Http\Resources\LessonResource;
use App\Models\Catalog\Lesson;
use App\Models\Catalog\Module;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request, $moduleId)
    {
        $module = Module::findOrFail($moduleId);
        $this->authorize('view', $module);

        $query = Lesson::where('module_id', $moduleId)
            ->orderBy('sort_order');

        $lessons = $query->paginate($request->get('per_page', 15));

        return new LessonCollection($lessons);
    }

    public function store(StoreLessonRequest $request, $moduleId)
    {
        $module = Module::findOrFail($moduleId);
        $this->authorize('update', $module);

        $lesson = Lesson::create(array_merge($request->validated(), ['module_id' => $moduleId]));

        return new LessonResource($lesson);
    }

    public function show(Lesson $lesson)
    {
        $this->authorize('view', $lesson);

        return new LessonResource($lesson->load(['quizQuestions.options', 'codeTask.languages.judge0Language', 'codeTask.tests']));
    }

    public function update(UpdateLessonRequest $request, Lesson $lesson)
    {
        $this->authorize('update', $lesson);

        $lesson->update($request->validated());

        return new LessonResource($lesson);
    }

    public function destroy(Lesson $lesson)
    {
        $this->authorize('delete', $lesson);

        $lesson->delete();

        return response()->noContent();
    }

    public function reorder(Request $request, $moduleId)
    {
        $module = Module::findOrFail($moduleId);
        $this->authorize('update', $module);

        $request->validate([
            'lessons' => 'required|array',
            'lessons.*.id' => 'required|exists:lessons,id',
            'lessons.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->lessons as $lessonData) {
            Lesson::where('id', $lessonData['id'])->update(['sort_order' => $lessonData['sort_order']]);
        }

        return response()->json(['message' => 'Lessons reordered successfully']);
    }
}
