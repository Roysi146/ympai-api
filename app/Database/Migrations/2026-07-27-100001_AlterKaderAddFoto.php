<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterKaderAddFoto extends Migration
{
    public function up()
    {
        $this->forge->addColumn('kader', [
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'nama',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('kader', 'foto');
    }
}
