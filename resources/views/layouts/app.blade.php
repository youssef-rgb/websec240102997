<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MathLab') — WebSecService</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'slide-down': 'slideDown 0.4s ease-out',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0', transform: 'translateY(20px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                        slideDown: { '0%': { opacity: '0', transform: 'translateY(-10px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-glass {
            background: rgba(10, 10, 20, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #6366f1, #a855f7);
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .gradient-bg {
            background: radial-gradient(ellipse at top left, #1e1b4b 0%, #0f0a1e 40%, #0a0a14 100%);
            min-height: 100vh;
        }
        .page-enter { animation: fadeIn 0.6s ease-out; }
    </style>
    @stack('head')
</head>
<body class="gradient-bg text-white">

    <!-- Navigation Bar -->
    <nav class="nav-glass fixed top-0 left-0 right-0 z-50 animate-slide-down">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Logo -->
                <a href="{{ route('welcome') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="text-white font-bold text-lg tracking-tight">Math<span class="text-indigo-400">Lab</span></span>
                </a>

                <!-- Desktop Nav Links -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('welcome') }}"
                       class="nav-link text-sm font-medium {{ request()->routeIs('welcome') ? 'text-white active' : 'text-gray-400 hover:text-white' }}">
                        Home
                    </a>
                    <a href="{{ route('even-numbers') }}"
                       class="nav-link text-sm font-medium {{ request()->routeIs('even-numbers') ? 'text-white active' : 'text-gray-400 hover:text-white' }}">
                        Even Numbers
                    </a>
                    <a href="{{ route('prime-numbers') }}"
                       class="nav-link text-sm font-medium {{ request()->routeIs('prime-numbers') ? 'text-white active' : 'text-gray-400 hover:text-white' }}">
                        Prime Numbers
                    </a>
                    <a href="{{ route('multiplication-table') }}"
                       class="nav-link text-sm font-medium {{ request()->routeIs('multiplication-table') ? 'text-white active' : 'text-gray-400 hover:text-white' }}">
                        Multiplication Table
                    </a>
                </div>

                <!-- Mobile menu button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/10 transition-colors">
                    <svg id="menu-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="close-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/10">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('welcome') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('welcome') ? 'bg-indigo-600/20 text-indigo-300' : 'text-gray-400 hover:text-white hover:bg-white/5' }} transition-colors">Home</a>
                <a href="{{ route('even-numbers') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('even-numbers') ? 'bg-cyan-600/20 text-cyan-300' : 'text-gray-400 hover:text-white hover:bg-white/5' }} transition-colors">Even Numbers</a>
                <a href="{{ route('prime-numbers') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('prime-numbers') ? 'bg-amber-600/20 text-amber-300' : 'text-gray-400 hover:text-white hover:bg-white/5' }} transition-colors">Prime Numbers</a>
                <a href="{{ route('multiplication-table') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('multiplication-table') ? 'bg-emerald-600/20 text-emerald-300' : 'text-gray-400 hover:text-white hover:bg-white/5' }} transition-colors">Multiplication Table</a>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="pt-16 page-enter">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-20 border-t border-white/5 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm">
            <p class="text-gray-600">
                Made by <span class="font-semibold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">Youssef Mohamed</span>
                &nbsp;·&nbsp;
            </p>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        const closeIcon = document.getElementById('close-icon');
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
