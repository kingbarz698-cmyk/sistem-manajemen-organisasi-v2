<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Models\PesertaKegiatan;
use App\Models\Tugas;
use App\Models\User;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users ─────────────────────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Ahmad Rizky Pratama',
            'email'    => 'admin@sekolah.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'phone'    => '08123456789',
            'status'   => 'active',
        ]);

        $pengurus1 = User::create([
            'name'     => 'Siti Nurhaliza',
            'email'    => 'pengurus1@sekolah.id',
            'password' => Hash::make('password'),
            'role'     => 'pengurus',
            'phone'    => '08567891234',
            'status'   => 'active',
        ]);

        $pengurus2 = User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'pengurus2@sekolah.id',
            'password' => Hash::make('password'),
            'role'     => 'pengurus',
            'phone'    => '08765432109',
            'status'   => 'active',
        ]);

        $anggota1 = User::create([
            'name'     => 'Dewi Rahayu',
            'email'    => 'anggota1@sekolah.id',
            'password' => Hash::make('password'),
            'role'     => 'anggota',
            'phone'    => '08111222333',
            'status'   => 'active',
        ]);

        $anggota2 = User::create([
            'name'     => 'Fajar Nugroho',
            'email'    => 'anggota2@sekolah.id',
            'password' => Hash::make('password'),
            'role'     => 'anggota',
            'phone'    => '08222333444',
            'status'   => 'active',
        ]);

        // 10 anggota tambahan
        $namaAnggota = [
            ['Rina Wati', 'rina.wati'],
            ['Hendra Kusuma', 'hendra.k'],
            ['Maya Sari', 'maya.sari'],
            ['Agus Setiawan', 'agus.s'],
            ['Putri Handayani', 'putri.h'],
            ['Doni Firmansyah', 'doni.f'],
            ['Lestari Wulandari', 'lestari.w'],
            ['Reza Pratama', 'reza.p'],
            ['Indah Permata', 'indah.p'],
            ['Wahyu Hidayat', 'wahyu.h'],
        ];

        $semuaAnggota = [$anggota1, $anggota2];
        foreach ($namaAnggota as [$nama, $username]) {
            $semuaAnggota[] = User::create([
                'name'     => $nama,
                'email'    => "{$username}@sekolah.id",
                'password' => Hash::make('password'),
                'role'     => 'anggota',
                'status'   => 'active',
            ]);
        }

        // ── Kegiatan ──────────────────────────────────────────────────────
        // Koordinat kota-kota besar Indonesia (realistis)
        $kegiatan = [
            [
                'judul'           => 'Rapat Koordinasi OSIS Semester Genap',
                'deskripsi'       => 'Rapat rutin koordinasi OSIS untuk membahas program kerja semester genap tahun ajaran 2024/2025.',
                'tanggal_mulai'   => Carbon::now()->subDays(25)->toDateString(),
                'tanggal_selesai' => Carbon::now()->subDays(25)->toDateString(),
                'waktu_mulai'     => '08:00',
                'waktu_selesai'   => '11:00',
                'lokasi_nama'     => 'Aula Utama SMAN 1 Jakarta',
                'lokasi_lat'      => -6.1944,
                'lokasi_lng'      => 106.8229,
                'radius_meter'    => 100,
                'status'          => 'selesai',
                'created_by'      => $pengurus1->id,
                'max_peserta'     => 30,
            ],
            [
                'judul'           => 'Upacara Peringatan Hari Sumpah Pemuda',
                'deskripsi'       => 'Upacara bendera memperingati Hari Sumpah Pemuda ke-96 yang dihadiri seluruh siswa dan guru.',
                'tanggal_mulai'   => Carbon::now()->subDays(15)->toDateString(),
                'tanggal_selesai' => Carbon::now()->subDays(15)->toDateString(),
                'waktu_mulai'     => '07:00',
                'waktu_selesai'   => '09:00',
                'lokasi_nama'     => 'Lapangan Upacara SMAN 1 Jakarta',
                'lokasi_lat'      => -6.1952,
                'lokasi_lng'      => 106.8241,
                'radius_meter'    => 150,
                'status'          => 'selesai',
                'created_by'      => $admin->id,
                'max_peserta'     => null,
            ],
            [
                'judul'           => 'Workshop Desain Grafis Kreatif',
                'deskripsi'       => 'Workshop intensif penggunaan Adobe Photoshop dan Canva untuk kebutuhan media sosial OSIS.',
                'tanggal_mulai'   => Carbon::now()->subDays(5)->toDateString(),
                'tanggal_selesai' => Carbon::now()->subDays(5)->toDateString(),
                'waktu_mulai'     => '13:00',
                'waktu_selesai'   => '16:00',
                'lokasi_nama'     => 'Lab Komputer Lantai 2',
                'lokasi_lat'      => -6.1948,
                'lokasi_lng'      => 106.8235,
                'radius_meter'    => 80,
                'status'          => 'selesai',
                'created_by'      => $pengurus2->id,
                'max_peserta'     => 25,
            ],
            [
                'judul'           => 'Seminar Motivasi dan Persiapan SNBT 2025',
                'deskripsi'       => 'Seminar bersama alumni sukses membahas strategi belajar dan persiapan menghadapi SNBT 2025.',
                'tanggal_mulai'   => Carbon::now()->toDateString(),
                'tanggal_selesai' => Carbon::now()->toDateString(),
                'waktu_mulai'     => '09:00',
                'waktu_selesai'   => '12:00',
                'lokasi_nama'     => 'Aula Utama SMAN 1 Jakarta',
                'lokasi_lat'      => -6.1944,
                'lokasi_lng'      => 106.8229,
                'radius_meter'    => 120,
                'status'          => 'aktif',
                'created_by'      => $pengurus1->id,
                'assigned_to'     => $anggota1->id,
                'max_peserta'     => 50,
            ],
            [
                'judul'           => 'Latihan Dasar Kepemimpinan Siswa (LDKS)',
                'deskripsi'       => 'Program LDKS selama 2 hari untuk calon pengurus OSIS periode berikutnya.',
                'tanggal_mulai'   => Carbon::now()->addDays(7)->toDateString(),
                'tanggal_selesai' => Carbon::now()->addDays(8)->toDateString(),
                'waktu_mulai'     => '07:30',
                'waktu_selesai'   => '17:00',
                'lokasi_nama'     => 'Bumi Perkemahan Cibubur, Jakarta Timur',
                'lokasi_lat'      => -6.3567,
                'lokasi_lng'      => 106.9012,
                'radius_meter'    => 200,
                'status'          => 'draft',
                'created_by'      => $admin->id,
                'max_peserta'     => 40,
            ],
        ];

        $kegiatanModels = [];
        $qrService = app(QrCodeService::class);

        foreach ($kegiatan as $data) {
            $data['qr_token'] = Str::uuid()->toString();
            $k = Kegiatan::create($data);

            // Generate QR
            try {
                $path = $qrService->generate($k);
                $k->update(['qr_image_path' => $path]);
            } catch (\Exception $e) {
                // Skip jika generate gagal (environment tanpa GD)
            }

            $kegiatanModels[] = $k;
        }

        // ── Absensi Historis (30 hari terakhir) ───────────────────────────
        $statusOptions   = ['hadir', 'hadir', 'hadir', 'terlambat', 'tidak_hadir'];
        $kegiatanSelesai = array_slice($kegiatanModels, 0, 3); // 3 pertama = selesai

        foreach ($kegiatanSelesai as $k) {
            $waktuMulai = Carbon::parse($k->tanggal_mulai->format('Y-m-d') . ' ' . $k->waktu_mulai);

            foreach ($semuaAnggota as $idx => $anggota) {
                // Skip ~15% anggota secara acak (tidak semua hadir)
                if ($idx > 0 && $idx % 7 === 0) continue;

                $status = $statusOptions[array_rand($statusOptions)];

                // Variasi waktu absen: hadir = tepat waktu, terlambat = +20-40 menit
                $waktuAbsen = match ($status) {
                    'hadir'      => $waktuMulai->copy()->addMinutes(rand(-5, 10)),
                    'terlambat'  => $waktuMulai->copy()->addMinutes(rand(20, 45)),
                    default      => $waktuMulai->copy(),
                };

                // Koordinat dengan variasi dalam radius
                $offsetLat = (rand(-80, 80) / 100000);
                $offsetLng = (rand(-80, 80) / 100000);
                $jarakApprox = round(abs($offsetLat) * 111000 + abs($offsetLng) * 111000);

                Absensi::create([
                    'kegiatan_id' => $k->id,
                    'user_id'     => $anggota->id,
                    'waktu_absen' => $status !== 'tidak_hadir' ? $waktuAbsen : $waktuMulai,
                    'lat_absen'   => $k->lokasi_lat + $offsetLat,
                    'lng_absen'   => $k->lokasi_lng + $offsetLng,
                    'jarak_meter' => min($jarakApprox, $k->radius_meter - 5),
                    'metode'      => 'qr',
                    'status'      => $status,
                    'keterangan'  => $status === 'tidak_hadir' ? 'Tidak hadir tanpa keterangan' : null,
                ]);

                PesertaKegiatan::create([
                    'kegiatan_id' => $k->id,
                    'user_id'     => $anggota->id,
                    'status'      => $status !== 'tidak_hadir' ? 'hadir' : 'tidak_hadir',
                ]);
            }
        }

        // Absensi untuk kegiatan aktif hari ini (beberapa)
        $kegiatanAktif = $kegiatanModels[3]; // index 3 = aktif
        $hadirHariIni  = array_slice($semuaAnggota, 0, 7);
        $waktuAktif    = Carbon::parse($kegiatanAktif->tanggal_mulai->format('Y-m-d') . ' ' . $kegiatanAktif->waktu_mulai);

        foreach ($hadirHariIni as $anggota) {
            Absensi::create([
                'kegiatan_id' => $kegiatanAktif->id,
                'user_id'     => $anggota->id,
                'waktu_absen' => $waktuAktif->copy()->addMinutes(rand(-2, 8)),
                'lat_absen'   => $kegiatanAktif->lokasi_lat + (rand(-50, 50) / 100000),
                'lng_absen'   => $kegiatanAktif->lokasi_lng + (rand(-50, 50) / 100000),
                'jarak_meter' => rand(10, 90),
                'metode'      => 'qr',
                'status'      => 'hadir',
            ]);
        }

        // ── Tugas ─────────────────────────────────────────────────────────
        Tugas::create([
            'kegiatan_id' => $kegiatanModels[3]->id,
            'judul'       => 'Persiapkan materi presentasi seminar',
            'deskripsi'   => 'Buat slide presentasi untuk sesi tanya jawab dengan alumni.',
            'deadline'    => Carbon::now()->addDay(),
            'assigned_to' => $anggota1->id,
            'created_by'  => $pengurus1->id,
            'status'      => 'in_progress',
        ]);

        Tugas::create([
            'kegiatan_id' => $kegiatanModels[4]->id,
            'judul'       => 'Koordinasi dengan pihak bumi perkemahan',
            'deskripsi'   => 'Konfirmasi booking tempat, fasilitas, dan konsumsi untuk LDKS.',
            'deadline'    => Carbon::now()->addDays(5),
            'assigned_to' => $pengurus2->id,
            'created_by'  => $admin->id,
            'status'      => 'pending',
        ]);

        Tugas::create([
            'kegiatan_id' => $kegiatanModels[4]->id,
            'judul'       => 'Susun rundown acara LDKS',
            'deskripsi'   => 'Buat jadwal detail kegiatan 2 hari termasuk sesi games dan materi kepemimpinan.',
            'deadline'    => Carbon::now()->addDays(6),
            'assigned_to' => $anggota2->id,
            'created_by'  => $pengurus1->id,
            'status'      => 'pending',
        ]);

        $this->command->info('✅ Seeder berhasil! Akun demo:');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',    'admin@sekolah.id',    'password'],
                ['Pengurus', 'pengurus1@sekolah.id', 'password'],
                ['Anggota',  'anggota1@sekolah.id',  'password'],
            ]
        );
    }
}
