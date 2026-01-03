<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin Dashboard')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 (Grid Only) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap-grid.min.css" rel="stylesheet">
    
    <!-- Styles -->
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif
    
    <style>
        .rlk-admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .rlk-admin-sidebar {
            width: 250px;
            background-color: var(--rlk-gray-900);
            color: var(--rlk-gray-300);
            padding: var(--rlk-spacing-lg);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .rlk-admin-sidebar-logo {
            font-size: var(--rlk-text-xl);
            font-weight: var(--rlk-font-bold);
            color: var(--rlk-white);
            margin-bottom: var(--rlk-spacing-2xl);
            padding-bottom: var(--rlk-spacing-lg);
            border-bottom: 1px solid var(--rlk-gray-800);
        }
        
        .rlk-admin-nav {
            list-style: none;
            padding: 0;
        }
        
        .rlk-admin-nav-item {
            margin-bottom: var(--rlk-spacing-sm);
        }
        
        .rlk-admin-nav-link {
            color: var(--rlk-gray-300);
            padding: var(--rlk-spacing-md);
            display: block;
            border-radius: var(--rlk-radius-md);
            transition: all var(--rlk-transition-base) ease;
            text-decoration: none;
        }
        
        .rlk-admin-nav-link:hover,
        .rlk-admin-nav-link.active {
            background-color: var(--rlk-primary);
            color: var(--rlk-white);
        }
        
        .rlk-admin-main {
            flex: 1;
            margin-left: 250px;
            background-color: var(--rlk-gray-50);
        }
        
        .rlk-admin-header {
            background-color: var(--rlk-white);
            padding: var(--rlk-spacing-lg);
            box-shadow: var(--rlk-shadow-sm);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .rlk-admin-content {
            padding: var(--rlk-spacing-xl);
        }
        
        .rlk-admin-card {
            background-color: var(--rlk-white);
            border-radius: var(--rlk-radius-lg);
            padding: var(--rlk-spacing-xl);
            box-shadow: var(--rlk-shadow-sm);
            margin-bottom: var(--rlk-spacing-lg);
        }
        
        .rlk-admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .rlk-admin-table th,
        .rlk-admin-table td {
            padding: var(--rlk-spacing-md);
            text-align: left;
            border-bottom: 1px solid var(--rlk-gray-200);
        }
        
        .rlk-admin-table th {
            background-color: var(--rlk-gray-50);
            font-weight: var(--rlk-font-semibold);
            color: var(--rlk-gray-900);
        }
        
        .rlk-admin-button {
            padding: var(--rlk-spacing-sm) var(--rlk-spacing-lg);
            border-radius: var(--rlk-radius-md);
            border: none;
            cursor: pointer;
            font-weight: var(--rlk-font-medium);
            transition: all var(--rlk-transition-base) ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .rlk-admin-button-primary {
            background-color: var(--rlk-primary);
            color: var(--rlk-white);
        }
        
        .rlk-admin-button-primary:hover {
            background-color: var(--rlk-primary-dark);
        }
        
        .rlk-admin-button-danger {
            background-color: var(--rlk-error);
            color: var(--rlk-white);
        }
        
        .rlk-admin-button-danger:hover {
            background-color: #dc2626;
        }
        
        .rlk-admin-button-secondary {
            background-color: var(--rlk-gray-200);
            color: var(--rlk-gray-700);
        }
        
        .rlk-admin-button-secondary:hover {
            background-color: var(--rlk-gray-300);
        }
        
        .rlk-admin-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--rlk-spacing-lg);
            margin-bottom: var(--rlk-spacing-xl);
        }
        
        .rlk-admin-stat-card {
            background-color: var(--rlk-white);
            padding: var(--rlk-spacing-lg);
            border-radius: var(--rlk-radius-lg);
            box-shadow: var(--rlk-shadow-sm);
        }
        
        .rlk-admin-stat-number {
            font-size: var(--rlk-text-3xl);
            font-weight: var(--rlk-font-bold);
            color: var(--rlk-primary);
        }
        
        .rlk-admin-stat-label {
            color: var(--rlk-gray-600);
            font-size: var(--rlk-text-sm);
            margin-top: var(--rlk-spacing-xs);
        }
        
        .rlk-admin-alert {
            padding: var(--rlk-spacing-md);
            border-radius: var(--rlk-radius-md);
            margin-bottom: var(--rlk-spacing-lg);
        }
        
        .rlk-admin-alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }
        
        .rlk-admin-alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="rlk-admin-wrapper">
        <aside class="rlk-admin-sidebar">
            <div class="rlk-admin-sidebar-logo">Admin Panel</div>
            <ul class="rlk-admin-nav">
                <li class="rlk-admin-nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="rlk-admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li class="rlk-admin-nav-item">
                    <a href="{{ route('admin.notifications.index') }}" class="rlk-admin-nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                        Notifications
                    </a>
                </li>
                <li class="rlk-admin-nav-item">
                    <a href="{{ route('admin.services.index') }}" class="rlk-admin-nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        Services
                    </a>
                </li>
                <li class="rlk-admin-nav-item">
                    <a href="{{ route('admin.inquiries.index') }}" class="rlk-admin-nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                        Inquiries
                    </a>
                </li>
                <li class="rlk-admin-nav-item">
                    <a href="{{ route('admin.menus.index') }}" class="rlk-admin-nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                        Menus
                    </a>
                </li>
                <li class="rlk-admin-nav-item">
                    <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="rlk-admin-nav-link" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </aside>
        
        <main class="rlk-admin-main">
            <div class="rlk-admin-header">
                <h1 style="margin: 0; font-size: var(--rlk-text-2xl);">@yield('page-title', 'Dashboard')</h1>
                <div>
                    <span>Welcome, {{ Auth::user()->name }}</span>
                </div>
            </div>
            
            <div class="rlk-admin-content">
                @if(session('success'))
                    <div class="rlk-admin-alert rlk-admin-alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="rlk-admin-alert rlk-admin-alert-error">
                        {{ session('error') }}
                    </div>
                @endif
                
                @if(isset($errors) && $errors->any())
                    <div class="rlk-admin-alert rlk-admin-alert-error">
                        <ul style="margin: 0; padding-left: 1.5rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </main>
    </div>
    
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/js/app.js'])
    @else
        <script src="{{ asset('js/app.js') }}"></script>
    @endif
    @stack('scripts')
</body>
</html>

