{{-- Top Bar Component --}}
<header class="glass-panel border-b border-white/20 px-6 lg:px-8 py-4 sticky top-0 z-30 mb-6 lg:rounded-b-3xl shadow-sm transition-all duration-300" id="topbar">
    <div class="flex items-center justify-between">
        {{-- Page Title --}}
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-lilac-50 dark:bg-slate-800 flex items-center justify-center text-lilac-500 shadow-inner">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h1 class="text-xl lg:text-2xl font-serif font-bold text-transparent bg-clip-text cm-gradient-primary">
                @yield('page-title', 'Dashboard')
            </h1>
        </div>
        
        {{-- Right Side Actions (Status Badge) --}}
        <div class="flex items-center gap-4">
            <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/40 dark:bg-slate-800/40 border border-white/50 shadow-sm text-xs font-semibold text-coklat-300 dark:text-slate-400">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                System Online
            </div>
        </div>
    </div>
</header>
