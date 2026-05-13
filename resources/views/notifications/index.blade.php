@extends('layouts.app')

@section('title', 'Notifikasi')
@section('breadcrumb', 'Notifikasi')

@section('content')
<div class="mb-5 flex items-center justify-between">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Notifikasi Saya</h2>
        <p class="text-sm text-slate-500 mt-0.5">Semua pemberitahuan terbaru untuk Anda.</p>
    </div>
</div>

<div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
    <div class="divide-y divide-slate-100">
        @forelse($notifications as $notification)
        <div class="px-5 py-4 hover:bg-slate-50 transition-colors">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-slate-500 text-[24px] mt-0.5">notifications</span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-medium text-slate-900">{{ $notification->title }}</p>
                        <span class="text-[11px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">{{ $notification->message }}</p>
                    @if($notification->related_type && $notification->related_id)
                    <div class="mt-3 flex items-center gap-2 text-xs text-primary">
                        <span class="material-symbols-outlined text-[14px]">link</span>
                        <a href="{{ $notification->related_type === 'tugas' ? route('tugas.index') : route('kegiatan.show', $notification->related_id) }}" class="hover:underline">
                            Lihat detail {{ $notification->related_type }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="px-5 py-8 text-center text-sm text-slate-400">
            Belum ada notifikasi.
        </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
