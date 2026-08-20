<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama_wilayah' => 'Medan'],
            ['nama_wilayah' => 'Cilegon'],
            ['nama_wilayah' => 'Tangerang'],
            ['nama_wilayah' => 'Depok'],
            ['nama_wilayah' => 'Yogyakarta'],
            ['nama_wilayah' => 'Surabaya'],
            ['nama_wilayah' => 'Bali'],
        ];

        // Kosongkan dulu supaya seeder aman dijalankan berkali-kali tanpa duplikat
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('wilayah')->truncate();
        $this->db->table('wilayah')->insertBatch($data);
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
