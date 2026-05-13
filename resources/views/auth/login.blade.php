@extends('layouts.auth')

@section('title', 'Masuk ke SIMAS')

@section('content')
<div class="min-h-screen flex">

    {{-- Left: Branding Panel --}}
    <div class="hidden lg:flex lg:w-5/12 xl:w-4/12 bg-primary flex-col justify-between p-10 relative overflow-hidden">
        {{-- Background decorative --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-20 -left-20 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl translate-y-1/3 translate-x-1/3"></div>
        </div>

        {{-- Logo --}}
        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                <span class="material-symbols-outlined text-white text-[22px]">school</span>
            </div>
            <span class="text-white font-bold text-xl tracking-tight">SIMAS</span>
        </div>

        {{-- Center text --}}
        <div class="relative z-10">
            <h1 class="text-white font-bold text-3xl leading-tight mb-4">
                Kelola Kegiatan<br>Lebih Efisien.
            </h1>
            <p class="text-white/70 text-sm leading-relaxed max-w-xs">
                Sistem Manajemen Kegiatan dengan absensi berbasis QR Code dan validasi GPS secara real-time.
            </p>

            {{-- Feature list --}}
            <div class="mt-8 space-y-3">
                @foreach([
                    ['qr_code_scanner', 'Absensi QR Code + GPS'],
                    ['bar_chart', 'Laporan & Statistik Lengkap'],
                    ['manage_accounts', 'Manajemen Multi-Role'],
                ] as [$icon, $label])
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 bg-white/15 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-[16px]">{{ $icon }}</span>
                    </div>
                    <span class="text-white/80 text-sm">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Footer note --}}
        <div class="relative z-10">
            <p class="text-white/50 text-xs">© {{ date('Y') }} SIMAS — Sistem Manajemen Kegiatan</p>
        </div>
    </div>

    {{-- Right: Login Form --}}
    <div class="flex-1 flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-sm">

            {{-- Mobile logo --}}
            <div class="lg:hidden flex items-center gap-2 mb-8">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-[18px]">school</span>
                </div>
                <span class="font-bold text-slate-900">SIMAS</span>
            </div>

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat datang</h2>
                <p class="text-slate-500 text-sm mt-1">Masuk ke akun Anda untuk melanjutkan.</p>
            </div>

            {{-- Error --}}
            @if($errors->any())
            <div class="mb-5 flex items-start gap-2.5 px-4 py-3 bg-red-50 border border-red-200 rounded-lg">
                <span class="material-symbols-outlined text-red-500 text-[18px] mt-0.5">error</span>
                <div class="text-sm text-red-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">mail</span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               autocomplete="email"
                               required
                               class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 placeholder:text-slate-400
                                      focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all
                                      @error('email') border-red-300 bg-red-50 @enderror">
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">lock</span>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="••••••••"
                               autocomplete="current-password"
                               required
                               class="w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 placeholder:text-slate-400
                                      focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                        <button type="button"
                                onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <span class="material-symbols-outlined text-[18px]" id="eye-icon">visibility</span>
                        </button>
                    </div>
                </div>

                {{-- Remember me --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox"
                               name="remember"
                               class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary/20">
                        <span class="text-sm text-slate-600">Ingat saya</span>
                    </label>
                    <a href="#" class="text-sm text-primary hover:underline">Lupa password?</a>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-2.5 px-4 bg-primary text-white font-semibold text-sm rounded-lg
                               hover:bg-primary-dark active:scale-[0.98] transition-all duration-150
                               focus:outline-none focus:ring-2 focus:ring-primary/30">
                    Masuk ke SIMAS
                </button>
            </form>


        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
        }
    }

</script>
@endsection
