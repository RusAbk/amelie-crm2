<?php

namespace App\Models;

use CodeIgniter\Model;

class FunnelStepModel extends Model
{
    protected $table = 'funnel_steps';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['funnel_id', 'name', 'order_position', 'color'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'funnel_id' => 'required|integer|is_not_unique[funnels.id]',
        'name' => 'required|max_length[255]|min_length[2]',
        'order_position' => 'permit_empty|integer',
        'color' => 'permit_empty|regex_match[/^#[0-9A-Fa-f]{6}$/]'
    ];

    protected $validationMessages = [
        'funnel_id' => [
            'required' => 'Воронка обязательна для выбора',
            'integer' => 'ID воронки должно быть числом',
            'is_not_unique' => 'Выбранная воронка не существует'
        ],
        'name' => [
            'required' => 'Название шага обязательно для заполнения',
            'max_length' => 'Название шага не может быть длиннее 255 символов',
            'min_length' => 'Название шага должно содержать минимум 2 символа'
        ],
        'order_position' => [
            'integer' => 'Порядковый номер должен быть числом'
        ],
        'color' => [
            'regex_match' => 'Цвет должен быть в формате HEX (#RRGGBB)'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['setOrderPosition'];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Получить все шаги воронки, отсортированные по порядку
     */
    public function getStepsByFunnel($funnelId)
    {
        return $this->where('funnel_id', $funnelId)->orderBy('order_position', 'ASC')->findAll();
    }

    /**
     * Автоматически устанавливает порядковый номер при создании нового шага
     */
    protected function setOrderPosition(array $data)
    {
        if (!isset($data['data']['order_position']) && isset($data['data']['funnel_id'])) {
            $maxOrder = $this->where('funnel_id', $data['data']['funnel_id'])
                           ->selectMax('order_position')
                           ->first();
            
            $data['data']['order_position'] = ($maxOrder['order_position'] ?? 0) + 1;
        }
        
        return $data;
    }

    /**
     * Обновить порядок шагов
     */
    public function updateStepsOrder($steps)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        foreach ($steps as $position => $stepId) {
            $this->update($stepId, ['order_position' => $position + 1]);
        }

        $db->transComplete();
        
        return $db->transStatus();
    }

    /**
     * Получить шаги воронки с количеством лидов
     */
    public function getStepsWithLeadsCount($funnelId)
    {
        return $this->select('funnel_steps.*, COUNT(leads.id) as leads_count')
                    ->join('leads', 'leads.funnel_step_id = funnel_steps.id', 'left')
                    ->where('funnel_steps.funnel_id', $funnelId)
                    ->groupBy('funnel_steps.id')
                    ->orderBy('funnel_steps.order_position', 'ASC')
                    ->findAll();
    }
}
