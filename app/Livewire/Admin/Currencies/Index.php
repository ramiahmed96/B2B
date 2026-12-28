<?php

namespace App\Livewire\Admin\Currencies;

use App\Models\ActivityLog;
use App\Models\Currency;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    /** @var array<int, string> */
    public array $rates = [];

    /** @var array<int, string> */
    public array $symbols = [];

    public function mount(): void
    {
        foreach (Currency::query()->ordered()->get() as $currency) {
            $this->rates[$currency->id] = (string) $currency->rate;
            $this->symbols[$currency->id] = $currency->symbol;
        }
    }

    public function save(int $id): void
    {
        $this->validate([
            'rates.'.$id => ['required', 'numeric', 'gt:0'],
            'symbols.'.$id => ['required', 'string', 'max:8'],
        ]);

        $currency = Currency::findOrFail($id);

        if ($currency->code === Currency::base()) {
            $this->rates[$id] = '1';
        }

        $currency->update([
            'rate' => $currency->code === Currency::base() ? 1 : $this->rates[$id],
            'symbol' => $this->symbols[$id],
        ]);

        ActivityLog::record(
            'currency.updated',
            $currency->code.' rate set to '.$currency->fresh()->rate.' per '.Currency::base().'.',
            $currency,
            ['rate' => (string) $currency->fresh()->rate, 'symbol' => $currency->symbol],
        );

        session()->flash('status', $currency->code.' updated.');
    }

    public function toggle(int $id): void
    {
        $currency = Currency::findOrFail($id);

        if ($currency->code === Currency::base()) {
            $this->addError('currency', 'The base currency cannot be switched off.');

            return;
        }

        $currency->update(['is_enabled' => ! $currency->is_enabled]);

        ActivityLog::record(
            'currency.toggled',
            $currency->code.' switched '.($currency->is_enabled ? 'on' : 'off').' for the storefront.',
            $currency,
        );
    }

    public function render(): View
    {
        return view('livewire.admin.currencies.index', [
            'currencies' => Currency::query()->ordered()->get(),
            'base' => Currency::base(),
        ])->title(__('ui.currency.admin'));
    }
}
