@extends('layouts.app')

@section('title', 'Manajemen Tugas')
@section('breadcrumb', 'Tugas')

@section('content')
{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-xl font-bold text-slate-900">
            @if(auth()->user()->isAnggota())
                Tugas Saya
            @else
                Manajemen Tugas
            @endif
        </h2>
        <p class="text-sm text-slate-500 mt-0.5">
            @if(auth()->user()->isAnggota())
                Hanya menampilkan tugas yang ditugaskan kepada Anda.
            @else
                {{ $tasks->total() }} tugas ditemukan
            @endif
        </p>
    </div>
    @hasrole('admin', 'pengurus')
    <a href="{{ route('tugas.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-dark transition-colors">
        <span class="material-symbols-outlined text-[16px]">add</span>
        Buat Tugas Baru
    </a>
    @endhasrole
</div>

{{-- Filter Bar --}}
<div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4 mb-4">
    <form method="GET" action="{{ route('tugas.index') }}" class="flex flex-wrap gap-3 items-end">
        {{-- Search --}}
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Cari</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Judul tugas..."
                       class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
        </div>

        {{-- Status --}}
        <div class="min-w-36">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Status</label>
            <select name="status"
                    class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                <option value="">Semua Status</option>
                @foreach(['pending' => 'Pending', 'in_progress' => 'Sedang Dikerjakan', 'done' => 'Selesai'] as $val => $label)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        @hasrole('admin', 'pengurus')
        {{-- Penanggung Jawab --}}
        <div class="min-w-36">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Penanggung Jawab</label>
            <select name="assigned_to"
                    class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                <option value="">Semua User</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        @endhasrole

        <div class="flex gap-2">
            <button type="submit"
                    class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'assigned_to']))
            <a href="{{ route('tugas.index') }}"
               class="px-4 py-2 bg-slate-100 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

{{-- Table --}}
<div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
<thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Tugas</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden lg:table-cell">Penanggung Jawab</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden lg:table-cell">Deadline</th>
                    @hasrole('admin', 'pengurus')
                    <th class="text-right px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                    @endhasrole
                    @if(auth()->user()->isAnggota())
                    <th class="text-right px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                    @endif
                </tr>
            </thead>
<tbody class="divide-y divide-slate-100">
                @forelse($tasks as $task)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-5 py-3.5">
                        <div>
                            <p class="font-medium text-slate-900">{{ $task->judul }}</p>
                            @if($task->deskripsi)
                            <p class="text-xs text-slate-400 mt-0.5 truncate max-w-xs">{{ $task->deskripsi }}</p>
                            @endif
                        </div>
                    </td>
                    <td class="px-3 py-3.5 text-slate-500 hidden lg:table-cell">
                        <span class="text-xs">{{ $task->assignedTo?->name ?? 'Belum ditentukan' }}</span>
                    </td>
                    <td class="px-3 py-3.5">
                        @php $c = ['pending' => 'gray', 'in_progress' => 'blue', 'done' => 'green'][$task->status] ?? 'gray'; @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                            {{ $task->status_label }}
                        </span>
                    </td>
                    <td class="px-3 py-3.5 text-slate-500 hidden lg:table-cell">
                        <span class="text-xs">{{ $task->deadline?->format('d M Y') ?? '-' }}</span>
                    </td>
                    @hasrole('admin', 'pengurus')
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('tugas.edit', $task) }}"
                               class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-md transition-colors"
                               title="Edit">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                            </a>
                            <form method="POST"
                                  action="{{ route('tugas.destroy', $task) }}"
                                  data-confirm-delete="{{ $task->judul }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors"
                                        title="Hapus">
                                    <span class="material-symbols-outlined text-[16px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endhasrole
                    @if(auth()->user()->isAnggota())
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('tugas.edit', $task) }}"
                               class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-md transition-colors"
                               title="Edit">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                            </a>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
<tr>
                    <td colspan="{{ auth()->user()->hasRole('admin', 'pengurus') ? '5' : (auth()->user()->isAnggota() ? '5' : '4') }}" class="px-5 py-12 text-center">
                        <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">assignment_late</span>
                        <p class="text-sm text-slate-400">Tidak ada tugas ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($tasks->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">
        {{ $tasks->links() }}
    </div>
    @endif
</div>
@endsection
