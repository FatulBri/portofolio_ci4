<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterBiodataTableAddCVFields extends Migration
{
    public function up()
    {
        $fields = [
            'agama' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'jenis_kelamin',
            ],
            'status_perkawinan' => [
                'type'       => 'ENUM',
                'constraint' => ['Belum Menikah', 'Menikah', 'Cerai Hidup', 'Cerai Mati'],
                'null'       => true,
                'after'      => 'agama',
            ],
            'pendidikan_terakhir' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'status_perkawinan',
            ],
            'pengalaman_kerja' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'pendidikan_terakhir',
            ],
            'skill' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'pengalaman_kerja',
            ],
            'hobi' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'skill',
            ],
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'hobi',
            ],
        ];

        $this->forge->addColumn('biodata', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('biodata', ['agama', 'status_perkawinan', 'pendidikan_terakhir', 'pengalaman_kerja', 'skill', 'hobi', 'foto']);
    }
}
