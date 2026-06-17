<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCaisseTable extends Migration
{
   public function up()
{
    $this->forge->addField([
        'id'  => ['type' => 'INTEGER', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
        'Nom' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
    ]);
    $this->forge->addPrimaryKey('id');
    $this->forge->createTable('Caisse');
}

public function down()
{
    $this->forge->dropTable('Caisse');
}

}