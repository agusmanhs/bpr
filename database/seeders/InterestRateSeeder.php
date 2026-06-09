<?php

namespace Database\Seeders;

use App\Models\InterestRate;
use Illuminate\Database\Seeder;

class InterestRateSeeder extends Seeder
{
    public function run(): void
    {
        $rates = [
            // Tabungan
            ['type'=>'tabungan','name'=>'Tabungan Umum',   'period'=>null,'rate'=>3.50,'description'=>'Bunga per tahun','is_active'=>true,'order'=>1],
            ['type'=>'tabungan','name'=>'Tabungan Rencana', 'period'=>null,'rate'=>5.00,'description'=>'Bunga per tahun','is_active'=>true,'order'=>2],
            // Deposito
            ['type'=>'deposito','name'=>'Deposito 1 Bulan', 'period'=>'1 Bulan', 'rate'=>5.50,'description'=>null,'is_active'=>true,'order'=>3],
            ['type'=>'deposito','name'=>'Deposito 3 Bulan', 'period'=>'3 Bulan', 'rate'=>6.00,'description'=>null,'is_active'=>true,'order'=>4],
            ['type'=>'deposito','name'=>'Deposito 6 Bulan', 'period'=>'6 Bulan', 'rate'=>6.50,'description'=>null,'is_active'=>true,'order'=>5],
            ['type'=>'deposito','name'=>'Deposito 12 Bulan','period'=>'12 Bulan','rate'=>7.00,'description'=>null,'is_active'=>true,'order'=>6],
            // Kredit
            ['type'=>'kredit','name'=>'Kredit Modal Usaha',       'period'=>'s.d. 60 Bulan', 'rate'=>12.00,'description'=>'Flat per tahun','is_active'=>true,'order'=>7],
            ['type'=>'kredit','name'=>'Kredit Kepemilikan Rumah', 'period'=>'s.d. 180 Bulan','rate'=>9.00, 'description'=>'Anuitas per tahun','is_active'=>true,'order'=>8],
            ['type'=>'kredit','name'=>'Kredit Multiguna',         'period'=>'s.d. 36 Bulan', 'rate'=>14.00,'description'=>'Flat per tahun','is_active'=>true,'order'=>9],
        ];

        foreach ($rates as $rate) {
            InterestRate::create($rate);
        }
    }
}
