@extends('shopping.layout', ['title' => 'Importa listino'])

@section('shopping')
<div class="box"><div class="box-body space-y-4">
    <p>Carica il CSV in UTF-8 e controlla l’anteprima prima di applicare le modifiche. Il codice prodotto identifica un articolo all’interno del listino del fornitore.</p>
    <p>Il prezzo è al netto dell’IVA, per confezione. La quantità per confezione, il minimo ordinabile e la disponibilità sono campi distinti. La disponibilità e l’aliquota IVA sono facoltative.</p>
    <a class="ti-btn ti-btn-light" href="{{ route('shopping.import.template') }}">Scarica modello CSV</a>
    <form method="post" action="{{ route('shopping.import.preview') }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
        @csrf
        <label>Fornitore
            <select class="form-select" name="supplier_id" required>
                <option value="">Scegli fornitore</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(old('supplier_id', request('supplier', $preview['supplier_id'] ?? null)) == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </label>
        <label>File CSV <input class="form-control" type="file" name="file" accept=".csv,text/csv" required></label>
        <div><button class="ti-btn ti-btn-primary" @disabled($suppliers->isEmpty())>Verifica listino</button></div>
    </form>
    @if ($suppliers->isEmpty())
        <a class="text-primary underline" href="{{ route('shopping.supplier.create') }}">Crea il primo fornitore</a>
    @endif
</div></div>

@if ($preview)
    <div class="box"><div class="box-body space-y-4">
        <h2 class="font-semibold">Anteprima per {{ $preview['supplier_name'] }}</h2>
        <p>{{ $preview['changes']['create'] }} da creare · {{ $preview['changes']['update'] }} da aggiornare · {{ $preview['changes']['unchanged'] }} invariati</p>
        <div class="overflow-x-auto">
            <table class="table whitespace-nowrap min-w-full">
                <thead><tr><th>Codice</th><th>Nome</th><th>Prezzo</th><th>Formato</th><th>Minimo</th></tr></thead>
                <tbody>
                    @foreach (array_slice($preview['rows'], 0, 10) as $row)
                        <tr><td>{{ $row['product_id'] }}</td><td>{{ $row['name'] }}</td><td>€ {{ $row['price'] }}</td><td>{{ $row['pack_quantity'] }} {{ $row['unit_name'] }}</td><td>{{ $row['minimum_order_quantity'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if (count($preview['rows']) > 10)<p>Prime 10 righe di {{ count($preview['rows']) }}.</p>@endif
        <form method="post" action="{{ route('shopping.import.confirm') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $preview['token'] }}">
            <button class="ti-btn ti-btn-primary">Conferma importazione</button>
        </form>
    </div></div>
@endif
@endsection
