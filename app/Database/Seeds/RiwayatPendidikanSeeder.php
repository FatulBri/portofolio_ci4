<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RiwayatPendidikanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'jenjang' => 'SD',
                'nama_sekolah' => 'SD Negeri 01 Jakarta',
                'tahun_masuk' => 1996,
                'tahun_lulus' => 2002,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'SMP',
                'nama_sekolah' => 'SMP Negeri 05 Jakarta',
                'tahun_masuk' => 2002,
                'tahun_lulus' => 2005,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'SMA',
                'nama_sekolah' => 'SMA Negeri 10 Jakarta',
                'tahun_masuk' => 2005,
                'tahun_lulus' => 2008,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'S1',
                'nama_sekolah' => 'Universitas Indonesia',
                'tahun_masuk' => 2008,
                'tahun_lulus' => 2012,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'S2',
                'nama_sekolah' => 'Institut Teknologi Bandung',
                'tahun_masuk' => 2013,
                'tahun_lulus' => 2015,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'SD',
                'nama_sekolah' => 'SD Negeri 02 Bandung',
                'tahun_masuk' => 1998,
                'tahun_lulus' => 2004,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'SMP',
                'nama_sekolah' => 'SMP Negeri 03 Bandung',
                'tahun_masuk' => 2004,
                'tahun_lulus' => 2007,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'SMA',
                'nama_sekolah' => 'SMA Negeri 05 Bandung',
                'tahun_masuk' => 2007,
                'tahun_lulus' => 2010,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'S1',
                'nama_sekolah' => 'Universitas Padjadjaran',
                'tahun_masuk' => 2010,
                'tahun_lulus' => 2014,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'SD',
                'nama_sekolah' => 'SD Negeri 01 Surabaya',
                'tahun_masuk' => 1995,
                'tahun_lulus' => 2001,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'SMP',
                'nama_sekolah' => 'SMP Negeri 08 Surabaya',
                'tahun_masuk' => 2001,
                'tahun_lulus' => 2004,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'jenjang' => 'SMA',
                'nama_sekolah' => 'SMA Negeri 12 Surabaya',
                'tahun_masuk' => 2004,
                'tahun_lulus' => 2007,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('riwayat_pendidikan')->insertBatch($data);
    }
}
