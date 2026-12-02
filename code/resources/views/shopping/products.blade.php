@extends('shopping.layout', ['title' => $buy ? 'Acquista dal fornitore' : 'Prodotti fornitori'])

@section('shopping')
<div class="box"><div class="box-body">
    <div class="flex flex-wrap justify-between gap-3 mb-4">
        <form method="get" class="flex flex-wrap gap-2">
            @if ($buy)<input type="hidden" name="buy" value="1">@endif
            <input name="q" class="form-control w-auto" aria-label="Cerca prodotto" placeholder="Nome o codice" value="{{ $search }}">
            <select name="supplier" aria-label="Fornitore" class="form-select w-auto">
                <option value="">Tutti i fornitori</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected($selected == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
            <button class="ti-btn ti-btn-light">Filtra</button>
        </form>
        @unless ($buy)
            <div class="flex gap-2">
                <a class="ti-btn ti-btn-light" href="{{ route('shopping.import', ['supplier' => $selected]) }}">Importa CSV</a>
                <a class="ti-btn ti-btn-primary" href="{{ route('shopping.product.create', ['supplier' => $selected]) }}">Nuovo prodotto</a>
            </div>
        @endunless
    </div>
    <div class="overflow-x-auto">
        <table class="table whitespace-nowrap min-w-full">
            <thead><tr><th>Prodotto</th><th>Fornitore</th><th>Formato</th><th>Minimo</th><th>Prezzo netto</th><th>IVA</th><th>Azione</th></tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            {{ $product->name }}<br>
                            <small>{{ $product->product_id }} · {{ $product->category_name }}</small>
                            @if ($product->ingredient)
                                <small class="block text-textmuted">Ingrediente menu · {{ $product->ingredient->translatedName() }}</small>
                            @endif
                        </td>
                        <td>{{ $product->supplier->name }}</td>
                        <td>{{ 0 + $product->pack_quantity }} {{ $product->unit_name }}</td>
                        <td>{{ $product->minimum_order_quantity }}</td>
                        <td>€ {{ number_format($product->price, 4, ',', '.') }}</td>
                        <td>{{ $product->vat === null ? '—' : (0 + $product->vat).'%' }}</td>
                        <td>
                            @if ($product->active && $product->supplier->active && ($product->stock_quantity === null || $product->stock_quantity >= $product->minimum_order_quantity))
                                <form method="post" class="flex gap-2" action="{{ route('shopping.cart.item', $product) }}">
                                    @csrf
                                    <input class="form-control w-24" type="number" aria-label="Confezioni di {{ $product->name }}" name="quantity" min="{{ $product->minimum_order_quantity }}" max="{{ $product->stock_quantity ?? 1000000 }}" value="{{ session('shopping.cart', [])[$product->id] ?? $product->minimum_order_quantity }}" required>
                                    <button class="ti-btn ti-btn-light" aria-label="Salva {{ $product->name }} nel carrello"><i class="ti ti-shopping-cart" aria-hidden="true"></i></button>
                                </form>
                            @else
                                <span>Non ordinabile</span>
                            @endif
                            @unless ($buy)<a class="text-primary underline" href="{{ route('shopping.product.edit', $product) }}">Modifica</a>@endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Nessun prodotto trovato.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div></div>
@endsection
