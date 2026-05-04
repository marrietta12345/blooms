@extends('layouts.app')

@section('title', 'Doctor Dashboard')

@section('content')
<div class="space-y-6">
    
    <div class="bg-gradient-to-r from-blue-600 to-teal-500 rounded-2xl p-6 text-white">
        <h1 class="text-2xl font-bold">Welcome back, Dr. {{ Auth::user()->name }}</h1>
        <p class="text-white/80 mt-1">Here's what's happening with your practice today</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-sm">Total Appointments</p>
            <p class="text-2xl font-bold text-gray-800">{{ $totalAppointments ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-sm">Today</p>
            <p class="text-2xl font-bold text-green-600">{{ $todayAppointments ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-sm">Upcoming</p>
            <p class="text-2xl font-bold text-blue-600">{{ $upcomingAppointments ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-sm">Completed</p>
            <p class="text-2xl font-bold text-green-600">{{ $completedAppointments ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4">
            <p class="text-gray-500 text-sm">Total Patients</p>
            <p class="text-2xl font-bold text-purple-600">{{ $totalPatients ?? 0 }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('doctor.appointments') }}" class="bg-blue-50 rounded-xl p-4 hover:shadow-md transition">
            <i class="fas fa-calendar-alt text-blue-600 text-xl mb-2 block"></i>
            <h3 class="font-semibold">View Appointments</h3>
            <p class="text-sm text-gray-500">Manage your schedule</p>
        </a>
        <a href="{{ route('doctor.patients') }}" class="bg-purple-50 rounded-xl p-4 hover:shadow-md transition">
            <i class="fas fa-users text-purple-600 text-xl mb-2 block"></i>
            <h3 class="font-semibold">My Patients</h3>
            <p class="text-sm text-gray-500">View patient list</p>
        </a>
        <a href="{{ route('doctor.profile') }}" class="bg-green-50 rounded-xl p-4 hover:shadow-md transition">
            <i class="fas fa-user-md text-green-600 text-xl mb-2 block"></i>
            <h3 class="font-semibold">My Profile</h3>
            <p class="text-sm text-gray-500">Update your information</p>
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h2 class="font-semibold text-gray-800">Recent Appointments</h2>
        </div>
        <div class="p-5">
            @if(isset($recentAppointments) && count($recentAppointments) > 0)
                @foreach($recentAppointments as $appointment)
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg mb-2">
                        <div>
                            <p class="font-medium">{{ $appointment->baby_name }}</p>
                            <p class="text-xs text-gray-500">{{ $appointment->user->name ?? 'N/A' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</p>
                            <span class="inline-block px-2 py-1 rounded-full text-xs 
                                @if($appointment->status == 'scheduled') bg-yellow-100 text-yellow-800
                                @elseif($appointment->status == 'completed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-gray-500 text-center py-4">No appointments yet</p>
            @endif
        </div>
    </div>

</div>
@endsection