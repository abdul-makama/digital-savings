@extends('layouts.app')
@section('title', 'Sign In')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6">
    <div class="w-full max-w-md">
        {{-- Header --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 mb-6">
                <img src="/logo.png" alt="Bedrees Digital Savings" class="h-16 w-16 rounded-full object-cover shadow-lg">
            </a>
            <h1 class="text-3xl font-extrabold text-primary-800">Welcome Back</h1>
            <p class="mt-2 text-sm text-gray-500">Sign in with your email or phone number</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="space-y-5">
                    <div>
                        <label for="login" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Email Address or Phone Number
                        </label>
                        <input type="text" id="login" name="login"
                               value="{{ old('login') }}"
                               placeholder="Email or phone number"
                               class="w-full rounded-lg border @error('login') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                               autofocus
                               required>
                        @error('login')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                        <input type="password" id="password" name="password"
                               placeholder="Your password"
                               class="w-full rounded-lg border @error('password') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                               required>
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="remember" name="remember"
                               class="w-4 h-4 rounded border-gray-300 text-secondary-600">
                        <label for="remember" class="text-sm text-gray-600">Remember me</label>
                    </div>
                </div>

                <button type="submit"
                        class="mt-7 w-full py-3.5 bg-primary-800 hover:bg-primary-700 rounded-xl font-bold text-white shadow transition-all text-sm tracking-wide">
                    Sign In to Dashboard
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-secondary-600 hover:text-secondary-700 font-semibold">Create one free</a>
            </p>
            <p class="mt-3 text-center text-xs text-gray-400">
                Need help? Call <a href="tel:08137601713" class="text-secondary-600">08137601713</a>
            </p>
        </div>
    </div>
</div>
@endsection
