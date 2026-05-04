@extends('layouts.app')

@section('title', 'Edit ' . $babyProfile->baby_name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6 pb-3 border-b border-gray-200">
            <h2 class="text-2xl font-bold text-gray-800">Edit Baby Profile</h2>
            <a href="{{ route('baby-profiles.index') }}" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </a>
        </div>
        
        <form method="POST" action="{{ route('baby-profiles.update', $babyProfile->id) }}">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                    <i class="fas fa-info-circle text-purple-600 mr-2"></i>
                    Basic Information
                </h3>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-baby text-purple-600 mr-2"></i>
                        Baby's Name *
                    </label>
                    <input type="text" name="baby_name" value="{{ old('baby_name', $babyProfile->baby_name) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                           placeholder="Enter baby's full name">
                    @error('baby_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-calendar-alt text-purple-600 mr-2"></i>
                        Birth Date *
                    </label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $babyProfile->birth_date) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                    @error('birth_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-venus-mars text-purple-600 mr-2"></i>
                        Gender *
                    </label>
                    <select name="gender" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender', $babyProfile->gender) == 'male' ? 'selected' : '' }}>👦 Male</option>
                        <option value="female" {{ old('gender', $babyProfile->gender) == 'female' ? 'selected' : '' }}>👧 Female</option>
                        <option value="other" {{ old('gender', $babyProfile->gender) == 'other' ? 'selected' : '' }}>👶 Other</option>
                    </select>
                    @error('gender')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Birth Information -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                    <i class="fas fa-stethoscope text-purple-600 mr-2"></i>
                    Birth Information
                </h3>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-weight-scale text-purple-600 mr-2"></i>
                            Birth Weight (kg)
                        </label>
                        <input type="number" name="birth_weight" value="{{ old('birth_weight', $babyProfile->birth_weight) }}" step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                               placeholder="e.g., 3.2">
                        @error('birth_weight')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-ruler text-purple-600 mr-2"></i>
                            Birth Height (cm)
                        </label>
                        <input type="number" name="birth_height" value="{{ old('birth_height', $babyProfile->birth_height) }}" step="0.01"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                               placeholder="e.g., 50.5">
                        @error('birth_height')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-tint text-purple-600 mr-2"></i>
                        Blood Type
                    </label>
                    <select name="blood_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
                        <option value="">Select Blood Type</option>
                        <option value="A+" {{ old('blood_type', $babyProfile->blood_type) == 'A+' ? 'selected' : '' }}>A+</option>
                        <option value="A-" {{ old('blood_type', $babyProfile->blood_type) == 'A-' ? 'selected' : '' }}>A-</option>
                        <option value="B+" {{ old('blood_type', $babyProfile->blood_type) == 'B+' ? 'selected' : '' }}>B+</option>
                        <option value="B-" {{ old('blood_type', $babyProfile->blood_type) == 'B-' ? 'selected' : '' }}>B-</option>
                        <option value="AB+" {{ old('blood_type', $babyProfile->blood_type) == 'AB+' ? 'selected' : '' }}>AB+</option>
                        <option value="AB-" {{ old('blood_type', $babyProfile->blood_type) == 'AB-' ? 'selected' : '' }}>AB-</option>
                        <option value="O+" {{ old('blood_type', $babyProfile->blood_type) == 'O+' ? 'selected' : '' }}>O+</option>
                        <option value="O-" {{ old('blood_type', $babyProfile->blood_type) == 'O-' ? 'selected' : '' }}>O-</option>
                    </select>
                    @error('blood_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Medical Information -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">
                    <i class="fas fa-notes-medical text-purple-600 mr-2"></i>
                    Medical Information
                </h3>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-allergies text-purple-600 mr-2"></i>
                        Allergies
                    </label>
                    <textarea name="allergies" rows="2" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                              placeholder="List any allergies (food, medicine, etc.)">{{ old('allergies', $babyProfile->allergies) }}</textarea>
                    @error('allergies')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-file-prescription text-purple-600 mr-2"></i>
                        Medical Conditions
                    </label>
                    <textarea name="medical_conditions" rows="2" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"
                              placeholder="Any existing medical conditions">{{ old('medical_conditions', $babyProfile->medical_conditions) }}</textarea>
                    @error('medical_conditions')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Form Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                <a href="{{ route('baby-profiles.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:shadow-lg transition">
                    <i class="fas fa-save mr-2"></i>
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection