<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use App\Models\BabyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DoctorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('doctor');
    }

    // ========== DASHBOARD ==========
    
    public function dashboard()
    {
        $doctorName = Auth::user()->name;
        
        $totalAppointments = Appointment::where('doctor_name', $doctorName)->count();
        $todayAppointments = Appointment::where('doctor_name', $doctorName)
            ->whereDate('appointment_date', Carbon::today())
            ->count();
        $upcomingAppointments = Appointment::where('doctor_name', $doctorName)
            ->where('appointment_date', '>', Carbon::today())
            ->where('status', 'scheduled')
            ->count();
        $completedAppointments = Appointment::where('doctor_name', $doctorName)
            ->where('status', 'completed')
            ->count();
        $cancelledAppointments = Appointment::where('doctor_name', $doctorName)
            ->where('status', 'cancelled')
            ->count();
        
        $recentAppointments = Appointment::where('doctor_name', $doctorName)
            ->with('user')
            ->latest()
            ->take(10)
            ->get();
        
        $totalPatients = BabyProfile::whereHas('appointments', function($query) use ($doctorName) {
            $query->where('doctor_name', $doctorName);
        })->distinct()->count();
        
        return view('doctor.dashboard', compact(
            'totalAppointments',
            'todayAppointments',
            'upcomingAppointments',
            'completedAppointments',
            'cancelledAppointments',
            'recentAppointments',
            'totalPatients'
        ));
    }

    // ========== APPOINTMENT MANAGEMENT ==========
    
    public function appointments(Request $request)
    {
        $doctorName = Auth::user()->name;
        $status = $request->get('status', 'all');
        
        $query = Appointment::where('doctor_name', $doctorName)->with('user');
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $appointments = $query->orderBy('appointment_date', 'desc')->paginate(15);
        
        return view('doctor.appointments', compact('appointments', 'status'));
    }

    public function showAppointment($id)
    {
        $appointment = Appointment::with('user')->findOrFail($id);
        
        if ($appointment->doctor_name !== Auth::user()->name) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('doctor.appointment-show', compact('appointment'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        
        if ($appointment->doctor_name !== Auth::user()->name) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }
        
        $request->validate([
            'status' => 'required|in:scheduled,completed,cancelled'
        ]);
        
        $appointment->status = $request->status;
        $appointment->save();
        
        return redirect()->back()->with('success', 'Appointment status updated successfully!');
    }

    public function saveMedicalNotes(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        
        if ($appointment->doctor_name !== Auth::user()->name) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }
        
        $request->validate([
            'doctor_notes' => 'nullable|string',
            'prescription' => 'nullable|string',
            'diagnosis' => 'nullable|string|max:255',
        ]);
        
        $appointment->update([
            'doctor_notes' => $request->doctor_notes,
            'prescription' => $request->prescription,
            'diagnosis' => $request->diagnosis,
        ]);
        
        return redirect()->back()->with('success', 'Medical notes saved successfully!');
    }

    // ========== PATIENT MANAGEMENT ==========
    
    public function patients()
    {
        $doctorName = Auth::user()->name;
        
        $patients = BabyProfile::whereHas('appointments', function($query) use ($doctorName) {
            $query->where('doctor_name', $doctorName);
        })->with('user')->get();
        
        return view('doctor.patients', compact('patients'));
    }

    public function showPatient($id)
    {
        $babyProfile = BabyProfile::with('user', 'appointments')->findOrFail($id);
        
        // Check if this patient has seen this doctor
        $hasSeenDoctor = $babyProfile->appointments()
            ->where('doctor_name', Auth::user()->name)
            ->exists();
            
        if (!$hasSeenDoctor) {
            abort(403, 'Unauthorized access.');
        }
        
        $appointments = $babyProfile->appointments()
            ->where('doctor_name', Auth::user()->name)
            ->orderBy('appointment_date', 'desc')
            ->get();
        
        return view('doctor.patient-show', compact('babyProfile', 'appointments'));
    }

    // ========== PROFILE MANAGEMENT ==========
    
    public function profile()
    {
        $doctor = Auth::user();
        return view('doctor.profile', compact('doctor'));
    }

    public function updateProfile(Request $request)
    {
        $doctor = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $doctor->id,
            'phone_number' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'years_of_experience' => 'nullable|integer|min:0|max:50',
            'consultation_fee' => 'nullable|numeric|min:0',
            'available_from' => 'nullable',
            'available_to' => 'nullable',
            'bio' => 'nullable|string|max:1000',
        ]);
        
        $doctor->update($request->only([
            'name', 'email', 'phone_number', 'specialization',
            'license_number', 'years_of_experience', 'consultation_fee',
            'available_from', 'available_to', 'bio'
        ]));
        
        // Update password if provided
        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => 'required|current_password',
                'new_password' => 'required|min:8|confirmed',
            ]);
            $doctor->password = Hash::make($request->new_password);
            $doctor->save();
        }
        
        return redirect()->route('doctor.profile')->with('success', 'Profile updated successfully!');
    }
}