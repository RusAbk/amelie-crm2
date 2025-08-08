<?php
namespace App\Models;

use CodeIgniter\Model;

class LeadModel extends Model
{
    // ...existing code...

    /**
     * Маппинг данных из Monday item в массив для вставки/обновления лида
     */
    public function mapMondayItemToLeadData($item, $createdAt = null)
    {
        $leadData = [
            'name' => $item['name'],
            'monday_id' => $item['id'],
        ];
        if ($createdAt !== null) {
            $leadData['created_at'] = $createdAt;
        } else {
            $leadData['created_at'] = date('Y-m-d H:i:s');
        }
        foreach ($item['column_values'] as $col) {
            $id = $col['column']['id'];
            $text = $col['text'];
            $value = json_decode($col['value'], true);
            switch ($id) {
                case 'lead_phone': $leadData['phone'] = $text; break;
                case 'lead_email': $leadData['email'] = $value['email']; break;
                case 'lead_status': $leadData['status'] = $text; break;
                case 'date2':
                case 'date90':
                case 'date75':
                case 'date29':
                case 'date97':
                    // Приводим дату к формату Y-m-d H:i:s если есть значение
                    if ($text) {
                        $leadData[$id == 'date2' ? 'last_communication' : (
                            $id == 'date90' ? 'date_of_next_activity' : (
                            $id == 'date75' ? 'cc_datetime' : (
                            $id == 'date29' ? 'last_status_update' : 'first_touch')))] =
                            preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $text)
                                ? $text
                                : ($text . (strlen($text) == 16 ? ':00' : ''));
                    } else {
                        $leadData[$id == 'date2' ? 'last_communication' : (
                            $id == 'date90' ? 'date_of_next_activity' : (
                            $id == 'date75' ? 'cc_datetime' : (
                            $id == 'date29' ? 'last_status_update' : 'first_touch')))] = null;
                    }
                    break;
                case 'text0': $leadData['next_step'] = $text; break;
                case 'boolean': $leadData['cc_visited'] = ($value['checked']) ? 1 : 0; break;
                case 'link': $leadData['facebook_chat'] = $value['url']; break;
                case 'time_tracking':
                    // Преобразуем секунды в H:i:s
                    $leadData['time_till_first_touch'] = isset($value['duration']) && is_numeric($value['duration'])
                        ? gmdate('H:i:s', (int)$value['duration'])
                        : null;
                    break;
                case 'text1': $leadData['utm_source'] = $text; break;
                case 'text7': $leadData['utm_medium'] = $text; break;
                case 'text5': $leadData['utm_campaign'] = $text; break;
                case 'text2': $leadData['utm_content'] = $text; break;
                case 'text4': $leadData['utm_term'] = $text; break;
            }
        }
        return $leadData;
    }
    // ...existing code...
    protected $table = 'leads';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name',
        'phone',
        'email',
        'funnel_id',
        'funnel_step_id',
        'last_communication',
        'next_step',
        'date_of_next_activity',
        'cc_visited',
        'cc_datetime',
        'status',
        'facebook_chat',
        'created_at',
        'time_till_first_touch',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
        'utm_term',
        'last_status_update',
        'first_touch',
        'monday_id',
        'last_monday_update',
        'product',
        'ip',
        'tg_status',
        'tg_details',
        'zalo_status',
        'zalo_details',
        'monday_status',
        'monday_details',
    ];
    protected $useTimestamps = false;
    protected $returnType = 'array';
    /**
     * Получить данные лида из Monday по API
     */
    public function fetchMondayLead($mondayId)
    {
        $headers = [
            'Authorization: eyJhbGciOiJIUzI1NiJ9.eyJ0aWQiOjQ5ODQ0NTc3MiwiYWFpIjoxMSwidWlkIjo0NjE3MTQ5OCwiaWFkIjoiMjAyNS0wNC0xMFQxNzoxNDo1NS4wMDBaIiwicGVyIjoibWU6d3JpdGUiLCJhY3RpZCI6MTc5ODgwOTYsInJnbiI6ImFwc2UyIn0.B-OsFVmakukgS8m9WUKaISrvKzPV3UDM0F0qELk0mU4',
            'Content-Type: application/json',
            'API-version: 2025-04',
        ];
        $data = [
            "query" => "{ items (ids: {$mondayId}) { column_values { column { id title } type value text } name id } }"
        ];
        $ch = curl_init('https://api.monday.com/v2');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($http_code != 200) {
            return ['error' => true, 'response' => $response, 'http_code' => $http_code];
        }
        $json_data = json_decode($response, true);
        $items = $json_data['data']['items'] ?? [];
        if (empty($items)) {
            return ['error' => true, 'response' => 'Lead not found in Monday', 'http_code' => 404];
        }
        return ['error' => false, 'item' => $items[0]];
    }

    /**
     * Получить активности (timeline items) из Monday по API
     */
    public function fetchMondayTimeline($itemId)
    {
        $headers = [
            'Authorization: eyJhbGciOiJIUzI1NiJ9.eyJ0aWQiOjQ5ODQ0NTc3MiwiYWFpIjoxMSwidWlkIjo0NjE3MTQ5OCwiaWFkIjoiMjAyNS0wNC0xMFQxNzoxNDo1NS4wMDBaIiwicGVyIjoibWU6d3JpdGUiLCJhY3RpZCI6MTc5ODgwOTYsInJnbiI6ImFwc2UyIn0.B-OsFVmakukgS8m9WUKaISrvKzPV3UDM0F0qELk0mU4',
            'Content-Type: application/json',
            'API-version: 2025-04',
        ];
        $data = [
            "query" => "
                {
                    timeline(id: ".$itemId.") {
                        timeline_items_page {
                            timeline_items {
                                id
                                type
                                content
                                created_at
                                user {
                                    id
                                    name
                                }
                            }
                        }
                    }
                }
            "
        ];
        $ch = curl_init('https://api.monday.com/v2');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($http_code == 200) {
            $json = json_decode($response, true);
            return $json['data']['timeline']['timeline_items_page']['timeline_items'] ?? [];
        }
        return [];
    }

    /**
     * Получить лида с информацией о воронке и шаге
     */
    public function getLeadWithFunnelInfo($leadId)
    {
        return $this->select('leads.*, funnels.name as funnel_name, funnel_steps.name as step_name, funnel_steps.color as step_color')
                   ->join('funnels', 'funnels.id = leads.funnel_id', 'left')
                   ->join('funnel_steps', 'funnel_steps.id = leads.funnel_step_id', 'left')
                   ->where('leads.id', $leadId)
                   ->first();
    }

    /**
     * Получить все лиды с информацией о воронках и шагах
     */
    public function getLeadsWithFunnelInfo($limit = null, $offset = null)
    {
        $builder = $this->select('leads.*, funnels.name as funnel_name, funnel_steps.name as step_name, funnel_steps.color as step_color')
                        ->join('funnels', 'funnels.id = leads.funnel_id', 'left')
                        ->join('funnel_steps', 'funnel_steps.id = leads.funnel_step_id', 'left');

        if ($limit !== null) {
            $builder->limit($limit, $offset);
        }

        return $builder->findAll();
    }

    /**
     * Обновить воронку и шаг лида
     */
    public function updateLeadFunnel($leadId, $funnelId, $stepId = null)
    {
        $updateData = ['funnel_id' => $funnelId];
        
        if ($stepId !== null) {
            $updateData['funnel_step_id'] = $stepId;
        } else {
            // Если шаг не указан, устанавливаем первый шаг воронки
            $funnelStepModel = new \App\Models\FunnelStepModel();
            $firstStep = $funnelStepModel->where('funnel_id', $funnelId)
                                       ->orderBy('order_position', 'ASC')
                                       ->first();
            if ($firstStep) {
                $updateData['funnel_step_id'] = $firstStep['id'];
            }
        }

        return $this->update($leadId, $updateData);
    }

    /**
     * Получить количество лидов в каждом шаге воронки
     */
    public function getLeadsCountByStep($funnelId)
    {
        return $this->select('funnel_steps.id, funnel_steps.name, funnel_steps.color, funnel_steps.order_position, COUNT(leads.id) as leads_count')
                   ->join('funnel_steps', 'funnel_steps.id = leads.funnel_step_id', 'right')
                   ->where('funnel_steps.funnel_id', $funnelId)
                   ->groupBy('funnel_steps.id, funnel_steps.name, funnel_steps.color, funnel_steps.order_position')
                   ->orderBy('funnel_steps.order_position', 'ASC')
                   ->findAll();
    }
}
