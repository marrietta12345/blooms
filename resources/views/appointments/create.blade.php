@extends('layouts.app')

@section('title', 'Schedule Appointment')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6 pb-3 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800">Schedule Appointment</h2>
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </a>
        </div>
        
        @if($babies && count($babies) > 0)
            <form method="POST" action="{{ route('appointments.store') }}">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-baby text-purple-600 mr-2"></i>
                        Baby's Name *
                    </label>
                    <select name="baby_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                        <option value="">Select Baby</option>
                        @foreach($babies as $baby)
                            <option value="{{ $baby->baby_name }}" {{ old('baby_name') == $baby->baby_name ? 'selected' : '' }}>
                                {{ $baby->baby_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('baby_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-chart-line text-purple-600 mr-2"></i>
                        Baby's Age (months) *
                    </label>
                    <input type="number" name="baby_age_months" value="{{ old('baby_age_months') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                           placeholder="Enter age in months">
                    @error('baby_age_months')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-calendar-alt text-purple-600 mr-2"></i>
                            Appointment Date *
                        </label>
                        <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                        @error('appointment_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-clock text-purple-600 mr-2"></i>
                            Appointment Time *
                        </label>
                        <input type="time" name="appointment_time" value="{{ old('appointment_time') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                        @error('appointment_time')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user-md text-purple-600 mr-2"></i>
                        Doctor's Name *
                    </label>
                    <input type="text" name="doctor_name" value="{{ old('doctor_name') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                           placeholder="Enter doctor's name">
                    @error('doctor_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-stethoscope text-purple-600 mr-2"></i>
                        Appointment Type *
                    </label>
                    <select name="appointment_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                        <option value="">Select Appointment Type</option>
                        <option value="checkup" {{ old('appointment_type') == 'checkup' ? 'selected' : '' }}>🏥 Regular Checkup</option>
                        <option value="vaccination" {{ old('appointment_type') == 'vaccination' ? 'selected' : '' }}>💉 Vaccination</option>
                        <option value="growth_monitoring" {{ old('appointment_type') == 'growth_monitoring' ? 'selected' : '' }}>📊 Growth Monitoring</option>
                        <option value="sick_visit" {{ old('appointment_type') == 'sick_visit' ? 'selected' : '' }}>🤒 Sick Visit</option>
                        <option value="consultation" {{ old('appointment_type') == 'consultation' ? 'selected' : '' }}>💬 Consultation</option>
                    </select>
                    @error('appointment_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-notes-medical text-purple-600 mr-2"></i>
                        Additional Notes (Optional)
                    </label>
                    <textarea name="notes" rows="3" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                              placeholder="Any special notes or concerns...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:shadow-lg transition">
                        <i class="fas fa-save mr-2"></i>
                        Schedule Appointment
                    </button>
                </div>
            </form>
        @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-baby-carriage text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">No Baby Profiles Yet</h3>
                <p class="text-gray-500 mb-4">Please add a baby profile before scheduling an appointment.</p>
                <a href="{{ route('baby-profiles.create') }}" class="inline-block px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:shadow-lg transition">
                    <i class="fas fa-plus mr-2"></i>
                    Add Baby Profile First
                </a>
            </div>
        @endif
    </div>
</div>
@endsection