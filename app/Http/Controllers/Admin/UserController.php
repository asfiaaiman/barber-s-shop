<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Display a listing of all users with their appointments.
     */
    public function index(): Response
    {
        $users = User::with('appointments.barber')
            ->where('role', 'user')
            ->orderBy('name')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'appointments' => $user->appointments->map(function ($appointment) {
                        return [
                            'id' => $appointment->id,
                            'barber_name' => $appointment->barber->name ?? 'N/A',
                            'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                            'time_slot' => $appointment->time_slot,
                            'service' => $appointment->service,
                            'status' => $appointment->status,
                        ];
                    }),
                    'appointments_count' => $user->appointments->count(),
                ];
            });

        return Inertia::render('admin/Users', [
            'users' => $users,
        ]);
    }
}
