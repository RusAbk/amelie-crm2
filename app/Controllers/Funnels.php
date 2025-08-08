<?php

namespace App\Controllers;

use App\Models\FunnelModel;

class Funnels extends BaseController
{
    protected $funnelModel;

    public function __construct()
    {
        $this->funnelModel = new FunnelModel();
    }

    /**
     * Список всех воронок
     */
    public function index()
    {
        if (!session()->get('user_id')) {
            session()->set('redirect_after_login', 'funnels');
            return redirect()->to('login');
        }

        $perPage = 20;
        $query = $this->request->getGet('q');

        $builder = $this->funnelModel;

        if ($query) {
            $builder = $builder->like('name', $query);
        }

        $funnels = $builder->orderBy('created_at', 'DESC')->paginate($perPage);
        $pager = $builder->pager;

        return view('funnels/index', [
            'funnels' => $funnels,
            'pager' => $pager,
            'query' => $query
        ]);
    }

    /**
     * Форма создания новой воронки
     */
    public function create()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('login');
        }

        return view('funnels/create');
    }

    /**
     * Сохранение новой воронки
     */
    public function store()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('login');
        }

        $data = [
            'name' => $this->request->getPost('name')
        ];

        if (!$this->funnelModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->funnelModel->errors());
        }

        return redirect()->to('/funnels')->with('success', 'Воронка успешно создана');
    }

    /**
     * Показ конкретной воронки
     */
    public function show($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('login');
        }

        $funnel = $this->funnelModel->find($id);

        if (!$funnel) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Воронка не найдена');
        }

        return view('funnels/show', ['funnel' => $funnel]);
    }

    /**
     * Форма редактирования воронки
     */
    public function edit($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('login');
        }

        $funnel = $this->funnelModel->find($id);

        if (!$funnel) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Воронка не найдена');
        }

        return view('funnels/edit', ['funnel' => $funnel]);
    }

    /**
     * Обновление воронки
     */
    public function update($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('login');
        }

        $funnel = $this->funnelModel->find($id);

        if (!$funnel) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Воронка не найдена');
        }

        $data = [
            'name' => $this->request->getPost('name')
        ];

        if (!$this->funnelModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->funnelModel->errors());
        }

        return redirect()->to('/funnels')->with('success', 'Воронка успешно обновлена');
    }

    /**
     * Удаление воронки
     */
    public function delete($id)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('login');
        }

        $funnel = $this->funnelModel->find($id);

        if (!$funnel) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Воронка не найдена');
        }

        if ($this->funnelModel->delete($id)) {
            return redirect()->to('/funnels')->with('success', 'Воронка успешно удалена');
        } else {
            return redirect()->to('/funnels')->with('error', 'Ошибка при удалении воронки');
        }
    }

    /**
     * Создание нового шага воронки
     */
    public function createStep($funnelId)
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $funnelStepModel = new \App\Models\FunnelStepModel();
        
        $data = [
            'funnel_id' => $funnelId,
            'name' => $this->request->getPost('name'),
            'color' => $this->request->getPost('color') ?: '#007bff'
        ];

        if ($funnelStepModel->insert($data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Шаг добавлен']);
        } else {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Ошибка при создании шага', 'errors' => $funnelStepModel->errors()]);
        }
    }

    /**
     * Обновление шага воронки
     */
    public function updateStep($stepId)
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $funnelStepModel = new \App\Models\FunnelStepModel();
        $step = $funnelStepModel->find($stepId);
        
        if (!$step) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Шаг не найден']);
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'color' => $this->request->getPost('color')
        ];

        if ($funnelStepModel->update($stepId, $data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Шаг обновлен']);
        } else {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Ошибка при обновлении шага', 'errors' => $funnelStepModel->errors()]);
        }
    }

    /**
     * Удаление шага воронки
     */
    public function deleteStep($stepId)
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $funnelStepModel = new \App\Models\FunnelStepModel();
        $step = $funnelStepModel->find($stepId);
        
        if (!$step) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Шаг не найден']);
        }

        // Проверяем, есть ли лиды в этом шаге
        $leadModel = new \App\Models\LeadModel();
        $leadsInStep = $leadModel->where('funnel_step_id', $stepId)->countAllResults();
        
        if ($leadsInStep > 0) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Нельзя удалить шаг, в котором есть лиды']);
        }

        if ($funnelStepModel->delete($stepId)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Шаг удален']);
        } else {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Ошибка при удалении шага']);
        }
    }

    /**
     * Обновление порядка шагов (для drag & drop)
     */
    public function updateStepsOrder($funnelId)
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $steps = $this->request->getJSON(true);
        
        if (!is_array($steps)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Неверный формат данных']);
        }

        $funnelStepModel = new \App\Models\FunnelStepModel();
        if ($funnelStepModel->updateStepsOrder($steps)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Порядок шагов обновлен']);
        } else {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Ошибка при обновлении порядка']);
        }
    }
}
