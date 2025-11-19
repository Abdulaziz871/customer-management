<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer Management System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #F79B72;
            --primary-dark: #e88a61;
            --secondary-color: #2A4759;
            --success-color: #10b981;
            --warning-color: #F79B72;
            --danger-color: #ef4444;
            --light-bg: #EEEEEE;
            --card-bg: #FFFFFF;
            --text-dark: #2A4759;
            --text-muted: #DDDDDD;
            --card-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --card-shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background: var(--light-bg);
            min-height: 100vh;
        }

        .main-wrapper {
            background-color: var(--light-bg);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Navigation */
        .sidebar {
            background: var(--secondary-color);
            min-height: 100vh;
            height: 100%;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            padding: 2rem 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-column {
            min-height: 100vh;
            position: relative;
        }

        .content-wrapper {
            flex: 1;
            margin-left: 250px;
            min-height: 100vh;
        }

        .sidebar-brand {
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 2rem;
        }

        .sidebar-brand h4 {
            color: #fff;
            font-weight: 700;
            font-size: 1.25rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-brand .icon-wrapper {
            width: 45px;
            height: 45px;
            background: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-menu li {
            margin-bottom: 0.5rem;
        }

        .nav-menu a {
            color: #DDDDDD;
            text-decoration: none;
            padding: 0.875rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-weight: 500;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background-color: rgba(247, 155, 114, 0.15);
            color: #fff;
            border-left-color: var(--primary-color);
        }

        .nav-menu a i {
            width: 20px;
            text-align: center;
            font-size: 1.125rem;
        }

        /* Main Content Area */
        .content-area {
            padding: 2rem;
            background-color: var(--light-bg);
        }

        /* Top Bar */
        .top-bar {
            background: var(--card-bg);
            padding: 1.5rem 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .page-subtitle {
            color: #6b7280;
            font-size: 0.925rem;
            margin-top: 0.25rem;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            background: var(--card-bg);
            margin-bottom: 2rem;
        }

        .card-header {
            background: var(--primary-color);
            color: #fff;
            border: none;
            padding: 1.5rem;
            font-weight: 600;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Buttons */
        .btn {
            padding: 0.625rem 1.5rem;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary-color);
            color: #fff;
            box-shadow: 0 2px 4px rgba(247, 155, 114, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(247, 155, 114, 0.4);
            color: #fff;
        }

        .btn-secondary {
            background: var(--secondary-color);
            color: #fff;
        }

        .btn-secondary:hover {
            background: #1f3647;
            color: #fff;
        }

        .btn-success {
            background: var(--success-color);
            color: #fff;
        }

        .btn-success:hover {
            background: #059669;
            color: #fff;
        }

        .btn-warning {
            background: #f59e0b;
            color: #fff;
        }

        .btn-warning:hover {
            background: #d97706;
            color: #fff;
        }

        .btn-danger {
            background: var(--danger-color);
            color: #fff;
        }

        .btn-danger:hover {
            background: #dc2626;
            color: #fff;
        }

        .btn-info {
            background: #06b6d4;
            color: #fff;
        }

        .btn-info:hover {
            background: #0891b2;
            color: #fff;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin: 0 0.25rem;
        }

        /* Table */
        .table-container {
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .table {
            margin: 0;
        }

        .table thead {
            background: var(--secondary-color);
            color: #fff;
        }

        .table thead th {
            border: none;
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--text-muted);
            color: var(--text-dark);
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f9fafb;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Forms */
        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.5rem;
            font-size: 0.925rem;
        }

        .form-control,
        .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-weight: 500;
            box-shadow: var(--card-shadow);
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
        }

        /* Badges */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
        }

        /* Pagination */
        .pagination {
            margin-top: 2rem;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }

        .page-item {
            margin: 0;
            list-style: none;
        }

        .page-link {
            border: 2px solid var(--text-muted);
            color: var(--text-dark);
            padding: 0.5rem 0.875rem;
            margin: 0;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            background: var(--card-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            min-height: 40px;
            text-decoration: none;
            cursor: pointer;
            font-size: 0.925rem;
        }

        .page-link:hover:not(.page-item.disabled .page-link) {
            background: var(--primary-color);
            color: #fff !important;
            border-color: var(--primary-color);
        }

        .page-link:focus {
            box-shadow: 0 0 0 3px rgba(247, 155, 114, 0.2);
            z-index: 2;
            outline: none;
        }

        .page-item.active .page-link {
            background: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #fff !important;
            box-shadow: 0 2px 4px rgba(247, 155, 114, 0.3);
        }

        .page-item.disabled .page-link {
            background: var(--light-bg) !important;
            border-color: var(--text-muted) !important;
            color: #9ca3af !important;
            cursor: not-allowed;
            opacity: 0.6;
            pointer-events: none;
        }

        .page-link svg {
            width: 14px;
            height: 14px;
            fill: currentColor;
        }

        /* Hide default Laravel pagination styling */
        nav[role="navigation"] {
            display: flex;
            justify-content: center;
        }

        nav[role="navigation"] > div {
            display: none;
        }

        /* Stats Cards */
        .stat-card {
            background: var(--primary-color);
            color: #fff;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: var(--card-shadow-lg);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .content-wrapper {
                margin-left: 0;
            }

            .content-area {
                padding: 1rem;
            }

            .table-container {
                overflow-x: auto;
            }
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h4>
                <div class="icon-wrapper">
                    <i class="fas fa-users-cog"></i>
                </div>
                <span>CRM System</span>
            </h4>
        </div>
        <ul class="nav-menu">
            <li>
                <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.index') || request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Customers</span>
                </a>
            </li>
            <li>
                <a href="{{ route('customers.create') }}" class="{{ request()->routeIs('customers.create') ? 'active' : '' }}">
                    <i class="fas fa-user-plus"></i>
                    <span>Add Customer</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="content-wrapper">
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>
