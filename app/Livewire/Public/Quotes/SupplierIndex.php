<?php

namespace App\Livewire\Public\Quotes;

use App\Models\Quote;
use App\Models\Rfq;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * The supplier's side: the requests that arrived for this account's listings,
 * and the form that answers one with a price and a lead time.
 */
#[Layout('layouts.app')]
class SupplierIndex extends Component
{
    public ?int $answering = null;

    public string $unitPrice = '';

    public string $leadTime = '';

    public string $validUntil = '';

    public string $reply = '';

    public function answer(int $rfqId): void
    {
        $rfq = $this->rfqFor($rfqId);
        $quote = $rfq->quote;

        $this->answering = $rfq->id;
        $this->unitPrice = $quote !== null ? (string) (float) $quote->unit_price : (string) (float) $rfq->product->price_min;
        $this->leadTime = (string) ($quote?->lead_time_days ?? $rfq->product->lead_time_days ?? 14);
        $this->validUntil = $quote?->valid_until?->toDateString() ?? now()->addDays(14)->toDateString();
        $this->reply = (string) ($quote?->message ?? '');
        $this->resetValidation();
    }

    public function save(): void
    {
        $rfq = $this->rfqFor((int) $this->answering);

        $data = $this->validate([
            'unitPrice' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'leadTime' => ['required', 'integer', 'min:1', 'max:365'],
            'validUntil' => ['nullable', 'date', 'after:today'],
            'reply' => ['nullable', 'string', 'max:2000'],
        ]);

        $quote = Quote::updateOrCreate(
            ['rfq_id' => $rfq->id],
            [
                'supplier_id' => $rfq->supplier_id,
                'quantity' => $rfq->quantity,
                'unit_price' => round((float) $data['unitPrice'], 2),
                'lead_time_days' => (int) $data['leadTime'],
                'valid_until' => $data['validUntil'] ?: null,
                'message' => $data['reply'] !== '' ? $data['reply'] : null,
                'status' => Quote::SENT,
            ],
        );

        if ($rfq->status === Rfq::OPEN) {
            $rfq->forceFill(['status' => Rfq::QUOTED])->save();
        }

        $this->answering = null;
        $this->reset(['unitPrice', 'leadTime', 'validUntil', 'reply']);

        session()->flash('status', __('ui.quote.answered', ['reference' => $rfq->reference]));
    }

    private function rfqFor(int $rfqId): Rfq
    {
        $supplier = $this->supplier();

        abort_if($supplier === null, 403);

        return Rfq::query()
            ->with(['product', 'buyer', 'quote', 'destinationCountry'])
            ->where('supplier_id', $supplier->id)
            ->findOrFail($rfqId);
    }

    private function supplier(): ?Supplier
    {
        return auth()->user()?->supplier;
    }

    public function render(): View
    {
        $supplier = $this->supplier();

        $rfqs = $supplier === null
            ? collect()
            : Rfq::query()
                ->with(['product', 'buyer', 'quote', 'destinationCountry'])
                ->where('supplier_id', $supplier->id)
                ->latest()
                ->get();

        return view('livewire.public.quotes.supplier-index', [
            'supplier' => $supplier,
            'rfqs' => $rfqs,
        ])->title(__('ui.quote.supplier_title'));
    }
}
