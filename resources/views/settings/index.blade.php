@extends('layouts.app')

@section('page-title', 'Pengaturan')

@section('content')
<div class="cm-settings-root" x-data="settingsPage()" x-init="init()">

    {{-- SVG Gradients Definition --}}
    <svg class="hidden">
        <defs>
            <linearGradient id="cm-glow-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#b87333" />
                <stop offset="50%" stop-color="#a294cd" />
                <stop offset="100%" stop-color="#d4af37" />
            </linearGradient>
        </defs>
    </svg>

    {{-- ═══════════════════════════════════════════════
         SPANDUK HEADER ATAS — Lilac to Beige Gradient
         ═══════════════════════════════════════════════ --}}
    <div class="rounded-3xl p-6 lg:p-8 animate-fade-in-up relative overflow-hidden mb-6 cm-header-banner">
        {{-- Floating decorative shapes --}}
        <div class="absolute -top-12 -right-12 w-40 h-40 bg-white/20 rounded-full settings-float"></div>
        <div class="absolute -bottom-8 -left-8 w-28 h-28 bg-white/20 rounded-full settings-float-delayed"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center cm-header-icon-wrap">
                    <svg class="w-5 h-5 cm-banner-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h1 class="text-2xl lg:text-3xl font-serif font-bold cm-banner-title">Pengaturan</h1>
            </div>
            <p class="text-sm lg:text-base max-w-xl cm-banner-desc">
                Kelola profil akun, kata sandi, dan personalisasi tampilan CompMap Anda.
            </p>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 -translate-y-4"
             class="cm-alert-success">
            <div class="flex items-center gap-3">
                <div class="cm-alert-icon-ok">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <p class="font-semibold text-sm cm-alert-text">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="cm-alert-close-btn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="cm-alert-error">
            <div class="cm-alert-icon-err">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                @foreach ($errors->all() as $error)
                    <p class="text-sm font-medium" style="color: #9F1239;">{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- ═══════════════════════════════════════════════
         MAIN LAYOUT
         ═══════════════════════════════════════════════ --}}
    <div class="flex flex-col lg:flex-row gap-6">

        {{-- ── GLASSMORPHISM SIDEBAR ── --}}
        <div class="lg:w-[24rem] flex-shrink-0">
            <div class="sticky top-24">
                <div class="cm-sidebar cm-animate-in" style="animation-delay: 0.1s;">

                    {{-- Logo --}}
                    <div class="px-5 pt-6 pb-2 flex flex-col items-center">
                        <div class="flex items-center gap-2">
                            <svg class="w-6 h-6 text-[var(--color-lilac-300)]" style="filter: drop-shadow(0 0 5px var(--color-lilac-300));" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            <span class="text-xl font-serif font-black tracking-wider cm-logo-glowing">CompMap</span>
                        </div>
                    </div>

                    <div class="cm-sidebar-divider"></div>

                    {{-- Avatar Section --}}
                    <div class="cm-sidebar-avatar m-3 p-4 rounded-xl">
                        <div class="cm-avatar-glow-ring">
                            <div class="cm-avatar-inner">
                                @if($user->avatar)
                                    <img src="{{ Storage::url($user->avatar) }}" class="w-full h-full object-cover rounded-full">
                                @else
                                    <div class="w-full h-full rounded-full flex items-center justify-center" style="background: linear-gradient(135deg, var(--color-beige-100), var(--color-lilac-100));">
                                        <span class="text-2xl font-extrabold text-[var(--color-coklat-400)]">{{ $user->initials }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <p class="text-sm font-bold mt-3 cm-sidebar-name">{{ $user->name }}</p>
                        <p class="text-[11px] mt-0.5 cm-sidebar-role">{{ $user->role ?? 'Pengguna' }}</p>
                    </div>

                    <div class="cm-sidebar-divider"></div>

                    {{-- Navigation --}}
                    <nav class="px-4 pb-5 space-y-2">
                        <button @click="activeTab = 'account'" class="cm-nav-item" :class="activeTab === 'account' ? 'cm-nav-active' : ''">
                            <div class="cm-nav-indicator" x-show="activeTab === 'account'" x-transition.scale.origin.left></div>
                            <div class="cm-nav-icon" :class="activeTab === 'account' ? 'cm-nav-icon-active' : ''">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="cm-nav-title">Profile</div>
                                <div class="cm-nav-desc">Manage personal details</div>
                            </div>
                        </button>

                        <button @click="activeTab = 'password'" class="cm-nav-item" :class="activeTab === 'password' ? 'cm-nav-active' : ''">
                            <div class="cm-nav-indicator" x-show="activeTab === 'password'" x-transition.scale.origin.left></div>
                            <div class="cm-nav-icon" :class="activeTab === 'password' ? 'cm-nav-icon-active' : ''">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="cm-nav-title">Security</div>
                                <div class="cm-nav-desc">Password & protection</div>
                            </div>
                        </button>

                        <button @click="activeTab = 'theme'" class="cm-nav-item" :class="activeTab === 'theme' ? 'cm-nav-active' : ''">
                            <div class="cm-nav-indicator" x-show="activeTab === 'theme'" x-transition.scale.origin.left></div>
                            <div class="cm-nav-icon" :class="activeTab === 'theme' ? 'cm-nav-icon-active' : ''">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="cm-nav-title">Theme</div>
                                <div class="cm-nav-desc">Theme & personalization</div>
                            </div>
                        </button>
                    </nav>
                </div>
            </div>
        </div>

        {{-- ── CONTENT ── --}}
        <div class="flex-1 min-w-0">

            {{-- TAB 1: PROFIL --}}
            <div x-show="activeTab === 'account'"
                 x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

                <div class="cm-card cm-animate-in" style="animation-delay: 0.2s;">
                    {{-- Floating deco icons with copper-lilac-gold gradients --}}
                    <svg class="w-16 h-16 cm-floating-icon" style="top: 1rem; right: 1rem;" fill="none" stroke="url(#cm-glow-grad)" stroke-width="1.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>

                    <svg class="w-16 h-16 cm-floating-icon" style="top: 10rem; left: 1rem; animation-delay: 4s;" fill="none" stroke="url(#cm-glow-grad)" stroke-width="1.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2.5 2.5 0 002.5-2.5V8a2 2 0 00-2-2h-.5a2 2 0 01-2-2v-1.065M12 21a9 9 0 100-18 9 9 0 000 18z" />
                    </svg>

                    <div class="flex items-center gap-3 mb-6">
                        <div class="cm-section-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-serif font-bold cm-card-title">Profil Publik Anda</h2>
                            <p class="text-xs mt-0.5 cm-card-desc">Personalisasi identitas Anda di platform CompMap</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('settings.profile') }}" enctype="multipart/form-data" x-data="imageViewer()">
                        @csrf

                        {{-- Avatar Upload --}}
                        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 mb-8 pb-8" style="border-bottom: 1px solid var(--color-beige-200);">
                            <label for="avatar-upload" class="relative group cursor-pointer flex-shrink-0">
                                <div class="cm-profile-frame">
                                    <div class="cm-profile-glow"></div>
                                    <div class="cm-profile-img">
                                        <template x-if="imageUrl">
                                            <img :src="imageUrl" class="w-full h-full object-cover rounded-2xl">
                                        </template>
                                        <template x-if="!imageUrl">
                                            @if($user->avatar)
                                                <img src="{{ Storage::url($user->avatar) }}" class="w-full h-full object-cover rounded-2xl">
                                            @else
                                                <div class="w-full h-full rounded-2xl flex items-center justify-center" style="background: linear-gradient(135deg, var(--color-beige-100), var(--color-lilac-100));">
                                                    <span class="text-4xl font-extrabold text-[var(--color-coklat-400)]">{{ $user->initials }}</span>
                                                </div>
                                            @endif
                                        </template>
                                        <div class="absolute inset-0 rounded-2xl bg-black/40 backdrop-blur-[2px] flex flex-col items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-all duration-300">
                                            <svg class="w-7 h-7 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span class="text-[10px] font-bold uppercase tracking-[0.15em]">Ubah Foto</span>
                                        </div>
                                    </div>
                                </div>
                                <input type="file" id="avatar-upload" name="avatar" class="hidden" accept="image/*" @change="fileChosen">
                            </label>
                            <div class="text-center sm:text-left">
                                <h3 class="font-bold text-base mb-1 cm-card-title">Ganti Foto Profil</h3>
                                <p class="text-xs leading-relaxed mb-4 cm-card-desc">Mendukung format JPG, PNG, dan GIF.<br>Ukuran maksimal 2MB.</p>
                                <div class="flex items-center justify-center sm:justify-start gap-3">
                                    <label for="avatar-upload" class="cm-btn-primary cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                        Unggah Foto
                                    </label>
                                    @if($user->avatar)
                                        <button type="button" class="cm-btn-ghost" style="color: #E05A78; border-color: rgba(224,90,120,0.3);">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Form --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
                            <div>
                                <label for="name" class="cm-label">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    NAMA LENGKAP
                                </label>
                                <div class="cm-input-wrap">
                                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required class="cm-input" placeholder="Masukkan nama lengkap">
                                    <div class="cm-input-edit"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></div>
                                </div>
                            </div>
                            <div>
                                <label for="email" class="cm-label">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    ALAMAT EMAIL
                                </label>
                                <div class="cm-input-wrap">
                                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="cm-input" placeholder="Masukkan alamat email">
                                    <div class="cm-input-edit"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></div>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label for="role" class="cm-label">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    JABATAN
                                </label>
                                <div class="cm-input-wrap">
                                    <select name="role" id="role" required class="cm-input cursor-pointer appearance-none">
                                        <option value="Mahasiswa" {{ old('role', $user->role) === 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa (Sedang Belajar)</option>
                                        <option value="Praktisi" {{ old('role', $user->role) === 'Praktisi' ? 'selected' : '' }}>Praktisi (Profesional IT)</option>
                                    </select>
                                    <div class="cm-input-edit"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg></div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="cm-btn-primary group">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span>Simpan Perubahan</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- TAB 2: KEAMANAN --}}
            <div x-show="activeTab === 'password'"
                 x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

                <div class="cm-card cm-animate-in" style="animation-delay: 0.2s;">
                    <svg class="w-14 h-14 cm-floating-icon" style="bottom: 1.5rem; right: 2rem; animation-delay: 2s;" fill="none" stroke="url(#cm-glow-grad)" stroke-width="1.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>

                    <div class="flex items-center gap-3 mb-6">
                        <div class="cm-section-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-serif font-bold cm-card-title">Keamanan & Sandi</h2>
                            <p class="text-xs mt-0.5 cm-card-desc">Lindungi akun Anda dengan kata sandi yang kuat</p>
                        </div>
                    </div>

                    {{-- Tip --}}
                    <div class="cm-tip mb-8">
                        <div class="cm-tip-icon">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[var(--color-lilac-500)]">Tips Keamanan</p>
                            <p class="text-xs leading-relaxed text-[var(--color-coklat-200)]">Gunakan minimal 8 karakter dengan kombinasi huruf besar, kecil, angka, dan simbol.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('settings.password') }}" class="max-w-xl" x-data="{ show1: false, show2: false, show3: false }">
                        @csrf
                        <div class="space-y-5 mb-8">
                            <div>
                                <label for="current_password" class="cm-label"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg> KATA SANDI SAAT INI</label>
                                <div class="cm-input-wrap">
                                    <input :type="show1 ? 'text' : 'password'" name="current_password" id="current_password" required class="cm-input pr-10" placeholder="Masukkan kata sandi saat ini">
                                    <button type="button" @click="show1 = !show1" class="cm-input-edit cm-input-edit-btn">
                                        <svg x-show="!show1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                        <svg x-show="show1" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label for="password" class="cm-label"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg> KATA SANDI BARU</label>
                                <div class="cm-input-wrap">
                                    <input :type="show2 ? 'text' : 'password'" name="password" id="password" required class="cm-input pr-10" placeholder="Masukkan kata sandi baru">
                                    <button type="button" @click="show2 = !show2" class="cm-input-edit cm-input-edit-btn">
                                        <svg x-show="!show2" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                        <svg x-show="show2" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label for="password_confirmation" class="cm-label"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg> KONFIRMASI KATA SANDI</label>
                                <div class="cm-input-wrap">
                                    <input :type="show3 ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required class="cm-input pr-10" placeholder="Ulangi kata sandi baru">
                                    <button type="button" @click="show3 = !show3" class="cm-input-edit cm-input-edit-btn">
                                        <svg x-show="!show3" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.978 9.978 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                        <svg x-show="show3" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="cm-btn-primary group">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span>Perbarui Keamanan</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- TAB 3: TAMPILAN --}}
            <div x-show="activeTab === 'theme'"
                 x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

                <div class="cm-card cm-animate-in" style="animation-delay: 0.2s;">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="cm-section-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-serif font-bold cm-card-title">Tema & Penampilan</h2>
                            <p class="text-xs mt-0.5 cm-card-desc">Pilih mode favorit Anda</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-2xl" x-data="{ currentTheme: localStorage.getItem('color-theme') || 'system' }">
                        <button @click="document.documentElement.classList.remove('dark'); localStorage.setItem('color-theme', 'light'); currentTheme = 'light'" class="cm-theme-card" :class="currentTheme === 'light' ? 'cm-theme-active' : ''">
                            <div class="cm-theme-preview" style="background: linear-gradient(135deg, #FAF6F0, #F0EDF7);">
                                <div class="absolute top-2.5 left-2.5 w-12 h-1.5 rounded-full" style="background: var(--color-beige-300);"></div>
                                <div class="absolute top-5.5 left-2.5 w-8 h-1.5 rounded-full" style="background: var(--color-lilac-200);"></div>
                                <div class="absolute bottom-2.5 right-2.5 w-6 h-6 rounded-lg" style="background: white; box-shadow: 0 2px 6px rgba(0,0,0,0.06); border: 1px solid rgba(0,0,0,0.05);"></div>
                                <div class="absolute bottom-2.5 left-2.5 w-10 h-2 rounded-full" style="background: var(--color-lilac-300);"></div>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="cm-theme-icon" :style="currentTheme === 'light' ? 'background: var(--color-lilac-100); color: var(--color-lilac-500); border-color: var(--color-lilac-200);' : ''">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                </div>
                                <span class="text-sm font-semibold cm-theme-label">Terang</span>
                            </div>
                        </button>
                        <button @click="document.documentElement.classList.add('dark'); localStorage.setItem('color-theme', 'dark'); currentTheme = 'dark'" class="cm-theme-card" :class="currentTheme === 'dark' ? 'cm-theme-active' : ''">
                            <div class="cm-theme-preview" style="background: linear-gradient(135deg, #1e293b, #0f172a);">
                                <div class="absolute top-2.5 left-2.5 w-12 h-1.5 rounded-full" style="background: #334155;"></div>
                                <div class="absolute top-5.5 left-2.5 w-8 h-1.5 rounded-full" style="background: #475569;"></div>
                                <div class="absolute bottom-2.5 right-2.5 w-6 h-6 rounded-lg" style="background: #1e293b; box-shadow: 0 2px 6px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.05);"></div>
                                <div class="absolute bottom-2.5 left-2.5 w-10 h-2 rounded-full" style="background: #6366f1;"></div>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="cm-theme-icon" :style="currentTheme === 'dark' ? 'background: var(--color-lilac-100); color: var(--color-lilac-500); border-color: var(--color-lilac-200);' : ''">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                                </div>
                                <span class="text-sm font-semibold cm-theme-label">Gelap</span>
                            </div>
                        </button>
                        <button @click="localStorage.removeItem('color-theme'); currentTheme = 'system'; if(window.matchMedia('(prefers-color-scheme: dark)').matches){document.documentElement.classList.add('dark');}else{document.documentElement.classList.remove('dark');}" class="cm-theme-card" :class="currentTheme === 'system' ? 'cm-theme-active' : ''">
                            <div class="cm-theme-preview" style="background: linear-gradient(135deg, #FAF6F0 50%, #0f172a 50%);">
                                <div class="absolute top-2.5 left-2.5 w-8 h-1.5 rounded-full" style="background: var(--color-beige-300);"></div>
                                <div class="absolute top-2.5 right-2.5 w-8 h-1.5 rounded-full" style="background: #475569;"></div>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="cm-theme-icon" :style="currentTheme === 'system' ? 'background: var(--color-lilac-100); color: var(--color-lilac-500); border-color: var(--color-lilac-200);' : ''">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <span class="text-sm font-semibold cm-theme-label">Sistem</span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .cm-settings-root { position: relative; min-height: 80vh; padding-bottom: 4rem; z-index: 1; }

    /* ── Spanduk Header Atas (Lilac to Beige) ── */
    .cm-header-banner {
        background: linear-gradient(135deg, var(--color-lilac-100) 0%, var(--color-beige-50) 100%) !important;
        border: 1px solid rgba(255, 255, 255, 0.45) !important;
        box-shadow: 0 4px 20px rgba(162, 148, 205, 0.08) !important;
    }
    .dark .cm-header-banner {
        background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3) !important;
    }
    .cm-header-icon-wrap {
        background: rgba(255, 255, 255, 0.45) !important;
        border: 1px solid rgba(255, 255, 255, 0.6) !important;
        box-shadow: 0 0 10px rgba(162, 148, 205, 0.2) !important;
    }
    .dark .cm-header-icon-wrap {
        background: rgba(255, 255, 255, 0.05) !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        box-shadow: none !important;
    }
    .cm-banner-title {
        color: var(--color-coklat-400) !important;
    }
    .dark .cm-banner-title {
        color: #ffffff !important;
    }
    .cm-banner-desc {
        color: var(--color-coklat-300) !important;
    }
    .dark .cm-banner-desc {
        color: rgba(255, 255, 255, 0.6) !important;
    }
    .cm-banner-icon {
        color: var(--color-coklat-400) !important;
    }
    .dark .cm-banner-icon {
        color: #c4b5fd !important;
    }

    /* ── Glassmorphism Sidebar (Beige to Lilac Gradient) ── */
    .cm-sidebar {
        background: linear-gradient(135deg, var(--color-beige-50) 0%, var(--color-lilac-100) 100%) !important;
        backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
        border: 1.5px solid rgba(255, 255, 255, 0.6) !important;
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(162, 148, 205, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.8);
    }
    .dark .cm-sidebar {
        background: rgba(15, 23, 42, 0.75) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4) !important;
    }
    
    /* Logo glowing */
    .cm-logo-glowing {
        color: var(--color-coklat-400) !important;
        text-shadow: 0 0 8px rgba(162, 148, 205, 0.8), 0 0 15px rgba(162, 148, 205, 0.5) !important;
    }
    .dark .cm-logo-glowing {
        color: #ffffff !important;
        text-shadow: 0 0 8px rgba(139, 92, 246, 0.6) !important;
    }

    /* Avatar within sidebar with Lilac-Gold gradient ring */
    .cm-sidebar-avatar {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        background: rgba(255, 255, 255, 0.45) !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.6) !important;
        box-shadow: 0 4px 15px rgba(162, 148, 205, 0.05);
        border-radius: 1rem;
    }
    .dark .cm-sidebar-avatar {
        background: rgba(255, 255, 255, 0.03) !important;
        border-color: rgba(255, 255, 255, 0.06) !important;
        box-shadow: none !important;
    }
    .cm-avatar-glow-ring {
        padding: 3px; border-radius: 50%;
        background: conic-gradient(from 0deg, var(--color-lilac-300), #d4af37, var(--color-lilac-400), #d4af37);
        animation: ringRotate 6s linear infinite;
        box-shadow: 0 0 12px rgba(162, 148, 205, 0.4);
    }
    .dark .cm-avatar-glow-ring {
        background: conic-gradient(from 0deg, #7c3aed, #d4af37, #6d28d9, #d4af37) !important;
    }
    .cm-avatar-inner { width: 64px; height: 64px; border-radius: 50%; overflow: hidden; background: white; padding: 2px; }
    .cm-avatar-inner img { width: 100% !important; height: 100% !important; object-fit: cover !important; border-radius: 50% !important; }
    .cm-avatar-inner > div { border-radius: 50%; }
    .dark .cm-avatar-inner { background: #0f172a !important; }

    .cm-sidebar-divider { height: 1px; margin: 0.5rem 1rem; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent) !important; }
    .dark .cm-sidebar-divider { background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent) !important; }

    .cm-sidebar-name {
        color: var(--color-coklat-400) !important;
    }
    .dark .cm-sidebar-name {
        color: #ffffff !important;
    }
    .cm-sidebar-role {
        color: var(--color-coklat-300) !important;
    }
    .dark .cm-sidebar-role {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    /* Sidebar navigation items — frosted light glass buttons */
    .cm-nav-item {
        display: flex; align-items: center; gap: 0.875rem; padding: 0.875rem 1rem;
        border-radius: 0.875rem; transition: all 0.3s cubic-bezier(0.34,1.56,0.64,1);
        position: relative; overflow: hidden; cursor: pointer; width: 100%; text-align: left;
        background: rgba(255, 255, 255, 0.35) !important;
        backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.5) !important;
        box-shadow: 0 2px 5px rgba(162, 148, 205, 0.03);
    }
    .dark .cm-nav-item {
        background: rgba(255, 255, 255, 0.04) !important;
        border-color: rgba(255, 255, 255, 0.06) !important;
        box-shadow: none !important;
    }
    .cm-nav-item:hover {
        background: rgba(255, 255, 255, 0.55) !important;
        transform: translateX(4px);
    }
    .dark .cm-nav-item:hover {
        background: rgba(255, 255, 255, 0.09) !important;
    }
    .cm-nav-active {
        background: rgba(255, 255, 255, 0.9) !important;
        border-color: var(--color-lilac-300) !important;
        box-shadow: 0 4px 15px rgba(162, 148, 205, 0.15) !important;
        transform: translateX(0) !important;
    }
    .dark .cm-nav-active {
        background: rgba(255, 255, 255, 0.15) !important;
        border-color: rgba(139, 92, 246, 0.4) !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3) !important;
    }

    .cm-nav-indicator { position: absolute; left: 0; top: 18%; bottom: 18%; width: 3.5px; border-radius: 0 3px 3px 0; background: linear-gradient(180deg, var(--color-lilac-300), var(--color-lilac-500)) !important; box-shadow: 0 0 8px rgba(162,148,205,0.6); }
    .dark .cm-nav-indicator { background: linear-gradient(180deg, #a78bfa, #7c3aed) !important; box-shadow: 0 0 8px rgba(139,92,246,0.6) !important; }

    /* Nav icons — glowing lilac */
    .cm-nav-icon {
        width: 2.5rem; height: 2.5rem; border-radius: 0.75rem;
        display: flex; align-items: center; justify-content: center;
        background: rgba(255, 255, 255, 0.6) !important;
        color: var(--color-lilac-500) !important;
        transition: all 0.3s ease; flex-shrink: 0;
        border: 1px solid rgba(255, 255, 255, 0.8) !important;
        box-shadow: 0 2px 8px rgba(162, 148, 205, 0.1);
    }
    .dark .cm-nav-icon {
        background: rgba(255, 255, 255, 0.05) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #c4b5fd !important;
        box-shadow: none !important;
    }
    .cm-nav-item:hover .cm-nav-icon { transform: scale(1.05); }
    .cm-nav-icon-active {
        background: linear-gradient(135deg, var(--color-lilac-300), var(--color-lilac-400)) !important;
        color: white !important; border-color: var(--color-lilac-400) !important;
        box-shadow: 0 0 15px rgba(162, 148, 205, 0.8) !important;
    }
    .dark .cm-nav-icon-active {
        background: linear-gradient(135deg, #7c3aed, #6d28d9) !important;
        color: white !important;
        border-color: #7c3aed !important;
        box-shadow: 0 0 15px rgba(124, 58, 237, 0.6) !important;
    }

    .cm-nav-title { font-weight: 700; font-size: 0.8125rem; color: var(--color-coklat-400) !important; line-height: 1.3; }
    .dark .cm-nav-title { color: #ffffff !important; }
    .cm-nav-desc { font-size: 0.6875rem; color: var(--color-coklat-300) !important; line-height: 1.3; }
    .dark .cm-nav-desc { color: rgba(255, 255, 255, 0.4) !important; }
    .cm-nav-active .cm-nav-title { color: var(--color-coklat-500) !important; }

    /* ── Glass Content Card (Lilac to White Gradient) ── */
    .cm-card {
        background: linear-gradient(135deg, rgba(240, 237, 247, 0.45) 0%, rgba(255, 255, 255, 0.45) 100%) !important;
        backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(255, 255, 255, 0.5) !important;
        border-radius: 1.5rem; padding: 2rem; position: relative; overflow: hidden;
        box-shadow: 0 8px 40px rgba(74, 44, 29, 0.05), inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }
    .dark .cm-card {
        background: rgba(15, 23, 42, 0.65) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 8px 40px rgba(0, 0, 0, 0.3) !important;
    }
    .cm-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px; background: linear-gradient(90deg, transparent, var(--color-lilac-200), transparent) !important; opacity: 0.5; }
    .dark .cm-card::before { background: linear-gradient(90deg, transparent, rgba(167, 139, 250, 0.2), transparent) !important; }

    .cm-card-title {
        color: var(--color-coklat-400) !important;
    }
    .dark .cm-card-title {
        color: #ffffff !important;
    }
    .cm-card-desc {
        color: var(--color-coklat-200) !important;
    }
    .dark .cm-card-desc {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    .cm-section-icon {
        width: 2.25rem; height: 2.25rem; border-radius: 0.625rem;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, var(--color-lilac-50), var(--color-lilac-100)) !important;
        color: var(--color-lilac-500) !important; border: 1px solid var(--color-lilac-100) !important; flex-shrink: 0;
    }
    .dark .cm-section-icon {
        background: rgba(139, 92, 246, 0.15) !important;
        color: #c4b5fd !important;
        border-color: rgba(139, 92, 246, 0.3) !important;
    }

    /* Profile Avatar Frame with Lilac glow */
    .cm-profile-frame { width: 9rem; height: 9rem; position: relative; }
    .cm-profile-glow { position: absolute; inset: -4px; border-radius: 1.125rem; background: conic-gradient(from 45deg, var(--color-lilac-200), var(--color-beige-300), var(--color-lilac-300), var(--color-beige-200)); opacity: 0.5; filter: blur(8px); animation: profileGlow 5s ease-in-out infinite; }
    .dark .cm-profile-glow { background: conic-gradient(from 45deg, #7c3aed, #d4af37, #6d28d9, #d4af37) !important; }
    .cm-profile-img { position: relative; z-index: 1; width: 100%; height: 100%; border-radius: 1rem; overflow: hidden; border: 2.5px solid var(--color-lilac-200) !important; box-shadow: 0 0 15px rgba(162, 148, 205, 0.35); }
    .dark .cm-profile-img { border-color: rgba(167, 139, 250, 0.4) !important; box-shadow: 0 0 15px rgba(139, 92, 246, 0.3) !important; }
    .cm-profile-img img { width: 100% !important; height: 100% !important; object-fit: cover !important; border-radius: 1rem !important; }
    @keyframes profileGlow { 0%,100% { opacity: 0.3; } 50% { opacity: 0.6; } }

    /* Floating Deco Icons — Copper-Lilac-Gold gradient glow */
    .cm-floating-icon {
        position: absolute;
        pointer-events: none;
        z-index: 0;
        animation: decoFloat 8s ease-in-out infinite;
        filter: drop-shadow(0 0 8px rgba(162, 148, 205, 0.4));
    }
    @keyframes decoFloat { 0%,100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-12px) rotate(12deg); } }

    /* ── Input Fields — Beige background with Lilac glow ── */
    .cm-label { display: inline-flex; align-items: center; gap: 0.375rem; font-size: 0.6875rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-coklat-400) !important; margin-bottom: 0.5rem; }
    .dark .cm-label { color: rgba(255, 255, 255, 0.6) !important; }
    .cm-input-wrap { position: relative; }
    .cm-input {
        width: 100%; padding: 0.75rem 1rem; border-radius: 0.75rem;
        border: 1.5px solid var(--color-beige-300) !important; background: var(--color-beige-50) !important;
        color: var(--color-coklat-400) !important; font-size: 0.875rem; transition: all 0.3s ease; outline: none;
    }
    .dark .cm-input {
        background: rgba(255, 255, 255, 0.03) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
    }
    .cm-input::placeholder { color: var(--color-coklat-100) !important; }
    .dark .cm-input::placeholder { color: rgba(255, 255, 255, 0.3) !important; }
    .cm-input:focus {
        border-color: var(--color-lilac-300) !important;
        background: var(--color-beige-50) !important;
        box-shadow: 0 0 12px rgba(162, 148, 205, 0.4) !important;
    }
    .dark .cm-input:focus {
        border-color: rgba(139, 92, 246, 0.5) !important;
        box-shadow: 0 0 12px rgba(139, 92, 246, 0.3) !important;
        background: rgba(255, 255, 255, 0.05) !important;
    }
    .cm-input option { background: var(--color-beige-50) !important; color: var(--color-coklat-400) !important; }
    .dark .cm-input option { background: #1e293b !important; color: #ffffff !important; }

    .cm-input-edit { position: absolute; right: 0; top: 0; bottom: 0; width: 2.5rem; display: flex; align-items: center; justify-content: center; color: var(--color-coklat-100) !important; pointer-events: none; }
    .dark .cm-input-edit { color: rgba(255, 255, 255, 0.3) !important; }
    .cm-input-edit-btn { pointer-events: auto; cursor: pointer; transition: color 0.2s; }
    .cm-input-edit-btn:hover { color: var(--color-lilac-400) !important; }
    .dark .cm-input-edit-btn:hover { color: #a78bfa !important; }

    /* ── Buttons — Copper & Lilac themed gradients ── */
    .cm-btn-primary {
        display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem;
        border-radius: 0.75rem; font-size: 0.8125rem; font-weight: 600; color: white !important;
        background: linear-gradient(135deg, var(--color-lilac-400) 0%, #b87333 100%) !important;
        border: 1px solid rgba(184, 115, 51, 0.4) !important; transition: all 0.3s ease; cursor: pointer;
        box-shadow: 0 4px 15px rgba(184, 115, 51, 0.25) !important;
    }
    .dark .cm-btn-primary {
        background: linear-gradient(135deg, #7c3aed, #6d28d9) !important;
        border-color: rgba(167, 139, 250, 0.3) !important;
        box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3) !important;
    }
    .cm-btn-primary:hover {
        background: linear-gradient(135deg, var(--color-lilac-300) 0%, #c87a53 100%) !important;
        box-shadow: 0 6px 20px rgba(184, 115, 51, 0.35) !important;
        transform: translateY(-1px);
    }
    .dark .cm-btn-primary:hover {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed) !important;
        box-shadow: 0 6px 20px rgba(124, 58, 237, 0.4) !important;
    }
    .cm-btn-primary:active { transform: translateY(0) scale(0.98); }

    .cm-btn-ghost {
        display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem;
        border-radius: 0.75rem; font-size: 0.8125rem; font-weight: 600;
        background: transparent !important; border: 1.5px solid var(--color-beige-300) !important; color: var(--color-coklat-200) !important;
        transition: all 0.2s ease; cursor: pointer;
    }
    .dark .cm-btn-ghost {
        border-color: rgba(255, 255, 255, 0.15) !important;
        color: rgba(255, 255, 255, 0.6) !important;
    }
    .cm-btn-ghost:hover { background: var(--color-beige-50) !important; }
    .dark .cm-btn-ghost:hover { background: rgba(255, 255, 255, 0.05) !important; }

    /* ── Alerts ── */
    .cm-alert-success { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 0.875rem 1.25rem; border-radius: 0.875rem; background: rgba(209,250,229,0.5) !important; border: 1px solid rgba(110,231,183,0.3) !important; backdrop-filter: blur(12px); margin-bottom: 1.5rem; }
    .dark .cm-alert-success { background: rgba(16, 185, 129, 0.1) !important; border-color: rgba(16, 185, 129, 0.2) !important; }
    
    .cm-alert-error { display: flex; align-items: flex-start; gap: 0.75rem; padding: 0.875rem 1.25rem; border-radius: 0.875rem; background: rgba(255,228,232,0.5) !important; border: 1px solid rgba(249,168,184,0.3) !important; backdrop-filter: blur(12px); margin-bottom: 1.5rem; }
    .dark .cm-alert-error { background: rgba(239, 68, 68, 0.1) !important; border-color: rgba(239, 68, 68, 0.2) !important; }
    
    .cm-alert-icon-ok { width: 1.75rem; height: 1.75rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: rgba(16,185,129,0.15) !important; color: #059669 !important; flex-shrink: 0; }
    .cm-alert-icon-err { width: 1.75rem; height: 1.75rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: rgba(224,90,120,0.15) !important; color: #E05A78 !important; flex-shrink: 0; }
    
    .cm-alert-text { color: var(--color-coklat-400) !important; }
    .dark .cm-alert-text { color: #10b981 !important; }
    .cm-alert-close-btn { color: var(--color-coklat-100) !important; }
    .dark .cm-alert-close-btn { color: rgba(255, 255, 255, 0.4) !important; }

    .cm-tip { display: flex; align-items: flex-start; gap: 0.75rem; padding: 1rem; border-radius: 0.875rem; background: var(--color-lilac-50) !important; border: 1px solid var(--color-lilac-100) !important; }
    .dark .cm-tip { background: rgba(139, 92, 246, 0.08) !important; border-color: rgba(139, 92, 246, 0.15) !important; }
    .cm-tip-icon { width: 1.75rem; height: 1.75rem; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; background: var(--color-lilac-100) !important; color: var(--color-lilac-500) !important; flex-shrink: 0; }
    .dark .cm-tip-icon { background: rgba(139, 92, 246, 0.15) !important; color: #c4b5fd !important; }

    /* ── Theme Cards ── */
    .cm-theme-card {
        padding: 1rem;
        border-radius: 1.25rem;
        border: 2px solid var(--color-beige-200) !important;
        background: rgba(255, 255, 255, 0.45) !important;
        backdrop-filter: blur(8px);
        text-align: left;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .dark .cm-theme-card {
        background: rgba(255, 255, 255, 0.03) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }
    .cm-theme-card:hover {
        border-color: var(--color-lilac-200) !important;
        transform: translateY(-2px);
        box-shadow: var(--shadow-card-hover);
    }
    .dark .cm-theme-card:hover {
        border-color: rgba(139, 92, 246, 0.3) !important;
    }
    .cm-theme-active {
        border-color: var(--color-lilac-400) !important;
        box-shadow: 0 0 0 3px rgba(162, 148, 205, 0.15), var(--shadow-card-hover) !important;
        background: rgba(255, 255, 255, 0.7) !important;
    }
    .dark .cm-theme-active {
        border-color: #8b5cf6 !important;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2) !important;
        background: rgba(255, 255, 255, 0.08) !important;
    }
    .cm-theme-preview {
        width: 100%;
        height: 6rem;
        border-radius: 0.75rem;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: inset 0 2px 8px rgba(0,0,0,0.04);
    }
    .cm-theme-icon {
        width: 1.5rem;
        height: 1.5rem;
        border-radius: 0.375rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--color-beige-100) !important;
        color: var(--color-coklat-100) !important;
        transition: all 0.2s ease;
        border: 1px solid var(--color-beige-200);
    }
    .dark .cm-theme-icon {
        background: rgba(255, 255, 255, 0.05) !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: rgba(255, 255, 255, 0.6) !important;
    }
    .cm-theme-label {
        color: var(--color-coklat-400) !important;
    }
    .dark .cm-theme-label {
        color: #ffffff !important;
    }

    @keyframes cmSlideIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .cm-animate-in { animation: cmSlideIn 0.6s ease-out both; }
</style>

<script>
    function settingsPage() {
        return {
            activeTab: 'account',
            init() {
                const hash = window.location.hash.replace('#', '');
                if (['account', 'password', 'theme'].includes(hash)) this.activeTab = hash;
            }
        }
    }
    function imageViewer() {
        return {
            imageUrl: '',
            fileChosen(event) { this.fileToDataUrl(event, src => { this.imageUrl = src; }); },
            fileToDataUrl(event, callback) {
                if (!event.target.files.length) return;
                let file = event.target.files[0], reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = e => callback(e.target.result);
            }
        }
    }
</script>
@endsection
