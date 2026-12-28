<?php

namespace App\Livewire\Public\Orders;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Every order the account can see: the ones it placed as a buyer and, for a
 * vendor account, the ones it took as a supplier.
 */
#[Layout('layouts.app')]
class Index extends Component
{
    public function render(): View
    {
        $orders = Order::query()
            ->with(['supplier', 'buyer', 'product'])
            ->visibleTo(auth()->user())
            ->latest('placed_at')
            ->get();

        return view('livewire.public.orders.index', ['orders' => $orders])
            ->title(__('ui.order.title'));
    }
}
