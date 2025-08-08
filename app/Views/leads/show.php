<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лид #<?= esc($lead['id']) ?> — <?= esc($lead['name'] ?? 'Без имени') ?></title>
    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        :root {
            --primary-red: #A40000;
            --primary-red-soft: #ffebee;
            --text-dark: #2c3e50;
            --text-muted: #6c757d;
            --border-light: #e9ecef;
            --bg-light: #f8f9fa;
            --card-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
            --status-new: #17a2b8;
            --status-in-progress: #ffc107;
            --status-closed: #28a745;
            --status-lost: #dc3545;
        }
        body.bg-light {
            background: #f5f7fa;
            color: var(--text-dark);
        }
        .navbar.navbar-dark.bg-dark {
            background: linear-gradient(135deg, var(--primary-red) 0%, #8b0000 100%) !important;
            box-shadow: 0 4px 20px rgba(164, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }
        .navbar-brand { font-weight: 600; font-size: 1.2rem; }
        .nav-link { font-weight: 500; padding: 0.4rem 1rem; }

        .container-fluid { max-width: 1200px; padding: 0 1rem; }

        /* Заголовок */
        .lead-header {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .lead-title {
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0;
        }
        .status-badge {
            padding: 0.3rem 0.7rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            color: white;
        }
        .status-new { background: var(--status-new); }
        .status-in-progress { background: var(--status-in-progress); color: #000; }
        .status-closed { background: var(--status-closed); }
        .status-lost { background: var(--status-lost); }

        /* Табы */
        .nav-tabs .nav-link {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-muted);
            border: none;
            margin-right: 4px;
            border-radius: 6px;
        }
        .nav-tabs .nav-link.active {
            color: var(--primary-red);
            background: rgba(164, 0, 0, 0.05);
            font-weight: 600;
        }

        /* Карточки */
        .info-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid var(--border-light);
        }
        .info-card h5 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary-red);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Активности */
        .activity-item {
            border-left: 3px solid #007bff;
            padding-left: 1rem;
            margin-bottom: 1.2rem;
            position: relative;
        }
        .activity-item::before {
            content: "";
            position: absolute;
            left: -4.5px;
            top: 0;
            width: 10px;
            height: 10px;
            background: #007bff;
            border-radius: 50%;
        }
        .activity-meta {
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .activity-content {
            font-size: 0.95rem;
            margin-top: 0.5rem;
            line-height: 1.6;
        }
        .activity-content a { color: #0066cc; text-decoration: underline; }
        .activity-content strong { font-weight: 600; }
        .activity-content em { font-style: italic; }

        /* Плавающая кнопка */
        .fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: var(--primary-red);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 4px 20px rgba(164, 0, 0, 0.4);
            cursor: pointer;
            transition: transform 0.2s;
            z-index: 100;
        }
        .fab:hover {
            transform: scale(1.1);
        }

        /* Поиск и фильтр */
        .filter-bar {
            background: white;
            padding: 0.75rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 1rem;
        }

        /* Аватар */
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Навигация -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/dashboard">CRM Leads</a>
            <div>
                <a class="nav-link d-inline-block text-white" href="/dashboard">Профиль</a>
                <a class="nav-link d-inline-block text-white" href="/leads">Лиды</a>
                <a class="nav-link d-inline-block text-white" href="/logout">Выйти</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <!-- Заголовок -->
        <div class="lead-header">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="lead-title">
                        <?= esc($lead['name'] ?? 'Без имени') ?>
                        <span class="status-badge status-<?= strtolower(esc(str_replace(' ', '-', $lead['status'] ?? 'new'))) ?>">
                            <?= esc($lead['status'] ?? 'Новый') ?>
                        </span>
                    </h1>
                    <p class="text-muted mb-0">
                        ID: <?= esc($lead['id']) ?> | Создан: <?= date('d.m.Y', strtotime($lead['created_at'])) ?>
                        <?php if (!empty($lead['assigned_to'])): ?>
                            | Ответственный: <strong><?= esc($lead['assigned_to']) ?></strong>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="text-end">
                    <a href="/leads" class="btn btn-outline-secondary btn-sm mb-1">← К списку</a><br>
                    <a href="/leads/edit/<?= esc($lead['id']) ?>" class="btn btn-primary btn-sm mt-1">
                        <i class="bi bi-pencil"></i> Редактировать
                    </a>
                </div>
            </div>
        </div>

        <!-- Табы -->
        <ul class="nav nav-tabs mb-4" id="leadTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button">Обзор</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="activities-tab" data-bs-toggle="tab" data-bs-target="#activities" type="button">Активности</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button">История</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="files-tab" data-bs-toggle="tab" data-bs-target="#files" type="button">Файлы</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes" type="button">Заметки</button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Обзор -->
            <div class="tab-pane fade show active" id="overview">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="info-card">
                            <h5><i class="bi bi-person"></i> Контакт</h5>
                            <div class="row g-2">
                                <div class="col-md-6"><strong>Имя:</strong> <?= esc($lead['name'] ?? '—') ?></div>
                                <div class="col-md-6"><strong>Email:</strong> <a href="mailto:<?= esc($lead['email']) ?>"><?= esc($lead['email'] ?? '—') ?></a></div>
                                <div class="col-md-6"><strong>Телефон:</strong> <a href="tel:<?= esc(preg_replace('/[^\d\+]/', '', $lead['phone'])) ?>"><?= esc($lead['phone'] ?? '—') ?></a></div>
                                <div class="col-md-6"><strong>Компания:</strong> <?= esc($lead['company'] ?? '—') ?></div>
                                <div class="col-12"><strong>Примечания:</strong> <br><small><?= nl2br(esc($lead['notes'] ?? '—')) ?></small></div>
                            </div>
                        </div>
                        <div class="info-card">
                            <h5><i class="bi bi-geo-alt"></i> Источник и UTM</h5>
                            <div class="row g-2">
                                <div class="col-md-6"><strong>Источник:</strong> <?= esc($lead['source'] ?? '—') ?></div>
                                <div class="col-md-6"><strong>UTM Campaign:</strong> <?= esc($lead['utm_campaign'] ?? '—') ?></div>
                                <div class="col-md-6"><strong>UTM Medium:</strong> <?= esc($lead['utm_medium'] ?? '—') ?></div>
                                <div class="col-md-6"><strong>UTM Source:</strong> <?= esc($lead['utm_source'] ?? '—') ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="info-card">
                            <h5><i class="bi bi-clock"></i> Даты</h5>
                            <div class="mb-2"><strong>Создан:</strong> <?= date('d.m.Y H:i', strtotime($lead['created_at'])) ?></div>
                            <div class="mb-2"><strong>Обновлён:</strong></div>
                            <div><strong>Последний контакт:</strong> <?= !empty($lead['last_communication']) ? date('d.m.Y', strtotime($lead['last_communication'])) : '—' ?></div>
                        </div>
                        <div class="info-card">
                            <h5><i class="bi bi-person-badge"></i> Ответственный</h5>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar"><?= strtoupper(substr($lead['assigned_to'] ?? 'A', 0, 1)) ?></div>
                                <div><strong><?= esc($lead['assigned_to'] ?? 'Не назначен') ?></strong></div>
                            </div>
                        </div>
                        
                        <div class="info-card">
                            <h5><i class="bi bi-funnel"></i> Воронка продаж</h5>
                            <div class="mb-3">
                                <div class="mb-2">
                                    <strong>Воронка:</strong> 
                                    <?php if (!empty($lead['funnel_name'])): ?>
                                        <span class="badge bg-primary"><?= esc($lead['funnel_name']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">Не назначена</span>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-2">
                                    <strong>Этап:</strong> 
                                    <?php if (!empty($lead['step_name'])): ?>
                                        <span class="badge" style="background-color: <?= esc($lead['step_color'] ?? '#6c757d') ?>; color: white;">
                                            <?= esc($lead['step_name']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">Не назначен</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <button class="btn btn-outline-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#changeFunnelModal">
                                <i class="bi bi-pencil"></i> Изменить этап
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Активности -->
            <div class="tab-pane fade" id="activities">
                <div class="filter-bar">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" class="form-control form-control-sm" id="searchActivity" placeholder="Поиск по активностям...">
                        </div>
                        <div class="col-md-6">
                            <select class="form-select form-select-sm" id="filterActivity">
                                <option value="">Все типы</option>
                                <option value="звонок">Звонок</option>
                                <option value="встреча">Встреча</option>
                                <option value="email">Email</option>
                                <option value="заметка">Заметка</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div id="activitiesList">
                    <?php if (!empty($activities)): ?>
                        <?php foreach ($activities as $activity): ?>
                            <div class="activity-item" data-content="<?= strtolower(esc($activity['content'])) ?>" data-type="<?= strtolower(esc($activity['type'] ?? '')) ?>">
                                <div class="activity-meta">
                                    <?= date('d.m.Y H:i', strtotime($activity['datetime'])) ?> 
                                    от <strong><?= esc($activity['created_by']) ?></strong>
                                </div>
                                <div class="activity-content">
                                    <?= $activity['content'] ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">Активности отсутствуют.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- История изменений -->
            <div class="tab-pane fade" id="history">
                <div class="info-card">
                    <h5><i class="bi bi-file-earmark-diff"></i> Изменения полей</h5>
                    <?php if (!empty($leadUpdates)): ?>
                        <?php foreach ($leadUpdates as $update): ?>
                            <div class="border-bottom pb-2 mb-2">
                                <div class="d-flex justify-content-between">
                                    <strong><?= esc($fieldLabels[$update['field']] ?? $update['field']) ?></strong>
                                    <small class="text-muted"><?= date('d.m.Y H:i', strtotime($update['created_at'])) ?></small>
                                </div>
                                <div class="small">
                                    <span class="text-muted">было:</span> <?= esc($update['old_value']) ?><br>
                                    <span class="text-success">стало:</span> <?= esc($update['new_value']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">История изменений пуста.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Файлы -->
            <div class="tab-pane fade" id="files">
                <div class="info-card">
                    <h5><i class="bi bi-paperclip"></i> Прикреплённые файлы</h5>
                    <p class="text-muted">Функция в разработке. Пока нет файлов.</p>
                    <!-- Здесь можно добавить upload и список файлов -->
                </div>
            </div>

            <!-- Заметки -->
            <div class="tab-pane fade" id="notes">
                <div class="info-card">
                    <h5><i class="bi bi-journal-text"></i> Личные заметки</h5>
                    <textarea class="form-control" rows="6" placeholder="Ваши заметки о лидe..."><?= esc($lead['private_notes'] ?? '') ?></textarea>
                    <button class="btn btn-sm btn-primary mt-2">Сохранить заметку</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Плавающая кнопка -->
    <div class="fab" data-bs-toggle="modal" data-bs-target="#addActivityModal">
        <i class="bi bi-plus"></i>
    </div>

    <!-- Модальное окно: Добавить активность -->
    <div class="modal fade" id="addActivityModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Добавить активность</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Тип</label>
                            <select class="form-select">
                                <option>Звонок</option>
                                <option>Встреча</option>
                                <option>Email</option>
                                <option>Заметка</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Описание</label>
                            <textarea class="form-control" rows="4" placeholder="Например: Позвонил, договорились о встрече..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="button" class="btn btn-primary">Сохранить</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно для изменения воронки -->
    <div class="modal fade" id="changeFunnelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Изменить воронку и этап</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="changeFunnelForm">
                        <div class="mb-3">
                            <label class="form-label">Воронка</label>
                            <select class="form-select" id="selectFunnel" required>
                                <option value="">Выберите воронку</option>
                                <?php if (!empty($funnels)): ?>
                                    <?php foreach ($funnels as $funnel): ?>
                                        <option value="<?= esc($funnel['id']) ?>" <?= ($funnel['id'] == $lead['funnel_id']) ? 'selected' : '' ?>>
                                            <?= esc($funnel['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Этап</label>
                            <select class="form-select" id="selectStep">
                                <option value="">Выберите этап</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="button" class="btn btn-primary" id="saveFunnelChange">Сохранить</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JS: Поиск и фильтр -->
    <script>
        document.getElementById('searchActivity').addEventListener('input', function () {
            const query = this.value.toLowerCase();
            document.querySelectorAll('#activitiesList .activity-item').forEach(el => {
                const content = el.getAttribute('data-content');
                const type = el.getAttribute('data-type');
                const filter = document.getElementById('filterActivity').value;
                const matchesSearch = !query || content.includes(query);
                const matchesFilter = !filter || type.includes(filter);
                el.style.display = matchesSearch && matchesFilter ? 'block' : 'none';
            });
        });

        document.getElementById('filterActivity').addEventListener('change', function () {
            const filter = this.value.toLowerCase();
            document.querySelectorAll('#activitiesList .activity-item').forEach(el => {
                const type = el.getAttribute('data-type');
                const search = document.getElementById('searchActivity').value.toLowerCase();
                const matchesSearch = !search || el.getAttribute('data-content').includes(search);
                const matchesFilter = !filter || type.includes(filter);
                el.style.display = matchesSearch && matchesFilter ? 'block' : 'none';
            });
        });
    </script>

    <!-- JS: Изменение воронки -->
    <script>
        // Загрузка этапов при выборе воронки
        document.getElementById('selectFunnel').addEventListener('change', function() {
            const funnelId = this.value;
            const stepSelect = document.getElementById('selectStep');
            
            // Очищаем список этапов
            stepSelect.innerHTML = '<option value="">Выберите этап</option>';
            
            if (funnelId) {
                // Загружаем этапы выбранной воронки
                console.log('Загружаем этапы для воронки:', funnelId);
                fetch(`/api/funnels/${funnelId}/steps`)
                    .then(response => {
                        console.log('Ответ сервера:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Данные этапов:', data);
                        if (data.steps && data.steps.length > 0) {
                            data.steps.forEach(step => {
                                const option = document.createElement('option');
                                option.value = step.id;
                                option.textContent = step.name;
                                
                                // Выбираем текущий этап лида
                                if (step.id == <?= $lead['funnel_step_id'] ?? 'null' ?>) {
                                    option.selected = true;
                                }
                                
                                stepSelect.appendChild(option);
                            });
                        } else {
                            console.log('Нет этапов для данной воронки');
                            stepSelect.innerHTML = '<option value="">Нет этапов</option>';
                        }
                    })
                    .catch(error => {
                        console.error('Ошибка загрузки этапов:', error);
                        alert('Ошибка загрузки этапов воронки: ' + error.message);
                    });
            }
        });

        // Инициализация этапов при загрузке страницы (если воронка уже выбрана)
        document.addEventListener('DOMContentLoaded', function() {
            const funnelSelect = document.getElementById('selectFunnel');
            if (funnelSelect.value) {
                funnelSelect.dispatchEvent(new Event('change'));
            }
        });

        // Сохранение изменений
        document.getElementById('saveFunnelChange').addEventListener('click', function() {
            const funnelId = document.getElementById('selectFunnel').value;
            const stepId = document.getElementById('selectStep').value;
            
            if (!funnelId) {
                alert('Выберите воронку');
                return;
            }

            const formData = new FormData();
            formData.append('funnel_id', funnelId);
            formData.append('step_id', stepId);

            fetch(`/leads/<?= $lead['id'] ?>/update-funnel`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Перезагружаем страницу для отображения изменений
                    window.location.reload();
                } else {
                    alert(data.error || 'Ошибка при сохранении');
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                alert('Ошибка при сохранении изменений');
            });
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>