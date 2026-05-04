@extends('layouts.app')

@section('title', 'Edit Doctor')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-6 pb-3 border-b">
            <h2 class="text-2xl font-bold">Edit Doctor</h2>
            <a href="{{ route('admin.doctors') }}" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </a>
        </div>
        
        <form action="{{ route('admin.doctors.update', $doctor->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $doctor->name) }}" required 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $doctor->email) }}" required 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Phone Number</label>
                <input type="text" name="phone_number" value="{{ old('phone_number', $doctor->phone_number) }}" 
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.doctors') }}" class="px-4 py-2 bg-gray-300 rounded-lg">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg">Update Doctor</button>
            </div>
        </form>
    </div>
</div>
@endsection