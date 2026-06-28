@extends('layouts.app')

@section('page-title', 'Profil Kompetensi Detail')

@section('content')
<div class="max-w-7xl mx-auto space-y-8 animate-fade-in-up">

    {{-- Header Banner --}}
    <div class="rounded-3xl p-8 relative overflow-hidden cm-gradient-primary animate-gradient-x border border-white/20 shadow-xl">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/20 rounded-full mix-blend-overlay filter blur-3xl opacity-50 animate-pulse"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
            <div class="flex-1">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/20 backdrop-blur-md mb-4 shadow-sm border border-white/30 text-white">
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse-soft"></span>
                    <span class="text-xs font-bold">Skor IK: {{ $latestAssessment->total_ik }}</span>
                </div>
                <h2 class="text-3xl font-serif font-bold text-white mb-2">Pemetaan Kompetensi Anda</h2>
                <p class="text-white/90">
                    Berdasarkan asesmen terakhir pada {{ $latestAssessment->completed_at->format('d M Y') }}.
                    Kategori Anda saat ini adalah <span class="font-bold text-white uppercase">{{ $latestAssessment->category }}</span>.
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Radar Chart Card --}}
        <div class="lg:col-span-2 card p-8 hover-scale relative overflow-hidden">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3/4 h-3/4 bg-lilac-400/5 filter blur-[100px] rounded-full animate-glow-pulse pointer-events-none"></div>
            <div class="flex items-center justify-between mb-8">
                <h3 class="font-serif text-xl font-bold text-coklat-400">Radar Kompetensi 6 Dimensi</h3>
                <span class="badge badge-lilac">Gap vs Industri</span>
            </div>
            <div class="relative" style="height: 400px; width: 100%;">
                <canvas id="competencyRadarChart"></canvas>
            </div>
            <div class="flex items-center justify-center gap-8 mt-6 pt-6 border-t border-beige-100">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full" style="background: rgba(162, 148, 205, 0.6);"></span>
                    <span class="text-xs font-semibold text-coklat-300">Skor Anda</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full" style="background: rgba(74, 44, 29, 0.15);"></span>
                    <span class="text-xs font-semibold text-coklat-300">Standar Industri</span>
                </div>
            </div>
        </div>

        {{-- Gap Analysis Summary --}}
        <div class="space-y-6">
            <div class="card p-6 hover-scale relative overflow-hidden">
                <h3 class="font-serif text-lg font-bold text-coklat-400 mb-4 border-b border-beige-100 pb-4">Analisis Gap Terbesar</h3>
                <div class="space-y-4">
                    @foreach(collect($gapData)->sortBy('gap')->take(3) as $gap)
                    <div>
                        <div class="flex justify-between text-sm font-semibold mb-2">
                            <span class="text-coklat-400">{{ $gap['name'] }}</span>
                            <span class="text-rose-500">{{ $gap['gap'] }}%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill progress-bar-fill-rose" style="width: {{ abs($gap['gap']) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-6">
                    <a href="{{ route('recommendation.index') }}" class="w-full btn btn-outline text-sm">Lihat Rekomendasi →</a>
                </div>
            </div>

            <div class="card p-6 hover-scale relative overflow-hidden mt-6">
                <h3 class="font-serif text-lg font-bold text-coklat-400 mb-4 border-b border-beige-100 pb-4">Kekuatan Terbesar</h3>
                <div class="space-y-4">
                    @foreach(collect($gapData)->sortByDesc('score')->take(2) as $strength)
                    <div>
                        <div class="flex justify-between text-sm font-semibold mb-2">
                            <span class="text-coklat-400">{{ $strength['name'] }}</span>
                            <span class="text-emerald-600">{{ $strength['score'] }}/{{ $strength['standard'] }}</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar-fill progress-bar-fill-lilac" style="width: {{ min(100, ($strength['score']/$strength['standard'])*100) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('competencyRadarChart');
        if (ctx && window.Chart) {
            new window.Chart(ctx, {
                type: 'radar',
                data: {
                    labels: {!! json_encode($radarLabels) !!},
                    datasets: window.compMapRadarDatasets(
                        {!! json_encode($radarData) !!},
                        {!! json_encode($radarStandards) !!}
                    )
                },
                options: window.compMapRadarOptions
            });
        }
    });
</script>
@endsection
