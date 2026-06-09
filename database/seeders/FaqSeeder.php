<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'question'  => 'Apa itu BPR dan apa bedanya dengan bank umum?',
                'answer'    => 'Bank Perkreditan Rakyat (BPR) adalah lembaga keuangan bank yang menerima simpanan hanya dalam bentuk deposito berjangka, tabungan, dan bentuk lainnya yang dipersamakan. BPR lebih fokus melayani masyarakat dan UMKM di tingkat lokal dengan proses yang lebih cepat dan fleksibel dibandingkan bank umum.',
                'category'  => 'umum',
                'is_active' => true,
                'order'     => 1,
            ],
            [
                'question'  => 'Apakah simpanan di BPR DAN aman?',
                'answer'    => 'Ya, simpanan di BPR DAN dijamin oleh Lembaga Penjamin Simpanan (LPS) hingga Rp 2 Miliar per nasabah per bank. BPR DAN juga diawasi oleh Otoritas Jasa Keuangan (OJK), sehingga keamanan dana nasabah terjamin.',
                'category'  => 'umum',
                'is_active' => true,
                'order'     => 2,
            ],
            [
                'question'  => 'Berapa setoran awal untuk membuka tabungan?',
                'answer'    => 'Setoran awal untuk membuka tabungan di BPR DAN sangat terjangkau. Untuk Tabungan Umum, setoran awal minimal Rp 50.000. Silakan kunjungi kantor kami atau hubungi customer service untuk informasi lebih lengkap.',
                'category'  => 'tabungan',
                'is_active' => true,
                'order'     => 3,
            ],
            [
                'question'  => 'Apa saja persyaratan mengajukan kredit?',
                'answer'    => 'Persyaratan umum pengajuan kredit: fotokopi KTP pemohon dan pasangan, fotokopi Kartu Keluarga, fotokopi buku nikah (jika sudah menikah), slip gaji atau bukti penghasilan, fotokopi agunan (SHM/BPKB/dll), dan pas foto terbaru. Persyaratan dapat berbeda tergantung jenis kredit yang diajukan.',
                'category'  => 'kredit',
                'is_active' => true,
                'order'     => 4,
            ],
            [
                'question'  => 'Berapa lama proses pengajuan kredit?',
                'answer'    => 'Proses pengajuan kredit di BPR DAN relatif cepat. Setelah dokumen lengkap diterima, proses analisis dan persetujuan biasanya memakan waktu 3–7 hari kerja. Untuk kredit dengan plafon lebih besar mungkin memerlukan waktu lebih lama untuk proses appraisal agunan.',
                'category'  => 'kredit',
                'is_active' => true,
                'order'     => 5,
            ],
            [
                'question'  => 'Berapa minimal penempatan deposito?',
                'answer'    => 'Minimal penempatan deposito di BPR DAN adalah Rp 1.000.000 (satu juta rupiah). Semakin besar nominal dan semakin panjang jangka waktu deposito, bunga yang ditawarkan semakin kompetitif.',
                'category'  => 'deposito',
                'is_active' => true,
                'order'     => 6,
            ],
            [
                'question'  => 'Bagaimana cara menghubungi BPR DAN?',
                'answer'    => 'Anda dapat menghubungi BPR DAN melalui: telepon di nomor yang tertera di website, WhatsApp untuk layanan cepat, email ke info@bprdan.co.id, atau langsung mengunjungi kantor kami pada jam operasional Senin–Jumat 08.00–15.00 dan Sabtu 08.00–12.00.',
                'category'  => 'umum',
                'is_active' => true,
                'order'     => 7,
            ],
            [
                'question'  => 'Apakah BPR DAN memiliki layanan online?',
                'answer'    => 'BPR DAN terus mengembangkan layanan digitalnya. Saat ini Anda dapat mengakses informasi produk dan mengajukan konsultasi melalui website dan WhatsApp kami. Untuk transaksi perbankan, silakan kunjungi kantor kami langsung.',
                'category'  => 'umum',
                'is_active' => true,
                'order'     => 8,
            ],
        ];

        foreach ($items as $item) {
            Faq::create($item);
        }
    }
}
