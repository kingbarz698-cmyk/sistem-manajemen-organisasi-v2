<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Notification;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index(Request $request)
    {
        $query = Tugas::with(['kegiatan', 'assignedTo', 'creator']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhereHas('assignedTo', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('kegiatan', function($kegiatanQuery) use ($search) {
                      $kegiatanQuery->where('judul', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('assigned_to') && auth()->user()->hasRole('admin', 'pengurus')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if (auth()->user()->isAnggota()) {
            $query->where('assigned_to', auth()->id());
        }

        $tasks = $query->latest()->paginate(15)->withQueryString();
        $users = User::where('status', 'active')->orderBy('name')->get();

        return view('tugas.index', compact('tasks', 'users'));
    }

    public function create()
    {
        $users = User::where('role', 'anggota')->where('status', 'active')->orderBy('name')->get();

        return view('tugas.create', compact('users'));
    }

    public function store(Request $request, Kegiatan $kegiatan = null)
    {
        $data = $request->validate([
            'judul'       => ['required', 'string', 'max:255'],
            'deskripsi'   => ['nullable', 'string'],
            'deadline'    => ['nullable', 'date'],
            'assigned_to' => ['required', 'exists:users,id'],
            'status'      => ['required', 'in:pending,in_progress,done'],
        ], [
            'judul.required'       => 'Judul tugas wajib diisi.',
            'assigned_to.required' => 'Penerima tugas wajib dipilih.',
            'assigned_to.exists'   => 'Penerima tugas tidak valid.',
            'deadline.date'        => 'Format tanggal deadline tidak valid.',
            'status.required'      => 'Status tugas wajib dipilih.',
            'status.in'           => 'Status tugas tidak valid.',
        ]);

        $task = Tugas::create([
            'judul'       => $data['judul'],
            'deskripsi'   => $data['deskripsi'] ?? null,
            'deadline'    => $data['deadline'] ?? null,
            'assigned_to' => $data['assigned_to'],
            'created_by'  => auth()->id(),
            'status'      => $data['status'],
        ]);

        // Send notification to anggota
        $this->sendTaskNotification($task);

        $redirectRoute = $kegiatan ? route('kegiatan.show', $kegiatan) : route('tugas.index');

        return redirect($redirectRoute)
            ->with('success', 'Tugas baru berhasil ditambahkan.');
    }

    private function sendTaskNotification(Tugas $task)
    {
        $assignedUser = User::find($task->assigned_to);
        if ($assignedUser && $assignedUser->role === 'anggota') {
            Notification::create([
                'user_id'      => $assignedUser->id,
                'type'         => 'tugas_baru',
                'title'        => 'Tugas Baru',
                'message'      => "Anda telah ditugaskan dengan tugas baru: {$task->judul}",
                'related_type' => 'tugas',
                'related_id'   => $task->id,
            ]);
        }
    }

    public function edit(Tugas $tugas)
    {
        // Anggota hanya bisa edit tugas yang ditugaskan kepadanya
        if (auth()->user()->isAnggota() && $tugas->assigned_to !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit tugas ini.');
        }

        $users = User::where('status', 'active')->orderBy('name')->get();

        return view('tugas.edit', compact('tugas', 'users'));
    }

    public function update(Request $request, Tugas $tugas)
    {
        // Anggota hanya bisa update tugas yang ditugaskan kepadanya
        if (auth()->user()->isAnggota() && $tugas->assigned_to !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengupdate tugas ini.');
        }

        if (auth()->user()->isAnggota()) {
            $data = $request->validate([
                'status' => ['required', 'in:pending,in_progress,done'],
            ], [
                'status.required' => 'Status tugas wajib dipilih.',
                'status.in'       => 'Status tugas tidak valid.',
            ]);

            $tugas->update(['status' => $data['status']]);
        } else {
            $data = $request->validate([
                'judul'       => ['required', 'string', 'max:255'],
                'deskripsi'   => ['nullable', 'string'],
                'deadline'    => ['nullable', 'date'],
                'assigned_to' => ['required', 'exists:users,id'],
                'status'      => ['required', 'in:pending,in_progress,done'],
            ], [
                'judul.required'       => 'Judul tugas wajib diisi.',
                'assigned_to.required' => 'Penerima tugas wajib dipilih.',
                'assigned_to.exists'   => 'Penerima tugas tidak valid.',
                'status.required'      => 'Status tugas wajib dipilih.',
                'status.in'            => 'Status tugas tidak valid.',
                'deadline.date'        => 'Format tanggal deadline tidak valid.',
            ]);

            $tugas->update($data);
        }

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Tugas $tugas)
    {
        $tugas->delete();

        return redirect()->route('tugas.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
