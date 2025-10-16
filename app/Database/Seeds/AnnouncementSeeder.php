<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'Welcome to RMMC Portal',
                'content' => 'Welcome! This portal will be used for announcements and grades.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
            ],
            [
                'title' => 'Midterm Schedule Released',
                'content' => 'Please check the schedule page for midterm dates and rooms.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
            ]
        ];

        $this->db->table('announcement')->insertBatch($data);
    }
}
