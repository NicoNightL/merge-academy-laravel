<?php

namespace App\Orchid\Screens;

use App\Models\Learning\Enrollment;
use App\Models\Auth\User;
use App\Models\Catalog\Track;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;
use Orchid\Screen\Screen;

class EnrollmentScreen extends Screen
{
    public function name(): ?string
    {
        return 'Enrollments';
    }

    public function description(): ?string
    {
        return 'View and manage student enrollments';
    }

    public function query(): iterable
    {
        return [
            'enrollments' => Enrollment::query()
                ->with(['user', 'track.section'])
                ->latest()
                ->paginate(20),
        ];
    }

    public function layout(): iterable
    {
        return [
            Table::make('enrollments')
                ->columns([
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('user.name', 'Student')->sort(),
                    TD::make('track.title', 'Track')->sort(),
                    TD::make('status', 'Status')->width('120px')->render(function (Enrollment $e) {
                        $colors = [
                            'active' => 'success',
                            'completed' => 'primary',
                            'expired' => 'warning',
                            'cancelled' => 'secondary',
                            'refunded' => 'danger',
                        ];
                        $color = $colors[$e->status] ?? 'secondary';
                        return '<span class="badge badge-' . $color . '">' . ucfirst($e->status) . '</span>';
                    }),
                    TD::make('progress', 'Progress')->width('100px')->render(function (Enrollment $e) {
                        return '<div class="progress" style="height: 20px;"><div class="progress-bar" role="progressbar" style="width: ' . $e->progress . '%" aria-valuenow="' . $e->progress . '" aria-valuemin="0" aria-valuemax="100">' . $e->progress . '%</div></div>';
                    }),
                    TD::make('completed_lessons', 'Completed')->width('100px')->render(function (Enrollment $e) {
                        return $e->completed_lessons . ' / ' . $e->total_lessons;
                    }),
                    TD::make('started_at', 'Started')->sort()->width('180px'),
                    TD::make('completed_at', 'Completed')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Enrollment $e) {
                        return Link::make('View')
                            ->route('platform.enrollment.view', $e->id)
                            ->icon('eye')
                            ->class('btn btn-sm btn-outline-primary')
                            ->toHtml();
                    }),
                ]),
        ];
    }
}
