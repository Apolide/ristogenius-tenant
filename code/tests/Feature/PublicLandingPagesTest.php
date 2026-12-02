<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicLandingPagesTest extends TestCase
{
    #[DataProvider('homepages')]
    public function test_temporary_localized_homepages_are_available(
        string $uri,
        string $view,
        string $htmlLocale,
        string $expectedText,
    ): void {
        $this->get($uri)
            ->assertOk()
            ->assertViewIs($view)
            ->assertSee('lang="' . $htmlLocale . '"', false)
            ->assertSee('/assets/ristora/logos/logo-primary.svg', false)
            ->assertSee('/assets/ristora/icons/favicon.svg', false)
            ->assertSee('/build/assets/ristora-public-home-', false)
            ->assertSee('class="ph-language-select ph-language-select--full"', false)
            ->assertSee('class="ph-language-select ph-language-select--compact"', false)
            ->assertSee('onchange="window.location.assign(this.value)"', false)
            ->assertSee('value="' . route('public-home.it') . '"', false)
            ->assertSee('value="' . route('public-home.en') . '"', false)
            ->assertSee('value="' . route('public-home.de') . '"', false)
            ->assertSee('value="' . route('public-home.gr') . '"', false)
            ->assertSeeInOrder([
                'value="' . route('public-home.' . ltrim($uri, '/')) . '"',
                'selected',
            ], false)
            ->assertSee($expectedText)
            ->assertDontSee('href="/caratteristiche"', false)
            ->assertDontSee('href="/en/features"', false)
            ->assertDontSee('href="/de/funktionen"', false);
    }

    public static function homepages(): array
    {
        return [
            'Italian' => ['/it', 'pages.public-home.it', 'it', 'Più ospitalità.'],
            'English' => ['/en', 'pages.public-home.en', 'en', 'More hospitality.'],
            'German' => ['/de', 'pages.public-home.de', 'de', 'Mehr Gastfreundschaft.'],
            'Greek' => ['/gr', 'pages.public-home.gr', 'el', 'Περισσότερη φιλοξενία.'],
        ];
    }

    #[DataProvider('disabledMarketingPages')]
    public function test_previous_marketing_pages_are_temporarily_disabled(string $uri): void
    {
        $this->get($uri)->assertNotFound();
    }

    public static function disabledMarketingPages(): array
    {
        return [
            'Italian features' => ['/caratteristiche'],
            'Italian feature detail' => ['/centralino-telefonico-prenotazioni-ristorante'],
            'English features' => ['/en/features'],
            'English feature detail' => ['/en/features/phone-switchboard-for-automatic-reservations'],
            'German features' => ['/de/funktionen'],
            'German feature detail' => ['/de/funktionen/telefonanlage-mit-automatische-reservierungen'],
        ];
    }
}
