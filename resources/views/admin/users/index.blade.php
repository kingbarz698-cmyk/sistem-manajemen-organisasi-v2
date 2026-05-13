@extends('layouts.app')

@section('title', 'Manajemen User')
@section('breadcrumb', 'Administrator / Manajemen User')

@section('content')
<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Manajemen User</h2>
        <p class="text-sm text-slate-500 mt-0.5">{{ $users->total() }} user terdaftar</p>
    </div>
    <button onclick="openAddModal()"
            class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary-dark transition-colors shadow-sm">
        <span class="material-symbols-outlined text-[18px]">person_add</span>
        Tambah User
    </button>
</div>

{{-- Stats summary --}}
<div class="grid grid-cols-3 lg:grid-cols-6 gap-3 mb-5">
    @foreach([
        ['Total', $stats['total'], 'people', 'slate'],
        ['Admin', $stats['admin'], 'admin_panel_settings', 'indigo'],
        ['Pengurus', $stats['pengurus'], 'manage_accounts', 'violet'],
        ['Anggota', $stats['anggota'], 'person', 'blue'],
        ['Aktif', $stats['aktif'], 'check_circle', 'green'],
        ['Nonaktif', $stats['nonaktif'], 'cancel', 'red'],
    ] as [$label, $count, $icon, $color])
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm px-4 py-3 text-center">
        <span class="material-symbols-outlined text-{{ $color }}-400 text-[18px]">{{ $icon }}</span>
        <p class="text-lg font-bold text-slate-900 mt-1">{{ $count }}</p>
        <p class="text-[11px] text-slate-400">{{ $label }}</p>
    </div>
    @endforeach
</div>

{{-- Filter --}}
<div class="bg-white rounded-lg border border-slate-200 shadow-sm px-5 py-4 mb-4">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Cari</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Nama atau email..."
                       class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            </div>
        </div>
        <div class="min-w-32">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Role</label>
            <select name="role" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="pengurus" {{ request('role') === 'pengurus' ? 'selected' : '' }}>Pengurus</option>
                <option value="anggota" {{ request('role') === 'anggota' ? 'selected' : '' }}>Anggota</option>
            </select>
        </div>
        <div class="min-w-32">
            <label class="block text-xs font-medium text-slate-600 mb-1.5">Status</label>
            <select name="status" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg hover:bg-primary-dark transition-colors">Filter</button>
            @if(request()->hasAny(['search', 'role', 'status']))
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-slate-100 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors">Reset</a>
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
                    <th class="text-left px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">User</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden md:table-cell">Role</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden lg:table-cell">Telepon</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-3 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider hidden lg:table-cell">Bergabung</th>
                    <th class="text-right px-5 py-3 text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                <tr class="hover:bg-slate-50/50 transition-colors {{ $user->status === 'inactive' ? 'opacity-60' : '' }}">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <img src="{{ $user->avatar_url }}" alt=""
                                 class="w-9 h-9 rounded-full object-cover border border-slate-200 flex-shrink-0">
                            <div class="min-w-0">
                                <p class="font-medium text-slate-900 text-sm">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-3.5 hidden md:table-cell">
                        @php
                        $roleColors = ['admin' => 'indigo', 'pengurus' => 'violet', 'anggota' => 'blue'];
                        $rc = $roleColors[$user->role] ?? 'slate';
                        @endphp
                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-{{ $rc }}-50 text-{{ $rc }}-700 border border-{{ $rc }}-200">
                            {{ $user->role_label }}
                        </span>
                    </td>
                    <td class="px-3 py-3.5 text-xs text-slate-500 hidden lg:table-cell">
                        {{ $user->phone ?? '—' }}
                    </td>
                    <td class="px-3 py-3.5">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium
                              {{ $user->status === 'active' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-slate-50 text-slate-500 border border-slate-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $user->status === 'active' ? 'bg-green-500' : 'bg-slate-400' }}"></span>
                            {{ $user->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-3 py-3.5 text-xs text-slate-400 hidden lg:table-cell">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-end gap-1">
                            <button onclick='openEditModal(@json($user))'
                                    class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-md transition-colors"
                                    title="Edit">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                            </button>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="p-1.5 text-slate-400 hover:text-{{ $user->status === 'active' ? 'orange' : 'green' }}-600 hover:bg-{{ $user->status === 'active' ? 'orange' : 'green' }}-50 rounded-md transition-colors"
                                        title="{{ $user->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <span class="material-symbols-outlined text-[16px]">{{ $user->status === 'active' ? 'person_off' : 'person_check' }}</span>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  data-confirm-delete="{{ $user->name }}">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">delete</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center">
                        <span class="material-symbols-outlined text-4xl text-slate-300 block mb-2">people</span>
                        <p class="text-sm text-slate-400">Tidak ada user ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">{{ $users->links() }}</div>
    @endif
</div>

{{-- Modal Tambah User --}}
<div id="add-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeModal('add-modal')"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h3 class="text-base font-semibold text-slate-900">Tambah User Baru</h3>
                <button onclick="closeModal('add-modal')" class="p-1 text-slate-400 hover:text-slate-600 rounded">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}" class="px-6 py-5 space-y-4">
                @csrf
                @include('admin.users._form', ['editUser' => null])
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('add-modal')"
                            class="flex-1 py-2.5 text-sm font-medium text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 py-2.5 text-sm font-semibold text-white bg-primary rounded-lg hover:bg-primary-dark">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit User --}}
<div id="edit-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeModal('edit-modal')"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h3 class="text-base font-semibold text-slate-900">Edit User</h3>
                <button onclick="closeModal('edit-modal')" class="p-1 text-slate-400 hover:text-slate-600 rounded">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
            <form id="edit-form" method="POST" class="px-6 py-5 space-y-4">
                @csrf @method('PUT')
                @include('admin.users._form', ['editUser' => 'edit'])
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('edit-modal')"
                            class="flex-1 py-2.5 text-sm font-medium text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 py-2.5 text-sm font-semibold text-white bg-primary rounded-lg hover:bg-primary-dark">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openAddModal() {
    document.getElementById('add-modal').classList.remove('hidden');
}

function openEditModal(user) {
    const form = document.getElementById('edit-form');
    form.action = `/admin/users/${user.id}`;
    form.querySelector('[name="name"]').value = user.name;
    form.querySelector('[name="email"]').value = user.email;
    form.querySelector('[name="role"]').value = user.role;
    form.querySelector('[name="phone"]').value = user.phone || '';
    form.querySelector('[name="status"]').value = user.status;
    form.querySelector('[name="password"]').value = '';
    document.getElementById('edit-modal').classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}
</script>
@endpush
