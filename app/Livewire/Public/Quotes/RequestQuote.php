<?php

namespace App\Livewire\Public\Quotes;

use App\Models\Country;
use App\Models\Product;
use App\Models\Rfq;
use App\Support\Pricing;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * The buyer's side of the spine: pick a quantity and a destination market, then
 * send the request to the supplier behind the listing.
 */
#[Layout('layouts.app')]
class RequestQuote extends Component
{
    public Product $product;

    public int $quantity = 1;

    public ?int $countryId = null;

    public string $message = '';

    public function mount(Product $product): void
    {
        abort_unless($product->status === 'published', 404);

        $this->product = $product->load(['supplier.country', 'category', 'destinations.country']);
        $this->quantity = (int) $product->moq;
        $this->countryId = Country::query()->where('code', session('country_code'))->value('id');
    }

    public function send(): void
    {
        $user = auth()->user();

        abort_if($user === null, 403);

        if ($user->sellsFor($this->product->supplier)) {
            $this->addError('quantity', __('ui.quote.own_listing'));

            return;
        }

        $data = $this->validate([
            'quantity' => ['required', 'integer', 'min:'.$this->product->moq],
            'countryId' => ['nullable', 'integer', 'exists:countries,id'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $rfq = Rfq::create([
            'product_id' => $this->product->id,
            'buyer_id' => $user->id,
            'supplier_id' => $this->product->supplier_id,
            'quantity' => $data['quantity'],
            'unit' => $this->product->unit,
            'destination_country_id' => $data['countryId'],
            'message' => $data['message'] !== '' ? $data['message'] : null,
            'status' => Rfq::OPEN,
        ]);

        session()->flash('status', __('ui.quote.sent', ['reference' => $rfq->reference]));

        $this->redirectRoute('account.quotes');
    }

    public function render(): View
    {
        // Never price below the listing's minimum order: a quantity under the MOQ
        // is not a deal the supplier can accept, so the estimate shows the floor.
        $pricedQuantity = max((int) $this->quantity, (int) $this->product->moq);
        $totals = Pricing::orderTotals((float) $this->product->price_min, $pricedQuantity);

        return view('livewire.public.quotes.request-quote', [
            'totals' => $totals,
            'belowMinimum' => (int) $this->quantity < (int) $this->product->moq,
            'feePercent' => Pricing::feePercent(),
            'taxPercent' => Pricing::taxPercent(),
            'countries' => Country::query()->active()->ordered()->get(),
        ])->title(__('ui.quote.request_title', ['product' => $this->product->displayName()]));
    }
}
