<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterBiodataCvAddSkillsFields extends Migration
{
    public function up()
    {
        $fields = [
            'hard_skills' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'ringkasan_profil',
            ],
            'soft_skills' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'hard_skills',
            ],
            'bahasa' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'soft_skills',
            ],
        ];

        $this->forge->addColumn('biodata_cv', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('biodata_cv', ['hard_skills', 'soft_skills', 'bahasa']);
    }
}
