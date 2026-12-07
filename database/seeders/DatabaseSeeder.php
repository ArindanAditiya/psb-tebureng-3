<?php

namespace Database\Seeders;

use App\Models\BiayaPendaftaran;
use App\Models\InformasiPendaftaran;
use App\Models\PendaftaranAwal;
use App\Models\PendaftaranUlang;
use App\Models\RiwayatPembayaran;
use App\Models\TesSeleksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['username' => 'ahmad.admin'],
            [
                'nama' => 'Ahmad Fauzi',
                'email' => 'ahmad.admin@tebuireng3.sch.id',
                'email_verified_at' => now(),
                'whatsapp' => '081111111111',
                'role' => 'super_admin',
                'password' => Hash::make('password'),
            ]
        );

        User::query()->firstOrCreate(
            ['username' => 'yusuf.bayar'],
            [
                'nama' => 'Muhammad Yusuf',
                'email' => 'yusuf.bayar@tebuireng3.sch.id',
                'email_verified_at' => now(),
                'whatsapp' => '082222222222',
                'role' => 'admin_pembayaran',
                'password' => Hash::make('password'),
            ]
        );

        User::query()->firstOrCreate(
            ['username' => 'siti.daftar'],
            [
                'nama' => 'Siti Aminah',
                'email' => 'siti.daftar@tebuireng3.sch.id',
                'email_verified_at' => now(),
                'whatsapp' => '083333333333',
                'role' => 'admin_pendaftaran',
                'password' => Hash::make('password'),
            ]
        );

        $informasiItems = [
            [
                'judul' => 'Alur pendaftaran santri baru',
                'periode' => '2025/2026',
                'jenis' => 'Panduan pendaftaran',
                'isi_html' => '<p>Calon santri melakukan pendaftaran awal secara daring, mengikuti tes seleksi sesuai jadwal, kemudian melengkapi berkas pendaftaran ulang setelah dinyatakan lulus.</p>',
            ],
            [
                'judul' => 'Persyaratan & dokumen pendaftaran',
                'periode' => '2025/2026',
                'jenis' => 'Persyaratan santri baru',
                'isi_html' => '<p>Siapkan pindaian KTP wali, Kartu Keluarga (KK), pas foto terbaru, akta kelahiran, dan ijazah atau surat keterangan lulus pendidikan terakhir dalam format gambar.</p>',
            ],
            [
                'judul' => 'Jadwal dan pelaksanaan tes seleksi',
                'periode' => '2025/2026',
                'jenis' => 'Jadwal seleksi',
                'isi_html' => '<p>Materi tes meliputi Membaca Al-Qur\'an, Hafalan Surat Pendek, Menulis Arab, dan Pengetahuan Agama Islam Dasar.</p>',
            ],
            [
                'judul' => 'Rincian biaya pendidikan',
                'periode' => '2025/2026',
                'jenis' => 'Biaya pendidikan',
                'isi_html' => '<p>Biaya pendaftaran awal pesantren Rp 1.000.000 dan biaya administrasi pendaftaran ulang reguler Rp 2.000.000.</p>',
            ],
            [
                'judul' => 'Panduan pendaftaran ulang',
                'periode' => '2025/2026',
                'jenis' => 'Panduan pendaftaran',
                'isi_html' => '<p>Santri yang lulus tes dapat mengakses halaman pendaftaran ulang untuk mengunggah dokumen persyaratan beserta bukti transfer pembayaran.</p>',
            ],
        ];

        foreach ($informasiItems as $info) {
            InformasiPendaftaran::query()->firstOrCreate(['judul' => $info['judul']], $info);
        }

        $biayaItems = [
            ['periode' => '2025/2026', 'untuk' => 'Pesantren', 'nominal' => 1000000],
            ['periode' => '2025/2026', 'untuk' => 'Pendaftaran ulang reguler', 'nominal' => 2000000],
            ['periode' => '2024/2025', 'untuk' => 'Pesantren', 'nominal' => 1000000],
            ['periode' => '2024/2025', 'untuk' => 'Pendaftaran ulang reguler', 'nominal' => 2000000],
        ];

        foreach ($biayaItems as $biaya) {
            BiayaPendaftaran::query()->firstOrCreate(
                ['periode' => $biaya['periode'], 'untuk' => $biaya['untuk']],
                ['nominal' => $biaya['nominal']]
            );
        }

        if (PendaftaranAwal::query()->count() === 0) {
            $pendaftar1 = PendaftaranAwal::query()->create([
                'nama_wali' => 'Wali pendaftar 1',
                'no_whatsapp' => '081234567890',
                'nama_santri' => 'Pendaftar 1',
                'tanggal_lahir' => '2012-05-14',
                'unit_pendidikan' => 'SMP',
                'pas_foto_path' => '/assets/images/santri-hall.jpg',
                'pas_foto_name' => 'pas-foto-1.jpg',
            ]);

            TesSeleksi::query()->create([
                'pendaftaran_awal_id' => $pendaftar1->id,
                'membaca' => 100,
                'hafalan' => 100,
                'menulis' => 100,
                'pengetahuan' => 100,
                'status' => 'Lulus dengan sempurna',
            ]);

            $pendaftar2 = PendaftaranAwal::query()->create([
                'nama_wali' => 'Wali pendaftar 2',
                'no_whatsapp' => '081298765432',
                'nama_santri' => 'Pendaftar 2',
                'tanggal_lahir' => '2012-08-22',
                'unit_pendidikan' => 'SMP',
                'pas_foto_path' => '/assets/images/santri-hall.jpg',
                'pas_foto_name' => 'pas-foto-2.jpg',
            ]);

            TesSeleksi::query()->create([
                'pendaftaran_awal_id' => $pendaftar2->id,
                'status' => 'Belum dinilai',
            ]);

            $ulang1 = PendaftaranUlang::query()->create([
                'pendaftaran_awal_id' => $pendaftar1->id,
                'nama_wali' => 'Wali pendaftar 1',
                'no_whatsapp' => '081234567890',
                'nama_santri' => 'Pendaftar 1',
                'tanggal_lahir' => '2012-05-14',
                'unit_pendidikan' => 'SMP',
                'ktp_path' => '/assets/images/santri-hall.jpg',
                'ktp_name' => 'ktp-wali-1.jpg',
                'kk_path' => '/assets/images/santri-hall.jpg',
                'kk_name' => 'kk-wali-1.jpg',
                'pas_foto_path' => '/assets/images/santri-hall.jpg',
                'pas_foto_name' => 'pas-foto-1.jpg',
                'akta_path' => '/assets/images/santri-hall.jpg',
                'akta_name' => 'akta-1.jpg',
                'ijazah_path' => '/assets/images/santri-hall.jpg',
                'ijazah_name' => 'ijazah-1.jpg',
                'bukti_pembayaran_path' => '/assets/images/santri-hall.jpg',
                'bukti_pembayaran_name' => 'bukti-1.jpg',
                'status_konfirmasi' => 'Menunggu konfirmasi',
                'status_pembayaran' => 'Menunggak',
            ]);

            RiwayatPembayaran::query()->create([
                'pendaftaran_ulang_id' => $ulang1->id,
                'nominal' => 1000000,
                'tunggakan' => 1000000,
                'tanggal_pembayaran' => '12 Maret 2025',
                'status_konfirmasi' => 'Menunggak',
                'bukti_path' => '/assets/images/santri-hall.jpg',
                'bukti_name' => 'bukti-cicilan-1.jpg',
            ]);
        }
    }
}
