<?php

namespace App\Services\Shopping;

use App\Models\ShoppingDocument;
use App\Models\ShoppingOrder;
use App\Models\ShoppingProduct;
use App\Models\ShoppingSupplier;
use App\Models\TenantProfile;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PurchaseOrders
{
    public function checkout(array $cart, string $operation, User $user, ?string $notes): array
    {
        $supplierIds = ShoppingProduct::whereKey(array_keys($cart))->distinct()->pluck('supplier_id')->all();

        return DB::transaction(function () use ($cart, $operation, $user, $notes, $supplierIds) {
            $suppliers = ShoppingSupplier::whereKey($supplierIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $products = ShoppingProduct::whereKey(array_keys($cart))->orderBy('id')->lockForUpdate()->get();
            $existing = ShoppingOrder::where('checkout', $operation)->with('documents')->get();
            if ($existing->isNotEmpty()) {
                return $existing->pluck('documents')->flatten()->where('kind', 'order')->all();
            }
            if (! $cart || $products->count() !== count($cart)) {
                $this->invalid('Il carrello è vuoto o contiene articoli non disponibili.');
            }

            $profile = TenantProfile::first();
            $requester = [
                'name' => $profile?->company_name ?: ($profile?->name ?: $user->name),
                'address' => implode(', ', array_filter([$profile?->address, $profile?->postcode, $profile?->city, $profile?->province])),
                'contact' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ];
            if (! $profile?->address) {
                $this->invalid('Completa l’indirizzo del locale nel profilo prima di confermare.');
            }

            $documents = [];
            foreach ($products->groupBy('supplier_id') as $supplierId => $group) {
                $supplier = $suppliers[$supplierId];
                if (! $supplier->active || ! $supplier->email) {
                    $this->invalid("Verifica che {$supplier->name} sia attivo e abbia un indirizzo email per gli ordini.");
                }

                $lines = [];
                foreach ($group as $product) {
                    $quantity = $cart[$product->id];
                    $this->validateQuantity($product, $quantity);
                    $lines[] = [
                        ...$product->only(['product_id', 'name', 'unit_name', 'pack_quantity', 'price', 'vat']),
                        'quantity' => $quantity,
                    ];
                }

                $order = ShoppingOrder::create([
                    'uuid' => Str::uuid()->toString(),
                    'checkout' => $operation,
                    'supplier_id' => $supplier->id,
                    'supplier_name' => $supplier->name,
                    'requester' => $requester,
                    'lines' => $lines,
                    'notes' => $notes,
                ]);
                $documents[] = $this->document($order, 'order', Str::uuid()->toString(), $supplier->email);
            }

            return $documents;
        }, 3);
    }

    public function validateQuantity(ShoppingProduct $product, int $quantity): void
    {
        if (! $product->active || $quantity < $product->minimum_order_quantity ||
            ($product->stock_quantity !== null && $quantity > $product->stock_quantity)) {
            $this->invalid("Quantità non disponibile o inferiore al minimo per {$product->name}.");
        }
    }

    public function remaining(ShoppingOrder $order): array
    {
        $remaining = array_column($order->lines, 'quantity');
        foreach ($order->documents->where('kind', 'receipt') as $document) {
            foreach ($document->receipt as $row) {
                $remaining[$row['line']] -= $row['received'] + $row['missing'];
            }
        }

        return $remaining;
    }

    public function receive(ShoppingOrder $order, string $operation, array $input): ShoppingDocument
    {
        return DB::transaction(function () use ($order, $operation, $input) {
            $order = ShoppingOrder::whereKey($order->id)->lockForUpdate()->firstOrFail()->load('documents', 'supplier');
            $existing = $order->documents->firstWhere('operation', $operation);
            if ($existing) {
                return $existing;
            }
            $recipient = $order->supplier->email;
            if (! $recipient) {
                $this->invalid('Configura l’email del fornitore prima di registrare lo scarico.');
            }

            $receipt = [];
            foreach ($this->remaining($order) as $line => $remaining) {
                $item = $input[$line] ?? [];
                $received = (int) ($item['received'] ?? 0);
                $missing = (int) ($item['missing'] ?? 0);
                $damaged = (int) ($item['damaged'] ?? 0);
                $note = $item['note'] ?? null;
                if ($received + $missing > $remaining || $damaged > $received) {
                    $this->invalid("Verifica quantità residue e danneggiate per {$order->lines[$line]['name']}.");
                }
                if ($remaining > 0) {
                    $receipt[] = compact('line', 'received', 'missing', 'damaged', 'note', 'remaining');
                }
            }

            if (! collect($receipt)->contains(fn ($row) => $row['received'] || $row['missing'])) {
                $this->invalid('Indica almeno una quantità ricevuta o mancante.');
            }

            return $this->document($order, 'receipt', $operation, $recipient, $receipt);
        }, 3);
    }

    private function document(ShoppingOrder $order, string $kind, string $operation, string $recipient, ?array $receipt = null): ShoppingDocument
    {
        return $order->documents()->create([
            'uuid' => Str::uuid()->toString(), 'link_key' => Str::uuid()->toString(),
            'operation' => $operation, 'kind' => $kind, 'recipient' => $recipient, 'receipt' => $receipt,
        ]);
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['order' => $message]);
    }

    public function agenda(ShoppingSupplier $supplier, CarbonImmutable $now): array
    {
        $entries = [];
        foreach ($supplier->schedule as $weekday => $rule) {
            $delivery = $now->startOfDay()->addDays(((int) $weekday - $now->dayOfWeekIso + 7) % 7);
            $deadline = $delivery->subDays($rule['lead_days'])->setTimeFromTimeString($rule['cutoff']);
            if ($deadline->lessThanOrEqualTo($now)) {
                $delivery = $delivery->addWeek();
                $deadline = $deadline->addWeek();
            }
            $entries[] = compact('supplier', 'delivery', 'deadline');
        }

        return $entries;
    }
}
