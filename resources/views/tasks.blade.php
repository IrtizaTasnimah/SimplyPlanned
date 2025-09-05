@extends('layouts.app')

@section('title', 'My Tasks | SimplyPlanned')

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
        
        .task-creator {
            color: var(--secondary);
            font-weight: 600;
            background: rgba(172, 177, 214, 0.1);
            padding: 4px 8px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .task-creator i {
            font-size: 10px;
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

        /* Mobile Responsiveness */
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
            .container {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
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
    </style>
@endpush

@section('content')
<div class="container">
    <div class="header">
        <h1 class="page-title">My Tasks</h1>
        <div class="header-buttons">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Task
            </a>
        </div>
        </div>

        <!-- Task Information Panel -->
        <div id="taskInfoPanel" class="task-info-panel" style="display:none; background: var(--white); border-radius: 10px; margin-bottom: 20px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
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
            <div><strong>Due Date:</strong> <span id="infoDueDate"></span></div>
            <div><strong>Project:</strong> <span id="infoProject"></span></div>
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
                       id="taskSearch" 
                       placeholder="Search tasks by title..."
                       autocomplete="off">
                <i class="fas fa-search search-icon"></i>
                <button type="button" class="search-clear" id="searchClear" title="Clear search">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Priority Filter Tabs -->
        <div class="priority-filter-container">
            <button class="priority-filter-button active" id="tabAll">All Tasks <span id="countAll" class="filter-count"></span></button>
            <button class="priority-filter-button" id="tabHigh">High Priority <span id="countHigh" class="filter-count"></span></button>
            <button class="priority-filter-button" id="tabMedium">Medium Priority <span id="countMedium" class="filter-count"></span></button>
            <button class="priority-filter-button" id="tabLow">Low Priority <span id="countLow" class="filter-count"></span></button>
        </div>

        <div class="tasks-container" id="kanbanBoard">
            <!-- To Do Tasks -->
            <div class="task-column">
                <div class="column-header">
                    <h2 class="column-title">To Do</h2>
                    <span class="column-count">{{ $tasksByStatus['todo']->count() }}</span>
                </div>
                
                @forelse($tasksByStatus['todo'] as $task)
                    <div class="task-card todo" data-task-id="{{ $task->id }}" data-priority="{{ $task->priority }}">
                        <h3 class="task-title">{{ $task->title }}</h3>
                        <p class="task-description">{{ $task->description ?? 'No description provided' }}</p>
                        <div class="task-meta">
                            @if($task->due_date)
                                <span class="task-deadline"><i class="fas fa-calendar-alt"></i> Due: {{ $task->due_date->format('M j, Y') }}</span>
                            @else
                                <span class="task-deadline"><i class="fas fa-calendar-alt"></i> No due date</span>
                            @endif
                            <span>Priority: <strong class="priority-{{ $task->priority }}">{{ ucfirst($task->priority) }}</strong></span>
                        </div>
                        <div class="task-meta">
                            @if($task->project_id)
                                {{-- For project tasks, show assignment info --}}
                                <span class="task-project"><i class="fas fa-user-check"></i> Assigned to: {{ $task->assigned_to ?: 'Unassigned' }}</span>
                            @elseif($task->task_type === 'group')
                                {{-- For regular group tasks, show group info --}}
                                <span class="task-project"><i class="fas fa-users"></i> Group Task ({{ is_array($task->group_members) ? count($task->group_members) : 0 }} members)</span>
                            @else
                                {{-- For solo tasks, show solo info --}}
                                <span class="task-project"><i class="fas fa-user"></i> Solo Task</span>
                            @endif
                        </div>
                        <div class="task-meta">
                            <span class="task-creator"><i class="fas fa-user-plus"></i> Created by: <strong>{{ $task->user->name ?? 'Unknown' }}</strong></span>
                        </div>
                        <div class="task-actions">
                            @if($task->canBeEditedBy(auth()->user()))
                                <a href="{{ route('tasks.edit', $task->id) }}" class="action-btn edit-btn"><i class="fas fa-edit"></i> EDIT</a>
                            @endif
                            <a href="{{ route('tasks.show', $task->id) }}" class="action-btn view-btn"><i class="fas fa-eye"></i> VIEW</a>
                        </div>
                    </div>
                @empty
                    <div class="empty-column">
                        <i class="fas fa-tasks"></i>
                        <p>No tasks to do</p>
                        <small>Create a new task to get started!</small>
                    </div>
                @endforelse
            </div>
            
            <!-- In Progress Tasks -->
            <div class="task-column">
                <div class="column-header">
                    <h2 class="column-title">In Progress</h2>
                    <span class="column-count">{{ $tasksByStatus['in-progress']->count() }}</span>
                </div>
                
                @forelse($tasksByStatus['in-progress'] as $task)
                    <div class="task-card in-progress" data-task-id="{{ $task->id }}" data-priority="{{ $task->priority }}">
                        <h3 class="task-title">{{ $task->title }}</h3>
                        <p class="task-description">{{ $task->description ?? 'No description provided' }}</p>
                        <div class="task-meta">
                            @if($task->due_date)
                                <span class="task-deadline"><i class="fas fa-calendar-alt"></i> Due: {{ $task->due_date->format('M j, Y') }}</span>
                            @else
                                <span class="task-deadline"><i class="fas fa-calendar-alt"></i> No due date</span>
                            @endif
                            <span>Priority: <strong class="priority-{{ $task->priority }}">{{ ucfirst($task->priority) }}</strong></span>
                        </div>
                        <div class="task-meta">
                            @if($task->project_id)
                                {{-- For project tasks, show assignment info --}}
                                <span class="task-project"><i class="fas fa-user-check"></i> Assigned to: {{ $task->assigned_to ?: 'Unassigned' }}</span>
                            @elseif($task->task_type === 'group')
                                {{-- For regular group tasks, show group info --}}
                                <span class="task-project"><i class="fas fa-users"></i> Group Task ({{ is_array($task->group_members) ? count($task->group_members) : 0 }} members)</span>
                            @else
                                {{-- For solo tasks, show solo info --}}
                                <span class="task-project"><i class="fas fa-user"></i> Solo Task</span>
                            @endif
                        </div>
                        <div class="task-meta">
                            <span class="task-creator"><i class="fas fa-user-plus"></i> Created by: <strong>{{ $task->user->name ?? 'Unknown' }}</strong></span>
                        </div>
                        <div class="task-actions">
                            @if($task->canBeEditedBy(auth()->user()))
                                <a href="{{ route('tasks.edit', $task->id) }}" class="action-btn edit-btn"><i class="fas fa-edit"></i> EDIT</a>
                            @endif
                            <a href="{{ route('tasks.show', $task->id) }}" class="action-btn view-btn"><i class="fas fa-eye"></i> VIEW</a>
                        </div>
                    </div>
                @empty
                    <div class="empty-column">
                        <i class="fas fa-hourglass-half"></i>
                        <p>No tasks in progress</p>
                        <small>Start working on a task!</small>
                    </div>
                @endforelse
            </div>
            
            <!-- Completed Tasks -->
            <div class="task-column">
                <div class="column-header">
                    <h2 class="column-title">Completed</h2>
                    <span class="column-count">{{ $tasksByStatus['completed']->count() }}</span>
                </div>
                
                @forelse($tasksByStatus['completed'] as $task)
                    <div class="task-card completed" data-task-id="{{ $task->id }}" data-priority="{{ $task->priority }}">
                        <h3 class="task-title">{{ $task->title }}</h3>
                        <p class="task-description">{{ $task->description ?? 'No description provided' }}</p>
                        <div class="task-meta">
                            <span class="task-deadline"><i class="fas fa-check-circle"></i> Completed: {{ $task->updated_at->format('M j, Y') }}</span>
                            <span>Priority: <strong class="priority-{{ $task->priority }}">{{ ucfirst($task->priority) }}</strong></span>
                        </div>
                        <div class="task-meta">
                            @if($task->project_id)
                                {{-- For project tasks, show assignment info --}}
                                <span class="task-project"><i class="fas fa-user-check"></i> Assigned to: {{ $task->assigned_to ?: 'Unassigned' }}</span>
                            @elseif($task->task_type === 'group')
                                {{-- For regular group tasks, show group info --}}
                                <span class="task-project"><i class="fas fa-users"></i> Group Task ({{ is_array($task->group_members) ? count($task->group_members) : 0 }} members)</span>
                            @else
                                {{-- For solo tasks, show solo info --}}
                                <span class="task-project"><i class="fas fa-user"></i> Solo Task</span>
                            @endif
                        </div>
                        <div class="task-meta">
                            <span class="task-creator"><i class="fas fa-user-plus"></i> Created by: <strong>{{ $task->user->name ?? 'Unknown' }}</strong></span>
                        </div>
                        <div class="task-actions">
                            <a href="{{ route('tasks.show', $task->id) }}" class="action-btn view-btn"><i class="fas fa-eye"></i> VIEW</a>
                        </div>
                    </div>
                @empty
                    <div class="empty-column">
                        <i class="fas fa-trophy"></i>
                        <p>No completed tasks</p>
                        <small>Complete some tasks to see them here!</small>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        let selectedPriority = 'all';

        // Load tasks on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded, initializing task filters');
            
            // Attach event handlers for priority filter buttons
            document.getElementById('tabAll').onclick = function() {
                selectedPriority = 'all';
                renderKanban();
            };
            
            document.getElementById('tabHigh').onclick = function() {
                selectedPriority = 'high';
                renderKanban();
            };
            
            document.getElementById('tabMedium').onclick = function() {
                selectedPriority = 'medium';
                renderKanban();
            };
            
            document.getElementById('tabLow').onclick = function() {
                selectedPriority = 'low';
                renderKanban();
            };
            
            updateFilterButtons();
            updateColumnCounts();
            
            // Initialize search functionality
            const searchInput = document.getElementById('taskSearch');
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
                    
                    filterTasks(searchTerm);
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
                        
                        filterTasks(searchTerm);
                    }, 10);
                });
                
                // Clear search on ESC key
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        this.value = '';
                        if (searchClear) {
                            searchClear.classList.remove('show');
                        }
                        filterTasks('');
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
                        filterTasks('');
                    }
                });
            }

            // Check for success message from task creation
            const successMessage = sessionStorage.getItem('taskCreated');
            if (successMessage) {
                showNotification(successMessage, 'success');
                sessionStorage.removeItem('taskCreated');
            }
        });

        // Task management functions
        async function updateTaskStatus(taskId, newStatus) {
            try {
                const response = await fetch(`/api/tasks/${taskId}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                });

                const data = await response.json();

                if (response.ok) {
                    showNotification('Task status updated successfully!', 'success');
                    // Reload the page to reflect changes
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showNotification('Error updating task status', 'error');
                }
            } catch (error) {
                console.error('Error updating task:', error);
                showNotification('Error updating task status', 'error');
            }
        }

        // Notification system
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
                ${message}
            `;
            
            document.body.appendChild(notification);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Search functionality
        function filterTasks(searchTerm) {
            console.log('=== FILTERING TASKS ===');
            console.log('Selected priority:', selectedPriority);
            console.log('Search term:', searchTerm);
            
            const taskCards = document.querySelectorAll('.task-card');
            let visibleCount = 0;
            
            taskCards.forEach(card => {
                const taskTitle = card.querySelector('.task-title')?.textContent.toLowerCase() || '';
                const taskDescription = card.querySelector('.task-description')?.textContent.toLowerCase() || '';
                const cardPriority = card.getAttribute('data-priority');
                
                // Enhanced search - check title and description
                const matchesSearch = searchTerm === '' || 
                                    taskTitle.includes(searchTerm) || 
                                    taskDescription.includes(searchTerm);
                
                // Check if task matches priority filter
                const matchesPriority = selectedPriority === 'all' || 
                                      selectedPriority === 'createdBy' || 
                                      cardPriority === selectedPriority;
                
                // Show card only if it matches both search and priority filter
                if (matchesSearch && matchesPriority) {
                    card.style.display = 'block';
                    card.style.visibility = 'visible';
                    card.style.opacity = '1';
                    card.style.transform = 'none';
                    
                    // Highlight search terms in title if searching
                    if (searchTerm && taskTitle.includes(searchTerm)) {
                        const titleElement = card.querySelector('.task-title');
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
                        const titleElement = card.querySelector('.task-title');
                        if (titleElement) {
                            const textContent = titleElement.textContent;
                            titleElement.innerHTML = textContent;
                        }
                    }
                    
                    // Highlight creator information when "Created By" filter is active
                    const creatorSpan = card.querySelector('.task-creator');
                    if (creatorSpan) {
                        if (selectedPriority === 'createdBy') {
                            creatorSpan.style.backgroundColor = '#FFEAD2';
                            creatorSpan.style.padding = '4px 8px';
                            creatorSpan.style.borderRadius = '4px';
                            creatorSpan.style.fontWeight = 'bold';
                        } else {
                            creatorSpan.style.backgroundColor = 'rgba(172, 177, 214, 0.1)';
                            creatorSpan.style.padding = '4px 8px';
                            creatorSpan.style.borderRadius = '12px';
                            creatorSpan.style.fontWeight = '600';
                        }
                    }
                    
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                    card.style.visibility = 'hidden';
                    card.style.opacity = '0';
                }
            });
            
            console.log('Visible tasks after filtering:', visibleCount);
            
            // Show/hide "No results found" message
            showNoResultsMessage(visibleCount === 0 && searchTerm.length > 0, searchTerm);
            
            // Update counts after filtering
            updateTaskCounts();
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
                    <p style="font-size: 18px; font-weight: 600; margin-bottom: 8px; color: var(--text);">No tasks found</p>
                    <small style="font-size: 14px; color: var(--text-light); opacity: 0.8;">
                        No tasks match "${searchTerm}". Try a different search term.
                    </small>
                `;
                noResultsDiv.style.display = 'block';
            } else {
                if (noResultsDiv) {
                    noResultsDiv.style.display = 'none';
                }
            }
        }

        // Update task counts after filtering
        function updateTaskCounts() {
            // Count only visible tasks
            const visibleCards = document.querySelectorAll('.task-card[style*="display: block"], .task-card:not([style*="display: none"])');
            const allVisible = visibleCards.length;
            
            let highVisible = 0, mediumVisible = 0, lowVisible = 0;
            
            visibleCards.forEach(card => {
                const priority = card.getAttribute('data-priority');
                if (priority === 'high') highVisible++;
                else if (priority === 'medium') mediumVisible++;
                else if (priority === 'low') lowVisible++;
            });
            
            // Update count displays
            document.getElementById('countAll').textContent = `(${allVisible})`;
            document.getElementById('countHigh').textContent = `(${highVisible})`;
            document.getElementById('countMedium').textContent = `(${mediumVisible})`;
            document.getElementById('countLow').textContent = `(${lowVisible})`;
        }

        // Update filter button states and counts
        function updateFilterButtons() {
            // Count tasks by priority using data attributes from cards
            const allCards = document.querySelectorAll('.task-card');
            const allCount = allCards.length;
            const highCount = document.querySelectorAll('.task-card[data-priority="high"]').length;
            const mediumCount = document.querySelectorAll('.task-card[data-priority="medium"]').length;
            const lowCount = document.querySelectorAll('.task-card[data-priority="low"]').length;
            
            // Update count displays
            const countAllElement = document.getElementById('countAll');
            const countHighElement = document.getElementById('countHigh');
            const countMediumElement = document.getElementById('countMedium');
            const countLowElement = document.getElementById('countLow');
            
            if (countAllElement) countAllElement.textContent = `(${allCount})`;
            if (countHighElement) countHighElement.textContent = `(${highCount})`;
            if (countMediumElement) countMediumElement.textContent = `(${mediumCount})`;
            if (countLowElement) countLowElement.textContent = `(${lowCount})`;
            
            // Remove active class from all filter buttons
            const buttons = document.querySelectorAll('.priority-filter-button');
            buttons.forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Add active class to current filter button
            let activeButtonId = 'tabAll';
            if (selectedPriority !== 'all') {
                activeButtonId = 'tab' + selectedPriority.charAt(0).toUpperCase() + selectedPriority.slice(1);
            }
            
            const activeBtn = document.getElementById(activeButtonId);
            if (activeBtn) {
                activeBtn.classList.add('active');
            }
        }

        function renderKanban() {
            console.log('=== FILTERING TASKS ===');
            console.log('Selected priority filter:', selectedPriority);
            
            // Get current search term
            const searchInput = document.getElementById('taskSearch');
            const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
            
            // Use the search filter function which handles both search and priority
            filterTasks(searchTerm);
            
            // Update filter button states
            updateFilterButtons();
        }
        
        function updateColumnCounts() {
            const columns = document.querySelectorAll('.task-column');
            columns.forEach(column => {
                const visibleCards = column.querySelectorAll('.task-card:not([style*="display: none"])');
                const countSpan = column.querySelector('.column-count');
                if (countSpan) {
                    countSpan.textContent = visibleCards.length;
                }
            });
        }

        // Auto-hide flash messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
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
        });



        // Initial render
        renderKanban();
    </script>
</div> <!-- Close container -->
@endsection
