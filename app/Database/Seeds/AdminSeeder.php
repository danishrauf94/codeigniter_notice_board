<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        //
        $existing = $this->db
            ->table('users')
            ->where('email', 'owner@example.com')
            ->countAllResults();

        if($existing>0)
            {
                return;
            }

        $this->db->table('users')->insert([
            'name' => 'notice board owner',
            'email' => 'owner@example.com',
            'password' => password_hash('admin@1234', PASSWORD_DEFAULT),
            'role' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),

        ]);
    }
}
