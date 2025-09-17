<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Timeslot;
use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    // List all appointments for the client
    public function index()
    {
        $appointments = Appointment::with(['category', 'service', 'timeslot'])
            ->where('user_id', auth()->id()) // if you have user login
            ->orderBy('date', 'desc')
            ->paginate(10);

        return view('appointments.list', compact('appointments'));
    }

    // Show the booking form
    public function create()
    {
        $categories = Category::all();
    $services   = Service::all();
    $timeslots  = Timeslot::all();

    return view('appointments.create', compact('categories','services','timeslots'));
}
        

    // Store new appointment
   public function store(Request $request)
{
    $validated = $request->validate([
        'category_id'  => 'required|exists:categories,id',
        'service_id'   => 'required|exists:services,id',
        'time_slot_id' => 'required|exists:timeslots,id',   
        'date'         => 'required|date|after_or_equal:today',

    ]);

 $validated['status']  = $validated['status'] ?? 'pending';

    

    // Check if slot already booked
    $exists = Appointment::where('date', $validated['date'])
        ->where('time_slot_id', $validated['time_slot_id'])
        ->exists();      

    if ($exists) {
        return back()->with('error', 'This time slot is already booked.');
    }

    // Save appointment linked to logged-in client
   $appointment = Appointment::create([
    'user_id'     => auth()->id(),
    'category_id' => $validated['category_id'],
    'service_id'  => $validated['service_id'],
     'time_slot_id'=> $validated['time_slot_id'],
    'date'        => $validated['date'],
    'status'      => $validated['status'], // ✅ now status is saved
    
]);

return redirect()->route('appointments.create') // or wherever the form lives
                 ->with('receipt_id', $appointment->id);
}

    // AJAX: get services by category
    public function getServices($categoryId)
    {
        $services = Service::where('category_id', $categoryId)->get(['id', 'name', 'price']);
        return response()->json($services);
    }

    // AJAX: get available slots for a date
   public function getSlots(Request $request)
{
    $date = $request->query('date');
    if (!$date) return response()->json([]);

    $allSlots = \App\Models\Timeslot::all();
    if ($allSlots->isEmpty()) {
        return response()->json([]);
    }

    $bookedSlotIds = \App\Models\Appointment::where('date', $date)
                        ->pluck('time_slot_id')
                        ->toArray();

    $slots = $allSlots->map(function($slot) use ($bookedSlotIds) {
        return [
            'id' => $slot->id,
            'start_time' => $slot->start_time,
            'end_time' => $slot->end_time,
            'is_booked' => in_array($slot->id, $bookedSlotIds)
        ];
    });

    return response()->json($slots);
}
public function myAppointments()
{
    $userId = auth()->id(); // logged-in user
    $appointments = Appointment::with(['service', 'category', 'timeslot'])
                        ->where('user_id', $userId)
                        ->orderBy('date', 'desc')
                        ->get();

    return view('appointments.my', compact('appointments'));
}

     public function manage()
    {
        // Load relations + paginate for the table
        $appointments = Appointment::with(['timeslot','category','service'])
            ->orderBy('date','asc')
            ->paginate(15);

        // Separate total so the Blade doesn’t need to guess paginator vs collection
        $totalAppointments = Appointment::count();

        return view('appointments.manage', compact('appointments','totalAppointments'));
    }

    public function cancelledappstaff()
{
    $appointments = Appointment::with(['user','service','timeslot'])
        ->where('status', 'cancelled')
        ->latest()
        ->get();

    return view('appointments.cancelled', compact('appointments'));
}

public function confirmedappstaff()
{
    $appointments = Appointment::with(['user','service','timeslot'])
        ->where('status', 'confirmed')
        ->latest()
        ->get();

    return view('appointments.confirmed', compact('appointments'));
}
public function pendingappstaff()
{
    $appointments = Appointment::with(['user','service','timeslot'])
        ->where('status', 'pending')
        ->latest()
        ->get();

    return view('appointments.pending', compact('appointments'));
}

public function receipt($id)
{
    $appointment = Appointment::with(['service','category','timeslot'])
        ->where('id', $id)
        ->where('user_id', auth()->id()) // ensure only owner sees it
        ->firstOrFail();

    return view('appointments.receipt', compact('appointment'));
}

public function updateStatus(Request $request, Appointment $appointment)
{
    $request->validate([
        'status' => 'required|in:pending,confirmed,cancelled',
    ]);

    $appointment->status = $request->status;
    $appointment->save();

    return redirect()->back()->with('success', 'Appointment status updated.');
}

public function approve($id)
{
    $appointment = Appointment::findOrFail($id);

    // Update status to confirmed
    $appointment->status = 'confirmed';
    $appointment->save();

    return redirect()->back()->with('success', 'Appointment confirmed successfully!');
}


}