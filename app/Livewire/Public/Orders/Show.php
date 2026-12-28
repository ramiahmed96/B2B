<?php

namespace App\Livewire\Public\Orders;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * One order's paperwork: parties, the quote it came from, and the money with
 * the fee and tax rates that were in force when it was placed.
 */
#[Layout('layouts.app')]
class Show extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $user = auth()->user();

        abort_unless($order->isBuyer($user) || $order->isSupplier($user), 403);

        $this->order = $order->load(['supplier.country', 'buyer', 'product', 'quote', 'rfq']);
    }

    public function render(): View
    {
        return view('livewire.public.orders.show', [
            'order' => $this->order,
            'isBuyer' => $this->order->isBuyer(auth()->user()),
        ])->title(__('ui.order.detail_title', ['reference' => $this->order->reference]));
    }
}
