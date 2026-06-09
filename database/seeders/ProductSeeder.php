<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'        => 'Tabungan Umum',
                'category'    => 'tabungan',
                'description' => 'Tabungan harian dengan kemudahan transaksi dan bunga kompetitif. Cocok untuk semua kalangan masyarakat.',
                'features'    => ['Setoran awal ringan','Bunga harian','Bebas biaya administrasi','Buku tabungan gratis'],
                'icon'        => 'fas fa-piggy-bank',
                'color'       => '#1a3a6e',
                'is_active'   => true,
                'order'       => 1,
            ],
            [
                'name'        => 'Tabungan Rencana',
                'category'    => 'tabungan',
                'description' => 'Tabungan berjangka untuk mewujudkan rencana Anda. Setoran rutin bulanan dengan bunga lebih tinggi.',
                'features'    => ['Setoran rutin bulanan','Bunga lebih tinggi','Asuransi jiwa gratis','Jangka waktu fleksibel'],
                'icon'        => 'fas fa-calendar-check',
                'color'       => '#c8973a',
                'is_active'   => true,
                'order'       => 2,
            ],
            [
                'name'        => 'Deposito Berjangka',
                'category'    => 'deposito',
                'description' => 'Simpanan berjangka dengan bunga tinggi dan aman. Pilihan tenor 1, 3, 6, hingga 12 bulan.',
                'features'    => ['Bunga kompetitif','Tenor fleksibel 1–12 bulan','Dapat dijadikan agunan','Dijamin LPS s.d. Rp 2 Miliar'],
                'icon'        => 'fas fa-chart-line',
                'color'       => '#1a3a6e',
                'is_active'   => true,
                'order'       => 3,
            ],
            [
                'name'        => 'Kredit Modal Usaha',
                'category'    => 'kredit',
                'description' => 'Pinjaman modal kerja untuk mengembangkan usaha Anda dengan proses cepat dan persyaratan mudah.',
                'features'    => ['Proses persetujuan cepat','Bunga kompetitif','Plafon hingga Rp 500 Juta','Jangka waktu hingga 5 tahun'],
                'icon'        => 'fas fa-briefcase',
                'color'       => '#c8973a',
                'is_active'   => true,
                'order'       => 4,
            ],
            [
                'name'        => 'Kredit Kepemilikan Rumah',
                'category'    => 'kredit',
                'description' => 'Wujudkan rumah impian Anda dengan KPR BPR DAN. Cicilan ringan dengan tenor panjang hingga 15 tahun.',
                'features'    => ['Angsuran ringan','Tenor hingga 15 tahun','Proses mudah','Bunga bersaing'],
                'icon'        => 'fas fa-home',
                'color'       => '#1a3a6e',
                'is_active'   => true,
                'order'       => 5,
            ],
            [
                'name'        => 'Kredit Multiguna',
                'category'    => 'kredit',
                'description' => 'Pinjaman serbaguna untuk berbagai kebutuhan Anda, mulai dari pendidikan hingga keperluan konsumtif.',
                'features'    => ['Persyaratan simpel','Pencairan cepat','Bunga tetap','Asuransi jiwa peminjam'],
                'icon'        => 'fas fa-hand-holding-usd',
                'color'       => '#c8973a',
                'is_active'   => true,
                'order'       => 6,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
