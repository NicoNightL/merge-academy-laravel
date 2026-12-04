<?php

namespace App\Orchid\Screens\Certificate;

use App\Models\Service\Certificate;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class CertificateListScreen extends BaseListScreen
{
    protected string $defaultSort = 'issued_at';
    protected string $defaultSortDirection = 'desc';

    protected array $filterableColumns = [
        'status' => ['type' => 'select'],
    ];

    protected array $searchableColumns = ['certificate_number', 'user.name', 'track.title'];

    public function name(): ?string
    {
        return 'Certificates';
    }

    public function description(): ?string
    {
        return 'Manage issued certificates';
    }

    protected function getResourceName(): string
    {
        return 'certificates';
    }

    protected function getResourceTitle(): string
    {
        return 'Certificates';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-certificate';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Certificate::query()
            ->with(['user', 'track', 'enrollment']);
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('status')
                ->title('Status')
                ->options([
                    '' => 'All',
                    'active' => 'Active',
                    'revoked' => 'Revoked',
                    'expired' => 'Expired',
                ])
                ->empty('All Statuses')
                ->class('w-100'),

            DateTimer::make('issued_from')
                ->title('Issued From')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),

            DateTimer::make('issued_to')
                ->title('Issued To')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('certificate_number', 'Certificate #')->sort()->render(function (Certificate $cert) {
                return '<code class="text-monospace text-primary">'.$cert->certificate_number.'</code>';
            }),
            TD::make('user', 'Student')->render(function (Certificate $cert) {
                $user = $cert->user;
                if (!$user) return 'N/A';
                $avatar = $user->avatar_url
                    ? '<img src="'.$user->avatar_url.'" class="rounded-circle me-2" width="28" height="28">'
                    : '<div class="rounded-circle bg-gradient-primary text-white d-inline-flex align-items-center justify-content-center me-2" style="width:28px;height:28px;font-size:10px;font-weight:700;">'.strtoupper(mb_substr($user->name, 0, 2)).'</div>';
                return $avatar . '<strong>'.$user->name.'</strong><br><small class="text-muted">'.$user->email.'</small>';
            }),
            TD::make('track.title', 'Track')->sort()->render(function (Certificate $cert) {
                return $cert->track
                    ? '<strong>'.$cert->track->title.'</strong>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('grade', 'Grade')->width('90px')->sort()->render(function (Certificate $cert) {
                if (!$cert->grade) return '<span class="text-muted">—</span>';
                $colors = [
                    'A+' => 'success', 'A' => 'success', 'A-' => 'success',
                    'B+' => 'info', 'B' => 'info', 'B-' => 'info',
                    'C+' => 'warning', 'C' => 'warning', 'C-' => 'warning',
                    'D' => 'danger', 'F' => 'danger',
                ];
                $color = $colors[$cert->grade] ?? 'secondary';
                return '<span class="badge badge-'.$color.' fs-6">'.$cert->grade.'</span>';
            }),
            TD::make('score', 'Score')->width('80px')->sort()->render(function (Certificate $cert) {
                return $cert->score !== null
                    ? '<span class="fw-bold">'.number_format($cert->score, 1).'%</span>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('status', 'Status')->width('100px')->sort()->render(function (Certificate $cert) {
                $badges = [
                    'active' => 'success', 'revoked' => 'danger', 'expired' => 'warning',
                ];
                $badge = $badges[$cert->status] ?? 'secondary';
                return '<span class="badge badge-'.$badge.'">'.ucfirst($cert->status).'</span>';
            }),
            TD::make('issued_at', 'Issued')->width('130px')->sort()->render(function (Certificate $cert) {
                return (cert->issued_at ? cert->issued_at->format('d M Y, H:i') : '<span class="text-muted">—</span>');
            }),
            TD::make('expires_at', 'Expires')->width('120px')->sort()->render(function (Certificate $cert) {
                if (!$cert->expires_at) return '<span class="text-muted">Lifetime</span>';
                $isExpired = $cert->expires_at->isPast();
                return ($isExpired ? '<span class="text-danger">' : '<span class="text-muted">') . $cert->expires_at->format('d M Y') . '</span>';
            }),
            TD::make('actions', 'Actions')->width('140px')->render(function (Certificate $cert) {
                return Link::make('View')
                    ->route('platform.certificate.view', $cert->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Download PDF')
                    ->route('platform.certificate.download', $cert->id)
                    ->icon('download')
                    ->class('btn btn-sm btn-outline-success me-1')
                    ->toHtml().
                ($cert->status === 'active'
                    ? Link::make('Revoke')
                        ->route('platform.certificate.revoke', $cert->id)
                        ->icon('ban')
                        ->class('btn btn-sm btn-outline-danger')
                        ->confirm('Revoke this certificate?')
                        ->method('POST')
                        ->toHtml()
                    : ''
                );
            }),
        ];
    }
}
