<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CompMap — Elevate Your Potential</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|playfair-display:400,600,700" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gradient-to-r from-lilac-100 via-rose-50 to-beige-100 dark:from-slate-900 dark:via-indigo-950 dark:to-slate-900 bg-[length:200%_200%] animate-gradient-x text-coklat-400 dark:text-slate-200 selection:bg-lilac-500 selection:text-white overflow-x-hidden min-h-screen flex flex-col">
    
    {{-- Background Decorative Elements --}}
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-20%] left-[-10%] w-[60vw] h-[60vh] bg-lilac-300/40 dark:bg-indigo-500/30 rounded-full mix-blend-multiply filter blur-[140px] animate-pulse"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[60vw] h-[60vh] bg-rose-300/30 dark:bg-purple-600/30 rounded-full mix-blend-multiply filter blur-[140px] animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute top-[20%] right-[20%] w-[40vw] h-[40vh] bg-emerald-200/20 dark:bg-emerald-900/20 rounded-full mix-blend-multiply filter blur-[120px] animate-pulse" style="animation-delay: 4s;"></div>
    </div>

    {{-- Navigation --}}
    <nav class="relative z-50 w-full px-6 py-6 lg:px-12 flex items-center justify-between animate-fade-in-up max-w-[1400px] mx-auto">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl cm-gradient-primary animate-gradient-x flex items-center justify-center shadow-lg border border-white/20">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
            </div>
            <span class="font-serif font-bold text-2xl tracking-tight">CompMap</span>
        </div>

        <div class="flex items-center gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="glass-panel px-6 py-2.5 rounded-full font-semibold hover-scale border border-white/40 shadow-sm text-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-lilac-500 transition-colors">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="cm-gradient-primary animate-gradient-x text-white px-6 py-2.5 rounded-full font-semibold hover-scale shadow-lg border border-white/20 text-sm">
                            Get Started
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    {{-- Hero Section --}}
    <main class="relative z-10 flex flex-col items-center justify-center flex-1 px-6 lg:px-12 text-center w-full max-w-[1400px] mx-auto my-12">
        <div class="glass-panel rounded-[3rem] p-8 lg:p-24 w-full max-w-7xl border border-white/40 shadow-2xl animate-fade-in-up relative overflow-hidden" style="animation-delay: 0.2s;">
            
            {{-- Decorative Glow inside Card --}}
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[80%] h-[200px] bg-gradient-to-b from-white/40 to-transparent dark:from-white/5 opacity-50 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <div class="flex-1 text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel border border-white/50 shadow-sm text-sm font-semibold text-lilac-600 dark:text-lilac-300 mb-6 animate-fade-in-up" style="animation-delay: 0.3s;">
                        <span class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-lilac-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-lilac-500"></span>
                        </span>
                        Introducing Competency Mapping 2.0
                    </div>

                    <h1 class="text-5xl lg:text-7xl font-serif font-bold text-transparent bg-clip-text cm-gradient-primary mb-6 leading-[1.1] tracking-tight animate-fade-in-up" style="animation-delay: 0.4s;">
                        Elevate Your Career with CompMap.
                    </h1>
                    
                    <p class="text-lg lg:text-xl text-coklat-300 dark:text-slate-300 mb-10 max-w-2xl leading-relaxed animate-fade-in-up" style="animation-delay: 0.5s;">
                        Discover your true potential, map your skills to industry standards, and receive personalized recommendations to accelerate your professional growth.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 animate-fade-in-up" style="animation-delay: 0.6s;">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="cm-gradient-primary animate-gradient-x text-white px-8 py-4 rounded-full font-bold text-lg hover-scale shadow-xl border border-white/20 text-center flex items-center justify-center gap-2">
                                Go to Dashboard
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="cm-gradient-primary animate-gradient-x text-white px-8 py-4 rounded-full font-bold text-lg hover-scale shadow-xl border border-white/20 text-center flex items-center justify-center gap-2">
                                Start Your Assessment
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                            <a href="{{ route('login') }}" class="glass-panel px-8 py-4 rounded-full font-bold text-lg hover-scale border border-white/40 shadow-sm text-center">
                                Log In
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Visual Element --}}
                <div class="flex-1 w-full max-w-lg lg:max-w-none relative animate-float-soft">
                    <div class="relative w-full aspect-square rounded-[2rem] cm-gradient-primary animate-gradient-x p-1 shadow-2xl overflow-hidden">
                        <div class="absolute inset-0 bg-white/20 backdrop-blur-md z-10"></div>
                        <div class="relative z-20 w-full h-full bg-white/60 dark:bg-slate-900/60 backdrop-blur-xl rounded-[1.9rem] border border-white/50 dark:border-white/10 p-8 flex flex-col justify-center gap-6">
                            
                            {{-- Mockup UI Elements --}}
                            <div class="glass-panel p-4 rounded-xl flex items-center gap-4 animate-fade-in-up" style="animation-delay: 0.7s;">
                                <div class="w-12 h-12 rounded-full bg-emerald-400/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800 dark:text-white">Technical Skills</div>
                                    <div class="text-sm text-slate-500 dark:text-slate-400">Advanced Level</div>
                                </div>
                                <div class="ml-auto font-bold text-emerald-500">92%</div>
                            </div>

                            <div class="glass-panel p-4 rounded-xl flex items-center gap-4 animate-fade-in-up" style="animation-delay: 0.8s;">
                                <div class="w-12 h-12 rounded-full bg-blue-400/20 flex items-center justify-center text-blue-600 dark:text-blue-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800 dark:text-white">Leadership</div>
                                    <div class="text-sm text-slate-500 dark:text-slate-400">Intermediate Level</div>
                                </div>
                                <div class="ml-auto font-bold text-blue-500">78%</div>
                            </div>
                            
                            <div class="glass-panel p-4 rounded-xl flex items-center gap-4 animate-fade-in-up" style="animation-delay: 0.9s;">
                                <div class="w-12 h-12 rounded-full bg-purple-400/20 flex items-center justify-center text-purple-600 dark:text-purple-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800 dark:text-white">Communication</div>
                                    <div class="text-sm text-slate-500 dark:text-slate-400">Expert Level</div>
                                </div>
                                <div class="ml-auto font-bold text-purple-500">95%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

        {{-- Features Grid --}}
        <div id="features" class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-10 max-w-7xl w-full mx-auto mt-12 mb-12 animate-fade-in-up" style="animation-delay: 0.6s;">
            <div class="glass-panel p-8 rounded-3xl hover-scale border border-white/40 text-left relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-white/40 to-transparent dark:from-white/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-14 h-14 rounded-2xl bg-lilac-100 dark:bg-slate-800 flex items-center justify-center text-lilac-600 mb-6 shadow-inner relative z-10">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-3 relative z-10">Comprehensive Assessment</h3>
                <p class="text-coklat-300 dark:text-slate-400 text-sm leading-relaxed relative z-10">Evaluate your skills across multiple domains with our scientifically-backed competency matrix.</p>
            </div>
            
            <div class="glass-panel p-8 rounded-3xl hover-scale border border-white/40 text-left relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-white/40 to-transparent dark:from-white/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-14 h-14 rounded-2xl bg-rose-100 dark:bg-slate-800 flex items-center justify-center text-rose-600 mb-6 shadow-inner relative z-10">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-3 relative z-10">Visualized Progress</h3>
                <p class="text-coklat-300 dark:text-slate-400 text-sm leading-relaxed relative z-10">Track your growth over time with beautiful, interactive radar charts and dynamic dashboards.</p>
            </div>
            
            <div class="glass-panel p-8 rounded-3xl hover-scale border border-white/40 text-left relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-white/40 to-transparent dark:from-white/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-slate-800 flex items-center justify-center text-emerald-600 mb-6 shadow-inner relative z-10">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-3 relative z-10">Smart Recommendations</h3>
                <p class="text-coklat-300 dark:text-slate-400 text-sm leading-relaxed relative z-10">Get curated learning paths and actionable advice based on your unique competency gaps.</p>
            </div>
        </div>
    </main>

    <footer class="mt-auto py-8 text-center text-sm text-coklat-300 dark:text-slate-500 relative z-10">
        &copy; {{ date('Y') }} CompMap. All rights reserved. Designed for excellence.
    </footer>
</body>
</html>
