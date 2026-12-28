<?php

namespace Tests\Feature;

use App\Livewire\Public\Quotes\BuyerIndex;
use App\Livewire\Public\Quotes\RequestQuote;
use App\Livewire\Public\Quotes\SupplierIndex;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use App\Models\Rfq;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * The spine: a buyer asks for a quote, the supplier answers with a price and a
 * lead time, the platform fee and tax land on the quote total, and accepting
 * the quote produces an order.
 */
class QuoteFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function buyer(): User
    {
        return User::query()->where('email', 'buyer@b2b.test')->firstOrFail();
    }

    private function trader(): User
    {
        return User::query()->where('email', 'trader@b2b.test')->firstOrFail();
    }

    private function listing(): Product
    {
        return Product::query()->where('slug', 'poplin-shirting-120-gsm')->firstOrFail();
    }

    public function test_the_seeded_trader_answers_for_its_own_supplier(): void
    {
        $trader = $this->trader();

        $this->assertNotNull($trader->supplier_id);
        $this->assertSame('Alexandria Cotton Mills', $trader->supplier?->name);
        $this->assertTrue($trader->canBuy());
        $this->assertTrue($trader->canSell());
    }

    public function test_a_guest_is_sent_to_sign_in_before_requesting_a_quote(): void
    {
        $this->get(route('rfq.create', $this->listing()))->assertRedirect(route('login'));
    }

    public function test_a_buyer_requests_a_quote_from_a_listing(): void
    {
        $product = $this->listing();

        Livewire::actingAs($this->buyer())
            ->test(RequestQuote::class, ['product' => $product])
            ->set('quantity', 5000)
            ->set('message', 'Greige poplin, 5,000 m for a shirting programme.')
            ->call('send')
            ->assertHasNoErrors()
            ->assertRedirect(route('account.quotes'));

        $rfq = Rfq::query()->firstOrFail();

        $this->assertSame(5000, $rfq->quantity);
        $this->assertSame('metre', $rfq->unit);
        $this->assertSame(Rfq::OPEN, $rfq->status);
        $this->assertSame($product->supplier_id, $rfq->supplier_id);
        $this->assertSame($this->buyer()->id, $rfq->buyer_id);
        $this->assertStringStartsWith('RFQ-', $rfq->reference);
    }

    public function test_a_quantity_below_the_minimum_order_is_rejected(): void
    {
        Livewire::actingAs($this->buyer())
            ->test(RequestQuote::class, ['product' => $this->listing()])
            ->set('quantity', 10)
            ->call('send')
            ->assertHasErrors('quantity');

        $this->assertSame(0, Rfq::query()->count());
    }

    public function test_a_supplier_cannot_request_a_quote_on_its_own_listing(): void
    {
        Livewire::actingAs($this->trader())
            ->test(RequestQuote::class, ['product' => $this->listing()])
            ->call('send')
            ->assertHasErrors('quantity');

        $this->assertSame(0, Rfq::query()->count());
    }

    private function openRfq(): Rfq
    {
        Livewire::actingAs($this->buyer())
            ->test(RequestQuote::class, ['product' => $this->listing()])
            ->set('quantity', 5000)
            ->call('send');

        return Rfq::query()->firstOrFail();
    }

    public function test_the_supplier_answers_with_a_price_and_a_lead_time(): void
    {
        $rfq = $this->openRfq();

        Livewire::actingAs($this->trader())
            ->test(SupplierIndex::class)
            ->call('answer', $rfq->id)
            ->set('unitPrice', '2.60')
            ->set('leadTime', '21')
            ->set('reply', 'FOB Alexandria, 21 days.')
            ->call('save')
            ->assertHasNoErrors();

        $quote = Quote::query()->firstOrFail();

        $this->assertSame($rfq->id, $quote->rfq_id);
        $this->assertSame('2.60', $quote->unit_price);
        $this->assertSame(21, $quote->lead_time_days);
        $this->assertSame(Quote::SENT, $quote->status);
        $this->assertSame(Rfq::QUOTED, $rfq->fresh()->status);
    }

    public function test_another_vendor_cannot_see_or_answer_someone_elses_request(): void
    {
        $rfq = $this->openRfq();
        $other = User::factory()->create(['supplier_id' => Supplier::query()->where('slug', 'nile-delta-farms')->value('id')]);
        $other->syncRoles(['buyer', 'vendor']);

        Livewire::actingAs($other)
            ->test(SupplierIndex::class)
            ->call('answer', $rfq->id)
            // Scoped to the vendor's own supplier, so the request is not even visible.
            ->assertNotFound();

        $this->assertSame(0, Quote::query()->count());
    }

    public function test_the_platform_fee_and_tax_apply_to_the_quote_total(): void
    {
        $rfq = $this->openRfq();

        $quote = Quote::create([
            'rfq_id' => $rfq->id,
            'supplier_id' => $rfq->supplier_id,
            'quantity' => 5000,
            'unit_price' => 2.60,
            'lead_time_days' => 21,
            'status' => Quote::SENT,
        ]);

        $totals = $quote->totals();

        $this->assertSame(13000.0, $totals['subtotal']);
        $this->assertSame(325.0, $totals['fee']);   // 2.5%
        $this->assertSame(1820.0, $totals['tax']);  // 14%
        $this->assertSame(15145.0, $totals['total']);
    }

    public function test_accepting_a_quote_creates_an_order_and_closes_the_request(): void
    {
        $rfq = $this->openRfq();

        $quote = Quote::create([
            'rfq_id' => $rfq->id,
            'supplier_id' => $rfq->supplier_id,
            'quantity' => 5000,
            'unit_price' => 2.60,
            'lead_time_days' => 21,
            'status' => Quote::SENT,
        ]);

        Livewire::actingAs($this->buyer())
            ->test(BuyerIndex::class)
            ->call('accept', $quote->id)
            ->assertHasNoErrors();

        $order = Order::query()->firstOrFail();

        $this->assertSame('13000.00', $order->subtotal);
        $this->assertSame('325.00', $order->fee);
        $this->assertSame('1820.00', $order->tax);
        $this->assertSame('15145.00', $order->total);
        $this->assertSame(2.5, (float) $order->fee_percent);
        $this->assertSame(14.0, (float) $order->tax_percent);
        $this->assertSame(Order::CONFIRMED, $order->status);
        $this->assertSame(Quote::ACCEPTED, $quote->fresh()->status);
        $this->assertSame(Rfq::ACCEPTED, $rfq->fresh()->status);
        $this->assertStringStartsWith('ORD-', $order->reference);
    }

    public function test_a_buyer_cannot_accept_another_buyers_quote(): void
    {
        $rfq = $this->openRfq();

        $quote = Quote::create([
            'rfq_id' => $rfq->id,
            'supplier_id' => $rfq->supplier_id,
            'quantity' => 5000,
            'unit_price' => 2.60,
            'lead_time_days' => 21,
            'status' => Quote::SENT,
        ]);

        $intruder = User::factory()->create();
        $intruder->syncRoles(['buyer']);

        Livewire::actingAs($intruder)
            ->test(BuyerIndex::class)
            ->call('accept', $quote->id)
            ->assertForbidden();

        $this->assertSame(0, Order::query()->count());
    }

    public function test_the_order_page_is_visible_to_both_parties_only(): void
    {
        $rfq = $this->openRfq();

        $quote = Quote::create([
            'rfq_id' => $rfq->id,
            'supplier_id' => $rfq->supplier_id,
            'quantity' => 5000,
            'unit_price' => 2.60,
            'lead_time_days' => 21,
            'status' => Quote::SENT,
        ]);

        Livewire::actingAs($this->buyer())->test(BuyerIndex::class)->call('accept', $quote->id);
        $order = Order::query()->firstOrFail();

        $this->actingAs($this->buyer())->get(route('account.orders.show', $order))->assertOk();
        $this->actingAs($this->trader())->get(route('account.orders.show', $order))->assertOk();

        $outsider = User::factory()->create();
        $outsider->syncRoles(['buyer']);
        $this->actingAs($outsider)->get(route('account.orders.show', $order))->assertForbidden();
    }
}
