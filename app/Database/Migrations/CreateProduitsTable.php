<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProduitsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INTEGER',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'Designation' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'Prix'        => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => false],
            'Quantite'    => ['type' => 'INT', 'null' => false],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('Produits');
    }

    public function down()
    {
        $this->forge->dropTable('Produits');
    }
}