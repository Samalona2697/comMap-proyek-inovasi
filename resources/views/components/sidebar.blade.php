{{-- Sidebar Component --}}
<aside class="sidebar flex flex-col" id="sidebar-nav">
    {{-- Logo --}}
    <div class="px-6 pt-6 pb-4">
        <a href="{{ route('landing') }}" class="flex items-center gap-2">
            <span class="font-serif text-2xl font-bold text-white tracking-tight">CompMap</span>
            <span class="w-2 h-2 rounded-full bg-lilac-300 inline-block"></span>
        </a>
    </div>

    {{-- User Profile Card --}}
    @auth
    <a href="{{ route('settings.index') }}" class="block mx-4 mb-6 p-3 rounded-2xl hover:bg-white/10 transition-colors cursor-pointer" style="background: rgba(162, 148, 205, 0.2);" title="Pengaturan Profil">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-lilac-300 flex items-center justify-center text-white font-bold text-sm flex-shrink-0 overflow-hidden">
                @if(auth()->user()->avatar)
                    <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                @else
                    {{ auth()->user()->initials }}
                @endif
            </div>
            <div class="min-w-0">
                <div class="text-white font-semibold text-sm truncate">{{ auth()->user()->name }}</div>
                <div class="text-white/60 text-xs">{{ auth()->user()->role ?? 'Mahasiswa' }}</div>
            </div>
        </div>
    </a>
    @endauth

    {{-- Navigation Links --}}
    <nav class="flex-1 px-4 space-y-1">
        @php
            $navItems = [
                ['route' => 'dashboard', 'icon' => 'grid', 'label' => 'Dashboard'],
                ['route' => 'competency.index', 'icon' => 'radar', 'label' => 'Competency Profile'],
                ['route' => 'assessment.create', 'icon' => 'edit', 'label' => 'Start Assessment'],
                ['route' => 'history.index', 'icon' => 'clock', 'label' => 'Assessment History'],
                ['route' => 'recommendation.index', 'icon' => 'lightbulb', 'label' => 'Recommendation'],
                ['route' => 'settings.index', 'icon' => 'cog', 'label' => 'Settings'],
            ];
        @endphp

        @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}"
               class="sidebar-link {{ request()->routeIs($item['route']) ? 'sidebar-link-active' : '' }}"
               id="nav-{{ $item['route'] }}">

                {{-- SVG Icons --}}
                @if($item['icon'] === 'grid')
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                @elseif($item['icon'] === 'edit')
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                @elseif($item['icon'] === 'clock')
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                @elseif($item['icon'] === 'radar')
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1 2 1M4 7l2 1v2.5M20 17l-2-1v-2.5M14 20l-2-1-2 1M4 17l2 1v-2.5"/>
                    </svg>
                @elseif($item['icon'] === 'lightbulb')
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                @elseif($item['icon'] === 'cog')
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                @elseif($item['icon'] === 'info')
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                @elseif($item['icon'] === 'book')
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                @endif

                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Bottom Section --}}
    <div class="px-4 pb-6 mt-auto">
        <div class="border-t border-white/10 pt-4 space-y-1">
            <a href="{{ route('landing') }}" class="sidebar-link">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Landing Page</span>
            </a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full text-left" style="color: #ff9d9d;">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>


    </div>
</aside>
