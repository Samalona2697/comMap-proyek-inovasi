@extends('layouts.landing')

@section('title', 'Daftar Akun — CompMap')

@section('content')
<div class="relative min-h-screen flex overflow-hidden" x-data="{ show1: false, show2: false }">

    {{-- ═══ LEFT PANEL — Branding & Illustration ═══ --}}
    <div class="hidden lg:flex lg:w-[45%] relative items-center justify-center p-12"
         style="background: linear-gradient(135deg, #6B5B95 0%, #A294CD 40%, #C4B8DE 70%, #8B5E3C 100%);">

        {{-- Animated Floating Orbs --}}
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-[10%] right-[15%] w-72 h-72 rounded-full opacity-20 animate-pulse" style="background: radial-gradient(circle, #F0EDF7, transparent); animation-duration: 5s;"></div>
            <div class="absolute bottom-[15%] left-[10%] w-56 h-56 rounded-full opacity-15 animate-pulse" style="background: radial-gradient(circle, #DDD6EE, transparent); animation-duration: 7s; animation-delay: 1.5s;"></div>
            <div class="absolute top-[45%] right-[45%] w-36 h-36 rounded-full opacity-10 animate-pulse" style="background: radial-gradient(circle, white, transparent); animation-duration: 4s; animation-delay: 3s;"></div>
        </div>

        {{-- Grid Pattern Overlay --}}
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 28px 28px;"></div>

        {{-- Branding Content --}}
        <div class="relative z-10 text-white max-w-md">
            <div class="animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/20 bg-white/10 backdrop-blur-sm mb-8">
                    <span class="w-2 h-2 rounded-full bg-white/80 animate-pulse"></span>
                    <span class="text-xs font-bold tracking-wider uppercase text-white/90">Mulai Perjalanan Anda</span>
                </div>

                <h1 class="font-serif text-5xl font-bold leading-tight mb-6">
                    Bergabung di<br><span class="text-beige-200">CompMap</span><span class="inline-block w-2.5 h-2.5 rounded-full bg-beige-300 ml-1 mb-1"></span>
                </h1>
                <p class="text-lg text-white/90 leading-relaxed mb-10 font-normal">
                    Daftarkan diri Anda dan mulai petakan kompetensi Software Engineering berdasarkan standar industri yang telah divalidasi.
                </p>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 gap-3 animate-fade-in-up" style="animation-delay: 0.3s; opacity: 0;">
                <div class="p-4 rounded-xl bg-white/10 backdrop-blur-sm border border-white/10 text-center">
                    <p class="text-3xl font-bold text-white mb-1">6</p>
                    <p class="text-xs text-white/70 font-medium">Dimensi SDLC</p>
                </div>
                <div class="p-4 rounded-xl bg-white/10 backdrop-blur-sm border border-white/10 text-center">
                    <p class="text-3xl font-bold text-white mb-1">85</p>
                    <p class="text-xs text-white/70 font-medium">Item Asesmen</p>
                </div>
                <div class="p-4 rounded-xl bg-white/10 backdrop-blur-sm border border-white/10 text-center">
                    <p class="text-3xl font-bold text-white mb-1">0.87</p>
                    <p class="text-xs text-white/70 font-medium">CVR Validasi</p>
                </div>
                <div class="p-4 rounded-xl bg-white/10 backdrop-blur-sm border border-white/10 text-center">
                    <p class="text-3xl font-bold text-white mb-1">∞</p>
                    <p class="text-xs text-white/70 font-medium">Potensi Anda</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ RIGHT PANEL — Register Form ═══ --}}
    <div class="flex-1 flex items-center justify-center p-6 lg:p-12 relative bg-gradient-to-br from-[#FAF6F0] via-white to-[#F0EDF7]">

        {{-- Decorative Gradient Orbs (Right Side) --}}
        <div class="absolute top-[-5%] right-[-5%] w-80 h-80 rounded-full opacity-30" style="background: radial-gradient(circle, #DDD6EE, transparent); filter: blur(80px);"></div>
        <div class="absolute bottom-[-5%] left-[-5%] w-72 h-72 rounded-full opacity-20" style="background: radial-gradient(circle, #D4C4B0, transparent); filter: blur(80px);"></div>

        <div class="relative z-10 w-full max-w-[460px]">

            {{-- Mobile Logo --}}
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
                <h2 class="text-3xl font-serif font-bold text-coklat-400 mb-2">Buat Akun Baru</h2>
                <p class="text-sm text-coklat-200">Bergabunglah untuk mulai memetakan kompetensi Anda.</p>
            </div>

            {{-- Register Card --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-8 shadow-[0_8px_40px_rgba(74,44,29,0.06)] border border-white/60 animate-fade-in-up" style="animation-delay: 0.15s; opacity: 0;">

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider mb-2 text-coklat-300">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-coklat-200">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                                   class="input-field !pl-11" placeholder="Budi Santoso">
                        </div>
                        @error('name')
                            <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider mb-2 text-coklat-300">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-coklat-200">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                   class="input-field !pl-11" placeholder="budi@email.com">
                        </div>
                        @error('email')
                            <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role Selection --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-coklat-300">Peran (Role)</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="relative flex items-center gap-2.5 p-3.5 border-2 rounded-xl cursor-pointer transition-all duration-200 hover:border-lilac-200 hover:bg-lilac-50/50 group {{ old('role', 'Mahasiswa') == 'Mahasiswa' ? 'border-lilac-300 bg-lilac-50/70' : 'border-beige-200 bg-beige-50' }}">
                                <input type="radio" name="role" value="Mahasiswa" class="text-lilac-400 focus:ring-lilac-400" {{ old('role', 'Mahasiswa') == 'Mahasiswa' ? 'checked' : '' }}>
                                <div>
                                    <span class="text-sm font-bold text-coklat-400 block">Mahasiswa</span>
                                    <span class="text-[10px] text-coklat-200">Pelajar/Mahasiswa</span>
                                </div>
                            </label>
                            <label class="relative flex items-center gap-2.5 p-3.5 border-2 rounded-xl cursor-pointer transition-all duration-200 hover:border-lilac-200 hover:bg-lilac-50/50 group {{ old('role') == 'Praktisi' ? 'border-lilac-300 bg-lilac-50/70' : 'border-beige-200 bg-beige-50' }}">
                                <input type="radio" name="role" value="Praktisi" class="text-lilac-400 focus:ring-lilac-400" {{ old('role') == 'Praktisi' ? 'checked' : '' }}>
                                <div>
                                    <span class="text-sm font-bold text-coklat-400 block">Praktisi</span>
                                    <span class="text-[10px] text-coklat-200">Junior Developer</span>
                                </div>
                            </label>
                        </div>
                        @error('role')
                            <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Password --}}
                        <div>
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider mb-2 text-coklat-300">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-coklat-200">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </span>
                                <input id="password" :type="show1 ? 'text' : 'password'" name="password" required
                                       class="input-field !pl-11 pr-11" placeholder="••••••••">
                                <button type="button" @click="show1 = !show1" class="absolute inset-y-0 right-0 pr-3 flex items-center focus:outline-none text-coklat-200 hover:text-coklat-400 transition-colors">
                                    <svg x-show="show1" class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="!show1" x-cloak class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-xs text-rose-500 mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider mb-2 text-coklat-300">Konfirmasi</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-coklat-200">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </span>
                                <input id="password_confirmation" :type="show2 ? 'text' : 'password'" name="password_confirmation" required
                                       class="input-field !pl-11 pr-11" placeholder="••••••••">
                                <button type="button" @click="show2 = !show2" class="absolute inset-y-0 right-0 pr-3 flex items-center focus:outline-none text-coklat-200 hover:text-coklat-400 transition-colors">
                                    <svg x-show="show2" class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="!show2" x-cloak class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="w-full relative overflow-hidden rounded-xl py-3.5 mt-2 text-base font-bold text-white shadow-lg transition-all duration-300 hover:shadow-xl hover:translate-y-[-2px] active:translate-y-0 active:shadow-md group"
                            style="background: linear-gradient(135deg, #6B5B95 0%, #A294CD 50%, #C4B8DE 100%);">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Daftar Akun
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/15 to-transparent translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                    </button>
                </form>
            </div>

            {{-- Login CTA --}}
            <div class="mt-8 text-center animate-fade-in-up" style="animation-delay: 0.3s; opacity: 0;">
                <p class="text-sm text-coklat-200">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-coklat-400 hover:text-coklat-300 transition-colors ml-                 </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
