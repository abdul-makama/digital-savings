<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bedrees Digital Savings') – Save · Grow · Secure Your Future</title>
    <meta name="description" content="@yield('meta_description', 'Bedrees Digital Savings – Secure digital savings and contribution platform for individuals and businesses in Nigeria.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Smooth active nav link highlighting */
        .nav-link-active { color: var(--color-secondary); font-weight: 600; }
    </style>
</head>
<body class="font-sans bg-gray-50 text-gray-800 antialiased">

    {{-- ── TOP NAV ── --}}
    <header class="bg-primary-900 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="/logo.png" alt="Bedrees Digital Savings" class="h-10 w-10 rounded-full object-cover shadow">
                    <div class="hidden sm:block">
                        <div class="text-white font-bold text-base leading-tight">Bedrees</div>
                        <div class="text-secondary-400 text-xs font-medium tracking-wide uppercase">Digital Savings</div>
                    </div>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-1">
                    @foreach([
                        ['home',          'Home'],
                        ['about',         'About'],
                        ['services',      'Services'],
                        ['savings-plans', 'Savings Plans'],
                        ['contact',       'Contact'],
                    ] as [$routeName, $label])
                        <a href="{{ route($routeName) }}"
                           class="px-3 py-2 rounded-md text-sm font-medium text-gray-200 hover:text-white hover:bg-primary-700 transition-colors
                                  {{ request()->routeIs($routeName) ? 'bg-primary-700 text-white' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                {{-- Auth CTAs --}}
                <div class="flex items-center gap-2">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.index') }}"
                               class="hidden sm:inline-flex items-center gap-1 px-4 py-2 text-sm font-medium rounded-md bg-secondary-600 text-white hover:bg-secondary-500 transition-colors">
                                Admin Panel
                            </a>
                        @else
                            <a href="{{ route('user.index') }}"
                               class="hidden sm:inline-flex items-center gap-1 px-4 py-2 text-sm font-medium rounded-md bg-secondary-600 text-white hover:bg-secondary-500 transition-colors">
                                Dashboard
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 text-sm font-medium rounded-md border border-gray-400 text-gray-200 hover:bg-primary-700 transition-colors">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 text-sm font-medium rounded-md text-gray-200 hover:text-white hover:bg-primary-700 transition-colors">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 text-sm font-medium rounded-md bg-secondary-600 text-white hover:bg-secondary-500 transition-colors shadow">
                            Get Started
                        </a>
                    @endauth

                    {{-- Mobile menu button --}}
                    <button type="button" id="mobile-menu-btn"
                            class="md:hidden p-2 rounded-md text-gray-300 hover:text-white hover:bg-primary-700 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile nav --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-primary-700">
            <div class="px-4 py-3 space-y-1">
                @foreach([
                    ['home',          'Home'],
                    ['about',         'About'],
                    ['services',      'Services'],
                    ['savings-plans', 'Savings Plans'],
                    ['contact',       'Contact'],
                ] as [$routeName, $label])
                    <a href="{{ route($routeName) }}"
                       class="block px-3 py-2 rounded-md text-base font-medium text-gray-200 hover:text-white hover:bg-primary-700 transition-colors">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </header>

    {{-- ── FLASH ALERTS ── --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
                <svg class="h-5 w-5 shrink-0 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error') || (isset($errors) && $errors->any()))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
                @if(session('error'))
                    <p>{{ session('error') }}</p>
                @endif
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ── PAGE CONTENT ── --}}
    <main>
        @yield('content')
    </main>

    {{-- ── FOOTER ── --}}
    <footer class="bg-primary-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="/logo.png" alt="Bedrees Digital Savings" class="h-10 w-10 rounded-full object-cover">
                        <div>
                            <div class="text-white font-bold text-base leading-tight">Bedrees Digital Savings</div>
                            <div class="text-secondary-400 text-xs font-medium tracking-wide uppercase">Save · Grow · Secure Your Future</div>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed">
                        A transparent, trustworthy digital savings and contribution platform for individuals and businesses across Nigeria.
                    </p>
                </div>

                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-secondary-400 transition-colors">About Us</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-secondary-400 transition-colors">Our Services</a></li>
                        <li><a href="{{ route('savings-plans') }}" class="hover:text-secondary-400 transition-colors">Savings Plans</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-secondary-400 transition-colors">Contact Support</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Contact Us</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-2">
                            <svg class="h-4 w-4 mt-0.5 text-secondary-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            No. A3 Filin Ball Market
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-secondary-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <a href="tel:08137601713" class="hover:text-secondary-400 transition-colors">08137601713</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-secondary-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <a href="mailto:bedrees0202@gmail.com" class="hover:text-secondary-400 transition-colors">bedrees0202@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-primary-700 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} Bedrees Digital Savings. All rights reserved.</p>
                <p>Save · Grow · Secure Your Future</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', () => {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
</body>
</html>
