<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Country;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render(): View
    {
        return view('livewire.admin.dashboard', [
            'stats' => [
                ['label' => __('ui.admin.accounts'), 'value' => User::count(), 'hint' => __('ui.admin.new_this_week', ['count' => User::where('created_at', '>=', now()->subDays(7))->count()]), 'icon' => 'users'],
                ['label' => __('ui.admin.active_countries'), 'value' => Country::query()->active()->count(), 'hint' => __('ui.admin.default', ['country' => Country::default()?->label() ?? __('ui.admin.not_set')]), 'icon' => 'globe'],
                ['label' => __('ui.admin.categories_label'), 'value' => Category::query()->active()->count(), 'hint' => __('ui.admin.top_level', ['count' => Category::query()->roots()->count()]), 'icon' => 'layers'],
                ['label' => __('ui.admin.roles'), 'value' => Role::count(), 'hint' => __('ui.admin.permissions'), 'icon' => 'shield'],
            ],
            'recentUsers' => User::query()->with('country')->latest()->limit(6)->get(),
            'countries' => Country::query()->active()->ordered()->get(),
        ])->title(__('ui.admin.dashboard'));
    }
}
