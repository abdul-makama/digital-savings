@extends('layouts.dashboard')
@section('title', 'Admin Overview')
@section('page-title', 'Admin Overview')

@section('content')

{{-- ── KPI CARDS ── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">
    @foreach([
        ['Total Members',          $totalUsers,              'text-primary-600',   'bg-primary-50',   'border-primary-100',  'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
        ['Total Capital Pool',     '₦'.number_format($totalCapital,2), 'text-secondary-700', 'bg-secondary-50', 'border-secondary-100','M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['Pending Deposits',       $pendingDeposits.' ('.'₦'.number_format($pendingDepositAmount,2).')', 'text-yellow-700', 'bg-yellow-50', 'border-yellow-100', 'M12 4v16m8-8H4'],
        ['Pending Withdrawals',    $pendingWithdrawals.' ('.'₦'.number_format($pendingWithdrawAmount,2).')', 'text-red-600', 'bg-red-50', 'border-red-100',  'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
        ['Deposited Today',        '₦'.number_format($depositedToday,2), 'text-green-600', 'bg-green-50', 'border-green-100', 'M12 4v16m8-8H4'],
        ['Withdrawn Today',        '₦'.number_format($withdrawnToday,2), 'text-orange-600', 'bg-orange-50', 'border-orange-100', 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
    ] as [$label, $value, $txtCls, $bgCls, $borderCls, $icon])
        <div class="bg-white rounded-2xl p-6 border {{ $borderCls }} shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="text-sm font-medium text-gray-500">{{ $label }}</div>
                <div class="w-9 h-9 rounded-full {{ $bgCls }} flex items-center justify-center">
                    <svg class="h-5 w-5 {{ $txtCls }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold {{ $txtCls }}">{{ $value }}</div>
        </div>
    @endforeach
</div>

{{-- ── QUICK LINKS ── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <a href="{{ route('admin.transactions') }}"
       class="bg-secondary-600 hover:bg-secondary-500 text-white rounded-2xl p-6 shadow transition-colors flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <div>
            <div class="font-bold text-base">Approvals Queue</div>
            <div class="text-green-100 text-xs">{{ $pendingDeposits + $pendingWithdrawals }} items awaiting action</div>
        </div>
        @if(($pendingDeposits + $pendingWithdrawals) > 0)
            <span class="ml-auto w-7 h-7 bg-white text-secondary-700 rounded-full text-xs font-extrabold flex items-center justify-center">
                {{ $pendingDeposits + $pendingWithdrawals }}
            </span>
        @endif
    </a>
    <a href="{{ route('admin.users') }}"
       class="bg-primary-800 hover:bg-primary-700 text-white rounded-2xl p-6 shadow transition-colors flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div>
            <div class="font-bold text-base">User Management</div>
            <div class="text-blue-200 text-xs">{{ $totalUsers }} registered members</div>
        </div>
    </a>
</div>
@endsection
