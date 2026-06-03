@extends('layouts.dashboard')
@section('title', 'Approvals Queue')
@section('page-title', 'Approvals Queue')

@section('content')

{{-- ══════════════════════════════════════════════════════ --}}
{{-- PENDING DEPOSITS                                       --}}
{{-- ══════════════════════════════════════════════════════ --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h2 class="font-bold text-primary-800 flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-secondary-500 inline-block"></span>
            Pending Deposits
        </h2>
        <span class="bg-secondary-100 text-secondary-700 text-xs font-bold px-3 py-1 rounded-full">
            {{ $pendingDeposits->count() }} pending
        </span>
    </div>

    @if($pendingDeposits->isEmpty())
        <div class="px-6 py-10 text-center text-gray-400 text-sm">
            ✅ No pending deposits — all caught up!
        </div>
    @else
        <div class="divide-y divide-gray-50">
            @foreach($pendingDeposits as $txn)
                <div class="px-6 py-5">
                    <div class="flex items-start justify-between gap-4 flex-wrap">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-bold shrink-0">
                                {{ strtoupper(substr($txn->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-gray-800">{{ $txn->user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $txn->user->phone_number }} &middot; {{ $txn->created_at->diffForHumans() }}</div>
                                <div class="text-lg font-extrabold text-secondary-700 mt-1">₦{{ number_format($txn->amount, 2) }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 flex-wrap">
                            {{-- View Receipt --}}
                            @if($txn->receipt_path)
                                <a href="{{ asset('storage/' . $txn->receipt_path) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-semibold transition-colors">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    View Receipt
                                </a>
                            @else
                                <span class="text-xs text-gray-400 italic">No receipt uploaded</span>
                            @endif

                            {{-- Approve --}}
                            <form method="POST" action="{{ route('admin.transactions.approve', $txn) }}">
                                @csrf
                                <button type="submit"
                                        onclick="return confirm('Approve deposit of ₦{{ number_format($txn->amount, 2) }} for {{ $txn->user->name }}?')"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-secondary-600 hover:bg-secondary-500 text-white rounded-lg text-xs font-bold transition-colors shadow">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Approve & Credit
                                </button>
                            </form>

                            {{-- Decline --}}
                            <form method="POST" action="{{ route('admin.transactions.decline', $txn) }}">
                                @csrf
                                <button type="submit"
                                        onclick="return confirm('Decline deposit for {{ $txn->user->name }}? This cannot be undone.')"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-lg text-xs font-bold transition-colors">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Decline
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Receipt thumbnail --}}
                    @if($txn->receipt_path)
                        <div class="mt-3 ml-14">
                            <img src="{{ asset('storage/' . $txn->receipt_path) }}"
                                 alt="Receipt for {{ $txn->user->name }}"
                                 class="h-24 w-auto rounded-lg border border-gray-200 object-cover cursor-pointer hover:opacity-80 transition-opacity"
                                 onclick="window.open('{{ asset('storage/' . $txn->receipt_path) }}', '_blank')">
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- ══════════════════════════════════════════════════════ --}}
{{-- PENDING WITHDRAWALS                                    --}}
{{-- ══════════════════════════════════════════════════════ --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
        <h2 class="font-bold text-primary-800 flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-red-400 inline-block"></span>
            Pending Withdrawals
        </h2>
        <span class="bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full">
            {{ $pendingWithdrawals->count() }} pending
        </span>
    </div>

    @if($pendingWithdrawals->isEmpty())
        <div class="px-6 py-10 text-center text-gray-400 text-sm">
            ✅ No pending withdrawals — all caught up!
        </div>
    @else
        <div class="divide-y divide-gray-50">
            @foreach($pendingWithdrawals as $txn)
                @php $bank = json_decode($txn->bank_details, true) ?? []; @endphp
                <div class="px-6 py-5">
                    <div class="flex items-start justify-between gap-4 flex-wrap">
                        <div class="flex items-start gap-4 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 font-bold shrink-0">
                                {{ strtoupper(substr($txn->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-gray-800">{{ $txn->user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $txn->user->phone_number }} &middot; {{ $txn->created_at->diffForHumans() }}</div>
                                <div class="text-lg font-extrabold text-red-600 mt-1">₦{{ number_format($txn->amount, 2) }}</div>

                                {{-- Bank details box --}}
                                @if($bank)
                                    <div class="mt-2 bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs space-y-1">
                                        <div><span class="text-gray-400 font-medium">Bank:</span> <span class="text-gray-700 font-semibold">{{ $bank['bank_name'] ?? '—' }}</span></div>
                                        <div><span class="text-gray-400 font-medium">Account No:</span> <span class="text-gray-700 font-mono font-bold">{{ $bank['account_number'] ?? '—' }}</span></div>
                                        <div><span class="text-gray-400 font-medium">Account Name:</span> <span class="text-gray-700 font-semibold">{{ $bank['account_name'] ?? '—' }}</span></div>
                                    </div>
                                @endif

                                {{-- User balance warning --}}
                                @if($txn->amount > $txn->user->balance)
                                    <div class="mt-2 text-xs text-red-600 font-medium">
                                        ⚠️ User balance (₦{{ number_format($txn->user->balance, 2) }}) is insufficient!
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-3 flex-wrap">
                            {{-- Mark as Paid --}}
                            <form method="POST" action="{{ route('admin.transactions.mark-paid', $txn) }}">
                                @csrf
                                <button type="submit"
                                        {{ $txn->amount > $txn->user->balance ? 'disabled' : '' }}
                                        onclick="return confirm('Mark withdrawal of ₦{{ number_format($txn->amount, 2) }} as manually paid for {{ $txn->user->name }}? This will deduct from their balance.')"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary-800 hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed text-white rounded-lg text-xs font-bold transition-colors shadow">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Mark as Manually Paid
                                </button>
                            </form>

                            {{-- Decline --}}
                            <form method="POST" action="{{ route('admin.transactions.decline', $txn) }}">
                                @csrf
                                <button type="submit"
                                        onclick="return confirm('Decline withdrawal for {{ $txn->user->name }}?')"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 rounded-lg text-xs font-bold transition-colors">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Decline
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
