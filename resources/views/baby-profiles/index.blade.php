@extends('layouts.app')

@section('title', 'My Babies')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">My Baby Profiles</h1>
            <p class="text-gray-500 mt-1">Manage your little ones' information</p>
        </div>
        <a href="{{ route('baby-profiles.create') }}" class="px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:shadow-lg transition">
            <i class="fas fa-plus mr-2"></i>
            Add Baby
        </a>
    </div>

    <!-- Babies Grid -->
    @if(isset($babies) && count($babies) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($babies as $baby)
                <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300">
                    <!-- Card Header -->
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-500 px-4 py-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-purple-600 text-xl font-bold shadow-md">
                                    {{ strtoupper(substr($baby->baby_name, 0, 1)) }}
                                </div>
                                <div>
                                    <h3 class="text-white font-bold text-lg">{{ $baby->baby_name }}</h3>
                                    <p class="text-white/80 text-xs">{{ ucfirst($baby->gender) }}</p>
                                </div>
                            </div>
                            <span class="px-2 py-1 bg-white/20 rounded-full text-white text-xs">
                                {{ \Carbon\Carbon::parse($baby->birth_date)->diffInMonths(\Carbon\Carbon::now()) }} months
                            </span>
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="p-4">
                        <div class="space-y-2">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-calendar-alt w-5 text-purple-500"></i>
                                <span class="text-sm">Born: {{ \Carbon\Carbon::parse($baby->birth_date)->format('M d, Y') }}</span>
                            </div>
                            @if($baby->birth_weight)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-weight-scale w-5 text-purple-500"></i>
                                <span class="text-sm">Birth Weight: {{ $baby->birth_weight }} kg</span>
                            </div>
                            @endif
                            @if($baby->birth_height)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-ruler w-5 text-purple-500"></i>
                                <span class="text-sm">Birth Height: {{ $baby->birth_height }} cm</span>
                            </div>
                            @endif
                            @if($baby->blood_type)
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-tint w-5 text-purple-500"></i>
                                <span class="text-sm">Blood Type: {{ $baby->blood_type }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Card Footer -->
                    <div class="bg-gray-50 px-4 py-3 flex justify-between">
                        <a href="{{ route('baby-profiles.show', $baby->id) }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                            <i class="fas fa-eye mr-1"></i> View
                        </a>
                        <a href="{{ route('baby-profiles.edit', $baby->id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        <form action="{{ route('baby-profiles.destroy', $baby->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this baby profile?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                <i class="fas fa-trash mr-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-baby-carriage text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">No Baby Profiles Yet</h3>
            <p class="text-gray-500 mb-4">Create your first baby profile to start tracking growth and health</p>
            <a href="{{ route('baby-profiles.create') }}" class="inline-block px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:shadow-lg transition">
                <i class="fas fa-plus mr-2"></i>
                Add Your First Baby
            </a>
        </div>
    @endif

</div>
@endsection