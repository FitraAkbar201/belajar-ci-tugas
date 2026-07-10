<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DiscountSeeder extends Seeder
{
    public function run()
    {
        $today = date('Y-m-d');

        $nominal = [
            100000,
            150000,
            200000,
            250000,
            300000,
            350000,
            400000,
            450000,
            500000,
            550000
        ];

        for ($i = 0; $i < 10; $i++) {

            $tanggal = date('Y-m-d', strtotime("+$i day", strtotime($today)));

            $this->db->table('discount')->insert([
                'tanggal'   => $tanggal,
                'nominal'   => $nominal[$i],
                'created_at'=> date('Y-m-d H:i:s')
            ]);
        }
    }
}