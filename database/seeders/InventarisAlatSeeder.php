<?php

namespace Database\Seeders;

use App\Models\AlatKebersihan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InventarisAlatSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_alat' => 'Sapu Lantai', 'jenis' => 'Alat Kebersihan Manual', 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Gudang Lantai 1'],
            ['nama_alat' => 'Pel Lantai', 'jenis' => 'Alat Kebersihan Manual', 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Gudang Lantai 1'],
            ['nama_alat' => 'Vacuum Cleaner', 'jenis' => 'Alat Elektronik', 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Ruang Peralatan Lantai 2'],
            ['nama_alat' => 'Ember', 'jenis' => 'Alat Kebersihan Manual', 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Gudang Lantai 1'],
            ['nama_alat' => 'Lap Microfiber', 'jenis' => 'Alat Kebersihan Manual', 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Lemari Pantry Lantai 2'],
            ['nama_alat' => 'Tempat Sampah', 'jenis' => 'Sarana Kebersihan', 'kondisi' => 'Rusak Ringan', 'lokasi_penyimpanan' => 'Lobby Utama'],
            ['nama_alat' => 'Kemoceng', 'jenis' => 'Alat Kebersihan Manual', 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Gudang Lantai 1'],
            ['nama_alat' => 'Cairan Pembersih', 'jenis' => 'Bahan Habis Pakai', 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Gudang Bahan Kimia'],
            ['nama_alat' => 'Sarung Tangan', 'jenis' => 'Alat Pelindung Diri', 'kondisi' => 'Baik', 'lokasi_penyimpanan' => 'Lemari APD Lantai 1'],
            ['nama_alat' => 'Wiper Kaca', 'jenis' => 'Alat Kebersihan Manual', 'kondisi' => 'Rusak Berat', 'lokasi_penyimpanan' => 'Ruang Peralatan Lantai 3'],
        ];

        foreach ($items as $item) {
            $item['gambar'] = $this->buatGambarPlaceholder($item['nama_alat']);
            AlatKebersihan::create($item);
        }
    }

    private function buatGambarPlaceholder(string $namaAlat): string
    {
        $width = 400;
        $height = 300;

        $image = imagecreatetruecolor($width, $height);
        $background = imagecolorallocate($image, 0x00, 0x33, 0x68);
        $textColor = imagecolorallocate($image, 0xFF, 0xFF, 0xFF);
        imagefill($image, 0, 0, $background);

        $font = 5;
        $text = $namaAlat;
        $textWidth = imagefontwidth($font) * strlen($text);
        $x = (int) (($width - $textWidth) / 2);
        $y = (int) (($height - imagefontheight($font)) / 2);
        imagestring($image, $font, max($x, 10), $y, $text, $textColor);

        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        imagedestroy($image);

        $path = 'alat_kebersihan/' . Str::slug($namaAlat) . '-' . Str::random(6) . '.png';
        Storage::disk('public')->put($path, $imageData);

        return $path;
    }
}
