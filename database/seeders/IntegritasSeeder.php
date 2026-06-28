<?php

namespace Database\Seeders;

use App\Models\KibMesin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class IntegritasSeeder extends Seeder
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
                'nama' => 'Dr. H. Ahmad Fauzi, S.Sos., M.Si.',
                'nip' => '19750312 200312 1 005',
                'jabatan' => 'Camat Bandung Kidul',
                'jumlah' => 1,
                'tanggal' => '2024-04-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mesin_id' => $mesinIds[1] ?? $mesinIds[0],
                'nama' => 'Dedi Hermawan, S.E.',
                'nip' => '19820625 200604 1 010',
                'jabatan' => 'Sekretaris Kecamatan Bandung Kidul',
                'jumlah' => 3,
                'tanggal' => '2024-04-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mesin_id' => $mesinIds[2] ?? $mesinIds[0],
                'nama' => 'Rina Marlina, S.Kom., M.T.',
                'nip' => '19851110 200812 2 008',
                'jabatan' => 'Kepala Sub Bagian Umum dan Kepegawaian',
                'jumlah' => 8,
                'tanggal' => '2024-05-20',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mesin_id' => $mesinIds[3] ?? $mesinIds[0],
                'nama' => 'Agus Supriyadi, S.E.',
                'nip' => '19800715 200312 1 012',
                'jabatan' => 'Kepala Sub Bagian Perencanaan dan Keuangan',
                'jumlah' => 2,
                'tanggal' => '2024-06-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'mesin_id' => $mesinIds[4] ?? $mesinIds[0],
                'nama' => 'Yanti Nurhayati, A.Md.',
                'nip' => '19900220 201406 2 006',
                'jabatan' => 'Staf Sub Bagian Umum',
                'jumlah' => 6,
                'tanggal' => '2024-07-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('integritas')->insert($data);
    }
}
