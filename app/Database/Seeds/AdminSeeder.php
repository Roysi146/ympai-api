<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->table('admin')->truncate();
        $this->db->table('admin')->insert([
            'nama_admin' => 'Admin YMPAI',
            'username'   => 'admin',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT), // ganti nanti, ini cuma dummy testing
            'role'       => 'superadmin',
        ]);
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
