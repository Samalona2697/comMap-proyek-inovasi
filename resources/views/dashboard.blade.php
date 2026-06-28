@extends('layouts.app')

@section('title', 'Dashboard — CompMap')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════════════════════════════════════
         WELCOME BANNER
         ═══════════════════════════════════════════════ --}}
    <div class="rounded-3xl p-6 lg:p-8 animate-fade-in-up cm-gradient-primary animate-gradient-x shadow-xl border border-white/20 relative overflow-hidden" id="welcome-banner">
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl lg:text-3xl font-serif font-bold text-white mb-2">
                    Halo, {{ $user->name ?? 'Pengguna' }}! 👋
                </h2>
                <p class="text-white/85 text-sm lg:text-base leading-relaxed max-w-xl">
                    @if($hasAssessment)
                        Indeks Kompetensi saat ini adalah <strong>{{ $ik }}</strong> — Kategori <strong>{{ $categoryLabel }}</strong>.
                        Yuk lihat detail profilmu dan dapatkan rekomendasi berikutnya.
                    @else
                        Kamu belum melakukan asesmen. Mulai asesmen pertamamu untuk mengetahui profil kompetensimu.
                    @endif
                </p>
            </div>
            <a href="{{ $hasAssessment ? route('history.index') : route('assessment.create') }}"
               class="btn btn-white rounded-full flex-shrink-0" id="btn-welcome-action">
                {{ $hasAssessment ? 'Lihat Detail' : 'Mulai Asesmen' }}
            </a>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         METRIC CARDS (4 Columns)
         ═══════════════════════════════════════════════ --}}
    @if($hasAssessment)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="metric-cards">
        {{-- Card 1: IK Keseluruhan --}}
        <div class="card p-5 animate-fade-in-up animate-delay-1 hover-scale">
            <div class="text-xs font-semibold uppercase tracking-wider mb-2 text-coklat-200">IK Keseluruhan</div>
            <div class="flex items-end gap-3">
                <span class="text-3xl font-bold font-serif text-coklat-400">{{ $ik }}</span>
                <span class="badge badge-{{ $latestAssessment?->category_badge_class ?? 'lilac' }} mb-1">{{ $categoryLabel }}</span>
            </div>
        </div>

        {{-- Card 2: Asesmen Terakhir --}}
        <div class="card p-5 animate-fade-in-up animate-delay-2 hover-scale">
            <div class="text-xs font-semibold uppercase tracking-wider mb-2 text-coklat-200">Asesmen Terakhir</div>
            <div class="text-3xl font-bold font-serif text-coklat-400">{{ $lastDate }}</div>
            <div class="text-xs mt-1 text-coklat-200">{{ $totalItems ?? 85 }} item</div>
        </div>

        {{-- Card 3: Dimensi Terkuat --}}
        <div class="card p-5 animate-fade-in-up animate-delay-3 hover-scale">
            <div class="text-xs font-semibold uppercase tracking-wider mb-2 text-coklat-200">Dimensi Terkuat</div>
            <div class="text-xl font-bold font-serif text-coklat-400">{{ $strongest }}</div>
            <div class="text-xs mt-1 text-coklat-200">{{ $strongestScore ?? 0 }}/100</div>
        </div>

        {{-- Card 4: Gap Terbesar --}}
        <div class="card p-5 animate-fade-in-up animate-delay-4 hover-scale">
            <div class="text-xs font-semibold uppercase tracking-wider mb-2 text-coklat-200">Gap Terbesar</div>
            <div class="flex items-end gap-3">
                <span class="text-xl font-bold font-serif text-coklat-400">{{ $weakest }}</span>
                <span class="badge badge-rose mb-0.5">{{ $weakestGap ?? 0 }}%</span>
            </div>
        </div>
    </div>
    @endif

    {{-- ═══════════════════════════════════════════════
         RADAR CHART & GAP ANALYSIS (Side by Side)
         ═══════════════════════════════════════════════ --}}
    @if($hasAssessment)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Radar Chart Panel --}}
        <div class="card p-6 animate-fade-in-up animate-delay-3 hover-scale" id="radar-chart-card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-serif text-lg font-bold text-coklat-400">Profil Kompetensi</h3>
                <span class="badge badge-lilac">6 Dimensi</span>
            </div>
            <div style="height: 300px;">
                <canvas id="dashboardRadarChart"></canvas>
            </div>
            {{-- Legend --}}
            <div class="flex items-center justify-center gap-6 mt-4 pt-4 border-t border-beige-100">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-lilac-300"></span>
                    <span class="text-xs text-coklat-200">Skor Anda</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-beige-300"></span>
                    <span class="text-xs text-coklat-200">Standar Industri</span>
                </div>
            </div>
        </div>

        {{-- Gap Analysis Panel --}}
        <div class="card p-6 animate-fade-in-up animate-delay-4 hover-scale" id="gap-analysis-card">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-serif text-lg font-bold text-coklat-400">Gap Analysis</h3>
                <span class="text-xs text-coklat-200">vs. Standar Industri</span>
            </div>

            <div class="space-y-5">
                @foreach($gapData as $gap)
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-sm font-semibold text-coklat-400">{{ $gap['name'] }}</span>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-coklat-200">{{ $gap['score'] }}/{{ $gap['standard'] }}</span>
                            <span class="text-xs font-bold {{ $gap['gap'] < 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                                {{ $gap['gap'] > 0 ? '+' : '' }}{{ $gap['gap'] }}%
                            </span>
                        </div>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-bar-fill {{ $gap['gap'] < -30 ? 'progress-bar-fill-rose' : 'progress-bar-fill-lilac' }}"
                             style="width: {{ min(100, max(5, $gap['score'])) }}%;">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ═══════════════════════════════════════════════
         RECOMMENDATIONS
         ═══════════════════════════════════════════════ --}}
    @if($hasAssessment && isset($recommendations) && $recommendations->count() > 0)
    <div class="animate-fade-in-up animate-delay-5" id="recommendations-section">
        <h3 class="font-serif text-xl font-bold mb-4 text-coklat-400">Rekomendasi Untukmu</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($recommendations as $rec)
            <div class="glass-panel rounded-2xl p-5 hover-scale bg-lilac-50/50 cm-rec-card">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 bg-lilac-200 cm-rec-icon">
                        <svg class="w-5 h-5 text-lilac-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-sm mb-1 text-coklat-400">{{ $rec->title }}</h4>
                        <p class="text-xs leading-relaxed text-coklat-300">{{ $rec->description }}</p>
                        @if($rec->dimension)
                            <span class="inline-block mt-2 text-xs px-2 py-0.5 rounded-full badge-lilac">
                                {{ $rec->dimension->name }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Empty State --}}
    @if(!$hasAssessment)
    <div class="card p-12 text-center animate-fade-in-up" id="empty-state">
        <div class="w-20 h-20 rounded-full mx-auto mb-6 flex items-center justify-center bg-lilac-50">
            <svg class="w-10 h-10 text-lilac-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold mb-2 text-coklat-400">Belum Ada Data Asesmen</h3>
        <p class="text-sm mb-6 max-w-sm mx-auto text-coklat-200">Mulai asesmen pertama untuk melihat profil kompetensi, gap analysis, dan rekomendasi pengembangan.</p>
        <a href="{{ route('assessment.create') }}" class="btn btn-primary rounded-xl">Mulai Asesmen Sekarang</a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
@if($hasAssessment)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('dashboardRadarChart');
        if (ctx && window.Chart) {
            new window.Chart(ctx, {
                type: 'radar',
                data: {
                    labels: @json($radarLabels),
                    datasets: window.compMapRadarDatasets(
                        @json($radarData),
                        @json($radarStandards)
                    )
                },
                options: window.compMapRadarOptions
            });
        }
    });
</script>
@endif
@endsection
