<?php

namespace App\Services\Shopping;

use App\Models\ShoppingProduct;
use App\Models\ShoppingSupplier;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PriceList
{
    public const REQUIRED = ['product_id', 'name', 'price', 'category_name', 'unit_name', 'pack_quantity', 'minimum_order_quantity'];

    public const OPTIONAL = ['stock_quantity', 'vat'];

    public static function rules(): array
    {
        return [
            'product_id' => 'required|string|max:100',
            'name' => 'required|string|max:255',
            'category_name' => 'required|string|max:255',
            'unit_name' => 'required|string|max:40',
            'pack_quantity' => 'required|numeric|decimal:0,3|min:0.001|max:999999999',
            'minimum_order_quantity' => 'required|integer|min:1|max:1000000',
            'stock_quantity' => 'nullable|integer|min:0|max:1000000',
            'price' => 'required|numeric|decimal:0,4|min:0|max:99999999',
            'vat' => 'nullable|numeric|decimal:0,2|between:0,100',
        ];
    }

    public function parse(string $path): array
    {
        $file = new \SplFileObject($path);
        $firstLine = trim($file->fgets());
        $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine);
        $delimiter = str_contains($firstLine, ';') ? ';' : ',';
        $header = array_map('trim', str_getcsv($firstLine, $delimiter, '"', ''));
        $columns = [...self::REQUIRED, ...self::OPTIONAL];

        if (count($header) !== count(array_unique($header)) || array_diff(self::REQUIRED, $header) || array_diff($header, $columns)) {
            throw ValidationException::withMessages(['file' => 'Intestazioni non valide. Usa il modello CSV scaricabile.']);
        }

        $rows = $errors = [];
        $seen = [];
        for ($line = 2; ! $file->eof(); $line++) {
            $values = $file->fgetcsv($delimiter, '"', '');
            if ($values === false || $values === [null]) {
                continue;
            }

            if ($line > 5001) {
                throw ValidationException::withMessages(['file' => 'Il CSV può contenere al massimo 5000 righe.']);
            }

            if (count($values) !== count($header) || ! mb_check_encoding($values, 'UTF-8')) {
                $errors[] = "Riga {$line}: numero di colonne o codifica UTF-8 non validi.";
            } else {
                $row = array_combine($header, array_map(fn ($value) => trim((string) $value), $values));
                $row = array_map(fn ($value) => $value === '' ? null : $value, $row);
                if ($delimiter === ';') {
                    foreach (['price', 'pack_quantity', 'vat'] as $number) {
                        if (isset($row[$number])) {
                            $row[$number] = str_replace(',', '.', $row[$number]);
                        }
                    }
                }

                $validator = Validator::make($row, self::rules());
                $key = mb_strtolower($row['product_id'] ?? '');
                if ($validator->fails()) {
                    foreach ($validator->errors()->getMessages() as $field => $messages) {
                        $errors[] = "Riga {$line}, {$field}: ".implode(' ', $messages);
                    }
                } elseif (isset($seen[$key])) {
                    $errors[] = "Riga {$line}, product_id: codice già presente alla riga {$seen[$key]}.";
                } else {
                    $rows[] = $validator->validated();
                    $seen[$key] = $line;
                }
            }

            if (count($errors) >= 30) {
                break;
            }
        }

        if ($errors || ! $rows) {
            throw ValidationException::withMessages(['file' => $errors ?: ['Il CSV non contiene prodotti.']]);
        }

        return $rows;
    }

    public function changes(ShoppingSupplier $supplier, array $rows): array
    {
        $existing = $supplier->products()->get()->keyBy(fn ($product) => mb_strtolower($product->product_id));
        $changes = ['create' => 0, 'update' => 0, 'unchanged' => 0];
        $baseline = [];
        foreach ($rows as $row) {
            $product = $existing->get(mb_strtolower($row['product_id']));
            if (! $product) {
                $changes['create']++;
                continue;
            }
            $baseline[] = $product->only(array_keys($row));
            $changes[$product->fill($row)->isDirty() ? 'update' : 'unchanged']++;
        }

        return [...$changes, 'revision' => hash('sha256', serialize($baseline))];
    }

    public function apply(ShoppingSupplier $supplier, array $rows): void
    {
        $existing = $supplier->products()->get()->keyBy(fn ($product) => mb_strtolower($product->product_id));
        foreach ($rows as $row) {
            $product = $existing->get(mb_strtolower($row['product_id'])) ?? new ShoppingProduct(['supplier_id' => $supplier->id]);
            $product->fill($row);
            if ($product->isDirty()) {
                $product->save();
            }
        }
    }
}
