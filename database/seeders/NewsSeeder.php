<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title'        => 'BPR DAN Raih Penghargaan Bank Perkreditan Rakyat Terbaik 2024',
                'excerpt'      => 'BPR DAN berhasil meraih penghargaan bergengsi sebagai Bank Perkreditan Rakyat terbaik dalam layanan nasabah.',
                'content'      => "BPR DAN dengan bangga mengumumkan keberhasilan meraih penghargaan Bank Perkreditan Rakyat Terbaik 2024 dalam kategori Pelayanan Nasabah Terbaik.\n\nPenghargaan ini diberikan atas komitmen BPR DAN dalam memberikan layanan keuangan yang berkualitas, inovatif, dan terpercaya kepada masyarakat.\n\nDirektur Utama BPR DAN menyampaikan rasa terima kasih kepada seluruh nasabah atas kepercayaan yang diberikan selama ini. Penghargaan ini menjadi motivasi untuk terus meningkatkan kualitas layanan.\n\nKe depan, BPR DAN berkomitmen untuk terus berinovasi dalam memberikan produk dan layanan keuangan yang semakin baik bagi masyarakat.",
                'author'       => 'Tim Redaksi BPR DAN',
                'category'     => 'berita',
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views'        => 142,
            ],
            [
                'title'        => 'Promo Deposito Spesial: Bunga Hingga 7,5% Per Tahun',
                'excerpt'      => 'Dapatkan penawaran spesial deposito berjangka dengan bunga hingga 7,5% per tahun untuk penempatan minimal Rp 10 Juta.',
                'content'      => "Dalam rangka menyambut tahun baru, BPR DAN menghadirkan promo spesial deposito dengan bunga yang sangat kompetitif.\n\nPromo ini berlaku untuk penempatan deposito berjangka 12 bulan dengan minimal penempatan Rp 10.000.000.\n\nBunga yang ditawarkan mencapai 7,5% per tahun, jauh lebih tinggi dibandingkan rata-rata bunga deposito bank umum.\n\nPromo terbatas hanya sampai dengan akhir bulan ini. Segera kunjungi kantor BPR DAN terdekat atau hubungi kami untuk informasi lebih lanjut.",
                'author'       => 'Tim Marketing BPR DAN',
                'category'     => 'promo',
                'is_published' => true,
                'published_at' => now()->subDays(10),
                'views'        => 287,
            ],
            [
                'title'        => 'Tips Mengelola Keuangan Keluarga dengan Bijak',
                'excerpt'      => 'Pelajari cara mengelola keuangan keluarga secara bijak agar keuangan Anda selalu sehat dan impian dapat terwujud.',
                'content'      => "Mengelola keuangan keluarga dengan baik adalah kunci untuk mencapai kebebasan finansial. Berikut beberapa tips yang dapat Anda terapkan:\n\n1. Buat Anggaran Bulanan\nCatat semua pemasukan dan pengeluaran setiap bulan. Kategorikan pengeluaran menjadi kebutuhan primer, sekunder, dan tersier.\n\n2. Sisihkan untuk Tabungan Terlebih Dahulu\nTerapkan prinsip 'bayar diri sendiri terlebih dahulu'. Sisihkan minimal 10-20% penghasilan untuk tabungan sebelum membayar kebutuhan lain.\n\n3. Buat Dana Darurat\nSiapkan dana darurat minimal 3-6 kali pengeluaran bulanan. Simpan di tabungan yang mudah diakses.\n\n4. Investasikan Sebagian Penghasilan\nSetelah kebutuhan terpenuhi dan dana darurat cukup, mulailah berinvestasi untuk masa depan.\n\nBPR DAN siap menjadi mitra keuangan Anda dalam perjalanan menuju kebebasan finansial.",
                'author'       => 'Tim Edukasi BPR DAN',
                'category'     => 'edukasi',
                'is_published' => true,
                'published_at' => now()->subDays(15),
                'views'        => 391,
            ],
        ];

        foreach ($items as $item) {
            News::create($item);
        }
    }
}
