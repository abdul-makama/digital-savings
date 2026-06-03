@extends('layouts.app')
@section('title', 'Our Services')

@section('content')
<section class="bg-primary-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold">Our Services</h1>
        <p class="mt-3 text-blue-200 text-lg">Savings solutions built for every Nigerian.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['💰', 'Personal Savings Account',
                 'Open a personal savings account with zero minimum balance requirements. Save at your own pace, track your balance in real-time, and withdraw whenever you need.',
                 ['Zero minimum balance', 'Real-time balance tracking', 'Unlimited deposits', 'Easy withdrawal requests']],
                ['🏢', 'Business Savings Account',
                 'Manage your business cash reserves in a transparent and organized manner. Keep a clean ledger of all business transactions for accounting purposes.',
                 ['Business transaction ledger', 'Capital pool management', 'Multiple team members', 'Comprehensive reports']],
                ['👥', 'Contribution Groups (Ajo/Esusu)',
                 'Form or join a savings group with trusted people. Pool contributions, track member payments, and receive your lump sum when it\'s your turn.',
                 ['Group contribution tracking', 'Member payment history', 'Admin-managed distribution', 'Flexible cycle periods']],
            ] as [$icon, $title, $desc, $features])
                <div class="bg-gray-50 rounded-2xl p-8 border border-gray-100">
                    <div class="text-4xl mb-4">{{ $icon }}</div>
                    <h3 class="text-xl font-bold text-primary-800 mb-3">{{ $title }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-5">{{ $desc }}</p>
                    <ul class="space-y-2">
                        @foreach($features as $feat)
                            <li class="flex items-center gap-2 text-sm text-gray-700">
                                <svg class="h-4 w-4 text-secondary-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $feat }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('register') }}"
                       class="mt-6 inline-flex items-center gap-1 text-secondary-600 hover:text-secondary-700 font-semibold text-sm">
                        Get Started →
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
