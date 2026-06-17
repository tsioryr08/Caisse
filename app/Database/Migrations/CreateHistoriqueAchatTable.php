<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHistoriqueAchatTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id'         => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
        'Achat_id'   => ['type' => 'INT', 'null' => false],
        'Produit_id' => ['type' => 'INT', 'null' => false],
        'Caisse_id'  => ['type' => 'INT', 'null' => false],
        'Quantite'   => ['type' => 'INT', 'null' => false],
        'Montant'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => false],
        'DateAchat'  => ['type' => 'DATETIME', 'null' => false],
    ]);
    $this->forge->addPrimaryKey('id');
    $this->forge->addForeignKey('Achat_id', 'Achat', 'id');
    $this->forge->addForeignKey('Produit_id', 'Produits', 'id');
    $this->forge->addForeignKey('Caisse_id', 'Caisse', 'id');
    $this->forge->createTable('Historique_achat');
}

public function down()
{
    $this->forge->dropTable('Historique_achat');
}
}