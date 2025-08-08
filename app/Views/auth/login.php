<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        :root {
            --primary-red: #A40000;
            --text-dark: #2c3e50;
            --text-muted: #6c757d;
            --border-light: #e9ecef;
            --bg-light: #f8f9fa;
        }

        body.bg-light {
            background: #f5f6fa;
            font-size: 14px;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        /* Compact Container */
        .container {
            max-width: 480px;
        }

        .row.justify-content-center.mt-5 {
            margin-top: 0 !important;
        }

        /* Streamlined Card */
        .card {
            border: 1px solid var(--border-light);
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: white;
            border-bottom: 2px solid var(--primary-red);
            padding: 1.5rem;
            text-align: center;
        }

        .card-header h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .card-body {
            padding: 2rem;
        }

        /* Form Elements */
        .form-label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-control {
            border: 1px solid var(--border-light);
            border-radius: 4px;
            padding: 0.7rem 0.75rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--primary-red);
            box-shadow: 0 0 0 2px rgba(164, 0, 0, 0.15);
        }

        .mb-3 {
            margin-bottom: 1.25rem !important;
        }

        /* Button */
        .btn-primary {
            background: var(--primary-red);
            border-color: var(--primary-red);
            padding: 0.7rem 1.5rem;
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #8b0000;
            border-color: #8b0000;
        }

        .btn-primary:focus {
            box-shadow: 0 0 0 2px rgba(164, 0, 0, 0.25);
        }

        /* Alert Messages */
        .alert {
            border-radius: 4px;
            font-size: 0.9rem;
            margin-bottom: 1.25rem;
        }

        .alert-danger {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        /* Brand Header */
        .brand-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-header h1 {
            color: var(--primary-red);
            font-weight: 600;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .brand-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Login Form Specific */
        .login-card {
            margin-top: 0;
        }

        .login-form {
            position: relative;
        }

        /* Password Field Enhancement */
        .password-field {
            position: relative;
        }

        /* Loading State */
        .btn-primary:disabled {
            background: #6c757d;
            border-color: #6c757d;
            cursor: not-allowed;
        }

        .loading {
            pointer-events: none;
            opacity: 0.7;
        }

        /* Error Styling */
        .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.15);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .card-body {
                padding: 1.5rem;
            }
            
            .card-header {
                padding: 1.25rem;
            }
            
            .brand-header h1 {
                font-size: 1.5rem;
            }
        }

        /* Focus trap for accessibility */
        .card:focus-within {
            box-shadow: 0 4px 25px rgba(164, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-12">
                <div class="brand-header">
                    <h1>Swiss Coding Academy</h1>
                    <p>Student Portal</p>
                </div>
                
                <div class="card login-card">
                    <div class="card-header">
                        <h3>Login</h3>
                    </div>
                    <div class="card-body">
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?= session()->getFlashdata('error') ?>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert alert-danger">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <div><?= esc($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('login') ?>" method="post" class="login-form" id="loginForm">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required autocomplete="username">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary" id="loginBtn">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form enhancement
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            const form = this;
            
            // Add loading state
            btn.disabled = true;
            btn.textContent = 'Logging in...';
            form.classList.add('loading');
            
            // Clear any previous error states
            document.querySelectorAll('.form-control').forEach(input => {
                input.classList.remove('is-invalid');
            });
        });

        // Input validation feedback
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) {
                    this.classList.remove('is-invalid');
                }
            });

            input.addEventListener('invalid', function() {
                this.classList.add('is-invalid');
            });
        });

        // Reset form state if there are errors (page reload)
        window.addEventListener('load', function() {
            const btn = document.getElementById('loginBtn');
            const form = document.getElementById('loginForm');
            
            btn.disabled = false;
            btn.textContent = 'Login';
            form.classList.remove('loading');
        });

        // Auto-focus username field
        document.addEventListener('DOMContentLoaded', function() {
            const usernameField = document.getElementById('username');
            if (usernameField && !usernameField.value) {
                usernameField.focus();
            }
        });
    </script>
</body>

</html>