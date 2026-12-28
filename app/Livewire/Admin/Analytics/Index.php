<?php

namespace App\Livewire\Admin\Analytics;

use App\Models\ActivityLog;
use App\Models\Country;
use App\Models\PageView;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    /** Window, in days, used by the chart and the tables. */
    public int $days = 14;

    public function setDays(int $days): void
    {
        $this->days = in_array($days, [7, 14, 30, 90], true) ? $days : 14;
    }

    public function render(): View
    {
        $since = now()->subDays($this->days)->startOfDay();

        $window = PageView::query()->where('created_at', '>=', $since);
        $windowViews = (clone $window)->count();
        $windowVisitors = (clone $window)->distinct()->count('visitor_id');

        $today = PageView::query()->where('created_at', '>=', now()->startOfDay());
        $todayViews = (clone $today)->count();
        $todayVisitors = (clone $today)->distinct()->count('visitor_id');

        $series = $this->series(max(14, $this->days));
        $peak = max(1, max(array_column($series, 'views')));

        $topPages = PageView::query()
            ->where('created_at', '>=', $since)
            ->selectRaw('path, count(*) as views, count(distinct visitor_id) as visitors, max(created_at) as last_seen')
            ->groupBy('path')
            ->orderByDesc('views')
            ->limit(8)
            ->get();

        $names = Country::query()->pluck('name', 'code');

        $markets = PageView::query()
            ->where('created_at', '>=', $since)
            ->whereNotNull('country_code')
            ->selectRaw('country_code, count(*) as views, count(distinct visitor_id) as visitors')
            ->groupBy('country_code')
            ->orderByDesc('views')
            ->limit(6)
            ->get()
            ->map(fn ($row) => [
                'code' => $row->country_code,
                'name' => $names[$row->country_code] ?? $row->country_code,
                'views' => (int) $row->views,
                'visitors' => (int) $row->visitors,
            ]);

        return view('livewire.admin.analytics.index', [
            'days' => $this->days,
            'stats' => [
                [
                    'label' => __('ui.analytics.total_views'),
                    'value' => number_format(PageView::query()->count()),
                    'hint' => __('ui.analytics.in_window', ['count' => number_format($windowViews), 'days' => $this->days]),
                    'icon' => 'chart',
                ],
                [
                    'label' => __('ui.analytics.total_visitors'),
                    'value' => number_format(PageView::query()->distinct()->count('visitor_id')),
                    'hint' => __('ui.analytics.in_window', ['count' => number_format($windowVisitors), 'days' => $this->days]),
                    'icon' => 'users',
                ],
                [
                    'label' => __('ui.analytics.views_today'),
                    'value' => number_format($todayViews),
                    'hint' => __('ui.analytics.since_midnight'),
                    'icon' => 'globe',
                ],
                [
                    'label' => __('ui.analytics.visitors_today'),
                    'value' => number_format($todayVisitors),
                    'hint' => __('ui.analytics.unique_hint'),
                    'icon' => 'shield',
                ],
            ],
            'series' => $series,
            'peak' => $peak,
            'windowViews' => $windowViews,
            'topPages' => $topPages,
            'markets' => $markets,
            'activity' => ActivityLog::query()->with('user')->latest('created_at')->limit(12)->get(),
        ])->title(__('ui.analytics.title'));
    }

    /**
     * Views and unique visitors per day, oldest first, with empty days kept
     * so the chart does not lie about the shape of the week.
     *
     * @return array<int, array{label: string, views: int, visitors: int, today: bool}>
     */
    private function series(int $days): array
    {
        $rows = PageView::query()
            ->where('created_at', '>=', now()->subDays($days - 1)->startOfDay())
            ->selectRaw($this->dayExpression().' as day, count(*) as views, count(distinct visitor_id) as visitors')
            ->groupBy(DB::raw($this->dayExpression()))
            ->get()
            ->keyBy(fn ($row) => (string) $row->day);

        $series = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->startOfDay();
            $row = $rows->get($date->toDateString());

            $series[] = [
                'label' => $date->format('j M'),
                'views' => (int) ($row->views ?? 0),
                'visitors' => (int) ($row->visitors ?? 0),
                'today' => $i === 0,
            ];
        }

        return $series;
    }

    private function dayExpression(): string
    {
        return match (DB::connection()->getDriverName()) {
            'pgsql' => 'created_at::date',
            default => 'date(created_at)',
        };
    }
}
