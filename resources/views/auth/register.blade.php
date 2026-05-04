<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - BloomsCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 via-indigo-50 to-blue-50">
    
    <!-- Navigation -->
    <nav class="bg-white/90 backdrop-blur-md shadow-lg fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-3">
                    <div class="text-4xl">👶</div>
                    <div>
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">BloomsCare</h1>
                        <p class="text-xs text-gray-500">Baby Care System</p>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    <a href="{{ route('login') }}" class="px-5 py-2 text-purple-600 border-2 border-purple-600 rounded-full hover:bg-purple-50 transition font-semibold">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Register Form -->
    <section class="pt-32 pb-20 px-4">
        <div class="max-w-2xl mx-auto">
            <div class="animate-fade-in-up">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="text-6xl mb-4">🌱</div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Join BloomsCare</h2>
                    <p class="text-gray-600">Create your account to start caring for your baby</p>
                </div>

                <!-- Form Container -->
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-8">
                    @if($errors->any())
                        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">
                            <p class="font-medium">Please fix the following errors:</p>
                            <ul class="list-disc list-inside mt-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <!-- Account Information -->
                        <div class="space-y-6">
                            <h3 class="text-lg font-bold text-gray-800 border-b-2 border-purple-600 pb-2">
                                <i class="fas fa-user-circle mr-2 text-purple-600"></i>
                                Account Information
                            </h3>
                            
                            <!-- Full Name -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-user mr-2 text-purple-600"></i>
                                    Full Name *
                                </label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-600"
                                       placeholder="John Doe">
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-envelope mr-2 text-purple-600"></i>
                                    Email Address *
                                </label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-600"
                                       placeholder="john@example.com">
                                <p class="text-xs text-gray-500 mt-1">We'll never share your email with anyone else.</p>
                            </div>

                            <!-- Password -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-lock mr-2 text-purple-600"></i>
                                    Password *
                                </label>
                                <div class="relative">
                                    <input type="password" name="password" id="password" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-600"
                                           placeholder="Create a strong password">
                                    <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-3 text-gray-500 hover:text-purple-600">
                                        <i id="passwordIcon" class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Minimum 8 characters with uppercase, lowercase, and number.</p>
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">
                                    <i class="fas fa-check-circle mr-2 text-purple-600"></i>
                                    Confirm Password *
                                </label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" id="password_confirmation" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-600"
                                           placeholder="Confirm your password">
                                    <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-3 top-3 text-gray-500 hover:text-purple-600">
                                        <i id="confirmIcon" class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mt-8">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="terms" required class="w-4 h-4 text-purple-600 rounded focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-700">
                                    I agree to the <a href="#" class="text-purple-600 hover:underline">Terms of Service</a> and 
                                    <a href="#" class="text-purple-600 hover:underline">Privacy Policy</a>
                                </span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full mt-8 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold py-3 px-4 rounded-xl hover:shadow-lg transition duration-300 transform hover:scale-105">
                            <i class="fas fa-user-plus mr-2"></i>
                            Create Account
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500">Already have an account?</span>
                        </div>
                    </div>

                    <!-- Login Link -->
                    <p class="text-center">
                        <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:text-purple-700 hover:underline">
                            <i class="fas fa-sign-in-alt mr-1"></i>
                            Sign in to your existing account
                        </a>
                    </p>

                    <!-- Benefits -->
                    <div class="mt-8 p-4 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl">
                        <p class="text-sm font-semibold text-gray-800 mb-2">
                            <i class="fas fa-gift text-purple-600 mr-2"></i>
                            By joining BloomsCare, you'll get:
                        </p>
                        <div class="grid grid-cols-2 gap-2 text-xs text-gray-600">
                            <div><i class="fas fa-check-circle text-green-500 mr-2"></i>Free baby health tracking</div>
                            <div><i class="fas fa-check-circle text-green-500 mr-2"></i>Growth monitoring</div>
                            <div><i class="fas fa-check-circle text-green-500 mr-2"></i>Access to pediatricians</div>
                            <div><i class="fas fa-check-circle text-green-500 mr-2"></i>Secure health records</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId === 'password' ? 'passwordIcon' : 'confirmIcon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>