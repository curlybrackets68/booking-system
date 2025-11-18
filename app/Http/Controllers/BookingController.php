<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public static string $firstHalfStart = '09:00:00';
    public static string $firstHalfEnd = '12:00:00';
    public static string $secondHalfStart = '12:00:00';
    public static string $secondHalfEnd = '17:00:00';
    public static string $startDay = '00:00:00';
    public static string $endDay = '23:59:59';

    public function create()
    {
        return view('bookings.create');
    }

    public function store(BookingRequest $request)
    {
        $validated = $request->validated();
        $date = $validated['booking_date'];
        $type = $validated['booking_type'];
        $isFullDay = $type === 'full_day';
        $isFirstHalf = false;
        $isSecondHalf = false;
        $startTime = $validated['start_time'] ?? null;
        $endTime = $validated['end_time'] ?? null;

        if ($type === 'half_day') {
            $isFirstHalf = $validated['booking_slot'] === 'first_half';
            $isSecondHalf = $validated['booking_slot'] === 'second_half';
            if ($isFirstHalf) {
                $startTime = self::$firstHalfStart;
                $endTime = self::$firstHalfEnd;
            } elseif ($isSecondHalf) {
                $startTime = self::$secondHalfStart;
                $endTime = self::$secondHalfEnd;
            }
        } elseif ($isFullDay) {
            $startTime = self::$startDay;
            $endTime = self::$endDay;
        }
        if ($type === 'custom') {
            // Convert custom times to Carbon for comparison
            $customStart = Carbon::parse($startTime);
            $customEnd = Carbon::parse($endTime);

            $firstHalfStart = Carbon::parse(self::$firstHalfStart);
            $firstHalfEnd = Carbon::parse(self::$firstHalfEnd);
            $secondHalfStart = Carbon::parse(self::$secondHalfStart);
            $secondHalfEnd = Carbon::parse(self::$secondHalfEnd);

            if ($customStart->lessThan($firstHalfEnd) && $customEnd->greaterThan($firstHalfStart)) {
                $isFirstHalf = true;
            }
            if ($customStart->lessThan($secondHalfEnd) && $customEnd->greaterThan($secondHalfStart)) {
                $isSecondHalf = true;
            }
        }

        $existingBookings = Booking::where('booking_date', $date);
        if ($isFullDay) {
            $hasConflict = $existingBookings->exists();

            if ($hasConflict) {
                return back()->withInput()->with('error', 'Full day is already booked for ' . $date . '. No other bookings allowed.');
            }
        }
        $allBookingsOnDate = $existingBookings->get();

        if ($isFirstHalf) {
            $hasConflict = $allBookingsOnDate
                ->filter(function ($booking) {
                    return $booking->is_full_day || $booking->is_first_half;
                })
                ->isNotEmpty();

            if ($hasConflict) {
                return back()->withInput()->with(
                    'error',
                    'The First Half is already fully booked by an existing full-day or half-day booking.'
                );
            }
        }


        if ($isSecondHalf) {
            $hasConflict = $allBookingsOnDate
                ->filter(function ($booking) {
                    return $booking->is_full_day || $booking->is_second_half;
                })
                ->isNotEmpty();

            if ($hasConflict) {
                return back()->withInput()->with(
                    'error',
                    'The Second Half is already fully booked by an existing full-day or half-day booking.'
                );
            }
        }

        if ($type === 'custom') {
            $existingCustomBookings = Booking::where('booking_date', $date)
                ->where('booking_type', 'custom')
                ->get();
            foreach ($existingCustomBookings as $existing) {
                $existingStart = Carbon::parse($existing->start_time);
                $existingEnd = Carbon::parse($existing->end_time);

                $newStart = Carbon::parse($startTime);
                $newEnd = Carbon::parse($endTime);

                // Overlap check
                if ($newStart->lessThan($existingEnd) && $newEnd->greaterThan($existingStart)) {
                    return back()->withInput()->with('error', 'Your custom booking time (' . $startTime . ' to ' . $endTime . ') overlaps with an existing custom booking (' . $existing->start_time . ' to ' . $existing->end_time . ').');
                }
            }
        }
        $booking = new Booking(array_merge($validated, [
            'user_id' => Auth::id(),
            'booking_slot' => $validated['booking_slot'] ?? null,
            'is_full_day' => $isFullDay,
            'is_first_half' => $isFirstHalf,
            'is_second_half' => $isSecondHalf,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]));

        $booking->save();

        return redirect()->route('bookings.list')->with('success', 'Booking successfully created! Date: ' . $date . ', Type: ' . $type);
    }

    public function bookingList()
    {
        $query = Booking::query()->get();
        return view('bookings.list', with(['booking' => $query]));
    }
}
