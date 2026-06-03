@extends('layouts.app')
@section('title', 'Contact Us')

@section('content')
<section class="bg-primary-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold">Contact &amp; Support</h1>
        <p class="mt-3 text-blue-200 text-lg">Reach us directly — real people, real responses.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-14">
            @foreach([
                ['📍', 'Office Address',  'No. A3 Filin Ball Market', null,                          'Visit us during business hours Mon–Sat.'],
                ['📞', 'Phone / WhatsApp','08137601713',              'tel:08137601713',              'Call or WhatsApp for quick support.'],
                ['📧', 'Email Support',   'bedrees0202@gmail.com',    'mailto:bedrees0202@gmail.com', 'We respond within 24 hours.'],
            ] as [$icon, $label, $value, $link, $note])
                <div class="text-center bg-gray-50 rounded-2xl p-8 border border-gray-100">
                    <div class="text-4xl mb-3">{{ $icon }}</div>
                    <div class="font-bold text-primary-800 mb-1">{{ $label }}</div>
                    @if($link)
                        <a href="{{ $link }}" class="text-secondary-600 hover:text-secondary-700 font-semibold">{{ $value }}</a>
                    @else
                        <div class="text-gray-700 font-medium text-sm">{{ $value }}</div>
                    @endif
                    <p class="text-xs text-gray-400 mt-2">{{ $note }}</p>
                </div>
            @endforeach
        </div>

        <div class="bg-primary-50 border border-primary-100 rounded-2xl p-8 text-center">
            <h2 class="text-2xl font-bold text-primary-800 mb-3">Ready to Start Saving?</h2>
            <p class="text-gray-600 text-sm mb-6">Create a free account today and begin your savings journey with Bedrees Digital Savings.</p>
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-2 px-8 py-3 bg-secondary-600 hover:bg-secondary-500 rounded-xl font-bold text-white shadow transition-all text-sm">
                Open Account Free
            </a>
        </div>
    </div>
</section>
@endsection
