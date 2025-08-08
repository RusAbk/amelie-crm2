<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Защищенная страница</title>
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
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            font-size: 14px;
            min-height: 100vh;
        }

        /* Navigation */
        .navbar.navbar-dark.bg-dark {
            background: linear-gradient(135deg, var(--primary-red) 0%, #8b0000 100%) !important;
            padding: 0.6rem 0;
            box-shadow: 0 4px 20px rgba(164, 0, 0, 0.3);
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .nav-link {
            font-weight: 500;
            padding: 0.4rem 1rem !important;
            border-radius: 4px;
            transition: background 0.2s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Container */
        .container.mt-4 {
            margin-top: 1.5rem !important;
            max-width: 800px;
        }

        /* Main Card */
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

        .card-body {
            padding: 1.5rem;
        }

        /* Photo Section */
        .photo-section {
            text-align: center;
            margin-bottom: 1.5rem;
            padding: 1.2rem;
            border: none;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card-body img {
            border-radius: 12px !important;
            border: 3px solid rgba(255, 255, 255, 0.8) !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
        }

        .card-body img:hover {
            border-color: var(--primary-red) !important;
            transform: scale(1.05) rotate(1deg) !important;
            box-shadow: 0 8px 32px rgba(164, 0, 0, 0.3) !important;
        }

        /* Buttons */
        .btn {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
            border: none;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .btn-outline-primary {
            color: var(--primary-red);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 249, 250, 0.9) 100%);
            border: 2px solid var(--primary-red);
        }

        .btn-outline-primary:hover {
            background: linear-gradient(135deg, var(--primary-red) 0%, #8b0000 100%);
            color: white;
            border-color: var(--primary-red);
            box-shadow: 0 8px 25px rgba(164, 0, 0, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #218838 0%, #1ea88a 100%);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        }

        .btn-secondary {
            background: var(--bg-light);
            border-color: var(--border-light);
            color: var(--text-dark);
        }

        .btn-secondary:hover {
            background: #e9ecef;
            border-color: #dee2e6;
            color: var(--text-dark);
        }

        .btn-danger {
            background: #dc3545;
            border-color: #dc3545;
        }

        .btn-sm {
            padding: 0.3rem 0.7rem;
            font-size: 0.75rem;
        }

        /* Button States */
        .btn-primary:active, .btn-primary.active, .btn-primary:focus,
        .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary:focus {
            background: var(--primary-red) !important;
            border-color: var(--primary-red) !important;
            color: white !important;
            box-shadow: 0 0 0 2px rgba(164, 0, 0, 0.25) !important;
        }

        .btn-success:active, .btn-success.active, .btn-success:focus {
            background: #218838 !important;
            border-color: #218838 !important;
            box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.25) !important;
        }

        .btn-secondary:active, .btn-secondary.active, .btn-secondary:focus {
            background: #e9ecef !important;
            border-color: #dee2e6 !important;
            color: var(--text-dark) !important;
            box-shadow: 0 0 0 2px rgba(108, 117, 125, 0.25) !important;
        }

        .btn-danger:active, .btn-danger.active, .btn-danger:focus {
            background: #c82333 !important;
            border-color: #c82333 !important;
            box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.25) !important;
        }

        /* Tabs */
        .nav-tabs {
            border-bottom: none;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, rgba(248, 249, 250, 0.8) 0%, rgba(233, 236, 239, 0.8) 100%);
            border-radius: 12px;
            padding: 0.4rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .nav-tabs .nav-link {
            border: none;
            border-radius: 8px;
            padding: 0.6rem 0.9rem;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-muted);
            background: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 0 0.1rem;
            position: relative;
            overflow: hidden;
        }

        .nav-tabs .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .nav-tabs .nav-link:hover::before {
            left: 100%;
        }

        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: var(--primary-red);
            background: rgba(164, 0, 0, 0.1);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(164, 0, 0, 0.2);
        }

        .nav-tabs .nav-link.active {
            color: white !important;
            background: linear-gradient(135deg, var(--primary-red) 0%, #8b0000 100%) !important;
            border: none !important;
            box-shadow: 0 4px 16px rgba(164, 0, 0, 0.35);
            transform: translateY(-2px);
        }

        /* Personal and Links Fields - Modern Card Style */
        .info-field {
            border: none;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.8rem;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .info-field:hover {
            box-shadow: 0 8px 32px rgba(164, 0, 0, 0.1);
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.95);
        }

        .info-label {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.8rem;
            margin-bottom: 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.8;
        }

        .info-value {
            font-size: 0.9rem;
            color: var(--text-dark);
            min-height: 24px;
            display: flex;
            align-items: center;
        }

        .info-value.editable {
            cursor: pointer;
            padding: 0.3rem;
            border-radius: 6px;
            transition: all 0.2s ease;
            position: relative;
        }

        .info-value.editable:hover {
            background: rgba(164, 0, 0, 0.05);
        }

        .info-value.editable:hover::after {
            content: '✎';
            position: absolute;
            right: -20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-red);
            font-size: 0.7rem;
            opacity: 0.6;
        }

        .info-subtext {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.3rem;
            font-style: italic;
        }

        .info-subtext.editable {
            cursor: pointer;
            padding: 0.2rem;
            border-radius: 4px;
            transition: all 0.2s ease;
            position: relative;
        }

        .info-subtext.editable:hover {
            background: rgba(164, 0, 0, 0.04);
        }

        .info-subtext.editable:hover::after {
            content: '✎';
            position: absolute;
            right: -16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-red);
            font-size: 0.6rem;
            opacity: 0.5;
        }

        /* Editable Fields - Legacy support for other sections */
        .editable {
            cursor: pointer;
            position: relative;
            min-height: 20px;
            border-radius: 3px;
            padding: 0.2rem 0;
            transition: all 0.2s ease;
        }

        .editable:hover {
            background: rgba(164, 0, 0, 0.05);
        }

        .editable:hover::after {
            content: '✎';
            position: absolute;
            right: -18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-red);
            font-size: 0.7rem;
            opacity: 0.6;
        }

        .form-control {
            border: 1px solid var(--primary-red) !important;
            border-radius: 4px !important;
            padding: 0.4rem 0.6rem !important;
            font-size: 0.85rem !important;
            transition: box-shadow 0.2s ease !important;
        }

        .form-control:focus {
            box-shadow: 0 0 0 2px rgba(164, 0, 0, 0.15) !important;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.4rem;
            font-size: 0.8rem;
        }

        /* Summary Section - Single Border Always */
        #summary-content {
            white-space: pre-line;
            font-size: 0.9rem;
            min-height: 100px;
            padding: 0.9rem;
            border: 2px solid var(--border-light);
            border-radius: 6px;
            background: white;
            cursor: pointer;
            transition: border-color 0.2s ease;
            line-height: 1.5;
        }

        #summary-content:hover {
            border-color: var(--primary-red);
        }

        #summary-content.editing {
            border-color: var(--primary-red);
        }

        #summary-content textarea {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            resize: none !important;
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
            height: 100% !important;
            font-family: inherit !important;
            font-size: inherit !important;
            line-height: inherit !important;
        }

        .summary-counter {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.5rem;
            text-align: right;
        }

        /* Contact Fields - Clean Layout */
        .contact-row {
            border: none;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.8rem;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .contact-row:hover {
            box-shadow: 0 8px 32px rgba(164, 0, 0, 0.15);
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.95);
        }

        .contact-label {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.8rem;
            margin-bottom: 0.3rem;
        }

        .contact-value {
            margin-bottom: 0.5rem;
        }

        .messengers {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .messenger-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            user-select: none;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .messenger-tag::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .messenger-tag:hover::before {
            left: 100%;
        }

        .messenger-tag.active {
            color: white;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
        }

        .messenger-tag.inactive {
            background: rgba(255, 255, 255, 0.9);
            color: var(--text-muted);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .messenger-tag:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .messenger-tag svg {
            width: 14px;
            height: 14px;
        }

        /* Individual messenger colors */
        .messenger-tag[data-messenger="WhatsApp"].active {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
        }

        .messenger-tag[data-messenger="Zalo"].active {
            background: linear-gradient(135deg, #0068FF 0%, #0052CC 100%);
        }

        .messenger-tag[data-messenger="Viber"].active {
            background: linear-gradient(135deg, #665CAC 0%, #59267C 100%);
        }

        .messenger-tag[data-messenger="Telegram"].active {
            background: linear-gradient(135deg, #0088cc 0%, #006699 100%);
        }

        /* Education Cards */
        .education-card {
            border: none;
            border-radius: 12px;
            margin-bottom: 0.8rem;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .education-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }

        .education-card:hover::before {
            left: 100%;
        }

        .education-card:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            transform: translateY(-4px) scale(1.02);
            background: rgba(255, 255, 255, 0.95);
        }

        .education-card .card-body {
            padding: 0.9rem;
        }

        .education-form-card {
            border: 2px solid var(--primary-red);
            border-radius: 10px;
            margin-bottom: 0.8rem;
            background: linear-gradient(135deg, rgba(164, 0, 0, 0.02) 0%, rgba(164, 0, 0, 0.01) 100%);
            box-shadow: 0 3px 12px rgba(164, 0, 0, 0.15);
        }

        .education-form-card .card-body {
            padding: 0.9rem;
        }

        .edu-edit {
            cursor: pointer;
            padding: 0.1rem;
            border-radius: 3px;
            transition: background 0.2s ease;
        }

        .edu-edit:hover {
            background: rgba(164, 0, 0, 0.05);
        }

        /* Section Headers */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.7rem 0;
        }

        .section-header h5 {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Popover Styles */
        .popover {
            max-width: 350px;
            font-size: 0.8rem;
            background: #2c3e50;
            border: none;
            border-radius: 6px;
        }

        .popover-header {
            background: #2c3e50;
            color: white;
            font-weight: 600;
            border-bottom: 1px solid #34495e;
        }

        .popover-body {
            padding: 0.8rem;
            background: #2c3e50;
            color: white;
        }

        .popover.bs-popover-bottom > .popover-arrow::after { border-bottom-color: #2c3e50; }
        .popover.bs-popover-top > .popover-arrow::after { border-top-color: #2c3e50; }
        .popover.bs-popover-start > .popover-arrow::after { border-left-color: #2c3e50; }
        .popover.bs-popover-end > .popover-arrow::after { border-right-color: #2c3e50; }

        /* Help Icon */
        .help-icon {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 0.8rem;
            padding: 0;
            margin-left: 0.3rem;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .help-icon:hover {
            color: var(--primary-red);
        }

        /* Toast */
        .toast {
            font-size: 0.85rem;
        }

        /* Text Styles */
        .text-muted {
            font-size: 0.75rem;
            color: var(--text-muted) !important;
        }

        .saving {
            color: var(--primary-red);
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Grid */
        .row.g-2 > * {
            padding: 0.25rem;
        }

        /* Tab Content Spacing */
        .tab-pane {
            min-height: 300px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container.mt-4 {
                margin-top: 1rem !important;
                padding: 0 0.8rem;
            }
            
            .card-body {
                padding: 1.2rem;
            }
            
            .table th {
                width: 120px;
                padding: 0.6rem;
                font-size: 0.75rem;
            }
            
            .table td {
                padding: 0.6rem;
            }

            .nav-tabs .nav-link {
                padding: 0.5rem 0.7rem;
                font-size: 0.8rem;
            }

            #summary-content {
                min-height: 80px;
                padding: 0.7rem;
            }

            .messengers {
                gap: 0.3rem;
            }

            .messenger-tag {
                font-size: 0.65rem;
                padding: 0.1rem 0.4rem;
            }

            .contact-row {
                padding: 0.6rem;
            }
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Swiss Coding Academy</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="<?= base_url('logout') ?>">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Welcome, <?php
                        if (!empty($user['preferred_display_name'])) {
                            echo esc($user['preferred_display_name']);
                        } elseif (!empty($user['given_name'])) {
                            echo esc($user['given_name']);
                        } else {
                            echo esc($user['username']);
                        }
                        ?>!</h3>
                    </div>
                    <div class="card-body">
                        <div class="photo-section">
                            <?php if (!empty($user['photo'])): ?>
                                <img src="<?= base_url('uploads/photos/' . $user['photo']) ?>" alt="User Photo"
                                    style="max-width:160px; max-height:200px; object-fit:cover; margin-bottom: 1rem;" />
                            <?php endif; ?>
                            <div>
                                <a href="<?= base_url('dashboard/uploadPhoto') ?>" class="btn btn-outline-primary me-2">Upload Photo</a>
                                <a href="<?= base_url('dashboard/downloadCV') ?>" class="btn btn-success">Download CV</a>
                            </div>
                        </div>

                        <!-- Tabs navigation -->
                        <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="personal-tab" data-bs-toggle="tab"
                                    data-bs-target="#personal" type="button" role="tab">Personal</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="contacts-tab" data-bs-toggle="tab"
                                    data-bs-target="#contacts" type="button" role="tab">Contacts</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="links-tab" data-bs-toggle="tab" data-bs-target="#links"
                                    type="button" role="tab">Links</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="summary-tab" data-bs-toggle="tab" data-bs-target="#summary"
                                    type="button" role="tab">Summary</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="education-tab" data-bs-toggle="tab"
                                    data-bs-target="#education" type="button" role="tab">Education</button>
                            </li>
                        </ul>

                        <div class="tab-content" id="profileTabsContent">
                            <!-- Personal Information Tab -->
                            <div class="tab-pane fade show active" id="personal" role="tabpanel">
                                <div class="info-field">
                                    <div class="info-label">Full Name</div>
                                    <div class="info-value editable" data-field="full_name">
                                        <?= esc($user['full_name'] ?? 'Add your full name...') ?>
                                    </div>
                                </div>

                                <div class="info-field">
                                    <div class="info-label">Anglicized Name</div>
                                    <div class="info-value editable" data-field="preferred_display_name">
                                        <?= esc($user['preferred_display_name'] ?? 'Add your preferred name...') ?>
                                    </div>
                                </div>

                                <div class="info-field">
                                    <div class="info-label">City</div>
                                    <div class="info-value editable" data-field="city">
                                        <?= esc($user['city'] ?? 'Add your city...') ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Contacts Tab -->
                            <div class="tab-pane fade" id="contacts" role="tabpanel">
                                <div class="contact-row">
                                    <div class="contact-label">Primary Phone</div>
                                    <div class="contact-value">
                                        <span class="editable" data-field="primary_phone"><?= esc($user['primary_phone'] ?? '-') ?></span>
                                    </div>
                                    <div class="messengers" id="primary-messengers"></div>
                                </div>

                                <div class="contact-row">
                                    <div class="contact-label">Secondary Phone</div>
                                    <div class="contact-value">
                                        <span class="editable" data-field="secondary_phone"><?= esc($user['secondary_phone'] ?? '-') ?></span>
                                    </div>
                                    <div class="messengers" id="secondary-messengers"></div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <span class="editable" data-field="secondary_phone_label">
                                                <?= ($user['secondary_phone_label'] ?? '') !== '' ? 'Label: ' . esc($user['secondary_phone_label']) : 'Add label...' ?>
                                            </span>
                                        </small>
                                    </div>
                                </div>

                                <div class="contact-row">
                                    <div class="contact-label">Email</div>
                                    <div class="contact-value">
                                        <span class="editable" data-field="email"><?= esc($user['email'] ?? '-') ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Links Tab -->
                            <div class="tab-pane fade" id="links" role="tabpanel">
                                <div class="info-field">
                                    <div class="info-label">LinkedIn Profile</div>
                                    <div class="info-value editable" data-field="linkedin">
                                        <?= esc($user['linkedin'] ?? 'Add your LinkedIn URL...') ?>
                                    </div>
                                </div>

                                <div class="info-field">
                                    <div class="info-label">GitHub Profile</div>
                                    <div class="info-value editable" data-field="github_link">
                                        <?= esc($user['github_link'] ?? 'Add your GitHub URL...') ?>
                                    </div>
                                </div>

                                <div class="info-field">
                                    <div class="info-label">Additional Link 1</div>
                                    <div class="info-value editable" data-field="link1">
                                        <?= esc($user['link1'] ?? 'Add additional link...') ?>
                                    </div>
                                    <div class="info-subtext editable" data-field="link1_label">
                                        <?= ($user['link1_label'] ?? '') !== '' ? esc($user['link1_label']) : 'Add label for this link...' ?>
                                    </div>
                                </div>

                                <div class="info-field">
                                    <div class="info-label">Additional Link 2</div>
                                    <div class="info-value editable" data-field="link2">
                                        <?= esc($user['link2'] ?? 'Add additional link...') ?>
                                    </div>
                                    <div class="info-subtext editable" data-field="link2_label">
                                        <?= ($user['link2_label'] ?? '') !== '' ? esc($user['link2_label']) : 'Add label for this link...' ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Summary Tab -->
                            <div class="tab-pane fade" id="summary" role="tabpanel">
                                <div class="mb-3">
                                    <label for="summary-content" class="form-label">
                                        Summary (max 400 chars)
                                        <button type="button" class="help-icon" data-bs-toggle="popover" data-bs-trigger="focus" data-bs-content="" data-bs-html="true" id="summary-help-btn">❓</button>
                                    </label>
                                    <div id="summary-content"><?= esc($user['summary'] ?? 'Click to add your professional summary...') ?></div>
                                    <div class="summary-counter">
                                        <span id="summary-length"><?= isset($user['summary']) ? mb_strlen($user['summary']) : 0 ?></span>/400
                                    </div>
                                </div>
                            </div>

                            <!-- Education Tab -->
                            <div class="tab-pane fade" id="education" role="tabpanel">
                                <div class="section-header">
                                    <h5>Education</h5>
                                    <button id="add-education-btn" class="btn btn-outline-primary btn-sm">+ Add</button>
                                </div>
                                <div id="education-list"></div>
                                <div id="education-form-block" style="display:none;"></div>
                            </div>
                        </div>

                        <!-- Base editable fields script -->
                        <script>
                            document.querySelectorAll('.editable').forEach(function (element) {
                                element.addEventListener('click', function () {
                                    if (element.querySelector('input')) return;
                                    let oldValue = element.innerText.trim();
                                    
                                    // Handle placeholder text
                                    if (oldValue === '-' || oldValue.includes('Add ') || oldValue.includes('Click to add')) {
                                        oldValue = '';
                                    }
                                    
                                    const input = document.createElement('input');
                                    input.type = 'text';
                                    input.value = oldValue;
                                    input.className = 'form-control';
                                    input.style.maxWidth = '300px';
                                    input.style.width = '100%';
                                    element.innerHTML = '';
                                    element.appendChild(input);
                                    input.focus();
                                    input.addEventListener('blur', save);
                                    input.addEventListener('keydown', function (e) {
                                        if (e.key === 'Enter') {
                                            save();
                                        } else if (e.key === 'Escape') {
                                            element.innerHTML = oldValue || getPlaceholder(element.dataset.field);
                                        }
                                    });
                                    
                                    function getPlaceholder(field) {
                                        const placeholders = {
                                            'full_name': 'Add your full name...',
                                            'preferred_display_name': 'Add your preferred name...',
                                            'city': 'Add your city...',
                                            'linkedin': 'Add your LinkedIn URL...',
                                            'github_link': 'Add your GitHub URL...',
                                            'link1': 'Add additional link...',
                                            'link2': 'Add additional link...',
                                            'link1_label': 'Add label for this link...',
                                            'link2_label': 'Add label for this link...',
                                            'primary_phone': '-',
                                            'secondary_phone': '-',
                                            'secondary_phone_label': 'Add label...',
                                            'email': '-'
                                        };
                                        return placeholders[field] || '-';
                                    }
                                    
                                    function save() {
                                        const newValue = input.value.trim();
                                        if (newValue === oldValue) {
                                            element.innerHTML = oldValue || getPlaceholder(element.dataset.field);
                                            return;
                                        }
                                        element.innerHTML = '<span class="saving">Saving...</span>';
                                        fetch('<?= base_url('dashboard/updateField') ?>', {
                                            method: 'POST',
                                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                            body: 'field=' + encodeURIComponent(element.dataset.field) + '&value=' + encodeURIComponent(newValue)
                                        })
                                            .then(r => r.json())
                                            .then(data => {
                                                if (data.success) {
                                                    element.innerHTML = data.value || getPlaceholder(element.dataset.field);
                                                } else {
                                                    element.innerHTML = oldValue || getPlaceholder(element.dataset.field);
                                                    showValidationToast(data.message || 'Update failed');
                                                }
                                            })
                                            .catch(() => {
                                                element.innerHTML = oldValue || getPlaceholder(element.dataset.field);
                                                showValidationToast('Update failed');
                                            });
                                    }
                                });
                            });
                        </script>

                        <!-- Summary script -->
                        <script>
                            const summaryHelp = `
        <div>
        📌 <strong>Purpose:</strong><br>
        A short introductory paragraph (2–3 lines) that quickly tells recruiters:
        <ul style='margin: 8px 0; padding-left: 18px;'>
            <li>Who you are professionally</li>
            <li>What you're looking for</li>
            <li>What your key strengths are</li>
        </ul>
        This section helps make a strong first impression — especially useful for junior candidates or career changers. <br><br>

    🔧 <strong>How to fill it in:</strong>
        <ul style='margin: 8px 0; padding-left: 18px;'>
            <li>Keep it brief: 250–300 characters max</li>
            <li>Focus on your most relevant skills and intentions.</li>
            <li>Write in 1st person without using "I" (standard for CVs)</li>
            <li>Avoid generic phrases like "hardworking team player"</li>
        </ul>
        </div>
        `;

                            (function () {
                                const summaryDiv = document.getElementById('summary-content');
                                if (!summaryDiv) return;
                                
                                summaryDiv.addEventListener('click', function () {
                                    if (summaryDiv.querySelector('textarea')) return;
                                    let oldValue = summaryDiv.innerText.trim();
                                    if (oldValue === '-' || oldValue.includes('Click to add')) oldValue = '';
                                    
                                    const textarea = document.createElement('textarea');
                                    textarea.value = oldValue;
                                    textarea.maxLength = 400;
                                    
                                    summaryDiv.innerHTML = '';
                                    summaryDiv.appendChild(textarea);
                                    summaryDiv.classList.add('editing');
                                    textarea.focus();
                                    
                                    textarea.addEventListener('input', function () {
                                        let len = textarea.value.length;
                                        let counter = document.getElementById('summary-length');
                                        if (counter) counter.textContent = len;
                                    });
                                    
                                    textarea.addEventListener('blur', saveSummary);
                                    textarea.addEventListener('keydown', function (e) {
                                        if (e.key === 'Escape') {
                                            summaryDiv.classList.remove('editing');
                                            summaryDiv.innerHTML = oldValue || 'Click to add your professional summary...';
                                            let counter = document.getElementById('summary-length');
                                            if (counter) counter.textContent = oldValue.length;
                                        }
                                    });
                                    
                                    function saveSummary() {
                                        const newValue = textarea.value.trim();
                                        summaryDiv.classList.remove('editing');
                                        
                                        if (newValue === oldValue) {
                                            summaryDiv.innerHTML = oldValue || 'Click to add your professional summary...';
                                            let counter = document.getElementById('summary-length');
                                            if (counter) counter.textContent = newValue.length;
                                            return;
                                        }
                                        if (newValue.length > 400) {
                                            showValidationToast('Summary cannot exceed 400 characters');
                                            summaryDiv.innerHTML = oldValue || 'Click to add your professional summary...';
                                            let counter = document.getElementById('summary-length');
                                            if (counter) counter.textContent = oldValue.length;
                                            return;
                                        }
                                        summaryDiv.innerHTML = '<span class="saving">Saving...</span>';
                                        fetch('<?= base_url('dashboard/updateField') ?>', {
                                            method: 'POST',
                                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                            body: 'field=summary&value=' + encodeURIComponent(newValue)
                                        })
                                            .then(r => r.json())
                                            .then(data => {
                                                if (data.success) {
                                                    summaryDiv.innerHTML = data.value || 'Click to add your professional summary...';
                                                    let counter = document.getElementById('summary-length');
                                                    if (counter) counter.textContent = (data.value || '').length;
                                                } else {
                                                    summaryDiv.innerHTML = oldValue || 'Click to add your professional summary...';
                                                    let counter = document.getElementById('summary-length');
                                                    if (counter) counter.textContent = oldValue.length;
                                                    showValidationToast(data.message || 'Update failed');
                                                }
                                            })
                                            .catch(() => {
                                                summaryDiv.innerHTML = oldValue || 'Click to add your professional summary...';
                                                let counter = document.getElementById('summary-length');
                                                if (counter) counter.textContent = oldValue.length;
                                                showValidationToast('Update failed');
                                            });
                                    }
                                });
                                
                                // Initialize popover
                                document.addEventListener('DOMContentLoaded', function () {
                                    var summaryHelpBtn = document.getElementById('summary-help-btn');
                                    if (summaryHelpBtn) {
                                        summaryHelpBtn.setAttribute('data-bs-content', summaryHelp.trim());
                                        new bootstrap.Popover(summaryHelpBtn, { html: true });
                                    }
                                });
                            })();
                        </script>

                        <!-- Toast for validation errors -->
                        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
                            <div id="validationToast" class="toast align-items-center text-bg-danger border-0"
                                role="alert">
                                <div class="d-flex">
                                    <div class="toast-body" id="validationToastBody"></div>
                                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                        data-bs-dismiss="toast"></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toast notification function
        function showValidationToast(message) {
            const toastBody = document.getElementById('validationToastBody');
            toastBody.textContent = message;
            const toastEl = document.getElementById('validationToast');
            const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
            toast.show();
        }

        // Education tab logic
        function renderEducationItem(item) {
            return `<div class="card education-card" data-id="${item.id}">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <div class="mb-1" style="font-size: 0.8rem;"><strong>Program:</strong> <span class="edu-edit" data-field="program">${item.program ? escapeHtml(item.program) : '-'}</span></div>
                    <div class="mb-1" style="font-size: 0.8rem;"><strong>Institution:</strong> <span class="edu-edit" data-field="institution">${item.institution ? escapeHtml(item.institution) : '-'}</span></div>
                    <div class="mb-1" style="font-size: 0.8rem;"><strong>Period:</strong> <span class="edu-edit" data-field="year_start">${item.year_start || '-'}</span> - <span class="edu-edit" data-field="year_end">${item.year_end || '-'}</span></div>
                    <div style="font-size: 0.8rem;"><strong>Description:</strong> <span class="edu-edit" data-field="degree">${item.degree ? escapeHtml(item.degree) : '-'}</span></div>
                </div>
                <button class="btn btn-danger btn-sm delete-edu" style="font-size: 0.7rem;">Delete</button>
            </div>
        </div>
    </div>`;
        }

        function escapeHtml(text) {
            if (!text) return '';
            return text.replace(/[&<>"']/g, function (m) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', '\'': '&#39;' }[m];
            });
        }

        function renderEducationForm() {
            const programHelp = `
        <div>
        📌 <strong>Purpose:</strong> Shows what you studied — this is the key attention grabber for recruiters.<br><br>
        🔧 <strong>How to fill it in:</strong>
        <ul style='margin: 8px 0; padding-left: 18px;'>
            <li>Enter the name of the degree program, course, or training.</li>
            <li>For university programs, include your degree level (e.g., "Bachelor of Economics").</li>
            <li>Do not include the school name here — use the next field for that.</li>
        </ul>
        💡 <strong>Examples:</strong>
        <ul style='margin: 8px 0 0 0; padding-left: 18px;'>
            <li>Bachelor of Economics</li>
            <li>Data Analysis from Zero to Hero</li>
            <li>Google Data Analytics Certificate</li>
            <li>SQL for Data Analysis (online course)</li>
        </ul>
        </div>
        `;

            const institutionHelp = `
        <div>
        📌 <strong>Purpose:</strong> Communicates the credibility and brand of your education provider.<br><br>
        🔧 <strong>How to fill it in:</strong>
        <ul style='margin: 8px 0; padding-left: 18px;'>
            <li>For universities: full or abbreviated name.</li>
            <li>For online courses: platform or school name (Coursera, Swiss Coding Academy, etc.)</li>
        </ul>
        💡 <strong>Examples:</strong>
        <ul style='margin: 8px 0 0 0; padding-left: 18px;'>
            <li>Hanoi University of Science and Technology</li>
            <li>Coursera</li>
            <li>Swiss Coding Academy</li>
        </ul>
        </div>
        `;

            const degreeHelp = `
        <div>
        📌 <strong>Purpose:</strong> Quickly summarizes what skills or tools you learned.<br><br>
        🔧 <strong>How to fill it in:</strong>
        <ul style='margin: 8px 0; padding-left: 18px;'>
            <li>List 3–6 key tools, topics, or areas of focus.</li>
            <li>Optionally, mention the final project or learning format.</li>
        </ul>
        💡 <strong>Examples:</strong>
        <ul style='margin: 8px 0 0 0; padding-left: 18px;'>
            <li>SQL, Excel, Python, Power BI, sales analytics</li>
            <li>Econometrics, statistics, modeling</li>
            <li>Data visualization, dashboards, Tableau</li>
        </ul>
        </div>
        `;

            return `<div class="card education-form-card">
        <div class="card-body">
            <form id="education-form">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label">
                            Program/Course Name
                            <button type="button" class="help-icon" data-bs-toggle="popover" data-bs-trigger="focus" data-bs-content='${programHelp.replace(/'/g, "&#39;")}' data-bs-html="true">❓</button>
                        </label>
                        <input type="text" name="program" class="form-control" maxlength="255" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            Institution/Platform
                            <button type="button" class="help-icon" data-bs-toggle="popover" data-bs-trigger="focus" data-bs-content='${institutionHelp.replace(/'/g, "&#39;")}' data-bs-html="true">❓</button>
                        </label>
                        <input type="text" name="institution" class="form-control" maxlength="255" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Year Start</label>
                        <input type="number" name="year_start" class="form-control" min="1900" max="2100" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Year End</label>
                        <input type="number" name="year_end" class="form-control" min="1900" max="2100">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            Brief Description / Key Topics
                            <button type="button" class="help-icon" data-bs-toggle="popover" data-bs-trigger="focus" data-bs-content='${degreeHelp.replace(/'/g, "&#39;")}' data-bs-html="true">❓</button>
                        </label>
                        <input type="text" name="degree" class="form-control" maxlength="255">
                    </div>
                </div>
                <div class="mt-3 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-secondary btn-sm" id="cancel-edu-form">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm">Save</button>
                </div>
            </form>
        </div>
    </div>`;
        }

        function loadEducation() {
            fetch('<?= base_url('dashboard/educationList') ?>')
                .then(r => r.json())
                .then(data => {
                    const list = document.getElementById('education-list');
                    list.innerHTML = '';
                    if (data.success && data.data.length) {
                        data.data.forEach(item => {
                            list.innerHTML += renderEducationItem(item);
                        });
                    } else {
                        list.innerHTML = '<div class="text-muted text-center py-3" style="font-size: 0.8rem;">No education entries yet. Click "Add" to get started!</div>';
                    }

                    // Bind delete buttons
                    document.querySelectorAll('.delete-edu').forEach(btn => {
                        btn.onclick = function () {
                            const card = btn.closest('.card');
                            const id = card.getAttribute('data-id');
                            fetch('<?= base_url('dashboard/deleteEducation') ?>/' + id, { method: 'POST' })
                                .then(r => r.json())
                                .then(res => { if (res.success) { loadEducation(); } });
                        };
                    });

                    // Bind edit fields
                    document.querySelectorAll('.edu-edit').forEach(span => {
                        span.onclick = function () {
                            if (span.querySelector('input')) return;
                            const oldValue = span.innerText === '-' ? '' : span.innerText;
                            const field = span.getAttribute('data-field');
                            let input;
                            if (field === 'year_start' || field === 'year_end') {
                                input = document.createElement('input');
                                input.type = 'number';
                                input.min = 1900;
                                input.max = 2100;
                                input.value = oldValue;
                                input.className = 'form-control';
                                input.style.maxWidth = '100px';
                            } else {
                                input = document.createElement('input');
                                input.type = 'text';
                                input.value = oldValue;
                                input.className = 'form-control';
                                input.style.maxWidth = '280px';
                            }
                            span.innerHTML = '';
                            span.appendChild(input);
                            input.focus();
                            input.addEventListener('blur', save);
                            input.addEventListener('keydown', function (e) {
                                if (e.key === 'Enter') save();
                                else if (e.key === 'Escape') span.innerHTML = oldValue || '-';
                            });
                            function save() {
                                const newValue = input.value.trim();
                                if (newValue === oldValue) { span.innerHTML = oldValue || '-'; return; }
                                const card = span.closest('.card');
                                const id = card.getAttribute('data-id');
                                const payload = {};
                                payload[field] = newValue;
                                fetch('<?= base_url('dashboard/updateEducation') ?>/' + id, {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                    body: Object.keys(payload).map(k => k + '=' + encodeURIComponent(payload[k])).join('&')
                                })
                                    .then(r => r.json())
                                    .then(res => { if (res.success) { loadEducation(); } else { span.innerHTML = oldValue || '-'; showValidationToast(res.message || 'Update failed'); } })
                                    .catch(() => { span.innerHTML = oldValue || '-'; showValidationToast('Update failed'); });
                            }
                        };
                    });

                    // Update add button state
                    document.getElementById('add-education-btn').disabled = (data.data.length >= 4) || document.getElementById('education-form-block').style.display === 'block';
                });
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadEducation();

            var addBtn = document.getElementById('add-education-btn');
            if (addBtn) {
                addBtn.onclick = function () {
                    const formBlock = document.getElementById('education-form-block');
                    formBlock.innerHTML = renderEducationForm();
                    formBlock.style.display = 'block';
                    addBtn.disabled = true;

                    // Initialize popovers
                    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
                    popoverTriggerList.forEach(function (popoverTriggerEl) {
                        new bootstrap.Popover(popoverTriggerEl, { html: true });
                    });

                    document.getElementById('cancel-edu-form').onclick = function () {
                        formBlock.innerHTML = '';
                        formBlock.style.display = 'none';
                        addBtn.disabled = false;
                    };

                    document.getElementById('education-form').onsubmit = function (e) {
                        e.preventDefault();
                        const fd = new FormData(e.target);
                        const data = Array.from(fd.entries()).map(([k, v]) => k + '=' + encodeURIComponent(v)).join('&');
                        fetch('<?= base_url('dashboard/addEducation') ?>', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: data
                        })
                            .then(r => r.json())
                            .then(res => {
                                if (res.success) {
                                    formBlock.innerHTML = '';
                                    formBlock.style.display = 'none';
                                    addBtn.disabled = false;
                                    loadEducation();
                                } else {
                                    let msg = res.message;
                                    if (typeof msg === 'object' && msg !== null) {
                                        msg = Object.values(msg).flat().join('; ');
                                    }
                                    showValidationToast(msg || 'Add failed');
                                }
                            });
                    };
                };
            }
        });

        // Messenger functionality with real SVG logos
        const MESSENGERS = [
            { 
                name: "WhatsApp", 
                icon: `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.863 3.488"/></svg>`
            },
            { 
                name: "Zalo", 
                icon: `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.568 8.16l-1.292 1.238c-.653-.653-1.554-1.062-2.553-1.062-1.985 0-3.6 1.615-3.6 3.6s1.615 3.6 3.6 3.6c1.985 0 3.6-1.615 3.6-3.6 0-.999-.409-1.9-1.062-2.553l1.238-1.292c.984.984 1.592 2.343 1.592 3.845 0 3.016-2.46 5.476-5.476 5.476s-5.476-2.46-5.476-5.476S9.99 6.46 13.006 6.46c1.502 0 2.861.608 3.845 1.592z"/></svg>`
            },
            { 
                name: "Viber", 
                icon: `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.004 0C6.927 0 2 4.962 2 11.066c0 2.452.744 4.737 2.038 6.665L2.038 24l6.524-1.903C10.486 23.365 11.725 24 13.004 24c6.077 0 11.004-4.962 11.004-11.066S19.081 0 13.004 0zm5.481 15.769c-.212.597-.996 1.092-1.637 1.232-.459.102-1.057.184-3.062-.657-2.709-1.137-4.461-3.896-4.597-4.081-.127-.185-1.07-1.421-1.07-2.711s.679-1.924.923-2.188c.244-.264.53-.33.706-.33s.353.008.508.017c.163.008.381-.062.595.454.218.528.742 1.81.807 1.94.066.131.11.283.022.455-.088.185-.131.299-.264.455-.132.155-.278.348-.396.467-.132.131-.269.272-.116.533.154.264.684 1.127 1.467 1.825 1.009.898 1.857 1.176 2.118 1.307.264.131.415.11.566-.066.154-.176.659-.77.833-1.034.176-.264.35-.22.59-.132.244.088 1.55.731 1.815.864.264.132.44.199.506.31.066.11.066.636-.146 1.233z"/></svg>`
            },
            { 
                name: "Telegram", 
                icon: `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>`
            }
        ];
        
        function renderMessengers(divId, field, selected) {
            const div = document.getElementById(divId);
            if (!div) return;
            
            div.innerHTML = '';
            MESSENGERS.forEach(m => {
                const tag = document.createElement('span');
                tag.className = `messenger-tag ${selected.includes(m.name) ? 'active' : 'inactive'}`;
                tag.innerHTML = `${m.icon}<span>${m.name}</span>`;
                tag.setAttribute('data-messenger', m.name);
                
                tag.addEventListener('click', function() {
                    const isActive = tag.classList.contains('active');
                    if (isActive) {
                        tag.classList.remove('active');
                        tag.classList.add('inactive');
                    } else {
                        tag.classList.remove('inactive');
                        tag.classList.add('active');
                    }
                    
                    // Update server
                    const values = Array.from(div.querySelectorAll('.messenger-tag.active')).map(x => x.getAttribute('data-messenger'));
                    fetch('<?= base_url('dashboard/updateField') ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'field=' + encodeURIComponent(field) + '&value=' + encodeURIComponent(JSON.stringify(values))
                    })
                    .then(r => r.json())
                    .then(data => { 
                        if (!data.success) {
                            showValidationToast(data.message || 'Update failed');
                            // Revert on error
                            if (isActive) {
                                tag.classList.add('active');
                                tag.classList.remove('inactive');
                            } else {
                                tag.classList.add('inactive');
                                tag.classList.remove('active');
                            }
                        }
                    })
                    .catch(() => {
                        showValidationToast('Update failed');
                        // Revert on error
                        if (isActive) {
                            tag.classList.add('active');
                            tag.classList.remove('inactive');
                        } else {
                            tag.classList.add('inactive');
                            tag.classList.remove('active');
                        }
                    });
                });
                
                div.appendChild(tag);
            });
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            renderMessengers('primary-messengers', 'primary_phone_messengers',
                <?= isset($user['primary_phone_messengers']) && $user['primary_phone_messengers'] ? json_encode(json_decode($user['primary_phone_messengers'])) : '[]' ?>);
            renderMessengers('secondary-messengers', 'secondary_phone_messengers',
                <?= isset($user['secondary_phone_messengers']) && $user['secondary_phone_messengers'] ? json_encode(json_decode($user['secondary_phone_messengers'])) : '[]' ?>);
        });
    </script>
</body>

</html>