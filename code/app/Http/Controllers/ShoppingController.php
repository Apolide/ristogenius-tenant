<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\DigitalMenuIngredient;
use App\Models\ShoppingDocument;
use App\Models\ShoppingOrder;
use App\Models\ShoppingProduct;
use App\Models\ShoppingSupplier;
use App\Services\Shopping\PriceList;
use App\Services\Shopping\PurchaseOrders;
use App\Services\Shopping\SupplierDelivery;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ShoppingController extends Controller
{
    public function suppliers(Request $request)
    {
        $search = $request->validate(['q' => 'nullable|string|max:100'])['q'] ?? '';
        $suppliers = ShoppingSupplier::when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->withCount('products')->orderBy('name')->paginate(25)->withQueryString();

        return view('shopping.suppliers', compact('suppliers', 'search'));
    }

    public function supplierForm(?ShoppingSupplier $supplier = null)
    {
        return view('shopping.supplier-form', [
            'supplier' => $supplier ?? new ShoppingSupplier(['active' => true, 'language' => 'it']),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function saveSupplier(Request $request, ?ShoppingSupplier $supplier = null)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email:rfc|max:255',
            'phone' => 'nullable|string|max:40',
            'agent' => 'nullable|string|max:255',
            'agent_phone' => 'nullable|string|max:40',
            'carrier_phone' => 'nullable|string|max:40',
            'language' => 'required|in:it,en,de,gr',
            'departments' => 'sometimes|array',
            'departments.*' => 'uuid|distinct|exists:departments,id',
            'schedule' => 'sometimes|array:1,2,3,4,5,6,7',
            'schedule.*' => 'array:enabled,lead_days,cutoff',
            'schedule.*.enabled' => 'sometimes|boolean',
            'schedule.*.lead_days' => 'required_if:schedule.*.enabled,1|nullable|integer|between:0,6',
            'schedule.*.cutoff' => 'required_if:schedule.*.enabled,1|nullable|date_format:H:i',
        ]);
        $data['schedule'] = collect($data['schedule'] ?? [])->filter(fn ($rule) => ! empty($rule['enabled']))->all();
        $data['departments'] ??= [];
        $data['active'] = $request->boolean('active');
        $data['official'] = $request->boolean('official');
        ($supplier ?? new ShoppingSupplier)->fill($data)->save();

        return to_route('shopping.suppliers')->with('status', 'Fornitore salvato.');
    }

    public function products(Request $request)
    {
        $filters = $request->validate(['q' => 'nullable|string|max:100', 'supplier' => 'nullable|integer', 'buy' => 'sometimes|boolean']);
        $search = $filters['q'] ?? '';
        $selected = $filters['supplier'] ?? null;
        $buy = $request->boolean('buy');
        $products = ShoppingProduct::with('supplier', 'ingredient')
            ->when($selected, fn ($query) => $query->where('supplier_id', $selected))
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")->orWhere('product_id', 'like', "%{$search}%")))
            ->when($buy, fn ($query) => $query->where('active', true)->whereHas('supplier', fn ($query) => $query->where('active', true)))
            ->orderBy('name')->paginate(25)->withQueryString();
        $suppliers = ShoppingSupplier::orderBy('name')->get();

        return view('shopping.products', compact('products', 'suppliers', 'search', 'selected', 'buy'));
    }

    public function productForm(?ShoppingProduct $product = null)
    {
        return view('shopping.product-form', [
            'product' => $product ?? new ShoppingProduct([
                'supplier_id' => request()->integer('supplier') ?: null,
                'active' => true, 'pack_quantity' => 1, 'minimum_order_quantity' => 1,
            ]),
            'suppliers' => ShoppingSupplier::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'ingredients' => DigitalMenuIngredient::all()->sortBy(fn (DigitalMenuIngredient $ingredient) => $ingredient->translatedName(), SORT_NATURAL | SORT_FLAG_CASE),
        ]);
    }

    public function saveProduct(Request $request, ?ShoppingProduct $product = null)
    {
        $supplier = $product?->supplier ?? ShoppingSupplier::findOrFail($request->validate([
            'supplier_id' => 'required|integer|exists:shopping_suppliers,id',
        ])['supplier_id']);

        DB::transaction(function () use ($request, $product, $supplier) {
            ShoppingSupplier::whereKey($supplier->id)->lockForUpdate()->firstOrFail();
            $unique = Rule::unique('shopping_products', 'product_id')->where('supplier_id', $supplier->id);
            if ($product) {
                $unique->ignore($product->id);
            }
            $data = $request->validate([
                ...PriceList::rules(),
                'product_id' => ['required', 'string', 'max:100', $unique],
                'department_id' => 'nullable|uuid|exists:departments,id',
                'ingredient_id' => 'nullable|uuid|exists:digital_menu_ingredients,id',
            ]);
            ($product ?? new ShoppingProduct(['supplier_id' => $supplier->id]))
                ->fill([...$data, 'active' => $request->boolean('active')])->save();
        }, 3);

        return to_route('shopping.products', ['supplier' => $supplier->id])->with('status', 'Prodotto salvato.');
    }

    public function import(Request $request)
    {
        return view('shopping.import', [
            'suppliers' => ShoppingSupplier::orderBy('name')->get(),
            'preview' => $request->session()->get('shopping.import'),
        ]);
    }

    public function template()
    {
        return response(implode(',', [...PriceList::REQUIRED, ...PriceList::OPTIONAL])."\nP001,Pomodori,3.50,Ortofrutta,kg,2.5,1,,4\n", 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="modello-listino.csv"',
        ]);
    }

    public function previewImport(Request $request, PriceList $importer)
    {
        $request->session()->forget('shopping.import');
        $data = $request->validate([
            'supplier_id' => 'required|integer|exists:shopping_suppliers,id',
            'file' => 'required|file|max:2048|extensions:csv',
        ]);
        $supplier = ShoppingSupplier::findOrFail($data['supplier_id']);
        $rows = $importer->parse($data['file']->getRealPath());
        $request->session()->put('shopping.import', [
            'token' => Str::uuid()->toString(),
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->name,
            'rows' => $rows,
            'changes' => $importer->changes($supplier, $rows),
        ]);

        return to_route('shopping.import');
    }

    public function confirmImport(Request $request, PriceList $importer)
    {
        $token = $request->validate(['token' => 'required|uuid'])['token'];
        $preview = $request->session()->get('shopping.import');
        if (! $preview || ! hash_equals($preview['token'], $token)) {
            throw ValidationException::withMessages(['file' => 'Carica il listino per generare una nuova anteprima.']);
        }

        $applied = DB::transaction(function () use ($preview, $importer) {
            $supplier = ShoppingSupplier::whereKey($preview['supplier_id'])->lockForUpdate()->firstOrFail();
            if ($importer->changes($supplier, $preview['rows']) !== $preview['changes']) {
                return false;
            }
            $importer->apply($supplier, $preview['rows']);

            return true;
        }, 3);
        $request->session()->forget('shopping.import');

        return $applied
            ? to_route('shopping.products', ['supplier' => $preview['supplier_id']])->with('status', 'Listino importato.')
            : to_route('shopping.import')->withErrors(['file' => 'Il listino è cambiato. Ricarica il file per verificare gli aggiornamenti.']);
    }

    public function agenda(PurchaseOrders $orders)
    {
        $now = CarbonImmutable::now();
        $suppliers = ShoppingSupplier::where('active', true)->orderBy('name')->get();
        $entries = $suppliers->flatMap(fn ($supplier) => $orders->agenda($supplier, $now))->sortBy('deadline');

        return view('shopping.agenda', compact('entries', 'suppliers'));
    }

    public function cart(Request $request, PurchaseOrders $orders)
    {
        $cart = $request->session()->get('shopping.cart', []);
        $products = ShoppingProduct::whereKey(array_keys($cart))->with('supplier')->get()->groupBy('supplier_id');
        $operation = $request->session()->remember('shopping.checkout', fn () => Str::uuid()->toString());
        $schedule = $products->map(fn ($group) => collect($orders->agenda($group->first()->supplier, CarbonImmutable::now()))->sortBy('delivery')->first());

        return view('shopping.cart', compact('cart', 'products', 'operation', 'schedule'));
    }

    public function cartItem(Request $request, ShoppingProduct $product, PurchaseOrders $orders)
    {
        $quantity = (int) $request->validate(['quantity' => 'required|integer|between:0,1000000'])['quantity'];
        $cart = $request->session()->get('shopping.cart', []);
        if ($quantity > 0) {
            $orders->validateQuantity($product, $quantity);
            if (! $product->supplier->active) {
                throw ValidationException::withMessages(['order' => 'Il fornitore è disattivato.']);
            }
            $cart[$product->id] = $quantity;
        } else {
            unset($cart[$product->id]);
        }
        $request->session()->put('shopping.cart', $cart);
        $request->session()->forget('shopping.checkout');

        return back()->with('status', 'Carrello aggiornato.');
    }

    public function checkout(Request $request, PurchaseOrders $orders, SupplierDelivery $delivery)
    {
        $data = $request->validate(['operation' => 'required|uuid', 'notes' => 'nullable|string|max:2000']);
        if ($request->session()->get('shopping.checkout') !== $data['operation']) {
            return to_route('shopping.cart')->withErrors(['order' => 'Il carrello è cambiato. Verifica il riepilogo.']);
        }
        $documents = $orders->checkout($request->session()->get('shopping.cart', []), $data['operation'], $request->user(), $data['notes'] ?? null);
        $request->session()->forget(['shopping.cart', 'shopping.checkout']);
        foreach ($documents as $document) {
            $delivery->email($document);
        }

        return to_route('shopping.orders')->with('status', count($documents).' ordini confermati. Lo stato delle email è disponibile nel dettaglio.');
    }

    public function orders(Request $request)
    {
        $selected = $request->validate(['supplier' => 'nullable|integer'])['supplier'] ?? null;
        $orders = ShoppingOrder::with('documents')->when($selected, fn ($query) => $query->where('supplier_id', $selected))
            ->latest('id')->paginate(25)->withQueryString();
        $suppliers = ShoppingSupplier::orderBy('name')->get();

        return view('shopping.orders', compact('orders', 'suppliers', 'selected'));
    }

    public function order(ShoppingOrder $order, PurchaseOrders $orders, SupplierDelivery $delivery)
    {
        $order->load('documents');

        return view('shopping.order', ['order' => $order, 'remaining' => $orders->remaining($order), 'delivery' => $delivery]);
    }

    public function receipt(Request $request, ShoppingOrder $order, PurchaseOrders $orders, SupplierDelivery $delivery)
    {
        $data = $request->validate([
            'operation' => 'required|uuid',
            'lines' => 'required|array',
            'lines.*' => 'array:received,missing,damaged,note',
            'lines.*.received' => 'nullable|integer|between:0,1000000',
            'lines.*.missing' => 'nullable|integer|between:0,1000000',
            'lines.*.damaged' => 'nullable|integer|between:0,1000000',
            'lines.*.note' => 'nullable|string|max:500',
        ]);
        $document = $orders->receive($order, $data['operation'], $data['lines']);
        $delivery->email($document);

        return to_route('shopping.order', $order)->with('status', 'Ricezione registrata. Consulta lo stato dell’email nel dettaglio.');
    }

    public function retry(ShoppingDocument $document, SupplierDelivery $delivery)
    {
        $recipient = $document->order->supplier->email;
        if (! $recipient) {
            return back()->withErrors(['email' => 'Configura l’email del fornitore prima di ritentare.']);
        }
        $delivery->email($document, $recipient);

        return to_route('shopping.order', $document->order);
    }

    public function revoke(ShoppingDocument $document)
    {
        $document->update(['link_key' => Str::uuid()->toString()]);

        return to_route('shopping.order', $document->order)->with('status', 'Link precedente revocato.');
    }

    public function publicOrder(Request $request, string $uuid)
    {
        $order = ShoppingOrder::where('uuid', $uuid)->firstOrFail();
        $document = $order->documents()->where('kind', 'order')->firstOrFail();

        return $this->publicDocument($request, $document);
    }

    public function publicReceipt(Request $request, string $uuid)
    {
        $document = ShoppingDocument::where('uuid', $uuid)->where('kind', 'receipt')->firstOrFail();

        return $this->publicDocument($request, $document);
    }

    private function publicDocument(Request $request, ShoppingDocument $document)
    {
        $key = $request->query('key');
        abort_unless(is_string($key) && hash_equals($document->link_key, $key), 404);

        return response()->view('shopping.document', ['document' => $document, 'order' => $document->order], 200, [
            'Cache-Control' => 'private, no-store',
            'Referrer-Policy' => 'no-referrer',
            'X-Robots-Tag' => 'noindex, nofollow',
            'X-Frame-Options' => 'DENY',
        ]);
    }
}
