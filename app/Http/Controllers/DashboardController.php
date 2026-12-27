<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = Carbon::now('Asia/Manila')->toDateString();

        $counts = [
            'patients' => Patient::count(),
            'active_doctors' => Doctor::where('status', 'active')->count(),
            'today' => Appointment::whereDate('appointment_date', $today)->count(),
            'pending' => Appointment::where('status', 'pending')->count(),
            'confirmed' => Appointment::where('status', 'confirmed')->count(),
            'completed' => Appointment::where('status', 'completed')->count(),
            'cancelled' => Appointment::where('status', 'cancelled')->count(),
        ];

        $recentAppointments = Appointment::with(['patient', 'doctor'])
            ->latest('appointment_date')
            ->latest('appointment_time')
            ->limit(10)
            ->get();

        $chartData = [
            'pending' => $counts['pending'],
            'confirmed' => $counts['confirmed'],
            'completed' => $counts['completed'],
            'cancelled' => $counts['cancelled'],
        ];

        return view('dashboard', compact('counts', 'recentAppointments', 'chartData'));
    }
}
