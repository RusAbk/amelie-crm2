<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // log_message('debug', 'Метод: ' . $this->request->getMethod());
        // log_message('debug', 'POST: ' . json_encode($this->request->getPost()));
        // dd($this->request->getPost()); // временно

        // dd($this->request->getMethod());
        if (strtolower($this->request->getMethod()) === 'post') {
            $rules = [
                'username' => 'required',
                'password' => 'required'
            ];
            if ($this->validate($rules)) {
                $model = new UserModel();
                $user = $model->where('username', $this->request->getPost('username'))->first();
                // dd($user);

                if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
                    $session = session();
                    $session->set('user_id', $user['id']);
                    $session->set('username', $user['username']);

                    // Редирект на предыдущую страницу или на защищенную страницу
                    $redirect = session()->get('redirect_after_login') ?? 'dashboard';
                    session()->remove('redirect_after_login');
                    return redirect()->to($redirect);
                }
                

                return redirect()->back()->with('error', 'Неверное имя пользователя или пароль');
            }

            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        return view('auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
} 