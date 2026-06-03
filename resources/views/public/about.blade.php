@extends('layouts.app')
@section('title', 'About Us')

@section('content')
<section class="bg-primary-800 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold">About Bedrees Digital Savings</h1>
        <p class="mt-3 text-blue-200 text-lg">Our story, mission, and commitment to your financial future.</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 prose prose-lg">
        <h2 class="text-2xl font-bold text-primary-800">Who We Are</h2>
        <p class="text-gray-600 leading-relaxed">
            Bedrees Digital Savings is a community-focused savings and contribution platform based at No. A3 Filin Ball Market. We were founded with one goal: to provide ordinary Nigerians with a safe, transparent, and accessible way to save and grow their money.
        </p>
        <h2 class="text-2xl font-bold text-primary-800 mt-10">Our Mission</h2>
        <p class="text-gray-600 leading-relaxed">
            To empower individuals and businesses across Nigeria with a trustworthy, manually verified savings system that puts financial control back in the hands of the people — not automated algorithms or hidden charges.
        </p>
        <h2 class="text-2xl font-bold text-primary-800 mt-10">Our Values</h2>
        <ul class="text-gray-600 space-y-2">
            <li><strong class="text-primary-700">Transparency:</strong> Every transaction is logged, visible, and accountable.</li>
            <li><strong class="text-primary-700">Trust:</strong> Our admin personally verifies every deposit and withdrawal.</li>
            <li><strong class="text-primary-700">Accessibility:</strong> A simple platform anyone can use from their phone or computer.</li>
            <li><strong class="text-primary-700">Community:</strong> We grow together — your success is our success.</li>
        </ul>
    </div>
</section>

<section class="py-12 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl font-bold text-primary-800 mb-6">Ready to Start Saving?</h2>
        <a href="{{ route('register') }}"
           class="inline-flex items-center gap-2 px-8 py-4 bg-secondary-600 hover:bg-secondary-500 rounded-xl font-bold text-white shadow-lg transition-all text-base">
            Create Your Account
        </a>
    </div>
</section>
@endsection
