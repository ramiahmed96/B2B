<?php

namespace App\Livewire\Admin\Countries;

use App\Models\ActivityLog;
use App\Models\Country;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public ?int $editingId = null;

    public function updating(string $property): void
    {
        if ($property === 'search') {
            $this->resetPage();
        }
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('manage', Country::class);

        $country = Country::findOrFail($id);

        if ($country->is_default && $country->is_active) {
            $this->addError('country', 'Pick another default country before switching '.$country->name.' off.');

            return;
        }

        $country->update(['is_active' => ! $country->is_active]);

        ActivityLog::record(
            'country.updated',
            $country->name.' '.($country->is_active ? 'opened on' : 'closed to').' the marketplace.',
            $country,
            ['is_active' => $country->is_active],
        );
    }

    public function toggleFlag(int $id, string $flag): void
    {
        $this->authorize('manage', Country::class);

        if (! in_array($flag, ['allows_registration', 'allows_buying', 'allows_selling'], true)) {
            return;
        }

        $country = Country::findOrFail($id);
        $country->update([$flag => ! $country->{$flag}]);

        $labels = [
            'allows_registration' => 'registration',
            'allows_buying' => 'buying',
            'allows_selling' => 'selling',
        ];

        ActivityLog::record(
            'country.updated',
            $country->name.' '.$labels[$flag].' '.($country->{$flag} ? 'allowed' : 'withdrawn').'.',
            $country,
            [$flag => $country->{$flag}],
        );
    }

    public function makeDefault(int $id): void
    {
        $this->authorize('manage', Country::class);

        $country = Country::findOrFail($id);

        Country::query()->where('is_default', true)->update(['is_default' => false]);
        $country->update(['is_default' => true, 'is_active' => true]);

        ActivityLog::record('country.default', $country->name.' is now the default trading country.', $country);

        session()->put('country_code', $country->code);
        $this->dispatch('notify', message: $country->name.' is now the default trading country.');
    }

    public function render(): View
    {
        return view('livewire.admin.countries.index', [
            'countries' => Country::query()
                ->when($this->search !== '', fn ($query) => $query->where(
                    fn ($inner) => $inner->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('code', 'like', '%'.$this->search.'%')
                ))
                ->orderByDesc('is_default')
                ->orderBy('name')
                ->paginate(20),
        ])->title(__('ui.admin.countries'));
    }
}
