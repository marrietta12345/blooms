<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Auth::user()->appointments()
            ->orderBy('appointment_date', 'desc')
            ->get();
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $babies = Auth::user()->babyProfiles;
        return view('appointments.create', compact('babies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'baby_name' => 'required|string|max:255',
            'baby_age_months' => 'required|integer|min:0|max:36',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'doctor_name' => 'required|string|max:255',
            'appointment_type' => 'required|in:checkup,vaccination,growth_monitoring,sick_visit,consultation',
            'notes' => 'nullable|string',
        ]);

        Appointment::create([
            'user_id' => Auth::id(),
            'baby_name' => $request->baby_name,
            'baby_age_months' => $request->baby_age_months,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'doctor_name' => $request->doctor_name,
            'appointment_type' => $request->appointment_type,
            'notes' => $request->notes,
            'status' => 'scheduled',
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment scheduled successfully!');
    }

    public function show($id)
    {
        $appointment = Appointment::findOrFail($id);
        return view('appointments.show', compact('appointment'));
    }

    public function edit($id)
    {
        $appointment = Appointment::findOrFail($id);
        $babies = Auth::user()->babyProfiles;
        return view('appointments.edit', compact('appointment', 'babies'));
    }

    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        $request->validate([
            'baby_name' => 'required|string|max:255',
            'baby_age_months' => 'required|integer|min:0|max:36',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'doctor_name' => 'required|string|max:255',
            'appointment_type' => 'required|in:checkup,vaccination,growth_monitoring,sick_visit,consultation',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($request->all());

        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully!');
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment cancelled successfully!');
    }
}