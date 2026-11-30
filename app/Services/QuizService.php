<?php

namespace App\Services;

use App\Models\Learning\QuizOption;
use App\Models\Learning\QuizQuestion;
use App\Models\Learning\Submission;
use Illuminate\Http\Request;

class QuizService
{
    public function getAll(?Request $request = null)
    {
        $query = QuizQuestion::query()->with('options');

        if ($request && $request->has('lesson_id')) {
            $query->where('lesson_id', $request->lesson_id);
        }

        return $query->orderBy('sort_order')->get();
    }

    public function getPaginated(?Request $request = null, int $perPage = 15)
    {
        $query = QuizQuestion::query()->with('options');

        if ($request && $request->has('lesson_id')) {
            $query->where('lesson_id', $request->lesson_id);
        }

        if ($request && $request->has('search')) {
            $search = $request->search;
            $query->where('question', 'like', "%{$search}%");
        }

        return $query->orderBy('sort_order')->paginate($perPage);
    }

    public function create(array $data): QuizQuestion
    {
        $options = $data['options'] ?? [];
        unset($data['options']);

        $question = QuizQuestion::create($data);

        foreach ($options as $index => $optionData) {
            QuizOption::create(array_merge($optionData, [
                'quiz_question_id' => $question->id,
                'sort_order' => $index + 1,
            ]));
        }

        return $question->fresh()->load('options');
    }

    public function update(QuizQuestion $question, array $data): QuizQuestion
    {
        $options = $data['options'] ?? [];
        unset($data['options']);

        $question->update($data);

        if (! empty($options)) {
            $question->options()->delete();
            foreach ($options as $index => $optionData) {
                QuizOption::create(array_merge($optionData, [
                    'quiz_question_id' => $question->id,
                    'sort_order' => $index + 1,
                ]));
            }
        }

        return $question->fresh()->load('options');
    }

    public function delete(QuizQuestion $question): void
    {
        $question->delete();
    }

    public function addOption(QuizQuestion $question, array $data): QuizOption
    {
        $maxOrder = $question->options()->max('sort_order') ?? 0;

        return QuizOption::create(array_merge($data, [
            'quiz_question_id' => $question->id,
            'sort_order' => $maxOrder + 1,
        ]));
    }

    public function updateOption(QuizOption $option, array $data): QuizOption
    {
        $option->update($data);

        return $option->fresh();
    }

    public function deleteOption(QuizOption $option): void
    {
        $option->delete();
    }

    public function reorderOptions(QuizQuestion $question, array $options): void
    {
        foreach ($options as $index => $optionData) {
            QuizOption::where('id', $optionData['id'])
                ->update(['sort_order' => $index + 1]);
        }
    }

    public function reorderQuestions(int $lessonId, array $questions): void
    {
        foreach ($questions as $index => $questionData) {
            QuizQuestion::where('id', $questionData['id'])
                ->update(['sort_order' => $index + 1]);
        }
    }

    public function gradeSubmission(Submission $submission): array
    {
        $quizQuestions = $submission->lesson->quizQuestions()->with('options')->get();

        if ($quizQuestions->isEmpty()) {
            return [
                'score' => 0,
                'total' => 0,
                'passed' => false,
            ];
        }

        $answers = $submission->code ?? [];
        if (is_string($answers)) {
            $answers = json_decode($answers, true) ?? [];
        }

        $totalScore = 0;
        $earnedScore = 0;
        $results = [];

        foreach ($quizQuestions as $question) {
            $totalScore += $question->score;

            $userAnswer = $answers[$question->id] ?? null;
            $correctOptions = $question->options->where('is_correct', true)->pluck('id')->toArray();

            $isCorrect = false;
            $earned = 0;

            if ($question->type === 'single') {
                $isCorrect = in_array($userAnswer, $correctOptions);
            } elseif ($question->type === 'multiple') {
                $userAnswers = is_array($userAnswer) ? $userAnswer : ([$userAnswer] ?? []);
                $isCorrect = count(array_diff($userAnswers, $correctOptions)) === 0 &&
                    count(array_diff($correctOptions, $userAnswers)) === 0;
            } elseif ($question->type === 'true_false') {
                $isCorrect = $userAnswer === $correctOptions[0] ?? false;
            }

            if ($isCorrect) {
                $earned = $question->score;
                $earnedScore += $earned;
            }

            $results[] = [
                'question_id' => $question->id,
                'question' => $question->question,
                'user_answer' => $userAnswer,
                'correct_answers' => $correctOptions,
                'is_correct' => $isCorrect,
                'score' => $earned,
                'max_score' => $question->score,
                'explanation' => $question->explanation,
            ];
        }

        $percentage = $totalScore > 0 ? round(($earnedScore / $totalScore) * 100, 2) : 0;
        $passingScore = $submission->lesson->settings['passing_score'] ?? 70;

        return [
            'score' => $percentage,
            'earned_score' => $earnedScore,
            'total_score' => $totalScore,
            'passed' => $percentage >= $passingScore,
            'passing_score' => $passingScore,
            'results' => $results,
        ];
    }

    public function shuffleOptions(QuizQuestion $question): void
    {
        if (! ($question->settings['shuffle_options'] ?? false)) {
            return;
        }

        $options = $question->options->shuffle()->values();

        foreach ($options as $index => $option) {
            $option->update(['sort_order' => $index + 1]);
        }
    }
}
