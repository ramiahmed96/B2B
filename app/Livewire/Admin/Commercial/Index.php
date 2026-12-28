<?php

namespace App\Livewire\Admin\Commercial;

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Support\Pricing;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    public string $fee = '0';

    public string $tax = '0';

    public function mount(): void
    {
        $this->fee = (string) Pricing::feePercent();
        $this->tax = (string) Pricing::taxPercent();
    }

    public function save(): void
    {
        $data = $this->validate([
            'fee' => ['required', 'numeric', 'min:0', 'max:100'],
            'tax' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        Setting::put(Pricing::FEE_KEY, (float) $data['fee'], 'commercial', 'string');
        Setting::put(Pricing::TAX_KEY, (float) $data['tax'], 'commercial', 'string');

        ActivityLog::record(
            'pricing.updated',
            'Platform fee set to '.Pricing::percentLabel((float) $data['fee']).' and tax to '.Pricing::percentLabel((float) $data['tax']).'.',
            null,
            ['fee' => $data['fee'], 'tax' => $data['tax']],
        );

        session()->flash('status', __('ui.pricing.saved'));
    }

    public function render(): View
    {
        return view('livewire.admin.commercial.index', [
            'sample' => Pricing::breakdown(100.0),
        ])->title(__('ui.pricing.admin'));
    }
}
