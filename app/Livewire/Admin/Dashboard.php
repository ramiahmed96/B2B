<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Country;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('layouts.admin')]
#[Title('Dashboard')]
class Dashboard extends Component
{
    public function render(): View
    {
        return view('livewire.admin.dashboard', [
            'stats' => [
                ['label' => 'Accounts', 'value' => User::count(), 'hint' => User::where('created_at', '>=', now()->subDays(7))->count().' new this week'],
                ['label' => 'Active countries', 'value' => Country::query()->active()->count(), 'hint' => 'Default: '.(Country::default()?->name ?? 'not set')],
                ['label' => 'Categories', 'value' => Category::query()->active()->count(), 'hint' => Category::query()->roots()->count().' top level'],
                ['label' => 'Roles', 'value' => Role::count(), 'hint' => 'Managed with spatie/laravel-permission'],
            ],
            'recentUsers' => User::query()->with('country')->latest()->limit(6)->get(),
            'countries' => Country::query()->active()->ordered()->get(),
        ]);
    }
}
