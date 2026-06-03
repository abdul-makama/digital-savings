@extends('layouts.dashboard')
@section('title', 'Transaction History')
@section('page-title', 'Transaction History')

@section('content')
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    {{-- Header & Filters --}}
    <div class="p-4 sm:p-6 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.history') }}" class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search user..."
                   class="border-gray-300 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500 w-full sm:w-64">

            <select name="type" class="border-gray-300 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
                <option value="">All Types</option>
                <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposit</option>
                <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Withdrawal</option>
            </select>

            <select name="status" class="border-gray-300 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
            </select>

            <button type="submit" class="bg-primary-800 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Filter
            </button>
            
            @if(request()->anyFilled(['search', 'type', 'status']))
                <a href="{{ route('admin.history') }}" class="text-gray-500 hover:text-gray-700 px-4 py-2 text-sm font-medium text-center">Clear</a>
            @endif
        </form>

        <div>
            <a href="{{ route('admin.history.export', request()->all()) }}" class="bg-secondary-600 hover:bg-secondary-500 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Export CSV
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-500">
            <thead class="bg-gray-50 text-xs text-gray-700 uppercase">
            <tr>
                <th scope="col" class="px-6 py-4 font-semibold text-gray-900">ID</th>
                <th scope="col" class="px-6 py-4 font-semibold text-gray-900">User</th>
                <th scope="col" class="px-6 py-4 font-semibold text-gray-900">Type</th>
                <th scope="col" class="px-6 py-4 font-semibold text-gray-900">Amount</th>
                <th scope="col" class="px-6 py-4 font-semibold text-gray-900">Status</th>
                <th scope="col" class="px-6 py-4 font-semibold text-gray-900">Date</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
            @forelse($transactions as $txn)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">#{{ $txn->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $txn->user->name ?? 'N/A' }}</div>
                        <div class="text-xs text-gray-500">{{ $txn->user->email ?? 'N/A' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($txn->type === 'deposit')
                            <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Deposit
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 py-1 px-2.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                Withdrawal
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-semibold text-gray-900 whitespace-nowrap">
                        ₦{{ number_format($txn->amount, 2) }}
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $colors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'success' => 'bg-green-100 text-green-800',
                                'failed'  => 'bg-red-100 text-red-800',
                            ];
                            $color = $colors[$txn->status] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                            {{ ucfirst($txn->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                        {{ $txn->created_at->format('M d, Y') }}<br>
                        {{ $txn->created_at->format('h:i A') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="text-sm">No transactions found.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($transactions->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 sm:px-6">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection
