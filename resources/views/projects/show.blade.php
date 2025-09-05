<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $project->name }} - Project Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            line-height: 1.6;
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
            background: var(--white);
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .back-btn {
            background: var(--secondary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .back-btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }
        
        .edit-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.3);
        }
        
        .edit-btn:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.4);
        }
        
        .status-btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        
        .status-btn.start {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.3);
        }
        
        .status-btn.start:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.4);
        }
        
        .status-btn.complete {
            background: linear-gradient(135deg, var(--success) 0%, var(--success) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }
        
        .status-btn.complete:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
            filter: brightness(1.1);
        }
        
        .status-btn.pause {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.3);
        }
        
        .status-btn.pause:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.4);
        }
        
        .status-btn.pause.paused {
            background: linear-gradient(135deg, var(--text-light) 0%, var(--text) 100%);
        }
        
        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(20px);
            }
        }
        
        .project-details {
            background: var(--white);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .project-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text);
        }
        
        .project-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .meta-item {
            background: var(--light);
            padding: 15px;
            border-radius: 8px;
        }
        
        .meta-label {
            font-weight: 600;
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .meta-value {
            font-size: 16px;
            font-weight: 500;
        }
        
        .priority-high { color: var(--danger); }
        .priority-medium { color: var(--warning); }
        .priority-low { color: var(--success); }
        
        .status-todo { color: var(--warning); }
        .status-in-progress { color: var(--primary); }
        .status-completed { color: var(--success); }
        
        .project-description {
            background: var(--light);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .project-files {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(130, 148, 196, 0.1);
        }
        
        .files-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }
        
        .file-item {
            display: flex;
            align-items: center;
            padding: 18px;
            background: #f8f9ff;
            border-radius: 10px;
            transition: all 0.3s ease;
            border: 1px solid rgba(130, 148, 196, 0.15);
            position: relative;
            overflow: hidden;
        }
        
        .file-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.15);
            border-color: var(--primary);
            background: #f0f2ff;
        }
        
        .file-icon {
            font-size: 28px;
            color: var(--primary);
            margin-right: 16px;
            min-width: 44px;
            text-align: center;
            background: rgba(130, 148, 196, 0.1);
            padding: 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .file-item:hover .file-icon {
            background: var(--primary);
            color: white;
            transform: scale(1.1);
        }
        
        .file-info {
            flex: 1;
            min-width: 0;
        }
        
        .file-name {
            font-weight: 600;
            color: var(--text);
            text-decoration: none;
            display: block;
            margin-bottom: 6px;
            transition: color 0.3s ease;
            font-size: 14px;
            line-height: 1.4;
            word-break: break-word;
        }
        
        .file-name:hover {
            color: var(--primary);
        }
        
        .file-meta {
            display: flex;
            gap: 16px;
            font-size: 12px;
            color: var(--text-light);
            align-items: center;
        }
        
        .file-meta span {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        
        .file-size {
            font-weight: 500;
            color: #666;
        }
        
        .file-date {
            color: #888;
        }
        
        .file-actions {
            margin-left: 16px;
            display: flex;
            align-items: center;
        }
        
        .btn-download {
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 8px;
            padding: 10px 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            min-width: 40px;
            height: 40px;
            box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
        }
        
        .btn-download:hover {
            background: var(--secondary);
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.4);
            color: white;
        }
        
        .btn-download i {
            font-size: 16px;
        }
        
        /* View Button Styles */
        .btn-view {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            min-width: 40px;
            height: 40px;
            box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
            margin-right: 8px;
        }
        
        .btn-view:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .btn-view:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
        }
        
        .btn-view i {
            font-size: 16px;
        }
        
        /* Small view button for compact layouts */
        .btn-view-sm {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 1px 6px rgba(130, 148, 196, 0.25);
        }
        
        .btn-view-sm:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-1px);
            box-shadow: 0 3px 12px rgba(130, 148, 196, 0.35);
            color: white;
            text-decoration: none;
        }
        
        .btn-view-sm i {
            font-size: 14px;
        }
        
        /* Icon-only view button */
        .btn-view-icon {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 8px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
        }
        
        .btn-view-icon:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .btn-view-icon i {
            font-size: 14px;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 2px solid rgba(130, 148, 196, 0.1);
        }
        
        .section-title i {
            color: var(--primary);
            font-size: 18px;
        }
        
        .description-content p {
            margin: 0;
            line-height: 1.6;
            color: var(--text);
        }
        
        .no-description {
            color: var(--text-light);
            font-style: italic;
        }
        
        /* Responsive design for files */
        @media (max-width: 768px) {
            .files-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .file-item {
                padding: 14px;
            }
            
            .file-icon {
                font-size: 24px;
                min-width: 40px;
                padding: 6px;
                margin-right: 12px;
            }
            
            .file-name {
                font-size: 13px;
            }
            
            .file-meta {
                gap: 12px;
                font-size: 11px;
            }
            
            .file-actions {
                margin-left: 12px;
            }
            
            .btn-download {
                min-width: 36px;
                height: 36px;
                padding: 8px 10px;
            }
            
            .btn-download i {
                font-size: 14px;
            }
        }
        
        @media (max-width: 480px) {
            .project-files {
                padding: 18px;
            }
            
            .files-grid {
                gap: 10px;
            }
            
            .file-item {
                padding: 12px;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            
            .file-icon {
                margin-right: 0;
                align-self: flex-start;
            }
            
            .file-info {
                width: 100%;
            }
            
            .file-actions {
                margin-left: 0;
                align-self: flex-end;
            }
            
            .file-meta {
                flex-direction: column;
                gap: 4px;
            }
        }
        
        .tasks-section {
            background: var(--white);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .task-item {
            background: var(--light);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-left: 4px solid var(--primary);
        }
        
        .task-item:last-child {
            margin-bottom: 0;
        }
        
        .task-content {
            flex: 1;
        }
        
        .task-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }
        
        .task-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .task-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.3s;
        }
        
        .task-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        
        .start-btn {
            background: var(--success);
        }
        
        .start-btn:hover {
            filter: brightness(1.1);
        }
        
        .pause-btn {
            background: var(--warning);
        }
        
        .pause-btn:hover {
            filter: brightness(1.1);
        }
        
        .complete-btn {
            background: var(--primary);
        }
        
        .complete-btn:hover {
            background: var(--secondary);
        }
        
        .task-name {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 16px;
            color: var(--text);
        }
        
        .task-description {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .task-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 13px;
        }
        
        .task-meta span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--text-light);
        }
        
        .task-meta i {
            width: 12px;
        }
        
        .task-due-date {
            color: var(--warning);
        }
        
        .task-assignee {
            color: var(--primary);
        }
        
        .priority-low {
            color: var(--success);
        }
        
        .priority-medium {
            color: var(--warning);
        }
        
        .priority-high {
            color: var(--danger);
        }
        
        .task-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            align-self: flex-start;
        }
        
        .status-todo {
            background: rgba(255, 193, 7, 0.2);
            color: var(--warning);
        }
        
        .status-in-progress {
            background: rgba(130, 148, 196, 0.2);
            color: var(--primary);
        }
        
        .status-completed {
            background: rgba(76, 175, 80, 0.2);
            color: var(--success);
        }
        
        .no-tasks {
            text-align: center;
            color: var(--text-light);
            padding: 40px 20px;
        }
        
        .no-tasks .btn {
            margin-top: 15px;
            background: var(--primary);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .no-tasks .btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }
        
        /* My Tasks Section Styles */
        .my-tasks-section {
            background: var(--white);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            border-left: 4px solid var(--success);
        }
        
        .my-task-item {
            background: linear-gradient(135deg, #f8fffe 0%, #f0fff4 100%);
            border-left: 4px solid var(--success);
        }
        
        .my-subtasks {
            margin-top: 15px;
            padding: 15px;
            background: rgba(76, 175, 80, 0.05);
            border-radius: 8px;
            border-left: 3px solid var(--success);
        }
        
        .subtask-section-title {
            color: var(--success);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .subtask-section-title::before {
            content: "🎯";
            font-size: 12px;
        }
        
        /* Project Members Styles */
        .project-members {
            background: var(--white);
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .members-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .member-item {
            background: var(--light);
            border-radius: 10px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary);
        }
        
        .member-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .member-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
            flex-shrink: 0;
        }
        
        .member-info {
            flex: 1;
            min-width: 0;
        }
        
        .member-name {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 4px;
            font-size: 16px;
        }
        
        .member-email {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 6px;
            word-break: break-word;
        }
        
        .member-role {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
        }
        
        .member-role.lead {
            background: var(--warning);
        }
        
        .member-role.admin {
            background: var(--danger);
        }

        .member-role-display {
            margin-top: 8px;
        }

        .role-badge {
            background: var(--primary);
            color: white;
            border: none;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            min-width: 80px;
            text-align: center;
        }

        .member-item {
            position: relative;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .members-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .member-item {
                padding: 15px;
            }
            
            .member-avatar {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .task-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .task-meta {
                flex-direction: column;
                gap: 8px;
            }
            
            .task-status {
                align-self: flex-end;
            }
            
            .project-meta {
                grid-template-columns: 1fr;
            }
        }
        
        .task-statistics {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(130, 148, 196, 0.1);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--light) 0%, #f8f9ff 100%);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.15);
        }
        
        .stat-card.completed {
            border-left-color: var(--success);
        }
        
        .stat-card.pending {
            border-left-color: var(--warning);
        }
        
        .stat-card.in-progress {
            border-left-color: var(--primary);
        }
        
        .stat-card.overdue {
            border-left-color: var(--danger);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card.completed .stat-number {
            background: linear-gradient(135deg, var(--success) 0%, #27ae60 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card.pending .stat-number {
            background: linear-gradient(135deg, var(--warning) 0%, #e67e22 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-card.overdue .stat-number {
            background: linear-gradient(135deg, var(--danger) 0%, #e74c3c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-icon {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 20px;
            color: var(--primary);
            opacity: 0.3;
        }
        
        .stat-card.completed .stat-icon {
            color: var(--success);
        }
        
        .stat-card.pending .stat-icon {
            color: var(--warning);
        }
        
        .stat-card.overdue .stat-icon {
            color: var(--danger);
        }
        
        .stats-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(130, 148, 196, 0.1);
        }
        
        .stats-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .stats-title i {
            color: var(--primary);
            font-size: 16px;
        }
        
        .completion-percentage {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
        }
        
        /* Tab Interface Styles */
        .project-tabs {
            background: var(--white);
            border-radius: 12px;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(130, 148, 196, 0.1);
            overflow: hidden;
        }
        
        .tab-navigation {
            display: flex;
            background: var(--light);
            border-bottom: 1px solid rgba(130, 148, 196, 0.1);
        }
        
        .tab-button {
            background: none;
            border: none;
            padding: 15px 25px;
            cursor: pointer;
            font-weight: 600;
            color: var(--text-light);
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        
        .tab-button:hover {
            background: rgba(130, 148, 196, 0.1);
            color: var(--primary);
        }
        
        .tab-button.active {
            background: var(--white);
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        
        .tab-content {
            padding: 25px;
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .info-card {
            background: var(--light);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid var(--primary);
        }
        
        .info-card.stats {
            border-left-color: var(--success);
        }
        
        .info-card.timeline {
            border-left-color: var(--warning);
        }
        
        .info-card.activity {
            border-left-color: var(--danger);
        }
        
        .info-title {
            font-weight: 700;
            color: var(--text);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .info-description {
            font-size: 13px;
            color: var(--text-light);
        }
        
        .activity-list {
            list-style: none;
            padding: 0;
        }
        
        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid rgba(130, 148, 196, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
        }
        
        .activity-text {
            font-size: 14px;
            color: var(--text);
        }
        
        .activity-time {
            font-size: 12px;
            color: var(--text-light);
            margin-left: auto;
        }
        
        /* Activity Log Styles */
        .activity-log-container {
            border-radius: 8px;
        }
        
        .activity-log-item {
            transition: all 0.3s ease;
        }
        
        .activity-log-item:hover {
            background: rgba(130, 148, 196, 0.05);
            transform: translateX(5px);
        }
        
        .activity-log-item:last-child {
            border-bottom: none !important;
        }
        
        .activity-log-item .activity-icon {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        
        /* Custom scrollbar for activity log */
        .activity-log-container::-webkit-scrollbar {
            width: 6px;
        }
        
        .activity-log-container::-webkit-scrollbar-track {
            background: var(--light);
            border-radius: 3px;
        }
        
        .activity-log-container::-webkit-scrollbar-thumb {
            background: var(--secondary);
            border-radius: 3px;
        }
        
        .activity-log-container::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="{{ route('projects') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Projects
            </a>
            <div class="header-actions">
                @if($project->status === 'todo' || $project->status === 'planning')
                    @if(($project->type === 'solo') || (isset($currentUserRole) && $currentUserRole === 'Team Leader'))
                    <form action="{{ route('projects.updateStatus', $project->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="in-progress">
                        <button type="submit" class="status-btn start">
                            <i class="fas fa-play"></i> Start Project
                        </button>
                    </form>
                    @else
                    <div class="status-btn start" style="background: #6c757d; cursor: not-allowed; opacity: 0.6;" title="Only Team Leaders can start projects">
                        <i class="fas fa-lock"></i> Start Restricted
                    </div>
                    @endif
                @endif
                
                @if($project->status === 'in-progress')
                    @if(($project->type === 'solo') || (isset($currentUserRole) && $currentUserRole === 'Team Leader'))
                    <!-- Pause/Resume Timer Button -->
                    <button id="pause-resume-btn" class="status-btn pause" onclick="toggleTimer()">
                        @if($project->is_paused)
                            <i class="fas fa-play"></i> Resume Timer
                        @else
                            <i class="fas fa-pause"></i> Pause Timer
                        @endif
                    </button>
                    @else
                    <div class="status-btn pause" style="background: #6c757d; cursor: not-allowed; opacity: 0.6;" title="Only Team Leaders can control project timer">
                        <i class="fas fa-lock"></i> Timer Restricted
                    </div>
                    @endif
                @endif
                
                @if($project->status === 'in-progress' || $project->status === 'todo' || $project->status === 'planning')
                    @if(($project->type === 'solo') || (isset($currentUserRole) && $currentUserRole === 'Team Leader'))
                    <form action="{{ route('projects.updateStatus', $project->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="status-btn complete">
                            <i class="fas fa-check"></i> Mark Completed
                        </button>
                    </form>
                    @else
                    <div class="status-btn complete" style="background: #6c757d; cursor: not-allowed; opacity: 0.6;" title="Only Team Leaders can mark projects as completed">
                        <i class="fas fa-lock"></i> Complete Restricted
                    </div>
                    @endif
                @endif
                
                @if(($project->type === 'solo') || (isset($currentUserRole) && $currentUserRole === 'Team Leader'))
                <a href="{{ route('projects.edit', $project) }}" class="edit-btn">
                    <i class="fas fa-edit"></i> Edit Project
                </a>
                @elseif($project->type === 'group' && isset($currentUserRole) && $currentUserRole !== 'Team Leader')
                <div class="edit-btn" style="background: #6c757d; cursor: not-allowed; opacity: 0.6;" title="Only Team Leaders can edit projects">
                    <i class="fas fa-lock"></i> Edit Restricted
                </div>
                @endif
            </div>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success" style="background: linear-gradient(135deg, var(--success) 0%, #27ae60 100%); color: white; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3); transition: all 0.3s ease; animation: slideInDown 0.3s ease;">
                <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                {{ session('success') }}
            </div>
        @endif
        
        <div class="project-details">
            <h1 class="project-title">{{ $project->name }}</h1>
            
            <div class="project-meta">
                <div class="meta-item">
                    <div class="meta-label">Status</div>
                    <div class="meta-value status-{{ $project->status }}">
                        <i class="fas fa-circle"></i> {{ ucfirst(str_replace('-', ' ', $project->status)) }}
                    </div>
                </div>
                
                <div class="meta-item">
                    <div class="meta-label">Priority</div>
                    <div class="meta-value priority-{{ $project->priority }}">
                        <i class="fas fa-flag"></i> {{ ucfirst($project->priority) }}
                    </div>
                </div>
                
                <div class="meta-item">
                    <div class="meta-label">Type</div>
                    <div class="meta-value">
                        <i class="fas fa-{{ $project->type === 'solo' ? 'user' : 'users' }}"></i> {{ ucfirst($project->type) }}
                    </div>
                </div>
                
                @if($project->type === 'group' && $currentUserRole)
                <div class="meta-item">
                    <div class="meta-label">My Role</div>
                    <div class="meta-value">
                        <i class="fas fa-user-tag"></i> {{ $currentUserRole }}
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Project Description Section -->
            <div class="project-description">
                <h3 class="section-title">
                    <i class="fas fa-align-left"></i> Description
                </h3>
                
                <div class="description-content">
                    @if($project->description)
                        <p>{{ $project->description }}</p>
                    @else
                        <p class="no-description">No description available.</p>
                    @endif
                </div>
            </div>
            
            @php
                $totalTasks = $project->tasks->count();
                $completedTasks = $project->tasks->where('status', 'completed')->count();
                $inProgressTasks = $project->tasks->where('status', 'in-progress')->count();
                $todoTasks = $project->tasks->where('status', 'todo')->count();
                $progress = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
            @endphp
            
            <!-- Project Information Tabs -->
            <div class="project-tabs">
                <div class="tab-navigation">
                    <button class="tab-button active" onclick="switchTab(event, 'overview')">
                        <i class="fas fa-chart-pie"></i> Overview
                    </button>
                    <button class="tab-button" onclick="switchTab(event, 'timeline')">
                        <i class="fas fa-clock"></i> Timeline
                    </button>
                    <button class="tab-button" onclick="switchTab(event, 'activity')">
                        <i class="fas fa-history"></i> Activity
                    </button>
                    <button class="tab-button" onclick="switchTab(event, 'activity-log')">
                        <i class="fas fa-list-alt"></i> Activity Log
                    </button>
                </div>
                
                <!-- Overview Tab -->
                <div id="overview" class="tab-content active">
                    <div class="info-grid">
                        <div class="info-card">
                            <div class="info-title">
                                <i class="fas fa-tasks"></i> Total Tasks
                            </div>
                            <div class="info-value">{{ $totalTasks }}</div>
                            <div class="info-description">Tasks in this project</div>
                        </div>
                        
                        <div class="info-card stats">
                            <div class="info-title">
                                <i class="fas fa-check-circle"></i> Completed
                            </div>
                            <div class="info-value" style="color: var(--success);">{{ $completedTasks }}</div>
                            <div class="info-description">{{ $totalTasks > 0 ? number_format($progress, 1) : 0 }}% complete</div>
                        </div>
                        
                        <div class="info-card timeline">
                            <div class="info-title">
                                <i class="fas fa-calendar-check"></i> Time Spent
                            </div>
                            <div class="info-value" style="color: var(--warning);">{{ $project->formattedTimeSpent }}</div>
                            <div class="info-description">Total time tracked</div>
                        </div>
                        
                        <div class="info-card activity">
                            <div class="info-title">
                                <i class="fas fa-users"></i> Team Size
                            </div>
                            <div class="info-value" style="color: var(--danger);">{{ $project->type === 'group' ? $project->members->count() : 1 }}</div>
                            <div class="info-description">{{ $project->type === 'group' ? 'Team members' : 'Solo project' }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Timeline Tab -->
                <div id="timeline" class="tab-content">
                    <div class="info-grid">
                        <div class="info-card">
                            <div class="info-title">
                                <i class="fas fa-calendar-plus"></i> Project Created
                            </div>
                            <div class="info-value" style="font-size: 18px;">{{ $project->created_at->format('M j, Y') }}</div>
                            <div class="info-description">{{ $project->created_at->diffForHumans() }}</div>
                        </div>
                        
                        <div class="info-card timeline">
                            <div class="info-title">
                                <i class="fas fa-calendar-alt"></i> Start Date
                            </div>
                            <div class="info-value" style="font-size: 18px;">{{ $project->start_date ? $project->start_date->format('M j, Y') : 'Not set' }}</div>
                            <div class="info-description">Planned start</div>
                        </div>
                        
                        <div class="info-card activity">
                            <div class="info-title">
                                <i class="fas fa-flag-checkered"></i> Deadline
                            </div>
                            <div class="info-value" style="font-size: 18px;">
                                @if($project->end_date)
                                    {{ $project->end_date->format('M j, Y \a\t g:i A') }}
                                @else
                                    No deadline
                                @endif
                            </div>
                            <div class="info-description">
                                @if($project->end_date)
                                    {{ $project->end_date->diffForHumans() }}
                                @else
                                    Flexible timeline
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Activity Tab -->
                <div id="activity" class="tab-content">
                    <div class="info-card">
                        <div class="info-title">
                            <i class="fas fa-history"></i> Recent Activity
                        </div>
                        <ul class="activity-list">
                            <li class="activity-item">
                                <div class="activity-icon"></div>
                                <div class="activity-text">Project created</div>
                                <div class="activity-time">{{ $project->created_at->diffForHumans() }}</div>
                            </li>
                            @if($project->started_at)
                            <li class="activity-item">
                                <div class="activity-icon" style="background: var(--success);"></div>
                                <div class="activity-text">Project started</div>
                                <div class="activity-time">{{ $project->started_at->diffForHumans() }}</div>
                            </li>
                            @endif
                            @if($project->tasks->where('status', 'completed')->count() > 0)
                            <li class="activity-item">
                                <div class="activity-icon" style="background: var(--warning);"></div>
                                <div class="activity-text">{{ $completedTasks }} task(s) completed</div>
                                <div class="activity-time">Various times</div>
                            </li>
                            @endif
                            @if($project->type === 'group' && $project->members->count() > 0)
                            <li class="activity-item">
                                <div class="activity-icon" style="background: var(--danger);"></div>
                                <div class="activity-text">{{ $project->members->count() }} member(s) added</div>
                                <div class="activity-time">Team formation</div>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
                
                <!-- Activity Log Tab -->
                <div id="activity-log" class="tab-content">
                    <div class="info-card">
                        <div class="info-title">
                            <i class="fas fa-list-alt"></i> User Activity Log
                        </div>
                        <div class="activity-log-container" style="max-height: 400px; overflow-y: auto;">
                            @php
                                $userActivities = collect();
                                
                                // Add project creation activity (most important)
                                $projectCreator = $project->creator ?? $project->user ?? null;
                                if($projectCreator) {
                                    $userActivities->push([
                                        'action' => 'created_project',
                                        'user_name' => $projectCreator->name,
                                        'user_id' => $projectCreator->id,
                                        'description' => 'created this project',
                                        'timestamp' => $project->created_at,
                                        'icon' => 'plus',
                                        'color' => 'var(--primary)',
                                        'priority' => 1
                                    ]);
                                }
                                
                                // Add team leader edit activities
                                if($project->updated_at > $project->created_at) {
                                    // Check if the project was updated by a team leader
                                    $updater = null;
                                    $isTeamLeader = false;
                                    
                                    // Try to find who updated the project
                                    if($project->updated_by) {
                                        $updater = \App\Models\User::find($project->updated_by);
                                    } elseif($project->updater) {
                                        $updater = $project->updater;
                                    }
                                    
                                    // Check if updater is a team leader
                                    if($updater && $project->members) {
                                        $memberRole = $project->members->where('id', $updater->id)->first();
                                        if($memberRole && (
                                            $memberRole->role === 'team_leader' || 
                                            $memberRole->role === 'lead' || 
                                            $memberRole->role === 'admin' ||
                                            ($memberRole->pivot && (
                                                $memberRole->pivot->role === 'team_leader' || 
                                                $memberRole->pivot->role === 'lead' || 
                                                $memberRole->pivot->role === 'admin'
                                            ))
                                        )) {
                                            $isTeamLeader = true;
                                        }
                                    }
                                    
                                    if($updater && $isTeamLeader) {
                                        $userActivities->push([
                                            'action' => 'team_leader_edit',
                                            'user_name' => $updater->name,
                                            'user_id' => $updater->id,
                                            'description' => 'updated this project',
                                            'timestamp' => $project->updated_at,
                                            'icon' => 'edit',
                                            'color' => 'var(--warning)',
                                            'extra' => 'Team Leader Edit',
                                            'priority' => 2
                                        ]);
                                    }
                                }
                                
                                // Add task completion activities (only completed tasks)
                                foreach($project->tasks->where('status', 'completed') as $task) {
                                    $completedByUser = null;
                                    $completedByName = null;
                                    
                                    // Try to get the user who completed the task
                                    if($task->completed_by) {
                                        $completedByUser = \App\Models\User::find($task->completed_by);
                                        $completedByName = $completedByUser ? $completedByUser->name : null;
                                    } elseif($task->assigned_to) {
                                        // If assigned_to contains a user name or identifier
                                        $assignedUser = null;
                                        if($project->members) {
                                            // Try to find the assigned user in project members
                                            $assignedUser = $project->members->filter(function($member) use ($task) {
                                                return $member->name === $task->assigned_to || 
                                                       $member->email === $task->assigned_to ||
                                                       strpos($task->assigned_to, $member->name) !== false;
                                            })->first();
                                        }
                                        $completedByName = $assignedUser ? $assignedUser->name : $task->assigned_to;
                                    }
                                    
                                    if($completedByName) {
                                        $userActivities->push([
                                            'action' => 'completed_task',
                                            'user_name' => $completedByName,
                                            'user_id' => $completedByUser ? $completedByUser->id : null,
                                            'description' => 'completed task "' . $task->title . '"',
                                            'timestamp' => $task->completed_at ?? $task->updated_at,
                                            'icon' => 'check-circle',
                                            'color' => 'var(--success)',
                                            'extra' => 'Priority: ' . ucfirst($task->priority),
                                            'priority' => 3
                                        ]);
                                    }
                                }
                                
                                // Add major project milestone activities (if started)
                                if($project->started_at && $project->started_at > $project->created_at) {
                                    $starter = null;
                                    if($project->started_by) {
                                        $starter = \App\Models\User::find($project->started_by);
                                    } elseif($project->starter) {
                                        $starter = $project->starter;
                                    }
                                    
                                    if($starter) {
                                        $userActivities->push([
                                            'action' => 'started_project',
                                            'user_name' => $starter->name,
                                            'user_id' => $starter->id,
                                            'description' => 'started working on this project',
                                            'timestamp' => $project->started_at,
                                            'icon' => 'play',
                                            'color' => 'var(--success)',
                                            'priority' => 2
                                        ]);
                                    }
                                }
                                
                                // Sort activities by priority first, then by timestamp (newest first)
                                $userActivities = $userActivities->sortBy([
                                    ['priority', 'asc'],
                                    ['timestamp', 'desc']
                                ]);
                            @endphp
                            
                            @if($userActivities->count() > 0)
                                @foreach($userActivities as $activity)
                                <div class="activity-log-item" style="padding: 15px 0; border-bottom: 1px solid var(--light); display: flex; align-items: flex-start; gap: 15px;">
                                    <div class="activity-icon" style="width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; flex-shrink: 0; background: {{ $activity['color'] }}; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);">
                                        <i class="fas fa-{{ $activity['icon'] }}"></i>
                                    </div>
                                    <div style="flex: 1; min-width: 0;">
                                        <div style="font-weight: 600; color: var(--text); margin-bottom: 5px;">
                                            @if($activity['action'] === 'created_project')
                                                <span style="color: {{ $activity['color'] }}; font-weight: 700; font-size: 16px;">{{ $activity['user_name'] }}</span>
                                                <span style="font-size: 16px;"> {{ $activity['description'] }}</span>
                                                <span style="background: var(--primary); color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 8px;">FOUNDER</span>
                                            @elseif($activity['action'] === 'team_leader_edit')
                                                <span style="color: {{ $activity['color'] }}; font-weight: 700;">{{ $activity['user_name'] }}</span>
                                                <span> {{ $activity['description'] }}</span>
                                                <span style="background: var(--warning); color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 8px;">TEAM LEADER</span>
                                            @elseif($activity['action'] === 'completed_task')
                                                <span style="color: {{ $activity['color'] }}; font-weight: 700;">{{ $activity['user_name'] }}</span>
                                                <span> {{ $activity['description'] }}</span>
                                                <span style="background: var(--success); color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 8px;">COMPLETED</span>
                                            @elseif($activity['action'] === 'started_project')
                                                <span style="color: {{ $activity['color'] }}; font-weight: 700;">{{ $activity['user_name'] }}</span>
                                                <span> {{ $activity['description'] }}</span>
                                                <span style="background: var(--success); color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px; margin-left: 8px;">PROJECT START</span>
                                            @else
                                                <span style="color: {{ $activity['color'] }};">{{ $activity['user_name'] }}</span>
                                                {{ $activity['description'] }}
                                            @endif
                                        </div>
                                        
                                        @if(isset($activity['extra']) && $activity['extra'])
                                            <div style="color: var(--text-light); font-size: 13px; margin-bottom: 5px;">
                                                <i class="fas fa-info-circle" style="margin-right: 5px; color: {{ $activity['color'] }};"></i>
                                                {{ $activity['extra'] }}
                                            </div>
                                        @endif
                                        
                                        <div style="font-size: 12px; color: var(--text-light); display: flex; align-items: center; gap: 8px;">
                                            <i class="fas fa-clock"></i>
                                            {{ $activity['timestamp']->format('M j, Y \a\t g:i A') }}
                                            <span style="margin-left: 8px;">({{ $activity['timestamp']->diffForHumans() }})</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="no-activity" style="text-align: center; padding: 40px 20px; color: var(--text-light);">
                                    <i class="fas fa-history" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                                    <p style="margin: 0; font-size: 16px;">No key activities recorded yet.</p>
                                    <p style="margin: 5px 0 0 0; font-size: 14px;">Activities will appear here when the project is created, team leaders make edits, or team members complete tasks.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            @if($project->type === 'group' && $project->members && $project->members->count() > 0)
            <div class="project-members">
                <h3 class="section-title">
                    <i class="fas fa-users"></i> Team Members ({{ $project->members->count() }})
                </h3>
                <div class="members-grid">
                    @foreach($project->members as $member)
                    <div class="member-item" data-member-id="{{ $member->id }}">
                        <div class="member-avatar">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                        <div class="member-info">
                            <div class="member-name">{{ $member->name }}</div>
                            <div class="member-email">{{ $member->email }}</div>
                            <div class="member-role-display">
                                <span class="role-badge">{{ $member->role }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            
            @if($project->files && $project->files->count() > 0)
            <div class="project-files">
                <h3 class="section-title">
                    <i class="fas fa-paperclip"></i> Project Files ({{ $project->files->count() }})
                </h3>
                <div class="files-grid">
                    @foreach($project->files as $file)
                    <div class="file-item">
                        <div class="file-icon">
                            @if(str_contains($file->file_type, 'image'))
                                <i class="fas fa-image"></i>
                            @elseif(str_contains($file->file_type, 'pdf'))
                                <i class="fas fa-file-pdf"></i>
                            @elseif(str_contains($file->file_type, 'word') || str_contains($file->file_type, 'doc'))
                                <i class="fas fa-file-word"></i>
                            @elseif(str_contains($file->file_type, 'excel') || str_contains($file->file_type, 'sheet'))
                                <i class="fas fa-file-excel"></i>
                            @elseif(str_contains($file->file_type, 'zip') || str_contains($file->file_type, 'rar'))
                                <i class="fas fa-file-archive"></i>
                            @else
                                <i class="fas fa-file"></i>
                            @endif
                        </div>
                        <div class="file-info">
                            <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="file-name">
                                {{ $file->original_name }}
                            </a>
                            <div class="file-meta">
                                <span class="file-size">{{ $file->getFormattedFileSizeAttribute() }}</span>
                                <span class="file-date">{{ $file->created_at->format('M j, Y') }}</span>
                            </div>
                        </div>
                        <div class="file-actions">
                            <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="btn-download">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        
        @if($project->type === 'group' && $myTasks->count() > 0)
        <div class="my-tasks-section">
            <h2 class="section-title">
                <i class="fas fa-user-check"></i> My Tasks ({{ $myTasks->count() }})
            </h2>
            
            @foreach($myTasks as $task)
            <div class="task-item my-task-item" data-task-id="{{ $task->id }}">
                <div class="task-content">
                    <div class="task-name">{{ $task->title }}</div>
                    @if($task->description)
                    <div class="task-description">{{ $task->description }}</div>
                    @endif
                    <div class="task-meta">
                        @if($task->due_date)
                        <span class="task-due-date">
                            <i class="fas fa-calendar"></i> Due: {{ $task->due_date->format('M j, Y \a\t g:i A') }}
                        </span>
                        @endif
                        <span class="task-priority priority-{{ $task->priority }}">
                            <i class="fas fa-flag"></i> {{ ucfirst($task->priority) }} Priority
                        </span>
                        <span class="task-status status-{{ $task->status }}">
                            <i class="fas fa-info-circle"></i> {{ ucfirst(str_replace('-', ' ', $task->status)) }}
                        </span>
                    </div>
                    
                    <!-- Display subtasks assigned to me -->
                    @if($task->subtasks && count($task->subtasks) > 0)
                        @php
                            $mySubtasks = collect($task->subtasks)->filter(function($subtask) {
                                return isset($subtask['assigned_to']) && 
                                       ($subtask['assigned_to'] === auth()->user()->name || 
                                        $subtask['assigned_to'] === 'You (Task Registrar)' ||
                                        $subtask['assigned_to'] === auth()->user()->email);
                            });
                        @endphp
                        
                        @if($mySubtasks->count() > 0)
                        <div class="my-subtasks">
                            <h4 class="subtask-section-title">My Subtasks ({{ $mySubtasks->count() }})</h4>
                            @foreach($mySubtasks as $subtask)
                            <div class="subtask-item">
                                <div class="subtask-content">
                                    <div class="subtask-title">{{ $subtask['name'] ?? $subtask['title'] ?? 'Untitled Subtask' }}</div>
                                    @if(isset($subtask['due_date']) && $subtask['due_date'])
                                    <div class="subtask-description">
                                        <i class="fas fa-calendar"></i> Due: {{ \Carbon\Carbon::parse($subtask['due_date'])->format('M d, Y \a\t g:i A') }}
                                    </div>
                                    @endif
                                    @if(isset($subtask['status']) && $subtask['status'])
                                    <div class="subtask-description">
                                        <i class="fas fa-info-circle"></i> Status: 
                                        <span class="status-badge status-{{ $subtask['status'] }}">
                                            {{ ucfirst(str_replace('-', ' ', $subtask['status'])) }}
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    @endif
                </div>
                <div class="task-actions">
                    <a href="{{ route('tasks.show', $task->id) }}" class="btn-view">
                        <i class="fas fa-eye"></i> View
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        
        <div class="tasks-section">
            <h2 class="section-title">Project Tasks</h2>
            
            @if($project->tasks->count() > 0)
                @foreach($project->tasks as $task)
                <div class="task-item" data-task-id="{{ $task->id }}">
                    <div class="task-content">
                        <div class="task-name">{{ $task->title }}</div>
                        @if($task->description)
                        <div class="task-description">{{ $task->description }}</div>
                        @endif
                        <div class="task-meta">
                            @if($task->due_date)
                            <span class="task-due-date">
                                <i class="fas fa-calendar"></i> Due: {{ $task->due_date->format('M j, Y') }}
                            </span>
                            @endif
                            @if($task->assigned_to)
                            <span class="task-assignee">
                                <i class="fas fa-user"></i> {{ $task->assigned_to }}
                            </span>
                            @endif
                            <span class="task-priority priority-{{ $task->priority }}">
                                <i class="fas fa-flag"></i> {{ ucfirst($task->priority) }} Priority
                            </span>
                        </div>
                    </div>
                    <div class="task-actions">
                        <div class="task-status status-{{ $task->status }}">
                            {{ ucfirst(str_replace('-', ' ', $task->status)) }}
                        </div>
                        @if($task->status !== 'completed')
                        <div class="task-buttons">
                            @if($task->status === 'in-progress')
                            <button class="task-btn pause-btn" onclick="updateTaskStatus({{ $task->id }}, 'todo')">
                                <i class="fas fa-pause"></i> Pause
                            </button>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            @else
                <div class="no-tasks">
                    <i class="fas fa-tasks" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                    <p>No tasks have been added to this project yet.</p>
                </div>
            @endif
        </div>
        
        <!-- Comments Section -->
        <x-comments 
            commentable-type="App\Models\Project" 
            :commentable-id="$project->id"
            :comments="$project->threadedComments" />
        
        <!-- Bottom Navigation -->
        <div class="bottom-navigation" style="margin-top: 30px; text-align: center; padding: 20px; border-top: 1px solid #e0e0e0;">
            <a href="{{ route('projects') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Projects
            </a>
        </div>
    </div>

    <script>
        function updateTaskStatus(taskId, newStatus) {
            const taskItem = document.querySelector(`[data-task-id="${taskId}"]`);
            const statusElement = taskItem.querySelector('.task-status');
            const buttonsContainer = taskItem.querySelector('.task-buttons');
            
            // Show loading state
            const originalText = statusElement.textContent;
            statusElement.textContent = 'Updating...';
            statusElement.className = 'task-status';
            
            // Disable all buttons
            if (buttonsContainer) {
                buttonsContainer.querySelectorAll('.task-btn').forEach(btn => {
                    btn.disabled = true;
                });
            }
            
            fetch(`/api/tasks/${taskId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: newStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the status display
                    const statusText = newStatus.replace('-', ' ').replace(/\b\w/g, l => l.toUpperCase());
                    statusElement.textContent = statusText;
                    statusElement.className = `task-status status-${newStatus}`;
                    
                    // Update buttons based on new status
                    updateTaskButtons(taskItem, newStatus);
                    
                    // Refresh the progress bar
                    refreshProgressBar();
                    
                    // Show success message
                    showNotification('Task updated successfully!', 'success');
                } else {
                    throw new Error(data.message || 'Failed to update task');
                }
            })
            .catch(error => {
                console.error('Error updating task:', error);
                // Restore original state
                statusElement.textContent = originalText;
                statusElement.className = `task-status status-${taskItem.dataset.currentStatus}`;
                
                // Re-enable buttons
                if (buttonsContainer) {
                    buttonsContainer.querySelectorAll('.task-btn').forEach(btn => {
                        btn.disabled = false;
                    });
                }
                
                showNotification('Failed to update task. Please try again.', 'error');
            });
        }
        
        function updateTaskButtons(taskItem, newStatus) {
            const buttonsContainer = taskItem.querySelector('.task-buttons');
            
            if (newStatus === 'completed') {
                // Remove all buttons for completed tasks
                if (buttonsContainer) {
                    buttonsContainer.remove();
                }
                return;
            }
            
            if (!buttonsContainer) return;
            
            // Clear existing buttons
            buttonsContainer.innerHTML = '';
            
            // Add appropriate buttons based on status
            if (newStatus === 'todo') {
                buttonsContainer.innerHTML = ``;
            } else if (newStatus === 'in-progress') {
                buttonsContainer.innerHTML = `
                    <button class="task-btn pause-btn" onclick="updateTaskStatus(${taskItem.dataset.taskId}, 'todo')">
                        <i class="fas fa-pause"></i> Pause
                    </button>
                `;
            }
        }
        
        function refreshProgressBar() {
            const taskItems = document.querySelectorAll('.task-item');
            let totalTasks = taskItems.length;
            let completedTasks = 0;
            
            taskItems.forEach(item => {
                const status = item.querySelector('.task-status');
                if (status && status.classList.contains('status-completed')) {
                    completedTasks++;
                }
            });
            
            const progressFill = document.querySelector('.progress-fill');
            const progressText = document.querySelector('.progress-text');
            
            if (progressFill && progressText && totalTasks > 0) {
                const progress = (completedTasks / totalTasks) * 100;
                progressFill.style.width = progress + '%';
                progressText.textContent = `${completedTasks} of ${totalTasks} tasks completed (${progress.toFixed(1)}%)`;
            }
        }
        
        function showNotification(message, type) {
            // Create a simple notification
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 8px;
                color: white;
                font-weight: 500;
                z-index: 10000;
                background-color: ${type === 'success' ? '#4CAF50' : '#FF6B6B'};
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                opacity: 0;
                transform: translateX(100%);
                transition: all 0.3s ease;
            `;
            notification.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'}"></i> ${message}`;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.style.opacity = '1';
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        // Auto-hide success message
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.opacity = '0';
                    successAlert.style.transform = 'translateY(-20px)';
                    setTimeout(() => successAlert.remove(), 300);
                }, 4000);
            }
        });
        
        // Timer functionality for in-progress projects
        @if($project->status === 'in-progress')
        console.log('Timer initialized for project: {{ $project->name }}');
        console.log('Started at: {{ $project->started_at ? $project->started_at->toISOString() : "null" }}');
        console.log('Already spent: {{ $project->time_spent_seconds ?: 0 }} seconds');
        console.log('Is paused: {{ $project->is_paused ? "true" : "false" }}');
        
        let timerInterval;
        let isPaused = {{ $project->is_paused ? 'true' : 'false' }};
        
        function updateTimer() {
            if (isPaused) {
                // When paused, just display the accumulated time
                const totalSeconds = {{ $project->time_spent_seconds ?: 0 }};
                displayTime(totalSeconds);
                return;
            }
            
            @if($project->started_at)
            const startTime = new Date('{{ $project->started_at->toISOString() }}');
            const now = new Date();
            const alreadySpent = {{ $project->time_spent_seconds ?: 0 }};
            
            const currentSession = Math.floor((now - startTime) / 1000);
            const totalSeconds = alreadySpent + currentSession;
            
            console.log('Current session:', currentSession, 'Total seconds:', totalSeconds);
            displayTime(totalSeconds);
            @endif
        }
        
        function displayTime(totalSeconds) {
            const days = Math.floor(totalSeconds / (24 * 3600));
            const hours = Math.floor((totalSeconds % (24 * 3600)) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;
            
            let timeText = '';
            if (days > 0) {
                timeText += `${days} day${days !== 1 ? 's' : ''}, `;
            }
            if (hours > 0) {
                timeText += `${hours} hour${hours !== 1 ? 's' : ''}, `;
            }
            if (minutes > 0) {
                timeText += `${minutes} minute${minutes !== 1 ? 's' : ''}, `;
            }
            timeText += `${seconds} second${seconds !== 1 ? 's' : ''}`;
            
            const element = document.getElementById('time-spent-text');
            if (element) {
                element.textContent = timeText;
                console.log('Timer updated:', timeText);
            } else {
                console.error('Timer element not found!');
            }
        }
        
        // Toggle timer pause/resume function
        async function toggleTimer() {
            const button = document.getElementById('pause-resume-btn');
            const icon = button.querySelector('i');
            
            try {
                let response;
                if (isPaused) {
                    // Resume timer
                    response = await fetch('{{ route("projects.resumeTimer", $project->id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                } else {
                    // Pause timer
                    response = await fetch('{{ route("projects.pauseTimer", $project->id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                }
                
                const data = await response.json();
                
                if (data.success) {
                    isPaused = !isPaused;
                    
                    // Update button text and icon
                    if (isPaused) {
                        icon.className = 'fas fa-play';
                        button.innerHTML = '<i class="fas fa-play"></i> Resume Timer';
                        button.classList.add('paused');
                        showNotification('Timer paused', 'success');
                    } else {
                        icon.className = 'fas fa-pause';
                        button.innerHTML = '<i class="fas fa-pause"></i> Pause Timer';
                        button.classList.remove('paused');
                        showNotification('Timer resumed', 'success');
                        // Page will need to refresh or we need to update start time
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    }
                } else {
                    showNotification(data.message || 'Error toggling timer', 'error');
                }
            } catch (error) {
                console.error('Error toggling timer:', error);
                showNotification('Error toggling timer', 'error');
            }
        }
        
        // Start timer immediately when page loads
        document.addEventListener('DOMContentLoaded', function() {
            updateTimer();
            if (!isPaused) {
                timerInterval = setInterval(updateTimer, 1000);
            }
        });
        @else
        console.log('Timer not initialized. Status: {{ $project->status }}, Started at: {{ $project->started_at ?? "null" }}');
        @endif
        
        // Tab switching functionality
        function switchTab(event, tabName) {
            // Hide all tab contents
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Remove active class from all tab buttons
            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(button => button.classList.remove('active'));
            
            // Show the selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to the clicked button
            event.target.classList.add('active');
        }

    </script>
</body>
</html>
