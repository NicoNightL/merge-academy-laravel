<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AchievementResource;
use App\Models\Gamification\Achievement;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Achievement::query()->with('section');

        if ($request->boolean('active')) {
            $query->where('is_active', true);
        }

        if ($request->has('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        $achievements = $query->paginate($request->get('per_page', 15));

        return AchievementResource::collection($achievements);
    }

    public function show(Achievement $achievement)
    {
        return new AchievementResource($achievement->load('section'));
    }

    public function userAchievements(Request $request, $userId)
    {
        $user = User::findOrFail($userId);
        $this->authorize('view', $user);

        $achievements = $user->achievements()->with('section')->get();

        return AchievementResource::collection($achievements);
    }
}
