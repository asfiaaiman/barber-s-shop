<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $data = [];

        if ($user->role === 'user') {
            // Regular user dashboard
            $upcomingAppointments = Appointment::with('barber')
                ->where('user_id', $user->id)
                ->whereDate('appointment_date', '>=', now()->toDateString())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('appointment_date')
                ->orderBy('time_slot')
                ->limit(5)
                ->get()
                ->map(function ($appointment) {
                    return [
                        'id' => $appointment->id,
                        'barber_name' => $appointment->barber->name ?? 'N/A',
                        'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                        'time_slot' => $appointment->time_slot,
                        'service' => $appointment->service,
                        'status' => $appointment->status,
                    ];
                });

            $totalAppointments = Appointment::where('user_id', $user->id)->count();
            $upcomingCount = Appointment::where('user_id', $user->id)
                ->whereDate('appointment_date', '>=', now()->toDateString())
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();
            $completedCount = Appointment::where('user_id', $user->id)
                ->where('status', 'completed')
                ->count();

            $data = [
                'totalAppointments' => $totalAppointments,
                'upcomingCount' => $upcomingCount,
                'completedCount' => $completedCount,
                'upcomingAppointments' => $upcomingAppointments,
            ];
        } elseif ($user->role === 'barber') {
            // Barber dashboard
            $todayAppointments = Appointment::with('user')
                ->where('barber_id', $user->id)
                ->whereDate('appointment_date', now()->toDateString())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('time_slot')
                ->get()
                ->map(function ($appointment) {
                    return [
                        'id' => $appointment->id,
                        'user_name' => $appointment->user->name,
                        'time_slot' => $appointment->time_slot,
                        'service' => $appointment->service,
                    ];
                });

            $upcomingCount = Appointment::where('barber_id', $user->id)
                ->whereDate('appointment_date', '>=', now()->toDateString())
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();
            $todayCount = Appointment::where('barber_id', $user->id)
                ->whereDate('appointment_date', now()->toDateString())
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();
            $totalAppointments = Appointment::where('barber_id', $user->id)->count();
            
            // Chart data for barber
            $completedCount = Appointment::where('barber_id', $user->id)
                ->where('status', 'completed')
                ->count();
            $cancelledCount = Appointment::where('barber_id', $user->id)
                ->where('status', 'cancelled')
                ->count();

            $data = [
                'totalAppointments' => $totalAppointments,
                'upcomingCount' => $upcomingCount,
                'todayCount' => $todayCount,
                'todayAppointments' => $todayAppointments,
                'barberCompletedCount' => $completedCount,
                'barberCancelledCount' => $cancelledCount,
            ];
        } elseif ($user->role === 'admin') {
            // Admin dashboard
            $totalUsers = User::where('role', 'user')->count();
            $totalBarbers = User::whereIn('role', ['barber', 'admin'])->count();
            $totalAppointments = Appointment::count();
            $todayAppointments = Appointment::whereDate('appointment_date', now()->toDateString())
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();
            $pendingAppointments = Appointment::where('status', 'pending')->count();
            $completedAppointments = Appointment::where('status', 'completed')->count();
            $cancelledAppointments = Appointment::where('status', 'cancelled')->count();
            $confirmedAppointments = Appointment::where('status', 'confirmed')->count();

            $recentAppointments = Appointment::with(['user', 'barber'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($appointment) {
                    return [
                        'id' => $appointment->id,
                        'user_name' => $appointment->user->name,
                        'barber_name' => $appointment->barber->name ?? 'N/A',
                        'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                        'time_slot' => $appointment->time_slot,
                        'status' => $appointment->status,
                    ];
                });

            // Chart data - appointments by status
            $appointmentsByStatus = [
                'pending' => $pendingAppointments,
                'confirmed' => $confirmedAppointments,
                'completed' => $completedAppointments,
                'cancelled' => $cancelledAppointments,
            ];

            // Chart data - appointments by barber
            $appointmentsByBarber = Appointment::with('barber')
                ->selectRaw('barber_id, COUNT(*) as count')
                ->groupBy('barber_id')
                ->get()
                ->map(function ($item) {
                    return [
                        'barber_name' => $item->barber->name ?? 'Unknown',
                        'count' => $item->count,
                    ];
                });

            // Chart data - appointments over last 7 days
            $appointmentsLast7Days = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $count = Appointment::whereDate('appointment_date', $date->toDateString())->count();
                $appointmentsLast7Days[] = [
                    'date' => $date->format('M d'),
                    'count' => $count,
                ];
            }

            $data = [
                'totalUsers' => $totalUsers,
                'totalBarbers' => $totalBarbers,
                'totalAppointments' => $totalAppointments,
                'todayAppointmentsCount' => $todayAppointments,
                'pendingAppointments' => $pendingAppointments,
                'recentAppointments' => $recentAppointments,
                'appointmentsByStatus' => $appointmentsByStatus,
                'appointmentsByBarber' => $appointmentsByBarber,
                'appointmentsLast7Days' => $appointmentsLast7Days,
            ];
        }

        return Inertia::render('Dashboard', $data);
    }
}

