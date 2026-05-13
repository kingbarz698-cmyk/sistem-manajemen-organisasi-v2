{{-- Partial form: dipakai di modal add & edit --}}
{{-- $editUser: null = mode add, 'edit' = mode edit (data diisi via JS) --}}

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
    <input type="text" name="name" placeholder="Nama lengkap"
           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary @error('name') border-red-300 @enderror">
    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-red-500">*</span></label>
    <input type="email" name="email" placeholder="nama@email.com"
           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary @error('email') border-red-300 @enderror">
    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div class="grid grid-cols-2 gap-3">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Role <span class="text-red-500">*</span></label>
        <select name="role" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            <option value="anggota">Anggota</option>
            <option value="pengurus">Pengurus</option>
            <option value="admin">Admin</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-red-500">*</span></label>
        <select name="status" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
            <option value="active">Aktif</option>
            <option value="inactive">Nonaktif</option>
        </select>
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1.5">No. Telepon <span class="text-xs text-slate-400 font-normal">(opsional)</span></label>
    <input type="text" name="phone" placeholder="08xx xxxx xxxx"
           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1.5">
        Password
        @if($editUser === 'edit')
        <span class="text-xs text-slate-400 font-normal">(kosongkan jika tidak diubah)</span>
        @else
        <span class="text-red-500">*</span>
        @endif
    </label>
    <input type="password" name="password" placeholder="Min. 8 karakter"
           {{ $editUser === null ? 'required' : '' }}
           class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary @error('password') border-red-300 @enderror">
    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
