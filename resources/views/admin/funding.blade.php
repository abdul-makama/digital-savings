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
                <div class="p-6 border-b border-gray-200 bg-gray-50 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-primary-700 flex items-center justify-center text-white text-lg font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $user->email }} &bull; {{ $user->phone_number }}</p>
                    </div>
                    <div class="ml-auto text-right">
                        <p class="text-xs text-gray-500 uppercase font-semibold">Current Balance</p>
                        <p class="text-xl font-extrabold text-secondary-700">₦{{ number_format($user->balance, 2) }}</p>
                    </div>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.funding.process') }}">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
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
                                       class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500" placeholder="e.g. 5000">
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label for="note" class="block text-sm font-medium text-gray-700 mb-1">Note / Reason (Optional)</label>
                            <input type="text" name="note" id="note" class="w-full border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500" placeholder="e.g. Refund for failed transaction">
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
            </div>
        @endif
    @endif
</div>
@endsection
