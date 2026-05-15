<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'School Management System') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@300;400;500;600;700&family=Battambang:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #06b6d4;
            --dark-color: #1e293b;
            --light-bg: #f8fafc;
            --card-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --card-shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }
        
        body {
            font-family: 'Noto Sans Khmer', 'Battambang', sans-serif;
            background-color: #f1f5f9;
        }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }
        
        .sidebar-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        
        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .sidebar-logo-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: white;
            font-weight: 700;
        }
        
        .sidebar-brand h4 {
            color: white;
            font-weight: 700;
            margin: 0;
            font-size: 1.25rem;
        }
        
        .sidebar-brand span {
            color: #94a3b8;
            font-size: 0.75rem;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .sidebar-menu-item {
            padding: 0.75rem 1.5rem;
            color: #94a3b8;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s;
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .sidebar-menu-item:hover, .sidebar-menu-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left: 3px solid var(--primary-color);
        }
        
        .sidebar-menu-item i {
            width: 20px;
            text-align: center;
        }
        
        .sidebar-divider {
            padding: 1rem 1.5rem 0.5rem;
            color: #64748b;
            font-size: 0.75rem;
            text-align: center;
        }
        
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
        }
        
        .top-navbar {
            background: white;
            box-shadow: var(--card-shadow);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem;
            border-radius: 8px;
            text-decoration: none;
            color: #1e293b;
            background: none;
            border: none;
        }
        
        .user-dropdown .dropdown-toggle:hover {
            background: #f1f5f9;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .user-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .content-wrapper {
            padding: 2rem;
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s;
        }
        
        .card:hover {
            box-shadow: var(--card-shadow-lg);
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            color: #1e293b;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-shadow-lg);
        }
        
        .stat-card .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.2;
        }
        
        .stat-card .stat-label {
            font-size: 0.875rem;
            color: #64748b;
            margin-top: 0.25rem;
        }
        
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            transition: all 0.2s;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .table tbody tr:hover {
            background: #f8fafc;
        }
        
        .badge {
            padding: 0.35em 0.65em;
            font-weight: 500;
            border-radius: 6px;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 0.625rem 1rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        .dropdown-menu {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--card-shadow-lg);
        }
        
        .dropdown-item {
            padding: 0.625rem 1rem;
            border-radius: 4px;
        }
        
        .dropdown-item:hover {
            background: #f1f5f9;
        }
        
        .pagination {
            margin: 0;
        }
        
        .page-link {
            border-radius: 8px;
            margin: 0 2px;
            border: none;
            color: #64748b;
        }
        
        .page-link:hover {
            background: #f1f5f9;
            color: var(--primary-color);
        }
        
        .page-item.active .page-link {
            background: var(--primary-color);
        }
        
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-toggle {
                display: block !important;
            }
        }
        
        @media (min-width: 992px) {
            .mobile-toggle {
                display: none !important;
            }
        }
        
        .mobile-toggle {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #1e293b;
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: var(--card-shadow);
        }
    </style>
