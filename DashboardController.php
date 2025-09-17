<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Auth;

class DashboardController extends Controller
{
    public function dashboard(){
$data['header_title']='Dashboard';
    if (Auth::user()->user_type == 1) {
            return $this->adminDashboard();
        } elseif (Auth::user()->user_type == 2) {
            return $this->staffDashboard();
        } elseif (Auth::user()->user_type == 3) {
            return $this->clientDashboard();
        }
     
    }

public function clientDashboard()
{
    $userId = auth()->id();

    // Base query for this user
    $base = Appointment::with(['service','category','timeslot'])
                ->where('user_id', $userId);

    // Recent/upcoming appointments (show 5)
    $appointments = (clone $base)
        ->whereDate('date', '>=', now()->toDateString())
        ->orderBy('date')
        ->take(5)
        ->get();

    // Total appointments
    $totalAppointments = (clone $base)->count();

    // If `status` column exists, give counts by status, otherwise fallback
    if (Schema::hasColumn('appointments', 'status')) {
        $newAppointments       = (clone $base)->where('status', 'pending')->count();
        $confirmedAppointments = (clone $base)->where('status', 'confirmed')->count();
        $cancelledAppointments = (clone $base)->where('status', 'cancelled')->count();
    } else {
        // fallback: treat upcoming as "new"
        $newAppointments       = (clone $base)->whereDate('date', '>=', now()->toDateString())->count();
        $confirmedAppointments = 0;
        $cancelledAppointments = 0;
    }

    return view('client.dashboard', compact(
        'appointments',
        'totalAppointments',
        'newAppointments',
        'confirmedAppointments',
        'cancelledAppointments'
    ));
    
}

public function adminDashboard()
{
    $userId = auth()->id();

    // Base query for this user
    $base = Appointment::with(['service','category','timeslot']);


    // Recent/upcoming appointments (show 5)
    $appointments = (clone $base)
        ->whereDate('date', '>=', now()->toDateString())
        ->orderBy('date')
        ->take(10)
        ->get();

    // Total appointments
    $totalAppointments = (clone $base)->count();

    // If `status` column exists, give counts by status, otherwise fallback
    if (Schema::hasColumn('appointments', 'status')) {
        $newAppointments       = (clone $base)->where('status', 'pending')->count();
        $confirmedAppointments = (clone $base)->where('status', 'confirmed')->count();
        $cancelledAppointments = (clone $base)->where('status', 'cancelled')->count();
    } else {
        // fallback: treat upcoming as "new"
        $newAppointments       = (clone $base)->whereDate('date', '>=', now()->toDateString())->count();
        $confirmedAppointments = 0;
        $cancelledAppointments = 0;
    }

    return view('admin.dashboard', compact(
        'appointments',
        'totalAppointments',
        'newAppointments',
        'confirmedAppointments',
        'cancelledAppointments'
    ));
    
}

public function staffDashboard()
{
    $userId = Auth::id();

    // Only show appointments belonging to logged-in staff
    $base = Appointment::with(['service','category','timeslot'])
              ->where('user_id', $userId);

    $totalAppointments = (clone $base)->count();

    if (Schema::hasColumn('appointments', 'status')) {
        $newAppointments       = (clone $base)->where('status', 'pending')->count();
        $confirmedAppointments = (clone $base)->where('status', 'confirmed')->count();
        $cancelledAppointments = (clone $base)->where('status', 'cancelled')->count();
    } else {
        $newAppointments       = (clone $base)->whereDate('date', '>=', now()->toDateString())->count();
        $confirmedAppointments = 0;
        $cancelledAppointments = 0;
    }

    $appointments = (clone $base)
        ->orderBy('date', 'desc')
        ->take(12)
        ->get();

    return view('staff.dashboard', compact(
        'totalAppointments',
        'newAppointments',
        'confirmedAppointments',
        'cancelledAppointments',
        'appointments'
    ));
}
}
    


