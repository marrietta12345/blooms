@extends('layouts.app')

@section('title', 'Frequently Asked Questions')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <!-- Header Section -->
    <div class="text-center mb-10">
        <div class="w-20 h-20 bg-gradient-to-r from-purple-100 to-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-question-circle text-purple-600 text-3xl"></i>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-3">Frequently Asked Questions</h1>
        <p class="text-gray-500 text-lg">Everything you need to know about BloomsCare</p>
    </div>

    <!-- Search Bar -->
    <div class="mb-8">
        <div class="relative">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" 
                   id="searchFaq" 
                   placeholder="Search questions..." 
                   class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent">
        </div>
    </div>

    <!-- FAQ Categories -->
    <div class="flex flex-wrap gap-3 mb-8">
        <button onclick="filterCategory('all')" class="category-btn active px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-medium transition">All Questions</button>
        <button onclick="filterCategory('account')" class="category-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-purple-100 transition">Account</button>
        <button onclick="filterCategory('baby')" class="category-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-purple-100 transition">Baby Profile</button>
        <button onclick="filterCategory('appointment')" class="category-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-purple-100 transition">Appointments</button>
        <button onclick="filterCategory('health')" class="category-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-purple-100 transition">Health & Growth</button>
        <button onclick="filterCategory('security')" class="category-btn px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-purple-100 transition">Security & Privacy</button>
    </div>

    <!-- FAQ Accordion -->
    <div class="space-y-4">
        
        <!-- Account Category -->
        <div class="faq-item" data-category="account">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(1)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">How do I create an account?</h3>
                    <i id="faq-icon-1" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-1" class="hidden px-6 pb-4 text-gray-600">
                    Click the "Sign Up" button on the homepage, fill in your name, email address, and create a password. You'll receive a confirmation email to verify your account.
                </div>
            </div>
        </div>

        <div class="faq-item" data-category="account">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(2)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">How do I reset my password?</h3>
                    <i id="faq-icon-2" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-2" class="hidden px-6 pb-4 text-gray-600">
                    Click "Forgot Password" on the login page, enter your registered email address, and you'll receive a password reset link. Click the link to create a new password.
                </div>
            </div>
        </div>

        <div class="faq-item" data-category="account">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(3)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">Can I have multiple accounts?</h3>
                    <i id="faq-icon-3" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-3" class="hidden px-6 pb-4 text-gray-600">
                    Each user should have only one account. If you need to manage multiple babies, you can add all baby profiles under a single account.
                </div>
            </div>
        </div>

        <!-- Baby Profile Category -->
        <div class="faq-item" data-category="baby">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(4)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">How do I add my baby's profile?</h3>
                    <i id="faq-icon-4" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-4" class="hidden px-6 pb-4 text-gray-600">
                    Click "Add Baby" on your dashboard, fill in your baby's name, birth date, and gender. You can also add additional information like birth weight, height, and medical history.
                </div>
            </div>
        </div>

        <div class="faq-item" data-category="baby">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(5)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">Can I add multiple babies?</h3>
                    <i id="faq-icon-5" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-5" class="hidden px-6 pb-4 text-gray-600">
                    Yes! You can add profiles for all your babies. Simply click "Add Baby" for each child and fill in their individual details.
                </div>
            </div>
        </div>

        <div class="faq-item" data-category="baby">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(6)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">How do I update my baby's information?</h3>
                    <i id="faq-icon-6" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-6" class="hidden px-6 pb-4 text-gray-600">
                    Go to "My Babies" section, click the edit icon on the baby's card, update the information, and save changes.
                </div>
            </div>
        </div>

        <!-- Appointments Category -->
        <div class="faq-item" data-category="appointment">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(7)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">How do I schedule an appointment?</h3>
                    <i id="faq-icon-7" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-7" class="hidden px-6 pb-4 text-gray-600">
                    Click "Book Appointment" on your dashboard, select your baby, choose a date and time, enter the doctor's name and appointment type, then confirm.
                </div>
            </div>
        </div>

        <div class="faq-item" data-category="appointment">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(8)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">Can I cancel or reschedule an appointment?</h3>
                    <i id="faq-icon-8" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-8" class="hidden px-6 pb-4 text-gray-600">
                    Yes, go to "My Appointments", find the appointment you want to change, and click edit or cancel. You can reschedule up to 24 hours before the appointment time.
                </div>
            </div>
        </div>

        <div class="faq-item" data-category="appointment">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(9)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">Will I receive reminders for appointments?</h3>
                    <i id="faq-icon-9" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-9" class="hidden px-6 pb-4 text-gray-600">
                    Yes, you'll receive email and SMS reminders 24 hours before your scheduled appointment.
                </div>
            </div>
        </div>

        <!-- Health & Growth Category -->
        <div class="faq-item" data-category="health">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(10)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">How do I track my baby's growth?</h3>
                    <i id="faq-icon-10" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-10" class="hidden px-6 pb-4 text-gray-600">
                    Add your baby's height and weight regularly in their profile. The system will generate growth charts and show progress over time.
                </div>
            </div>
        </div>

        <div class="faq-item" data-category="health">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(11)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">What vaccines does my baby need?</h3>
                    <i id="faq-icon-11" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-11" class="hidden px-6 pb-4 text-gray-600">
                    The system provides a recommended vaccine schedule based on your baby's age. Common vaccines include BCG, Hepatitis B, DPT, Polio, MMR, and more.
                </div>
            </div>
        </div>

        <!-- Security & Privacy Category -->
        <div class="faq-item" data-category="security">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(12)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">Is my data secure?</h3>
                    <i id="faq-icon-12" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-12" class="hidden px-6 pb-4 text-gray-600">
                    Absolutely! We use bank-level encryption to protect your data. All information is stored securely and never shared with third parties without your consent.
                </div>
            </div>
        </div>

        <div class="faq-item" data-category="security">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button onclick="toggleFaq(13)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition">
                    <h3 class="font-semibold text-gray-800">Who can access my baby's information?</h3>
                    <i id="faq-icon-13" class="fas fa-chevron-down text-gray-400 transition-transform"></i>
                </button>
                <div id="faq-13" class="hidden px-6 pb-4 text-gray-600">
                    Only you and authorized healthcare providers can access your baby's information. You control who has access to the data.
                </div>
            </div>
        </div>
    </div>

    <!-- Still Have Questions -->
    <div class="mt-12 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-2xl p-8 text-center">
        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-md">
            <i class="fas fa-headset text-purple-600 text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Still have questions?</h3>
        <p class="text-gray-600 mb-6">We're here to help you!</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white text-purple-600 rounded-xl font-medium hover:shadow-md transition">
                <i class="fas fa-envelope"></i>
                Email Support
            </a>
            <a href="#" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl font-medium hover:shadow-lg transition">
                <i class="fas fa-comments"></i>
                Live Chat
            </a>
        </div>
    </div>

