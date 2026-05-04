<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use App\Models\BabyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only area.');
        }
    }
    
    public function dashboard()
    {
        $this->checkAdmin();
        
        $totalUsers = User::count();
        $totalParents = User::where('role', 'parent')->count();
        $totalDoctors = User::where('role', 'doctor')->count();
        $totalAppointments = Appointment::count();
        $totalBabies = BabyProfile::count();
        $recentAppointments = Appointment::with('user')->latest()->take(5)->get();
        $recentDoctors = User::where('role', 'doctor')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalUsers', 'totalParents', 'totalDoctors', 
            'totalAppointments', 'totalBabies', 
            'recentAppointments', 'recentDoctors'
        ));
    }

    // ========== DOCTOR MANAGEMENT ==========
    
    public function doctors()
    {
        $this->checkAdmin();
        $doctors = User::where('role', 'doctor')->paginate(20);
        return view('admin.doctors', compact('doctors'));
    }

    public function storeDoctor(Request $request)
    {
        $this->checkAdmin();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone_number' => 'nullable|string|max:20',
        ]);
        
        $doctor = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'doctor',
            'phone_number' => $request->phone_number,
        ]);
        
        return redirect()->route('admin.doctors')->with('success', 'Doctor added successfully!');
    }

    public function editDoctor($id)
    {
        $this->checkAdmin();
        $doctor = User::findOrFail($id);
        
        if ($doctor->role !== 'doctor') {
            return redirect()->route('admin.doctors')->with('error', 'User is not a doctor.');
        }
        
        return view('admin.doctors-edit', compact('doctor'));
    }

    public function updateDoctor(Request $request, $id)
    {
        $this->checkAdmin();
        $doctor = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone_number' => 'nullable|string|max:20',
        ]);
        
        $doctor->update($request->only(['name', 'email', 'phone_number']));
        
        return redirect()->route('admin.doctors')->with('success', 'Doctor updated successfully!');
    }

    public function deleteDoctor($id)
    {
        $this->checkAdmin();
        $doctor = User::findOrFail($id);
        
        if ($doctor->role !== 'doctor') {
            return redirect()->back()->with('error', 'User is not a doctor.');
        }
        
        if ($doctor->id === Auth::id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }
        
        $doctor->delete();
        return redirect()->route('admin.doctors')->with('success', 'Doctor removed successfully!');
    }

    // ========== APPOINTMENT MANAGEMENT ==========
    
    public function appointments()
    {
        $this->checkAdmin();
        $appointments = Appointment::with('user')->latest()->paginate(20);
        return view('admin.appointments', compact('appointments'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $this->checkAdmin();
        $appointment = Appointment::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();
        
        return redirect()->back()->with('success', 'Appointment status updated!');
    }

    public function deleteAppointment($id)
    {
        $this->checkAdmin();
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();
        
        return redirect()->back()->with('success', 'Appointment deleted successfully!');
    }
}