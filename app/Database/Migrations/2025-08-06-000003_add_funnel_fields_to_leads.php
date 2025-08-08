<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFunnelFieldsToLeads extends Migration
{
    public function up()
    {
        $this->forge->addColumn('leads', [
            'funnel_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id'
            ],
            'funnel_step_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'funnel_id'
            ]
        ]);

        // Добавляем внешние ключи
        $this->forge->addForeignKey('funnel_id', 'funnels', 'id', 'SET NULL', 'CASCADE', 'leads');
        $this->forge->addForeignKey('funnel_step_id', 'funnel_steps', 'id', 'SET NULL', 'CASCADE', 'leads');
    }

    public function down()
    {
        // Удаляем внешние ключи
        $this->forge->dropForeignKey('leads', 'leads_funnel_id_foreign');
        $this->forge->dropForeignKey('leads', 'leads_funnel_step_id_foreign');
        
        // Удаляем колонки
        $this->forge->dropColumn('leads', ['funnel_id', 'funnel_step_id']);
    }
}
