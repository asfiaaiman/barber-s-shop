<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    /**
     * Show the booking page.
     */
    public function create(): Response
    {
        $barbers = User::whereIn('role', ['barber', 'admin'])
            ->orderBy('name')
            ->get()
            ->map(function ($barber) {
                return [
                    'id' => $barber->id,
                    'name' => $barber->name,
                    'phone' => $barber->phone,
                ];
            });

        return Inertia::render('booking/Book', [
            'barbers' => $barbers,
        ]);
    }

    /**
     * Get available time slots for a barber on a specific date.
     */
    public function getAvailableSlots(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'barber_id' => 'required|exists:users,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $barberId = $request->input('barber_id');
        $date = $request->input('date');

        // Get all booked time slots for this barber on this date
        $bookedSlots = Appointment::where('barber_id', $barberId)
            ->whereDate('appointment_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('time_slot')
            ->toArray();

        // Generate all possible 30-minute slots (e.g., 9:00 AM to 6:00 PM)
        $availableSlots = $this->generateTimeSlots($bookedSlots);

        return response()->json([
            'available_slots' => $availableSlots,
        ]);
    }

    /**
     * Store a new appointment.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'barber_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|string',
            'service' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if the slot is still available
        $existingAppointment = Appointment::where('barber_id', $request->input('barber_id'))
            ->whereDate('appointment_date', $request->input('appointment_date'))
            ->where('time_slot', $request->input('time_slot'))
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if ($existingAppointment) {
            return back()->withErrors([
                'time_slot' => 'This time slot is no longer available. Please choose another time.',
            ])->withInput();
        }

        $appointment = Appointment::create([
            'user_id' => $request->user()->id,
            'barber_id' => $request->input('barber_id'),
            'appointment_date' => $request->input('appointment_date'),
            'time_slot' => $request->input('time_slot'),
            'service' => $request->input('service'),
            'notes' => $request->input('notes'),
            'status' => 'pending',
        ]);

        return redirect()->route('booking.create')->with('success', 'Appointment booked successfully!');
    }

    /**
     * Generate available time slots (30-minute intervals).
     * Business hours: 9:00 AM to 6:00 PM
     */
    private function generateTimeSlots(array $bookedSlots): array
    {
        $slots = [];
        $startHour = 9; // 9:00 AM
        $endHour = 18; // 6:00 PM

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            for ($minute = 0; $minute < 60; $minute += 30) {
                $time = sprintf('%02d:%02d', $hour, $minute);
                
                if (!in_array($time, $bookedSlots)) {
                    $slots[] = [
                        'value' => $time,
                        'label' => date('g:i A', strtotime($time . ':00')),
                    ];
                }
            }
        }

        return $slots;
    }
}
