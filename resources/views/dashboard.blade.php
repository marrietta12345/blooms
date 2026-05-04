@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    
    <!-- Hero Section - New Colors (Purple & Blue Theme) -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-50 via-indigo-50 to-blue-50 p-8">
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 bg-white/60 backdrop-blur-sm rounded-full text-xs font-medium text-indigo-700">✨ Welcome</span>
                        <span class="text-sm text-gray-500">{{ \Carbon\Carbon::now()->format('l, F j') }}</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-gray-900">
                        Hello,<br>
                        <span class="bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">{{ Auth::user()->name }}</span>
                    </h1>
                    <p class="text-gray-500 text-lg max-w-md">Welcome back to BloomsCare 💜</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('baby-profiles.create') }}" class="group flex items-center gap-2 px-5 py-3 bg-white rounded-2xl shadow-sm hover:shadow-md transition-all">
                        <i class="fas fa-plus-circle text-purple-500 group-hover:scale-110 transition"></i>
                        <span class="font-medium text-gray-700">Add Baby</span>
                    </a>
                    <a href="{{ route('appointments.create') }}" class="group flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl shadow-sm hover:shadow-md transition-all">
                        <i class="fas fa-calendar-plus text-white group-hover:rotate-12 transition"></i>
                        <span class="font-medium text-white">Book Appointment</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Decorative Elements - New Colors -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-purple-200 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-indigo-200 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-blue-200 rounded-full opacity-10 blur-3xl"></div>
    </div>

    <!-- Main Action Cards - New Colors -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Add Baby Card -->
        <div class="relative overflow-hidden bg-gradient-to-br from-white to-purple-50/30 rounded-3xl p-6 border border-purple-100 group hover:shadow-xl transition-all">
            <div class="absolute top-0 right-0 w-32 h-32 bg-purple-100 rounded-full -mr-16 -mt-16 opacity-50 group-hover:scale-150 transition"></div>
            <div class="relative z-10">
                <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center mb-5 group-hover:scale-110 transition">
                    <i class="fas fa-baby-carriage text-purple-500 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Add Baby Profile</h3>
                <p class="text-gray-500 text-sm mb-5">Create a profile to track growth, vaccines, and milestones</p>
                <a href="{{ route('baby-profiles.create') }}" class="inline-flex items-center gap-2 text-purple-500 font-medium group-hover:gap-3 transition-all">
                    <span>Get started</span>
                    <i class="fas fa-arrow-right text-sm"></i>
                </a>
            </div>
        </div>

        <!-- Appointment Card -->
        <div class="relative overflow-hidden bg-gradient-to-br from-white to-indigo-50/30 rounded-3xl p-6 border border-indigo-100 group hover:shadow-xl transition-all">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-100 rounded-full -mr-16 -mt-16 opacity-50 group-hover:scale-150 transition"></div>
            <div class="relative z-10">
                <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center mb-5 group-hover:scale-110 transition">
                    <i class="fas fa-calendar-check text-indigo-500 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Schedule Appointment</h3>
                <p class="text-gray-500 text-sm mb-5">Book appointments with trusted pediatricians</p>
                <a href="{{ route('appointments.create') }}" class="inline-flex items-center gap-2 text-indigo-500 font-medium group-hover:gap-3 transition-all">
                    <span>Book now</span>
                    <i class="fas fa-arrow-right text-sm"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Helpful Tips - New Colors -->
    <div class="bg-gradient-to-r from-purple-50/50 to-indigo-50/50 rounded-2xl p-5 border border-purple-100">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-lightbulb text-purple-600 text-sm"></i>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-800">💡 Did you know?</p>
                <p class="text-sm text-gray-600 mt-0.5">Regular checkups in the first year help track your baby's development milestones.</p>
            </div>
        </div>
    </div>

</div>
@endsection