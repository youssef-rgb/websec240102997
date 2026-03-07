@extends('layouts.app')

@section('title', 'Multiplication Table × ' . $number)

@push('head')
<style>
    .page-glow {
        background: radial-gradient(ellipse 70% 50% at 50% -5%, rgba(52,211,153,0.18) 0%, transparent 65%);
    }
    .info-pill {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: rgba(52,211,153,0.1); border: 1px solid rgba(52,211,153,0.25);
        color: #6ee7b7; border-radius: 9999px; padding: 0.4rem 1rem; font-size: 0.8rem; font-weight: 600;
    }
    .selector-btn {
        display: flex; align-items: center; justify-content: center;
        width: 3rem; height: 3rem; border-radius: 0.75rem;
        font-size: 0.9rem; font-weight: 700;
        border: 1px solid rgba(255,255,255,0.08);
        color: rgba(255,255,255,0.45);
        background: rgba(255,255,255,0.03);
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .selector-btn:hover {
        background: rgba(52,211,153,0.15);
        border-color: rgba(52,211,153,0.45);
        color: #6ee7b7;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(52,211,153,0.15);
    }
    .selector-btn.active {
        background: linear-gradient(135deg, rgba(52,211,153,0.3), rgba(16,185,129,0.18));
        border-color: rgba(52,211,153,0.6);
        color: #34d399;
        box-shadow: 0 0 16px rgba(52,211,153,0.25);
        transform: translateY(-1px);
    }
    .big-number {
        font-size: 5rem; font-weight: 900; line-height: 1;
        background: linear-gradient(135deg, #34d399, #6ee7b7);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    /* Table row cards */
    .t-row {
        display: grid;
        grid-template-columns: auto 24px auto 24px 1fr;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        border-radius: 12px;
        border: 1px solid transparent;
        transition: all 0.25s ease;
        animation: rowIn 0.35s ease both;
        background: rgba(255,255,255,0.025);
    }
    .t-row:hover {
        background: rgba(52,211,153,0.07);
        border-color: rgba(52,211,153,0.2);
        transform: translateX(6px);
    }
    @keyframes rowIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .chip {
        display: inline-flex; align-items: center; justify-content: center;
        height: 2.6rem; min-width: 2.6rem; padding: 0 0.9rem;
        border-radius: 10px; font-weight: 800; font-size: 1rem;
        white-space: nowrap;
    }
    .chip-base {
        background: linear-gradient(135deg, rgba(52,211,153,0.22), rgba(16,185,129,0.12));
        border: 1.5px solid rgba(52,211,153,0.45); color: #6ee7b7;
    }
    .chip-mult {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1); color: #9ca3af;
    }
    .chip-result {
        background: linear-gradient(135deg, rgba(52,211,153,0.18), rgba(16,185,129,0.08));
        border: 1.5px solid rgba(52,211,153,0.3); color: #a7f3d0;
        font-size: 1.15rem;
    }
    .op {
        color: rgba(255,255,255,0.25); font-size: 1.2rem;
        font-weight: 300; text-align: center; user-select: none;
    }
    .bar-track {
        height: 5px; background: rgba(255,255,255,0.05);
        border-radius: 9999px; overflow: hidden; width: 100%;
    }
    .bar-fill {
        height: 100%; border-radius: 9999px;
        background: linear-gradient(90deg, #34d399, #10b981);
        transition: width 0.6s cubic-bezier(.4,0,.2,1);
    }
    .result-col {
        display: flex; align-items: center; gap: 12px;
    }
</style>
@endpush

@section('content')

<div class="relative overflow-hidden">
    <div class="page-glow absolute inset-0 pointer-events-none"></div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

        <!-- Header -->
        <div class="text-center mb-10">
            <div class="info-pill mb-5">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 000-2h-3z" clip-rule="evenodd"/>
                </svg>
                Multiplication Table · 1 to {{ $rows }}
            </div>
            <h1 class="text-4xl sm:text-5xl font-black text-white mb-3">
                Times <span class="bg-gradient-to-r from-emerald-400 to-teal-400 bg-clip-text text-transparent">Table</span>
            </h1>
            <p class="text-gray-400 text-base">
                Showing the <strong class="text-emerald-300">× {{ $number }}</strong> multiplication table
            </p>
        </div>

        <!-- Number Selector -->
        <div class="bg-white/[0.02] border border-white/[0.07] rounded-2xl p-5 mb-8">
            <p class="text-xs text-gray-500 uppercase tracking-widest font-semibold mb-4">Pick a number (1 – 20)</p>
            <div class="flex flex-wrap gap-2">
                @for ($i = 1; $i <= 20; $i++)
                    <a href="{{ route('multiplication-table', ['number' => $i]) }}"
                       class="selector-btn {{ $i === $number ? 'active' : '' }}">
                        {{ $i }}
                    </a>
                @endfor
            </div>
        </div>

        <!-- Hero banner -->
        <div class="bg-gradient-to-br from-emerald-500/10 to-teal-500/5 border border-emerald-500/20 rounded-2xl p-7 mb-4 flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-widest mb-1">Multiplier</p>
                <p class="big-number">{{ $number }}</p>
            </div>
            <div class="text-right">
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-widest mb-2">Result Range</p>
                <p class="text-3xl font-black text-white">
                    {{ $number }}
                    <span class="text-emerald-600 mx-1">→</span>
                    {{ $number * $rows }}
                </p>
                <p class="text-gray-600 text-xs mt-1">{{ $number }} × 1 &nbsp;through&nbsp; {{ $number }} × {{ $rows }}</p>
            </div>
        </div>

        <!-- Table rows -->
        <div class="space-y-1.5">
            @foreach ($table as $i => $row)
                <div class="t-row" style="animation-delay: {{ $i * 0.045 }}s">

                    {{-- Base number --}}
                    <span class="chip chip-base">{{ $number }}</span>

                    {{-- × operator --}}
                    <span class="op">×</span>

                    {{-- Multiplier --}}
                    <span class="chip chip-mult">{{ $row['multiplier'] }}</span>

                    {{-- = operator --}}
                    <span class="op">=</span>

                    {{-- Result + bar --}}
                    <div class="result-col">
                        <span class="chip chip-result">{{ $row['result'] }}</span>
                        <div class="bar-track flex-1">
                            <div class="bar-fill" style="width: {{ ($row['result'] / ($number * $rows)) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tip -->
        <div class="mt-6 bg-gradient-to-r from-emerald-500/5 to-teal-500/5 border border-emerald-500/20 rounded-2xl p-5 flex gap-4 items-start">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-500/25 flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-1">Quick Tip</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    @if ($number % 5 === 0)
                        Every result in the <strong class="text-emerald-300">× {{ $number }}</strong> table ends in <strong class="text-emerald-300">0</strong> or <strong class="text-emerald-300">5</strong>.
                    @elseif ($number % 2 === 0)
                        All results in the <strong class="text-emerald-300">× {{ $number }}</strong> table are <strong class="text-emerald-300">even</strong> numbers.
                    @else
                        Results in the <strong class="text-emerald-300">× {{ $number }}</strong> table alternate between <strong class="text-emerald-300">odd</strong> and <strong class="text-emerald-300">even</strong>.
                    @endif
                    Use the selector above to switch tables instantly.
                </p>
            </div>
        </div>

    </div>
</div>

@endsection
