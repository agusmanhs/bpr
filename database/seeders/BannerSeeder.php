<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title'       => 'Wujudkan Impian Anda Bersama BPR DAN',
                'subtitle'    => 'Kredit Cepat, Bunga Ringan',
                'description' => 'Nikmati kemudahan pinjaman dengan proses cepat dan bunga kompetitif. Kami siap membantu Anda meraih impian.',
                'button_text' => 'Ajukan Kredit',
                'button_url'  => '#produk',
                'image'       => null,
                'is_active'   => true,
                'order'       => 1,
            ],
            [
                'title'       => 'Tabungan Aman & Menguntungkan',
                'subtitle'    => 'Bunga Kompetitif, Dijamin LPS',
                'description' => 'Simpan uang Anda di BPR DAN dan nikmati bunga tabungan yang kompetitif. Dana Anda dijamin oleh Lembaga Penjamin Simpanan.',
                'button_text' => 'Buka Tabungan',
                'button_url'  => '#produk',
                'image'       => null,
                'is_active'   => true,
                'order'       => 2,
            ],
            [
                'title'       => 'Deposito Imbal Hasil Tinggi',
                'subtitle'    => 'Investasi Aman & Terjamin',
                'description' => 'Tempatkan dana Anda dalam deposito berjangka BPR DAN dengan suku bunga menarik dan keamanan terjamin.',
                'button_text' => 'Lihat Produk',
                'button_url'  => '#produk',
                'image'       => null,
                'is_active'   => true,
                'order'       => 3,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }
    }
}
