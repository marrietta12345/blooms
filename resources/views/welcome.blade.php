<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BloomsCare - Baby Care System</title>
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
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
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
                
                <div class="hidden md:flex space-x-8">
                    <a href="#features" class="text-gray-700 hover:text-purple-600 transition">Features</a>
                    <a href="#how-it-works" class="text-gray-700 hover:text-purple-600 transition">How It Works</a>
                    <a href="#contact" class="text-gray-700 hover:text-purple-600 transition">Contact</a>
                </div>
                
                <div class="flex space-x-3">
                    <a href="{{ route('login') }}" class="px-5 py-2 text-purple-600 border-2 border-purple-600 rounded-full hover:bg-purple-50 transition font-semibold">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-full hover:shadow-lg transition font-semibold">
                        Sign Up
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-1 gap-12 items-center text-center">
                <div class="animate-fade-in-up">
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                        <span class="bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">Smart Baby Care</span>
                        <br>Management System
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                        Schedule pediatric appointments, track growth, and ensure your baby gets the best healthcare - all in one place.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-full text-lg font-semibold hover:shadow-xl transition text-center">
                            Get Started Free
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                        <a href="#features" class="px-8 py-4 border-2 border-purple-600 text-purple-600 rounded-full text-lg font-semibold hover:bg-purple-50 transition text-center">
                            Learn More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Why Choose BloomsCare?</h2>
                <p class="text-xl text-gray-600">Comprehensive baby care management platform</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-6 hover:shadow-xl transition rounded-2xl">
                    <div class="w-20 h-20 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-alt text-3xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Easy Scheduling</h3>
                    <p class="text-gray-600">Book appointments with pediatricians in just a few clicks</p>
                </div>
                
                <div class="text-center p-6 hover:shadow-xl transition rounded-2xl">
                    <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-3xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Growth Monitoring</h3>
                    <p class="text-gray-600">Track height, weight, and developmental milestones</p>
                </div>
                
                <div class="text-center p-6 hover:shadow-xl transition rounded-2xl">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-medical text-3xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Health Records</h3>
                    <p class="text-gray-600">Secure storage of all medical records</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-20 bg-gradient-to-br from-purple-50 to-indigo-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">How It Works</h2>
                <p class="text-xl text-gray-600">Simple 3-step process to get started</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-24 h-24 bg-purple-600 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-4 shadow-lg">
                        1
                    </div>
                    <h3 class="text-xl font-bold mb-2">Create Account</h3>
                    <p class="text-gray-600">Sign up with your email and create your profile</p>
                </div>
                
                <div class="text-center">
                    <div class="w-24 h-24 bg-indigo-600 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-4 shadow-lg">
                        2
                    </div>
                    <h3 class="text-xl font-bold mb-2">Add Baby Profile</h3>
                    <p class="text-gray-600">Enter baby's details and medical history</p>
                </div>
                
                <div class="text-center">
                    <div class="w-24 h-24 bg-blue-600 text-white rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-4 shadow-lg">
                        3
                    </div>
                    <h3 class="text-xl font-bold mb-2">Book Appointment</h3>
                    <p class="text-gray-600">Schedule appointments with top pediatricians</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="text-3xl">👶</div>
                        <h3 class="text-xl font-bold">BloomsCare</h3>
                    </div>
                    <p class="text-gray-400">Making baby care easier for parents worldwide.</p>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#features" class="hover:text-white">Features</a></li>
                        <li><a href="#how-it-works" class="hover:text-white">How It Works</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">FAQ</a></li>
                        <li><a href="#" class="hover:text-white">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-2xl hover:text-purple-400"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-2xl hover:text-purple-400"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-2xl hover:text-purple-400"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-2xl hover:text-purple-400"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 BloomsCare. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>