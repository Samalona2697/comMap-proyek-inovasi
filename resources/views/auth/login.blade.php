@extends('layouts.landing')

@section('title', 'Masuk — CompMap')

@section('content')
<div class="relative min-h-screen flex overflow-hidden" x-data="{ show: false }">

    {{-- ═══ LEFT PANEL — Branding & Illustration ═══ --}}
    <div class="hidden lg:flex lg:w-[45%] relative items-center justify-center p-12"
         style="background: linear-gradient(135deg, #4A2C1D 0%, #6B3D22 40%, #8B5E3C 70%, #A294CD 100%);">

        {{-- Animated Floating Orbs --}}
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-[15%] left-[10%] w-64 h-64 rounded-full opacity-20 animate-pulse" style="background: radial-gradient(circle, #C4B8DE, transparent); animation-duration: 4s;"></div>
            <div class="absolute bottom-[20%] right-[10%] w-48 h-48 rounded-full opacity-15 animate-pulse" style="background: radial-gradient(circle, #DDD6EE, transparent); animation-duration: 6s; animation-delay: 1s;"></div>
            <div class="absolute top-[50%] left-[50%] w-32 h-32 rounded-full opacity-10 animate-pulse" style="background: radial-gradient(circle, #F0EDF7, transparent); animation-duration: 5s; animation-delay: 2s;"></div>
        </div>

        {{-- Grid Pattern Overlay --}}
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 28px 28px;"></div>

        {{-- Branding Content --}}
        <div class="relative z-10 text-white max-w-md">
            <div class="animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/20 bg-white/10 backdrop-blur-sm mb-8">
                    <span class="w-2 h-2 rounded-full bg-lilac-200 animate-pulse"></span>
                    <span class="text-xs font-semibold tracking-wider uppercase text-white/80">Sistem Pemetaan Kompetensi</span>
                </div>

                <h1 class="font-serif text-5xl font-bold leading-tight mb-6">
                    Comp<span class="text-lilac-200">Map</span><span class="inline-block w-2.5 h-2.5 rounded-full bg-lilac-300 ml-1 mb-1"></span>
                </h1>
                <p class="text-lg text-white/90 leading-relaxed mb-10 font-normal">
                    Ukur, analisis, dan kembangkan kompetensi Software Engineering Anda melalui 6 dimensi SDLC yang telah divalidasi pakar.
                </p>
            </div>

            {{-- Feature Pills --}}
            <div class="space-y-3 animate-fade-in-up" style="animation-delay: 0.3s; opacity: 0;">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/10 backdrop-blur-sm border border-white/10">
                    <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-lilac-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white/95">85 Item Asesmen Tervalidasi</p>
                        <p class="text-xs text-white/70 font-medium">CVR Lawshe rata-rata 0,87</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/10 backdrop-blur-sm border border-white/10">
                    <div class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-lilac-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-white/95">Rekomendasi AI Personal</p>
                        <p class="text-xs text-white/70 font-medium">Jalur pengembangan spesifik per dimensi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ RIGHT PANEL — Login Form ═══ --}}
    <div class="flex-1 flex items-center justify-center p-6 lg:p-12 relative bg-gradient-to-br from-[#FAF6F0] via-white to-[#F0EDF7]">

        {{-- Decorative Gradient Orbs (Right Side) --}}
        <div class="absolute top-[-5%] right-[-5%] w-80 h-80 rounded-full opacity-30" style="background: radial-gradient(circle, #DDD6EE, transparent); filter: blur(80px);"></div>
        <div class="absolute bottom-[-5%] left-[-5%] w-72 h-72 rounded-full opacity-20" style="background: radial-gradient(circle, #D4C4B0, transparent); filter: blur(80px);"></div>

        <div class="relative z-10 w-full max-w-[420px]">

            {{-- Mobile Logo (visible only on small screens) --}}
            <div class="text-center mb-8 lg:hidden">
                <a href="{{ route('landing') }}" class="font-serif font-bold text-3xl tracking-tight inline-flex items-center gap-1" style="color: #4A2C1D;">
                    CompMap <span class="w-2 h-2 rounded-full mt-2" style="background-color: #A294CD;"></span>
                </a>
            </div>

            {{-- Welcome Text --}}
            <div class="mb-8 animate-fade-in-up">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-coklat-200 hover:text-coklat-400 transition-colors mb-6">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda
                </a>
                <h2 class="text-3xl font-serif font-bold text-coklat-400 mb-2">Selamat Datang</h2>
                <p class="text-sm text-coklat-200">Masuk ke akun Anda untuk melanjutkan asesmen kompetensi.</p>
            </div>

            {{-- Login Card --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-8 shadow-[0_8px_40px_rgba(74,44,29,0.06)] border border-white/60 animate-fade-in-up" style="animation-delay: 0.15s; opacity: 0;">

                @if (session('success'))
                    <div class="mb-6 p-3.5 rounded-xl text-sm font-medium bg-emerald-50 text-emerald-700 border border-emerald-100 flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-3.5 rounded-xl text-sm font-medium bg-rose-50 text-rose-600 border border-rose-100 flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Ada kesalahan pada input Anda. Silakan periksa kembali.
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider mb-2 text-coklat-300">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-coklat-200">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="input-field !pl-11" placeholder="nama@email.com">
                        </div>
                        @error('email')
                            <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div x-data="{ show: false }">
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider mb-2 text-coklat-300">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-coklat-200">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <input id="password" :type="show ? 'text' : 'password'" name="password" required
                                   class="input-field !pl-11 pr-12" placeholder="••••••••">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center focus:outline-none text-coklat-200 hover:text-coklat-400 transition-colors">
                                <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="!show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember Me & Forgot --}}
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" name="remember" class="rounded w-4 h-4 text-lilac-400 focus:ring-lilac-300 border-beige-300 transition-all">
                            <span class="text-sm font-medium text-coklat-200 group-hover:text-coklat-400 transition-colors">Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-sm font-semibold text-lilac-400 hover:text-lilac-500 transition-colors">Lupa password?</a>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="w-full relative overflow-hidden rounded-xl py-3.5 text-base font-bold text-white shadow-lg transition-all duration-300 hover:shadow-xl hover:translate-y-[-2px] active:translate-y-0 active:shadow-md group"
                            style="background: linear-gradient(135deg, #4A2C1D 0%, #6B3D22 50%, #8B5E3C 100%);">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Masuk
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                    </button>
                </form>
            </div>

            {{-- Register CTA --}}
            <div class="mt-8 text-center animate-fade-in-up" style="animation-delay: 0.3s; opacity: 0;">
                <p class="text-sm text-coklat-200">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-lilac-500 hover:text-lilac-400 transition-colors ml-1">Daftar Sekarang →</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
