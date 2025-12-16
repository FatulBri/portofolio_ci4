<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengalamanKerjaTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'biodata_cv_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'nama_perusahaan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => false,
            ],
            'jabatan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => false,
            ],
            'periode_mulai' => [
                'type' => 'DATE',
                'null' => false,
            ],
            'periode_selesai' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'deskripsi_pekerjaan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'pencapaian' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('biodata_cv_id', 'biodata_cv', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pengalaman_kerja');
    }

    public function down()
    {
        $this->forge->dropTable('pengalaman_kerja');
    }
}
