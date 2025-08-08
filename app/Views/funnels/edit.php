<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать воронку</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        :root { --primary-red: #A40000; --text-dark: #2c3e50; --text-muted: #6c757d; --border-light: #e9ecef; --bg-light: #f8f9fa; }
        body.bg-light { background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); font-size: 14px; min-height: 100vh; }
        .navbar.navbar-dark.bg-dark { background: linear-gradient(135deg, var(--primary-red) 0%, #8b0000 100%) !important; padding: 0.6rem 0; box-shadow: 0 4px 20px rgba(164, 0, 0, 0.3); backdrop-filter: blur(10px); }
        .navbar-brand { font-weight: 600; font-size: 1.1rem; }
        .nav-link { font-weight: 500; padding: 0.4rem 1rem !important; border-radius: 4px; transition: background 0.2s ease; }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); }
        .container.mt-4 { margin-top: 1.5rem !important; max-width: 800px; }
        .card { border: none; border-radius: 16px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12); background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .card-header { background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 249, 250, 0.9) 100%); border-bottom: 2px solid var(--primary-red); padding: 1.25rem 1.5rem; border-radius: 16px 16px 0 0; backdrop-filter: blur(10px); }
        .card-header h3 { margin: 0; font-size: 1.4rem; font-weight: 600; color: var(--text-dark); }
        .card-body { padding: 1.5rem; }
        .btn-primary { background: var(--primary-red); border-color: var(--primary-red); }
        .btn-primary:hover { background: #8b0000; border-color: #8b0000; }
        .form-label { font-weight: 500; color: var(--text-dark); }
        .form-control:focus { border-color: var(--primary-red); box-shadow: 0 0 0 0.2rem rgba(164, 0, 0, 0.25); }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/dashboard">CRM Leads</a>
        <div>
            <a class="nav-link d-inline-block text-white" href="/dashboard">Профиль</a>
            <a class="nav-link d-inline-block text-white" href="/leads">Лиды</a>
            <a class="nav-link d-inline-block text-white" href="/funnels">Воронки</a>
            <a class="nav-link d-inline-block text-white" href="/logout">Выйти</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Редактировать воронку</h3>
            <div>
                <a href="/funnels/<?= $funnel['id'] ?>" class="btn btn-outline-info me-2">
                    <i class="fas fa-eye"></i> Просмотр
                </a>
                <a href="/funnels" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Назад к списку
                </a>
            </div>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="/funnels/<?= $funnel['id'] ?>">
                <div class="mb-3">
                    <label for="name" class="form-label">Название воронки <span class="text-danger">*</span></label>
                    <input type="text" 
                           class="form-control" 
                           id="name" 
                           name="name" 
                           value="<?= old('name', $funnel['name']) ?>" 
                           placeholder="Введите название воронки"
                           required
                           maxlength="255">
                    <div class="form-text">
                        Укажите понятное название для вашей воронки продаж
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Дата создания</label>
                        <div class="form-control-plaintext">
                            <?php if ($funnel['created_at']): ?>
                                <?= date('d.m.Y H:i', strtotime($funnel['created_at'])) ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Последнее обновление</label>
                        <div class="form-control-plaintext">
                            <?php if ($funnel['updated_at']): ?>
                                <?= date('d.m.Y H:i', strtotime($funnel['updated_at'])) ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Сохранить изменения
                    </button>
                    <a href="/funnels/<?= $funnel['id'] ?>" class="btn btn-outline-secondary">
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/YOUR_KIT_ID.js" crossorigin="anonymous"></script>
</body>
</html>
