@extends('layouts.dashboard')
@section('title', 'Fund Account')
@section('page-title', 'Fund Account (Deposit)')

@section('content')
<div class="max-w-2xl mx-auto">

    {{-- ── DEPOSIT INSTRUCTIONS ── --}}
    <div class="bg-primary-800 text-white rounded-2xl p-6 mb-6 shadow">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center shrink-0 mt-1">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-lg mb-2">How to Make a Deposit</h2>
                <ol class="space-y-1.5 text-sm text-blue-100">
                    <li class="flex gap-2"><span class="font-bold text-secondary-400 shrink-0">1.</span> Transfer your desired amount to the admin's bank account below.</li>
                    <li class="flex gap-2"><span class="font-bold text-secondary-400 shrink-0">2.</span> Take a screenshot or photo of your transfer receipt/confirmation.</li>
                    <li class="flex gap-2"><span class="font-bold text-secondary-400 shrink-0">3.</span> Fill in the amount and upload your receipt using the form below.</li>
                    <li class="flex gap-2"><span class="font-bold text-secondary-400 shrink-0">4.</span> Our admin will verify your payment and credit your account — typically within a few hours.</li>
                </ol>
            </div>
        </div>
    </div>

    {{-- ── ADMIN BANK DETAILS ── --}}
    <div class="bg-secondary-50 border-2 border-secondary-200 rounded-2xl p-6 mb-6">
        <h3 class="font-bold text-secondary-700 mb-4 flex items-center gap-2">
            <svg class="h-5 w-5 text-secondary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            Admin Bank Account Details
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg p-4 border border-secondary-100">
                <div class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Bank Name</div>
                <div class="font-bold text-primary-800 text-sm">
                    {{-- TODO: Replace with your actual bank name --}}
                    [BANK NAME HERE]
                </div>
            </div>
            <div class="bg-white rounded-lg p-4 border border-secondary-100">
                <div class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Account Number</div>
                <div class="font-bold text-primary-800 text-sm font-mono tracking-widest">
                    {{-- TODO: Replace with your actual account number --}}
                    [ACCT NO. HERE]
                </div>
            </div>
            <div class="bg-white rounded-lg p-4 border border-secondary-100">
                <div class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Account Name</div>
                <div class="font-bold text-primary-800 text-sm">
                    {{-- TODO: Replace with actual account name --}}
                    [ACCOUNT NAME HERE]
                </div>
            </div>
        </div>
        <p class="text-xs text-secondary-700 mt-3 font-medium">
            ⚠️ Transfer to the exact account above, then upload your receipt. Do not send without uploading proof.
        </p>
    </div>

    {{-- ── DEPOSIT FORM ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-bold text-primary-800 mb-5">Submit Your Deposit</h3>

        <form method="POST" action="{{ route('user.deposit.submit') }}" enctype="multipart/form-data" novalidate>
            @csrf

            <div class="space-y-5">
                {{-- Amount --}}
                <div>
                    <label for="amount" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Amount Transferred (₦)
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 font-bold text-gray-500 text-sm">₦</span>
                        <input type="number" id="amount" name="amount"
                               value="{{ old('amount') }}"
                               min="100"
                               step="0.01"
                               placeholder="Enter exact amount transferred"
                               class="w-full rounded-lg border @error('amount') border-red-400 bg-red-50 @else border-gray-300 @enderror pl-8 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                               required>
                    </div>
                    @error('amount')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-400 mt-1">Minimum deposit: ₦100</p>
                </div>

                {{-- Receipt Upload --}}
                <div>
                    <label for="receipt" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Upload Transfer Receipt
                    </label>
                    <div class="border-2 border-dashed @error('receipt') border-red-400 @else border-gray-200 @enderror rounded-xl p-6 text-center hover:border-secondary-400 transition-colors cursor-pointer"
                         onclick="document.getElementById('receipt').click()">
                        <svg class="h-10 w-10 text-gray-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm text-gray-500" id="file-label">Click to upload receipt image</p>
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF or WebP — max 4MB</p>
                    </div>
                    <input type="file" id="receipt" name="receipt"
                           accept="image/*"
                           class="hidden"
                           onchange="document.getElementById('file-label').textContent = this.files[0]?.name || 'Click to upload receipt image'">
                    @error('receipt')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <button type="submit"
                    class="mt-6 w-full py-3.5 bg-secondary-600 hover:bg-secondary-500 rounded-xl font-bold text-white shadow transition-all text-sm">
                Submit Deposit Request
            </button>
        </form>
    </div>
</div>
@endsection
