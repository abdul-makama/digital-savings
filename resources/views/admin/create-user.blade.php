@extends('layouts.dashboard')
@section('title', 'Create Member Account')
@section('page-title', 'Create Member Account')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        {{-- Header --}}
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-primary-800 to-primary-700">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">New Member Account</h2>
                    <p class="text-sm text-blue-200">Fill in the details below to create a new savings member account.</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 space-y-6">
            @csrf

            {{-- Personal Info Section --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Personal Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('name') border-red-400 @enderror"
                               placeholder="e.g. Amina Ibrahim">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                        <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" required
                               class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('phone_number') border-red-400 @enderror"
                               placeholder="e.g. 08012345678">
                        @error('phone_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('email') border-red-400 @enderror"
                               placeholder="e.g. amina@email.com">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="next_of_kin" class="block text-sm font-medium text-gray-700 mb-1">Next of Kin <span class="text-red-500">*</span></label>
                        <input type="text" name="next_of_kin" id="next_of_kin" value="{{ old('next_of_kin') }}" required
                               class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('next_of_kin') border-red-400 @enderror"
                               placeholder="e.g. Musa Ibrahim (Brother)">
                        @error('next_of_kin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Home Address <span class="text-red-500">*</span></label>
                        <textarea name="address" id="address" rows="2" required
                                  class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('address') border-red-400 @enderror"
                                  placeholder="e.g. No. 12 Ahmadu Bello Way, Kaduna">{{ old('address') }}</textarea>
                        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Login Credentials</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" id="password" required minlength="8"
                               class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('password') border-red-400 @enderror"
                               placeholder="Min. 8 characters">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Re-enter password">
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Savings Plan</h3>
                <p class="text-xs text-gray-400 mb-4">Set the member's recurring savings target (they can also update this themselves).</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="savings_amount" class="block text-sm font-medium text-gray-700 mb-1">Savings Amount (₦)</label>
                        <input type="number" name="savings_amount" id="savings_amount" value="{{ old('savings_amount') }}"
                               step="0.01" min="0"
                               class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('savings_amount') border-red-400 @enderror"
                               placeholder="e.g. 5000">
                        @error('savings_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="savings_frequency" class="block text-sm font-medium text-gray-700 mb-1">Savings Frequency</label>
                        <select name="savings_frequency" id="savings_frequency"
                                class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                            <option value="">-- Select frequency --</option>
                            <option value="daily"      {{ old('savings_frequency') == 'daily'      ? 'selected' : '' }}>Daily</option>
                            <option value="weekly"     {{ old('savings_frequency') == 'weekly'     ? 'selected' : '' }}>Weekly</option>
                            <option value="bi-weekly"  {{ old('savings_frequency') == 'bi-weekly'  ? 'selected' : '' }}>Bi-Weekly</option>
                            <option value="monthly"    {{ old('savings_frequency') == 'monthly'    ? 'selected' : '' }}>Monthly</option>
                            <option value="6-months"   {{ old('savings_frequency') == '6-months'   ? 'selected' : '' }}>Every 6 Months</option>
                            <option value="yearly"     {{ old('savings_frequency') == 'yearly'     ? 'selected' : '' }}>Yearly</option>
                        </select>
                        @error('savings_frequency') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Initial Deposit</h3>
                <p class="text-xs text-gray-400 mb-4">Optionally credit the account with an opening balance upon creation.</p>
                <div>
                    <label for="initial_deposit" class="block text-sm font-medium text-gray-700 mb-1">Opening Balance (₦)</label>
                    <input type="number" name="initial_deposit" id="initial_deposit" value="{{ old('initial_deposit') }}"
                           step="0.01" min="0"
                           class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('initial_deposit') border-red-400 @enderror"
                           placeholder="e.g. 10000 (leave blank for ₦0)">
                    @error('initial_deposit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-4 pt-2">
                <a href="{{ route('admin.users') }}" class="flex-1 text-center border border-gray-300 text-gray-600 hover:bg-gray-50 font-semibold py-3 px-4 rounded-lg transition-colors">
                    Cancel
                </a>
                <button type="submit" class="flex-1 bg-secondary-600 hover:bg-secondary-500 text-white font-bold py-3 px-4 rounded-lg transition-colors">
                    Create Account
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