</head>
<body>
    @auth
    <div class="sidebar">
        <div class="sidebar-brand">
            @php
                $schoolLogo = \App\Models\Setting::get('school_logo');
                $schoolName = \App\Models\Setting::get('school_name', 'N P I A');
            @endphp
            
            @if($schoolLogo && Storage::exists('public/' . $schoolLogo))
                <div class="sidebar-logo">
                    <img src="{{ asset('storage/' . $schoolLogo) }}?v={{ time() }}" alt="Logo">
                </div>
            @else
                <div class="sidebar-logo-placeholder">
                    <i class="fas fa-graduation-cap"></i>
                </div>
            @endif
            <h4>{{ $schoolName }}</h4>
            <span>ប្រព័ន្ធគ្រប់គ្រង</span>
        </div>
        
        <div class="sidebar-menu">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="sidebar-menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> ផ្ទាំងគ្រប់គ្រង
            </a>

            <!-- Teacher Menu -->
            @if(Auth::user()->role === 'teacher')
            <a href="{{ route('teacher.dashboard') }}" class="sidebar-menu-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i> ផ្ទាំងគ្រូ
            </a>
            <a href="{{ route('attendance.index') }}" class="sidebar-menu-item {{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i> វត្តមាន
            </a>
            <a href="{{ route('exams.index') }}" class="sidebar-menu-item {{ request()->routeIs('exams.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> ពិន្ទុ
            </a>
            <a href="{{ route('teacher.profile') }}" class="sidebar-menu-item {{ request()->routeIs('teacher.profile') ? 'active' : '' }}">
                <i class="fas fa-user"></i> ប្រវត្តិរូប
            </a>
            @endif

            <!-- Student Menu -->
            @if(Auth::user()->role === 'student')
            <a href="{{ route('attendance.my') }}" class="sidebar-menu-item {{ request()->routeIs('attendance.my') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i> វត្តមាន
            </a>
            <a href="{{ route('exams.my-marks') }}" class="sidebar-menu-item {{ request()->routeIs('exams.my-marks') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> ពិន្ទុ
            </a>
            <a href="{{ route('fees.my-fees') }}" class="sidebar-menu-item {{ request()->routeIs('fees.my-fees') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> ប្រាក់សំណាក
            </a>
            @endif

            <!-- Admin Only -->
            @if(Auth::user()->isAdmin())
            <div class="sidebar-divider">────── គ្រប់គ្រង ──────</div>
            
            <a href="{{ route('academic-years.index') }}" class="sidebar-menu-item {{ request()->routeIs('academic-years.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> ឆ្នាំសិក្សា
            </a>
            <a href="{{ route('departments.index') }}" class="sidebar-menu-item {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                <i class="fas fa-building"></i> ដេប៉ាតឺម៉ង់
            </a>
            <a href="{{ route('majors.index') }}" class="sidebar-menu-item {{ request()->routeIs('majors.*') ? 'active' : '' }}">
                <i class="fas fa-graduation-cap"></i> ឯកទេស
            </a>
            <a href="{{ route('users.index') }}" class="sidebar-menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> អ្នកប្រើ
            </a>
            @endif

            <!-- Admin & Staff -->
            @if(Auth::user()->isAdmin() || Auth::user()->role === 'staff')
            <div class="sidebar-divider">────── ថ្នាក់ & សិស្ស ──────</div>
            
            <a href="{{ route('classes.index') }}" class="sidebar-menu-item {{ request()->routeIs('classes.*') ? 'active' : '' }}">
                <i class="fas fa-school"></i> ថ្នាក់
            </a>
            <a href="{{ route('subjects.index') }}" class="sidebar-menu-item {{ request()->routeIs('subjects.index') ? 'active' : '' }}">
                <i class="fas fa-book-open"></i> មុខវិជ្ជា
            </a>
            <a href="{{ route('students.index') }}" class="sidebar-menu-item {{ request()->routeIs('students.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i> សិស្ស
            </a>
            <a href="{{ route('teachers.index') }}" class="sidebar-menu-item {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i> គ្រូ
            </a>
            
            <div class="sidebar-divider">────── ផ្សេងៗ ──────</div>
            
            <a href="{{ route('attendance.index') }}" class="sidebar-menu-item {{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i> វត្តមាន
            </a>
            <a href="{{ route('exams.index') }}" class="sidebar-menu-item {{ request()->routeIs('exams.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> ប្រឡង
            </a>
            <a href="{{ route('fees.invoices') }}" class="sidebar-menu-item {{ request()->routeIs('fees.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> ប្រាក់សំណាក
            </a>
            <a href="{{ route('notices.index') }}" class="sidebar-menu-item {{ request()->routeIs('notices.*') ? 'active' : '' }}">
                <i class="fas fa-bullhorn"></i> សេចក្តីជូនដំណឹង
            </a>
            <a href="{{ route('events.index') }}" class="sidebar-menu-item {{ request()->routeIs('events.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-star"></i> ព្រឹត្តិការណ៍
            </a>
            @endif
            
            <!-- Common -->
            <div class="sidebar-divider">────── ──────</div>
            
            <a href="{{ route('my-profile') }}" class="sidebar-menu-item {{ request()->routeIs('my-profile') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i> ប្រវត្តិរូប
            </a>
            
            @if(Auth::user()->isAdmin())
            <a href="{{ route('settings.index') }}" class="sidebar-menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> ការកំណត់
            </a>
            @endif
        </div>
    </div>
    @endauth
    
    <div class="main-content">
        @auth
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="mobile-toggle" onclick="document.querySelector('.sidebar').classList.toggle('show')">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="m-0 d-none d-md-block">{{ config('app.name') }}</h5>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <!-- Language Switcher -->
                <div class="language-switcher dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fas fa-globe me-1"></i>
                        {{ app()->getLocale() == 'kh' ? '🇰🇭 ខ្មែរ' : '🇺🇸 English' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('language.switch', 'en') }}">🇺🇸 English</a></li>
                        <li><a class="dropdown-item {{ app()->getLocale() == 'kh' ? 'active' : '' }}" href="{{ route('language.switch', 'kh') }}">🇰🇭 ខ្មែរ</a></li>
                    </ul>
                </div>
                
                <div class="user-dropdown dropdown">
                    <button class="dropdown-toggle" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            @if(Auth::user()->photo && file_exists(public_path('storage/' . Auth::user()->photo)))
                                <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}">
                            @else
                                {{ substr(Auth::user()->name, 0, 1) }}
                            @endif
                        </div>
                        <div class="d-none d-md-block text-start ms-2">
                            <div class="fw-semibold">{{ Auth::user()->name }}</div>
                            <div class="small text-muted text-capitalize">{{ Auth::user()->role }}</div>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('my-profile') }}"><i class="fas fa-user me-2"></i>ប្រវត្តិរូប</a></li>
                        @if(Auth::user()->isAdmin())
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="fas fa-cog me-2"></i>ការកំណត់</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>ចាកចេញ</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        @endauth
        
        <div class="content-wrapper">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade-in mb-4">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade-in mb-4">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            
            @yield('content')
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>