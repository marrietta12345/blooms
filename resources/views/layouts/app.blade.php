<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BloomsCare - @yield('title', 'Baby Care System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #9333ea, #4f46e5);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .nav-link-active::after {
            width: 100%;
        }
        
        /* Dropdown animation */
        .dropdown-enter {
            transition: all 0.2s ease;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #9333ea, #4f46e5);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #7c3aed;
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Modern Header - Purple & Indigo Theme -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                
                <!-- Logo Section -->
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-lg flex items-center justify-center shadow-md">
                        <span class="text-white text-lg">🌿</span>
                    </div>
                    <div>
                        <a href="{{ url('/') }}" class="text-xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">
                            BloomsCare
                        </a>
                        <p class="text-xs text-gray-400 hidden sm:block">Baby Care System</p>
                    </div>
                </div>

                <!-- Desktop Navigation - Role Based -->
                @auth
                    <div class="hidden md:flex items-center space-x-6">
                        @if(Auth::user()->role === 'admin')
                            <!-- Admin Navigation -->
                            <a href="{{ route('admin.dashboard') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-tachometer-alt mr-1 text-sm"></i>
                                Dashboard
                            </a>
                            <a href="{{ route('admin.doctors') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-user-md mr-1 text-sm"></i>
                                Doctors
                            </a>
                            <a href="{{ route('admin.appointments') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-calendar-alt mr-1 text-sm"></i>
                                Appointments
                            </a>
                        @elseif(Auth::user()->role === 'doctor')
                            <!-- Doctor Navigation -->
                            <a href="{{ route('doctor.dashboard') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-tachometer-alt mr-1 text-sm"></i>
                                Dashboard
                            </a>
                            <a href="{{ route('doctor.appointments') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-calendar-alt mr-1 text-sm"></i>
                                Appointments
                            </a>
                            <a href="{{ route('doctor.patients') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-users mr-1 text-sm"></i>
                                My Patients
                            </a>
                            <a href="{{ route('doctor.profile') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-user-md mr-1 text-sm"></i>
                                Profile
                            </a>
                        @else
                            <!-- Parent Navigation -->
                            <a href="{{ route('dashboard') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-home mr-1 text-sm"></i>
                                Home
                            </a>
                            <a href="{{ route('appointments.create') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-calendar-plus mr-1 text-sm"></i>
                                Book
                            </a>
                            <a href="{{ route('baby-profiles.create') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-baby-carriage mr-1 text-sm"></i>
                                Add Baby
                            </a>
                            <a href="{{ route('baby-profiles.index') }}" class="nav-link text-gray-700 hover:text-purple-600 font-medium px-1 py-1">
                                <i class="fas fa-baby mr-1 text-sm"></i>
                                My Babies
                            </a>
                        @endif
                    </div>
                @endauth

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    @auth
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none group">
                                <div class="w-8 h-8 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-md">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="hidden md:block text-left">
                                    <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ ucfirst(Auth::user()->role ?? 'Parent') }}</p>
                                </div>
                                <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-200 group-hover:rotate-180"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-1 border border-gray-100 z-50 overflow-hidden" style="display: none;">
                                <a href="{{ route('profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-purple-50 hover:text-purple-600 transition">
                                    <i class="fas fa-user-circle w-5 text-gray-400"></i>
                                    <span class="ml-2">My Profile</span>
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                        <i class="fas fa-sign-out-alt w-5"></i>
                                        <span class="ml-2">Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth
                    
                    @guest
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="px-5 py-2 text-purple-600 border-2 border-purple-600 rounded-xl hover:bg-purple-50 transition font-medium text-sm">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" class="px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl hover:shadow-lg transition font-medium text-sm">
                                Get Started
                                <i class="fas fa-arrow-right ml-1 text-xs"></i>
                            </a>
                        </div>
                    @endguest
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-button" class="md:hidden text-gray-600 hover:text-purple-600 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 py-2">
            @auth
                <div class="px-4 py-2 border-b border-gray-100">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </div>
                
                @if(Auth::user()->role === 'admin')
                    <!-- Admin Mobile Menu -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-tachometer-alt w-5 text-purple-600"></i>
                        <span class="ml-3">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.doctors') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-user-md w-5 text-purple-600"></i>
                        <span class="ml-3">Doctors</span>
                    </a>
                    <a href="{{ route('admin.appointments') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-calendar-alt w-5 text-purple-600"></i>
                        <span class="ml-3">Appointments</span>
                    </a>
                @elseif(Auth::user()->role === 'doctor')
                    <!-- Doctor Mobile Menu -->
                    <a href="{{ route('doctor.dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-tachometer-alt w-5 text-purple-600"></i>
                        <span class="ml-3">Dashboard</span>
                    </a>
                    <a href="{{ route('doctor.appointments') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-calendar-alt w-5 text-purple-600"></i>
                        <span class="ml-3">Appointments</span>
                    </a>
                    <a href="{{ route('doctor.patients') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-users w-5 text-purple-600"></i>
                        <span class="ml-3">My Patients</span>
                    </a>
                    <a href="{{ route('doctor.profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-user-md w-5 text-purple-600"></i>
                        <span class="ml-3">Profile</span>
                    </a>
                @else
                    <!-- Parent Mobile Menu -->
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-home w-5 text-purple-600"></i>
                        <span class="ml-3">Home</span>
                    </a>
                    <a href="{{ route('appointments.create') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-calendar-plus w-5 text-purple-600"></i>
                        <span class="ml-3">Book Appointment</span>
                    </a>
                    <a href="{{ route('baby-profiles.create') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-baby-carriage w-5 text-purple-600"></i>
                        <span class="ml-3">Add Baby</span>
                    </a>
                    <a href="{{ route('baby-profiles.index') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                        <i class="fas fa-baby w-5 text-purple-600"></i>
                        <span class="ml-3">My Babies</span>
                    </a>
                @endif
                
                <a href="{{ route('profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-purple-50 transition">
                    <i class="fas fa-user-circle w-5 text-purple-600"></i>
                    <span class="ml-3">My Profile</span>
                </a>
                
                <div class="border-t border-gray-100 mt-2 pt-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-3 text-red-600 hover:bg-red-50 transition">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            <span class="ml-3">Logout</span>
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-lg shadow-sm animate-slideIn">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm animate-slideIn">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3 text-lg"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>

    <style>
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-slideIn {
            animation: slideIn 0.3s ease-out;
        }
    </style>

    <!-- Alpine.js for dropdown -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Mobile Menu Toggle Script -->
    <script>
        const menuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (menuButton) {
            menuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
        
        // Close mobile menu when clicking a link
        const mobileLinks = document.querySelectorAll('#mobile-menu a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    </script>

</body>
</html>