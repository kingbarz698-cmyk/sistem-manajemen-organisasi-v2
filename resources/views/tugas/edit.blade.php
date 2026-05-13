@extends('layouts.app')

@section('title', 'Edit Tugas')
@section('breadcrumb', 'Tugas / Edit')

@section('content')
<div class="max-w-3xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('tugas.index') }}"
           class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-md transition-colors">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        <div>
            <h2 class="text-xl font-bold text-slate-900">Edit Tugas</h2>
            <p class="text-sm text-slate-500">Perbarui informasi tugas.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('tugas.update', $tugas) }}" class="space-y-5">
        @csrf @method('PUT')

        {{-- Section 1: Informasi Dasar --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
            <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-6 h-6 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">1</span>
                Informasi Dasar
            </h3>

            @if(auth()->user()->isAnggota())
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Tugas</label>
                    <p class="text-sm text-slate-900">{{ $tugas->judul }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                    <p class="text-sm text-slate-900 whitespace-pre-line">{{ $tugas->deskripsi ?? '-' }}</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Deadline</label>
                        <p class="text-sm text-slate-900">{{ $tugas->deadline?->format('d M Y') ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Penanggung Jawab</label>
                        <p class="text-sm text-slate-900">{{ $tugas->assignedTo?->name ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-4">Perbarui Status</h3>
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                    <select id="status"
                            name="status"
                            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900
                                   focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                        <option value="pending" {{ old('status', $tugas->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ old('status', $tugas->status) === 'in_progress' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                        <option value="done" {{ old('status', $tugas->status) === 'done' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </div>
            @else
            <div class="space-y-4">
                {{-- Judul --}}
                <div>
                    <label for="judul" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Judul Tugas <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="judul"
                           name="judul"
                           value="{{ old('judul', $tugas->judul) }}"
                           placeholder="Contoh: Persiapan Rapat Koordinasi"
                           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900
                                  focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary
                                  @error('judul') border-red-300 bg-red-50 @enderror">
                    @error('judul')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              rows="3"
                              placeholder="Jelaskan detail tugas ini..."
                              class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 resize-none
                                     focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                </div>
            </div>

            {{-- Section 2: Penugasan --}}
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-6 py-5">
                <h3 class="text-sm font-semibold text-slate-900 mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 bg-primary text-white text-xs font-bold rounded-full flex items-center justify-center">2</span>
                    Penugasan
                </h3>

                <div class="space-y-4">
                    {{-- Deadline --}}
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-slate-700 mb-1.5">Deadline</label>
                        <input type="date"
                               id="deadline"
                               name="deadline"
                               value="{{ old('deadline', $tugas->deadline?->format('Y-m-d')) }}"
                               class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm
                                      focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                    </div>

                    {{-- Penanggung Jawab --}}
                    <div>
                        <label for="assigned_to" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Penanggung Jawab <span class="text-red-500">*</span>
                        </label>
                        <select id="assigned_to"
                                name="assigned_to"
                                class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900
                                       focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary
                                       @error('assigned_to') border-red-300 bg-red-50 @enderror">
                            <option value="">Pilih user</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to', $tugas->assigned_to) == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->role_label }})</option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                        <select id="status"
                                name="status"
                                class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900
                                       focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                            <option value="pending" {{ old('status', $tugas->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ old('status', $tugas->status) === 'in_progress' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                            <option value="done" {{ old('status', $tugas->status) === 'done' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                </div>
            </div>
            @endif

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-dark transition-colors">
                <span class="material-symbols-outlined text-[16px]">save</span>
                Simpan Perubahan
            </button>
            <a href="{{ route('tugas.index') }}" class="px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection