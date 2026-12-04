<?php

namespace App\Orchid\Screens\Enrollment;

use App\Models\Learning\Enrollment;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class EnrollmentListScreen extends BaseListScreen
{
    protected string $defaultSort = 'created_at';
    protected string $defaultSortDirection = 'desc';

    protected array $filterableColumns = [
        'track_id' => ['type' => 'select'],
        'status' => ['type' => 'select'],
    ];

    protected array $searchableColumns = ['user.name', 'user.email', 'track.title'];

    public function name(): ?string
    {
        return 'Enrollments';
    }

    public function description(): ?string
    {
        return 'Manage student enrollments';
    }

    protected function getResourceName(): string
    {
        return 'enrollments';
    }

    protected function getResourceTitle(): string
    {
        return 'Enrollments';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-user-graduate';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Enrollment::query()
            ->with(['user', 'track.section', 'order'])
            ->withCount('completedLessons');
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('track_id')
                ->title('Track')
                ->options(\App\Models\Catalog\Track::pluck('title', 'id')->toArray())
                ->empty('All Tracks')
                ->class('w-100'),

            Select::make('status')
                ->title('Status')
                ->options([
                    '' => 'All',
                    'active' => 'Active',
                    'completed' => 'Completed',
                    'expired' => 'Expired',
                    'cancelled' => 'Cancelled',
                    'refunded' => 'Refunded',
                    'pending' => 'Pending',
                ])
                ->empty('All Statuses')
                ->class('w-100'),

            DateTimer::make('enrolled_from')
                ->title('Enrolled From')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),

            DateTimer::make('enrolled_to')
                ->title('Enrolled To')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('user', 'Student')->render(function (Enrollment $enrollment) {
                $user = $enrollment->user;
                if (!$user) return 'N/A';
                $avatar = $user->avatar_url
                    ? '<img src="'.$user->avatar_url.'" class="rounded-circle me-2" width="28" height="28">'
                    : '<div class="rounded-circle bg-gradient-primary text-white d-inline-flex align-items-center justify-content-center me-2" style="width:28px;height:28px;font-size:10px;font-weight:700;">'.strtoupper(mb_substr($user->name, 0, 2)).'</div>';
                return $avatar . '<strong>'.$user->name.'</strong><br><small class="text-muted">'.$user->email.'</small>';
            }),
            TD::make('track', 'Track')->render(function (Enrollment $enrollment) {
                $track = $enrollment->track;
                if (!$track) return 'N/A';
                $cover = $track->cover_image
                    ? '<img src="'.$track->cover_image.'" class="rounded me-2" width="32" height="20" style="object-fit:cover;">'
                    : '<div class="rounded bg-gradient-primary d-inline-flex align-items-center justify-content-center me-2" style="width:32px;height:20px;font-size:8px;font-weight:700;color:white;">'.strtoupper(mb_substr($track->title, 0, 2)).'</div>';
                return $cover . '<strong>'.$track->title.'</strong><br><small class="text-muted">'.(track->section && track->section->title ? track->section->title : 'No Section').'</small>';
            }),
            TD::make('progress', 'Progress')->width('130px')->render(function (Enrollment $enrollment) {
                $progress = $enrollment->progress ?? 0;
                $completed = $enrollment->completed_lessons_count ?? 0;
                $total = ($enrollment->track ? $enrollment->track->lessons_count : 0);
                return '<div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-'.($progress >= 100 ? 'success' : 'primary').'" role="progressbar" style="width: '.$progress.'%" aria-valuenow="'.$progress.'" aria-valuemin="0" aria-valuemax="100"></div>
                </div><small>'.number_format($progress, 1).'% ('.$completed.'/'.$total.' lessons)</small>';
            }),
            TD::make('status', 'Status')->width('110px')->sort()->render(function (Enrollment $enrollment) {
                $badges = [
                    'active' => 'success', 'completed' => 'primary', 'expired' => 'warning',
                    'cancelled' => 'danger', 'refunded' => 'info', 'pending' => 'secondary',
                ];
                $badge = $badges[$enrollment->status] ?? 'secondary';
                return '<span class="badge badge-'.$badge.'">'.ucfirst($enrollment->status).'</span>';
            }),
            TD::make('expires_at', 'Expires')->width('120px')->sort()->render(function (Enrollment $enrollment) {
                if (!$enrollment->expires_at) return '<span class="text-muted">Lifetime</span>';
                $isExpired = $enrollment->expires_at->isPast();
                return ($isExpired ? '<span class="text-danger">' : '<span class="text-muted">') . $enrollment->expires_at->format('d M Y') . '</span>';
            }),
            TD::make('created_at', 'Enrolled')->width('130px')->sort()->render(function (Enrollment $enrollment) {
                return (enrollment->created_at ? enrollment->created_at->format('d M Y, H:i') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('120px')->render(function (Enrollment $enrollment) {
                return Link::make('View')
                    ->route('platform.enrollment.view', $enrollment->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Progress')
                    ->route('platform.enrollment.progress', $enrollment->id)
                    ->icon('chart-line')
                    ->class('btn btn-sm btn-outline-info me-1')
                    ->toHtml().
                ($enrollment->status === 'active'
                    ? Link::make('Complete')
                        ->route('platform.enrollment.complete', $enrollment->id)
                        ->icon('check-circle')
                        ->class('btn btn-sm btn-outline-success')
                        ->confirm('Mark as completed?')
                        ->method('POST')
                        ->toHtml()
                    : ''
                );
            }),
        ];
    }
}
