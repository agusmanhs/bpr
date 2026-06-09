<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Identitas
            'site_name'        => 'BPR DAN',
            'site_tagline'     => 'Mitra Keuangan Terpercaya Anda',
            'site_description' => 'BPR DAN adalah Bank Perkreditan Rakyat yang hadir untuk melayani masyarakat dengan produk tabungan, deposito, dan kredit yang terjangkau dan mudah diakses.',

            // Kontak
            'address'          => 'Jl. Raya Utama No. 1, Kota, Provinsi',
            'phone'            => '(021) 1234-5678',
            'whatsapp'         => '6281234567890',
            'email'            => 'info@bprdan.co.id',
            'office_hours'     => 'Senin – Jumat: 08.00 – 15.00 | Sabtu: 08.00 – 12.00',
            'maps_url'         => '',

            // Media sosial
            'facebook'         => '',
            'instagram'        => '',
            'twitter'          => '',
            'youtube'          => '',
            'tiktok'           => '',

            // Legalitas
            'ojk_number'       => '',
            'lps_number'       => '',

            // SEO
            'meta_keywords'    => 'bpr, bank perkreditan rakyat, tabungan, deposito, kredit, pinjaman',
            'meta_description' => 'BPR DAN – Mitra keuangan terpercaya untuk tabungan, deposito, dan kredit dengan bunga kompetitif.',

            // Seksi Tentang Kami
            'about_image'      => '',
            'years_serving'    => '20+',
            'stat_nasabah'     => '10.000+',
            'stat_dana'        => 'Rp 50M+',
            'stat_kepuasan'    => '98%',

            // 4 poin keunggulan
            'about_poin1_judul' => 'Terpercaya',
            'about_poin1_desc'  => 'Terdaftar dan diawasi OJK',
            'about_poin2_judul' => 'Profesional',
            'about_poin2_desc'  => 'Tim berpengalaman di bidangnya',
            'about_poin3_judul' => 'Cepat & Mudah',
            'about_poin3_desc'  => 'Proses layanan yang efisien',
            'about_poin4_judul' => 'Peduli',
            'about_poin4_desc'  => 'Berorientasi pada kepuasan nasabah',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
