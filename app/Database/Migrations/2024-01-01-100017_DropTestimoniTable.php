<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropTestimoniTable extends Migration
{
    public function up()
    {
        $this->forge->dropTable('testimoni', true);
    }

    public function down()
    {
        // Recreate table if needed (optional)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_pemberi' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => false,
            ],
            'jabatan_perusahaan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'testimoni' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'foto' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'rating' => [
                'type'       => 'INT',
                'constraint' => 1,
                'null'       => false,
                'default'    => 5,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
                'default'    => 'Draft',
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
        $this->forge->createTable('testimoni');
    }
}
