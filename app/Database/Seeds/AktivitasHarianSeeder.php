<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AktivitasHarianSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'tanggal' => '2024-01-15',
                'jam' => '08:00:00',
                'nama_aktivitas' => 'Olahraga Pagi',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-15',
                'jam' => '10:30:00',
                'nama_aktivitas' => 'Meeting dengan Tim',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-16',
                'jam' => '09:00:00',
                'nama_aktivitas' => 'Belajar CodeIgniter 4',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-16',
                'jam' => '14:00:00',
                'nama_aktivitas' => 'Mengerjakan Project',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-17',
                'jam' => '07:30:00',
                'nama_aktivitas' => 'Sarapan Pagi',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-17',
                'jam' => '12:00:00',
                'nama_aktivitas' => 'Makan Siang',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-18',
                'jam' => '15:00:00',
                'nama_aktivitas' => 'Review Kode',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-18',
                'jam' => '18:00:00',
                'nama_aktivitas' => 'Bersantai',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-19',
                'jam' => '08:30:00',
                'nama_aktivitas' => 'Membaca Buku',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-19',
                'jam' => '11:00:00',
                'nama_aktivitas' => 'Coding Session',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-20',
                'jam' => '09:15:00',
                'nama_aktivitas' => 'Testing Aplikasi',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'tanggal' => '2024-01-20',
                'jam' => '16:00:00',
                'nama_aktivitas' => 'Deploy ke Server',
                'media' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('aktivitas_harian')->insertBatch($data);
    }
}
