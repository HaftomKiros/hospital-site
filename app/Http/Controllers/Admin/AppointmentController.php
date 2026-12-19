<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with('doctor')->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        return view('admin.appointments.index', [
            'appointments' => $query->paginate(15),
            'statuses'     => ['pending', 'confirmed', 'cancelled', 'completed'],
        ]);
    }

    public function show(Appointment $appointment)
    {
        return view('admin.appointments.show', compact('appointment'));
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,cancelled,completed']);
        $appointment->update(['status' => $request->status]);
        return back()->with('success', 'Status updated!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Appointment deleted!');
    }
}
