<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // var_dump(session()->get());
        if (!session()->get('user_id')) {
            session()->set('redirect_after_login', 'dashboard');
            return redirect()->to('login');
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find(session()->get('user_id'));
        return view('dashboard/index', ['user' => $user]);
    }

    public function uploadPhoto()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('login');
        }
        return view('dashboard/upload_photo');
    }

    public function savePhoto()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('login');
        }
        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = uniqid('userphoto_') . '.' . $file->getExtension();
            $file->move(FCPATH . 'uploads/photos', $newName);
            $userModel = new \App\Models\UserModel();
            $user = $userModel->find(session()->get('user_id'));
            // Удаляем старое фото, если оно есть
            if (!empty($user['photo'])) {
                $oldPhotoPath = FCPATH . 'uploads/photos/' . $user['photo'];
                if (is_file($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }
            $userModel->update(session()->get('user_id'), ['photo' => $newName]);
            return redirect()->to('dashboard');
        }
        return redirect()->back()->with('error', 'Photo upload failed.');
    }

    public function updateField()
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        $field = $this->request->getPost('field');
        $value = $this->request->getPost('value');
        
        $allowed = [
            'full_name', 'preferred_display_name',
            'primary_phone', 'primary_phone_messengers', 'secondary_phone', 'secondary_phone_messengers', 'secondary_phone_label', 'email', 'linkedin', 'github_link', 'city',
            'link1', 'link1_label', 'link2', 'link2_label',
            'summary'
        ];
        if (!in_array($field, $allowed)) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Invalid field']);
        }
        $userModel = new \App\Models\UserModel();
        // Валидация
        $validationRules = [
            'full_name' => 'permit_empty|max_length[255]',
            'preferred_display_name' => 'permit_empty',
            'primary_phone' => 'permit_empty|regex_match[/^[0-9\-\+\(\)\s]+$/]',
            'primary_phone_messengers' => 'permit_empty|valid_json',
            'secondary_phone' => 'permit_empty|regex_match[/^[0-9\-\+\(\)\s]+$/]',
            'secondary_phone_messengers' => 'permit_empty|valid_json',
            'secondary_phone_label' => 'permit_empty|max_length[30]',
            'email' => 'permit_empty|valid_email',
            'linkedin' => 'permit_empty|valid_url|regex_match[/linkedin\\.com/]',
            'github_link' => 'permit_empty|valid_url|regex_match[/github\\.com/]',
            'city' => 'permit_empty|max_length[100]',
            'link1' => 'permit_empty|valid_url',
            'link1_label' => 'permit_empty|max_length[30]',
            'link2' => 'permit_empty|valid_url',
            'link2_label' => 'permit_empty|max_length[30]',
            'summary' => 'permit_empty|max_length[400]',
        ];
        $rules = isset($validationRules[$field]) ? [$field => $validationRules[$field]] : [];
        $data = [$field => $value];
        if ($rules && !$this->validate($rules, $data)) {
                $errors = $this->validator->getErrors();
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => $errors[$field] ?? 'Validation error']);
        }
        // Явная проверка valid_url для ссылок и valid_email для email
        if (in_array($field, ['link1', 'link2', 'linkedin', 'github_link'])) {
            if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Invalid URL format.']);
            }
        }
        if ($field === 'email') {
            if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Invalid email format.']);
            }
        }
        // Кастомная валидация для телефонов
        if (in_array($field, ['primary_phone', 'secondary_phone'])) {
            // Удаляем сдвоенные пробелы
            $value = preg_replace('/ {2,}/', ' ', $value);
            // Проверка: только +, -, пробел, (, ), цифры
            if (!preg_match('/^[0-9\-\+ \(\)]*$/', $value)) {
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Phone can contain only digits, spaces, +, -, and parentheses']);
            }
            // Не более одного знака +
            if (substr_count($value, '+') > 1) {
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Phone can contain only one +']);
            }
            // Не более одного подряд -, ( или ) или пробела
            if (preg_match('/-{2,}|\({2,}|\){2,}| {2,}/', $value)) {
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Phone cannot contain more than one consecutive -, ( or ) or space']);
            }
            // +, - и пробел, ( и ) не могут идти друг за другом, но скобки могут стоять рядом с пробелом
            if (preg_match('/([\+\-])([\-\+ \(\)])|([\(\)])([\+\-])/', $value)) {
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Characters +, - cannot go next to another +, -, space, ( or )']);
            }
            // +, -, пробел, ( и ) не могут быть в начале или конце (кроме + в начале)
            if (preg_match('/^[\- \(\)]|[\- \(\)]$/', $value)) {
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Phone cannot start or end with -, space, ( or )']);
            }
            // Не более 15 цифр
            if (preg_match_all('/\d/', $value) > 15) {
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Phone cannot contain more than 15 digits']);
            }
        }
        $userModel->update(session()->get('user_id'), [$field => $value]);
        return $this->response->setJSON(['success' => true, 'value' => $value]);
    }

    public function downloadCV()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('login');
        }
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find(session()->get('user_id'));

        // Скачиваем шаблон по ссылке
        $templateUrl = 'https://docs.google.com/document/d/1Zl1HQw_HRA7CmKIExpq8tInYuoG1-sWb/export?format=docx';
        $tempTemplate = tempnam(sys_get_temp_dir(), 'cv_tpl_') . '.docx';
        file_put_contents($tempTemplate, file_get_contents($templateUrl));

        $template = new \PhpOffice\PhpWord\TemplateProcessor($tempTemplate);

        $template->setValue('FULL_NAME', $user['full_name'] ?? '');
        $template->setValue('PREFERRED_DISPLAY_NAME', $user['preferred_display_name'] ?? '');
        $template->setValue('CITY', $user['city'] ?? '');

        $template->setValue('PRIMARY_PHONE', $user['primary_phone'] ?? '');
        $template->setValue('SECONDARY_PHONE', $user['secondary_phone'] ?? '');
        $template->setValue('SECONDARY_PHONE_LABEL', $user['secondary_phone_label'] ?? '');
        $template->setValue('EMAIL', $user['email'] ?? '');

        $template->setValue('LINKEDIN', $user['linkedin'] ?? '');
        $template->setValue('GITHUB_LINK', $user['github_link'] ?? '');
        $template->setValue('LINK1', $user['link1'] ?? '');
        $template->setValue('LINK1_LABEL', $user['link1_label'] ?? '');
        $template->setValue('LINK2', $user['link2'] ?? '');
        $template->setValue('LINK2_LABEL', $user['link2_label'] ?? '');

        $template->setValue('SUMMARY', $user['summary'] ?? '');

        // Фото
        if (!empty($user['photo'])) {
            $photoPath = FCPATH . 'uploads/photos/' . $user['photo'];
            if (is_file($photoPath)) {
                $template->setImageValue('PHOTO', [
                    'path' => $photoPath,
                    'width' => 147,
                    'height' => 196,
                    'ratio' => true
                ]);
            }
        }

        // Получаем до 4 образований пользователя
        $educationModel = new \App\Models\EducationModel();
        $educations = $educationModel->where('user_id', $user['id'])->findAll(4);
        // Подставляем плейсхолдеры для каждого блока
        for ($i = 1; $i <= 4; $i++) {
            $edu = $educations[$i-1] ?? null;
            $template->setValue('EDU'.$i.'_PROGRAM', $edu['program'] ?? '');
            $template->setValue('EDU'.$i.'_INSTITUTION', $edu['institution'] ?? '');
            $template->setValue('EDU'.$i.'_YEAR_START', $edu['year_start'] ?? '');
            $template->setValue('EDU'.$i.'_YEAR_END', $edu['year_end'] ?? '');
            $template->setValue('EDU'.$i.'_DEGREE', $edu['degree'] ?? '');
        }

        $filename = 'CV_' . ($user['family_name'] ?? 'user') . '.docx';
        $tempFile = tempnam(sys_get_temp_dir(), 'cv_') . '.docx';
        $template->saveAs($tempFile);

        // Post-process docx for conditional link and education blocks
        $zip = new \ZipArchive();
        if ($zip->open($tempFile) === true) {
            $xml = $zip->getFromName('word/document.xml');
            // Ссылки
            for ($i = 1; $i <= 4; $i++) {
                $url = $user["link{$i}"] ?? '';
                $blockStart = preg_quote('$[link' . $i . '_block]', '/');
                $blockEnd = preg_quote('$[/link' . $i . '_block]', '/');
                if (empty($url)) {
                    $xml = preg_replace("/{$blockStart}.*?{$blockEnd}/s", '', $xml);
                } else {
                    $xml = str_replace(['$[link' . $i . '_block]', '$[/link' . $i . '_block]'], '', $xml);
                }
            }
            // Образование
            for ($i = 1; $i <= 4; $i++) {
                $edu = $educations[$i-1] ?? null;
                $blockStart = preg_quote('$[education' . $i . '_block]', '/');
                $blockEnd = preg_quote('$[/education' . $i . '_block]', '/');
                if (empty($edu)) {
                    // Удаляем блок + возможные пустые строки вокруг
                    $xml = preg_replace("/\s*{$blockStart}.*?{$blockEnd}\s*/su", '', $xml);
                } else {
                    $xml = str_replace(['$[education' . $i . '_block]', '$[/education' . $i . '_block]'], '', $xml);
                }
            }
            $zip->addFromString('word/document.xml', $xml);
            $zip->close();
        }

        // Удаляем временный шаблон
        @unlink($tempTemplate);

        return $this->response->download($tempFile, null)->setFileName($filename);
    }

    public function educationList()
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        $educationModel = new \App\Models\EducationModel();
        $list = $educationModel->where('user_id', session()->get('user_id'))->findAll(4);
        return $this->response->setJSON(['success' => true, 'data' => $list]);
    }

    public function addEducation()
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        $educationModel = new \App\Models\EducationModel();
        $count = $educationModel->where('user_id', session()->get('user_id'))->countAllResults();
        if ($count >= 4) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'Maximum 4 education entries allowed']);
        }
        $data = [
            'user_id' => session()->get('user_id'),
            'program' => $this->request->getPost('program'),
            'institution' => $this->request->getPost('institution'),
            'year_start' => $this->request->getPost('year_start'),
            'year_end' => $this->request->getPost('year_end'),
            'degree' => $this->request->getPost('degree'),
        ];
        if (!$educationModel->insert($data)) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => $educationModel->errors()]);
        }
        return $this->response->setJSON(['success' => true, 'id' => $educationModel->getInsertID()]);
    }

    public function updateEducation($id)
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        $educationModel = new \App\Models\EducationModel();
        $education = $educationModel->find($id);
        if (!$education || $education['user_id'] != session()->get('user_id')) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Not found']);
        }
        $data = [
            'program' => $this->request->getPost('program'),
            'institution' => $this->request->getPost('institution'),
            'year_start' => $this->request->getPost('year_start'),
            'year_end' => $this->request->getPost('year_end'),
            'degree' => $this->request->getPost('degree'),
        ];
        if (!$educationModel->update($id, $data)) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => $educationModel->errors()]);
        }
        return $this->response->setJSON(['success' => true]);
    }

    public function deleteEducation($id)
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        $educationModel = new \App\Models\EducationModel();
        $education = $educationModel->find($id);
        if (!$education || $education['user_id'] != session()->get('user_id')) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Not found']);
        }
        $educationModel->delete($id);
        return $this->response->setJSON(['success' => true]);
    }
}