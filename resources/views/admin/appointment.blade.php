@extends('layouts.app')

@section('title', 'Manage Appointments')

@section('content')
<div class="space-y-6">
    
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manage Appointments</h1>
            <p class="text-gray-500 mt-1">View and manage all appointments</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Baby Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Parent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Doctor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Date & Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appointment)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm">{{ $appointment->id }}</td>
                            <td class="px-6 py-4 text-sm font-medium">{{ $appointment->baby_name }}</td>
                            <td class="px-6 py-4 text-sm">{{ $appointment->user->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm">Dr. {{ $appointment->doctor_name }}</td>
                            <td class="px-6 py-4 text-sm">
                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                <br><span class="text-xs">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.appointments.update-status', $appointment->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" 
                                        class="text-xs px-2 py-1 rounded-full
                                        @if($appointment->status == 'scheduled') bg-yellow-100 text-yellow-800
                                        @elseif($appointment->status == 'completed') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        <option value="scheduled" {{ $appointment->status == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.appointments.delete', $appointment->id) }}" method="POST" onsubmit="return confirm('Delete this appointment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t">
            {{ $appointments->links() }}
        </div>
    </div>

</div>
@endsection