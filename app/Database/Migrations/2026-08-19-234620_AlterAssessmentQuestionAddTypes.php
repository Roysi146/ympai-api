<?php

namespace App\Database\Migrations;

use CodeIgniter\Migration;

class AlterAssessmentQuestionAddTypes extends Migration
{
    public function up()
    {
        $fields = [
            'kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'id_soal',
            ],
            'jenis_tes' => [
                'type'       => 'ENUM',
                'constraint' => ['dass', 'ptsd'],
                'default'    => 'dass',
                'after'      => 'teks_soal',
            ],
            'target_usia' => [
                'type'       => 'ENUM',
                'constraint' => ['dewasa', 'remaja', 'semua'],
                'default'    => 'semua',
                'after'      => 'jenis_tes',
            ],
        ];

        $this->forge->addColumn('assessment_question', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('assessment_question', ['kategori', 'jenis_tes', 'target_usia']);
    }
}