@extends('layouts.app')
@section('title', 'Savings Plans')

@section('content')
<section class="bg-primary-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold">Savings Plans</h1>
        <p class="mt-3 text-blue-200 text-lg">Choose the plan that matches your financial goals.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            @foreach([
                ['Starter', '₦500 – ₦9,999/month', false, 'Perfect for first-time savers building the habit.',
                 ['Personal savings account', 'Real-time balance tracking', 'Unlimited deposits', 'Standard withdrawal processing', 'Email support']],
                ['Regular', '₦10,000 – ₦99,999/month', true, 'The ideal plan for committed savers growing steadily.',
                 ['All Starter features', 'Priority withdrawal processing', 'Monthly savings summary', 'Multiple savings goals', 'Dedicated support']],
                ['Premium', '₦100,000+/month', false, 'For high-value savers and businesses requiring maximum control.',
                 ['All Regular features', 'Business savings account', 'Contribution group access', 'Same-day withdrawal processing', 'Direct admin contact']],
            ] as [$name, $range, $featured, $desc, $features])
                <div class="rounded-2xl border-2 {{ $featured ? 'border-secondary-500 shadow-xl' : 'border-gray-100' }} p-8 {{ $featured ? 'bg-primary-50' : 'bg-gray-50' }} relative">
                    @if($featured)
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-secondary-600 text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider">Most Popular</div>
                    @endif
                    <h3 class="text-2xl font-extrabold text-primary-800">{{ $name }}</h3>
                    <div class="text-secondary-600 font-semibold text-sm mt-1 mb-3">{{ $range }}</div>
                    <p class="text-gray-500 text-sm mb-6">{{ $desc }}</p>
                    <ul class="space-y-2.5 mb-8">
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
                       class="block text-center px-6 py-3 rounded-lg font-bold text-sm transition-colors {{ $featured ? 'bg-secondary-600 text-white hover:bg-secondary-500' : 'bg-primary-800 text-white hover:bg-primary-700' }}">
                        Start {{ $name }} Plan
                    </a>
                </div>
            @endforeach
        </div>

        <p class="text-center text-sm text-gray-400 mt-10">
            No contractual obligations. Save at your own pace. All deposits subject to manual admin verification.
        </p>
    </div>
</section>
@endsection
