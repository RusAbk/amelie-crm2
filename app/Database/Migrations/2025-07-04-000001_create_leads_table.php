<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLeadsTable extends Migration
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
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'phone' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'last_communication' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'next_step' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'date_of_next_activity' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'cc_visited' => [
                'type' => 'BOOLEAN',
                'default' => false,
            ],
            'cc_datetime' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'facebook_chat' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'time_till_first_touch' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'utm_source' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'utm_medium' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'utm_campaign' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'utm_content' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'utm_term' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'last_status_update' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'first_touch' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'monday_id' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'last_monday_update' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'product' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => true,
            ],
            'ip' => [
                'type' => 'VARCHAR',
                'constraint' => '45',
                'null' => true,
            ],
            'tg_status' => [
                'type' => 'BOOLEAN',
                'null' => true,
            ],
            'tg_details' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'zalo_status' => [
                'type' => 'BOOLEAN',
                'null' => true,
            ],
            'zalo_details' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'monday_status' => [
                'type' => 'BOOLEAN',
                'null' => true,
            ],
            'monday_details' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('leads');
    }

    public function down()
    {
        $this->forge->dropTable('leads');
    }
}
