<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name'      => 'Budi Santoso',
                'position'  => 'Pengusaha UMKM',
                'company'   => 'Toko Elektronik Santoso',
                'content'   => 'BPR DAN sangat membantu usaha saya. Proses kredit modal usaha cepat, persyaratan tidak ribet, dan bunga kompetitif. Usaha saya berkembang pesat berkat dukungan BPR DAN.',
                'rating'    => 5,
                'is_active' => true,
                'order'     => 1,
            ],
            [
                'name'      => 'Siti Rahayu',
                'position'  => 'Ibu Rumah Tangga',
                'company'   => null,
                'content'   => 'Sudah 5 tahun menabung di BPR DAN. Pelayanannya ramah dan profesional. Saya merasa aman menyimpan uang di sini karena sudah dijamin LPS.',
                'rating'    => 5,
                'is_active' => true,
                'order'     => 2,
            ],
            [
                'name'      => 'Ahmad Fauzi',
                'position'  => 'Petani',
                'company'   => 'Kelompok Tani Maju',
                'content'   => 'Kredit pertanian dari BPR DAN sangat membantu saya membeli pupuk dan peralatan. Cicilan ringan dan sesuai musim panen. Terima kasih BPR DAN!',
                'rating'    => 5,
                'is_active' => true,
                'order'     => 3,
            ],
            [
                'name'      => 'Dewi Lestari',
                'position'  => 'Guru SD',
                'company'   => 'SDN 01',
                'content'   => 'Deposito di BPR DAN bunganya lebih tinggi dari bank besar. Uang tabungan saya berkembang lebih cepat. Sangat puas dengan layanan yang diberikan.',
                'rating'    => 4,
                'is_active' => true,
                'order'     => 4,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::create($item);
        }
    }
}
