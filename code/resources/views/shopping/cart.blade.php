@extends('shopping.layout', ['title' => 'Carrello'])

@section('shopping')
@forelse ($products as $supplierId => $group)
    @php($supplier = $group->first()->supplier)
    <div class="box"><div class="box-body space-y-3">
        <h2 class="font-semibold">{{ $supplier->name }}</h2>
        @if (! $supplier->email || ! $supplier->active)
            <p class="alert alert-warning"><a class="underline" href="{{ route('shopping.supplier.edit', $supplier) }}">Verifica che il fornitore sia attivo e abbia un’email per gli ordini.</a></p>
        @endif
        @if ($schedule[$supplierId])
            <p>Prossima consegna programmata il {{ $schedule[$supplierId]['delivery']->format('d/m/Y') }} · Ordina entro il {{ $schedule[$supplierId]['deadline']->format('d/m/Y H:i') }}</p>
        @endif
        <div class="overflow-x-auto">
            <table class="table whitespace-nowrap min-w-full">
                <thead><tr><th>Prodotto</th><th>Formato</th><th>Quantità</th><th>Totale netto</th><th>Azioni</th></tr></thead>
                <tbody>
                    @foreach ($group as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ 0 + $product->pack_quantity }} {{ $product->unit_name }}</td>
                            <td>
                                <form method="post" action="{{ route('shopping.cart.item', $product) }}" class="flex gap-2">
                                    @csrf
                                    <input name="quantity" aria-label="Confezioni di {{ $product->name }}" type="number" class="form-control w-24" value="{{ $cart[$product->id] }}" min="{{ $product->minimum_order_quantity }}" max="{{ $product->stock_quantity ?? 1000000 }}" required>
                                    <button class="ti-btn ti-btn-light">Aggiorna</button>
                                </form>
                            </td>
                            <td>€ {{ number_format($product->price * $cart[$product->id], 2, ',', '.') }}</td>
                            <td>
                                <form method="post" action="{{ route('shopping.cart.item', $product) }}">
                                    @csrf
                                    <input type="hidden" name="quantity" value="0">
                                    <button class="ti-btn ti-btn-light" aria-label="Rimuovi {{ $product->name }}">Rimuovi</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="font-semibold">Subtotale netto € {{ number_format($group->sum(fn ($product) => $product->price * $cart[$product->id]), 2, ',', '.') }}</p>
    </div></div>
@empty
    <div class="box"><div class="box-body">Il carrello è vuoto. <a class="text-primary underline" href="{{ route('shopping.products') }}">Vai ai prodotti</a></div></div>
@endforelse

@if ($products->isNotEmpty())
    <form method="post" action="{{ route('shopping.checkout') }}" class="box"><div class="box-body space-y-3">
        @csrf
        <input type="hidden" name="operation" value="{{ $operation }}">
        <label class="block">Note comuni a tutti i fornitori <textarea class="form-control" name="notes" maxlength="2000">{{ old('notes') }}</textarea></label>
        <button class="ti-btn ti-btn-primary" @disabled($products->contains(fn ($group) => ! $group->first()->supplier->active || ! $group->first()->supplier->email))>Conferma e invia {{ $products->count() === 1 ? 'l’ordine' : $products->count().' ordini' }}</button>
    </div></form>
@endif
@endsection
