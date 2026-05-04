@extends('layouts.app')

@section('title', $babyProfile->baby_name . '\'s Profile')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('baby-profiles.index') }}" class="text-purple-600 hover:text-purple-700">
            <i class="fas fa-arrow-left mr-2"></i> Back to My Babies
        </a>
    </div>

    <!-- Profile Header -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl shadow-lg overflow-hidden mb-6">
        <div class="px-6 py-8">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center space-x-4">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-purple-600 text-3xl font-bold shadow-lg">
                        {{ strtoupper(substr($babyProfile->baby_name, 0, 1)) }}
                    </div>
                    <div class="text-white">
                        <h1 class="text-3xl font-bold">{{ $babyProfile->baby_name }}</h1>
                        <p class="text-white/80 mt-1">
                            <i class="fas fa-venus-mars mr-1"></i> {{ ucfirst($babyProfile->gender) }}
                        </p>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('baby-profiles.edit', $babyProfile->id) }}" class="px-4 py-2 bg-white/20 backdrop-blur-sm rounded-lg hover:bg-white/30 transition">
                        <i class="fas fa-edit mr-1"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Basic Information Card -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                <i class="fas fa-info-circle text-purple-600 mr-2"></i>
                Basic Information
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-500">Full Name</span>
                    <span class="font-medium text-gray-800">{{ $babyProfile->baby_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Gender</span>
                    <span class="font-medium text-gray-800 capitalize">{{ $babyProfile->gender }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Birth Date</span>
                    <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($babyProfile->birth_date)->format('F d, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Age</span>
                    <span class="font-medium text-gray-800">
                        {{ \Carbon\Carbon::parse($babyProfile->birth_date)->diffInMonths(\Carbon\Carbon::now()) }} months
                        ({{ \Carbon\Carbon::parse($babyProfile->birth_date)->diffInDays(\Carbon\Carbon::now()) }} days)
                    </span>
                </div>
            </div>
        </div>

        <!-- Birth Information Card -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                <i class="fas fa-stethoscope text-purple-600 mr-2"></i>
                Birth Information
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-500">Birth Weight</span>
                    <span class="font-medium text-gray-800">{{ $babyProfile->birth_weight ?? 'Not recorded' }} {{ $babyProfile->birth_weight ? 'kg' : '' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Birth Height</span>
                    <span class="font-medium text-gray-800">{{ $babyProfile->birth_height ?? 'Not recorded' }} {{ $babyProfile->birth_height ? 'cm' : '' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Blood Type</span>
                    <span class="font-medium text-gray-800">{{ $babyProfile->blood_type ?? 'Not recorded' }}</span>
                </div>
            </div>
        </div>

        <!-- Medical Information Card -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                <i class="fas fa-notes-medical text-purple-600 mr-2"></i>
                Medical Information
            </h3>
            <div class="space-y-3">
                <div>
                    <span class="text-gray-500 block mb-1">Allergies</span>
                    <p class="text-gray-800 bg-gray-50 rounded-lg p-2">{{ $babyProfile->allergies ?? 'No known allergies' }}</p>
                </div>
                <div>
                    <span class="text-gray-500 block mb-1">Medical Conditions</span>
                    <p class="text-gray-800 bg-gray-50 rounded-lg p-2">{{ $babyProfile->medical_conditions ?? 'No medical conditions' }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-purple-200">
                <i class="fas fa-bolt text-purple-600 mr-2"></i>
                Quick Actions
            </h3>
            <div class="space-y-3">
                <a href="{{ route('appointments.create') }}" class="flex items-center justify-between p-3 bg-white rounded-lg hover:shadow-md transition group">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-calendar-plus text-purple-600"></i>
                        <span>Schedule Appointment</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400 group-hover:text-purple-600"></i>
                </a>
                <a href="{{ route('baby-profiles.edit', $babyProfile->id) }}" class="flex items-center justify-between p-3 bg-white rounded-lg hover:shadow-md transition group">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-edit text-purple-600"></i>
                        <span>Edit Profile</span>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400 group-hover:text-purple-600"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-6 flex justify-end space-x-3">
        <a href="{{ route('baby-profiles.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
            Back
        </a>
        <form action="{{ route('baby-profiles.destroy', $babyProfile->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this baby profile?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-trash mr-1"></i> Delete Profile
            </button>
        </form>
    </div>

</div>
@endsection