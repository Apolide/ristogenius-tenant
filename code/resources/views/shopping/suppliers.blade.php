@extends('shopping.layout', ['title' => 'Fornitori'])

@section('shopping')
<div class="box"><div class="box-body">
    <div class="flex flex-wrap justify-between gap-3 mb-4">
        <form method="get" class="flex gap-2">
            <input name="q" class="form-control" aria-label="Nome fornitore" placeholder="Cerca fornitore" value="{{ $search }}">
            <button class="ti-btn ti-btn-light">Cerca</button>
        </form>
        <a class="ti-btn ti-btn-primary" href="{{ route('shopping.supplier.create') }}">Nuovo fornitore</a>
    </div>
    <div class="overflow-x-auto">
        <table class="table whitespace-nowrap min-w-full">
            <thead><tr><th>Fornitore</th><th>Contatti ordini</th><th>Stato</th><th>Prodotti</th><th>Azioni</th></tr></thead>
            <tbody>
            @forelse ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->name }} @if ($supplier->official)<small>· Ufficiale</small>@endif</td>
                    <td>{{ $supplier->email ?: 'Email da configurare' }} @if ($supplier->phone)<br>{{ $supplier->phone }}@endif</td>
                    <td>{{ $supplier->active ? 'Attivo' : 'Disattivato' }}</td>
                    <td>{{ $supplier->products_count }}</td>
                    <td class="space-x-2">
                        <a class="text-primary underline" href="{{ route('shopping.supplier.edit', $supplier) }}">Modifica</a>
                        <a class="text-primary underline" href="{{ route('shopping.products', ['supplier' => $supplier->id]) }}">Listino</a>
                        <a class="text-primary underline" href="{{ route('shopping.import', ['supplier' => $supplier->id]) }}">Importa CSV</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Nessun fornitore trovato.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $suppliers->links() }}
</div></div>
@endsection
