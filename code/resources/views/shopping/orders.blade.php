@extends('shopping.layout', ['title' => 'Ordini fornitori'])

@section('shopping')
<div class="box"><div class="box-body">
    <form method="get" class="flex gap-2 mb-4">
        <select class="form-select w-auto" aria-label="Fornitore" name="supplier">
            <option value="">Tutti i fornitori</option>
            @foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected($selected == $supplier->id)>{{ $supplier->name }}</option>@endforeach
        </select>
        <button class="ti-btn ti-btn-light">Filtra</button>
    </form>
    <div class="overflow-x-auto">
        <table class="table whitespace-nowrap min-w-full">
            <thead><tr><th>Ordine</th><th>Fornitore</th><th>Richiedente</th><th>Data</th><th>Stato</th></tr></thead>
            <tbody>
                @forelse ($orders as $order)
                    @php($receipts = $order->documents->where('kind', 'receipt'))
                    @php($registered = $receipts->sum(fn ($doc) => collect($doc->receipt)->sum(fn ($line) => $line['received'] + $line['missing'])))
                    @php($issues = $receipts->contains(fn ($doc) => collect($doc->receipt)->contains(fn ($line) => $line['missing'] || $line['damaged'] || $line['note'])))
                    <tr>
                        <td><a class="text-primary underline" href="{{ route('shopping.order', $order) }}">Ordine #{{ $order->id }}</a></td>
                        <td>{{ $order->supplier_name }}</td><td>{{ $order->requester['contact'] }}</td><td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $registered === 0 ? 'In attesa' : ($registered < array_sum(array_column($order->lines, 'quantity')) ? 'Ricezione parziale' : 'Scarico completato') }}{{ $issues ? ' · Con segnalazioni' : '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Nessun ordine trovato.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div></div>
@endsection