</div>

<script>
    // Toggle FAQ answers
    function toggleFaq(id) {
        const answer = document.getElementById(`faq-${id}`);
        const icon = document.getElementById(`faq-icon-${id}`);
        
        if (answer.classList.contains('hidden')) {
            answer.classList.remove('hidden');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
        } else {
            answer.classList.add('hidden');
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
        }
    }

    // Filter FAQ by category
    function filterCategory(category) {
        const faqItems = document.querySelectorAll('.faq-item');
        const buttons = document.querySelectorAll('.category-btn');
        
        // Update active button style
        buttons.forEach(btn => {
            if (btn.textContent.toLowerCase().includes(category) || (category === 'all' && btn.textContent === 'All Questions')) {
                btn.classList.add('bg-purple-600', 'text-white');
                btn.classList.remove('bg-gray-100', 'text-gray-700');
            } else {
                btn.classList.remove('bg-purple-600', 'text-white');
                btn.classList.add('bg-gray-100', 'text-gray-700');
            }
        });
        
        // Filter items
        faqItems.forEach(item => {
            if (category === 'all' || item.dataset.category === category) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // Search functionality
    document.getElementById('searchFaq').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('h3').textContent.toLowerCase();
            if (question.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>

<style>
    .category-btn {
        transition: all 0.3s ease;
    }
    .category-btn:hover {
        transform: translateY(-2px);
    }
</style>
@endsection