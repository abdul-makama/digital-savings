@extends('layouts.app')
@section('title', 'Create Account')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6">
    <div class="w-full max-w-lg">
        {{-- Header --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 mb-6">
                <img src="/logo.png" alt="Bedrees Digital Savings" class="h-16 w-16 rounded-full object-cover shadow-lg">
            </a>
            <h1 class="text-3xl font-extrabold text-primary-800">Create Your Account</h1>
            <p class="mt-2 text-sm text-gray-500">Join Bedrees Digital Savings today</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="space-y-5">
                    {{-- Full Name --}}
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name</label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name') }}"
                               placeholder="e.g. Aminu Ibrahim"
                               class="w-full rounded-lg border @error('name') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 focus:border-transparent transition"
                               required>
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone_number" class="block text-sm font-semibold text-gray-700 mb-1.5">Phone Number</label>
                        <input type="tel" id="phone_number" name="phone_number"
                               value="{{ old('phone_number') }}"
                               placeholder="e.g. 08012345678"
                               class="w-full rounded-lg border @error('phone_number') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                               required>
                        @error('phone_number')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               placeholder="you@example.com"
                               class="w-full rounded-lg border @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                               required>
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-1.5">Home Address</label>
                        <textarea id="address" name="address" rows="2"
                                  placeholder="Your full residential address"
                                  class="w-full rounded-lg border @error('address') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition resize-none"
                                  required>{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Next of Kin --}}
                    <div>
                        <label for="next_of_kin" class="block text-sm font-semibold text-gray-700 mb-1.5">Next of Kin</label>
                        <input type="text" id="next_of_kin" name="next_of_kin"
                               value="{{ old('next_of_kin') }}"
                               placeholder="Full name of next of kin"
                               class="w-full rounded-lg border @error('next_of_kin') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                               required>
                        @error('next_of_kin')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                        <input type="password" id="password" name="password"
                               placeholder="Min. 8 characters"
                               class="w-full rounded-lg border @error('password') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                               required>
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Re-enter your password"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                               required>
                    </div>
                </div>

                <button type="submit"
                        class="mt-7 w-full py-3.5 bg-secondary-600 hover:bg-secondary-500 rounded-xl font-bold text-white shadow transition-all text-sm tracking-wide">
                    Create My Account
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-500">
                Already have an account?
                <a href="{{ route('login') }}" class="text-secondary-600 hover:text-secondary-700 font-semibold">Sign in here</a>
            </p>
        </div>
    </div>
</div>
@endsection
