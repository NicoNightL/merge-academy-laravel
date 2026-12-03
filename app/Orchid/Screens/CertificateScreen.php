<?php

namespace App\Orchid\Screens;

use App\Models\Service\Certificate;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class CertificateScreen extends Screen
{
    public function name(): ?string
    {
        return 'Certificates';
    }

    public function description(): ?string
    {
        return 'View and manage certificates';
    }

    public function query(): iterable
    {
        return [
            'certificates' => Certificate::query()
                ->with(['user', 'track'])
                ->latest()
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable {}

    public function layout(): iterable
    {
        $table = new class('certificates') extends Table
        {
            protected $target = 'certificates';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('number', 'Certificate Number')->sort(),
                    TD::make('user.name', 'Student')->sort(),
                    TD::make('track.title', 'Track')->sort(),
                    TD::make('status', 'Status')->width('120px')->render(function (Certificate $c) {
                        $colors = [
                            'active' => 'success',
                            'revoked' => 'danger',
                        ];
                        $color = $colors[$c->status] ?? 'secondary';

                        return '<span class="badge badge-'.$color.'">'.ucfirst($c->status).'</span>';
                    }),
                    TD::make('issued_at', 'Issued')->sort()->width('180px'),
                    TD::make('revoked_at', 'Revoked')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Certificate $c) {
                        $html = Link::make('View')
                            ->route('platform.certificate.view', $c->id)
                            ->icon('eye')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml();

                        if ($c->pdf_path) {
                            $html .= Link::make('PDF')
                                ->url(asset('storage/'.$c->pdf_path))
                                ->icon('file-earmark-pdf')
                                ->class('btn btn-sm btn-outline-secondary me-1')
                                ->target('_blank')
                                ->toHtml();
                        }

                        if ($c->status === 'active') {
                            $html .= Link::make('Revoke')
                                ->route('platform.certificate.revoke', $c->id)
                                ->icon('x-circle')
                                ->class('btn btn-sm btn-outline-danger')
                                ->confirm('Are you sure you want to revoke this certificate?')
                                ->toHtml();
                        }

                        return $html;
                    }),
                ];
            }
        };
        $table->title('Certificates');

        return [$table];
    }
}
