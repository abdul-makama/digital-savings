@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- ════════════════════════════════════════ HERO ════════════════════════════════════════ --}}
<section class="relative overflow-hidden bg-primary-900 text-white">
    {{-- Background pattern --}}
    <div class="absolute inset-0 opacity-5 pointer-events-none select-none">
        <div class="absolute -top-16 -right-16 w-96 h-96 rounded-full border-4 border-white"></div>
        <div class="absolute top-32 -left-24 w-72 h-72 rounded-full border-4 border-white"></div>
        <div class="absolute bottom-0 right-1/3 w-56 h-56 rounded-full border-4 border-white"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="max-w-3xl">
            <div class="flex items-center gap-4 mb-6">
                <img src="/logo.png" alt="Bedrees Digital Savings" class="h-20 w-20 rounded-2xl shadow-2xl">
                <div class="inline-flex items-center gap-2 bg-secondary-600/30 border border-secondary-500/50 rounded-full px-4 py-1.5 text-sm text-secondary-300 font-medium">
                    <span class="w-2 h-2 bg-secondary-400 rounded-full animate-pulse"></span>
                    Trusted by Nigerians — Save Smarter Today
                </div>
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                Bedrees<br>
                <span class="text-secondary-400">Digital Savings</span>
            </h1>
            <p class="text-xl sm:text-2xl font-medium text-blue-100 mb-4">
                Secure Digital Savings &amp; Contribution Platform for Individuals and Businesses in Nigeria
            </p>
            <p class="text-base text-gray-300 leading-relaxed mb-10 max-w-2xl">
                We help you save money safely, track contributions, and manage your financial goals in a transparent and secure system.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 bg-secondary-600 hover:bg-secondary-500 rounded-xl font-semibold text-white shadow-lg hover:shadow-xl transition-all duration-200 text-base">
                    Get Started
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 border-2 border-white/40 hover:border-white/70 rounded-xl font-semibold text-white hover:bg-white/10 transition-all duration-200 text-base">
                    Login to Dashboard
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-semibold text-gray-300 hover:text-white transition-colors text-base underline underline-offset-4">
                    Contact Support
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════════════════ STATS BAND ════════════════════════════════════ --}}
<section class="bg-secondary-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            @foreach([
                ['100%', 'Transparent'],
                ['Manual', 'Processing'],
                ['Secure', 'Platform'],
                ['24/7', 'Support'],
            ] as [$stat, $label])
                <div>
                    <div class="text-3xl font-extrabold">{{ $stat }}</div>
                    <div class="text-sm font-medium text-green-100 mt-1">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════════ ABOUT US ════════════════════════════════════ --}}
<section class="py-20 bg-white" id="about">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-sm font-semibold text-secondary-600 uppercase tracking-widest">Who We Are</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-primary-800 leading-tight">
                    About Bedrees<br>Digital Savings
                </h2>
                <div class="mt-6 space-y-4 text-gray-600 leading-relaxed">
                    <p>
                        Bedrees Digital Savings is a trusted savings and contribution platform built specifically for Nigerian individuals and businesses. We provide a simple, transparent system to help you achieve your financial goals.
                    </p>
                    <p>
                        Our platform operates on complete transparency — every deposit and withdrawal is manually verified by our admin team, ensuring accountability at every step. Your money is always tracked, and your transaction history is always accessible.
                    </p>
                    <p>
                        Located at No. A3 Filin Ball Market, we combine physical presence with a digital platform to deliver a trustworthy savings experience to our growing community.
                    </p>
                </div>
                <div class="mt-8 flex gap-4">
                    <a href="{{ route('about') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 bg-primary-800 hover:bg-primary-700 rounded-lg font-semibold text-white transition-colors text-sm">
                        Learn More About Us
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                @foreach([
                    ['🔒', 'Fully Secured', 'Your savings and personal data are protected at all times.'],
                    ['📊', 'Real-Time Tracking', 'Monitor your balance and transaction history live.'],
                    ['🤝', 'Manual Verification', 'Every transaction is personally verified by our admin team.'],
                    ['🏦', 'Transparent System', 'Full visibility into every naira you save or withdraw.'],
                ] as [$icon, $title, $desc])
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                        <div class="text-3xl mb-3">{{ $icon }}</div>
                        <div class="font-bold text-primary-800 text-sm mb-1">{{ $title }}</div>
                        <p class="text-xs text-gray-500 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════════════════ SERVICES ════════════════════════════════════ --}}
