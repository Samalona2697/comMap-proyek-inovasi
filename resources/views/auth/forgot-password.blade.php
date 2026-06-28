@extends('layouts.landing')

@section('title', 'Lupa Password — CompMap')

@section('content')
<div class="relative min-h-screen flex items-center justify-center p-4 lg:p-8 overflow-hidden bg-gradient-to-br from-[#FAF6F0] via-white to-[#F0EDF7]">
    
    {{-- Decorative Background Blobs --}}
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-[#C4B8DE] rounded-full mix-blend-multiply filter blur-[100px] opacity-40 animate-pulse"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-[#D4C4B0] rounded-full mix-blend-multiply filter blur-[100px] opacity-40 animate-pulse" style="animation-delay: 2s;"></div>

    {{-- Back to Login Button --}}
    <a href="{{ route('login') }}" class="absolute top-6 left-6 lg:top-8 lg:left-8 flex items-center gap-2 text-sm font-semibold transition-colors hover:opacity-80" style="color: #8B5E3C;">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Login
    </a>

    <div class="relative z-10 w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <h1 class="font-serif font-bold text-3xl tracking-tight inline-flex items-center gap-1" style="color: #4A2C1D;">
                Pulihkan Akun <span class="w-2 h-2 rounded-full mt-2" style="background-color: #A294CD;"></span>
            </h1>
            <p class="text-sm mt-2" style="color: #8B5E3C;">Masukkan email Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.</p>
        </div>

        {{-- Forgot Password Card --}}
        <div class="glass-panel rounded-3xl p-8 hover-scale">
            
            @if (session('status'))
                <div class="mb-6 p-4 rounded-xl text-sm font-medium animate-fade-in-up" style="background: rgba(162, 148, 205, 0.15); color: #6B5B95;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div class="animate-fade-in-up animate-delay-1">
                    <label for="email" class="block text-sm font-semibold mb-1.5" style="color: #4A2C1D;">Email Terdaftar</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="input-field" placeholder="nama@email.com">
                    @error('email')
                        <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="animate-fade-in-up animate-delay-2">
                    <button type="submit" class="w-full btn btn-primary hover-scale rounded-xl py-3 mt-2 text-base font-bold shadow-md shadow-[#4A2C1D]/20">
                        Kirim Tautan Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
