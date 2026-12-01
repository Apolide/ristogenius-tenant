<?php

namespace Tests\Feature\Bookings;

use App\Livewire\Bookings\BookingCreate;
use App\Livewire\Bookings\BookingIndex;
use App\Models\Booking;
use App\Models\User;
use App\Services\BookingService;
use App\Services\Personnel\PersonnelPermissionsService;
use App\Services\Settings\TenantSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class BookingClosuresTest extends TestCase
{
    use RefreshDatabase;

    public function test_individual_closure_survives_reopening_the_day_and_does_not_affect_other_dates(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 25)->setTime(12, 0));
        $date = now()->toDateString();
        $nextWeek = now()->addWeek()->toDateString();
        $this->setDinnerHours();

        $user = User::factory()->create();
        app(PersonnelPermissionsService::class)->set($user, PersonnelPermissionsService::BOOKINGS, true);
        $this->actingAs($user);
        $bookings = app(BookingService::class);

        $index = Livewire::test(BookingIndex::class)
            ->assertDontSeeHtml("setSlotClosed('20:00', true)")
            ->set('showEmptySlots', true)
            ->assertSeeHtml("setSlotClosed('20:00', true)")
            ->call('setSlotClosed', '20:00', true)
            ->set('showEmptySlots', false)
            ->assertSeeHtml("setSlotClosed('20:00', false)");

        $this->assertSame(['20:30'], array_keys($bookings->availableSlots($date)));
        $index->call('setDayClosed', true);
        $this->assertSame([], $bookings->slots($date));
        $this->assertSame(['20:00', '20:30'], array_keys($bookings->availableSlots($nextWeek)));

        $index->call('setDayClosed', false);
        $this->assertSame(['20:30'], array_keys($bookings->slots($date)));

        $index->call('setSlotClosed', '20:00', false);
        $this->assertSame(['20:00', '20:30'], array_keys($bookings->slots($date)));
        $this->assertDatabaseHas('booking_closures', ['booking_date' => $date, 'scope' => '20:00', 'closed' => false, 'updated_by' => (string) $user->id]);

        $index->set('date', $nextWeek)->call('setDayClosed', true)->assertStatus(422);
    }

    public function test_a_stale_backoffice_form_cannot_save_and_existing_bookings_keep_their_place(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 25)->setTime(12, 0));
        $date = now()->toDateString();
        $this->setDinnerHours();

        $booking = Booking::create([
            'booking_date' => $date, 'booking_time' => '20:00', 'pax' => 2,
            'status' => 'seated', 'source' => 'walk-in', 'language' => 'it',
        ]);
        $user = User::factory()->create();
        app(PersonnelPermissionsService::class)->set($user, PersonnelPermissionsService::BOOKINGS, true);
        $this->actingAs($user);

        $form = Livewire::test(BookingCreate::class)
            ->set('booking_date', $date)
            ->assertSeeHtml('<option value="20:00">')
            ->set('booking_time', '20:00')
            ->set('firstname', 'Giulia')
            ->set('email', 'giulia@example.test');

        Livewire::test(BookingIndex::class)->call('setDayClosed', true);

        $form->call('save')->assertHasErrors('booking_time')->assertDontSeeHtml('<option value="20:00">');
        $this->assertDatabaseCount('bookings', 1);

        $service = app(BookingService::class);
        $service->ensureCapacity($date, '20:00', 2, $booking->id);

        $this->expectException(ValidationException::class);
        $service->ensureCapacity($date, '20:00', 3, $booking->id);
    }

    private function setDinnerHours(): void
    {
        $settings = app(TenantSettingsService::class);
        $reservations = $settings->settings()['reservations'];
        $reservations['opening_hours']['timerange'] = 30;
        $reservations['opening_hours']['weekly']['mercoledi'] = [
            'pranzo' => ['open' => false],
            'cena' => ['open' => true, 'start' => '20:00', 'end' => '21:00'],
        ];
        $settings->updateSection('reservations', $reservations);
    }
}
