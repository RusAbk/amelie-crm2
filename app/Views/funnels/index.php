<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Воронки продаж</title>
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
        .btn-primary { background: var(--primary-red); border-color: var(--primary-red); }
        .btn-primary:hover { background: #8b0000; border-color: #8b0000; }
        .alert { border-radius: 12px; }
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
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Воронки продаж</h3>
            <a href="/funnels/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Создать воронку
            </a>
        </div>
        <div class="card-body">
            <form class="row g-3 mb-4" method="get" action="">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control" placeholder="Поиск по названию" value="<?= esc($query ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">Поиск</button>
                </div>
                <?php if (!empty($query)): ?>
                    <div class="col-md-2">
                        <a href="/funnels" class="btn btn-outline-secondary w-100">Сбросить</a>
                    </div>
                <?php endif; ?>
            </form>

            <?php if (empty($funnels)): ?>
                <div class="text-center py-4">
                    <p class="text-muted">Воронки не найдены</p>
                    <a href="/funnels/create" class="btn btn-primary">Создать первую воронку</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Название</th>
                                <th>Дата создания</th>
                                <th>Последнее обновление</th>
                                <th>Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($funnels as $funnel): ?>
                                <tr>
                                    <td><?= $funnel['id'] ?></td>
                                    <td>
                                        <a href="/funnels/<?= $funnel['id'] ?>" class="text-decoration-none">
                                            <strong><?= esc($funnel['name']) ?></strong>
                                        </a>
                                    </td>
                                    <td>
                                        <?php if ($funnel['created_at']): ?>
                                            <?= date('d.m.Y H:i', strtotime($funnel['created_at'])) ?>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($funnel['updated_at']): ?>
                                            <?= date('d.m.Y H:i', strtotime($funnel['updated_at'])) ?>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="/funnels/<?= $funnel['id'] ?>" class="btn btn-outline-primary" title="Просмотр">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="/funnels/<?= $funnel['id'] ?>/edit" class="btn btn-outline-secondary" title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" title="Удалить" 
                                                    onclick="deleteFunnel(<?= $funnel['id'] ?>, '<?= esc($funnel['name']) ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Пагинация -->
                <?= $pager->links() ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal для подтверждения удаления -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Подтверждение удаления</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Вы уверены, что хотите удалить воронку <strong id="funnelName"></strong>?</p>
                <p class="text-warning"><small>Это действие нельзя отменить.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <form id="deleteForm" method="post" style="display: inline;">
                    <button type="submit" class="btn btn-danger">Удалить</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/YOUR_KIT_ID.js" crossorigin="anonymous"></script>
<script>
function deleteFunnel(id, name) {
    document.getElementById('funnelName').textContent = name;
    document.getElementById('deleteForm').action = '/funnels/' + id + '/delete';
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
</body>
</html>
