@extends('layouts.landing')

@section('title', 'Buat Password Baru — CompMap')

@section('content')
<div class="relative min-h-screen flex items-center justify-center p-4 lg:p-8 overflow-hidden bg-gradient-to-br from-[#FAF6F0] via-white to-[#F0EDF7]">
    
    {{-- Decorative Background Blobs --}}
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-[#C4B8DE] rounded-full mix-blend-multiply filter blur-[100px] opacity-40 animate-pulse"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-[#D4C4B0] rounded-full mix-blend-multiply filter blur-[100px] opacity-40 animate-pulse" style="animation-delay: 2s;"></div>

    <div class="relative z-10 w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <h1 class="font-serif font-bold text-3xl tracking-tight inline-flex items-center gap-1" style="color: #4A2C1D;">
                Buat Password Baru <span class="w-2 h-2 rounded-full mt-2" style="background-color: #A294CD;"></span>
            </h1>
            <p class="text-sm mt-2" style="color: #8B5E3C;">Silakan masukkan kata sandi baru Anda.</p>
        </div>

        {{-- Reset Password Card --}}
        <div class="glass-panel rounded-3xl p-8 hover-scale">
            
            <form method="POST" action="{{ route('password.update') }}" class="space-y-5" x-data="{ show1: false, show2: false }">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                {{-- Email --}}
                <div class="animate-fade-in-up animate-delay-1">
                    <label for="email" class="block text-sm font-semibold mb-1.5" style="color: #4A2C1D;">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                           class="input-field bg-gray-50" style="color: #8B5E3C;">
                    @error('email')
                        <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="animate-fade-in-up animate-delay-2">
                    <label for="password" class="block text-sm font-semibold mb-1.5" style="color: #4A2C1D;">Password Baru</label>
                    <div class="relative">
                        <input id="password" :type="show1 ? 'text' : 'password'" name="password" required autofocus
                               class="input-field pr-12" placeholder="••••••••">
                        <button type="button" @click="show1 = !show1" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm font-medium focus:outline-none text-[#8B5E3C] hover:text-[#4A2C1D]">
                            <svg x-show="show1" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="!show1" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="animate-fade-in-up animate-delay-3">
                    <label for="password_confirmation" class="block text-sm font-semibold mb-1.5" style="color: #4A2C1D;">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input id="password_confirmation" :type="show2 ? 'text' : 'password'" name="password_confirmation" required
                               class="input-field pr-12" placeholder="••••••••">
                        <button type="button" @click="show2 = !show2" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm font-medium focus:outline-none text-[#8B5E3C] hover:text-[#4A2C1D]">
                            <svg x-show="show2" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="!show2" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="animate-fade-in-up animate-delay-4">
                    <button type="submit" class="w-full btn btn-primary hover-scale rounded-xl py-3 mt-4 text-base font-bold shadow-md shadow-[#4A2C1D]/20">
                        Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
