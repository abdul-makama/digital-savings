@extends('layouts.dashboard')
@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')

{{-- Search bar --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-6 p-4">
    <form method="GET" action="{{ route('admin.users') }}" class="flex gap-3">
        <input type="text" name="search"
               value="{{ $search }}"
               placeholder="Search by name, phone, or email..."
               class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-secondary-500 transition">
        <button type="submit"
                class="px-5 py-2.5 bg-primary-800 hover:bg-primary-700 text-white rounded-lg text-sm font-semibold transition-colors">
            Search
        </button>
        @if($search)
            <a href="{{ route('admin.users') }}"
               class="px-4 py-2.5 border border-gray-200 text-gray-500 hover:bg-gray-50 rounded-lg text-sm transition-colors">
                Clear
            </a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-primary-800">
            Registered Members
            @if($search)
                <span class="text-sm text-gray-400 font-normal ml-2">— results for "{{ $search }}"</span>
            @endif
        </h2>
        <div class="flex items-center gap-3">
            <div class="text-xs text-gray-400">{{ $users->total() }} total</div>
            <a href="{{ route('admin.users.create') }}"
               class="inline-flex items-center gap-2 bg-secondary-600 hover:bg-secondary-500 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Member
            </a>
        </div>
    </div>

    @if($users->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <p class="font-medium text-sm">No users found.</p>
        </div>
    @else
        {{-- Desktop Table --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Member</th>
                        <th class="px-6 py-3 text-left">Phone</th>
                        <th class="px-6 py-3 text-right">Balance</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Joined</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ $user->id }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-bold text-sm shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->phone_number }}</td>
                            <td class="px-6 py-4 text-right font-bold text-secondary-700">₦{{ number_format($user->balance, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                    {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-xs">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.users.show', $user) }}"
                                   class="inline-flex items-center gap-1 text-xs font-semibold text-primary-600 hover:text-primary-800 bg-primary-50 hover:bg-primary-100 px-3 py-1.5 rounded-md transition-colors">
                                    View Profile
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile cards --}}
        <div class="md:hidden divide-y divide-gray-50">
            @foreach($users as $user)
                <div class="px-4 py-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-bold shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-800 text-sm truncate">{{ $user->name }}</div>
                        <div class="text-xs text-gray-400">{{ $user->phone_number }}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="font-bold text-secondary-700 text-sm">₦{{ number_format($user->balance, 2) }}</div>
                        <a href="{{ route('admin.users.show', $user) }}"
                           class="text-xs text-primary-600 hover:text-primary-800">View →</a>
                    </div>
                </div>
            @endforeach
        </div>

        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $users->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
