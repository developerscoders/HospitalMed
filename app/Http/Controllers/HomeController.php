<?php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function dashboard()
    {
        $stats = [
            'total_patients' => \App\Models\Patient::count(),
            'total_doctors' => \App\Models\Doctor::count(),
            'today_appointments' => \App\Models\Appointment::whereDate('appointment_date', today())->count(),
            'pending_bills' => \App\Models\Billing::where('status', 'pending')->count(),
        ];

        $recent_appointments = \App\Models\Appointment::with(['patient', 'doctor'])
            ->orderBy('appointment_date', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recent_appointments'));
    }
}