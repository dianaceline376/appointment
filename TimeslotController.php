<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Timeslot;

class TimeslotController extends Controller
{
    public function list()
    {
        $timeslots = Timeslot::orderBy('start_time', 'asc')->paginate(10);
        return view('admin.timeslot.list', compact('timeslots'));
    }

    public function add()
    {
        return view('admin.timeslot.add');
    }

    public function insert(Request $request)
    {
        $request->validate([
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        Timeslot::create([
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
        ]);

        return redirect()->route('admin.timeslot.list')
                         ->with('success', 'Timeslot created successfully.');
    }

    public function edit($id)
    {
        $timeslot = Timeslot::findOrFail($id);

        return view('admin.timeslot.edit', [
            'header_title' => 'Edit Timeslot',
            'timeslot'     => $timeslot
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        $timeslot = Timeslot::findOrFail($id);
        $timeslot->update([
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
        ]);

        return redirect()->route('admin.timeslot.list')
                         ->with('success', 'Timeslot updated successfully.');
    }

    public function delete($id)
    {
        $timeslot = Timeslot::findOrFail($id);
        $timeslot->delete();

        return redirect()->route('admin.timeslot.list')
                         ->with('success', 'Timeslot deleted successfully.');
    }

    /**
     * AJAX: Fetch available timeslots for a selected date
     */
    public function getSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $date = $request->input('date');

        // Example: return all slots (later you can exclude booked ones)
        $slots = Timeslot::orderBy('start_time', 'asc')->get();

        return response()->json($slots);
    }
}
