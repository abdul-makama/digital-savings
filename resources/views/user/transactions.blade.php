@extends('layouts.dashboard')
@section('title', 'Transaction History')
@section('page-title', 'Transaction History')

@section('content')

{{-- Summary bar --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['All', $transactions->total(), 'bg-primary-50 text-primary-700 border-primary-100'],
        ['Pending', $user->transactions()->where('status','pending')->count(), 'bg-yellow-50 text-yellow-700 border-yellow-100'],
        ['Success', $user->transactions()->where('status','success')->count(), 'bg-green-50 text-secondary-700 border-green-100'],
        ['Failed', $user->transactions()->where('status','failed')->count(), 'bg-red-50 text-red-700 border-red-100'],
    ] as [$label, $count, $cls])
        <div class="rounded-xl border {{ $cls }} p-4 text-center">
            <div class="text-2xl font-extrabold">{{ $count }}</div>
            <div class="text-xs font-medium mt-0.5">{{ $label }}</div>
        </div>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-primary-800">All Transactions</h2>
        <div class="text-xs text-gray-400">{{ $transactions->total() }} total records</div>
    </div>

    @if($transactions->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <svg class="h-12 w-12 mx-auto text-gray-200 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="font-medium text-sm">No transactions found</p>
        </div>
    @else
        {{-- Desktop Table --}}
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 text-left">Date</th>
                        <th class="px-6 py-3 text-left">Type</th>
                        <th class="px-6 py-3 text-right">Amount</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($transactions as $txn)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                <div>{{ $txn->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $txn->created_at->format('g:i A') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $txn->isDeposit() ? 'text-secondary-700' : 'text-red-600' }}">
                                    <span class="text-lg">{{ $txn->isDeposit() ? '↓' : '↑' }}</span>
                                    {{ ucfirst($txn->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-bold {{ $txn->isDeposit() ? 'text-secondary-700' : 'text-red-600' }}">
                                {{ $txn->isDeposit() ? '+' : '-' }}₦{{ number_format($txn->amount, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $txn->statusBadgeClass() }}">
                                    {{ ucfirst($txn->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-xs max-w-xs truncate">
                                {{ $txn->note ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile cards --}}
        <div class="sm:hidden divide-y divide-gray-50">
            @foreach($transactions as $txn)
                <div class="flex items-center gap-4 px-4 py-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 {{ $txn->isDeposit() ? 'bg-green-50' : 'bg-red-50' }}">
                        <span class="text-lg {{ $txn->isDeposit() ? 'text-secondary-600' : 'text-red-500' }}">{{ $txn->isDeposit() ? '↓' : '↑' }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-gray-800 capitalize">{{ $txn->type }}</div>
                        <div class="text-xs text-gray-400">{{ $txn->created_at->format('d M Y') }}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="font-bold text-sm {{ $txn->isDeposit() ? 'text-secondary-700' : 'text-red-600' }}">
                            {{ $txn->isDeposit() ? '+' : '-' }}₦{{ number_format($txn->amount, 2) }}
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $txn->statusBadgeClass() }}">
                            {{ ucfirst($txn->status) }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $transactions->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
