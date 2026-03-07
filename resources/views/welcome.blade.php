@extends('layouts.app')

@section('title', 'Home')

@push('head')
<style>
    .hero-glow {
        background: radial-gradient(ellipse 80% 60% at 50% -10%, rgba(99,102,241,0.35) 0%, transparent 70%);
    }
    .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    }
    .card-even:hover { border-color: rgba(34,211,238,0.5); box-shadow: 0 20px 60px rgba(34,211,238,0.15); }
    .card-prime:hover { border-color: rgba(251,191,36,0.5); box-shadow: 0 20px 60px rgba(251,191,36,0.15); }
    .card-mult:hover { border-color: rgba(52,211,153,0.5); box-shadow: 0 20px 60px rgba(52,211,153,0.15); }
    .floating { animation: floating 4s ease-in-out infinite; }
    @keyframes floating {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-12px); }
    }
    .badge-number {
        display: inline-flex; align-items: center; justify-content: center;
        width: 2rem; height: 2rem; border-radius: 0.5rem;
        font-size: 0.75rem; font-weight: 700;
        background: rgba(255,255,255,0.08);
        color: rgba(255,255,255,0.6);
    }
    .stat-card {
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 1rem;
        padding: 1.5rem;
        text-align: center;
    }
</style>
@endpush

@section('content')

<!-- Hero Section -->
<section class="relative overflow-hidden">
    <div class="hero-glow absolute inset-0 pointer-events-none"></div>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center relative">

        <!-- Badge -->
        <div class="inline-flex items-center gap-2 bg-indigo-500/10 border border-indigo-500/30 rounded-full px-4 py-1.5 text-sm text-indigo-300 font-medium mb-8">
            <span class="w-2 h-2 bg-indigo-400 rounded-full animate-pulse"></span>
            Interactive Math Explorer
        </div>

        <!-- Heading -->
        <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black tracking-tight mb-6 leading-tight">
            Explore the World<br>
            <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                of Numbers
            </span>
        </h1>

        <p class="text-lg sm:text-xl text-gray-400 max-w-2xl mx-auto mb-12 leading-relaxed">
            Discover even numbers, uncover prime patterns, and build multiplication tables —
            all beautifully visualized and instantly interactive.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-wrap justify-center gap-4 mb-20">
            <a href="{{ route('even-numbers') }}"
               class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/25 transition-all duration-300 hover:scale-105">
                Get Started →
            </a>
            <a href="{{ route('multiplication-table') }}"
               class="px-6 py-3 bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 text-white font-semibold rounded-xl transition-all duration-300">
                Try Times Tables
            </a>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-3 gap-4 max-w-sm mx-auto mb-20">
            <div class="stat-card">
                <p class="text-2xl font-black text-cyan-400">50</p>
                <p class="text-xs text-gray-500 mt-1">Even Numbers</p>
            </div>
            <div class="stat-card">
                <p class="text-2xl font-black text-amber-400">25</p>
                <p class="text-xs text-gray-500 mt-1">Primes ≤ 100</p>
            </div>
            <div class="stat-card">
                <p class="text-2xl font-black text-emerald-400">20</p>
                <p class="text-xs text-gray-500 mt-1">Table Options</p>
            </div>
        </div>
    </div>
</section>

<!-- Feature Cards -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
    <div class="text-center mb-14">
        <h2 class="text-3xl font-bold text-white mb-3">Choose Your Explorer</h2>
        <p class="text-gray-500">Three powerful tools to master the fundamentals of mathematics</p>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

        <!-- Even Numbers Card -->
        <a href="{{ route('even-numbers') }}"
           class="card-hover card-even group block bg-white/[0.03] border border-white/[0.08] rounded-2xl p-7">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-500/20 to-cyan-600/10 border border-cyan-500/20 flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-7 h-7 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">Even Numbers</h3>
            <p class="text-gray-500 text-sm leading-relaxed mb-5">
                Visualize all even numbers from 1 to 100 in an elegant, color-coded grid display.
            </p>
            <div class="flex gap-2 flex-wrap">
                @foreach([2, 4, 6, 8, 10] as $n)
                    <span class="badge-number text-cyan-400 bg-cyan-500/10">{{ $n }}</span>
                @endforeach
                <span class="badge-number text-gray-600">···</span>
            </div>
            <div class="mt-5 flex items-center text-cyan-400 text-sm font-medium">
                Explore <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- Prime Numbers Card -->
        <a href="{{ route('prime-numbers') }}"
           class="card-hover card-prime group block bg-white/[0.03] border border-white/[0.08] rounded-2xl p-7">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500/20 to-orange-600/10 border border-amber-500/20 flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-7 h-7 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">Prime Numbers</h3>
            <p class="text-gray-500 text-sm leading-relaxed mb-5">
                Discover all 25 prime numbers up to 100 using the Sieve of Eratosthenes algorithm.
            </p>
            <div class="flex gap-2 flex-wrap">
                @foreach([2, 3, 5, 7, 11] as $n)
                    <span class="badge-number text-amber-400 bg-amber-500/10">{{ $n }}</span>
                @endforeach
                <span class="badge-number text-gray-600">···</span>
            </div>
            <div class="mt-5 flex items-center text-amber-400 text-sm font-medium">
                Explore <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

        <!-- Multiplication Table Card -->
        <a href="{{ route('multiplication-table') }}"
           class="card-hover card-mult group block bg-white/[0.03] border border-white/[0.08] rounded-2xl p-7">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-teal-600/10 border border-emerald-500/20 flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-300">
                <svg class="w-7 h-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">Multiplication Table</h3>
            <p class="text-gray-500 text-sm leading-relaxed mb-5">
                Generate a times table for any number from 1 to 20 with a beautifully formatted layout.
            </p>
            <div class="flex gap-2 flex-wrap">
                @foreach([5, 10, 15, 20, 25] as $n)
                    <span class="badge-number text-emerald-400 bg-emerald-500/10">{{ $n }}</span>
                @endforeach
                <span class="badge-number text-gray-600">···</span>
            </div>
            <div class="mt-5 flex items-center text-emerald-400 text-sm font-medium">
                Explore <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </a>

    </div>
</section>

@endsection
