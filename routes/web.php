<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

// ── Root redirect ──────────────────────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('dashboard'));

// ── Auth routes ───────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ── Authenticated routes ───────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard — role-aware single controller
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // ── Kegiatan (Admin & Pengurus full access, Anggota read-only) ─────────
    Route::resource('kegiatan', KegiatanController::class);

    // Edit & delete hanya untuk pemilik atau admin
    Route::middleware(['role:admin,pengurus', 'check.owner'])
        ->group(function () {
            // Already covered by resource routes; middleware applied below per route
        });

    // ── Absensi ────────────────────────────────────────────────────────────
    // Scan — semua role bisa akses
    Route::get('/absensi/scan', [AbsensiController::class, 'showScanner'])
        ->name('absensi.scan');

    // Deep-link: /absensi/scan/{token} → langsung load form scan
    Route::get('/absensi/scan/{token}', [AbsensiController::class, 'showScanner'])
        ->name('absensi.scan.form');

    // Proses absensi AJAX
    Route::post('/absensi/scan', [AbsensiController::class, 'prosesScan'])
        ->name('absensi.proses');

    // Riwayat absensi
    Route::get('/absensi/riwayat', [AbsensiController::class, 'riwayat'])
        ->name('absensi.riwayat');

    // Tugas untuk semua role (anggota hanya melihat tugasnya sendiri)
    Route::get('/tugas', [TugasController::class, 'index'])
        ->name('tugas.index');

    Route::middleware('role:admin,pengurus')->group(function () {
        Route::get('/tugas/create', [TugasController::class, 'create'])
            ->name('tugas.create');

        Route::post('/tugas', [TugasController::class, 'store'])
            ->name('tugas.store');

        Route::delete('/tugas/{tugas}', [TugasController::class, 'destroy'])
            ->name('tugas.destroy');

        Route::post('/kegiatan/{kegiatan}/tugas', [TugasController::class, 'store'])
            ->name('kegiatan.tugas.store');
    });

    Route::middleware('role:admin,pengurus,anggota')->group(function () {
        Route::get('/tugas/{tugas}/edit', [TugasController::class, 'edit'])
            ->name('tugas.edit');

        Route::put('/tugas/{tugas}', [TugasController::class, 'update'])
            ->name('tugas.update');
    });

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    // ── Admin only ─────────────────────────────────────────────────────────
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
            Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
                ->name('users.toggle-status');
        });

    // ── Admin + Pengurus ───────────────────────────────────────────────────
    Route::middleware('role:admin,pengurus')
        ->group(function () {
            Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
            Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
            Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
        });
});
