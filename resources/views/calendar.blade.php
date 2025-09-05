@extends('layouts.app')

@section('title', 'Calendar | SimplyPlanned')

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
            
            /* Calendar specific variables */
            --purple: #8294C4;
            --purple-dark: #6B7BA8;
            --purple-light: #F0F2FA;
            --light-gray: #F8F9FA;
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
        
        .logout-text {
            font-size: 14px;
            font-weight: 400;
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
        
        /* Tasks Container */
        .tasks-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 30px;
        }
        
        .task-column {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(130, 148, 196, 0.1);
            border: 1px solid rgba(130, 148, 196, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .task-column::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
            border-radius: 15px 15px 0 0;
        }

        .task-column:hover {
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
        
        .task-card {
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

        .task-card::before {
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

        .task-card:hover::before {
            opacity: 1;
        }
        
        .task-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 40px rgba(130, 148, 196, 0.2);
            border-left-width: 6px;
        }

        .task-card:active {
            transform: translateY(-4px) scale(1.01);
        }
        
        .task-card.completed {
            border-left-color: var(--success);
            opacity: 0.9;
            background: linear-gradient(145deg, #f8fff8 0%, #ffffff 100%);
        }

        .task-card.completed:hover {
            opacity: 1;
        }
        
        .task-card.in-progress {
            border-left-color: var(--warning);
            background: linear-gradient(145deg, #fffbf0 0%, #ffffff 100%);
        }
        
        .task-card.todo {
            border-left-color: var(--danger);
            background: linear-gradient(145deg, #fff8f8 0%, #ffffff 100%);
        }
        
        .priority-high {
            color: var(--danger);
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(255, 107, 107, 0.1);
        }

        .priority-medium {
            color: var(--warning);
            font-weight: 600;
        }

        .priority-low {
            color: var(--success);
            font-weight: 600;
        }

        .empty-column {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
            font-style: italic;
            background: linear-gradient(145deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 12px;
            border: 2px dashed rgba(130, 148, 196, 0.2);
        }

        .empty-column i {
            font-size: 48px;
            margin-bottom: 15px;
            color: var(--primary);
            opacity: 0.6;
        }
        
        .task-title {
            font-weight: 700;
            margin-bottom: 12px;
            font-size: 16px;
            color: var(--text);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .task-description {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 15px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .task-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            margin-bottom: 12px;
            align-items: center;
        }
        
        .task-deadline {
            color: var(--danger);
            font-weight: 600;
            background: rgba(255, 107, 107, 0.1);
            padding: 4px 8px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .task-project {
            color: var(--primary);
            font-weight: 600;
            background: rgba(130, 148, 196, 0.1);
            padding: 4px 8px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .task-actions {
            display: flex;
            gap: 8px;
            margin-top: 15px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }

        .task-card:hover .task-actions {
            opacity: 1;
            transform: translateY(0);
        }
        
        .action-btn {
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .edit-btn {
            background: linear-gradient(135deg, var(--light) 0%, #e8f2ff 100%);
            color: var(--primary);
            border: 1px solid rgba(130, 148, 196, 0.2);
            text-decoration: none;
        }

        .edit-btn:hover {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(130, 148, 196, 0.3);
            text-decoration: none;
        }
        
        .view-btn {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1976d2;
            border: 1px solid rgba(25, 118, 210, 0.2);
            text-decoration: none;
        }

        .view-btn:hover {
            background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
            text-decoration: none;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 30px;
            color: var(--text-light);
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            color: var(--primary);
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

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(130, 148, 196, 0.4);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(130, 148, 196, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(130, 148, 196, 0);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -468px 0;
            }
            100% {
                background-position: 468px 0;
            }
        }

        /* Add animations to task cards */
        .task-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .task-card:nth-child(1) { animation-delay: 0.1s; }
        .task-card:nth-child(2) { animation-delay: 0.2s; }
        .task-card:nth-child(3) { animation-delay: 0.3s; }
        .task-card:nth-child(4) { animation-delay: 0.4s; }

        /* Enhanced hover effects */
        .task-card:hover .task-title {
            color: var(--primary);
            transition: color 0.3s ease;
        }

        .task-card:hover .task-meta {
            transform: translateY(-2px);
            transition: transform 0.3s ease;
        }

        /* Priority badges with enhanced styling */
        .task-meta span[class*="priority"] {
            padding: 3px 8px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .priority-high {
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.2) 0%, rgba(255, 107, 107, 0.1) 100%);
            border: 1px solid rgba(255, 107, 107, 0.3);
        }

        .priority-medium {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.2) 0%, rgba(255, 193, 7, 0.1) 100%);
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .priority-low {
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.2) 0%, rgba(76, 175, 80, 0.1) 100%);
            border: 1px solid rgba(76, 175, 80, 0.3);
        }

        /* Loading shimmer effect for empty states */
        .empty-column {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 37%, #f0f0f0 63%);
            background-size: 400% 100%;
            animation: shimmer 1.5s ease-in-out infinite;
        }

        /* Enhanced button animations */
        .btn-primary {
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        /* Column header enhancements */
        .column-count {
            animation: bounceIn 0.8s ease-out;
        }

        /* Responsive enhancements */
        @media (max-width: 1200px) {
            .task-card {
                padding: 16px;
            }
            
            .task-title {
                font-size: 15px;
            }
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .tasks-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .task-column {
                padding: 20px;
            }

            .task-card:hover {
                transform: translateY(-4px) scale(1.01);
            }
        }

        @media (max-width: 768px) {
            .task-card {
                padding: 15px;
                margin-bottom: 15px;
            }

            .task-actions {
                opacity: 1;
                transform: translateY(0);
            }

            .action-btn {
                font-size: 10px;
                padding: 6px 10px;
            }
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

        .mobile-menu-btn {
            display: none;
        }

        /* Task Modal Styles */
        .task-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            backdrop-filter: blur(5px);
        }

        .task-modal {
            background: white;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .task-modal-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 15px 15px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .task-modal-header h2 {
            margin: 0;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .close-modal {
            background: none;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: background-color 0.2s ease;
        }

        .close-modal:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .task-modal-body {
            padding: 25px;
        }

        .task-detail-section {
            margin-bottom: 25px;
        }

        .task-detail-section:last-child {
            margin-bottom: 0;
        }

        .task-detail-section h3 {
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 16px;
            border-bottom: 2px solid var(--light);
            padding-bottom: 8px;
        }

        .detail-row {
            display: flex;
            margin-bottom: 12px;
            align-items: flex-start;
        }

        .detail-row label {
            font-weight: 600;
            color: var(--text);
            width: 120px;
            flex-shrink: 0;
        }

        .detail-row span {
            flex: 1;
            color: var(--text-light);
        }

        .priority-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .priority-low {
            background: #e8f5e8;
            color: #4caf50;
        }

        .priority-medium {
            background: #fff3e0;
            color: #ff9800;
        }

        .priority-high {
            background: #ffebee;
            color: #f44336;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-to-do {
            background: #f5f5f5;
            color: #666;
        }

        .status-in-progress {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-completed {
            background: #e8f5e8;
            color: #4caf50;
        }

        .group-members-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .member-tag {
            background: var(--light);
            color: var(--primary);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .subtasks-list {
            space-y: 8px;
        }

        .subtask-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .subtask-item:last-child {
            border-bottom: none;
        }

        .subtask-item i {
            color: var(--primary);
            font-size: 12px;
        }

        .attachments-list {
            space-y: 8px;
        }

        .attachment-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .attachment-item:last-child {
            border-bottom: none;
        }

        .attachment-item i {
            color: var(--primary);
        }

        .attachment-item a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .attachment-item a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .task-modal {
                width: 95%;
                margin: 20px;
                max-height: 90vh;
            }

            .task-modal-body {
                padding: 20px;
            }

            .detail-row {
                flex-direction: column;
                gap: 5px;
            }

            .detail-row label {
                width: auto;
            }
        }

        /* Calendar Styles */
        .calendar-view-buttons {
            display: flex;
            gap: 10px;
            margin-right: 15px;
        }

        .view-button {
            padding: 8px 16px;
            border: 2px solid var(--purple);
            background: transparent;
            color: var(--purple);
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .view-button:hover {
            background: var(--purple);
            color: var(--white);
        }

        .view-button.active {
            background: var(--purple);
            color: var(--white);
        }

        .calendar-navigation {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .nav-button {
            background: var(--purple);
            color: var(--white);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-button:hover {
            background: var(--purple-dark);
            transform: scale(1.1);
        }

        .current-period {
            color: var(--purple-dark);
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
        }

        .calendar-container {
            background: var(--white);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .calendar-view {
            display: none;
        }

        .calendar-view.active {
            display: block;
        }

        /* Month View */
        .calendar-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            margin-bottom: 10px;
        }

        .day-header {
            padding: 15px 5px;
            text-align: center;
            font-weight: 600;
            color: var(--purple-dark);
            background: var(--light-gray);
            font-size: 0.9rem;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            background: var(--light-gray);
        }

        .calendar-day {
            background: var(--white);
            min-height: 100px;
            padding: 10px 5px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .calendar-day:hover {
            background: var(--purple-light);
        }

        .calendar-day.other-month {
            background: #f8f9fa;
            color: #adb5bd;
        }

        .calendar-day.today {
            background: var(--purple);
            color: var(--white);
        }

        .calendar-day.today:hover {
            background: var(--purple-dark);
        }

        .day-number {
            font-weight: 600;
            font-size: 1rem;
        }

        .day-events {
            margin-top: 5px;
            font-size: 0.8rem;
            max-height: 70px;
            overflow-y: auto;
        }

        .calendar-event {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 2px 6px;
            margin-bottom: 2px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 3px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .calendar-event:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
        }

        .calendar-event.event-task {
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
        }

        .calendar-event.event-project-start {
            background: linear-gradient(135deg, #2196F3 0%, #64B5F6 100%);
            border-left: 3px solid #1976D2;
        }

        .calendar-event.event-project-end {
            background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%);
            border-left: 3px solid #F57C00;
        }

        .calendar-event.event-project {
            background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%);
        }

        /* Task type specific styling */
        .calendar-event.task-group {
            border-right: 3px solid #9C27B0;
        }

        .calendar-event.task-solo {
            border-right: 3px solid #607D8B;
        }

        .calendar-event.priority-high {
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%);
        }

        .calendar-event.priority-medium {
            background: linear-gradient(135deg, #FFC107 0%, #FFDB4D 100%);
        }

        .calendar-event.priority-low {
            background: linear-gradient(135deg, #4CAF50 0%, #66BB6A 100%);
        }

        .event-icon {
            font-size: 0.6rem;
        }

        .calendar-day.has-events {
            border-left: 3px solid var(--primary);
        }

        /* Week View */
        .week-header {
            display: grid;
            grid-template-columns: 80px repeat(7, 1fr);
            gap: 1px;
            margin-bottom: 10px;
        }

        .time-column, .day-column {
            padding: 10px 5px;
            text-align: center;
            font-weight: 600;
            color: var(--purple-dark);
            background: var(--light-gray);
            font-size: 0.9rem;
        }

        .week-grid {
            display: flex;
            flex-direction: column;
            gap: 1px;
            background: var(--light-gray);
        }

        .time-row {
            display: grid;
            grid-template-columns: 80px repeat(7, 1fr);
            gap: 1px;
        }

        .time-label {
            background: var(--light-gray);
            padding: 15px 5px;
            text-align: center;
            font-size: 0.8rem;
            color: var(--purple-dark);
            font-weight: 500;
        }

        .time-slot {
            background: var(--white);
            min-height: 60px;
            padding: 5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .time-slot:hover {
            background: var(--purple-light);
        }

        /* Day View */
        .day-header-single {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.3);
        }

        .day-header-single h3 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        /* Deadlines List Styles */
        .deadlines-list {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .deadline-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(130, 148, 196, 0.1);
            transition: all 0.3s ease;
        }

        .deadline-section:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(130, 148, 196, 0.15);
        }

        .deadline-section-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(130, 148, 196, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
        }

        .deadline-section-title i {
            font-size: 16px;
        }

        .deadline-items {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .deadline-item {
            background: linear-gradient(145deg, #fafbff 0%, #ffffff 100%);
            border-radius: 8px;
            padding: 16px;
            border-left: 4px solid var(--primary);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .deadline-item::before {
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

        .deadline-item:hover::before {
            opacity: 1;
        }

        .deadline-item:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 25px rgba(130, 148, 196, 0.15);
        }

        .deadline-item.overdue {
            border-left-color: var(--danger);
            background: linear-gradient(145deg, #fff8f8 0%, #ffffff 100%);
        }

        .deadline-item.due-today {
            border-left-color: var(--warning);
            background: linear-gradient(145deg, #fffbf0 0%, #ffffff 100%);
        }

        .deadline-item.upcoming {
            border-left-color: #17a2b8;
            background: linear-gradient(145deg, #f0f8ff 0%, #ffffff 100%);
        }

        .deadline-item.later {
            border-left-color: #6c757d;
            background: linear-gradient(145deg, #f8f9fa 0%, #ffffff 100%);
        }

        .deadline-item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
            gap: 15px;
        }

        .deadline-item-title {
            font-weight: 700;
            font-size: 16px;
            color: var(--text);
            margin: 0;
            flex: 1;
            line-height: 1.4;
        }

        .deadline-item-type {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 8px;
            border-radius: 12px;
            white-space: nowrap;
        }

        .deadline-item-type.task {
            background: rgba(130, 148, 196, 0.1);
            color: var(--primary);
        }

        .deadline-item-type.project {
            background: rgba(255, 193, 7, 0.1);
            color: #d4920a;
        }

        .deadline-item-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            color: var(--text-light);
            margin-top: 8px;
        }

        .deadline-item-date {
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 600;
        }

        .deadline-item-priority {
            font-weight: 600;
            text-transform: capitalize;
        }

        .deadline-item-priority.high {
            color: var(--danger);
        }

        .deadline-item-priority.medium {
            color: var(--warning);
        }

        .deadline-item-priority.low {
            color: var(--success);
        }

        .deadline-item-description {
            font-size: 14px;
            color: var(--text-light);
            margin: 8px 0;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .empty-deadline-section {
            text-align: center;
            padding: 30px;
            color: var(--text-light);
            font-style: italic;
            background: linear-gradient(145deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 8px;
            border: 2px dashed rgba(130, 148, 196, 0.2);
        }

        .empty-deadline-section i {
            font-size: 32px;
            margin-bottom: 10px;
            color: var(--primary);
            opacity: 0.6;
        }

        /* Text color utilities */
        .text-danger { color: var(--danger) !important; }
        .text-warning { color: var(--warning) !important; }
        .text-info { color: #17a2b8 !important; }
        .text-secondary { color: #6c757d !important; }

        .day-schedule {
            display: flex;
            flex-direction: column;
            gap: 1px;
            background: var(--light-gray);
        }

        .hour-slot {
            display: flex;
            background: var(--white);
            min-height: 80px;
        }

        .hour-label {
            width: 80px;
            padding: 15px 10px;
            background: var(--light-gray);
            color: var(--purple-dark);
            font-size: 0.9rem;
            font-weight: 500;
            text-align: center;
        }

        .hour-content {
            flex: 1;
            padding: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .hour-content:hover {
            background: var(--purple-light);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .calendar-view-buttons {
                flex-direction: column;
                gap: 5px;
                margin-bottom: 10px;
            }

            .calendar-navigation {
                gap: 10px;
            }

            .current-period {
                font-size: 1.2rem;
            }

            .calendar-day {
                min-height: 60px;
                padding: 5px 3px;
            }

            .day-number {
                font-size: 0.9rem;
            }

            .week-header, .time-row {
                grid-template-columns: 60px repeat(7, 1fr);
            }

            .time-column, .day-column {
                font-size: 0.8rem;
                padding: 8px 3px;
            }

            .time-slot {
                min-height: 40px;
            }

            .hour-label {
                width: 60px;
                font-size: 0.8rem;
            }
            
            .calendar-event {
                font-size: 0.6rem;
                padding: 1px 4px;
                margin-bottom: 1px;
            }
            
            .calendar-event .event-icon {
                display: none;
            }
            
            .day-events {
                max-height: 50px;
            }
        }
</style>
@endpush

@section('content')
<div class="container">
    <div class="header">
        <h1 class="page-title">Calendar</h1>
        <div class="header-buttons">
            <!-- Calendar View Options -->
            <div class="calendar-view-buttons">
                <button class="view-button" data-view="month">Month</button>
                <button class="view-button active" data-view="day">Day</button>
            </div>
        </div>
    </div>

        <!-- Calendar Navigation -->
        <div class="calendar-navigation">
            <button class="nav-button" id="prevButton">
                <i class="fas fa-chevron-left"></i>
            </button>
            <h2 class="current-period" id="currentPeriod">January 2024</h2>
            <button class="nav-button" id="nextButton">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <!-- Calendar Container -->
        <div class="calendar-container">

            <!-- Month View -->
            <div class="calendar-view month-view" id="monthView">
                <div class="calendar-header">
                    <div class="day-header">Sun</div>
                    <div class="day-header">Mon</div>
                    <div class="day-header">Tue</div>
                    <div class="day-header">Wed</div>
                    <div class="day-header">Thu</div>
                    <div class="day-header">Fri</div>
                    <div class="day-header">Sat</div>
                </div>
                <div class="calendar-grid" id="monthGrid">
                    <!-- Calendar days will be generated by JavaScript -->
                </div>
            </div>
            <!-- Week View -->
            <div class="calendar-view week-view" id="weekView">
                <div class="week-header">
                    <div class="time-column">Time</div>
                    <div class="day-column">Sun</div>
                    <div class="day-column">Mon</div>
                    <div class="day-column">Tue</div>
                    <div class="day-column">Wed</div>
                    <div class="day-column">Thu</div>
                    <div class="day-column">Fri</div>
                    <div class="day-column">Sat</div>
                </div>
                <div class="week-grid" id="weekGrid">
                    <!-- Week schedule will be generated by JavaScript -->
                </div>
            </div>

            <!-- Day View -->
            <div class="calendar-view day-view active" id="dayView">
                <div class="day-header-single">
                    <h3 id="dayTitle">Today's Deadlines</h3>
                </div>
                <div class="deadlines-list" id="deadlinesList">
                    <!-- Deadlines list will be generated by JavaScript -->
                    <div class="deadline-section">
                        <h4 class="deadline-section-title">
                            <i class="fas fa-calendar-day text-warning"></i>
                            Due Today
                        </h4>
                        <div id="dueTodayItems" class="deadline-items">
                            <!-- Due today items will be inserted here -->
                        </div>
                    </div>
                    
                    <div class="deadline-section">
                        <h4 class="deadline-section-title">
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                            Overdue Items
                        </h4>
                        <div id="overdueItems" class="deadline-items">
                            <!-- Overdue items will be inserted here -->
                        </div>
                    </div>
                    
                    <div class="deadline-section">
                        <h4 class="deadline-section-title">
                            <i class="fas fa-clock text-info"></i>
                            Upcoming This Week
                        </h4>
                        <div id="upcomingItems" class="deadline-items">
                            <!-- Upcoming items will be inserted here -->
                        </div>
                    </div>
                    
                    <div class="deadline-section">
                        <h4 class="deadline-section-title">
                            <i class="fas fa-calendar-alt text-secondary"></i>
                            Later This Month
                        </h4>
                        <div id="laterItems" class="deadline-items">
                            <!-- Later items will be inserted here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Pass calendar events data from PHP to JavaScript
        const calendarEvents = @json($calendarEvents ?? []);
        
        // Debug: Log calendar events to console
        console.log('=== CALENDAR DATA LOADED ===');
        console.log('Calendar Events Loaded:', calendarEvents);
        console.log('Number of events:', calendarEvents.length);
        console.log('Today is:', new Date().toISOString().split('T')[0]);
        
        // Debug: Log each event with details
        calendarEvents.forEach((event, index) => {
            console.log(`Event ${index + 1}:`, {
                id: event.id,
                title: event.title,
                date: event.date,
                type: event.type,
                priority: event.priority,
                description: event.description || 'No description'
            });
        });
        
        // Debug: Check current date and calendar state
        console.log('Current date:', new Date());
        console.log('Today string:', new Date().toISOString().split('T')[0]);
        
        class Calendar {
            constructor() {
                this.currentDate = new Date();
                this.currentView = 'day'; // Changed default view to day
                this.events = calendarEvents;
                console.log('Calendar initialized with events:', this.events);
                this.init();
            }

            init() {
                this.bindEvents();
                this.updateDisplay();
            }

            bindEvents() {
                // View buttons
                document.querySelectorAll('.view-button').forEach(button => {
                    button.addEventListener('click', (e) => {
                        this.switchView(e.target.dataset.view);
                    });
                });

                // Navigation buttons
                document.getElementById('prevButton').addEventListener('click', () => {
                    this.navigate(-1);
                });

                document.getElementById('nextButton').addEventListener('click', () => {
                    this.navigate(1);
                });
            }

            switchView(view) {
                this.currentView = view;
                
                // Update active button
                document.querySelectorAll('.view-button').forEach(btn => btn.classList.remove('active'));
                document.querySelector(`[data-view="${view}"]`).classList.add('active');
                
                // Update calendar views
                document.querySelectorAll('.calendar-view').forEach(v => v.classList.remove('active'));
                document.getElementById(`${view}View`).classList.add('active');
                
                this.updateDisplay();
            }

            navigate(direction) {
                if (this.currentView === 'month') {
                    this.currentDate.setMonth(this.currentDate.getMonth() + direction);
                } else if (this.currentView === 'week') {
                    this.currentDate.setDate(this.currentDate.getDate() + (direction * 7));
                } else if (this.currentView === 'day') {
                    this.currentDate.setDate(this.currentDate.getDate() + direction);
                }
                this.updateDisplay();
            }

            updateDisplay() {
                this.updatePeriodTitle();
                if (this.currentView === 'month') {
                    this.renderMonth();
                } else if (this.currentView === 'week') {
                    this.renderWeek();
                } else if (this.currentView === 'day') {
                    this.renderDay();
                }
            }

            updatePeriodTitle() {
                const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                               'July', 'August', 'September', 'October', 'November', 'December'];
                
                if (this.currentView === 'month') {
                    document.getElementById('currentPeriod').textContent = 
                        `${months[this.currentDate.getMonth()]} ${this.currentDate.getFullYear()}`;
                } else if (this.currentView === 'week') {
                    const startOfWeek = new Date(this.currentDate);
                    startOfWeek.setDate(this.currentDate.getDate() - this.currentDate.getDay());
                    const endOfWeek = new Date(startOfWeek);
                    endOfWeek.setDate(startOfWeek.getDate() + 6);
                    
                    document.getElementById('currentPeriod').textContent = 
                        `${startOfWeek.toLocaleDateString()} - ${endOfWeek.toLocaleDateString()}`;
                } else if (this.currentView === 'day') {
                    document.getElementById('currentPeriod').textContent = 
                        this.currentDate.toLocaleDateString('en-US', { 
                            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' 
                        });
                }
            }

            renderMonth() {
                const grid = document.getElementById('monthGrid');
                grid.innerHTML = '';
                
                const year = this.currentDate.getFullYear();
                const month = this.currentDate.getMonth();
                
                // Get first day of the month and find the starting date (Sunday of the week containing the 1st)
                const firstDay = new Date(year, month, 1);
                const startDate = new Date(firstDay);
                startDate.setDate(firstDay.getDate() - firstDay.getDay());
                
                // Generate 6 weeks (42 days) to ensure we show the complete month
                for (let i = 0; i < 42; i++) {
                    const currentDate = new Date(startDate);
                    currentDate.setDate(startDate.getDate() + i);
                    
                    const dayElement = document.createElement('div');
                    dayElement.className = 'calendar-day';
                    
                    // Check if this date is from a different month
                    if (currentDate.getMonth() !== month) {
                        dayElement.classList.add('other-month');
                    }
                    
                    // Check if this is today
                    if (this.isToday(currentDate)) {
                        dayElement.classList.add('today');
                    }
                    
                    // Get events for this date
                    const dateStr = currentDate.toISOString().split('T')[0];
                    const dayEvents = this.getEventsForDate(dateStr);
                    
                    // Debug: Log date checking for specific dates
                    if (dateStr === '2025-09-01' || dateStr === '2025-09-05' || dateStr === '2025-08-30') {
                        console.log(`Checking date ${dateStr}, found ${dayEvents.length} events`, dayEvents);
                    }
                    
                    // Add has-events class if there are events
                    if (dayEvents.length > 0) {
                        dayElement.classList.add('has-events');
                        console.log(`Adding has-events class to ${dateStr}`);
                    }
                    
                    // Build events HTML
                    let eventsHTML = '';
                    if (dayEvents.length > 0) {
                        console.log(`Rendering ${dayEvents.length} events for ${dateStr}`);
                        
                        dayEvents.forEach(event => {
                            console.log('Rendering event:', event);
                            
                            // Determine icon based on event type
                            let iconClass = 'fas fa-calendar';
                            if (event.type === 'task') {
                                iconClass = 'fas fa-tasks';
                            } else if (event.type === 'project-start') {
                                iconClass = 'fas fa-play';
                            } else if (event.type === 'project-end') {
                                iconClass = 'fas fa-flag-checkered';
                            } else if (event.type === 'project') {
                                iconClass = 'fas fa-project-diagram';
                            }
                            
                            const priorityClass = event.priority ? `priority-${event.priority}` : 'priority-medium';
                            const typeClass = `event-${event.type}`;
                            const taskTypeClass = event.task_type ? `task-${event.task_type}` : '';
                            
                            // Create a more informative title
                            let eventTitle = event.title;
                            if (event.project_name && event.type === 'task') {
                                eventTitle += ` (${event.project_name})`;
                            }
                            
                            // Create the event element with click functionality
                            eventsHTML += `
                                <div class="calendar-event ${typeClass} ${priorityClass} ${taskTypeClass}" 
                                     title="${eventTitle} - Priority: ${event.priority || 'medium'}" 
                                     data-event-id="${event.id}" 
                                     data-event-type="${event.type}"
                                     data-event-url="${event.url || ''}"
                                     onclick="handleEventClick(this)"
                                     style="margin-bottom: 2px; font-size: 10px; padding: 1px 4px;">
                                    <i class="event-icon ${iconClass}" style="font-size: 8px;"></i>
                                    <span style="font-size: 9px;">${event.title.length > 8 ? event.title.substring(0, 8) + '...' : event.title}</span>
                                </div>
                            `;
                        });
                    }
                    
                    dayElement.innerHTML = `
                        <span class="day-number">${currentDate.getDate()}</span>
                        <div class="day-events">${eventsHTML}</div>
                    `;
                    
                    // Debug: Log what was inserted
                    if (eventsHTML.length > 0) {
                        console.log(`Inserted HTML for ${dateStr}:`, dayElement.innerHTML);
                    }
                    
                    grid.appendChild(dayElement);
                }
            }

            getEventsForDate(dateStr) {
                const events = this.events.filter(event => event.date === dateStr);
                if (events.length > 0) {
                    console.log(`Found ${events.length} events for ${dateStr}:`, events);
                }
                return events;
            }

            renderWeek() {
                const grid = document.getElementById('weekGrid');
                grid.innerHTML = '';
                
                // Get the start of the week (Sunday)
                const startOfWeek = new Date(this.currentDate);
                startOfWeek.setDate(this.currentDate.getDate() - this.currentDate.getDay());
                
                // Create time slots from 9 AM to 6 PM
                for (let hour = 9; hour <= 18; hour++) {
                    const timeRow = document.createElement('div');
                    timeRow.className = 'time-row';
                    
                    const timeLabel = document.createElement('div');
                    timeLabel.className = 'time-label';
                    timeLabel.textContent = `${hour}:00`;
                    timeRow.appendChild(timeLabel);
                    
                    for (let day = 0; day < 7; day++) {
                        const currentDate = new Date(startOfWeek);
                        currentDate.setDate(startOfWeek.getDate() + day);
                        const dateStr = currentDate.toISOString().split('T')[0];
                        const dayEvents = this.getEventsForDate(dateStr);
                        
                        const timeSlot = document.createElement('div');
                        timeSlot.className = 'time-slot';
                        
                        // Show events only in the first time slot for each day
                        if (hour === 9 && dayEvents.length > 0) {
                            let eventsHTML = '';
                            dayEvents.forEach(event => {
                                // Determine icon based on event type
                                let iconClass = 'fas fa-calendar';
                                if (event.type === 'task') {
                                    iconClass = 'fas fa-tasks';
                                } else if (event.type === 'project-start') {
                                    iconClass = 'fas fa-play';
                                } else if (event.type === 'project-end') {
                                    iconClass = 'fas fa-flag-checkered';
                                } else if (event.type === 'project') {
                                    iconClass = 'fas fa-project-diagram';
                                }
                                
                                const priorityClass = event.priority ? `priority-${event.priority}` : '';
                                const typeClass = `event-${event.type}`;
                                const taskTypeClass = event.task_type ? `task-${event.task_type}` : '';
                                
                                eventsHTML += `
                                    <div class="calendar-event ${typeClass} ${priorityClass} ${taskTypeClass}" 
                                         title="${event.title} - Priority: ${event.priority || 'medium'}" 
                                         data-event-id="${event.id}" 
                                         data-event-type="${event.type}"
                                         data-event-url="${event.url || ''}"
                                         onclick="handleEventClick(this)"
                                         style="margin-bottom: 1px;">
                                        <i class="event-icon ${iconClass}"></i>
                                        <span>${event.title.length > 8 ? event.title.substring(0, 8) + '...' : event.title}</span>
                                    </div>
                                `;
                            });
                            timeSlot.innerHTML = eventsHTML;
                        }
                        
                        timeRow.appendChild(timeSlot);
                    }
                    
                    grid.appendChild(timeRow);
                }
            }

            renderDay() {
                // Render deadlines list instead of hourly schedule
                this.renderDeadlinesList();
            }

            renderDeadlinesList() {
                const now = new Date();
                const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                const todayStr = today.toISOString().split('T')[0]; // Get YYYY-MM-DD format
                
                console.log('=== DEADLINE LIST RENDERING ===');
                console.log('Current date:', now);
                console.log('Today (normalized):', today);
                console.log('Today string:', todayStr);
                console.log('Total events:', this.events.length);
                
                // Calculate date boundaries
                const tomorrow = new Date(today);
                tomorrow.setDate(today.getDate() + 1);
                const endOfWeek = new Date(today);
                endOfWeek.setDate(today.getDate() + (7 - today.getDay()));
                const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);

                // Categorize deadlines
                const overdue = [];
                const dueToday = [];
                const upcoming = [];
                const later = [];

                this.events.forEach(event => {
                    console.log('Processing event:', event);
                    
                    if (!event.date) {
                        console.log('Event has no date, skipping:', event.title);
                        return;
                    }
                    
                    // Handle different date formats
                    let eventDateStr;
                    if (typeof event.date === 'string') {
                        eventDateStr = event.date.split('T')[0]; // Remove time part if present
                    } else {
                        eventDateStr = event.date.toISOString().split('T')[0];
                    }
                    
                    const eventDate = new Date(eventDateStr + 'T00:00:00'); // Ensure consistent parsing
                    const eventDateOnly = new Date(eventDate.getFullYear(), eventDate.getMonth(), eventDate.getDate());
                    
                    console.log(`Event: ${event.title}`);
                    console.log(`  Original date: ${event.date}`);
                    console.log(`  Parsed date string: ${eventDateStr}`);
                    console.log(`  Event date object: ${eventDate}`);
                    console.log(`  Event date only: ${eventDateOnly}`);
                    console.log(`  Today: ${today}`);
                    console.log(`  Comparison: eventDateOnly < today = ${eventDateOnly < today}`);
                    console.log(`  Comparison: eventDateOnly.getTime() === today.getTime() = ${eventDateOnly.getTime() === today.getTime()}`);
                    
                    // More robust date comparison using date strings
                    if (eventDateStr < todayStr) {
                        console.log(`  -> Adding to OVERDUE`);
                        overdue.push(event);
                    } else if (eventDateStr === todayStr) {
                        console.log(`  -> Adding to DUE TODAY`);
                        dueToday.push(event);
                    } else if (eventDateOnly <= endOfWeek) {
                        console.log(`  -> Adding to UPCOMING`);
                        upcoming.push(event);
                    } else if (eventDateOnly <= endOfMonth) {
                        console.log(`  -> Adding to LATER`);
                        later.push(event);
                    } else {
                        console.log(`  -> Not categorized (too far in future)`);
                    }
                });

                console.log('Categorization results:');
                console.log(`Overdue: ${overdue.length}`, overdue);
                console.log(`Due Today: ${dueToday.length}`, dueToday);
                console.log(`Upcoming: ${upcoming.length}`, upcoming);
                console.log(`Later: ${later.length}`, later);

                // Render each section
                this.renderDeadlineSection('overdueItems', overdue, 'overdue');
                this.renderDeadlineSection('dueTodayItems', dueToday, 'due-today');
                this.renderDeadlineSection('upcomingItems', upcoming, 'upcoming');
                this.renderDeadlineSection('laterItems', later, 'later');
            }

            renderDeadlineSection(containerId, items, categoryClass) {
                const container = document.getElementById(containerId);
                
                console.log(`Rendering section ${containerId} with ${items.length} items`);
                
                if (items.length === 0) {
                    container.innerHTML = `
                        <div class="empty-deadline-section">
                            <i class="fas fa-calendar-check"></i>
                            <p>No items in this category</p>
                        </div>
                    `;
                    return;
                }

                container.innerHTML = items.map(item => {
                    console.log(`Rendering item: ${item.title} for date: ${item.date}`);
                    
                    let eventDate;
                    try {
                        // Handle different date formats more robustly
                        if (typeof item.date === 'string') {
                            eventDate = new Date(item.date + 'T00:00:00');
                        } else {
                            eventDate = new Date(item.date);
                        }
                        
                        // Fallback if date parsing fails
                        if (isNaN(eventDate.getTime())) {
                            eventDate = new Date();
                        }
                    } catch (e) {
                        console.error('Error parsing date for item:', item);
                        eventDate = new Date();
                    }
                    
                    const formattedDate = eventDate.toLocaleDateString('en-US', { 
                        weekday: 'short', 
                        month: 'short', 
                        day: 'numeric' 
                    });
                    
                    const icon = this.getEventIcon(item.type);
                    const typeLabel = this.getTypeLabel(item.type);
                    const priority = item.priority || 'medium';
                    const description = item.description || '';
                    
                    return `
                        <div class="deadline-item ${categoryClass}" onclick="handleEventClick(this)" 
                             data-event-id="${item.id}" 
                             data-event-type="${item.type}"
                             data-event-url="${item.url || ''}">
                            <div class="deadline-item-header">
                                <h4 class="deadline-item-title">${item.title}</h4>
                                <span class="deadline-item-type ${item.type}">${typeLabel}</span>
                            </div>
                            ${description ? `<p class="deadline-item-description">${description}</p>` : ''}
                            <div class="deadline-item-meta">
                                <span class="deadline-item-date">
                                    <i class="${icon}"></i>
                                    ${formattedDate}
                                </span>
                                <span class="deadline-item-priority ${priority}">
                                    ${priority.toUpperCase()} PRIORITY
                                </span>
                            </div>
                        </div>
                    `;
                }).join('');
                
                console.log(`Section ${containerId} rendered successfully`);
            }

            getEventIcon(type) {
                switch(type) {
                    case 'task': return 'fas fa-tasks';
                    case 'project-start': return 'fas fa-play';
                    case 'project-end': return 'fas fa-flag-checkered';
                    case 'project': return 'fas fa-project-diagram';
                    default: return 'fas fa-calendar';
                }
            }

            getTypeLabel(type) {
                switch(type) {
                    case 'task': return 'Task';
                    case 'project-start': return 'Project Start';
                    case 'project-end': return 'Project Due';
                    case 'project': return 'Project';
                    default: return 'Event';
                }
            }

            isToday(date) {
                const today = new Date();
                return date.toDateString() === today.toDateString();
            }
        }
        
        // Function to handle event clicks
        function handleEventClick(eventElement) {
            const eventId = eventElement.getAttribute('data-event-id');
            const eventType = eventElement.getAttribute('data-event-type');
            const eventUrl = eventElement.getAttribute('data-event-url');
            
            // If there's a specific URL, use it
            if (eventUrl) {
                window.location.href = eventUrl;
                return;
            }
            
            // Otherwise, redirect based on event type
            if (eventType === 'task') {
                window.location.href = '/tasks';
            } else if (eventType.includes('project')) {
                window.location.href = '/projects';
            }
        }

        // Initialize calendar when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const calendar = new Calendar();
            
            // Mobile menu toggle
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');

            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('mobile-open');
                });
            }

            // Profile dropdown functionality
            window.toggleProfileMenu = function() {
                const dropdown = document.getElementById('profileDropdown');
                dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
            };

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
                const mobileBtn = document.getElementById('mobileMenuBtn');
                
                if (!sidebar.contains(e.target) && !mobileBtn.contains(e.target)) {
                    sidebar.classList.remove('mobile-open');
                }
            });

            // Auto-hide flash messages after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    setTimeout(function() {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
            
            // Add event click handlers for calendar events
            document.addEventListener('click', function(e) {
                if (e.target.closest('.calendar-event')) {
                    const eventElement = e.target.closest('.calendar-event');
                    const eventId = eventElement.getAttribute('data-event-id');
                    const eventType = eventElement.getAttribute('data-event-type');
                    
                    // Redirect to the appropriate view page
                    if (eventType === 'task') {
                        window.location.href = `/tasks/${eventId}`;
                    } else if (eventType === 'project') {
                        window.location.href = `/projects/${eventId}`;
                    }
                }
            });
        });
        
        // Function to create sample deadlines for testing
        function createSampleDeadlines() {
            if (confirm('This will create sample tasks and projects with deadlines. Continue?')) {
                // Show loading message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-info';
                alertDiv.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating sample deadlines...';
                document.querySelector('.container').insertBefore(alertDiv, document.querySelector('.calendar-navigation'));
                
                // Make AJAX request to create sample data
                fetch('/create-sample-deadlines', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alertDiv.className = 'alert alert-success';
                        alertDiv.innerHTML = '<i class="fas fa-check"></i> Sample deadlines created successfully! Refreshing page...';
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        alertDiv.className = 'alert alert-error';
                        alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Error creating sample deadlines: ' + (data.message || 'Unknown error');
                    }
                })
                .catch(error => {
                    alertDiv.className = 'alert alert-error';
                    alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Error: ' + error.message;
                });
            }
        }
    </script>
</div> <!-- Close container -->
@endsection
