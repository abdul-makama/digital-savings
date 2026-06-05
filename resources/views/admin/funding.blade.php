@extends('layouts.dashboard')
@section('title', 'Manual Funding')
@section('page-title', 'Manual Funding')

@section('content')
<div class="max-w-2xl mx-auto">

    {{-- Search Form --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">
        <div class="p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Find User</h2>
            <form method="GET" action="{{ route('admin.funding') }}" class="flex gap-4">
                <div class="flex-1">
                    <label for="search" class="sr-only">Email or Phone</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           placeholder="Enter exact email or phone number..." required
                           class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                </div>
                <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Search
                </button>
            </form>
        </div>
    </div>

    {{-- User Details & Funding Form --}}
    @if(request('search'))
        @if($user)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                {{-- User Info Header --}}
                <div class="p-6 border-b border-gray-200 bg-gray-50 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-primary-700 flex items-center justify-center text-white text-lg font-bold shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-gray-900">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-500 truncate">{{ $user->email }} &bull; {{ $user->phone_number }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-xs text-gray-500 uppercase font-semibold">Current Balance</p>
                        <p class="text-xl font-extrabold text-secondary-700">₦{{ number_format($user->balance, 2) }}</p>
                    </div>
                </div>

                {{-- Current Savings Plan Badge --}}
                @if($user->savings_amount || $user->savings_frequency)
                    <div class="px-6 pt-4">
                        <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200 text-blue-700 text-sm px-3 py-2 rounded-lg">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>
                                Current savings plan:
                                <strong>₦{{ number_format($user->savings_amount ?? 0, 2) }}</strong>
                                {{ $user->savings_frequency ? '/ ' . ucwords(str_replace('-', ' ', $user->savings_frequency)) : '' }}
                            </span>
                        </div>
                    </div>
                @endif

                <div class="p-6 space-y-6">

                    {{-- ── FUNDING FORM ── --}}
                    <form method="POST" action="{{ route('admin.funding.process') }}">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}">

                        <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Apply Transaction</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                            <div>
                                <label for="action" class="block text-sm font-medium text-gray-700 mb-1">Action</label>
                                <select name="action" id="action" required class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                                    <option value="credit">Credit (Deposit)</option>
                                    <option value="debit">Debit (Withdrawal)</option>
                                </select>
                            </div>
                            <div>
                                <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Amount (₦)</label>
                                <input type="number" name="amount" id="amount" step="0.01" min="1" required
                                       class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500"
                                       placeholder="e.g. 5000">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="note" class="block text-sm font-medium text-gray-700 mb-1">Note / Reason (Optional)</label>
                                <input type="text" name="note" id="note"
                                       class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500"
                                       placeholder="e.g. Refund for failed transaction">
                            </div>
                        </div>

                        {{-- ── SAVINGS PLAN ── --}}
                        <div class="border-t border-gray-100 pt-5 mb-5">
                            <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Update Savings Plan <span class="font-normal normal-case text-gray-400">(optional)</span></h4>
                            <p class="text-xs text-gray-400 mb-4">Leave blank to keep the existing savings plan unchanged.</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="savings_amount" class="block text-sm font-medium text-gray-700 mb-1">Savings Amount (₦)</label>
                                    <input type="number" name="savings_amount" id="savings_amount"
                                           step="0.01" min="0"
                                           value="{{ old('savings_amount', $user->savings_amount) }}"
                                           class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500"
                                           placeholder="e.g. 5000">
                                </div>
                                <div>
                                    <label for="savings_frequency" class="block text-sm font-medium text-gray-700 mb-1">Savings Frequency</label>
                                    <select name="savings_frequency" id="savings_frequency"
                                            class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                                        <option value="">-- No change --</option>
                                        <option value="daily"     {{ old('savings_frequency', $user->savings_frequency) == 'daily'     ? 'selected' : '' }}>Daily</option>
                                        <option value="weekly"    {{ old('savings_frequency', $user->savings_frequency) == 'weekly'    ? 'selected' : '' }}>Weekly</option>
                                        <option value="bi-weekly" {{ old('savings_frequency', $user->savings_frequency) == 'bi-weekly' ? 'selected' : '' }}>Bi-Weekly</option>
                                        <option value="monthly"   {{ old('savings_frequency', $user->savings_frequency) == 'monthly'   ? 'selected' : '' }}>Monthly</option>
                                        <option value="6-months"  {{ old('savings_frequency', $user->savings_frequency) == '6-months'  ? 'selected' : '' }}>Every 6 Months</option>
                                        <option value="yearly"    {{ old('savings_frequency', $user->savings_frequency) == 'yearly'    ? 'selected' : '' }}>Yearly</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-secondary-600 hover:bg-secondary-500 text-white font-bold py-3 px-4 rounded-lg transition-colors">
                            Apply Funding
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-red-50 text-red-700 p-4 rounded-xl border border-red-200">
                <p class="font-medium">No user found with that email or phone number.</p>
                <p class="text-sm mt-1">Try searching with the exact registered email or phone.</p>
            </div>
        @endif
    @endif
</div>
@endsection
