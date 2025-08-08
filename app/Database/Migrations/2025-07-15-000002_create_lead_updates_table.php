<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLeadUpdatesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'lead_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['column', 'activity'],
                'null' => false,
            ],
            'field' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'old_value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'new_value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('lead_updates');
    }

    public function down()
    {
        $this->forge->dropTable('lead_updates');
    }
}
