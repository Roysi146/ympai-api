<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KaderSeeder extends Seeder
{
    public function run()
    {
        // Ambil id_admin dan mapping nama_wilayah -> id_wilayah
        // Pastikan AdminSeeder dan WilayahSeeder sudah dijalankan lebih dulu
        $admin = $this->db->table('admin')->get()->getRowArray();

        if (! $admin) {
            echo "Belum ada data admin. Jalankan dulu: php spark db:seed AdminSeeder\n";
            return;
        }

        $wilayahList = $this->db->table('wilayah')->get()->getResultArray();

        if (empty($wilayahList)) {
            echo "Belum ada data wilayah. Jalankan dulu: php spark db:seed WilayahSeeder\n";
            return;
        }

        // Bikin mapping nama_wilayah => id_wilayah biar gampang dipanggil
        $wilayahMap = [];
        foreach ($wilayahList as $w) {
            $wilayahMap[$w['nama_wilayah']] = $w['id_wilayah'];
        }

        $namaDummy = [
            'Mamang Sumamang', 'Siti Aminah', 'Budi Santoso', 'Dewi Lestari',
            'Rudi Hartono', 'Ani Wijaya', 'Joko Prasetyo', 'Rina Marlina',
        ];

        $data       = [];
        $wilayahKey = array_keys($wilayahMap);
        $totalWilayah = count($wilayahKey);

        foreach ($namaDummy as $i => $nama) {
            $wilayah = $wilayahKey[$i % $totalWilayah]; // sebar merata ke tiap wilayah

            $data[] = [
                'created_by'   => $admin['id_admin'],
                'nama'         => $nama,
                'foto'         => null, // belum ada foto asli, frontend pakai placeholder dulu
                'id_wilayah'   => $wilayahMap[$wilayah],
                'status_aktif' => 'Aktif',
            ];
        }

        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('kader')->truncate();
        $this->db->table('kader')->insertBatch($data);
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
