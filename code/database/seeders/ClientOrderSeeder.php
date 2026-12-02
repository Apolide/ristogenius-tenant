<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\DigitalMenuCategory;
use App\Models\Order;
use App\Services\Orders\OrderPricingService;
use App\Services\PublicOrders\OrderingSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientOrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::query()->orderBy('email')->orderBy('id')->limit(10)->get();
        if ($customers->isEmpty()) {
            $this->command?->warn('ClientOrderSeeder skipped: no customers are available.');

            return;
        }

        $products = DigitalMenuCategory::query()
            ->where('is_enabled', true)
            ->whereHas('menu', fn ($query) => $query->where('is_visible', true)->where('is_published', true))
            ->with(['products' => fn ($query) => $query->wherePivot('is_visible', true)
                ->where('is_active', true)->where('disallow_takeaway', false)])
            ->orderBy('id')
            ->get()
            ->flatMap(fn ($category) => $category->products->map(fn ($product) => [
                'category_id' => $category->id,
                'product_id' => $product->id,
            ]))
            ->unique('product_id')
            ->values();

        if ($products->isEmpty()) {
            $this->command?->warn('ClientOrderSeeder skipped: no published takeaway products are available.');

            return;
        }

        $pricing = app(OrderPricingService::class);
        $settings = app(OrderingSettings::class);
        $deliveryMinimum = $settings->get()['delivery_minimum_cents'];
        $now = now();
        $today = $now->copy()->startOfDay();

        foreach (range(-2, 2) as $dayOffset) {
            $date = $today->copy()->addDays($dayOffset);

            foreach (['pickup' => '12:30', 'delivery' => '19:30'] as $fulfillment => $time) {
                $delivery = $fulfillment === 'delivery';
                $index = ($dayOffset + 2) * 2 + (int) $delivery;
                $customer = $customers[$index % $customers->count()];
                $reference = 'OC-DEMO-' . $date->format('Ymd') . '-' . strtoupper($fulfillment);
                $requestedAt = $date->copy()->setTimeFromTimeString($time);
                $submittedAt = $requestedAt->copy()->subHour()->min($now);
                $language = $customer->lang ?: 'it';
                $name = $customer->display_name ?: $customer->firstname;
                $fulfillmentStatus = $dayOffset < 0 ? 'completed' : ($delivery ? 'received' : 'accepted');

                DB::transaction(function () use ($pricing, $settings, $deliveryMinimum, $products, $index, $customer, $name, $language, $reference, $requestedAt, $submittedAt, $fulfillment, $fulfillmentStatus, $delivery): void {
                    if (Order::query()->where('reference', $reference)->exists()) {
                        return;
                    }

                    $minimum = $delivery ? $deliveryMinimum : 0;
                    $quote = null;
                    for ($offset = 0; $offset < $products->count(); $offset++) {
                        $product = $products[($index + $offset) % $products->count()];
                        $candidate = $pricing->quote($product + ['quantity' => 2], fulfillment: $fulfillment, language: $language);
                        $unitPrice = $candidate['attributes']['unit_price_cents'];
                        if ($minimum > 100 * $unitPrice) {
                            continue;
                        }

                        if ($minimum > 2 * $unitPrice) {
                            $candidate['attributes']['quantity'] = intdiv($minimum - 1, $unitPrice) + 1;
                        }
                        $quote = $candidate;
                        break;
                    }

                    if ($quote === null) {
                        $this->command?->warn("ClientOrderSeeder skipped {$reference}: no product can reach the delivery minimum within 100 units.");

                        return;
                    }

                    $subtotal = $quote['attributes']['quantity'] * $quote['attributes']['unit_price_cents'];

                    $order = Order::query()->firstOrCreate(['reference' => $reference], [
                        'source' => 'customer',
                        'status' => 'open',
                        'fulfillment' => $fulfillment,
                        'fulfillment_status' => $fulfillmentStatus,
                        'service_date' => $requestedAt->toDateString(),
                        'requested_at' => $requestedAt,
                        'customer_id' => $customer->id,
                        'customer_name' => $name,
                        'customer_language' => $language,
                        'customer_email' => $customer->email,
                        'customer_phone' => $customer->phone,
                        'covers' => 0,
                        'cover_price_cents' => 0,
                        'payment_method' => 'cash',
                        'delivery_address' => $delivery ? 'Via Roma 10 (indirizzo demo)' : null,
                        'delivery_fee_cents' => $delivery ? $settings->deliveryFee($subtotal) : 0,
                        'created_at' => $submittedAt,
                    ]);

                    if (!$order->wasRecentlyCreated) {
                        return;
                    }

                    $course = $order->courses()->create([
                        'number' => 1,
                        'customer_id' => $customer->id,
                        'customer_name' => $name,
                        'customer_language' => $language,
                        'created_at' => $submittedAt,
                    ]);
                    $quote['attributes']['created_at'] = $submittedAt;
                    $pricing->append($course, $quote);
                    $order->events()->create([
                        'action' => 'customer_submitted',
                        'details' => ['course' => $course->number, 'customer' => $name],
                        'created_at' => $submittedAt,
                    ]);
                });
            }
        }

        $this->command?->info('Finished seeding demo customer orders.');
    }
}
