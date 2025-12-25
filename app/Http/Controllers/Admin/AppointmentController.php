<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    /**
     * Display a listing of all appointments for all barbers and time slots.
     */
    public function index(): Response
    {
        $appointments = Appointment::with(['user', 'barber'])
            ->orderBy('appointment_date')
            ->orderBy('time_slot')
            ->get()
            ->map(function ($appointment) {
                return [
                    'id' => $appointment->id,
                    'user_name' => $appointment->user->name,
                    'user_phone' => $appointment->user->phone,
                    'barber_name' => $appointment->barber->name ?? 'N/A',
                    'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                    'time_slot' => $appointment->time_slot,
                    'service' => $appointment->service,
                    'status' => $appointment->status,
                    'notes' => $appointment->notes,
                    'created_at' => $appointment->created_at->format('Y-m-d H:i:s'),
                ];
            });

        // Get all barbers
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

        return Inertia::render('admin/Appointments', [
            'appointments' => $appointments,
            'barbers' => $barbers,
        ]);
    }
}
