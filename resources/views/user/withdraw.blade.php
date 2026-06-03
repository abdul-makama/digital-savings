@extends('layouts.dashboard')
@section('title', 'Request Withdrawal')
@section('page-title', 'Request Withdrawal')

@section('content')
<div class="max-w-xl mx-auto">

    {{-- Balance Card --}}
    <div class="bg-primary-800 text-white rounded-2xl p-6 mb-6 flex items-center justify-between shadow">
        <div>
            <div class="text-sm font-medium text-blue-200 mb-1">Available Balance</div>
            <div class="text-3xl font-extrabold">₦{{ number_format($user->balance, 2) }}</div>
        </div>
        <div class="w-14 h-14 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="h-7 w-7 text-secondary-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    @if($user->balance < 500)
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6 text-yellow-800 text-sm flex items-start gap-3">
            <svg class="h-5 w-5 shrink-0 text-yellow-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <p>Your balance is below the minimum withdrawal amount of ₦500. Please fund your account first.</p>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-bold text-primary-800 mb-1">Withdrawal Request</h3>
        <p class="text-sm text-gray-500 mb-6">Enter the amount and provide your bank details. Our admin will manually transfer the funds to your account.</p>

        <form method="POST" action="{{ route('user.withdraw.submit') }}" novalidate>
            @csrf

            <div class="space-y-5">
                {{-- Amount --}}
                <div>
                    <label for="amount" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Amount to Withdraw (₦)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 font-bold text-gray-500 text-sm">₦</span>
                        <input type="number" id="amount" name="amount"
                               value="{{ old('amount') }}"
                               min="500"
                               max="{{ $user->balance }}"
                               step="0.01"
                               placeholder="Amount to withdraw"
                               class="w-full rounded-lg border @error('amount') border-red-400 bg-red-50 @else border-gray-300 @enderror pl-8 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                               required>
                    </div>
                    @error('amount')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-400 mt-1">Minimum: ₦500 &middot; Maximum: ₦{{ number_format($user->balance, 2) }}</p>
                </div>

                <hr class="border-gray-100">
                <p class="text-sm font-semibold text-gray-600">Your Bank Details</p>

                {{-- Bank Name --}}
                <div>
                    <label for="bank_name" class="block text-sm font-semibold text-gray-700 mb-1.5">Bank Name</label>
                    <input type="text" id="bank_name" name="bank_name"
                           value="{{ old('bank_name') }}"
                           placeholder="e.g. First Bank, GTBank, Opay"
                           class="w-full rounded-lg border @error('bank_name') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                           required>
                    @error('bank_name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Account Number --}}
                <div>
                    <label for="account_number" class="block text-sm font-semibold text-gray-700 mb-1.5">Account Number</label>
                    <input type="text" id="account_number" name="account_number"
                           value="{{ old('account_number') }}"
                           placeholder="10-digit account number"
                           maxlength="20"
                           class="w-full rounded-lg border @error('account_number') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                           required>
                    @error('account_number')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Account Name --}}
                <div>
                    <label for="account_name" class="block text-sm font-semibold text-gray-700 mb-1.5">Account Name</label>
                    <input type="text" id="account_name" name="account_name"
                           value="{{ old('account_name') }}"
                           placeholder="Name on your bank account"
                           class="w-full rounded-lg border @error('account_name') border-red-400 bg-red-50 @else border-gray-300 @enderror px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                           required>
                    @error('account_name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-xs text-yellow-700">
                ⚠️ Double-check your bank details before submitting. Incorrect details may delay your payment.
            </div>

            <button type="submit"
                    {{ $user->balance < 500 ? 'disabled' : '' }}
                    class="mt-5 w-full py-3.5 bg-primary-800 hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-xl font-bold text-white shadow transition-all text-sm">
                Submit Withdrawal Request
            </button>
        </form>
    </div>
</div>
@endsection
