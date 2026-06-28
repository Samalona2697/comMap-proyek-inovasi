@extends('layouts.landing')

@section('content')
{{-- ═══════════════════════════════════════════════════
     NAVIGATION HEADER
     ═══════════════════════════════════════════════════ --}}
<nav class="w-full px-6 lg:px-12 py-4" id="landing-nav">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        {{-- Logo --}}
        <a href="{{ route('landing') }}" class="flex items-center gap-2">
            <span class="font-serif text-2xl font-bold text-coklat-400 dark:text-white">CompMap</span>
            <span class="w-2.5 h-2.5 rounded-full bg-lilac-300 dark:bg-lilac-400"></span>
        </a>

        {{-- Center Menu --}}
        <div class="hidden md:flex items-center gap-8">
            <a href="#hero" class="text-sm font-medium hover:opacity-70 transition-default text-coklat-400 dark:text-white">Beranda</a>
            <a href="#features" class="text-sm font-medium hover:opacity-70 transition-default text-coklat-400 dark:text-white">Tentang</a>
            <a href="#features" class="text-sm font-medium hover:opacity-70 transition-default text-coklat-400 dark:text-white">Fitur</a>
            <a href="#contact" class="text-sm font-medium hover:opacity-70 transition-default text-coklat-400 dark:text-white">Kontak</a>
        </div>

        {{-- Auth Buttons --}}
        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-lilac text-sm px-5 py-2 rounded-full">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline btn-outline-sm" id="btn-login">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-lilac text-sm px-5 py-2 rounded-full" id="btn-register">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

{{-- ═══════════════════════════════════════════════════
     HERO SECTION
     ═══════════════════════════════════════════════════ --}}
<section class="w-full px-6 lg:px-12 pt-12 pb-20" id="hero">
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

        {{-- LEFT: Hero Text --}}
        <div class="animate-fade-in-up">
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full mb-6 bg-lilac-200/15 dark:bg-lilac-500/20">
                <span class="w-1.5 h-1.5 rounded-full bg-lilac-500 dark:bg-lilac-400"></span>
                <span class="text-xs font-semibold tracking-wide text-lilac-500 dark:text-lilac-400">Research & Development — Politeknik Negeri Medan</span>
            </div>

            {{-- Title --}}
            <h1 class="font-serif text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight mb-6 text-coklat-400 dark:text-white">
                Petakan Kompetensi<br>
                <span class="text-lilac-300 dark:text-lilac-400">Software Engineer</span>-mu
            </h1>

            {{-- Description --}}
            <p class="text-base lg:text-lg leading-relaxed mb-8 max-w-lg text-coklat-300 dark:text-slate-300">
                CompMap membantu mahasiswa dan praktisi mengukur kompetensi Software Engineering lewat 6 dimensi SDLC.
                Dapatkan profil kompetensi, gap analysis, dan rekomendasi pengembangan personal — semua dalam satu platform.
            </p>

            {{-- CTA Buttons --}}
            <div class="flex items-center gap-4 flex-wrap">
                @auth
                    <a href="{{ route('assessment.create') }}" class="btn btn-primary text-base px-7 py-3 rounded-xl" id="btn-cta-start">
                        Mulai Asesmen
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary text-base px-7 py-3 rounded-xl" id="btn-cta-start">
                        Mulai Asesmen Gratis
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                @endauth
                <a href="#features" class="text-sm font-semibold hover:opacity-70 transition-default text-coklat-400 dark:text-white" id="btn-learn-more">
                    Pelajari Lebih Lanjut →
                </a>
            </div>

            {{-- Stats Row --}}
            <div class="flex items-center gap-8 mt-10 pt-8 border-t border-beige-300 dark:border-slate-700">
                <div>
                    <div class="text-2xl font-bold font-serif text-coklat-400 dark:text-white">85</div>
                    <div class="text-xs text-coklat-200 dark:text-slate-400">Item Pertanyaan</div>
                </div>
                <div>
                    <div class="text-2xl font-bold font-serif text-coklat-400 dark:text-white">6</div>
                    <div class="text-xs text-coklat-200 dark:text-slate-400">Dimensi SDLC</div>
                </div>
                <div>
                    <div class="text-2xl font-bold font-serif text-coklat-400 dark:text-white">0.87</div>
                    <div class="text-xs text-coklat-200 dark:text-slate-400">CVR Lawshe</div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Preview Dashboard Card --}}
        <div class="animate-fade-in-up animate-delay-2">
            <div class="bg-white rounded-3xl p-6 lg:p-8 card-elevated">
                {{-- Card Header --}}
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-serif text-lg font-bold text-coklat-400 dark:text-white">Profil Kompetensi</h3>
                        <p class="text-xs mt-0.5 text-coklat-200 dark:text-slate-400">Preview Dashboard</p>
                    </div>
                    <span class="badge badge-lilac font-bold">IK 52.5</span>
                </div>

                {{-- Radar Chart --}}
                <div class="relative" style="height: 320px;">
                    <canvas id="heroRadarChart"></canvas>
                </div>

                {{-- Legend --}}
                <div class="flex items-center justify-center gap-6 mt-4 pt-4 border-t" style="border-color: #F6EFE9;">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full" style="background: rgba(162, 148, 205, 0.5);"></span>
                        <span class="text-xs text-coklat-200 dark:text-slate-400">Skor Anda</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full" style="background: rgba(74, 44, 29, 0.2);"></span>
                        <span class="text-xs text-coklat-200 dark:text-slate-400">Standar Industri</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     FEATURES SECTION
     ═══════════════════════════════════════════════════ --}}
