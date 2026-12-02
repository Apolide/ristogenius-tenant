<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingClosures
{
    public const DAY = 'day';

    public function forDate(string $date): array
    {
        return DB::table('booking_closures')
            ->where('booking_date', Carbon::parse($date)->toDateString())
            ->where('closed', true)
            ->pluck('scope')
            ->mapWithKeys(fn (string $scope): array => [$scope => true])
            ->all();
    }

    public function filterSlots(array $slots, string $date, ?string $retainedTime = null): array
    {
        if ($slots === []) {
            return [];
        }

        $closed = $this->forDate($date);

        return array_filter(
            $slots,
            fn (string $time): bool => $time === $retainedTime || (! isset($closed[self::DAY]) && ! isset($closed[$time])),
            ARRAY_FILTER_USE_KEY,
        );
    }

    // Call inside the write transaction, before checking availability.
    // The day entry gives bookings and closure changes a common row to lock.
    public function lockToday(string $date): void
    {
        $date = Carbon::parse($date)->toDateString();
        if ($date !== now()->toDateString()) {
            return;
        }

        DB::table('booking_closures')->upsert(
            [['booking_date' => $date, 'scope' => self::DAY]],
            ['booking_date', 'scope'],
            ['scope'],
        );
    }

    public function set(string $date, string $scope, bool $closed, ?string $userId): void
    {
        DB::transaction(function () use ($date, $scope, $closed, $userId): void {
            $this->lockToday($date);
            abort_unless($date === now()->toDateString(), 422);

            DB::table('booking_closures')->upsert([[
                'booking_date' => $date,
                'scope' => $scope,
                'closed' => $closed,
                'updated_by' => $userId,
                'updated_at' => now(),
            ]], ['booking_date', 'scope'], ['closed', 'updated_by', 'updated_at']);
        });
    }
}
