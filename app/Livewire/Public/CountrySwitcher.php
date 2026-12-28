<?php

namespace App\Livewire\Public;

use App\Models\Country;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class CountrySwitcher extends Component
{
    public string $code = '';

    public function mount(): void
    {
        $this->code = session('country_code', Country::default()?->code ?? '');
    }

    public function updatedCode(string $value): void
    {
        session()->put('country_code', $value);
        $this->redirectRoute('home', navigate: false);
    }

    public function render(): View
    {
        return view('livewire.public.country-switcher', [
            'countries' => Country::query()->active()->ordered()->get(),
        ]);
    }
}
