@extends('shopping.layout', ['title' => 'Ordine #'.$order->id.' · '.$order->supplier_name])

@section('shopping')
<div class="box"><div class="box-body overflow-x-auto space-y-3">
    <p>Confermato il {{ $order->created_at->format('d/m/Y H:i') }} da {{ $order->requester['contact'] }}</p>
    @if ($order->notes)<p>{{ $order->notes }}</p>@endif
    <table class="table whitespace-nowrap min-w-full">
        <thead><tr><th>Prodotto</th><th>Formato</th><th>Ordinati</th><th>Da registrare</th></tr></thead>
        <tbody>
            @foreach ($order->lines as $line => $item)
                <tr><td>{{ $item['name'] }}</td><td>{{ 0 + $item['pack_quantity'] }} {{ $item['unit_name'] }}</td><td>{{ $item['quantity'] }}</td><td>{{ $remaining[$line] }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div></div>

<div class="box"><div class="box-body space-y-3">
    <h2 class="font-semibold">Documenti e invii</h2>
    @foreach ($order->documents as $document)
        <div class="flex flex-wrap items-center gap-3">
            <a target="_blank" rel="noopener noreferrer" class="text-primary underline" href="{{ $delivery->link($document) }}">{{ $document->kind === 'order' ? 'Apri ordine da stampare' : 'Apri verbale del '.$document->created_at->format('d/m/Y H:i') }}</a>
            <span>Email a {{ $document->recipient }} · {{ ['pending' => 'In attesa', 'sending' => 'In corso', 'sent' => 'Inviata', 'failed' => 'Invio fallito'][$document->email_status] }}</span>
            @if ($document->canRetry())
                <form method="post" action="{{ route('shopping.document.retry', $document) }}">@csrf <button class="ti-btn ti-btn-light">Riprova invio</button></form>
            @endif
            <form method="post" action="{{ route('shopping.document.revoke', $document) }}">@csrf <button class="ti-btn ti-btn-light">Revoca link precedente</button></form>
        </div>
    @endforeach
</div></div>

@if (array_sum($remaining))
    <form method="post" action="{{ route('shopping.receipt', $order) }}" class="box"><div class="box-body space-y-3">
        @csrf
        <input type="hidden" name="operation" value="{{ old('operation', (string) \Illuminate\Support\Str::uuid()) }}">
        <h2 class="font-semibold">Registra ricezione</h2>
        <p>Includi i danneggiati tra i ricevuti. Usa «Mancanti» per le quantità che il fornitore deve considerare mancanti in questa consegna. Le quantità lasciate in sospeso restano da registrare.</p>
        @foreach ($order->lines as $line => $item)
            @if ($remaining[$line] > 0)
                <fieldset class="border rounded p-3">
                    <legend class="px-1">{{ $item['name'] }} · {{ $remaining[$line] }} da registrare</legend>
                    <div class="grid gap-3 md:grid-cols-4">
                        @foreach (['received' => 'Ricevuti', 'missing' => 'Mancanti', 'damaged' => 'Danneggiati'] as $field => $label)
                            <label>{{ $label }} <input class="form-control" type="number" name="lines[{{ $line }}][{{ $field }}]" min="0" max="{{ $remaining[$line] }}" value="{{ old("lines.$line.$field", 0) }}"></label>
                        @endforeach
                        <label>Note <input class="form-control" name="lines[{{ $line }}][note]" maxlength="500" value="{{ old("lines.$line.note") }}"></label>
                    </div>
                </fieldset>
            @endif
        @endforeach
        <button class="ti-btn ti-btn-primary">Conferma scarico e invia email</button>
    </div></form>
@endif
@endsection
