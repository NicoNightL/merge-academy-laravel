<?php

namespace App\Orchid\Screens;

use Orchid\Screen\Screen;

class DashboardScreen extends Screen
{
    public function name(): ?string
    {
        return 'Dashboard';
    }

    public function description(): ?string
    {
        return 'Admin dashboard';
    }

    public function query(): iterable
    {
        return [];
    }

    public function commandBar(): iterable
    {
        return [];
    }

    public function layout(): iterable
    {
        return [];
    }
}
