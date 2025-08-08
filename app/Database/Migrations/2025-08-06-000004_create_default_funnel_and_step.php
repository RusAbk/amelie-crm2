<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDefaultFunnelAndStep extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        // Создаем дефолтную воронку
        $db->table('funnels')->insert([
            'name' => 'Основная воронка',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $funnelId = $db->insertID();
        
        // Создаем дефолтный шаг
        $db->table('funnel_steps')->insert([
            'funnel_id' => $funnelId,
            'name' => 'Новый лид',
            'order_position' => 1,
            'color' => '#6c757d',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        
        $stepId = $db->insertID();
        
        // Обновляем всех существующих лидов, назначив им дефолтную воронку и шаг
        $db->table('leads')->update([
            'funnel_id' => $funnelId,
            'funnel_step_id' => $stepId
        ]);
    }

    public function down()
    {
        $db = \Config\Database::connect();
        
        // Удаляем связи с лидами
        $db->table('leads')->update([
            'funnel_id' => null,
            'funnel_step_id' => null
        ]);
        
        // Удаляем дефолтные записи
        $db->table('funnel_steps')->where('name', 'Новый лид')->delete();
        $db->table('funnels')->where('name', 'Основная воронка')->delete();
    }
}
