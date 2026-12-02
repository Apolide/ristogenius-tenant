<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DigitalMenuTag extends Model
{
    use HasUuids;

    protected $fillable = ['labels', 'fingerprint'];

    protected $casts = ['labels' => 'array'];

    public static function fromLabels(array $labels): self
    {
        $labels = array_map(trim(...), array_filter($labels, 'is_string'));
        $labels = array_filter($labels, fn (string $label) => $label !== '');
        ksort($labels);

        return self::firstOrCreate(
            ['fingerprint' => hash('sha256', json_encode($labels, JSON_THROW_ON_ERROR))],
            ['labels' => $labels],
        );
    }

    public function translatedLabel(string $language): string
    {
        return $this->labels[$language] ?? $this->labels['it'] ?? array_values($this->labels)[0] ?? '';
    }
}
