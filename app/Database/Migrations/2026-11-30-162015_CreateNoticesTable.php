<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNoticesTable extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true,],
            'user_id' => ['type' => 'INT', 'unsigned' => true,],
            'title' => ['type' => 'VARCHAR', 'constraint' => 200,],
            'message' => ['type' => 'TEXT',],
            'created_at' => ['type' => 'DATETIME', 'null' => true,],
            'updated_at' => ['type' => 'DATETIME', 'null' => true,],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');

        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('notices');
    }

    public function down()
    {
        //
        $this->forge->dropTable('notices');
    }
}
