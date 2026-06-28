@extends('layouts.app')

@section('title', 'Riwayat Asesmen — CompMap')
@section('page-title', 'Riwayat Asesmen')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════════════════════════════════════
         LINE CHART — LONGITUDINAL TREND
         ═══════════════════════════════════════════════ --}}
    <div class="card p-6 lg:p-8 animate-fade-in-up hover-scale" id="trend-chart-card">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-serif text-lg font-bold text-coklat-400">Tren Perkembangan IK</h3>
                <p class="text-xs mt-0.5 text-coklat-200">Grafik longitudinal indeks kompetensi dari waktu ke waktu</p>
            </div>
            <span class="badge badge-lilac">{{ count($trendData) }} Asesmen</span>
        </div>
        <div style="height: 280px;">
            <canvas id="trendLineChart"></canvas>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         HISTORY TABLE
         ═══════════════════════════════════════════════ --}}
    <div class="glass-panel rounded-2xl overflow-hidden animate-fade-in-up animate-delay-2 border border-white/40 shadow-xl" id="history-table-card">
        <div class="p-6 pb-0">
            <h3 class="font-serif text-lg font-bold mb-4 text-coklat-400">Data Riwayat Asesmen</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="table-compmap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>IK</th>
                        <th>Kategori</th>
                        <th>Terkuat</th>
                        <th>Terlemah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assessments as $index => $assessment)
                    <tr>
                        <td class="font-semibold text-coklat-400">{{ $index + 1 }}</td>
                        <td class="text-coklat-500">{{ $assessment->completed_at->format('d M Y') }}</td>
                        <td>
                            <span class="font-bold font-serif text-lg text-coklat-400">{{ $assessment->total_ik }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $assessment->category_badge_class }}">
                                {{ $assessment->category_label }}
                            </span>
                        </td>
                        <td class="text-sm text-coklat-500">{{ $assessment->strongest_dimension }}</td>
                        <td class="text-sm text-coklat-500">{{ $assessment->weakest_dimension }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('assessment.result', $assessment->id) }}"
                                   class="btn btn-outline btn-outline-sm">
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-coklat-200">
                            Belum ada riwayat asesmen.
                            <a href="{{ route('assessment.create') }}" class="font-semibold underline text-lilac-400 hover:text-lilac-500">Mulai asesmen pertama →</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination (static for seeded data) --}}
        @if($assessments->count() > 0)
        <div class="flex items-center justify-center gap-1 p-4 border-t border-beige-100">
            <button class="w-8 h-8 rounded-lg border border-beige-300 text-coklat-200 text-xs font-semibold flex items-center justify-center hover:bg-beige-50">
                ‹
            </button>
            <button class="w-8 h-8 rounded-lg text-xs font-bold flex items-center justify-center text-white bg-coklat-400">
                1
            </button>
            <button class="w-8 h-8 rounded-lg border border-beige-300 text-coklat-200 text-xs font-semibold flex items-center justify-center hover:bg-beige-50">
                ›
            </button>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const trendCtx = document.getElementById('trendLineChart');
        if (trendCtx && window.Chart) {
            const bgGradient = window.compMapLineGradient(trendCtx, 280);

            new window.Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: @json($trendLabels),
                    datasets: [
                        {
                            label: 'Indeks Kompetensi',
                            data: @json($trendData),
                            borderColor: '#6B5B95',
                            backgroundColor: bgGradient,
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#A294CD',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 3,
                            pointRadius: 6,
                            pointHoverRadius: 8,
                        },
                        {
                            label: 'Standar Industri',
                            data: @json(array_fill(0, count($trendData), 80)),
                            borderColor: 'rgba(74, 44, 29, 0.25)',
                            borderWidth: 2,
                            borderDash: [8, 4],
                            fill: false,
                            pointRadius: 0,
                            pointHoverRadius: 0,
                        }
                    ]
                },
                options: window.compMapLineOptions
            });
        }
    });
</script>
@endsection
