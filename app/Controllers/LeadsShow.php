<?php
namespace App\Controllers;

use App\Models\LeadModel;

class Leads extends BaseController
{
    // ...existing code...
    public function show($id)
    {
        if (!session()->get('user_id')) {
            session()->set('redirect_after_login', 'leads');
            return redirect()->to('login');
        }
        $leadModel = new LeadModel();
        $lead = $leadModel->find($id);
        if (!$lead) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Lead not found");
        }
        return view('leads/show', ['lead' => $lead]);
    }
    // ...existing code...
}
