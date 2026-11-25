@extends('shopping.layout', ['title' => $product->exists ? 'Modifica prodotto' : 'Nuovo prodotto'])

@section('shopping')
<form class="box" method="post" action="{{ $product->exists ? route('shopping.product.update', $product) : route('shopping.product.store') }}">
    @csrf
    <div class="box-body space-y-4">
        <div class="grid gap-4 md:grid-cols-2">
            <label>Fornitore
                @if ($product->exists)
                    <span class="block font-semibold">{{ $product->supplier->name }}</span>
                @else
                    <select class="form-select" name="supplier_id" required>
                        <option value="">Scegli fornitore</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                @endif
            </label>
            @foreach (['product_id' => 'Codice fornitore', 'name' => 'Nome', 'category_name' => 'Categoria', 'unit_name' => 'Unità di misura'] as $field => $label)
                <label>{{ $label }} <input class="form-control" name="{{ $field }}" value="{{ old($field, $product->$field) }}" required></label>
            @endforeach
            @foreach ([
                'pack_quantity' => ['Quantità per confezione', '0.001', '0.001', true],
                'minimum_order_quantity' => ['Minimo ordinabile (confezioni)', '1', '1', true],
                'stock_quantity' => ['Disponibilità (confezioni)', '1', '0', false],
                'price' => ['Prezzo netto per confezione (€)', '0.0001', '0', true],
                'vat' => ['IVA (%)', '0.01', '0', false],
            ] as $field => [$label, $step, $min, $required])
                <label>{{ $label }}
                    <input class="form-control" type="number" name="{{ $field }}" step="{{ $step }}" min="{{ $min }}" value="{{ old($field, $product->$field) }}" @required($required)>
                </label>
            @endforeach
            <label>Reparto
                <select class="form-select" name="department_id">
                    <option value="">Tutti i reparti</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(old('department_id', $product->department_id) === $department->id)>{{ $department->translatedName() }}</option>
                    @endforeach
                </select>
            </label>
            <label>Ingrediente del menu
                <select class="form-select" name="ingredient_id">
                    <option value="">Nessun ingrediente collegato</option>
                    @foreach ($ingredients as $ingredient)
                        <option value="{{ $ingredient->id }}" @selected(old('ingredient_id', $product->ingredient_id) === $ingredient->id)>{{ $ingredient->translatedName() }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <label class="inline-flex cursor-pointer items-center gap-2 py-1">
            <input type="hidden" name="active" value="0">
            <input class="form-check-input !m-0 shrink-0" type="checkbox" name="active" value="1" @checked(old('active', $product->active))>
            <span>Attivo</span>
        </label>
    </div>
    <div class="box-footer flex flex-wrap gap-2">
        <button class="ti-btn ti-btn-primary-full">Salva prodotto</button>
        <a class="ti-btn ti-btn-light" href="{{ route('shopping.products') }}">Annulla</a>
    </div>
</form>
@endsection
