<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SimplyPlanned')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #8294C4;
            --secondary: #ACB1D6;
            --light-purple: #DBDFF0;
            --lightest-purple: #F7F9FC;
        }

        body {
            background: linear-gradient(135deg, var(--lightest-purple) 0%, var(--light-purple) 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(130, 148, 196, 0.1);
            padding: 0.75rem 0;
            min-height: 70px;
        }

        .navbar .container {
            max-width: 100%;
            width: 100%;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary) !important;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
        }

        .navbar-brand i {
            margin-right: 8px;
            color: var(--primary);
        }

        .navbar-nav {
            align-items: center;
            flex-wrap: nowrap;
        }

        .navbar-nav .nav-item {
            flex-shrink: 0;
        }

        .navbar-nav .nav-link {
            color: #6b7280 !important;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 8px;
            margin: 0 6px;
            padding: 10px 16px !important;
            position: relative;
            display: flex !important;
            align-items: center;
            white-space: nowrap;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary) !important;
            background: rgba(130, 148, 196, 0.1);
            transform: translateY(-1px);
        }

        .navbar-nav .nav-link.active {
            background: var(--primary);
            color: white !important;
            font-weight: 600;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
        }

        .navbar-nav .nav-link.active:hover {
            color: white !important;
            background: var(--primary);
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            padding: 8px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 10px 16px;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: rgba(130, 148, 196, 0.1);
            color: var(--primary);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            font-weight: 500;
            padding: 0.5rem 1.5rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.3);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(130, 148, 196, 0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(130, 148, 196, 0.2);
        }

        .main-content {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        @media (max-width: 768px) {
            .main-content {
                padding-top: 1rem;
                padding-bottom: 1rem;
            }
            
            .navbar-nav .nav-link {
                margin: 2px 0;
                padding: 8px 12px !important;
            }
            
            .navbar-collapse {
                background: rgba(255, 255, 255, 0.98);
                border-radius: 8px;
                padding: 10px;
                margin-top: 10px;
                box-shadow: 0 4px 20px rgba(130, 148, 196, 0.1);
            }
        }

        /* Navigation item spacing and visibility */
        .navbar-nav.me-auto {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .navbar-nav.me-auto::-webkit-scrollbar {
            display: none;
        }

        .navbar-nav .nav-item:first-child .nav-link {
            margin-left: 0;
        }

        .navbar-nav .nav-item:last-child .nav-link {
            margin-right: 0;
        }

        /* Ensure all navigation items are visible */
        @media (min-width: 992px) {
            .navbar-nav.me-auto {
                display: flex !important;
                justify-content: flex-start;
                gap: 5px;
            }
            
            .navbar-nav .nav-item {
                display: block !important;
            }
        }
        .quick-nav-fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            font-size: 20px;
            box-shadow: 0 4px 20px rgba(130, 148, 196, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .quick-nav-fab:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(130, 148, 196, 0.4);
        }

        .quick-nav-menu {
            position: fixed;
            bottom: 100px;
            right: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(130, 148, 196, 0.2);
            padding: 15px;
            display: none;
            z-index: 999;
            min-width: 200px;
        }

        .quick-nav-menu.show {
            display: block;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .quick-nav-item {
            display: block;
            padding: 10px 15px;
            color: var(--primary);
            text-decoration: none;
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.3s ease;
        }

        .quick-nav-item:hover {
            background: rgba(130, 148, 196, 0.1);
            color: var(--secondary);
            text-decoration: none;
        }

        /* Cartoon User Avatar Styles */
        .cartoon-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a8b5d1 0%, #8294c4 100%);
            position: relative;
            display: inline-block;
            margin-right: 8px;
            box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
            transition: all 0.3s ease;
        }

        .cartoon-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(130, 148, 196, 0.4);
        }

        .cartoon-avatar::before {
            content: '';
            position: absolute;
            top: 8px;
            left: 8px;
            width: 16px;
            height: 16px;
            background: #ffeaa7;
            border-radius: 50%;
            box-shadow: 
                -2px 2px 0 0 #ffeaa7,
                2px 2px 0 0 #ffeaa7;
        }

        .cartoon-avatar::after {
            content: '😊';
            position: absolute;
            top: 6px;
            left: 8px;
            font-size: 18px;
            line-height: 1;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-2px);
            }
            60% {
                transform: translateY(-1px);
            }
        }

        /* Alternative CSS-only cartoon face */
        .cartoon-face {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
            position: relative;
            display: inline-block;
            margin-right: 8px;
            border: 3px solid #a8b5d1;
            box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
            transition: all 0.3s ease;
        }

        .cartoon-face:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 4px 12px rgba(130, 148, 196, 0.4);
        }

        .cartoon-face::before {
            content: '';
            position: absolute;
            top: 8px;
            left: 6px;
            width: 4px;
            height: 4px;
            background: #2d3436;
            border-radius: 50%;
            box-shadow: 8px 0 0 0 #2d3436;
        }

        .cartoon-face::after {
            content: '';
            position: absolute;
            top: 16px;
            left: 10px;
            width: 8px;
            height: 4px;
            border: 2px solid #2d3436;
            border-top: none;
            border-radius: 0 0 12px 12px;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-calendar-check me-2"></i>SimplyPlanned
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('projects*') ? 'active' : '' }}" href="{{ route('projects') }}">
                            <i class="fas fa-project-diagram me-1"></i>Projects
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tasks*') ? 'active' : '' }}" href="{{ route('tasks') }}">
                            <i class="fas fa-tasks me-1"></i>Tasks
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('calendar*') ? 'active' : '' }}" href="{{ route('calendar') }}">
                            <i class="fas fa-calendar me-1"></i>Calendar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports*') ? 'active' : '' }}" href="{{ route('reports') }}">
                            <i class="fas fa-chart-bar me-1"></i>Reports
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="cartoon-face"></span>{{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="fas fa-user me-2"></i>Profile
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                                <i class="fas fa-home me-2"></i>Dashboard
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('reports') }}">
                                <i class="fas fa-chart-bar me-2"></i>Reports
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Quick Navigation FAB -->
    @auth
    <button class="quick-nav-fab" id="quickNavFab">
        <i class="fas fa-compass"></i>
    </button>
    
    <div class="quick-nav-menu" id="quickNavMenu">
        <a href="{{ route('dashboard') }}" class="quick-nav-item">
            <i class="fas fa-home me-2"></i>Dashboard
        </a>
        <a href="{{ route('projects') }}" class="quick-nav-item">
            <i class="fas fa-project-diagram me-2"></i>Projects
        </a>
        <a href="{{ route('tasks.index') }}" class="quick-nav-item">
            <i class="fas fa-tasks me-2"></i>Tasks
        </a>
        <a href="{{ route('calendar') }}" class="quick-nav-item">
            <i class="fas fa-calendar me-2"></i>Calendar
        </a>
        <a href="{{ route('reports') }}" class="quick-nav-item">
            <i class="fas fa-chart-bar me-2"></i>Reports
        </a>
        <a href="{{ route('profile') }}" class="quick-nav-item">
            <i class="fas fa-user me-2"></i>Profile
        </a>
    </div>
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Quick Navigation Script -->
    @auth
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fab = document.getElementById('quickNavFab');
            const menu = document.getElementById('quickNavMenu');
            
            fab.addEventListener('click', function() {
                menu.classList.toggle('show');
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                if (!fab.contains(event.target) && !menu.contains(event.target)) {
                    menu.classList.remove('show');
                }
            });
        });
    </script>
    @endauth
    
    @stack('scripts')
</body>
</html>
