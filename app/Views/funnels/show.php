<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($funnel['name']) ?> - Funnel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        :root { 
            --primary-red: #A40000; 
            --text-dark: #2c3e50; 
            --text-muted: #6c757d; 
            --border-light: #e9ecef; 
            --bg-light: #f8f9fa; 
        }
        body.bg-light { 
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); 
            font-size: 14px; 
            min-height: 100vh; 
        }
        .navbar.navbar-dark.bg-dark { 
            background: linear-gradient(135deg, var(--primary-red) 0%, #8b0000 100%) !important; 
            padding: 0.6rem 0; 
            box-shadow: 0 4px 20px rgba(164, 0, 0, 0.3); 
            backdrop-filter: blur(10px); 
        }
        .navbar-brand { font-weight: 600; font-size: 1.1rem; }
        .nav-link { 
            font-weight: 500; 
            padding: 0.4rem 1rem !important; 
            border-radius: 4px; 
            transition: background 0.2s ease; 
        }
        .nav-link:hover { background: rgba(255, 255, 255, 0.1); }
        .container.mt-4 { 
            margin-top: 1.5rem !important; 
            max-width: 1000px; 
        }
        .card { 
            border: none; 
            border-radius: 16px; 
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12); 
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.2); 
        }
        .card-header { 
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 249, 250, 0.9) 100%); 
            border-bottom: 2px solid var(--primary-red); 
            padding: 1.25rem 1.5rem; 
            border-radius: 16px 16px 0 0; 
            backdrop-filter: blur(10px); 
        }
        .card-header h3 { 
            margin: 0; 
            font-size: 1.4rem; 
            font-weight: 600; 
            color: var(--text-dark); 
        }
        .card-body { padding: 1.5rem; }
        .btn-primary { 
            background: var(--primary-red); 
            border-color: var(--primary-red); 
        }
        .btn-primary:hover { 
            background: #8b0000; 
            border-color: #8b0000; 
        }
        .info-row { margin-bottom: 1rem; }
        .info-label { 
            font-weight: 600; 
            color: var(--text-dark); 
        }
        .info-value { 
            color: var(--text-muted); 
        }
        .coming-soon { 
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); 
            border-radius: 12px; 
            padding: 2rem; 
            text-align: center; 
            margin-top: 2rem; 
        }
        .coming-soon h4 { 
            color: var(--primary-red); 
            margin-bottom: 1rem; 
        }
        .coming-soon p { 
            color: var(--text-muted); 
            margin-bottom: 0; 
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/dashboard">CRM Leads</a>
            <div>
                <a class="nav-link d-inline-block text-white" href="/dashboard">Profile</a>
                <a class="nav-link d-inline-block text-white" href="/leads">Leads</a>
                <a class="nav-link d-inline-block text-white" href="/funnels">Funnels</a>
                <a class="nav-link d-inline-block text-white" href="/logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3><?= esc($funnel['name']) ?></h3>
                <div>
                    <a href="/funnels/<?= $funnel['id'] ?>/edit" class="btn btn-primary me-2">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="/funnels" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Funnel ID</div>
                            <div class="info-value">#<?= esc($funnel['id']) ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Name</div>
                            <div class="info-value"><?= esc($funnel['name']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Created On</div>
                            <div class="info-value">
                                <?php if ($funnel['created_at']): ?>
                                    <?= date('d.m.Y H:i', strtotime($funnel['created_at'])) ?>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Last Updated</div>
                            <div class="info-value">
                                <?php if ($funnel['updated_at']): ?>
                                    <?= date('d.m.Y H:i', strtotime($funnel['updated_at'])) ?>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="coming-soon">
                    <h4><i class="fas fa-list-ol"></i> Funnel Stages</h4>
                    <div id="funnel-steps-container">
                        <!-- Funnel steps will be loaded here -->
                    </div>
                    <button id="add-step-btn" class="btn btn-primary mt-3">
                        <i class="fas fa-plus"></i> Add Stage
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal: Add/Edit Step -->
        <div class="modal fade" id="stepModal" tabindex="-1" aria-labelledby="stepModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="stepModalLabel">Add Stage</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="stepForm">
                            <input type="hidden" id="stepId" name="stepId">
                            <div class="mb-3">
                                <label for="stepName" class="form-label">Stage Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="stepName" name="name" required maxlength="255" placeholder="e.g. Initial Consultation">
                            </div>
                            <div class="mb-3">
                                <label for="stepColor" class="form-label">Stage Color</label>
                                <input type="color" class="form-control form-control-color" id="stepColor" name="color" value="#007bff">
                                <div class="form-text">Choose a color for visual identification in the lead view</div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="saveStepBtn">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        console.log('Checking SortableJS load:', typeof Sortable);
        let currentFunnelId = <?= $funnel['id'] ?>;
        let stepModal, sortable;

        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded');
            console.log('SortableJS available:', typeof Sortable !== 'undefined');
            stepModal = new bootstrap.Modal(document.getElementById('stepModal'));
            loadSteps();

            document.getElementById('add-step-btn').addEventListener('click', function() {
                openStepModal();
            });

            document.getElementById('saveStepBtn').addEventListener('click', function() {
                saveStep();
            });
        });

        function loadSteps() {
            const container = document.getElementById('funnel-steps-container');
            container.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"></div></div>';

            fetch(`/api/funnels/${currentFunnelId}/steps`)
                .then(response => response.json())
                .then(data => {
                    if (data.steps) {
                        renderSteps(data.steps);
                    } else {
                        container.innerHTML = '<div class="alert alert-danger">Failed to load stages</div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading stages:', error);
                    container.innerHTML = '<div class="alert alert-danger">Error loading stages</div>';
                });
        }

        function renderSteps(steps = []) {
            const container = document.getElementById('funnel-steps-container');
            if (steps.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-4">
                        <p class="text-muted">No stages yet</p>
                        <p class="text-muted">Add your first stage to this funnel</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = `
                <div class="row mb-3">
                    <div class="col">
                        <small class="text-muted">Drag and drop to reorder stages</small>
                    </div>
                </div>
                <div id="steps-list" class="steps-list">
                    ${steps.map(step => `
                        <div class="step-card" data-step-id="${step.id}">
                            <div class="step-header" style="border-left: 4px solid ${step.color || '#007bff'}">
                                <div class="step-info">
                                    <div class="step-name">${escapeHtml(step.name)}</div>
                                    <div class="step-stats">
                                        <span class="badge" style="background-color: ${step.color || '#007bff'}">${step.leads_count || 0} leads</span>
                                    </div>
                                </div>
                                <div class="step-actions">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editStep(${step.id}, '${escapeHtml(step.name)}', '${step.color || '#007bff'}')">
                                        ✏️
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteStep(${step.id}, '${escapeHtml(step.name)}')">
                                        🗑️
                                    </button>
                                    <span class="drag-handle" title="Drag to reorder">
                                        ⋮⋮
                                    </span>
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>
            `;

            initSortable();
        }

        function initSortable() {
            console.log('Calling initSortable()');
            const stepsList = document.getElementById('steps-list');
            console.log('stepsList element:', stepsList);

            if (stepsList) {
                if (sortable) {
                    console.log('Destroying previous sortable');
                    sortable.destroy();
                }
                console.log('Creating new Sortable');
                sortable = Sortable.create(stepsList, {
                    animation: 150,
                    ghostClass: 'step-ghost',
                    chosenClass: 'step-chosen',
                    dragClass: 'step-drag',
                    handle: '.drag-handle',
                    onStart: function(evt) {
                        console.log('Started dragging stage');
                    },
                    onEnd: function(evt) {
                        console.log('Finished dragging stage');
                        updateStepsOrder();
                    }
                });
                console.log('SortableJS initialized:', sortable);
            } else {
                console.error('steps-list element not found!');
            }
        }

        function updateStepsOrder() {
            const stepsList = document.getElementById('steps-list');
            const stepIds = Array.from(stepsList.children).map(el => parseInt(el.getAttribute('data-step-id')));
            console.log('Updating stage order:', stepIds);

            fetch(`/funnels/${currentFunnelId}/steps/reorder`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(stepIds)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message || 'Stage order updated', 'success');
                } else {
                    showToast(data.error || 'Failed to update stage order', 'error');
                    loadSteps(); // Reload in case of error
                }
            })
            .catch(error => {
                console.error('Error updating stage order:', error);
                showToast('Error updating stage order', 'error');
                loadSteps();
            });
        }

        function openStepModal(stepId = null, stepName = '', stepColor = '#007bff') {
            document.getElementById('stepId').value = stepId || '';
            document.getElementById('stepName').value = stepName;
            document.getElementById('stepColor').value = stepColor;
            document.getElementById('stepModalLabel').textContent = stepId ? 'Edit Stage' : 'Add Stage';
            stepModal.show();
        }

        function editStep(stepId, stepName, stepColor) {
            openStepModal(stepId, stepName, stepColor);
        }

        function saveStep() {
            const form = document.getElementById('stepForm');
            const formData = new FormData(form);
            const stepId = document.getElementById('stepId').value;
            const url = stepId ? `/funnel-steps/${stepId}` : `/funnels/${currentFunnelId}/steps`;

            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    stepModal.hide();
                    loadSteps();
                    showToast(data.message || 'Stage saved', 'success');
                } else {
                    showToast(data.error || 'Error saving stage', 'error');
                }
            })
            .catch(error => {
                showToast('Error saving stage', 'error');
            });
        }

        function deleteStep(stepId, stepName) {
            if (confirm(`Are you sure you want to delete the stage "${stepName}"? This action cannot be undone.`)) {
                fetch(`/funnel-steps/${stepId}/delete`, {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadSteps();
                        showToast(data.message || 'Stage deleted', 'success');
                    } else {
                        showToast(data.error || 'Error deleting stage', 'error');
                    }
                })
                .catch(error => {
                    showToast('Error deleting stage', 'error');
                });
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
    </script>

    <style>
        .steps-list { min-height: 100px; }
        .step-card {
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: white;
            transition: all 0.2s ease;
        }
        .step-card:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .step-header {
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .step-info { flex-grow: 1; }
        .step-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        .step-stats { font-size: 0.9rem; }
        .step-actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        .drag-handle {
            cursor: grab;
            color: #6c757d;
            padding: 0.25rem 0.5rem;
            transition: color 0.2s ease;
            font-size: 1.2rem;
            font-weight: bold;
            user-select: none;
        }
        .drag-handle:hover {
            color: #495057;
            background-color: #f8f9fa;
            border-radius: 4px;
        }
        .drag-handle:active {
            cursor: grabbing;
        }
        .step-ghost {
            opacity: 0.5;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
        }
        .step-chosen {
            transform: scale(1.02);
            box-shadow: 0 4px 16px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        .step-drag {
            transform: rotate(5deg);
            opacity: 0.8;
        }
        .form-control-color {
            width: 60px;
            height: 40px;
            border-radius: 8px;
        }
    </style>
</body>
</html>