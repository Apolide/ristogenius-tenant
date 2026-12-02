<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $document->kind === 'order' ? 'Ordine' : 'Verbale di ricezione' }} #{{ $order->id }}</title>
    <style>
        body { font: 1rem/1.5 system-ui, sans-serif; color: #172829; background: #edf3f3; margin: 0 }
        main { max-width: 960px; margin: 2rem auto; padding: 2rem; background: white }
        h1 { margin-top: 0 }
        .table-wrap { overflow-x: auto }
        table { border-collapse: collapse; width: 100%; text-align: left }
        th, td { padding: .65rem; border-bottom: 1px solid #d4dede; vertical-align: top }
        .notes { white-space: pre-wrap; overflow-wrap: anywhere }
        @media (max-width: 600px) { main { margin: 0; padding: 1rem } }
        @media print { body { background: white } main { margin: 0; padding: 0 } .table-wrap { overflow: visible } tr { break-inside: avoid } }
    </style>
</head>
<body>
<main>
    <h1>{{ $document->kind === 'order' ? 'Ordine' : 'Verbale di ricezione dell’ordine' }} #{{ $order->id }}</h1>
    <p>{{ $document->created_at->format('d/m/Y H:i') }} · Fornitore {{ $order->supplier_name }}</p>
    <h2>Richiedente</h2>
    <p><strong>{{ $order->requester['name'] }}</strong><br>{{ $order->requester['address'] }}<br>
        {{ $order->requester['contact'] }} · {{ $order->requester['email'] }}
        @if ($order->requester['phone']) · {{ $order->requester['phone'] }}@endif
    </p>
    <div class="table-wrap">
        @if ($document->kind === 'order')
            <table>
                <thead><tr><th>Codice</th><th>Prodotto</th><th>Formato</th><th>Confezioni</th><th>Prezzo netto per confezione</th><th>IVA</th></tr></thead>
                <tbody>
                    @foreach ($order->lines as $item)
                        <tr>
                            <td>{{ $item['product_id'] }}</td><td>{{ $item['name'] }}</td><td>{{ 0 + $item['pack_quantity'] }} {{ $item['unit_name'] }}</td><td>{{ $item['quantity'] }}</td>
                            <td>€ {{ number_format($item['price'], 4, ',', '.') }}</td><td>{{ $item['vat'] === null ? '—' : (0 + $item['vat']).'%' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($order->notes)<h2>Note ordine</h2><p class="notes">{{ $order->notes }}</p>@endif
        @else
            <p>Le quantità ricevute in questa consegna includono le confezioni danneggiate.</p>
            <table>
                <thead><tr><th>Prodotto</th><th>Ordinati</th><th>Ricevuti</th><th>Mancanti segnalati</th><th>Danneggiati</th><th>Ancora da registrare</th><th>Note</th></tr></thead>
                <tbody>
                    @foreach ($document->receipt as $row)
                        @php($item = $order->lines[$row['line']])
                        <tr>
                            <td>{{ $item['name'] }} ({{ $item['product_id'] }})</td><td>{{ $item['quantity'] }}</td>
                            <td>{{ $row['received'] }}</td><td>{{ $row['missing'] }}</td><td>{{ $row['damaged'] }}</td>
                            <td>{{ $row['remaining'] - $row['received'] - $row['missing'] }}</td><td class="notes">{{ $row['note'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</main>
</body>
</html>
