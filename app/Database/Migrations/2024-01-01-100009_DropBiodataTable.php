<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropBiodataTable extends Migration
{
    public function up()
    {
        // Hapus tabel biodata jika ada
        if ($this->db->tableExists('biodata')) {
            $this->forge->dropTable('biodata', true);
        }
    }

    public function down()
    {
        // Jika perlu rollback, bisa buat ulang tabel
        // Tapi karena fitur sudah dihapus, down() bisa dikosongkan
    }
}
