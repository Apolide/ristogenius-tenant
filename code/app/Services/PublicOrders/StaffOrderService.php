<?php

namespace App\Services\PublicOrders;

use App\Models\Customer;
use App\Models\CustomerOrderNeighborhood;
use App\Models\Order;
use App\Models\User;
use App\Rules\ValidPhoneNumber;
use App\Services\CustomerLanguageService;
use App\Services\Orders\OrderPricingService;
use App\Services\Orders\OrderService;
use App\Services\Personnel\PersonnelPermissionsService as Permissions;
use App\Services\PhoneNumberService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use libphonenumber\PhoneNumberUtil;

class StaffOrderService
{
    public function priceLines(array $lines): array
    {
        Validator::make(['lines' => $lines], ['lines' => 'required|array|list|min:1|max:100', 'lines.*' => 'array', 'lines.*.quantity' => 'required|integer|min:1|max:100'])->validate();

        $quotes = [];
        $subtotal = 0;
        foreach ($lines as $line) {
            try {
                // Both off-premises modes use the same catalog restrictions.
                $quote = app(OrderPricingService::class)->quote($line, fulfillment: 'pickup');
            } catch (ModelNotFoundException) {
                throw ValidationException::withMessages(['lines' => __('customer_orders.create.product_unavailable')]);
            }
            $quotes[] = $quote;
            $subtotal += $quote['attributes']['quantity'] * $quote['attributes']['unit_price_cents'];
        }

        return ['lines' => $quotes, 'subtotal' => $subtotal];
    }

    public function create(string $id, array $details, array $lines, string $customerId, array $newCustomer, ?int $expectedTotal): Order
    {
        app(OrderService::class)->authorize(Permissions::CUSTOMER_ORDERS);

        try {
            return DB::transaction(function () use ($id, $details, $lines, $customerId, $newCustomer, $expectedTotal) {
                // Serialize submissions by this operator so retries return the same order.
                User::lockForUpdate()->findOrFail(auth()->id());
                if ($existing = Order::find($id)) {
                    abort_unless($existing->created_by == auth()->id() && $existing->source === 'staff'
                        && in_array($existing->fulfillment, ['pickup', 'delivery'], true), 403);

                    return $existing;
                }

                $data = Validator::make($details, [
                    'type' => 'required|in:pickup,delivery',
                    'date' => 'required|date_format:Y-m-d|after_or_equal:today',
                    'time' => 'required|date_format:H:i',
                    'notes' => 'nullable|string|max:2000',
                    'address' => 'exclude_unless:type,delivery|required|string|max:500',
                    'neighborhood' => 'exclude_unless:type,delivery|nullable|integer',
                ])->validate();

                $priced = $this->priceLines($lines);
                $delivery = $data['type'] === 'delivery';
                $fee = $delivery ? app(OrderingSettings::class)->deliveryFee($priced['subtotal']) : 0;
                $neighborhood = $delivery ? $this->neighborhood($data['neighborhood'] ?? null) : null;
                if ($expectedTotal !== $priced['subtotal'] + $fee) {
                    throw ValidationException::withMessages(['order' => __('public_orders.messages.the_total_changed_check_the_summary_and_confirm_again')]);
                }
                $customer = $customerId === '' ? $this->createCustomer($newCustomer) : Customer::findOrFail($customerId);
                $name = $customer->display_name ?: trim($customer->firstname . ' ' . $customer->lastname);
                $language = $customer->lang ?: 'it';
                $order = Order::create([
                    'id' => $id,
                    'reference' => 'OC' . now()->format('ymd') . '-' . strtoupper(Str::random(8)),
                    'source' => 'staff',
                    'created_by' => auth()->id(),
                    'status' => 'open',
                    'fulfillment' => $data['type'],
                    'fulfillment_status' => 'accepted',
                    'service_date' => $data['date'],
                    'requested_at' => $data['date'] . ' ' . $data['time'] . ':00',
                    'covers' => 0,
                    'cover_price_cents' => 0,
                    'customer_id' => $customer->id,
                    'customer_name' => $name,
                    'customer_language' => $language,
                    'customer_phone' => $customer->phone,
                    'customer_email' => $customer->email,
                    'customer_notes' => $data['notes'] ?? '',
                    'delivery_address' => $data['address'] ?? null,
                    'delivery_neighborhood' => $neighborhood,
                    'delivery_fee_cents' => $fee,
                    'payment_method' => 'cash',
                ]);
                $course = $order->courses()->create([
                    'number' => 1,
                    'customer_id' => $customer->id,
                    'customer_name' => $name,
                    'customer_language' => $language,
                ]);
                foreach ($priced['lines'] as $line) {
                    app(OrderPricingService::class)->append($course, $line);
                }
                $order->events()->create(['user_id' => auth()->id(), 'action' => 'opened']);
                app(OrderNotifications::class)->status($order, 'accepted');

                return $order;
            }, 3);
        } catch (UniqueConstraintViolationException $exception) {
            if ($customerId === '') {
                $this->validateCustomer($newCustomer);
            }

            throw $exception;
        }
    }

    private function neighborhood(?int $id): ?string
    {
        $active = CustomerOrderNeighborhood::where('active', true);
        $neighborhood = $id !== null ? (clone $active)->find($id) : null;
        if (!$neighborhood && ($id !== null || $active->exists())) {
            throw ValidationException::withMessages(['neighborhood' => __('customer_orders.messages.select_a_served_neighborhood')]);
        }

        return $neighborhood?->name;
    }

    private function createCustomer(array $contact): Customer
    {
        $data = $this->validateCustomer($contact);

        return Customer::create($data + [
            'display_name' => trim($data['firstname'] . ' ' . ($data['lastname'] ?? '')),
            'registration_source' => 'backoffice',
            'lang' => app(CustomerLanguageService::class)->default(),
        ]);
    }

    private function validateCustomer(array $contact): array
    {
        $data = Validator::make($contact, [
            'firstname' => 'required|string|max:100',
            'lastname' => 'nullable|string|max:100',
            'email' => 'nullable|required_without:phone|email|max:255|unique:customers,email',
            'phone' => ['nullable', 'required_without:email', 'string', 'max:25', new ValidPhoneNumber($contact['phone_region'] ?? 'IT')],
            'phone_region' => ['required_with:phone', Rule::in(PhoneNumberUtil::getInstance()->getSupportedRegions())],
        ])->validate();

        $data['phone'] = app(PhoneNumberService::class)->normalize($data['phone'] ?? null, $data['phone_region'] ?? 'IT');
        Validator::make($data, ['phone' => 'nullable|unique:customers,phone'])->validate();
        unset($data['phone_region']);

        return $data;
    }
}
