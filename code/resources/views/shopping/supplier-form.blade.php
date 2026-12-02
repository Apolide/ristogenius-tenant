@extends('shopping.layout', ['title' => $supplier->exists ? 'Modifica fornitore' : 'Nuovo fornitore'])

@section('shopping')
<form class="box" method="post" action="{{ $supplier->exists ? route('shopping.supplier.update', $supplier) : route('shopping.supplier.store') }}">
    @csrf
    <div class="box-body space-y-6">
        <div class="grid gap-4 md:grid-cols-2">
            @foreach (['name' => 'Nome fornitore', 'email' => 'Email per gli ordini', 'phone' => 'Telefono ordini', 'agent' => 'Nome agente', 'agent_phone' => 'Telefono agente', 'carrier_phone' => 'Telefono trasportatore'] as $field => $label)
                <label class="block">
                    <span class="mb-1 block font-medium">{{ $label }}</span>
                    <input class="form-control" name="{{ $field }}" value="{{ old($field, $supplier->$field) }}" type="{{ $field === 'email' ? 'email' : (str_contains($field, 'phone') ? 'tel' : 'text') }}" @required($field === 'name')>
                </label>
            @endforeach
            <label class="block">
                <span class="mb-1 block font-medium">Lingua del fornitore</span>
                <select class="form-select" name="language">
                    @foreach (['it' => 'Italiano', 'en' => 'English', 'de' => 'Deutsch', 'gr' => 'Ελληνικά'] as $code => $label)
                        <option value="{{ $code }}" @selected(old('language', $supplier->language) === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="flex flex-wrap gap-x-6 gap-y-2">
            @foreach (['active' => 'Attivo', 'official' => 'Fornitore ufficiale'] as $field => $label)
                <label class="inline-flex cursor-pointer items-center gap-2 py-1">
                    <input type="hidden" name="{{ $field }}" value="0">
                    <input class="form-check-input !m-0 shrink-0" type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $supplier->$field))>
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
        @if ($departments->isNotEmpty())
            <fieldset>
                <legend class="font-semibold mb-2">Reparti</legend>
                <div class="flex flex-wrap gap-x-6 gap-y-2">
                    @foreach ($departments as $department)
                        <label class="inline-flex cursor-pointer items-center gap-2 py-1">
                            <input class="form-check-input !m-0 shrink-0" type="checkbox" name="departments[]" value="{{ $department->id }}" @checked(in_array($department->id, old('departments', $supplier->departments ?? []), true))>
                            <span>{{ $department->translatedName() }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endif
        <fieldset>
            <legend class="font-semibold">Consegne settimanali</legend>
            <p class="mb-3">Per ogni giorno di consegna, indica quanti giorni prima ordinare e l’orario limite. Con 0 giorni la scadenza cade il giorno stesso.</p>
            <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @foreach ([1 => 'Lunedì', 'Martedì', 'Mercoledì', 'Giovedì', 'Venerdì', 'Sabato', 'Domenica'] as $day => $name)
                    @php($rule = $supplier->schedule[$day] ?? [])
                    <fieldset class="min-w-0 rounded border p-3">
                        <legend class="px-1">{{ $name }}</legend>
                        <label class="inline-flex cursor-pointer items-center gap-2 py-1">
                            <input type="hidden" name="schedule[{{ $day }}][enabled]" value="0">
                            <input class="form-check-input !m-0 shrink-0" type="checkbox" name="schedule[{{ $day }}][enabled]" value="1" @checked(old("schedule.$day.enabled", $rule['enabled'] ?? false))>
                            <span>Consegna prevista</span>
                        </label>
                        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <label class="min-w-0">
                                <span class="mb-1 block text-sm">Giorni prima</span>
                                <input class="form-control" type="number" min="0" max="6" name="schedule[{{ $day }}][lead_days]" value="{{ old("schedule.$day.lead_days", $rule['lead_days'] ?? 1) }}">
                            </label>
                            <label class="min-w-0">
                                <span class="mb-1 block text-sm">Orario limite</span>
                                <input class="form-control" type="time" name="schedule[{{ $day }}][cutoff]" value="{{ old("schedule.$day.cutoff", $rule['cutoff'] ?? '12:00') }}">
                            </label>
                        </div>
                    </fieldset>
                @endforeach
            </div>
        </fieldset>
    </div>
    <div class="box-footer flex flex-wrap gap-2">
        <button class="ti-btn ti-btn-primary-full">Salva fornitore</button>
        <a class="ti-btn ti-btn-light" href="{{ route('shopping.suppliers') }}">Annulla</a>
    </div>
</form>
@endsection
