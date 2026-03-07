@extends('layouts.app')

@section('title', 'Prime Numbers')

@push('head')
<style>
    .page-glow {
        background: radial-gradient(ellipse 70% 50% at 50% -5%, rgba(251,191,36,0.18) 0%, transparent 65%);
    }
    .num-cell {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 0.9rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: default;
    }
    .num-cell:hover {
        transform: scale(1.18);
        z-index: 10;
        position: relative;
    }
    .num-prime {
        background: linear-gradient(135deg, rgba(251,191,36,0.2), rgba(245,158,11,0.1));
        border: 1px solid rgba(251,191,36,0.35);
        color: #fde68a;
    }
    .num-prime:hover {
        background: linear-gradient(135deg, rgba(251,191,36,0.4), rgba(245,158,11,0.25));
        border-color: rgba(251,191,36,0.8);
        box-shadow: 0 0 24px rgba(251,191,36,0.35);
    }
    .num-composite {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.2);
    }
    .num-one {
        background: rgba(255,255,255,0.03);
        border: 1px dashed rgba(255,255,255,0.12);
        color: rgba(255,255,255,0.3);
    }
    .info-pill {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: rgba(251,191,36,0.1); border: 1px solid rgba(251,191,36,0.25);
        color: #fde68a; border-radius: 9999px; padding: 0.4rem 1rem; font-size: 0.8rem; font-weight: 600;
    }
    .fact-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 1rem;
        padding: 1.25rem 1.5rem;
    }
    @keyframes sparkle {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(0.95); }
    }
    .num-prime { animation: sparkle 2.5s ease-in-out infinite; }
    .prime-badge {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 0.4rem 0.9rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 700;
        background: linear-gradient(135deg, rgba(251,191,36,0.2), rgba(245,158,11,0.1));
        border: 1px solid rgba(251,191,36,0.3); color: #fde68a;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .prime-badge:hover {
        transform: scale(1.1);
        box-shadow: 0 0 16px rgba(251,191,36,0.3);
    }
</style>
@endpush

@section('content')

<div class="relative overflow-hidden">
    <div class="page-glow absolute inset-0 pointer-events-none"></div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <!-- Header -->
        <div class="text-center mb-12">
            <div class="info-pill mb-5">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Sieve of Eratosthenes · {{ count($primes) }} primes found ≤ {{ $limit }}
            </div>
            <h1 class="text-4xl sm:text-5xl font-black text-white mb-4">
                Prime <span class="bg-gradient-to-r from-amber-400 to-orange-400 bg-clip-text text-transparent">Numbers</span>
            </h1>
            <p class="text-gray-400 text-lg max-w-xl mx-auto">
                A <strong class="text-amber-300">prime number</strong> has exactly two divisors: 1 and itself.
                Glowing in gold — every prime from 1 to {{ $limit }}.
            </p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-10">
            <div class="fact-card text-center">
                <p class="text-2xl font-black text-amber-400">{{ count($primes) }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Total Primes</p>
            </div>
            <div class="fact-card text-center">
                <p class="text-2xl font-black text-amber-400">{{ $primes[0] }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Smallest Prime</p>
            </div>
            <div class="fact-card text-center">
                <p class="text-2xl font-black text-amber-400">{{ end($primes) }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Largest ≤ {{ $limit }}</p>
            </div>
            <div class="fact-card text-center">
                <p class="text-2xl font-black text-amber-400">{{ round(count($primes) / $limit * 100) }}%</p>
                <p class="text-xs text-gray-500 mt-0.5">Density</p>
            </div>
        </div>

        <!-- Full Grid with primes highlighted -->
        <div class="bg-white/[0.02] border border-white/[0.07] rounded-2xl p-6 mb-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Number Grid (1 – {{ $limit }})</h2>
                <div class="flex items-center gap-4 text-xs text-gray-500">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-500/30 border border-amber-500/40 inline-block"></span> Prime</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-white/5 border border-white/10 inline-block"></span> Composite</span>
                </div>
            </div>
            <div class="grid grid-cols-10 gap-2">
                @for ($i = 1; $i <= $limit; $i++)
                    @if ($i === 1)
                        <div class="num-cell num-one" title="1 is neither prime nor composite">1</div>
                    @elseif (in_array($i, $primes))
                        <div class="num-cell num-prime" style="animation-delay: {{ $i * 0.1 }}s" title="{{ $i }} is prime">{{ $i }}</div>
                    @else
                        <div class="num-cell num-composite">{{ $i }}</div>
                    @endif
                @endfor
            </div>
        </div>

        <!-- Primes Only -->
        <div class="bg-white/[0.02] border border-amber-500/15 rounded-2xl p-6 mb-6">
            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-5">All {{ count($primes) }} Prime Numbers</h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($primes as $p)
                    <span class="prime-badge">{{ $p }}</span>
                @endforeach
            </div>
        </div>

        <!-- Info Box -->
        <div class="bg-gradient-to-r from-amber-500/5 to-orange-500/5 border border-amber-500/20 rounded-2xl p-6 flex gap-4">
            <div class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/25 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-1">Sieve of Eratosthenes</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    The algorithm marks all multiples of each prime starting from 2.
                    Numbers that remain unmarked are prime. For example, after marking multiples of 2, 3, 5, and 7,
                    all composites up to 100 are eliminated — leaving only the
                    <strong class="text-amber-300">{{ count($primes) }} primes</strong>.
                </p>
            </div>
        </div>

    </div>
</div>

@endsection