<section class="py-20 bg-gray-50" id="services">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-sm font-semibold text-secondary-600 uppercase tracking-widest">What We Offer</span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-primary-800">Our Services</h2>
            <p class="mt-4 text-gray-500 leading-relaxed">
                Comprehensive savings solutions designed for Nigerian financial realities.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['💰', 'Personal Savings',    'Open a personal savings account and deposit at your own pace. Track your balance and grow your wealth systematically.',                         'Start Saving'],
                ['🏢', 'Business Savings',    'Manage contributions and capital reserves for your business. Get a clear ledger of all business transactions and balances.',                   'For Businesses'],
                ['📈', 'Contribution Groups', 'Join or create a savings group with friends, family, or colleagues. Pool resources and achieve bigger financial goals together.', 'Join a Group'],
            ] as [$icon, $title, $desc, $cta])
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-md transition-shadow group">
                    <div class="w-14 h-14 rounded-xl bg-primary-50 flex items-center justify-center text-3xl mb-5 group-hover:bg-secondary-50 transition-colors">
                        {{ $icon }}
                    </div>
                    <h3 class="text-xl font-bold text-primary-800 mb-3">{{ $title }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-5">{{ $desc }}</p>
                    <a href="{{ route('register') }}"
                       class="text-secondary-600 hover:text-secondary-700 font-semibold text-sm inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                        {{ $cta }}
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════ HOW IT WORKS ════════════════════════════════ --}}
<section class="py-20 bg-white" id="how-it-works">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-sm font-semibold text-secondary-600 uppercase tracking-widest">Simple Process</span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-primary-800">How It Works</h2>
            <p class="mt-4 text-gray-500 leading-relaxed">A fully transparent, manually verified savings process.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div>
                <h3 class="text-lg font-bold text-primary-800 mb-5 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-secondary-600 text-white text-xs flex items-center justify-center font-bold">↓</span>
                    Making a Deposit
                </h3>
                <ol class="space-y-5">
                    @foreach([
                        ['1', 'Register & Login',       'Create your free account and log in to your personal dashboard.'],
                        ['2', 'Initiate Deposit',       'Click "Fund Account" and enter the amount you wish to save.'],
                        ['3', 'Transfer to Admin',      'Transfer the exact amount to the admin\'s personal bank account (details shown on the deposit page).'],
                        ['4', 'Upload Your Receipt',    'Take a screenshot of your transfer receipt and upload it within the app.'],
                        ['5', 'Admin Verifies & Credits','Our admin confirms your payment and credits your account balance — usually within a few hours.'],
                    ] as [$num, $title, $desc])
                        <li class="flex items-start gap-4">
                            <span class="w-8 h-8 rounded-full bg-primary-800 text-white text-sm font-bold flex items-center justify-center shrink-0 mt-0.5">{{ $num }}</span>
                            <div>
                                <div class="font-semibold text-primary-800 text-sm">{{ $title }}</div>
                                <div class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $desc }}</div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
            <div>
                <h3 class="text-lg font-bold text-primary-800 mb-5 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-secondary-600 text-white text-xs flex items-center justify-center font-bold">↑</span>
                    Making a Withdrawal
                </h3>
                <ol class="space-y-5">
                    @foreach([
                        ['1', 'Request Withdrawal',      'On your dashboard, click "Withdraw" and enter the amount.'],
                        ['2', 'Provide Bank Details',    'Input your bank name, account number, and account name.'],
                        ['3', 'Submit Request',          'Submit the form. Your request is instantly logged as "Pending".'],
                        ['4', 'Admin Processes Payment', 'Our admin reviews your request and manually transfers the funds to your provided bank account.'],
                        ['5', 'Balance Updated',         'Once the transfer is confirmed, your account balance is deducted and the transaction is marked "Success".'],
                    ] as [$num, $title, $desc])
                        <li class="flex items-start gap-4">
                            <span class="w-8 h-8 rounded-full bg-secondary-600 text-white text-sm font-bold flex items-center justify-center shrink-0 mt-0.5">{{ $num }}</span>
                            <div>
                                <div class="font-semibold text-primary-800 text-sm">{{ $title }}</div>
                                <div class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $desc }}</div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>

{{-- ════════════════════════════════ WHY CHOOSE US ════════════════════════════════ --}}
<section class="py-20 bg-primary-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-sm font-semibold text-secondary-400 uppercase tracking-widest">Why We're Different</span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold">Why Choose Bedrees?</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['✅', 'Full Transparency',        'Every transaction is visible in your personal ledger — no hidden charges, no surprises.'],
                ['🔐', 'Personal Accountability',  'All deposits and withdrawals go through a dedicated admin who is personally accountable.'],
                ['📱', 'Easy Digital Access',       'Access your savings information from any device, anywhere in Nigeria.'],
                ['⚡', 'Fast Verification',         'Deposits are verified and credited quickly, typically within the same business day.'],
                ['💬', 'Direct Support',            'Reach us directly by phone or email — no call center, no bots, just real people.'],
                ['🏦', 'Zero Hidden Fees',          'What you save is what you get. No maintenance fees, no surprise deductions.'],
            ] as [$icon, $title, $desc])
                <div class="bg-primary-700/50 rounded-xl p-6 border border-primary-600 hover:border-secondary-500 transition-colors">
                    <div class="text-2xl mb-3">{{ $icon }}</div>
                    <h3 class="font-bold text-white mb-2">{{ $title }}</h3>
                    <p class="text-gray-300 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════════════════════════════════ CONTACT INFO ════════════════════════════════ --}}
<section class="py-20 bg-white" id="contact-info">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-sm font-semibold text-secondary-600 uppercase tracking-widest">Get In Touch</span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-primary-800">Contact &amp; Support</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            @foreach([
                ['📍', 'Visit Us',    'No. A3 Filin Ball Market',       null],
                ['📞', 'Call Us',     '08137601713',                    'tel:08137601713'],
                ['📧', 'Email Us',   'bedrees0202@gmail.com',           'mailto:bedrees0202@gmail.com'],
            ] as [$icon, $label, $value, $link])
                <div class="text-center bg-gray-50 rounded-2xl p-8 border border-gray-100">
                    <div class="text-4xl mb-4">{{ $icon }}</div>
                    <div class="font-semibold text-primary-800 mb-1 text-sm uppercase tracking-wide">{{ $label }}</div>
                    @if($link)
                        <a href="{{ $link }}" class="text-secondary-600 hover:text-secondary-700 font-medium text-base transition-colors">{{ $value }}</a>
                    @else
                        <div class="text-gray-700 font-medium">{{ $value }}</div>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-2 px-10 py-4 bg-secondary-600 hover:bg-secondary-500 rounded-xl font-bold text-white shadow-lg hover:shadow-xl transition-all duration-200 text-base">
                Open Your Account Now
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</section>

@endsection
