<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лиды</title>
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
        .container.mt-4 { margin-top: 1.5rem !important; max-width: 1200px; }
        .card { border: none; border-radius: 16px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12); background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .card-header { background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 249, 250, 0.9) 100%); border-bottom: 2px solid var(--primary-red); padding: 1.25rem 1.5rem; border-radius: 16px 16px 0 0; backdrop-filter: blur(10px); }
        .card-header h3 { margin: 0; font-size: 1.4rem; font-weight: 600; color: var(--text-dark); }
        .card-body { padding: 1.5rem; }
        .table thead th { background: var(--bg-light); color: var(--primary-red); font-weight: 600; }
        .table-striped>tbody>tr:nth-of-type(odd) { background-color: #f8f9fa; }
        .table td, .table th { vertical-align: middle; }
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
        <div class="card-header">
            <h3>Лиды</h3>
        </div>
        <div class="card-body">
            <form class="row g-3 mb-4" method="get" action="">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Поиск по имени, телефону, email" value="<?= esc($query ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Все статусы</option>
                        <?php if (!empty($statuses)): ?>
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= esc($s['status']) ?>" <?= (isset($currentStatus) && $currentStatus === $s['status']) ? 'selected' : '' ?>><?= esc($s['status']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Фильтр</button>
                </div>
                <div class="col-md-2">
                    <a href="/leads" class="btn btn-secondary w-100">Сбросить</a>
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#importMondayModal">Импорт из Monday</button>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Телефон</th>
                            <th>Email</th>
                            <th>Воронка</th>
                            <th>Шаг</th>
                            <th>Статус</th>
                            <th>Дата создания</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($leads as $lead): ?>
                        <tr>
                            <td><?= esc($lead['id']) ?></td>
                            <td><a href="/leads/<?= esc($lead['id']) ?>"><?= esc($lead['name']) ?></a></td>
                            <td><?= esc($lead['phone']) ?></td>
                            <td><?= esc($lead['email']) ?></td>
                            <td>
                                <?php if (isset($lead['funnel_name'])): ?>
                                    <span class="badge bg-primary"><?= esc($lead['funnel_name']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (isset($lead['step_name'])): ?>
                                    <span class="badge" style="background-color: <?= esc($lead['step_color'] ?? '#6c757d') ?>">
                                        <?= esc($lead['step_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($lead['status']) ?></td>
                            <td><?= esc($lead['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно для импорта из Monday -->
<div class="modal fade" id="importMondayModal" tabindex="-1" aria-labelledby="importMondayModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="importMondayModalLabel">Импорт лида из Monday</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="importMondayForm">
          <div class="mb-3">
            <label for="mondayIdInput" class="form-label">ID лида в Monday</label>
            <input type="text" class="form-control" id="mondayIdInput" name="monday_id" required>
          </div>
          <div id="importMondayError" class="text-danger mb-2" style="display:none;"></div>
          <button type="submit" class="btn btn-primary">Импортировать</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('importMondayForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const mondayId = document.getElementById('mondayIdInput').value;
    const errorDiv = document.getElementById('importMondayError');
    errorDiv.style.display = 'none';
    try {
        const resp = await fetch('/leads/import-monday', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'monday_id=' + encodeURIComponent(mondayId)
        });
        const data = await resp.json();
        if (data.success) {
            location.reload();
        } else {
            errorDiv.textContent = data.error || 'Ошибка импорта';
            errorDiv.style.display = 'block';
        }
    } catch (err) {
        errorDiv.textContent = 'Ошибка сети или сервера';
        errorDiv.style.display = 'block';
    }
});
</script>
</body>
</html>
