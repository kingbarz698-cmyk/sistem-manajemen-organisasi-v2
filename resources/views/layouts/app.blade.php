<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SIMAS</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3525cd',
                        'primary-dark': '#2a1ab0',
                        'primary-light': '#e2dfff',
                        'primary-container': '#4f46e5',
                        'surface': '#fcf8ff',
                        'on-surface': '#1b1b24',
                        'surface-container': '#f0ecf9',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f7f9fb; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .nav-active {
            background-color: #e2dfff;
            color: #3525cd;
            font-weight: 600;
            border-right: 3px solid #3525cd;
        }
        .nav-item {
            transition: all 0.15s ease;
        }
        .nav-item:not(.nav-active):hover {
            background-color: #f1f5f9;
            color: #1e293b;
        }
        /* Scrollbar tipis */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c7c4d8; border-radius: 99px; }
        /* Mobile sidebar overlay */
        #sidebar-overlay {
            transition: opacity 0.2s ease;
        }
        #sidebar {
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
    @stack('styles')
</head>
<body class="h-full text-on-surface antialiased">

<!-- ── Mobile Overlay ──────────────────────────────────── -->
<div id="sidebar-overlay"
     class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"
     onclick="closeSidebar()"></div>

<!-- ── Sidebar ─────────────────────────────────────────── -->
<aside id="sidebar"
       class="fixed top-0 left-0 h-screen w-64 bg-white border-r border-slate-200 z-40 flex flex-col
              -translate-x-full lg:translate-x-0">

    <!-- Logo -->
    <div class="px-5 py-5 flex items-center gap-3 border-b border-slate-100">
        <div class="w-9 h-9 rounded-lg bg-primary flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined text-white text-[20px]">school</span>
        </div>
        <div>
            <h1 class="text-[15px] font-bold text-slate-900 tracking-tight leading-none">SIMAS</h1>
            <p class="text-[10px] text-slate-400 mt-0.5 uppercase tracking-widest">Manajemen Kegiatan</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 py-4 px-3 space-y-0.5 overflow-y-auto">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-600 {{ request()->routeIs('dashboard') ? 'nav-active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">dashboard</span>
            <span>Dashboard</span>
        </a>

        <!-- Kegiatan -->
        <a href="{{ route('kegiatan.index') }}"
           class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-600 {{ request()->routeIs('kegiatan.*') ? 'nav-active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">event</span>
            <span>Kegiatan</span>
        </a>

        <!-- Absensi Scan -->
        <a href="{{ route('absensi.scan') }}"
           class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-600 {{ request()->routeIs('absensi.scan*') ? 'nav-active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
            <span>Scan Absensi</span>
        </a>

        <!-- Riwayat Absensi -->
        <a href="{{ route('absensi.riwayat') }}"
           class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-600 {{ request()->routeIs('absensi.riwayat') ? 'nav-active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">history</span>
            <span>Riwayat Absensi</span>
        </a>

        @hasrole('admin', 'pengurus', 'anggota')
        <!-- Tugas -->
        <a href="{{ route('tugas.index') }}"
           class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-600 {{ request()->routeIs('tugas.*') ? 'nav-active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">assignment</span>
            <span>Tugas</span>
        </a>
        @endhasrole

        @hasrole('admin', 'pengurus')
        <!-- Laporan -->
        <a href="{{ route('laporan.index') }}"
           class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-600 {{ request()->routeIs('laporan.*') ? 'nav-active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">assessment</span>
            <span>Laporan</span>
        </a>
        @endhasrole

        @hasrole('admin')
        <!-- Divider -->
        <div class="pt-3 pb-1">
            <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-slate-400">Administrator</p>
        </div>
        <!-- Manajemen User -->
        <a href="{{ route('admin.users.index') }}"
           class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-600 {{ request()->routeIs('admin.users.*') ? 'nav-active' : '' }}">
            <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
            <span>Manajemen User</span>
        </a>
        @endhasrole
    </nav>

    <!-- User Info & Logout -->
    <div class="flex-shrink-0 p-3 border-t border-slate-100 bg-white">
        <div class="flex items-center gap-3 px-2 py-2 rounded-lg mb-2 bg-slate-50">
            <img src="{{ auth()->user()->avatar_url }}"
                 alt="{{ auth()->user()->name }}"
                 class="w-8 h-8 rounded-full object-cover border border-slate-200">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-slate-900 truncate leading-tight">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-400 truncate">{{ auth()->user()->role_label }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="nav-item w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-slate-700 bg-slate-50 hover:text-red-600 hover:bg-red-100 transition-colors">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<!-- ── Main Content ─────────────────────────────────────── -->
<div class="lg:ml-64 min-h-screen flex flex-col">

    <!-- Top Bar -->
    <header class="sticky top-0 z-20 flex items-center justify-between px-4 lg:px-6 h-14 bg-white/90 backdrop-blur-md border-b border-slate-200">
        <!-- Mobile hamburger -->
        <button onclick="openSidebar()" class="lg:hidden p-1.5 rounded-md text-slate-500 hover:bg-slate-100">
            <span class="material-symbols-outlined text-[22px]">menu</span>
        </button>

        <!-- Breadcrumb -->
        <div class="hidden lg:flex items-center gap-1.5 text-sm text-slate-500">
            <span class="text-slate-400">SIMAS</span>
            <span class="text-slate-300">/</span>
            <span class="text-slate-700 font-medium">@yield('breadcrumb', 'Dashboard')</span>
        </div>

        <!-- Right: notif + avatar -->
        <div class="flex items-center gap-3 ml-auto">
            @auth
            @php
                $unreadNotifications = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
            @endphp
            <a href="{{ route('notifications.index') }}"
               class="relative p-1.5 text-slate-500 hover:text-primary hover:bg-primary-light rounded-md transition-colors">
                <span class="material-symbols-outlined text-[20px]">notifications</span>
                @if($unreadNotifications > 0)
                <span class="absolute top-0 right-0 inline-flex h-3 min-w-3 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] text-white">{{ $unreadNotifications }}</span>
                @else
                <span class="absolute top-1 right-1 w-1.5 h-1.5 bg-red-500 rounded-full opacity-0"></span>
                @endif
            </a>
            @endauth
            <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                @csrf
                <button type="submit" class="ml-1 p-2 rounded-md text-slate-600 hover:text-red-600 hover:bg-red-50 transition-colors" aria-label="Keluar">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                </button>
            </form>
            <div class="flex items-center gap-2 pl-3 border-l border-slate-200">
                <img src="{{ auth()->user()->avatar_url }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-7 h-7 rounded-full object-cover border border-slate-200">
                <div class="hidden sm:block">
                    <p class="text-xs font-semibold text-slate-900 leading-none">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">{{ auth()->user()->role_label }}</p>
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
    <div id="flash-success"
         class="mx-4 lg:mx-6 mt-4 flex items-center gap-3 px-4 py-3 bg-green-50 border border-green-200 rounded-lg text-sm text-green-800">
        <span class="material-symbols-outlined text-[18px] text-green-600">check_circle</span>
        {{ session('success') }}
        <button onclick="document.getElementById('flash-success').remove()" class="ml-auto text-green-500 hover:text-green-700">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>
    @endif

    @if(session('error') || $errors->any())
    <div id="flash-error"
         class="mx-4 lg:mx-6 mt-4 flex items-start gap-3 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-800">
        <span class="material-symbols-outlined text-[18px] text-red-500 mt-0.5">error</span>
        <div>
            @if(session('error'))
                {{ session('error') }}
            @elseif($errors->any())
                <ul class="space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
        <button onclick="document.getElementById('flash-error').remove()" class="ml-auto text-red-400 hover:text-red-600">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>
    @endif

    <!-- Page Content -->
    <main class="flex-1 p-4 lg:p-6">
        @yield('content')
    </main>
</div>

<!-- Sidebar JS -->
<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.remove('hidden');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.add('hidden');
    }

    // SweetAlert2 default config
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
    });

    // Konfirmasi hapus global
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-confirm-delete]').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const label = this.dataset.confirmDelete || 'item ini';
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: `Apakah Anda yakin ingin menghapus ${label}? Tindakan ini tidak bisa dibatalkan.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then(result => {
                    if (result.isConfirmed) this.submit();
                });
            });
        });
    });
</script>

@stack('scripts')
</body>
</html>
