<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            padding: 40px 20px;
            line-height: 1.5;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }

        .container-sm {
            max-width: 520px;
        }
        
        h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 24px;
        }
        
        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        
        .alert-error, .alert-danger {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background-color 0.2s, border-color 0.2s;
        }
        
        .btn-primary {
            background-color: #4f46e5;
            color: #ffffff;
        }
        
        .btn-primary:hover {
            background-color: #4338ca;
        }
        
        .btn-success {
            background-color: #10b981;
            color: #ffffff;
        }
        
        .btn-success:hover {
            background-color: #059669;
        }
        
        .btn-danger {
            background-color: #ef4444;
            color: #ffffff;
        }
        
        .btn-danger:hover {
            background-color: #dc2626;
        }
        
        .btn-warning {
            background-color: #f59e0b;
            color: #ffffff;
        }

        .btn-warning:hover {
            background-color: #d97706;
        }
        
        .btn-info {
            background-color: #3b82f6;
            color: #ffffff;
        }

        .btn-info:hover {
            background-color: #2563eb;
        }

        .btn-outline {
            background-color: transparent;
            border-color: #cbd5e1;
            color: #475569;
        }

        .btn-outline:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
            color: #0f172a;
            background-color: #ffffff;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-file-container {
            border: 2px dashed #cbd5e1;
            padding: 20px;
            border-radius: 8px;
            background-color: #f8fafc;
            text-align: center;
        }

        .form-file-input {
            font-size: 0.9rem;
            color: #64748b;
        }
        
        .field-error-msg {
            color: #dc2626;
            font-size: 0.85rem;
            margin-top: 6px;
            font-weight: 500;
        }
        
        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #e2e8f0;
        }
        
        .avatar-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            font-weight: 700;
            color: #475569;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
        }

        small.help-text {
            display: block;
            margin-top: 6px;
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Side-By-Side Clean Pagination Styles */
        .pagination {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .pagination li {
            display: inline-block;
        }

        .pagination a, 
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            color: #475569;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            transition: all 0.15s ease;
        }

        .pagination a:hover {
            color: #4f46e5;
            border-color: #4f46e5;
            background-color: #f5f3ff;
        }

        .pagination .active span,
        .pagination li.active a {
            color: #ffffff;
            background-color: #4f46e5;
            border-color: #4f46e5;
            font-weight: 600;
        }

        .pagination .disabled span,
        .pagination .disabled a {
            color: #94a3b8;
            background-color: #f8fafc;
            border-color: #e2e8f0;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="container <?= (strpos($_SERVER['REQUEST_URI'], 'create') !== false || strpos($_SERVER['REQUEST_URI'], 'edit') !== false || strpos($_SERVER['REQUEST_URI'], 'profile') !== false) ? 'container-sm' : '' ?>">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        
        <?= $this->renderSection('content') ?>
    </div>
</body>
</html>