<section class="w-full px-6 lg:px-12 py-20" id="features" class="bg-beige-100 dark:bg-slate-800/50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="font-serif text-3xl lg:text-4xl font-bold mb-4 text-coklat-400 dark:text-white">Fitur Unggulan</h2>
            <p class="text-sm max-w-xl mx-auto text-coklat-300 dark:text-slate-300">Sistem pemetaan kompetensi berbasis jurnal ilmiah dengan validasi pakar (CVR Lawshe 0.87)</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Feature 1 --}}
            <div class="card p-6 animate-fade-in-up animate-delay-1">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-4 bg-lilac-200/15 dark:bg-lilac-500/20">
                    <svg class="w-6 h-6 text-lilac-500 dark:text-lilac-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg font-bold mb-2 text-coklat-400 dark:text-white">Asesmen 6 Dimensi</h3>
                <p class="text-sm leading-relaxed text-coklat-300 dark:text-slate-300">85 item pertanyaan tervalidasi mencakup 5 fase SDLC tradisional + 1 dimensi eksklusif China Tech.</p>
            </div>

            {{-- Feature 2 --}}
            <div class="card p-6 animate-fade-in-up animate-delay-2">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-4 bg-lilac-200/15 dark:bg-lilac-500/20">
                    <svg class="w-6 h-6 text-lilac-500 dark:text-lilac-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg font-bold mb-2 text-coklat-400 dark:text-white">Gap Analysis Real-time</h3>
                <p class="text-sm leading-relaxed text-coklat-300 dark:text-slate-300">Bandingkan kompetensi Anda dengan standar industri dan temukan area yang perlu ditingkatkan.</p>
            </div>

            {{-- Feature 3 --}}
            <div class="card p-6 animate-fade-in-up animate-delay-3">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center mb-4 bg-lilac-200/15 dark:bg-lilac-500/20">
                    <svg class="w-6 h-6 text-lilac-500 dark:text-lilac-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg font-bold mb-2 text-coklat-400 dark:text-white">Rekomendasi Personal</h3>
                <p class="text-sm leading-relaxed text-coklat-300 dark:text-slate-300">Dapatkan saran pembelajaran spesifik berdasarkan gap terbesar yang ditemukan dari hasil asesmen Anda.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     ABOUT SECTION
     ═══════════════════════════════════════════════════ --}}
<section class="w-full px-6 lg:px-12 py-20" id="about">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div class="animate-fade-in-up">
            <h2 class="font-serif text-3xl lg:text-4xl font-bold mb-6 text-coklat-400 dark:text-white">Tentang CompMap</h2>
            <div class="space-y-4 text-base leading-relaxed text-coklat-300 dark:text-slate-300">
                <p>
                    <strong>CompMap</strong> adalah aplikasi inovatif yang dikembangkan untuk membantu mahasiswa dan praktisi di bidang <em>Software Engineering</em> dalam mengukur, memetakan, dan meningkatkan kompetensi mereka.
                </p>
                <p>
                    Aplikasi ini menggunakan model asesmen 6 dimensi yang komprehensif, mencakup fase-fase tradisional dalam SDLC (Analisis, Perancangan, Implementasi, Pengujian, DevOps) serta mengintegrasikan elemen modern dari industri teknologi terkemuka.
                </p>
            </div>
        </div>
        <div class="animate-fade-in-up animate-delay-1">
            <div class="w-full h-64 rounded-3xl bg-lilac-100 flex items-center justify-center p-8 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-lilac-300 rounded-full mix-blend-multiply opacity-20 blur-xl"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 bg-beige-300 rounded-full mix-blend-multiply opacity-30 blur-xl"></div>
                <svg class="w-32 h-32 text-lilac-400 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     GUIDE SECTION
     ═══════════════════════════════════════════════════ --}}
