<?php

namespace Database\Seeders;

use App\Models\KibMesin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $mesinIds = KibMesin::pluck('id')->toArray();

        if (empty($mesinIds)) {
            return;
        }

        $data = [
            [
                'mesin_id' => $mesinIds[0],
                'nama_pihak1' => 'Dr. H. Ahmad Fauzi, S.Sos., M.Si.',
                'nip_pihak1' => '19750312 200312 1 005',
                'jabatan_pihak1' => 'Camat Bandung Kidul',
                'nama_pihak2' => 'PT. Maju Motor Indonesia',
                'nip_pihak2' => '02.123.456.7-789.000',
                'jabatan_pihak2' => 'Direktur Pemasaran',
                'tanggal' => '2024-04-10',
                'jumlah' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mesin_id' => $mesinIds[1] ?? $mesinIds[0],
                'nama_pihak1' => 'Dedi Hermawan, S.E.',
                'nip_pihak1' => '19820625 200604 1 010',
                'jabatan_pihak1' => 'Sekretaris Kecamatan Bandung Kidul',
                'nama_pihak2' => 'CV. Sinar Motor',
                'nip_pihak2' => '03.789.123.4-567.000',
                'jabatan_pihak2' => 'Manajer Penjualan',
                'tanggal' => '2024-04-15',
                'jumlah' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mesin_id' => $mesinIds[2] ?? $mesinIds[0],
                'nama_pihak1' => 'Rina Marlina, S.Kom., M.T.',
                'nip_pihak1' => '19851110 200812 2 008',
                'jabatan_pihak1' => 'Kepala Sub Bagian Umum dan Kepegawaian',
                'nama_pihak2' => 'PT. Techno Solusi Indonesia',
                'nip_pihak2' => '05.456.789.0-123.000',
                'jabatan_pihak2' => 'Project Manager',
                'tanggal' => '2024-05-20',
                'jumlah' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mesin_id' => $mesinIds[3] ?? $mesinIds[0],
                'nama_pihak1' => 'Agus Supriyadi, S.E.',
                'nip_pihak1' => '19800715 200312 1 012',
                'jabatan_pihak1' => 'Kepala Sub Bagian Perencanaan dan Keuangan',
                'nama_pihak2' => 'CV. Mitra Usaha Bersama',
                'nip_pihak2' => '06.789.012.3-456.000',
                'jabatan_pihak2' => 'Direktur Utama',
                'tanggal' => '2024-06-01',
                'jumlah' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mesin_id' => $mesinIds[4] ?? $mesinIds[0],
                'nama_pihak1' => 'Yanti Nurhayati, A.Md.',
                'nip_pihak1' => '19900220 201406 2 006',
                'jabatan_pihak1' => 'Staf Sub Bagian Umum',
                'nama_pihak2' => 'PT. Elektronik Global Mandiri',
                'nip_pihak2' => '07.890.123.4-567.000',
                'jabatan_pihak2' => 'Sales Manager',
                'tanggal' => '2024-07-15',
                'jumlah' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('beritas')->insert($data);
    }
}
