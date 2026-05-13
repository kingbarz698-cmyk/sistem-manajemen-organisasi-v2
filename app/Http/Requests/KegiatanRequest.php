<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KegiatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin', 'pengurus');
    }

    public function rules(): array
    {
        return [
            'judul'           => ['required', 'string', 'max:255'],
            'deskripsi'       => ['nullable', 'string'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'gte:tanggal_mulai'],
            'waktu_mulai'     => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'waktu_selesai'   => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'lokasi_nama'     => ['required', 'string', 'max:255'],
            'lokasi_lat'      => ['nullable', 'numeric', 'between:-90,90'],
            'lokasi_lng'      => ['nullable', 'numeric', 'between:-180,180'],
            'radius_meter'    => ['required', 'integer', 'min:50', 'max:500'],
            'status'          => ['required', 'in:draft,aktif,selesai,dibatalkan'],
            'assigned_to'     => ['nullable', 'exists:users,id'],
            'max_peserta'     => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required'           => 'Judul kegiatan wajib diisi.',
            'tanggal_mulai.required'   => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.gte'      => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'waktu_mulai.regex'        => 'Format waktu tidak valid (gunakan HH:MM).',
            'waktu_selesai.regex'      => 'Format waktu tidak valid (gunakan HH:MM).',
            'lokasi_nama.required'     => 'Nama lokasi wajib diisi.',
            'radius_meter.min'         => 'Radius minimal 50 meter.',
            'radius_meter.max'         => 'Radius maksimal 500 meter.',
            'status.in'                => 'Status tidak valid.',
        ];
    }
}
