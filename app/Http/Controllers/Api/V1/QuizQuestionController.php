<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuizQuestionRequest;
use App\Http\Requests\UpdateQuizQuestionRequest;
use App\Http\Resources\QuizQuestionResource;
use App\Models\Learning\QuizQuestion;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class QuizQuestionController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = QuizQuestion::query()->with('options');

        if ($request->has('lesson_id')) {
            $query->where('lesson_id', $request->lesson_id);
        }

        $questions = $query->paginate($request->get('per_page', 15));

        return QuizQuestionResource::collection($questions);
    }

    public function store(StoreQuizQuestionRequest $request)
    {
        $question = QuizQuestion::create($request->validated());

        return new QuizQuestionResource($question->load('options'));
    }

    public function show(QuizQuestion $question)
    {
        return new QuizQuestionResource($question->load('options'));
    }

    public function update(UpdateQuizQuestionRequest $request, QuizQuestion $question)
    {
        $question->update($request->validated());

        return new QuizQuestionResource($question->load('options'));
    }

    public function destroy(QuizQuestion $question)
    {
        $question->delete();

        return response()->noContent();
    }
}
