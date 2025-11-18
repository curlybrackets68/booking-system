@extends('layouts.app')

@section('content')
<div x-data="{ bookingType: '{{ old('booking_type', 'full_day') }}' }" class="bg-white p-8 rounded-xl shadow-2xl">
    <h2 class="text-3xl font-extrabold text-gray-900 mb-6 text-center">New Booking Request</h2>
    <p class="text-sm text-gray-600 mb-8 text-center">
        Login User Name:
        <span class="font-mono text-indigo-600">
            {{ ucfirst(Auth::user()->name ?? '') }}
            {{ ucfirst(Auth::user()->last_name ?? '') }}
        </span>
    </p>
    <form method="POST" action="{{ route('bookings.store') }}" class="space-y-6">
        @csrf
        <div>
            <label for="customer_name" class="block text-sm font-medium text-gray-700">Customer Name</label>
            <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required
                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 @error('customer_name') border-red-500 @enderror">
            @error('customer_name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="customer_email" class="block text-sm font-medium text-gray-700">Customer Email</label>
            <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" required
                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 @error('customer_email') border-red-500 @enderror">
            @error('customer_email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="booking_date" class="block text-sm font-medium text-gray-700">Booking Date</label>
            <input id="booking_date" type="date" name="booking_date" value="{{ old('booking_date') }}" required
                min="{{ now()->format('Y-m-d') }}"
                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 @error('booking_date') border-red-500 @enderror">
            @error('booking_date')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="booking_type" class="block text-sm font-medium text-gray-700">Booking Type</label>
            <select id="booking_type" name="booking_type" x-model="bookingType" required
                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 @error('booking_type') border-red-500 @enderror">
                <option value="full_day">Full Day</option>
                <option value="half_day">Half Day</option>
                <option value="custom">Custom Time</option>
            </select>
            @error('booking_type')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div x-show="bookingType === 'half_day'" x-transition:enter.duration.300ms>
            <label for="booking_slot" class="block text-sm font-medium text-gray-700">Booking Slot</label>
            <select id="booking_slot" name="booking_slot"
                class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 @error('booking_slot') border-red-500 @enderror">
                <option value="" disabled {{ old('booking_slot')=='' ? 'selected' : '' }}>Select a Slot</option>
                <option value="first_half" {{ old('booking_slot')=='first_half' ? 'selected' : '' }}>First Half (09:00 -
                    12:00)</option>
                <option value="second_half" {{ old('booking_slot')=='second_half' ? 'selected' : '' }}>Second Half
                    (12:00 - 17:00)</option>
            </select>
            @error('booking_slot')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div x-show="bookingType === 'custom'" x-transition:enter.duration.300ms>
            <label class="block text-sm font-medium text-gray-700 mb-2">Custom Booking Time</label>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="start_time" class="block text-sm font-medium text-gray-600">From Time</label>
                    <input id="start_time" type="time" name="start_time" value="{{ old('start_time') }}"
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 @error('start_time') border-red-500 @enderror">
                    @error('start_time')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="end_time" class="block text-sm font-medium text-gray-600">To Time</label>
                    <input id="end_time" type="time" name="end_time" value="{{ old('end_time') }}"
                        class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:ring-indigo-500 focus:border-indigo-500 @error('end_time') border-red-500 @enderror">
                    @error('end_time')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <button type="submit"
            class="w-full mt-8 px-6 py-3 border border-transparent rounded-lg shadow-xl text-base font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 transform hover:scale-[1.01]">
            Create Booking
        </button>
    </form>
</div>
@endsection