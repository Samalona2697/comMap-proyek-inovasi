<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CompMap — Sistem Pemetaan Kompetensi Software Engineer berbasis 6 dimensi SDLC.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CompMap — Pemetaan Kompetensi')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Dark Mode Initializer (Prevents FOUC) -->
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/charts.js'])

    <style>
        /* ── Main Background: Beige to Lilac to White ── */
        .cm-bg {
            position: fixed; inset: 0; z-index: -1; overflow: hidden;
            background: linear-gradient(135deg, var(--color-beige-100) 0%, var(--color-lilac-50) 50%, #ffffff 100%) !important;
        }
        .dark .cm-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%) !important;
        }
        
        /* Background Orbs */
        .cm-bg-orb { position: absolute; border-radius: 50%; filter: blur(90px); opacity: 0.35; pointer-events: none; }
        .cm-bg-orb-1 { width: 450px; height: 450px; background: radial-gradient(circle, var(--color-lilac-200), transparent 70%); top: -10%; left: -5%; animation: orbDrift1 20s ease-in-out infinite; }
        .cm-bg-orb-2 { width: 350px; height: 350px; background: radial-gradient(circle, var(--color-beige-300), transparent 70%); top: 40%; right: -10%; animation: orbDrift2 25s ease-in-out infinite; }
        .cm-bg-orb-3 { width: 300px; height: 300px; background: radial-gradient(circle, var(--color-lilac-300), transparent 70%); bottom: -5%; left: 30%; animation: orbDrift3 18s ease-in-out infinite; }
        .dark .cm-bg-orb-1 { background: radial-gradient(circle, rgba(124,58,237,0.25), transparent 70%); }
        .dark .cm-bg-orb-2 { background: radial-gradient(circle, rgba(37,99,235,0.2), transparent 70%); }
        .dark .cm-bg-orb-3 { background: radial-gradient(circle, rgba(109,40,217,0.25), transparent 70%); }

        /* Energy Lines & Particles */
        .cm-energy-line { position: absolute; height: 1px; opacity: 0.25; pointer-events: none; }
        .cm-energy-line-1 { width: 60%; top: 25%; left: 10%; background: linear-gradient(90deg, transparent, var(--color-lilac-300), transparent); animation: ePulse 6s ease-in-out infinite; }
        .cm-energy-line-2 { width: 40%; top: 55%; right: 5%; background: linear-gradient(90deg, transparent, var(--color-beige-400), transparent); animation: ePulse 8s ease-in-out infinite 2s; }
        .cm-energy-line-3 { width: 50%; bottom: 30%; left: 20%; background: linear-gradient(90deg, transparent, var(--color-lilac-200), transparent); animation: ePulse 7s ease-in-out infinite 4s; }
        .dark .cm-energy-line-1 { background: linear-gradient(90deg, transparent, rgba(167,139,250,0.3), transparent); }
        .dark .cm-energy-line-2 { background: linear-gradient(90deg, transparent, rgba(96,165,250,0.2), transparent); }
        .dark .cm-energy-line-3 { background: linear-gradient(90deg, transparent, rgba(139,92,246,0.25), transparent); }
        
        .cm-particle { position: absolute; border-radius: 50%; pointer-events: none; }
        .cm-particle-1 { width: 3px; height: 3px; top: 15%; left: 20%; background: var(--color-lilac-300); opacity: 0.3; animation: pFloat 12s infinite linear; }
        .cm-particle-2 { width: 2px; height: 2px; top: 35%; left: 60%; background: var(--color-beige-400); opacity: 0.4; animation: pFloat 15s infinite linear 2s; }
        .cm-particle-3 { width: 4px; height: 4px; top: 60%; left: 40%; background: var(--color-lilac-200); opacity: 0.25; animation: pFloat 10s infinite linear 4s; }
        .cm-particle-4 { width: 2px; height: 2px; top: 80%; left: 75%; background: var(--color-coklat-100); opacity: 0.3; animation: pFloat 14s infinite linear 1s; }
        .cm-particle-5 { width: 3px; height: 3px; top: 45%; left: 85%; background: var(--color-lilac-400); opacity: 0.2; animation: pFloat 11s infinite linear 3s; }
        .cm-particle-6 { width: 2px; height: 2px; top: 70%; left: 15%; background: var(--color-beige-300); opacity: 0.3; animation: pFloat 13s infinite linear 5s; }

        @keyframes orbDrift1 { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(60px,-40px) scale(1.1); } }
        @keyframes orbDrift2 { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(-50px,30px) scale(0.9); } }
        @keyframes orbDrift3 { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(40px,-50px) scale(1.15); } }
        @keyframes ePulse { 0%,100% { opacity: 0.05; transform: scaleX(0.8); } 50% { opacity: 0.25; transform: scaleX(1); } }
        @keyframes pFloat { 0% { transform: translateY(0) translateX(0); opacity: 0; } 20% { opacity: 0.5; } 80% { opacity: 0.5; } 100% { transform: translateY(-120px) translateX(30px); opacity: 0; } }
    </style>
</head>
<body class="min-h-screen" x-data="{ sidebarOpen: true }">

    {{-- Global Animated Background --}}
    <div class="cm-bg">
        <div class="cm-bg-orb cm-bg-orb-1"></div>
        <div class="cm-bg-orb cm-bg-orb-2"></div>
        <div class="cm-bg-orb cm-bg-orb-3"></div>
        <div class="cm-energy-line cm-energy-line-1"></div>
        <div class="cm-energy-line cm-energy-line-2"></div>
        <div class="cm-energy-line cm-energy-line-3"></div>
        <div class="cm-particle cm-particle-1"></div>
        <div class="cm-particle cm-particle-2"></div>
        <div class="cm-particle cm-particle-3"></div>
        <div class="cm-particle cm-particle-4"></div>
        <div class="cm-particle cm-particle-5"></div>
        <div class="cm-particle cm-particle-6"></div>
    </div>

    {{-- Sidebar --}}
    @include('components.sidebar')

    {{-- Main Content Area --}}
    <div class="transition-all duration-300" style="margin-left: 260px;">
        {{-- Top Bar --}}
        @include('components.topbar')

        {{-- Page Content --}}
        <main class="p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>
</html>
