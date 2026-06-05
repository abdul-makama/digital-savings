@extends('layouts.dashboard')
@section('title', 'User Profile: ' . $user->name)
@section('page-title', 'User Profile')

@section('content')
<div class="max-w-4xl mx-auto">

    {{-- Back link --}}
    <a href="{{ route('admin.users') }}"
       class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-primary-700 mb-5 transition-colors">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Users
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── User Info Card ── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:col-span-1">
            <div class="text-center mb-5">
                <div class="w-16 h-16 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-extrabold text-2xl mx-auto mb-3">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h2 class="font-bold text-primary-800 text-lg">{{ $user->name }}</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold mt-1
                    {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ ucfirst($user->status) }}
                </span>
            </div>

            <dl class="space-y-3 text-sm">
                @foreach([
                    ['Phone',      $user->phone_number],
                    ['Email',      $user->email],
                    ['Address',    $user->address],
                    ['Next of Kin',$user->next_of_kin],
                    ['Member Since',$user->created_at->format('d M Y')],
                ] as [$label, $value])
                    <div class="border-b border-gray-50 pb-3">
                        <dt class="text-xs text-gray-400 font-medium uppercase tracking-wide mb-0.5">{{ $label }}</dt>
                        <dd class="text-gray-700 font-medium">{{ $value }}</dd>
                    </div>
                @endforeach

                <div class="bg-secondary-50 border border-secondary-200 rounded-xl p-4">
                    <div class="text-xs text-secondary-600 font-medium uppercase tracking-wide mb-1">Current Balance</div>
                    <div class="text-2xl font-extrabold text-secondary-700">₦{{ number_format($user->balance, 2) }}</div>
                </div>

                @if($user->savings_amount || $user->savings_frequency)
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                        <div class="text-xs text-blue-600 font-medium uppercase tracking-wide mb-1">Savings Plan</div>
                        <div class="text-lg font-bold text-blue-800">
                            ₦{{ number_format($user->savings_amount ?? 0, 2) }}
                        </div>
                        <div class="text-xs text-blue-600 mt-0.5">
                            {{ $user->savings_frequency ? '/ ' . ucwords(str_replace('-', ' ', $user->savings_frequency)) : 'No frequency set' }}
                        </div>
                    </div>
                @endif
            </dl>
        </div>

        {{-- ── Right Column ── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- ── Manual Balance Adjustment ── --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-primary-800 mb-1">Manual Credit / Debit Balance Adjustment</h3>
                <p class="text-xs text-gray-400 mb-5">Directly adjust this user's balance. The action will be logged as a transaction.</p>

                <form method="POST" action="{{ route('admin.users.adjust', $user) }}" novalidate>
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="action" class="block text-xs font-semibold text-gray-600 mb-1.5 uppercase tracking-wide">Action</label>
                            <select id="action" name="action"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                                    required>
                                <option value="credit" {{ old('action') === 'credit' ? 'selected' : '' }}>Credit (Add Funds)</option>
                                <option value="debit"  {{ old('action') === 'debit'  ? 'selected' : '' }}>Debit (Deduct Funds)</option>
                            </select>
                            @error('action')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="adjust_amount" class="block text-xs font-semibold text-gray-600 mb-1.5 uppercase tracking-wide">Amount (₦)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-bold">₦</span>
                                <input type="number" id="adjust_amount" name="amount"
                                       value="{{ old('amount') }}"
                                       min="1" step="0.01"
                                       placeholder="0.00"
                                       class="w-full rounded-lg border @error('amount') border-red-400 bg-red-50 @else border-gray-300 @enderror pl-7 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition"
                                       required>
                            </div>
                            @error('amount')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="note" class="block text-xs font-semibold text-gray-600 mb-1.5 uppercase tracking-wide">Note (optional)</label>
                            <input type="text" id="note" name="note"
                                   value="{{ old('note') }}"
                                   placeholder="Reason for adjustment"
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition">
                        </div>
                    </div>

                    <button type="submit"
                            class="mt-4 px-6 py-2.5 bg-primary-800 hover:bg-primary-700 text-white rounded-lg text-sm font-bold transition-colors shadow">
                        Execute Balance Adjustment
                    </button>
                </form>
            </div>

            {{-- ── Transaction History ── --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-bold text-primary-800">Transaction History</h3>
                    <div class="text-xs text-gray-400">{{ $transactions->total() }} records</div>
                </div>
                @if($transactions->isEmpty())
                    <div class="px-6 py-10 text-center text-gray-400 text-sm">No transactions yet.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                                <tr>
                                    <th class="px-5 py-3 text-left">Date</th>
                                    <th class="px-5 py-3 text-left">Type</th>
                                    <th class="px-5 py-3 text-right">Amount</th>
                                    <th class="px-5 py-3 text-left">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($transactions as $txn)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-5 py-3 text-gray-500 text-xs whitespace-nowrap">{{ $txn->created_at->format('d M Y') }}</td>
                                        <td class="px-5 py-3 capitalize font-medium text-gray-700">{{ $txn->type }}</td>
                                        <td class="px-5 py-3 text-right font-bold {{ $txn->isDeposit() ? 'text-secondary-700' : 'text-red-600' }}">
                                            {{ $txn->isDeposit() ? '+' : '-' }}₦{{ number_format($txn->amount, 2) }}
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $txn->statusBadgeClass() }}">
                                                {{ ucfirst($txn->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($transactions->hasPages())
                        <div class="px-5 py-4 border-t border-gray-100">{{ $transactions->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
