<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title'     => 'Laskar Pelangi',
                'author'    => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'year'      => '2005'
            ],
            [
                'title'     => 'Bumi',
                'author'    => 'Tere Liye',
                'publisher' => 'Gramedia',
                'year'      => '2014'
            ],
        ];

        // Memasukkan data ke tabel 'books'
        $this->db->table('books')->insertBatch($data);
    }
}