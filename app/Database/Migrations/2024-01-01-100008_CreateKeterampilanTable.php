<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKeterampilanTable extends Migration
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
            'hard_skills' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'soft_skills' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'bahasa' => [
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
        $this->forge->createTable('keterampilan');
    }

    public function down()
    {
        $this->forge->dropTable('keterampilan');
    }
}
