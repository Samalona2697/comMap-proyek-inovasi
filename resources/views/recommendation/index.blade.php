@extends('layouts.app')

@section('page-title', 'Rekomendasi Pembelajaran')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-fade-in-up">

    {{-- Header Banner --}}
    <div class="rounded-3xl p-8 relative overflow-hidden cm-gradient-primary animate-gradient-x border border-white/20 shadow-xl">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/20 rounded-full mix-blend-overlay filter blur-3xl opacity-50 animate-pulse"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
            <div class="p-4 bg-white/20 backdrop-blur-md rounded-2xl text-white shadow-inner animate-float-soft border border-white/30 flex-shrink-0">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-2xl lg:text-3xl font-serif font-bold text-white mb-2">Jalur Pengembangan Personal</h2>
                <p class="text-sm text-white/90 leading-relaxed max-w-2xl">
                    Rekomendasi ini dihasilkan secara spesifik untuk Anda berdasarkan hasil <strong>Gap Analysis</strong> dari asesmen terakhir.
                    Fokuslah pada kelemahan terbesar Anda untuk meningkatkan Indeks Kompetensi secara signifikan.
                </p>
            </div>
        </div>
    </div>

    {{-- Recommendations List --}}
    <div class="space-y-4">
        @forelse($recommendations as $index => $rec)
        <div class="glass-panel rounded-2xl p-6 flex flex-col sm:flex-row items-start sm:items-center gap-6 hover-scale animate-fade-in-up border border-white/40 shadow-sm relative overflow-hidden group" style="animation-delay: {{ $index * 0.1 }}s">
            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-rose-400 to-lilac-500 opacity-75 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            {{-- Number Badge --}}
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-lilac-100 to-beige-100 flex items-center justify-center text-lilac-500 font-bold text-2xl flex-shrink-0 shadow-inner group-hover:scale-110 transition-transform duration-300 border border-white/60">
                {{ $index + 1 }}
            </div>
            
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 mb-2">
                    <h3 class="font-bold font-serif text-xl text-coklat-400 group-hover:text-lilac-500 transition-colors duration-300">{{ $rec->title }}</h3>
                    <span class="badge badge-rose text-[10px] animate-pulse-soft shadow-sm">Prioritas Tinggi</span>
                </div>
                <p class="text-sm text-coklat-300 leading-relaxed">{{ $rec->description }}</p>
            </div>
            
            <div class="hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-beige-50 text-coklat-200 group-hover:bg-lilac-500 group-hover:text-white transition-colors duration-300 flex-shrink-0 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-beige-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-coklat-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="font-bold text-coklat-400">Kompetensi Anda Sangat Baik!</h3>
            <p class="text-sm text-coklat-300 mt-2">Tidak ada rekomendasi spesifik saat ini. Terus tingkatkan kemampuan Anda.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
