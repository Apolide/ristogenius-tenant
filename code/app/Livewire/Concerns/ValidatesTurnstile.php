<?php

namespace App\Livewire\Concerns;

use App\Services\TurnstileService;

trait ValidatesTurnstile
{
    public string $turnstileToken = '';

    protected function validateTurnstile(string $expectedAction): void
    {
        try {
            app(TurnstileService::class)->verify($this->turnstileToken, request()->ip(), $expectedAction);
        } finally {
            $this->turnstileToken = '';
            $this->dispatch('turnstile-reset');
        }
    }
}
