<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicLandingPagesTest extends TestCase
{
    #[DataProvider('homepages')]
    public function test_localized_homepages_are_available(
        string $uri,
        string $view,
        string $locale,
        string $expectedText,
    ): void {
        $this->get($uri)
            ->assertOk()
            ->assertViewIs($view)
            ->assertSee('lang="'.$locale.'"', false)
            ->assertSee('id="locale"', false)
            ->assertSee('/assets/ristora/logos/logo-primary.svg', false)
            ->assertSee('/assets/ristora/icons/favicon.svg', false)
            ->assertSee($expectedText);
    }

    public static function homepages(): array
    {
        return [
            'Italian' => ['/it', 'welcome', 'it', 'Centralino Telefonico'],
            'English' => ['/en', 'pages.en.welcome', 'en', 'AI Restaurant Management Software'],
            'German' => ['/de', 'pages.de.welcome', 'de', 'Die Suite für erfolgreiche Lokale.'],
        ];
    }

    #[DataProvider('featureIndexes')]
    public function test_localized_feature_indexes_are_available(
        string $uri,
        string $view,
        string $locale,
        string $navigationLabel,
    ): void {
        $this->get($uri)
            ->assertOk()
            ->assertViewIs($view)
            ->assertSee('lang="'.$locale.'"', false)
            ->assertSee('id="locale"', false)
            ->assertSee('/assets/ristora/logos/logo-primary.svg', false)
            ->assertSee($navigationLabel);
    }

    public static function featureIndexes(): array
    {
        return [
            'Italian' => ['/caratteristiche', 'categories-home', 'it', 'Caratteristiche'],
            'English' => ['/en/features', 'pages.en.features', 'en', 'Features'],
            'German' => ['/de/funktionen', 'pages.de.funktionen', 'de', 'Funktionen'],
        ];
    }

    #[DataProvider('featurePages')]
    public function test_one_localized_feature_page_is_available(
        string $uri,
        string $view,
        string $locale,
        string $expectedText,
    ): void {
        $this->get($uri)
            ->assertOk()
            ->assertViewIs($view)
            ->assertSee('lang="'.$locale.'"', false)
            ->assertSee('/assets/ristora/logos/logo-primary.svg', false)
            ->assertSee($expectedText);
    }

    public static function featurePages(): array
    {
        return [
            'Italian' => [
                '/centralino-telefonico-prenotazioni-ristorante',
                'modules.module-centralino-elettronico',
                'it',
                'Centralino Telefonico Prenotazioni Ristorante',
            ],
            'English' => [
                '/en/features/phone-switchboard-for-automatic-reservations',
                'pages.en.modules.phone-switchboard-for-automatic-reservations',
                'en',
                'Telephone Switchboard: more bookings',
            ],
            'German' => [
                '/de/funktionen/telefonanlage-mit-automatische-reservierungen',
                'pages.de.modules.telefonanlage-mit-automatische-reservierungen',
                'de',
                'Restaurant-Reservierungs-Telefonzentrale',
            ],
        ];
    }
}
