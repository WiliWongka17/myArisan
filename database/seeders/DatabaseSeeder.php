<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Test User for easy login
        $user = User::where('email', 'test@example.com')->first();
        if (!$user) {
            User::factory()->create([
                'name' => 'Admin Arisan',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        // 2. Create Arisan groups
        $arisan1 = \App\Models\Arisan::create([
            'nama_arisan' => 'Arisan Emas Bulanan RT 03',
            'deskripsi' => 'Arisan bulanan dengan hadiah emas logam mulia 1 gram untuk mempererat silaturahmi warga RT 03.',
            'nominal_iuran' => 150000,
            'tanggal_mulai' => '2026-01-10',
            'status' => 'aktif',
        ]);

        $arisan2 = \App\Models\Arisan::create([
            'nama_arisan' => 'Arisan Sembako Ibu-Ibu',
            'deskripsi' => 'Arisan sembako mingguan untuk kebutuhan dapur menjelang hari raya.',
            'nominal_iuran' => 50000,
            'tanggal_mulai' => '2026-02-15',
            'status' => 'aktif',
        ]);

        $arisan3 = \App\Models\Arisan::create([
            'nama_arisan' => 'Arisan Motor Honda Beat',
            'deskripsi' => 'Kelompok arisan sepeda motor periode 2024-2026.',
            'nominal_iuran' => 500000,
            'tanggal_mulai' => '2024-05-01',
            'status' => 'selesai',
        ]);

        // 3. Create Participants
        $peserta1 = \App\Models\Peserta::create([
            'nama' => 'Ibu Ani Wijaya',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Kenanga No. 12, RT 03/RW 01',
        ]);

        $peserta2 = \App\Models\Peserta::create([
            'nama' => 'Ibu Siti Rahma',
            'no_telepon' => '081398765432',
            'alamat' => 'Jl. Mawar No. 4, RT 03/RW 01',
        ]);

        $peserta3 = \App\Models\Peserta::create([
            'nama' => 'Bapak Budi Santoso',
            'no_telepon' => '085712345678',
            'alamat' => 'Jl. Dahlia No. 18, RT 02/RW 01',
        ]);

        $peserta4 = \App\Models\Peserta::create([
            'nama' => 'Bapak Joko Susilo',
            'no_telepon' => '089988887777',
            'alamat' => 'Jl. Anggrek No. 9, RT 03/RW 01',
        ]);

        $peserta5 = \App\Models\Peserta::create([
            'nama' => 'Ibu Hajah Ratna',
            'no_telepon' => '081122334455',
            'alamat' => 'Jl. Melati No. 2, RT 01/RW 01',
        ]);

        // 4. Enroll Participants in Arisans (Pivot Table)
        $arisan1->pesertas()->attach([$peserta1->id, $peserta2->id, $peserta3->id, $peserta5->id]);
        $arisan2->pesertas()->attach([$peserta1->id, $peserta2->id, $peserta4->id]);
        $arisan3->pesertas()->attach([$peserta3->id, $peserta4->id, $peserta5->id]);

        // 5. Seed Payments
        \App\Models\Pembayaran::create([
            'arisan_id' => $arisan1->id,
            'peserta_id' => $peserta1->id,
            'tanggal_bayar' => '2026-05-10',
            'jumlah_bayar' => 150000,
            'status_pembayaran' => 'lunas',
        ]);

        \App\Models\Pembayaran::create([
            'arisan_id' => $arisan1->id,
            'peserta_id' => $peserta2->id,
            'tanggal_bayar' => '2026-05-12',
            'jumlah_bayar' => 150000,
            'status_pembayaran' => 'lunas',
        ]);

        \App\Models\Pembayaran::create([
            'arisan_id' => $arisan2->id,
            'peserta_id' => $peserta1->id,
            'tanggal_bayar' => '2026-05-15',
            'jumlah_bayar' => 50000,
            'status_pembayaran' => 'lunas',
        ]);

        \App\Models\Pembayaran::create([
            'arisan_id' => $arisan2->id,
            'peserta_id' => $peserta4->id,
            'tanggal_bayar' => '2026-05-16',
            'jumlah_bayar' => 50000,
            'status_pembayaran' => 'lunas',
        ]);
    }
}
