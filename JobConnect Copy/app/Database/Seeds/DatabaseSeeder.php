<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder utama JobConnect yang membangun keadaan siap didemokan dari nol (Pasal V.3 & plan.md bagian 8).
 */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(KategoriSeeder::class);
        $this->call(KeterampilanSeeder::class);
        $this->call(PerusahaanSeeder::class);
        $this->call(PenggunaSeeder::class);
        $this->call(LowonganSeeder::class);
        $this->call(SwipeSeeder::class);
        $this->call(MatchSeeder::class);
        $this->call(LamaranSeeder::class);
    }
}
