<?php

namespace App\Livewire\PublicBookings;

use App\Livewire\Concerns\ValidatesTurnstile;
use App\Models\Booking;
use App\Models\Customer;
use App\Services\BookingClosures;
use App\Services\BookingService;
use App\Services\CustomerLanguageService;
use App\Services\Messaging\BookingMessageService;
use App\Services\Messaging\BookingPublicUrlService;
use App\Services\TenantBrandingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class PublicBookingEdit extends Component
{
    use ValidatesTurnstile;

    private const CUSTOMER_CANCELABLE_STATUSES = ['pending', 'accepted', 'waiting'];

    public Booking $booking;

    public Customer $customer;

    public string $language;

    public string $booking_date = '';

    public string $booking_time = '';

    public int $pax = 1;

    public string $note = '';

    public string $originalUpdatedAt = '';

    public function updatedBookingDate(): void
    {
        $this->booking_time = '';
    }

    public function updatedPax(): void
    {
        if ($this->booking_time === '') {
            return;
        }

        $slots = app(BookingService::class)->availableSlots(
            $this->booking_date,
            $this->pax,
            $this->booking->id,
            BookingService::retainedTime($this->booking_date, $this->booking, $this->pax),
        );
        if (! isset($slots[$this->booking_time])) {
            $this->booking_time = '';
        }
    }

    public function hydrate(): void
    {
        app()->setLocale($this->language);
    }

    public function mount(Customer $customer, Booking $booking, string $language): void
    {
        abort_unless($booking->customer_id === $customer->id && ! $booking->isWalkIn(), 404);
        if (in_array($booking->status, ['denied', 'canceled', 'finalized', 'no-show'], true)) {
            $this->redirect(app(BookingPublicUrlService::class)->view($booking, $language));

            return;
        }
        $this->customer = $customer;
        $this->booking = $booking;
        $this->language = $language;
        $this->booking_date = $booking->booking_date->toDateString();
        $this->booking_time = substr((string) $booking->booking_time, 0, 5);
        $this->pax = $booking->pax;
        $this->note = $booking->note ?? '';
        $this->originalUpdatedAt = $booking->updated_at->toISOString();
    }

    public function save(BookingService $bookings, BookingMessageService $messages)
    {
        $freshBooking = Booking::query()->whereKey($this->booking->id)->where('customer_id', $this->customer->id)->firstOrFail();
        if ($freshBooking->updated_at->toISOString() !== $this->originalUpdatedAt) {
            throw ValidationException::withMessages(['booking' => __('public_bookings.concurrent_update')]);
        }
        $this->booking = $freshBooking;

        $data = $this->validate([
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'date_format:H:i'],
            'pax' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:5000'],
        ]);
        $this->validateTurnstile('booking_edit');

        DB::transaction(function () use ($data, $messages, $bookings): void {
            app(BookingClosures::class)->lockToday($data['booking_date']);
            $bookings->ensureCapacity($data['booking_date'], $data['booking_time'], $data['pax'], $this->booking->id);

            $before = $this->booking->only(['booking_date', 'booking_time', 'pax', 'note', 'status']);
            Booking::withoutEvents(fn () => $this->booking->update($data + ['status' => 'pending']));
            $changes = collect($data + ['status' => 'pending'])->mapWithKeys(fn ($value, $field) => [
                $field => ['from' => $before[$field] instanceof \DateTimeInterface ? $before[$field]->format('Y-m-d') : $before[$field], 'to' => $value],
            ])->filter(fn ($change) => $change['from'] != $change['to'])->all();
            $this->booking->recordHistory(
                'booking_edited_from_customer',
                trans('public_bookings.history.customer_edited', [], $this->language),
                $changes,
                trans('public_bookings.customer', [], $this->language),
            );
            $messages->customerEdited($this->booking->refresh());
        });

        session()->flash('success', __('public_bookings.updated'));

        return redirect()->to(app(BookingPublicUrlService::class)->view($this->booking, $this->language));
    }

    public function cancelBooking(BookingMessageService $messages)
    {
        $freshBooking = Booking::query()->whereKey($this->booking->id)->where('customer_id', $this->customer->id)->firstOrFail();
        if ($freshBooking->updated_at->toISOString() !== $this->originalUpdatedAt) {
            throw ValidationException::withMessages(['booking' => __('public_bookings.concurrent_update')]);
        }
        abort_unless(in_array($freshBooking->status, self::CUSTOMER_CANCELABLE_STATUSES, true), 422);
        $this->booking = $freshBooking;
        $previousStatus = $this->booking->status;
        $this->validateTurnstile('booking_edit');

        DB::transaction(function () use ($messages, $previousStatus): void {
            Booking::withoutEvents(fn () => $this->booking->update(['status' => 'canceled']));
            $this->booking->recordHistory(
                'booking_canceled',
                trans('public_bookings.history.customer_canceled', [], $this->language),
                ['status' => ['from' => $previousStatus, 'to' => 'canceled']],
                trans('public_bookings.customer', [], $this->language),
            );
            $messages->customerCanceled($this->booking->refresh());
        });

        session()->flash('success', __('public_bookings.canceled'));

        return redirect()->to(app(BookingPublicUrlService::class)->view($this->booking, $this->language));
    }

    public function render(BookingService $bookings, TenantBrandingService $branding, CustomerLanguageService $languages, BookingPublicUrlService $urls)
    {
        return view('livewire.public-bookings.edit', [
            'branding' => $branding->branding(),
            'languages' => $languages->enabled(),
            'languageUrls' => collect($languages->enabled())->mapWithKeys(fn (array $meta, string $language) => [$language => $urls->edit($this->booking, $language)])->all(),
            'viewUrl' => $urls->view($this->booking, $this->language),
            'slots' => $bookings->availableSlots(
                $this->booking_date,
                $this->pax,
                $this->booking->id,
                BookingService::retainedTime($this->booking_date, $this->booking, $this->pax),
            ),
            'canCancel' => in_array($this->booking->status, self::CUSTOMER_CANCELABLE_STATUSES, true),
        ])->layout('layouts.customer-booking', ['title' => __('public_bookings.edit_title'), 'fullWidth' => true]);
    }
}
