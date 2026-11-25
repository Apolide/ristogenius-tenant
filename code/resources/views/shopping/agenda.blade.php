@extends('shopping.layout', ['title' => 'Agenda consegne'])

@section('shopping')
<div class="box"><div class="box-body overflow-x-auto">
    <table class="table whitespace-nowrap min-w-full">
        <thead><tr><th>Fornitore</th><th>Ordina entro</th><th>Consegna</th><th>Contatto</th><th>Azioni</th></tr></thead>
        <tbody>
            @forelse ($entries as $entry)
                <tr>
                    <td>{{ $entry['supplier']->name }}</td>
                    <td>{{ $entry['deadline']->format('d/m/Y H:i') }}</td>
                    <td>{{ $entry['delivery']->format('d/m/Y') }}</td>
                    <td>{{ $entry['supplier']->phone ?? $entry['supplier']->email ?? '—' }}</td>
                    <td><a class="ti-btn ti-btn-light" href="{{ route('shopping.products', ['supplier' => $entry['supplier']->id, 'buy' => 1]) }}">Acquista</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Imposta i giorni di consegna nelle schede dei fornitori per visualizzarli qui.</td></tr>
            @endforelse
        </tbody>
    </table>
    @foreach ($suppliers->filter(fn ($supplier) => ! $supplier->schedule) as $supplier)
        <div class="flex flex-wrap items-center justify-between gap-2 mt-2">
            <span>{{ $supplier->name }} · Nessuna consegna programmata</span>
            <a class="text-primary underline" href="{{ route('shopping.supplier.edit', $supplier) }}">Imposta consegne</a>
            <a class="ti-btn ti-btn-light" href="{{ route('shopping.products', ['supplier' => $supplier->id, 'buy' => 1]) }}">Acquista</a>
        </div>
    @endforeach
</div></div>
@endsection
