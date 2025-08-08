<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFunnelStepsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'funnel_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => false,
            ],
            'order_position' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'color' => [
                'type'       => 'VARCHAR',
                'constraint' => '7',
                'default'    => '#007bff',
                'comment'    => 'Hex color code'
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('funnel_id');
        $this->forge->addForeignKey('funnel_id', 'funnels', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('funnel_steps');
    }

    public function down()
    {
        $this->forge->dropTable('funnel_steps');
    }
}