<section class="w-full px-6 lg:px-12 py-20" id="guide" class="bg-beige-50 dark:bg-slate-900/50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="font-serif text-3xl lg:text-4xl font-bold mb-4 text-coklat-400 dark:text-white">Panduan Penggunaan</h2>
            <p class="text-sm max-w-xl mx-auto text-coklat-300 dark:text-slate-300">Langkah mudah memulai perjalanan peningkatan kompetensi Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            {{-- Step 1 --}}
            <div class="card p-6 text-center animate-fade-in-up">
                <div class="w-12 h-12 rounded-full bg-lilac-100 flex items-center justify-center font-bold text-lilac-600 mx-auto mb-4 text-lg">1</div>
                <h3 class="font-bold text-coklat-400 mb-2">Registrasi & Login</h3>
                <p class="text-xs text-coklat-300 leading-relaxed">Buat akun baru atau masuk untuk memulai.</p>
            </div>
            
            {{-- Step 2 --}}
            <div class="card p-6 text-center animate-fade-in-up animate-delay-1">
                <div class="w-12 h-12 rounded-full bg-lilac-100 flex items-center justify-center font-bold text-lilac-600 mx-auto mb-4 text-lg">2</div>
                <h3 class="font-bold text-coklat-400 mb-2">Mulai Asesmen</h3>
                <p class="text-xs text-coklat-300 leading-relaxed">Jawab pertanyaan asesmen 6 dimensi dengan jujur.</p>
            </div>

            {{-- Step 3 --}}
            <div class="card p-6 text-center animate-fade-in-up animate-delay-2">
                <div class="w-12 h-12 rounded-full bg-lilac-100 flex items-center justify-center font-bold text-lilac-600 mx-auto mb-4 text-lg">3</div>
                <h3 class="font-bold text-coklat-400 mb-2">Lihat Profil</h3>
                <p class="text-xs text-coklat-300 leading-relaxed">Cek visualisasi profil kompetensi Anda vs Standar.</p>
            </div>

            {{-- Step 4 --}}
            <div class="card p-6 text-center animate-fade-in-up animate-delay-3">
                <div class="w-12 h-12 rounded-full bg-lilac-100 flex items-center justify-center font-bold text-lilac-600 mx-auto mb-4 text-lg">4</div>
                <h3 class="font-bold text-coklat-400 mb-2">Eksplor Rekomendasi</h3>
                <p class="text-xs text-coklat-300 leading-relaxed">Dapatkan rekomendasi pengembangan diri.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════
     FOOTER
     ═══════════════════════════════════════════════════ --}}
<footer class="w-full px-6 lg:px-12 py-12 border-t bg-white border-beige-300 dark:border-slate-700" id="contact">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
        {{-- Brand & Developer --}}
        <div>
            <div class="flex items-center gap-2 mb-3">
                <span class="font-serif text-2xl font-bold text-coklat-400 dark:text-white">CompMap</span>
                <span class="w-2 h-2 rounded-full bg-lilac-300 dark:bg-lilac-400"></span>
            </div>
            <div class="space-y-1 text-sm font-medium text-coklat-300 dark:text-slate-300">
                <p>Dikembangkan oleh <span class="font-bold text-coklat-400 dark:text-white">samalonasimanjuntak</span></p>
                <p>Politeknik Negeri Medan</p>
            </div>
        </div>
        
        {{-- Navigation --}}
        <div class="flex flex-col gap-2 text-sm font-medium text-coklat-300 dark:text-slate-300">
            <a href="#about" class="hover:text-lilac-500 transition-colors">Tentang</a>
            <a href="#features" class="hover:text-lilac-500 transition-colors">Fitur</a>
            <a href="#guide" class="hover:text-lilac-500 transition-colors">Panduan</a>
        </div>
        
        {{-- Contact --}}
        <div class="flex flex-col gap-3 text-sm font-medium text-coklat-300 dark:text-slate-300">
            <p class="text-xs uppercase tracking-widest font-bold text-coklat-200 dark:text-slate-400">Hubungi Developer</p>
            <a href="mailto:samalonasimanjuntak2697@gmail.com" class="flex items-center gap-2 hover:text-lilac-500 transition-colors">
                <svg class="w-5 h-5 text-lilac-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                samalonasimanjuntak2697@gmail.com
            </a>
        </div>
    </div>
    
    <div class="max-w-7xl mx-auto mt-8 pt-8 border-t border-dashed text-center text-xs" style="border-color: #E5D9CD; color: #8B5E3C;">
        &copy; {{ date('Y') }} CompMap. All rights reserved.
    </div>
</footer>
@endsection

@section('scripts')
<script>
    // Wait for Chart.js to be loaded via Vite
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('heroRadarChart');
        if (ctx && window.Chart) {
            new window.Chart(ctx, {
                type: 'radar',
                data: {
                    labels: ['Analisis', 'Perancangan', 'Implementasi', 'Pengujian', 'DevOps', 'China Tech'],
                    datasets: window.compMapRadarDatasets(
                        [65.5, 62, 70.5, 56, 53, 41],
                        [80, 80, 85, 80, 80, 75]
                    )
                },
                options: window.compMapRadarOptions
            });
        }
    });
</script>
@endsection
