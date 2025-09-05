@extends('layouts.app')

@section('title', 'My Projects | SimplyPlanned')

@push('styles')
<style>
        :root {
            --primary: #8294C4;
            --secondary: #ACB1D6;
            --light: #DBDFEA;
            --accent: #FFEAD2;
            --text: #333333;
            --text-light: #666666;
            --white: #ffffff;
            --success: #4CAF50;
            --warning: #FFC107;
            --danger: #FF6B6B;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--light);
            color: var(--text);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-title {
            font-size: 28px;
            font-weight: 600;
        }
        
        .header-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .logout-form-header {
            margin: 0;
            padding: 0;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.3);
            font-size: 14px;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.4);
            color: white;
        }
        
        .btn-primary:active {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.3);
        }
        
        .btn-primary i {
            font-size: 16px;
        }
        
        /* Search Bar Styles */
        .search-container {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
        }
        
        .search-wrapper {
            position: relative;
            width: 100%;
            max-width: 600px;
        }
        
        .search-input {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid var(--light);
            border-radius: 25px;
            font-size: 16px;
            background-color: var(--white);
            color: var(--text);
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 4px 20px rgba(130, 148, 196, 0.2);
            transform: translateY(-2px);
        }
        
        .search-input::placeholder {
            color: var(--text-light);
            font-weight: 400;
        }
        
        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 18px;
            pointer-events: none;
        }
        
        .search-input:focus + .search-icon {
            color: var(--primary);
        }

        .search-clear {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 16px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 4px;
            border-radius: 50%;
            transition: all 0.2s ease;
            display: none;
        }

        .search-clear:hover {
            color: var(--danger);
            background-color: rgba(255, 107, 107, 0.1);
        }

        .search-clear.show {
            display: block;
        }

        /* Priority Filter Button Styles */
        .priority-filter-container {
            margin-bottom: 20px;
            text-align: center;
        }
        
        .priority-filter-button {
            background-color: var(--white);
            color: var(--text);
            border: 2px solid var(--light);
            margin-right: 10px;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 14px;
        }
        
        .priority-filter-button:hover {
            background-color: var(--light);
            border-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(130, 148, 196, 0.2);
        }
        
        .priority-filter-button.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white !important;
            border-color: var(--primary);
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.4);
            transform: translateY(-2px);
        }
        
        .priority-filter-button.active:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(130, 148, 196, 0.5);
        }
        
        .filter-count {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 11px;
            margin-left: 8px;
            font-weight: 700;
        }
        
        .priority-filter-button.active .filter-count {
            background: rgba(255, 255, 255, 0.3);
        }
        
        /* Filter Button Styles */
        .btn {
            background-color: var(--white);
            color: var(--text);
            border: 1px solid var(--light);
        }
        
        .btn:hover {
            background-color: var(--light);
        }
        
        .btn.active {
            background-color: var(--primary) !important;
            color: white !important;
        }
        
        .projects-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 30px;
            position: relative;
            min-height: 400px;
        }
        
        .project-column {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(130, 148, 196, 0.1);
            border: 1px solid rgba(130, 148, 196, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            min-height: 300px;
            will-change: transform;
            backface-visibility: hidden;
        }

        .project-column::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
            border-radius: 15px 15px 0 0;
        }

        .project-column:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 45px rgba(130, 148, 196, 0.15);
        }
        
        .column-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(130, 148, 196, 0.1);
        }
        
        .column-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .column-title::before {
            content: '';
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary);
        }

        .todo .column-title::before {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
        }

        .in-progress .column-title::before {
            background: linear-gradient(135deg, #ffc107 0%, #ffdb4d 100%);
        }

        .completed .column-title::before {
            background: linear-gradient(135deg, #4caf50 0%, #66bb6a 100%);
        }
        
        .column-count {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 700;
            min-width: 30px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(130, 148, 196, 0.3);
        }
            background-color: var(--light);
            color: var(--text);
            border-radius: 12px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .project-card {
            background: linear-gradient(145deg, #ffffff 0%, #fafbff 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid var(--primary);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(130, 148, 196, 0.02) 0%, rgba(172, 177, 214, 0.02) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .project-card:hover::before {
            opacity: 1;
        }
        
        .project-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 40px rgba(130, 148, 196, 0.2);
            border-left-width: 6px;
        }

        .project-card:active {
            transform: translateY(-4px) scale(1.01);
        }
        
        .project-card.completed {
            border-left-color: var(--success);
            opacity: 0.9;
            background: linear-gradient(145deg, #f8fff8 0%, #ffffff 100%);
        }

        .project-card.completed:hover {
            opacity: 1;
        }
        
        .project-card.in-progress {
            border-left-color: var(--warning);
        }
        
        .project-card.todo {
            border-left-color: var(--danger);
        }
        
        .priority-high {
            color: var(--danger);
        }

        .priority-medium {
            color: var(--warning);
        }

        .priority-low {
            color: var(--success);
        }

        .empty-column {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
            font-style: italic;
            background: linear-gradient(145deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 12px;
            border: 2px dashed rgba(130, 148, 196, 0.2);
            min-height: 200px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .empty-column i {
            font-size: 48px;
            margin-bottom: 15px;
            color: var(--primary);
            opacity: 0.6;
        }
        
        .project-title {
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .project-description {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 12px;
        }
        
        .project-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 12px;
        }
        
        .project-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 12px;
        }
        
        .project-deadline {
            color: var(--danger);
            font-weight: 500;
        }
        
        .project-creator {
            color: var(--primary);
            font-weight: 500;
        }
        
        .project-creator i {
            margin-right: 4px;
        }
        
        .project-progress {
            width: 100%;
            height: 6px;
            background-color: var(--light);
            border-radius: 3px;
            margin: 10px 0;
            overflow: hidden;
        }
        
        .progress-bar {
            height: 100%;
            background-color: var(--primary);
            border-radius: 3px;
        }
        
        .completed .progress-bar {
            background-color: var(--success);
        }
        
        .in-progress .progress-bar {
            background-color: var(--warning);
        }
        
        .todo .progress-bar {
            background-color: var(--danger);
        }
        
        .project-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-start;
            margin-top: 15px;
            opacity: 1 !important;
            visibility: visible !important;
            transition: none !important;
        }

        .project-card:hover .project-actions {
            opacity: 1 !important;
        }
        
        .action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            letter-spacing: 0.3px;
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .action-btn:hover::before {
            left: 100%;
        }
        
        .edit-btn {
            background: linear-gradient(135deg, #f0f2ff 0%, #e1e7ff 100%);
            color: var(--primary);
            border: 1px solid rgba(130, 148, 196, 0.2);
        }

        .edit-btn:hover {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(130, 148, 196, 0.3);
        }
        
        .view-btn {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1976d2;
            border: 1px solid rgba(25, 118, 210, 0.2);
        }

        .view-btn:hover {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
        }
        
        /* Empty Column Styles */
        .empty-column {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-light);
            background: linear-gradient(135deg, rgba(130, 148, 196, 0.03) 0%, rgba(255, 255, 255, 0.8) 100%);
            border-radius: 12px;
            border: 2px dashed rgba(130, 148, 196, 0.2);
            margin: 20px 0;
            transition: all 0.3s ease;
        }

        .empty-column:hover {
            border-color: rgba(130, 148, 196, 0.4);
            background: linear-gradient(135deg, rgba(130, 148, 196, 0.05) 0%, rgba(255, 255, 255, 0.9) 100%);
        }
        
        .empty-column i {
            font-size: 48px;
            margin-bottom: 15px;
            color: var(--primary);
            opacity: 0.6;
        }

        .empty-column p {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
        }

        .empty-column small {
            font-size: 14px;
            color: var(--text-light);
            opacity: 0.8;
        }
        
        /* Notification System */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideInRight 0.3s ease-out;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .notification.success {
            background-color: var(--success);
        }

        .notification.error {
            background-color: var(--danger);
        }

        /* Flash Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-left: 4px solid;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left-color: var(--success);
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-left-color: var(--danger);
        }

        .alert i {
            font-size: 16px;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .projects-container {
                grid-template-columns: 1fr;
            }
        }
        
        /* Prevent glitchy behavior */
        .projects-container {
            min-height: 400px;
            position: relative;
        }
        
        .project-column {
            min-height: 300px;
            will-change: transform;
            backface-visibility: hidden;
        }
        
        .project-card {
            will-change: transform, opacity;
            backface-visibility: hidden;
            transform-style: preserve-3d;
        }
        
        .project-card[style*="display: none"] {
            transform: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
        }
        
        .project-actions {
            opacity: 1 !important;
            visibility: visible !important;
            display: flex !important;
            margin-top: 15px !important;
        }
        
        /* Ensure action buttons are always visible and not glitchy */
        .project-card .project-actions {
            position: relative;
            z-index: 10;
        }
        
        /* New styles for group/solo selection */
        .project-type-container {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .project-type-option {
            flex: 1;
            text-align: center;
            padding: 15px;
            border: 2px solid var(--light);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .project-type-option:hover {
            border-color: var(--primary);
        }
        
        .project-type-option.selected {
            border-color: var(--primary);
            background-color: rgba(130, 148, 196, 0.1);
        }
        
        .project-type-option i {
            font-size: 24px;
            margin-bottom: 10px;
            color: var(--primary);
        }
        
        /* Member and task fields */
        .members-container, .tasks-container {
            border: 1px solid var(--light);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .member-item, .task-item {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
        }
        
        .member-item input, .task-item input, .task-item select {
            flex: 1;
            padding: 8px;
            border: 1px solid var(--light);
            border-radius: 4px;
        }
        
        .remove-btn {
            background-color: var(--danger);
            color: white;
            border: none;
            border-radius: 4px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        .add-btn {
            background-color: var(--success);
            color: white;
            border: none;
            border-radius: 4px;
            padding: 8px 15px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        .hidden {
            display: none;
        }

        /* Navigation Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 220px;
            height: 100vh;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            z-index: 1000;
            overflow-y: auto;
            transition: transform 0.3s ease;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        
        .sidebar::-webkit-scrollbar {
            display: none;
        }

        .sidebar-header {
            padding: 30px 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .user-profile {
            text-align: center;
            padding: 20px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .user-profile:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: 600;
            margin: 0 auto 15px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .user-info {
            margin-bottom: 15px;
        }

        .profile-dropdown {
            position: absolute;
            top: 100%;
            left: 10px;
            right: 10px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            overflow: hidden;
            margin-top: 10px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            text-decoration: none;
            color: var(--text);
            font-size: 14px;
            transition: background-color 0.2s ease;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background-color: var(--light);
        }

        .dropdown-divider {
            height: 1px;
            background-color: #eee;
            margin: 4px 0;
        }

        .logout-btn {
            color: var(--danger);
        }

        .logout-btn:hover {
            background-color: rgba(255, 107, 107, 0.1);
        }

        .user-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .user-email {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 10px;
        }

        .user-status {
            font-size: 12px;
            opacity: 0.7;
        }

        .nav-menu {
            padding: 20px 0;
        }

        .nav-item {
            margin-bottom: 12px;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            background-color: var(--secondary);
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-menu-btn {
                display: block;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background: var(--primary);
                color: white;
                border: none;
                padding: 10px;
                border-radius: 5px;
            cursor: pointer;
        }
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="header">
        <h1 class="page-title">My Projects</h1>
        <div class="header-buttons">
            <a href="{{ route('add-project') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Project
            </a>
        </div>
        </div>

        <!-- Project Information Panel -->
        <div id="projectInfoPanel" class="project-info-panel" style="display:none; background: var(--white); border-radius: 10px; margin-bottom: 20px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <h2 id="infoTitle"></h2>
            <p id="infoDesc"></p>
            <div style="margin-bottom:10px;">
                <strong>Status:</strong>
                <select id="infoStatus">
                    <option value="todo">To Do</option>
                    <option value="in-progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
                <button class="btn btn-primary" id="updateStatusBtn" style="margin-left:10px;">Update Status</button>
            </div>
            <div><strong>Priority:</strong> <span id="infoPriority"></span></div>
            <div><strong>Deadline:</strong> <span id="infoDeadline"></span></div>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Search Bar -->
        <div class="search-container">
            <div class="search-wrapper">
                <input type="text" 
                       class="search-input" 
                       id="projectSearch" 
                       placeholder="Search projects by title..."
                       autocomplete="off">
                <i class="fas fa-search search-icon"></i>
                <button type="button" class="search-clear" id="searchClear" title="Clear search">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Priority Filter Tabs -->
        <div class="priority-filter-container">
            <button class="priority-filter-button active" id="tabAll">
                All Projects 
                <span id="countAll" class="filter-count">0</span>
            </button>
            <button class="priority-filter-button" id="tabHigh">
                High Priority 
                <span id="countHigh" class="filter-count">0</span>
            </button>
            <button class="priority-filter-button" id="tabMedium">
                Medium Priority 
                <span id="countMedium" class="filter-count">0</span>
            </button>
            <button class="priority-filter-button" id="tabLow">
                Low Priority 
                <span id="countLow" class="filter-count">0</span>
            </button>
        </div>

        <div class="projects-container" id="kanbanBoard">
            <!-- To Do Projects -->
            <div class="project-column todo">
                <div class="column-header">
                    <h2 class="column-title">To Do</h2>
                    <span class="column-count">{{ isset($projects) ? $projects->where('status', 'todo')->count() : 0 }}</span>
                </div>
                
                @forelse(isset($projects) ? $projects->where('status', 'todo') : collect() as $project)
                <div class="project-card todo" data-project-id="{{ $project->id }}" data-priority="{{ $project->priority }}">
                    <h3 class="project-title">{{ $project->name }}</h3>
                    <p class="project-description">{{ $project->description ?? 'No description provided' }}</p>
                    <div class="project-progress">
                        <div class="progress-bar" style="width: {{ $project->tasks->count() > 0 ? ($project->tasks->where('status', 'completed')->count() / $project->tasks->count()) * 100 : 0 }}%"></div>
                    </div>
                    <div class="project-meta">
                        <span class="project-deadline"><i class="fas fa-calendar-alt"></i> Deadline: {{ \Carbon\Carbon::parse($project->end_date)->format('M j, Y') }}</span>
                        <span>Priority: <strong class="priority-{{ $project->priority }}">{{ ucfirst($project->priority) }}</strong></span>
                        <span class="project-creator"><i class="fas fa-user-plus"></i> Created by: <strong>{{ $project->user->name ?? 'Unknown' }}</strong></span>
                    </div>
                    <div class="project-actions">
                        <a href="{{ route('projects.edit', $project) }}" class="action-btn edit-btn"><i class="fas fa-edit"></i> Edit</a>
                        <a href="{{ route('projects.show', $project) }}" class="action-btn view-btn"><i class="fas fa-eye"></i> View</a>
                    </div>
                </div>
                @empty
                <div class="empty-column">
                    <i class="fas fa-tasks"></i>
                    <p>No projects to do</p>
                    <small>Create a new project to get started!</small>
                </div>
                @endforelse
            </div>
            
            <!-- In Progress Projects -->
            <div class="project-column in-progress">
                <div class="column-header">
                    <h2 class="column-title">In Progress</h2>
                    <span class="column-count">{{ isset($projects) ? $projects->where('status', 'in-progress')->count() : 0 }}</span>
                </div>
                
                @forelse(isset($projects) ? $projects->where('status', 'in-progress') : collect() as $project)
                <div class="project-card in-progress" data-project-id="{{ $project->id }}" data-priority="{{ $project->priority }}">
                    <h3 class="project-title">{{ $project->name }}</h3>
                    <p class="project-description">{{ $project->description ?? 'No description provided' }}</p>
                    <div class="project-progress">
                        <div class="progress-bar" style="width: {{ $project->tasks->count() > 0 ? ($project->tasks->where('status', 'completed')->count() / $project->tasks->count()) * 100 : 50 }}%"></div>
                    </div>
                    <div class="project-meta">
                        <span class="project-deadline"><i class="fas fa-calendar-alt"></i> Deadline: {{ \Carbon\Carbon::parse($project->end_date)->format('M j, Y') }}</span>
                        <span>Priority: <strong class="priority-{{ $project->priority }}">{{ ucfirst($project->priority) }}</strong></span>
                        <span class="project-creator"><i class="fas fa-user-plus"></i> Created by: <strong>{{ $project->user->name ?? 'Unknown' }}</strong></span>
                    </div>
                    <div class="project-actions">
                        <a href="{{ route('projects.edit', $project) }}" class="action-btn edit-btn"><i class="fas fa-edit"></i> Edit</a>
                        <a href="{{ route('projects.show', $project) }}" class="action-btn view-btn"><i class="fas fa-eye"></i> View</a>
                    </div>
                </div>
                @empty
                <div class="empty-column">
                    <i class="fas fa-hourglass-half"></i>
                    <p>No projects in progress</p>
                    <small>Start working on a project!</small>
                </div>
                @endforelse
            </div>
            
            <!-- Completed Projects -->
            <div class="project-column completed">
                <div class="column-header">
                    <h2 class="column-title">Completed</h2>
                    <span class="column-count">{{ isset($projects) ? $projects->where('status', 'completed')->count() : 0 }}</span>
                </div>
                
                @forelse(isset($projects) ? $projects->where('status', 'completed') : collect() as $project)
                <div class="project-card completed" data-project-id="{{ $project->id }}" data-priority="{{ $project->priority }}">
                    <h3 class="project-title">{{ $project->name }}</h3>
                    <p class="project-description">{{ $project->description ?? 'No description provided' }}</p>
                    <div class="project-progress">
                        <div class="progress-bar" style="width: 100%"></div>
                    </div>
                    <div class="project-meta">
                        <span class="project-deadline"><i class="fas fa-check-circle"></i> Completed: {{ \Carbon\Carbon::parse($project->updated_at)->format('M j, Y') }}</span>
                        <span>Priority: <strong class="priority-{{ $project->priority }}">{{ ucfirst($project->priority) }}</strong></span>
                        <span class="project-creator"><i class="fas fa-user-plus"></i> Created by: <strong>{{ $project->user->name ?? 'Unknown' }}</strong></span>
                    </div>
                    <div class="project-actions">
                        <a href="{{ route('projects.show', $project) }}" class="action-btn view-btn"><i class="fas fa-eye"></i> View</a>
                    </div>
                </div>
                @empty
                <div class="empty-column">
                    <i class="fas fa-trophy"></i>
                    <p>No completed projects</p>
                    <small>Complete some projects to see them here!</small>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        // --- Database Integration ---
        let projects = @json(isset($projects) ? $projects : []);
        let selectedPriority = 'all';
        let selectedProjectIdx = null;

        // Load projects from database on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded, initializing project filters');
            console.log('Projects data:', projects);
            
            // Ensure all action buttons are visible on page load
            const allActionButtons = document.querySelectorAll('.project-actions');
            allActionButtons.forEach(actionDiv => {
                actionDiv.style.display = 'flex';
                actionDiv.style.opacity = '1';
                actionDiv.style.visibility = 'visible';
            });
            
            // Test if buttons exist
            const tabAll = document.getElementById('tabAll');
            const tabHigh = document.getElementById('tabHigh');
            const tabMedium = document.getElementById('tabMedium');
            const tabLow = document.getElementById('tabLow');
            const tabCreatedBy = document.getElementById('tabCreatedBy');
            
            console.log('Priority filter buttons found:');
            console.log('tabAll:', tabAll);
            console.log('tabHigh:', tabHigh);
            console.log('tabMedium:', tabMedium);
            console.log('tabLow:', tabLow);
            console.log('tabCreatedBy:', tabCreatedBy);
            
            // Attach event handlers for priority filter buttons with error checking
            if (tabAll) {
                tabAll.addEventListener('click', function() {
                    console.log('All Projects clicked');
                    selectedPriority = 'all';
                    updateFilterButtons();
                    applyFilters();
                });
            }
            
            if (tabHigh) {
                tabHigh.addEventListener('click', function() {
                    console.log('High Priority clicked');
                    selectedPriority = 'high';
                    updateFilterButtons();
                    applyFilters();
                });
            }
            
            if (tabMedium) {
                tabMedium.addEventListener('click', function() {
                    console.log('Medium Priority clicked');
                    selectedPriority = 'medium';
                    updateFilterButtons();
                    applyFilters();
                });
            }
            
            if (tabLow) {
                tabLow.addEventListener('click', function() {
                    console.log('Low Priority clicked');
                    selectedPriority = 'low';
                    updateFilterButtons();
                    applyFilters();
                });
            }
            
            updateFilterButtons();
            updateColumnCounts();
            
            // Initialize search functionality
            const searchInput = document.getElementById('projectSearch');
            const searchClear = document.getElementById('searchClear');
            
            if (searchInput) {
                // Use input event for real-time search as user types
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();
                    console.log('Search input changed:', searchTerm);
                    
                    // Show/hide clear button
                    if (searchClear) {
                        if (searchTerm.length > 0) {
                            searchClear.classList.add('show');
                        } else {
                            searchClear.classList.remove('show');
                        }
                    }
                    
                    applyFilters(searchTerm);
                });
                
                // Also handle paste events
                searchInput.addEventListener('paste', function() {
                    // Small delay to let paste complete
                    setTimeout(() => {
                        const searchTerm = this.value.toLowerCase().trim();
                        console.log('Search pasted:', searchTerm);
                        
                        // Show/hide clear button
                        if (searchClear) {
                            if (searchTerm.length > 0) {
                                searchClear.classList.add('show');
                            } else {
                                searchClear.classList.remove('show');
                            }
                        }
                        
                        applyFilters(searchTerm);
                    }, 10);
                });
                
                // Clear search on ESC key
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        this.value = '';
                        if (searchClear) {
                            searchClear.classList.remove('show');
                        }
                        applyFilters('');
                    }
                });
            } else {
                console.error('Search input not found');
            }
            
            // Handle clear button click
            if (searchClear) {
                searchClear.addEventListener('click', function() {
                    if (searchInput) {
                        searchInput.value = '';
                        searchInput.focus();
                        this.classList.remove('show');
                        applyFilters('');
                    }
                });
            }
        });

        // Combined filter function that handles both search and priority
        function applyFilters(searchTerm = '') {
            console.log('=== APPLYING FILTERS ===');
            console.log('Selected priority:', selectedPriority);
            console.log('Search term:', searchTerm);
            
            const projectCards = document.querySelectorAll('.project-card');
            let visibleCount = 0;
            
            projectCards.forEach(card => {
                const projectTitle = card.querySelector('.project-title')?.textContent.toLowerCase() || '';
                const projectDescription = card.querySelector('.project-description')?.textContent.toLowerCase() || '';
                const cardPriority = card.getAttribute('data-priority');
                
                // Enhanced search - check title, description, and other metadata
                const matchesSearch = searchTerm === '' || 
                                    projectTitle.includes(searchTerm) || 
                                    projectDescription.includes(searchTerm);
                
                // Check if project matches priority filter
                const matchesPriority = selectedPriority === 'all' || 
                                      selectedPriority === 'createdBy' || 
                                      cardPriority === selectedPriority;
                
                // Show card only if it matches both search and priority filter
                if (matchesSearch && matchesPriority) {
                    card.style.display = 'block';
                    card.style.visibility = 'visible';
                    card.style.opacity = '1';
                    card.style.transform = 'none';
                    
                    // Ensure action buttons are visible
                    const actionButtons = card.querySelector('.project-actions');
                    if (actionButtons) {
                        actionButtons.style.display = 'flex';
                        actionButtons.style.opacity = '1';
                    }
                    
                    // Highlight search terms in title if searching
                    if (searchTerm && projectTitle.includes(searchTerm)) {
                        const titleElement = card.querySelector('.project-title');
                        if (titleElement) {
                            const originalText = titleElement.textContent;
                            const highlightedText = originalText.replace(
                                new RegExp(`(${searchTerm})`, 'gi'), 
                                '<mark style="background-color: #FFEAD2; padding: 2px 4px; border-radius: 3px; font-weight: bold;">$1</mark>'
                            );
                            titleElement.innerHTML = highlightedText;
                        }
                    } else if (!searchTerm) {
                        // Remove highlighting when no search term
                        const titleElement = card.querySelector('.project-title');
                        if (titleElement) {
                            const textContent = titleElement.textContent;
                            titleElement.innerHTML = textContent;
                        }
                    }
                    
                    // Highlight creator information when "Created By" filter is active
                    const creatorSpan = card.querySelector('.project-creator');
                    if (creatorSpan) {
                        if (selectedPriority === 'createdBy') {
                            creatorSpan.style.backgroundColor = '#FFEAD2';
                            creatorSpan.style.padding = '4px 8px';
                            creatorSpan.style.borderRadius = '4px';
                            creatorSpan.style.fontWeight = 'bold';
                        } else {
                            creatorSpan.style.backgroundColor = '';
                            creatorSpan.style.padding = '';
                            creatorSpan.style.borderRadius = '';
                            creatorSpan.style.fontWeight = '500';
                        }
                    }
                    
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                    card.style.visibility = 'hidden';
                    card.style.opacity = '0';
                }
            });
            
            console.log('Visible projects after filtering:', visibleCount);
            
            // Show/hide "No results found" message
            showNoResultsMessage(visibleCount === 0 && searchTerm.length > 0, searchTerm);
            
            updateColumnCounts();
        }

        // Function to show/hide "No results found" message
        function showNoResultsMessage(show, searchTerm) {
            let noResultsDiv = document.getElementById('noResultsMessage');
            
            if (show) {
                if (!noResultsDiv) {
                    // Create the no results message
                    noResultsDiv = document.createElement('div');
                    noResultsDiv.id = 'noResultsMessage';
                    noResultsDiv.className = 'no-results-message';
                    noResultsDiv.style.cssText = `
                        text-align: center;
                        padding: 40px 20px;
                        background: linear-gradient(135deg, rgba(130, 148, 196, 0.05) 0%, rgba(255, 255, 255, 0.9) 100%);
                        border-radius: 12px;
                        border: 2px dashed rgba(130, 148, 196, 0.2);
                        margin: 20px auto;
                        max-width: 500px;
                        color: var(--text-light);
                    `;
                    
                    // Insert after the priority filter container
                    const priorityContainer = document.querySelector('.priority-filter-container');
                    if (priorityContainer) {
                        priorityContainer.insertAdjacentElement('afterend', noResultsDiv);
                    }
                }
                
                noResultsDiv.innerHTML = `
                    <i class="fas fa-search" style="font-size: 48px; margin-bottom: 15px; color: var(--primary); opacity: 0.6;"></i>
                    <p style="font-size: 18px; font-weight: 600; margin-bottom: 8px; color: var(--text);">No projects found</p>
                    <small style="font-size: 14px; color: var(--text-light); opacity: 0.8;">
                        No projects match "${searchTerm}". Try a different search term.
                    </small>
                `;
                noResultsDiv.style.display = 'block';
            } else {
                if (noResultsDiv) {
                    noResultsDiv.style.display = 'none';
                }
            }
        }

        // Update filter button states
        function updateFilterButtons() {
            console.log('Updating filter button states for priority:', selectedPriority);
            
            // Remove active class from all filter buttons
            const buttons = document.querySelectorAll('.priority-filter-button');
            buttons.forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Add active class to current filter button
            let activeButtonId = 'tabAll';
            if (selectedPriority === 'createdBy') {
                activeButtonId = 'tabCreatedBy';
            } else if (selectedPriority !== 'all') {
                activeButtonId = 'tab' + selectedPriority.charAt(0).toUpperCase() + selectedPriority.slice(1);
            }
            
            const activeBtn = document.getElementById(activeButtonId);
            if (activeBtn) {
                activeBtn.classList.add('active');
                console.log('Set active button:', activeButtonId);
            } else {
                console.error('Could not find button with ID:', activeButtonId);
            }
            
            // Update counts to show total counts (not filtered counts)
            updateCountDisplays();
        }
        
        // Update count displays in filter buttons
        function updateCountDisplays() {
            const allCards = document.querySelectorAll('.project-card');
            const allCount = allCards.length;
            const highCount = document.querySelectorAll('.project-card[data-priority="high"]').length;
            const mediumCount = document.querySelectorAll('.project-card[data-priority="medium"]').length;
            const lowCount = document.querySelectorAll('.project-card[data-priority="low"]').length;
            const createdByCount = allCards.length; // Same as all count since it shows all projects
            
            console.log('Updating count displays:', { all: allCount, high: highCount, medium: mediumCount, low: lowCount, createdBy: createdByCount });
            
            // Update count displays with total counts
            const countAll = document.getElementById('countAll');
            const countHigh = document.getElementById('countHigh');
            const countMedium = document.getElementById('countMedium');
            const countLow = document.getElementById('countLow');
            const countCreatedBy = document.getElementById('countCreatedBy');
            
            if (countAll) countAll.textContent = allCount;
            if (countHigh) countHigh.textContent = highCount;
            if (countMedium) countMedium.textContent = mediumCount;
            if (countLow) countLow.textContent = lowCount;
            if (countCreatedBy) countCreatedBy.textContent = createdByCount;
        }
        
        function updateColumnCounts() {
            // Update column counts by directly selecting columns with class names
            const todoColumn = document.querySelector('.project-column.todo');
            const inProgressColumn = document.querySelector('.project-column.in-progress');
            const completedColumn = document.querySelector('.project-column.completed');
            
            if (todoColumn) {
                const visibleCards = todoColumn.querySelectorAll('.project-card:not([style*="display: none"])');
                const countSpan = todoColumn.querySelector('.column-count');
                if (countSpan) {
                    countSpan.textContent = visibleCards.length;
                }
                
                // Show/hide empty state
                const emptyState = todoColumn.querySelector('.empty-column');
                if (visibleCards.length === 0 && !emptyState) {
                    // Create empty state if it doesn't exist
                    const emptyDiv = document.createElement('div');
                    emptyDiv.className = 'empty-column';
                    emptyDiv.innerHTML = `
                        <i class="fas fa-tasks"></i>
                        <p>No projects to do</p>
                        <small>Create a new project to get started!</small>
                    `;
                    todoColumn.appendChild(emptyDiv);
                } else if (visibleCards.length > 0 && emptyState) {
                    emptyState.style.display = 'none';
                } else if (visibleCards.length === 0 && emptyState) {
                    emptyState.style.display = 'block';
                }
            }
            
            if (inProgressColumn) {
                const visibleCards = inProgressColumn.querySelectorAll('.project-card:not([style*="display: none"])');
                const countSpan = inProgressColumn.querySelector('.column-count');
                if (countSpan) {
                    countSpan.textContent = visibleCards.length;
                }
                
                // Show/hide empty state
                const emptyState = inProgressColumn.querySelector('.empty-column');
                if (visibleCards.length === 0 && !emptyState) {
                    const emptyDiv = document.createElement('div');
                    emptyDiv.className = 'empty-column';
                    emptyDiv.innerHTML = `
                        <i class="fas fa-hourglass-half"></i>
                        <p>No projects in progress</p>
                        <small>Start working on a project!</small>
                    `;
                    inProgressColumn.appendChild(emptyDiv);
                } else if (visibleCards.length > 0 && emptyState) {
                    emptyState.style.display = 'none';
                } else if (visibleCards.length === 0 && emptyState) {
                    emptyState.style.display = 'block';
                }
            }
            
            if (completedColumn) {
                const visibleCards = completedColumn.querySelectorAll('.project-card:not([style*="display: none"])');
                const countSpan = completedColumn.querySelector('.column-count');
                if (countSpan) {
                    countSpan.textContent = visibleCards.length;
                }
                
                // Show/hide empty state
                const emptyState = completedColumn.querySelector('.empty-column');
                if (visibleCards.length === 0 && !emptyState) {
                    const emptyDiv = document.createElement('div');
                    emptyDiv.className = 'empty-column';
                    emptyDiv.innerHTML = `
                        <i class="fas fa-trophy"></i>
                        <p>No completed projects</p>
                        <small>Complete some projects to see them here!</small>
                    `;
                    completedColumn.appendChild(emptyDiv);
                } else if (visibleCards.length > 0 && emptyState) {
                    emptyState.style.display = 'none';
                } else if (visibleCards.length === 0 && emptyState) {
                    emptyState.style.display = 'block';
                }
            }
        }

        // Helper function to calculate project progress
        function getProjectProgress(p, status) {
            if (p.tasks && p.tasks.length > 0) {
                const completedTasks = p.tasks.filter(task => task.status === 'completed').length;
                return (completedTasks / p.tasks.length) * 100;
            }
            return status === 'todo' ? 10 : status === 'in-progress' ? 60 : 100;
        }
        
        // Delete project from database
        function deleteProject(projectId) {
            fetch(`/api/projects/${projectId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadProjects(); // Reload projects
                    hideProjectInfo();
                    alert('Project deleted successfully!');
                } else {
                    alert('Error deleting project: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting project');
            });
        }
        
        function formatDate(d){
            if(!d) return '';
            let dt = new Date(d);
            return dt.toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
        }
        function capitalize(s){return s.charAt(0).toUpperCase()+s.slice(1);}

        // Project info panel
        function showProjectInfo(p, idx){
            selectedProjectIdx = idx;
            document.getElementById('projectInfoPanel').style.display = 'block';
            
            // Update project info with database fields
            document.getElementById('infoTitle').textContent = p.name || p.title;
            document.getElementById('infoDesc').textContent = p.description || p.desc;
            document.getElementById('infoStatus').value = p.status;
            document.getElementById('infoPriority').textContent = capitalize(p.priority);
            document.getElementById('infoDeadline').textContent = formatDate(p.end_date || p.deadline);
            
            // Add additional info if available
            if (p.start_date) {
                const startInfo = document.getElementById('infoStartDate');
                if (startInfo) startInfo.textContent = formatDate(p.start_date);
            }
            
            if (p.type) {
                const typeInfo = document.getElementById('infoType');
                if (typeInfo) typeInfo.textContent = capitalize(p.type);
            }
            
            // Show tasks if available
            if (p.tasks && p.tasks.length > 0) {
                const tasksInfo = document.getElementById('infoTasks');
                if (tasksInfo) {
                    const completedTasks = p.tasks.filter(task => task.status === 'completed').length;
                    tasksInfo.textContent = `${completedTasks}/${p.tasks.length} tasks completed`;
                }
            }
        }
        function hideProjectInfo(){
            document.getElementById('projectInfoPanel').style.display = 'none';
            selectedProjectIdx = null;
        }
        document.getElementById('updateStatusBtn').onclick = function(){
            if(selectedProjectIdx !== null){
                const newStatus = document.getElementById('infoStatus').value;
                const projectId = projects[selectedProjectIdx].id;
                
                // Update status in database
                fetch(`/projects/${projectId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Refresh the page to show updated counts
                        window.location.reload();
                    } else {
                        alert('Error updating project status: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating project status');
                });
            }
        };

        // Project type selection functions (keeping for reference, not used in this page)
        function selectProjectType(type) {
            console.log('Project type selected:', type);
            document.getElementById('projectType').value = type;
            
            if (type === 'solo') {
                document.getElementById('soloOption').classList.add('selected');
                document.getElementById('groupOption').classList.remove('selected');
                document.getElementById('groupFields').classList.add('hidden');
                
                // Hide assignee dropdown for solo projects
                document.querySelectorAll('.task-assignee').forEach(select => {
                    select.classList.add('hidden');
                });
            } else {
                document.getElementById('groupOption').classList.add('selected');
                document.getElementById('soloOption').classList.remove('selected');
                document.getElementById('groupFields').classList.remove('hidden');
                
                // Show assignee dropdown for group projects
                document.querySelectorAll('.task-assignee').forEach(select => {
                    select.classList.remove('hidden');
                });
            }
            
            console.log('Project type value set to:', document.getElementById('projectType').value);
        }
        
        // Also add a direct click handler for the Save Project button as backup
        const saveProjectBtn = document.querySelector('button[type="submit"]');
        if (saveProjectBtn) {
            console.log('Save Project button found');
            saveProjectBtn.addEventListener('click', function(e) {
                console.log('Save button clicked directly');
                // The form submission handler should be triggered, but let's make sure
            });
        } else {
            console.log('Save Project button NOT found');
        }
        
        // Add a simple test function you can run in browser console
        window.testSaveProject = function() {
            console.log('Testing project save functionality...');
            
            // Fill form with test data
            document.getElementById('projectName').value = 'Test Project';
            document.getElementById('projectDescription').value = 'This is a test project';
            selectProjectType('solo');
            document.getElementById('projectStatus').value = 'todo';
            document.getElementById('projectPriority').value = 'high';
            document.getElementById('projectDeadline').value = '2025-08-25';
            
            // Add a test task
            const taskName = document.querySelector('.task-name');
            const taskDeadline = document.querySelector('.task-deadline');
            taskName.value = 'Test Task';
            taskDeadline.value = '2025-08-20';
            
            console.log('Form filled with test data');
            console.log('Project Name:', document.getElementById('projectName').value);
            console.log('Project Type:', document.getElementById('projectType').value);
            
            // Trigger form submission
            document.getElementById('projectForm').dispatchEvent(new Event('submit'));
        };
        
        // Add a direct API test function
        window.testAPIDirectly = function() {
            const testData = {
                name: 'API Test Project',
                description: 'Testing API directly',
                start_date: '2025-08-16',
                end_date: '2025-08-25',
                status: 'todo',
                priority: 'high',
                type: 'solo',
                tasks: [{
                    title: 'Test Task',
                    description: '',
                    due_date: '2025-08-20',
                    priority: 'medium'
                }]
            };
            
            console.log('Testing API with data:', testData);
            
            fetch('/api/projects', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(testData)
            })
            .then(response => {
                console.log('API Response Status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('API Response Data:', data);
                if (data.success || data.id) {
                    alert('API Test Success! Project created.');
                    loadProjects();
                } else {
                    alert('API Test Failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('API Test Error:', error);
                alert('API Test Error: ' + error.message);
            });
        };
        
        // Add a test function to verify API works
        window.testProjectCreation = function() {
            const testData = {
                name: 'Test Project',
                description: 'This is a test project',
                start_date: '2025-08-16',
                end_date: '2025-08-30',
                status: 'todo',
                priority: 'medium',
                type: 'solo'
            };
            
            fetch('/api/projects', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(testData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Test creation result:', data);
                if (data.success) {
                    alert('Test project created successfully!');
                    loadProjects();
                } else {
                    alert('Test creation failed: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Test creation error:', error);
                alert('Test creation error: ' + error.message);
            });
        };
        
        // Project type selection
        function selectProjectType(type) {
            console.log('Project type selected:', type);
            document.getElementById('projectType').value = type;
            
            if (type === 'solo') {
                document.getElementById('soloOption').classList.add('selected');
                document.getElementById('groupOption').classList.remove('selected');
                document.getElementById('groupFields').classList.add('hidden');
                
                // Hide assignee dropdown for solo projects
                document.querySelectorAll('.task-assignee').forEach(select => {
                    select.classList.add('hidden');
                });
            } else {
                document.getElementById('groupOption').classList.add('selected');
                document.getElementById('soloOption').classList.remove('selected');
                document.getElementById('groupFields').classList.remove('hidden');
                
                // Show assignee dropdown for group projects
                document.querySelectorAll('.task-assignee').forEach(select => {
                    select.classList.remove('hidden');
                });
            }
            
            console.log('Project type value set to:', document.getElementById('projectType').value);
        }
        
        // Add/remove members
        function addMember() {
            const container = document.getElementById('membersContainer');
            const newMember = document.createElement('div');
            newMember.className = 'member-item';
            newMember.innerHTML = `
                <input type="text" placeholder="Member Name" class="member-name" required>
                <input type="email" placeholder="Email" class="member-email" required>
                <button type="button" class="remove-btn" onclick="removeMember(this)"><i class="fas fa-times"></i></button>
            `;
            container.appendChild(newMember);
            updateAssigneeDropdowns();
        }
        
        function removeMember(button) {
            const container = document.getElementById('membersContainer');
            if (container.children.length > 1) {
                button.parentElement.remove();
                updateAssigneeDropdowns();
            } else {
                alert('At least one member is required for group projects.');
            }
        }
        
        // Add/remove tasks
        function addTask() {
            const container = document.getElementById('tasksContainer');
            const newTask = document.createElement('div');
            newTask.className = 'task-item';
            
            const isGroup = document.getElementById('projectType').value === 'group';
            const assigneeDropdown = isGroup ? `
                <select class="task-assignee" required>
                    <option value="">Assign to</option>
                </select>
            ` : '';
            
            newTask.innerHTML = `
                <input type="text" placeholder="Task Name" class="task-name">
                ${assigneeDropdown}
                <input type="date" class="task-deadline" required>
                <button type="button" class="remove-btn" onclick="removeTask(this)"><i class="fas fa-times"></i></button>
            `;
            
            container.appendChild(newTask);
            updateAssigneeDropdowns();
        }
        
        function removeTask(button) {
            const container = document.getElementById('tasksContainer');
            if (container.children.length > 1) {
                button.parentElement.remove();
            } else {
                alert('At least one task is required.');
            }
        }
        
        // Update assignee dropdowns with current members
        function updateAssigneeDropdowns() {
            const isGroup = document.getElementById('projectType').value === 'group';
            if (!isGroup) return;
            
            const memberNames = Array.from(document.querySelectorAll('.member-name')).map(input => input.value);
            const assigneeDropdowns = document.querySelectorAll('.task-assignee');
            
            assigneeDropdowns.forEach(dropdown => {
                // Save current selection
                const currentValue = dropdown.value;
                
                // Clear and rebuild options
                dropdown.innerHTML = '<option value="">Assign to</option>';
                memberNames.forEach((name, index) => {
                    if (name.trim() !== '') {
                        const option = document.createElement('option');
                        option.value = index;
                        option.textContent = name;
                        dropdown.appendChild(option);
                    }
                });
                
                // Restore selection if possible
                if (currentValue && memberNames.includes(currentValue)) {
                    dropdown.value = currentValue;
                }
            });
        }
        
        // Reset form when opening modal
        function resetForm() {
            document.getElementById('projectForm').reset();
            document.getElementById('projectType').value = '';
            document.getElementById('soloOption').classList.remove('selected');
            document.getElementById('groupOption').classList.remove('selected');
            document.getElementById('groupFields').classList.add('hidden');
            
            // Reset members and tasks to one each
            const membersContainer = document.getElementById('membersContainer');
            membersContainer.innerHTML = `
                <div class="member-item">
                    <input type="text" placeholder="Member Name" class="member-name" required>
                    <input type="email" placeholder="Email" class="member-email" required>
                    <button type="button" class="remove-btn" onclick="removeMember(this)"><i class="fas fa-times"></i></button>
                </div>
            `;
            
            const tasksContainer = document.getElementById('tasksContainer');
            tasksContainer.innerHTML = `
                <div class="task-item">
                    <input type="text" placeholder="Task Name" class="task-name">
                    <select class="task-assignee hidden">
                        <option value="">Assign to</option>
                    </select>
                    <input type="date" class="task-deadline" required>
                    <button type="button" class="remove-btn" onclick="removeTask(this)"><i class="fas fa-times"></i></button>
                </div>
            `;
        }
        
        // Project card actions - only keep delete functionality
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this project?')) {
                    const projectCard = this.closest('.project-card');
                    projectCard.remove();
                    updateProjectCounts();
                }
            });
        });
        
        function updateProjectCounts() {
            const columns = document.querySelectorAll('.project-column');
            columns.forEach(column => {
                const count = column.querySelectorAll('.project-card').length;
                column.querySelector('.column-count').textContent = count;
            });
        }
        
        // Update assignee dropdowns when member names change
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('member-name')) {
                updateAssigneeDropdowns();
            }
        });

        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        });

        // Profile dropdown and upload functionality
        function toggleProfileMenu() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const profileSection = document.querySelector('.user-profile');
            const dropdown = document.getElementById('profileDropdown');
            
            if (!profileSection.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const mobileBtn = document.getElementById('mobileMenuBtn');
            
            if (!sidebar.contains(e.target) && !mobileBtn.contains(e.target)) {
                sidebar.classList.remove('mobile-open');
            }
        });

        // Auto-hide flash messages after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            });
        }, 5000);

        // Initialize filters and counts on page load
        updateFilterButtons();
        updateCountDisplays();
        updateColumnCounts();
        
        // Add debug function for testing filters
        window.testFilters = function() {
            console.log('=== FILTER TEST ===');
            console.log('Current selected priority:', selectedPriority);
            
            const allCards = document.querySelectorAll('.project-card');
            console.log('Total project cards found:', allCards.length);
            
            allCards.forEach((card, index) => {
                const priority = card.getAttribute('data-priority');
                const title = card.querySelector('.project-title')?.textContent;
                console.log(`Card ${index}: ${title} - Priority: ${priority}`);
            });
            
            console.log('Filter buttons:');
            console.log('All:', document.getElementById('tabAll'));
            console.log('High:', document.getElementById('tabHigh'));
            console.log('Medium:', document.getElementById('tabMedium'));
            console.log('Low:', document.getElementById('tabLow'));
            
            // Test each filter
            console.log('Testing filters...');
            ['all', 'high', 'medium', 'low'].forEach(priority => {
                selectedPriority = priority;
                updateFilterButtons();
                applyFilters();
                console.log(`Filter ${priority} applied`);
            });
            
            // Reset to all
            selectedPriority = 'all';
            updateFilterButtons();
            applyFilters();
        };
        
        console.log('Project filtering system initialized. Use testFilters() to debug.');
    </script>
</div> <!-- Close container -->
@endsection
