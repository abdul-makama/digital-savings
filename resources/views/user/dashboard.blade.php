@extends('layouts.dashboard')
@section('title', 'My Dashboard')
@section('page-title', 'Overview')

@section('content')
{{-- ── KPI CARDS ── --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    {{-- Balance --}}
    <div class="bg-primary-800 rounded-2xl p-6 text-white shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="text-sm font-medium text-blue-200">Current Balance</div>
            <div class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-extrabold">₦{{ number_format($user->balance, 2) }}</div>
        <div class="text-xs text-blue-200 mt-1">Live account balance</div>
    </div>

    {{-- Total Deposited --}}
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="text-sm font-medium text-gray-500">Total Saved</div>
            <div class="w-9 h-9 rounded-full bg-green-50 flex items-center justify-center">
                <svg class="h-5 w-5 text-secondary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-extrabold text-primary-800">₦{{ number_format($totalSavings, 2) }}</div>
        <div class="text-xs text-gray-400 mt-1">Total confirmed deposits</div>
    </div>

    {{-- Pending Count --}}
    @php $pendingCount = $user->transactions()->where('status','pending')->count(); @endphp
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="text-sm font-medium text-gray-500">Pending</div>
            <div class="w-9 h-9 rounded-full bg-yellow-50 flex items-center justify-center">
                <svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-extrabold text-yellow-600">{{ $pendingCount }}</div>
        <div class="text-xs text-gray-400 mt-1">Awaiting admin processing</div>
    </div>
</div>

{{-- ── QUICK ACTIONS ── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
    <a href="{{ route('user.deposit') }}"
       class="flex items-center gap-4 bg-secondary-600 hover:bg-secondary-500 rounded-xl p-5 text-white shadow transition-colors group">
        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
        </div>
        <div>
            <div class="font-bold text-base">Fund Account</div>
            <div class="text-green-100 text-xs mt-0.5">Make a new deposit</div>
        </div>
    </a>
    <a href="{{ route('user.withdraw') }}"
       class="flex items-center gap-4 bg-primary-800 hover:bg-primary-700 rounded-xl p-5 text-white shadow transition-colors">
        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <div>
            <div class="font-bold text-base">Request Withdrawal</div>
            <div class="text-blue-200 text-xs mt-0.5">Transfer funds to your bank</div>
        </div>
    </a>
</div>

{{-- ── RECENT TRANSACTIONS ── --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-6">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h2 class="font-bold text-primary-800">Recent Transactions</h2>
        <a href="{{ route('user.transactions') }}" class="text-sm text-secondary-600 hover:text-secondary-700 font-medium">View All →</a>
    </div>

    @if($recentTxns->isEmpty())
        <div class="px-6 py-12 text-center text-gray-400">
            <svg class="h-12 w-12 mx-auto text-gray-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="font-medium text-sm">No transactions yet</p>
            <p class="text-xs mt-1">Start by making your first deposit.</p>
        </div>
    @else
        <div class="divide-y divide-gray-50">
            @foreach($recentTxns as $txn)
                <div class="flex items-center gap-4 px-6 py-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0
                        {{ $txn->isDeposit() ? 'bg-green-50' : 'bg-red-50' }}">
                        <svg class="h-5 w-5 {{ $txn->isDeposit() ? 'text-secondary-600' : 'text-red-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            @if($txn->isDeposit())
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            @endif
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-gray-800 capitalize">
                            {{ $txn->type }}
                            @if($txn->note)
                                <span class="font-normal text-gray-400 text-xs">&middot; {{ Str::limit($txn->note, 30) }}</span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-400">{{ $txn->created_at->format('d M Y, g:i A') }}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="font-bold {{ $txn->isDeposit() ? 'text-secondary-700' : 'text-red-600' }}">
                            {{ $txn->isDeposit() ? '+' : '-' }}₦{{ number_format($txn->amount, 2) }}
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $txn->statusBadgeClass() }}">
                            {{ ucfirst($txn->status) }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- ── SAVINGS PLAN ── --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h2 class="font-bold text-primary-800">My Savings Plan</h2>
            <p class="text-xs text-gray-400 mt-0.5">Set how much you plan to save and how often.</p>
        </div>
        @if($user->savings_amount && $user->savings_frequency)
            <div class="hidden sm:flex items-center gap-2 bg-secondary-50 border border-secondary-200 text-secondary-700 text-sm px-3 py-1.5 rounded-lg">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold">₦{{ number_format($user->savings_amount, 2) }}</span>
                <span class="text-secondary-500">/ {{ ucwords(str_replace('-', ' ', $user->savings_frequency)) }}</span>
            </div>
        @endif
    </div>

    <div class="p-6">
        @if($user->savings_amount && $user->savings_frequency)
            <div class="mb-5 p-4 bg-secondary-50 rounded-xl border border-secondary-100 flex items-center gap-4 sm:hidden">
                <svg class="w-8 h-8 text-secondary-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-secondary-700">Current Plan</p>
                    <p class="text-xs text-secondary-600">₦{{ number_format($user->savings_amount, 2) }} / {{ ucwords(str_replace('-', ' ', $user->savings_frequency)) }}</p>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('user.savings.update') }}">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="savings_amount" class="block text-sm font-medium text-gray-700 mb-1">
                        Savings Amount (₦) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="savings_amount" id="savings_amount"
                           step="0.01" min="1" required
                           value="{{ old('savings_amount', $user->savings_amount) }}"
                           class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('savings_amount') border-red-400 @enderror"
                           placeholder="e.g. 5000">
                    @error('savings_amount')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="savings_frequency" class="block text-sm font-medium text-gray-700 mb-1">
                        How Often? <span class="text-red-500">*</span>
                    </label>
                    <select name="savings_frequency" id="savings_frequency" required
                            class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('savings_frequency') border-red-400 @enderror">
                        <option value="">-- Select frequency --</option>
                        <option value="daily"     {{ old('savings_frequency', $user->savings_frequency) == 'daily'     ? 'selected' : '' }}>Daily</option>
                        <option value="weekly"    {{ old('savings_frequency', $user->savings_frequency) == 'weekly'    ? 'selected' : '' }}>Weekly</option>
                        <option value="bi-weekly" {{ old('savings_frequency', $user->savings_frequency) == 'bi-weekly' ? 'selected' : '' }}>Bi-Weekly (Every 2 Weeks)</option>
                        <option value="monthly"   {{ old('savings_frequency', $user->savings_frequency) == 'monthly'   ? 'selected' : '' }}>Monthly</option>
                        <option value="6-months"  {{ old('savings_frequency', $user->savings_frequency) == '6-months'  ? 'selected' : '' }}>Every 6 Months</option>
                        <option value="yearly"    {{ old('savings_frequency', $user->savings_frequency) == 'yearly'    ? 'selected' : '' }}>Yearly</option>
                    </select>
                    @error('savings_frequency')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="mt-5">
                <button type="submit" class="w-full sm:w-auto bg-primary-800 hover:bg-primary-700 text-white font-semibold px-8 py-2.5 rounded-lg transition-colors">
                    Save Plan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

