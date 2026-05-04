@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Users</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalUsers ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-purple-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Parents</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalParents ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-friends text-pink-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Doctors</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalDoctors ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-md text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Appointments</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalAppointments ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-check text-green-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Baby Profiles</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalBabies ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-baby-carriage text-amber-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Row - Removed Users link -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="{{ route('admin.doctors') }}" class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-4 hover:shadow-md transition flex items-center justify-between group">
            <div>
                <i class="fas fa-user-md text-purple-600 text-xl mb-2 block"></i>
                <h3 class="font-semibold text-gray-800">Manage Doctors</h3>
                <p class="text-sm text-gray-500">View and manage all doctors</p>
            </div>
            <i class="fas fa-arrow-right text-purple-600 group-hover:translate-x-1 transition"></i>
        </a>

        <a href="{{ route('admin.appointments') }}" class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-4 hover:shadow-md transition flex items-center justify-between group">
            <div>
                <i class="fas fa-calendar-alt text-blue-600 text-xl mb-2 block"></i>
                <h3 class="font-semibold text-gray-800">Manage Appointments</h3>
                <p class="text-sm text-gray-500">View and manage all appointments</p>
            </div>
            <i class="fas fa-arrow-right text-blue-600 group-hover:translate-x-1 transition"></i>
        </a>
    </div>

    <!-- Recent Appointments & Recent Doctors -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Recent Appointments -->
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-semibold text-gray-800">Recent Appointments</h3>
                <a href="{{ route('admin.appointments') }}" class="text-sm text-purple-600">View all →</a>
            </div>
            @if(isset($recentAppointments) && count($recentAppointments) > 0)
                @foreach($recentAppointments as $appointment)
                    <div class="flex justify-between items-center py-2 border-b">
                        <div>
                            <p class="font-medium">{{ $appointment->baby_name }}</p>
                            <p class="text-xs text-gray-500">Dr. {{ $appointment->doctor_name }}</p>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full 
                            @if($appointment->status == 'scheduled') bg-yellow-100 text-yellow-800
                            @elseif($appointment->status == 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </div>
                @endforeach
            @else
                <p class="text-gray-500 text-center py-4">No appointments yet</p>
            @endif
        </div>
        
        <!-- Recent Doctors -->
<div class="bg-white rounded-xl shadow-sm p-5">
    <div class="flex justify-between items-center mb-3">
        <h3 class="font-semibold text-gray-800">Recent Doctors</h3>
        <a href="{{ route('admin.doctors') }}" class="text-sm text-purple-600">View all →</a>
    </div>
    @if(isset($recentDoctors) && count($recentDoctors) > 0)
        @foreach($recentDoctors as $doctor)
            <div class="flex justify-between items-center py-2 border-b">
                <div>
                    <p class="font-medium">Dr. {{ $doctor->name }}</p>
                    <p class="text-xs text-gray-500">{{ $doctor->email }}</p>
                </div>
                <span class="text-xs text-gray-400">{{ $doctor->created_at->diffForHumans() }}</span>
            </div>
        @endforeach
    @else
        <p class="text-gray-500 text-center py-4">No doctors yet</p>
    @endif
</div>

    <!-- System Status -->
    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl p-5">
        <div class="flex flex-col md:flex-row justify-between gap-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-server text-purple-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">System Status</h3>
                    <p class="text-sm text-gray-600">All systems operational</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-4">
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="text-sm text-gray-600">Database: Connected</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-calendar-alt text-gray-400 text-sm"></i>
                    <span class="text-sm text-gray-600">{{ now()->format('F d, Y h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection