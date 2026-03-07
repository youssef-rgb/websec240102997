@extends('layouts.app')

@section('title', 'Even Numbers')

@push('head')
<style>
    .page-glow {
        background: radial-gradient(ellipse 70% 50% at 50% -5%, rgba(34,211,238,0.2) 0%, transparent 65%);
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
        transform: scale(1.15);
        z-index: 10;
        position: relative;
    }
    .num-even {
        background: linear-gradient(135deg, rgba(34,211,238,0.15), rgba(6,182,212,0.08));
        border: 1px solid rgba(34,211,238,0.3);
        color: #67e8f9;
    }
    .num-even:hover {
        background: linear-gradient(135deg, rgba(34,211,238,0.3), rgba(6,182,212,0.2));
        border-color: rgba(34,211,238,0.7);
        box-shadow: 0 0 20px rgba(34,211,238,0.3);
    }
    .num-odd {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        color: rgba(255,255,255,0.2);
    }
    .info-pill {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: rgba(34,211,238,0.1); border: 1px solid rgba(34,211,238,0.2);
        color: #67e8f9; border-radius: 9999px; padding: 0.4rem 1rem; font-size: 0.8rem; font-weight: 600;
    }
    .fact-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 1rem;
        padding: 1.25rem 1.5rem;
    }
    @keyframes popIn {
        0% { opacity: 0; transform: scale(0.7); }
        70% { transform: scale(1.05); }
        100% { opacity: 1; transform: scale(1); }
    }
    .num-cell { animation: popIn 0.3s ease both; }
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
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
                1 to {{ $limit }} · {{ count($numbers) }} even numbers found
            </div>
            <h1 class="text-4xl sm:text-5xl font-black text-white mb-4">
                Even <span class="bg-gradient-to-r from-cyan-400 to-teal-400 bg-clip-text text-transparent">Numbers</span>
            </h1>
            <p class="text-gray-400 text-lg max-w-xl mx-auto">
                A number is <strong class="text-cyan-300">even</strong> if it is perfectly divisible by 2 with no remainder.
                Highlighted in cyan below — all numbers from 1 to {{ $limit }}.
            </p>
        </div>

        <!-- Facts Strip -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-10">
            <div class="fact-card text-center">
                <p class="text-2xl font-black text-cyan-400">{{ count($numbers) }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Total Even</p>
            </div>
            <div class="fact-card text-center">
                <p class="text-2xl font-black text-cyan-400">{{ $numbers[0] }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Smallest</p>
            </div>
            <div class="fact-card text-center">
                <p class="text-2xl font-black text-cyan-400">{{ end($numbers) }}</p>
                <p class="text-xs text-gray-500 mt-0.5">Largest</p>
            </div>
            <div class="fact-card text-center">
                <p class="text-2xl font-black text-cyan-400">÷ 2</p>
                <p class="text-xs text-gray-500 mt-0.5">Always Divisible</p>
            </div>
        </div>

        <!-- Grid: all 1–100 with evens highlighted -->
        <div class="bg-white/[0.02] border border-white/[0.07] rounded-2xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Number Grid (1 – {{ $limit }})</h2>
                <div class="flex items-center gap-4 text-xs text-gray-500">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-cyan-500/30 border border-cyan-500/40 inline-block"></span> Even</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-white/5 border border-white/10 inline-block"></span> Odd</span>
                </div>
            </div>
            <div class="grid grid-cols-10 gap-2">
                @for ($i = 1; $i <= $limit; $i++)
                    @if ($i % 2 === 0)
                        <div class="num-cell num-even" style="animation-delay: {{ ($i * 0.015) }}s" title="{{ $i }} ÷ 2 = {{ $i / 2 }}">
                            {{ $i }}
                        </div>
                    @else
                        <div class="num-cell num-odd">{{ $i }}</div>
                    @endif
                @endfor
            </div>
        </div>

        <!-- Even Only Grid -->
        <div class="mt-8 bg-white/[0.02] border border-cyan-500/15 rounded-2xl p-6">
            <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-5">Even Numbers Only</h2>
            <div class="grid grid-cols-5 sm:grid-cols-10 gap-2">
                @foreach ($numbers as $i => $n)
                    <div class="num-cell num-even" style="animation-delay: {{ $i * 0.04 }}s">
                        {{ $n }}
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Definition Box -->
        <div class="mt-8 bg-gradient-to-r from-cyan-500/5 to-teal-500/5 border border-cyan-500/20 rounded-2xl p-6 flex gap-4">
            <div class="w-10 h-10 rounded-xl bg-cyan-500/15 border border-cyan-500/25 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-1">What is an Even Number?</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    An even number is any integer that can be expressed as <code class="text-cyan-300 bg-cyan-500/10 px-1 rounded">n = 2k</code> where k is also an integer.
                    In other words, it leaves <strong class="text-cyan-300">no remainder</strong> when divided by 2.
                    Examples: 2, 4, 6, 8, 10, ..., 100.
                </p>
            </div>
        </div>

    </div>
</div>

@endsection
