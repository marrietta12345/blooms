@extends('layouts.app')

@section('title', 'Manage Doctors')

@section('content')
<div class="space-y-6">
    
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manage Doctors</h1>
            <p class="text-gray-500 mt-1">View and manage all doctors</p>
        </div>
        <button onclick="openAddModal()" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:shadow-lg transition">
            <i class="fas fa-plus mr-2"></i> Add Doctor
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Phone</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Joined</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($doctors as $doctor)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $doctor->id }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                                        {{ strtoupper(substr($doctor->name, 0, 1)) }}
                                    </div>
                                    <span class="ml-3 font-medium">Dr. {{ $doctor->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $doctor->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $doctor->phone_number ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $doctor->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <button onclick="editDoctor({{ $doctor->id }})" class="text-blue-600 hover:text-blue-800 mr-3">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.doctors.delete', $doctor->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this doctor?')">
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
            {{ $doctors->links() }}
        </div>
    </div>

</div>

<!-- Add Doctor Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl max-w-md w-full mx-4">
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-xl font-bold">Add New Doctor</h2>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="{{ route('admin.doctors.store') }}" method="POST" class="p-4">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Full Name *</label>
                <input type="text" name="name" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Email *</label>
                <input type="email" name="email" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Phone Number</label>
                <input type="text" name="phone_number" class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1">Password *</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Confirm Password *</label>
                <input type="password" name="password_confirmation" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-gray-300 rounded-lg">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg">Add Doctor</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
    }
    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }
    function editDoctor(id) {
        window.location.href = '/admin/doctors/' + id + '/edit';
    }
</script>
@endsection