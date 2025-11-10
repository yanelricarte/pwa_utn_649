<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nombre'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'precio'     => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => '0.00'],
            'stock'      => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'activo'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1], // bandera útil
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true], // para soft deletes
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('productos', true);
    }

    public function down()
    {
        $this->forge->dropTable('productos', true);
    }
}
