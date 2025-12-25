<?php

namespace App\Http\Controllers\Barber;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    /**
     * Display the barber dashboard with upcoming appointments.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        
        // Get upcoming appointments for this barber
        $appointments = Appointment::with('user')
            ->where('barber_id', $user->id)
            ->whereDate('appointment_date', '>=', now()->toDateString())
            ->orderBy('appointment_date')
            ->orderBy('time_slot')
            ->get()
            ->map(function ($appointment) {
                return [
                    'id' => $appointment->id,
                    'user_id' => $appointment->user_id,
                    'user_name' => $appointment->user->name,
                    'user_phone' => $appointment->user->phone,
                    'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                    'time_slot' => $appointment->time_slot,
                    'service' => $appointment->service,
                    'status' => $appointment->status,
                    'notes' => $appointment->notes,
                    'created_at' => $appointment->created_at->format('Y-m-d H:i:s'),
                ];
            });

        // Get all users for creating new appointments
        $users = User::where('role', 'user')
            ->orderBy('name')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                ];
            });

        // Generate available time slots helper
        $availableSlotsHelper = $this->generateTimeSlots();

        // Chart data for barber
        $totalAppointments = Appointment::where('barber_id', $user->id)->count();
        $completedCount = Appointment::where('barber_id', $user->id)
            ->where('status', 'completed')
            ->count();
        $cancelledCount = Appointment::where('barber_id', $user->id)
            ->where('status', 'cancelled')
            ->count();

        return Inertia::render('barber/Dashboard', [
            'appointments' => $appointments,
            'users' => $users,
            'availableSlots' => $availableSlotsHelper,
            'totalAppointments' => $totalAppointments,
            'completedCount' => $completedCount,
            'cancelledCount' => $cancelledCount,
        ]);
    }

    /**
     * Store a newly created appointment.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|string',
            'service' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if the slot is already booked
        $existingAppointment = Appointment::where('barber_id', $request->user()->id)
            ->whereDate('appointment_date', $request->input('appointment_date'))
            ->where('time_slot', $request->input('time_slot'))
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();

        if ($existingAppointment) {
            return back()->withErrors([
                'time_slot' => 'This time slot is already booked. Please choose another time.',
            ])->withInput();
        }

        Appointment::create([
            'user_id' => $request->input('user_id'),
            'barber_id' => $request->user()->id,
            'appointment_date' => $request->input('appointment_date'),
            'time_slot' => $request->input('time_slot'),
            'service' => $request->input('service'),
            'notes' => $request->input('notes'),
            'status' => 'confirmed',
        ]);

        return redirect()->route('barber.dashboard')->with('success', 'Appointment created successfully!');
    }

    /**
     * Update the specified appointment.
     */
    public function update(Request $request, Appointment $appointment)
    {
        // Ensure the appointment belongs to this barber
        if ($appointment->barber_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|string',
            'service' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if the new slot is already booked (excluding current appointment)
        $existingAppointment = Appointment::where('barber_id', $request->user()->id)
            ->whereDate('appointment_date', $request->input('appointment_date'))
            ->where('time_slot', $request->input('time_slot'))
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('id', '!=', $appointment->id)
            ->first();

        if ($existingAppointment) {
            return back()->withErrors([
                'time_slot' => 'This time slot is already booked. Please choose another time.',
            ])->withInput();
        }

        $appointment->update([
            'user_id' => $request->input('user_id'),
            'appointment_date' => $request->input('appointment_date'),
            'time_slot' => $request->input('time_slot'),
            'service' => $request->input('service'),
            'notes' => $request->input('notes'),
            'status' => $request->input('status'),
        ]);

        return redirect()->route('barber.dashboard')->with('success', 'Appointment updated successfully!');
    }

    /**
     * Remove the specified appointment.
     */
    public function destroy(Request $request, Appointment $appointment)
    {
        // Ensure the appointment belongs to this barber
        if ($appointment->barber_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $appointment->delete();

        return redirect()->route('barber.dashboard')->with('success', 'Appointment cancelled successfully!');
    }

    /**
     * Generate available time slots (30-minute intervals).
     * Business hours: 9:00 AM to 6:00 PM
     */
    private function generateTimeSlots(array $bookedSlots = []): array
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
