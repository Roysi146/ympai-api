<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KelurahanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_kelurahan' => 'Kelurahan Menteng',
                'alamat'         => 'GDC, Jl. Gardenia Raya No.depan, lapangan, Kec. Sukmajaya, Kota Depok, Jawa Barat',
                'jumlah_program' => 5,
                'jumlah_anggota' => 200,
                'latitude'       => -6.4168000,
                'longitude'      => 106.8309000,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'nama_kelurahan' => 'Kelurahan Depok',
                'alamat'         => 'Jl. Margonda Raya No. 12, Kec. Pancoran Mas, Kota Depok, Jawa Barat',
                'jumlah_program' => 3,
                'jumlah_anggota' => 120,
                'latitude'       => -6.4024844,
                'longitude'      => 106.8321123,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'nama_kelurahan' => 'Kelurahan Sukmajaya',
                'alamat'         => 'Jl. Raya Tole Situngkir No. 45, Kec. Sukmajaya, Kota Depok, Jawa Barat',
                'jumlah_program' => 8,
                'jumlah_anggota' => 350,
                'latitude'       => -6.3989120,
                'longitude'      => 106.8451200,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'nama_kelurahan' => 'Kelurahan Beji',
                'alamat'         => 'Jl. Beji Timur No. 8, Kec. Beji, Kota Depok, Jawa Barat',
                'jumlah_program' => 4,
                'jumlah_anggota' => 180,
                'latitude'       => -6.3721000,
                'longitude'      => 106.8213000,
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('kelurahan')->insertBatch($data);
    }
}