@extends('layouts.app')

@section('title', 'My Appointments')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6 pb-3 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-calendar-alt text-purple-600 mr-2"></i>
                My Appointments
            </h2>
            <a href="{{ route('appointments.create') }}" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:shadow-lg transition">
                <i class="fas fa-plus mr-2"></i>
                New Appointment
            </a>
        </div>
        
        @if(isset($appointments) && count($appointments) > 0)
            <div class="space-y-4">
                @foreach($appointments as $appointment)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-semibold text-gray-800 text-lg">{{ $appointment->baby_name }}</h3>
                                <p class="text-sm text-gray-600">{{ $appointment->baby_age_months }} months old</p>
                                <p class="text-sm text-gray-600 mt-2">
                                    <i class="fas fa-calendar-alt text-purple-600 mr-1"></i>
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                    at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-user-md text-purple-600 mr-1"></i>
                                    Dr. {{ $appointment->doctor_name }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-stethoscope text-purple-600 mr-1"></i>
                                    {{ ucfirst($appointment->appointment_type) }}
                                </p>
                            </div>
                            <div>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                    @if($appointment->status == 'scheduled') bg-yellow-100 text-yellow-800
                                    @elseif($appointment->status == 'completed') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-calendar-day text-gray-400 text-3xl"></i>
                </div>
                <p class="text-gray-500">No appointments yet</p>
                <p class="text-sm text-gray-400 mt-1">Schedule your first appointment</p>
                <a href="{{ route('appointments.create') }}" class="inline-block mt-4 px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:shadow-lg transition">
                    <i class="fas fa-plus mr-2"></i>
                    Schedule Appointment
                </a>
            </div>
        @endif
    </div>
</div>
@endsection