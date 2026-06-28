<?php

namespace Database\Seeders;

use App\Models\Kir;
use App\Models\KibTanah;
use App\Models\KibMesin;
use App\Models\KibGedung;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class KirSeeder extends Seeder
{
    public function run(): void
    {
        $tanah = KibTanah::pluck('id')->toArray();
        $mesin = KibMesin::pluck('id')->toArray();
        $gedung = KibGedung::pluck('id')->toArray();

        $data = [
            [
                'tanah_id' => null,
                'gedung_id' => $gedung[0] ?? null,
                'mesin_id' => null,
                'nama_barang' => 'Inventaris Ruang Pelayanan Kecamatan',
                'kode_barang' => 'KIR-2024-001',
                'tanggal_perolehan' => '2024-01-15',
                'lokasi' => 'Lantai 1 Gedung Kantor Kecamatan Bandung Kidul',
                'kondisi' => 'baik',
                'jumlah' => 15,
                'nilai_perolehan' => 125000000.00,
                'gambar' => null,
            ],
            [
                'tanah_id' => null,
                'gedung_id' => $gedung[0] ?? null,
                'mesin_id' => $mesin[2] ?? null,
                'nama_barang' => 'Inventaris Ruang Komputer dan Server',
                'kode_barang' => 'KIR-2024-002',
                'tanggal_perolehan' => '2024-05-20',
                'lokasi' => 'Lantai 2 Gedung Kantor Kecamatan Bandung Kidul',
                'kondisi' => 'baik',
                'jumlah' => 10,
                'nilai_perolehan' => 225000000.00,
                'gambar' => null,
            ],
            [
                'tanah_id' => null,
                'gedung_id' => $gedung[0] ?? null,
                'mesin_id' => null,
                'nama_barang' => 'Inventaris Ruang Arsip dan Dokumentasi',
                'kode_barang' => 'KIR-2024-003',
                'tanggal_perolehan' => '2024-03-10',
                'lokasi' => 'Lantai 1 Gedung Kantor Kecamatan Bandung Kidul',
                'kondisi' => 'baik',
                'jumlah' => 8,
                'nilai_perolehan' => 85000000.00,
                'gambar' => null,
            ],
            [
                'tanah_id' => $tanah[1] ?? null,
                'gedung_id' => null,
                'mesin_id' => null,
                'nama_barang' => 'Inventaris Lapangan Serbaguna Kujangsari',
                'kode_barang' => 'KIR-2024-004',
                'tanggal_perolehan' => '2024-02-20',
                'lokasi' => 'Jl. Kujangsari No. 12, Kel. Kujangsari',
                'kondisi' => 'baik',
                'jumlah' => 20,
                'nilai_perolehan' => 175000000.00,
                'gambar' => null,
            ],
            [
                'tanah_id' => null,
                'gedung_id' => null,
                'mesin_id' => $mesin[0] ?? null,
                'nama_barang' => 'Inventaris Kendaraan Dinas Operasional',
                'kode_barang' => 'KIR-2024-005',
                'tanggal_perolehan' => '2024-04-10',
                'lokasi' => 'Garasi Kantor Kecamatan Bandung Kidul',
                'kondisi' => 'baik',
                'jumlah' => 1,
                'nilai_perolehan' => 485000000.00,
                'gambar' => null,
            ],
        ];

        foreach ($data as $item) {
            $kir = Kir::create($item);

            $qrData = url('/kir/' . $kir->id);
            $qrName = 'qr_' . time() . '_' . $kir->id . '.svg';
            $qrPath = 'qrcodes/' . $qrName;

            try {
                $qrImage = QrCode::format('svg')->size(300)->generate($qrData);
                Storage::disk('public')->put($qrPath, $qrImage);
                $kir->update(['gambar_qr' => $qrPath]);
            } catch (\Exception $e) {
                $kir->update(['gambar_qr' => null]);
            }
        }
    }
}
