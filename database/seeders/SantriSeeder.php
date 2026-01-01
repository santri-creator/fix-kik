<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SantriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Santri::create([
    'nis' => '123456',
    'nama' => 'Santri Keren',
    'password' => bcrypt('rahasia'),
    'kelas' => '10-A',
    'nilai_rata_rata' => 90,
    'poin_pelanggaran' => 5,
    'tagihan_spp' => 500000,
    'status_pembayaran' => 'Lunas'
    ]);
    }
}
