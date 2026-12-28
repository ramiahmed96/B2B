<?php

namespace App\Livewire\Public\Quotes;

use App\Models\Order;
use App\Models\Quote;
use App\Models\Rfq;
use App\Support\Pricing;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * The buyer's requests, the answers that came back, and the one action that
 * matters: accept a quote and turn it into an order.
 */
#[Layout('layouts.app')]
class BuyerIndex extends Component
{
    public function accept(int $quoteId): void
    {
        $user = auth()->user();
        $quote = Quote::query()->with(['rfq.product', 'supplier'])->findOrFail($quoteId);
        $rfq = $quote->rfq;

        abort_unless($user !== null && $rfq !== null && $rfq->buyer_id === $user->id, 403);
        abort_unless($quote->status === Quote::SENT && $rfq->isOpen(), 403);
        abort_if($quote->isExpired(), 403);

        $order = DB::transaction(function () use ($quote, $rfq, $user) {
            $totals = $quote->totals();

            $order = Order::create([
                'rfq_id' => $rfq->id,
                'quote_id' => $quote->id,
                'buyer_id' => $user->id,
                'supplier_id' => $rfq->supplier_id,
                'product_id' => $rfq->product_id,
                'product_name' => $rfq->product?->name ?? 'Listing',
                'quantity' => $totals['quantity'],
                'unit' => $rfq->unit,
                'unit_price' => $totals['unit'],
                'subtotal' => $totals['subtotal'],
                'fee_percent' => Pricing::feePercent(),
                'fee' => $totals['fee'],
                'tax_percent' => Pricing::taxPercent(),
                'tax' => $totals['tax'],
                'total' => $totals['total'],
                'currency' => 'USD',
                'status' => Order::CONFIRMED,
            ]);

            $quote->forceFill(['status' => Quote::ACCEPTED, 'accepted_at' => now()])->save();
            $rfq->forceFill(['status' => Rfq::ACCEPTED])->save();

            return $order;
        });

        session()->flash('status', __('ui.quote.accepted', ['reference' => $order->reference]));

        $this->redirectRoute('account.orders.show', $order);
    }

    public function cancel(int $rfqId): void
    {
        $rfq = Rfq::query()->findOrFail($rfqId);

        abort_unless($rfq->buyer_id === auth()->id(), 403);
        abort_unless($rfq->isOpen(), 403);

        $rfq->forceFill(['status' => Rfq::CANCELLED])->save();

        session()->flash('status', __('ui.quote.cancelled', ['reference' => $rfq->reference]));
    }

    public function render(): View
    {
        $rfqs = Rfq::query()
            ->with(['product', 'supplier', 'destinationCountry', 'quote'])
            ->forBuyer(auth()->user())
            ->latest()
            ->get();

        return view('livewire.public.quotes.buyer-index', [
            'rfqs' => $rfqs,
            'feePercent' => Pricing::feePercent(),
            'taxPercent' => Pricing::taxPercent(),
        ])->title(__('ui.quote.buyer_title'));
    }
}
