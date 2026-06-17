<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProduitsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['Designation' => 'Riz 1kg',        'Prix' => 3500,  'Quantite' => 100],
            ['Designation' => 'Huile 1L',       'Prix' => 8000,  'Quantite' => 50],
            ['Designation' => 'Sucre 1kg',      'Prix' => 4200,  'Quantite' => 80],
            ['Designation' => 'Savon',          'Prix' => 1500,  'Quantite' => 200],
            ['Designation' => 'Lait en poudre', 'Prix' => 12000, 'Quantite' => 30],
        ];
        $this->db->table('Produits')->insertBatch($data);
    }
}