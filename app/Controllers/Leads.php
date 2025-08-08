<?php
namespace App\Controllers;

use App\Models\LeadModel;

class Leads extends BaseController
{
    /**
     * API: Добавление лида в базу
     * POST /api/leads
     * Body: JSON с полями, соответствующими allowedFields модели LeadModel
     */
    public function apiAddLead()
    {
        $this->response->setHeader('Content-Type', 'application/json');
        $leadModel = new \App\Models\LeadModel();
        $data = $this->request->getJSON(true);
        if (!$data || !is_array($data)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid JSON body']);
        }
        // Оставляем только разрешённые поля
        $leadData = array_intersect_key($data, array_flip($leadModel->allowedFields));
        if (empty($leadData['name'])) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Field "name" is required']);
        }
        $leadData['created_at'] = date('Y-m-d H:i:s');
        $id = $leadModel->insert($leadData, true);
        if ($id) {
            return $this->response->setStatusCode(201)->setJSON(['success' => true, 'id' => $id]);
        } else {
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Failed to insert lead']);
        }
    }

    public function index()
    {
        if (!session()->get('user_id')) {
            session()->set('redirect_after_login', 'leads');
            return redirect()->to('login');
        }
        $leadModel = new \App\Models\LeadModel();
        $perPage = 20;
        $query = $this->request->getGet('q');
        $status = $this->request->getGet('status');
        
        // Используем метод с JOIN для получения информации о воронках
        $builder = $leadModel->select('leads.*, funnels.name as funnel_name, funnel_steps.name as step_name, funnel_steps.color as step_color')
                            ->join('funnels', 'funnels.id = leads.funnel_id', 'left')
                            ->join('funnel_steps', 'funnel_steps.id = leads.funnel_step_id', 'left');
        
        if ($query) {
            $builder = $builder->groupStart()
                ->like('leads.name', $query)
                ->orLike('leads.phone', $query)
                ->orLike('leads.email', $query)
                ->groupEnd();
        }
        if ($status) {
            $builder = $builder->where('leads.status', $status);
        }
        $leads = $builder->orderBy('leads.created_at', 'DESC')->paginate($perPage);
        $pager = $builder->pager;
        // Получаем все уникальные статусы для фильтра
        $statuses = $leadModel->select('status')->distinct()->findAll();
        return view('leads/index', [
            'leads' => $leads,
            'pager' => $pager,
            'statuses' => $statuses,
            'currentStatus' => $status,
            'query' => $query
        ]);
    }
    public function importFromMonday()
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }
        $mondayId = $this->request->getPost('monday_id');
        if (!$mondayId) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'No monday_id provided']);
        }
        $leadModel = new \App\Models\LeadModel();
        $leadUpdateModel = new \App\Models\LeadUpdateModel();
        $activityModel = new \App\Models\ActivityModel();

        $result = $leadModel->fetchMondayLead($mondayId);
        if ($result['error']) {
            return $this->response->setStatusCode($result['http_code'] ?? 500)->setJSON(['error' => 'Monday API error', 'details' => $result['response']]);
        }
        $item = $result['item'];

        // --- Маппинг данных ---
        $leadData = $leadModel->mapMondayItemToLeadData($item);
        $lead_id = $leadModel->insert($leadData, true);

        // --- Логирование создания лида (все поля как новые) ---
        foreach ($leadData as $field => $newValue) {
            $leadUpdateModel->insert([
                'lead_id' => $lead_id,
                'type' => 'column',
                'field' => $field,
                'old_value' => null,
                'new_value' => $newValue,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // --- Импорт активностей (timeline items) и логирование новых ---
        $timeline_items = $leadModel->fetchMondayTimeline($item['id']);
        if (!empty($timeline_items)) {
            foreach ($timeline_items as $activity) {
                $activityModel->insert([
                    'lead_id' => $lead_id,
                    'datetime' => $activity['created_at'] ? date('Y-m-d H:i:s', strtotime($activity['created_at'])) : date('Y-m-d H:i:s'),
                    'content' => $activity['content'] ?? '',
                    'imported_from_monday' => true,
                ]);
                $leadUpdateModel->insert([
                    'lead_id' => $lead_id,
                    'type' => 'activity',
                    'field' => 'activity',
                    'old_value' => null,
                    'new_value' => $activity['content'] ?? '',
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => $activity['user']['name'] ?? '',
                ]);
            }
        }
        return $this->response->setJSON(['success' => true]);
    }
    // Метод getTimelineItemsFromMonday больше не нужен, логика вынесена в модель
    public function show($id)
    {
        if (!session()->get('user_id')) {
            session()->set('redirect_after_login', 'leads');
            return redirect()->to('login');
        }
        $leadModel = new LeadModel();
        
        // Получаем лид с информацией о воронке и шаге
        $lead = $leadModel->select('leads.*, funnels.name as funnel_name, funnel_steps.name as step_name, funnel_steps.color as step_color')
                         ->join('funnels', 'funnels.id = leads.funnel_id', 'left')
                         ->join('funnel_steps', 'funnel_steps.id = leads.funnel_step_id', 'left')
                         ->where('leads.id', $id)
                         ->first();
                         
        if (!$lead) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Lead not found");
        }
        
        $activityModel = new \App\Models\ActivityModel();
        $activities = $activityModel->where('lead_id', $id)->orderBy('datetime', 'desc')->findAll();
        
        // Получаем историю изменений лида
        $leadUpdateModel = new \App\Models\LeadUpdateModel();
        $leadUpdates = $leadUpdateModel->where('lead_id', $id)->orderBy('created_at', 'desc')->findAll();
        
        // Получаем список всех воронок для возможности смены воронки
        $funnelModel = new \App\Models\FunnelModel();
        $funnels = $funnelModel->findAll();
        
        return view('leads/show', [
            'lead' => $lead,
            'activities' => $activities,
            'leadUpdates' => $leadUpdates,
            'funnels' => $funnels,
        ]);
    }
    public function refresh($id)
    {
        if (!session()->get('user_id')) {
            session()->set('redirect_after_login', 'leads');
            return redirect()->to('login');
        }

        $leadModel = new \App\Models\LeadModel();
        $lead = $leadModel->find($id);
        if (!$lead || empty($lead['monday_id'])) {
            return redirect()->to('/leads/' . $id)->with('error', 'Monday ID не найден');
        }
        $mondayId = $lead['monday_id'];

        $result = $leadModel->fetchMondayLead($mondayId);
        if ($result['error']) {
            return redirect()->to('/leads/' . $id)->with('error', 'Ошибка запроса к Monday');
        }
        $item = $result['item'];

        // --- Маппинг данных (аналогично импорту) ---
        $leadData = $leadModel->mapMondayItemToLeadData($item, $lead['created_at']);
        $leadUpdateModel = new \App\Models\LeadUpdateModel();
        $activityModel = new \App\Models\ActivityModel();

        // --- Логирование изменений столбцов ---
        foreach ($leadData as $field => $newValue) {
            if (array_key_exists($field, $lead) && $lead[$field] != $newValue) {
                $leadUpdateModel->insert([
                    'lead_id' => $id,
                    'type' => 'column',
                    'field' => $field,
                    'old_value' => $lead[$field],
                    'new_value' => $newValue,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
        $leadModel->update($id, $leadData);

        // --- Логирование и обновление активитис ---
        $oldActivities = $activityModel->where('lead_id', $id)->findAll();
        $oldActivityHashes = [];
        foreach ($oldActivities as $act) {
            $hash = md5($act['datetime'] . '|' . $act['content']);
            $oldActivityHashes[$hash] = true;
        }

        // Импорт только новых активитис и логирование новых
        $timeline_items = $leadModel->fetchMondayTimeline($mondayId);
        if (!empty($timeline_items)) {
            foreach ($timeline_items as $activity) {
                $datetime = $activity['created_at'] ? date('Y-m-d H:i:s', strtotime($activity['created_at'])) : date('Y-m-d H:i:s');
                $content = $activity['content'] ?? '';
                $hash = md5($datetime . '|' . $content);
                if (!isset($oldActivityHashes[$hash])) {
                    $activityModel->insert([
                        'lead_id' => $id,
                        'datetime' => $datetime,
                        'content' => $content,
                        'imported_from_monday' => true,
                    ]);
                    $leadUpdateModel->insert([
                        'lead_id' => $id,
                        'type' => 'activity',
                        'field' => 'activity',
                        'old_value' => null,
                        'new_value' => $content,
                        'created_at' => date('Y-m-d H:i:s'),
                    '   created_by' => $user['name'] ?? '',
                    ]);
                }
            }
        }
        return redirect()->to('/leads/' . $id)->with('success', 'Данные успешно обновлены из Monday!');
    }

    /**
     * Обновление воронки и шага лида
     */
    public function updateLeadFunnel($leadId)
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $leadModel = new \App\Models\LeadModel();
        $lead = $leadModel->find($leadId);
        
        if (!$lead) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Лид не найден']);
        }

        $funnelId = $this->request->getPost('funnel_id');
        $stepId = $this->request->getPost('step_id');

        // Валидация воронки
        $funnelModel = new \App\Models\FunnelModel();
        if (!$funnelModel->find($funnelId)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Воронка не найдена']);
        }

        // Валидация шага (если указан)
        if ($stepId) {
            $stepModel = new \App\Models\FunnelStepModel();
            $step = $stepModel->find($stepId);
            if (!$step || $step['funnel_id'] != $funnelId) {
                return $this->response->setStatusCode(400)->setJSON(['error' => 'Шаг не принадлежит выбранной воронке']);
            }
        }

        if ($leadModel->updateLeadFunnel($leadId, $funnelId, $stepId)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Воронка и шаг обновлены']);
        } else {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Ошибка при обновлении']);
        }
    }

    /**
     * Получить шаги воронки для AJAX запроса
     */
    public function getFunnelSteps($funnelId)
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $stepModel = new \App\Models\FunnelStepModel();
        $steps = $stepModel->getStepsWithLeadsCount($funnelId);

        return $this->response->setJSON(['steps' => $steps]);
    }
}
