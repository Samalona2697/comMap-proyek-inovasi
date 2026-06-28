@extends('layouts.app')

@section('title', 'Hasil Asesmen — CompMap')
@section('page-title', 'Hasil Asesmen')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════════════════════════════════════
         RESULT HEADER
         ═══════════════════════════════════════════════ --}}
    <div class="rounded-3xl p-6 lg:p-8 text-center animate-fade-in-up" style="background: linear-gradient(135deg, #9D8EC4 0%, #A294CD 50%, #B8ABD8 100%);">
        <div class="w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center bg-white/20 backdrop-blur-sm">
            <span class="text-3xl font-bold font-serif text-white">{{ $assessment->total_ik }}</span>
        </div>
        <h2 class="text-2xl font-serif font-bold text-white mb-1">Indeks Kompetensi Anda</h2>
        <span class="inline-flex items-center px-4 py-1 rounded-full text-sm font-bold bg-white/20 text-white">
            {{ ucfirst($assessment->category) }}
        </span>
        <p class="text-white/80 text-sm mt-3 max-w-md mx-auto">
            Asesmen selesai pada {{ $assessment->completed_at->format('d M Y, H:i') }}.
            Dimensi terkuat: <strong>{{ $assessment->strongest_dimension }}</strong>.
            Dimensi terlemah: <strong>{{ $assessment->weakest_dimension }}</strong>.
        </p>
    </div>

    {{-- ═══════════════════════════════════════════════
         RADAR CHART & GAP ANALYSIS
         ═══════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Radar Chart --}}
        <div class="card p-6 animate-fade-in-up animate-delay-1">
            <h3 class="font-serif text-lg font-bold mb-4" style="color: #4A2C1D;">Profil Kompetensi</h3>
            <div style="height: 300px;">
                <canvas id="resultRadarChart"></canvas>
            </div>
        </div>

        {{-- Gap Analysis --}}
        <div class="card p-6 animate-fade-in-up animate-delay-2">
            <h3 class="font-serif text-lg font-bold mb-6" style="color: #4A2C1D;">Gap Analysis</h3>
            <div class="space-y-5">
                @foreach($gapData as $gap)
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-sm font-semibold" style="color: #4A2C1D;">{{ $gap['name'] }}</span>
                        <span class="text-xs font-bold {{ $gap['gap'] < 0 ? '' : '' }}" style="color: {{ $gap['gap'] < 0 ? '#E05A78' : '#065F46' }};">
                            {{ $gap['gap'] > 0 ? '+' : '' }}{{ $gap['gap'] }}%
                        </span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-bar-fill {{ $gap['gap'] < -30 ? 'progress-bar-fill-rose' : 'progress-bar-fill-lilac' }}"
                             style="width: {{ min(100, max(5, $gap['score'])) }}%;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         RECOMMENDATIONS
         ═══════════════════════════════════════════════ --}}
    @if($recommendations->count() > 0)
    <div class="animate-fade-in-up animate-delay-3">
        <h3 class="font-serif text-xl font-bold mb-4" style="color: #4A2C1D;">Rekomendasi Pengembangan</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($recommendations as $rec)
            <div class="card p-5" style="background: #F0EDF7;">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0" style="background: rgba(162, 148, 205, 0.3);">
                        <svg class="w-5 h-5" style="color: #6B5B95;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-sm mb-1" style="color: #4A2C1D;">{{ $rec->title }}</h4>
                        <p class="text-xs leading-relaxed" style="color: #6B3D22;">{{ $rec->description }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Action Buttons --}}
    <div class="flex items-center justify-center gap-4 pt-4 animate-fade-in-up animate-delay-4">
        <a href="{{ route('dashboard') }}" class="btn btn-primary rounded-xl">Lihat Dashboard</a>
        <a href="{{ route('history.index') }}" class="btn btn-outline rounded-xl">Riwayat Asesmen</a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('resultRadarChart');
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
@endsection
