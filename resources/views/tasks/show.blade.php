<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $task->title }} - Task Details</title>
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
            background: linear-gradient(135deg, var(--warning) 0%, #f39c12 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        
        .status-btn.start {
            background: linear-gradient(135deg, var(--warning) 0%, #f39c12 100%);
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }
        
        .status-btn.start:hover {
            background: linear-gradient(135deg, #f39c12 0%, var(--warning) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 193, 7, 0.4);
        }
        
        .status-btn.complete {
            background: linear-gradient(135deg, var(--success) 0%, #27ae60 100%);
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }
        
        .status-btn.complete:hover {
            background: linear-gradient(135deg, #27ae60 0%, var(--success) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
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
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        }
        
        .header-actions {
            display: flex;
            gap: 12px;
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
                transform: translateX(100%);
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
                transform: translateX(100%);
            }
        }
        
        .task-details {
            background: var(--white);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .task-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text);
        }
        
        .task-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .meta-item {
            background: var(--light);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .meta-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .meta-label {
            font-weight: 600;
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .meta-value {
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .meta-value i {
            font-size: 16px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            background: var(--warning);
            color: white;
            border: none;
        }
        
        .status-badge.status-todo {
            background: var(--warning);
            color: white;
        }
        
        .status-badge.status-in-progress {
            background: var(--primary);
            color: white;
        }
        
        .status-badge.status-completed {
            background: var(--success);
            color: white;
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
        
        /* Tab Styles */
        .task-tabs {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .tab-navigation {
            display: flex;
            border-bottom: 1px solid var(--light);
            margin-bottom: 25px;
            gap: 0;
        }
        
        .tab-button {
            background: none;
            border: none;
            padding: 15px 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-light);
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .tab-button:hover {
            color: var(--primary);
            background: rgba(130, 148, 196, 0.05);
        }
        
        .tab-button.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
            background: rgba(130, 148, 196, 0.05);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-card {
            background: var(--light);
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary);
        }
        
        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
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
            font-size: 14px;
            font-weight: 600;
            color: var(--text-light);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .info-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 5px;
        }
        
        .info-description {
            font-size: 12px;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .priority-high { color: var(--danger); }
        .priority-medium { color: var(--warning); }
        .priority-low { color: var(--success); }
        
        .status-todo { color: var(--warning); }
        .status-in-progress { color: var(--primary); }
        .status-completed { color: var(--success); }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-badge.status-todo {
            background: rgba(255, 193, 7, 0.1);
            color: var(--warning);
            border: 1px solid var(--warning);
        }
        
        .status-badge.status-in-progress {
            background: rgba(123, 143, 199, 0.1);
            color: var(--primary);
            border: 1px solid var(--primary);
        }
        
        .status-badge.status-completed {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }
        
        .task-description {
            background: var(--light);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text);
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
        
        .subtasks-section, .group-members-section, .attachments-section {
            background: var(--white);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .subtask-item {
            background: var(--light);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 4px solid var(--primary);
        }
        
        .subtask-content {
            flex: 1;
        }
        
        .subtask-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
        }
        
        .subtask-description {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .subtask-assigned {
            color: var(--secondary);
            font-size: 13px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .subtask-status {
            margin-top: 8px;
        }
        













        
        .member-item {
            background: var(--light);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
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
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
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
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .member-item {
                padding: 15px;
                gap: 12px;
            }
            
            .member-avatar {
                width: 40px;
                height: 40px;
                font-size: 14px;
            }
            
            .member-info {
                font-size: 14px;
            }
        }
        
        .attachment-item {
            background: var(--light);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .attachment-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .attachment-name {
            font-weight: 600;
        }
        
        .attachment-size {
            color: var(--text-light);
            font-size: 14px;
        }
        
        .download-btn {
            background: var(--primary);
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .download-btn:hover {
            background: var(--secondary);
            transform: translateY(-1px);
        }
        
        .no-items {
            text-align: center;
            color: var(--text-light);
            padding: 40px 20px;
        }
        
        .no-items i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .project-link {
            background: var(--accent);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .project-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
        }
        
        .project-link a:hover {
            text-decoration: underline;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .header {
                text-align: center;
            }
            
            .task-meta {
                grid-template-columns: 1fr;
            }
            
            .task-title {
                font-size: 24px;
            }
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
        
        .activity-icon {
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
            <a href="{{ route('tasks') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Tasks
            </a>
            <div class="header-actions">
                @if($task->status === 'todo')
                    @if(($task->task_type === 'solo') || (isset($currentUserRole) && ($currentUserRole === 'Team Leader' || $currentUserRole === 'team_leader')))
                    <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="in-progress">
                        <button type="submit" class="status-btn start">
                            <i class="fas fa-play"></i> Start Task
                        </button>
                    </form>
                    @else
                    <div class="status-btn start" style="background: #6c757d; cursor: not-allowed; opacity: 0.6;" title="Only Team Leaders can start tasks">
                        <i class="fas fa-lock"></i> Start Restricted
                    </div>
                    @endif
                @endif
                
                @if($task->status === 'in-progress')
                    @if(($task->task_type === 'solo') || (isset($currentUserRole) && ($currentUserRole === 'Team Leader' || $currentUserRole === 'team_leader')))
                    <!-- Pause/Resume Timer Button -->
                    <button id="pause-resume-btn" class="status-btn pause" onclick="toggleTimer()">
                        @if($task->is_paused)
                            <i class="fas fa-play"></i> Resume Timer
                        @else
                            <i class="fas fa-pause"></i> Pause Timer
                        @endif
                    </button>
                    @else
                    <div class="status-btn pause" style="background: #6c757d; cursor: not-allowed; opacity: 0.6;" title="Only Team Leaders can control task timer">
                        <i class="fas fa-lock"></i> Timer Restricted
                    </div>
                    @endif
                @endif
                
                @if($task->status === 'in-progress' || $task->status === 'todo')
                    @if(($task->task_type === 'solo') || (isset($currentUserRole) && ($currentUserRole === 'Team Leader' || $currentUserRole === 'team_leader')))
                    <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="status-btn complete">
                            <i class="fas fa-check"></i> Mark Completed
                        </button>
                    </form>
                    @else
                    <div class="status-btn complete" style="background: #6c757d; cursor: not-allowed; opacity: 0.6;" title="Only Team Leaders can mark tasks as completed">
                        <i class="fas fa-lock"></i> Complete Restricted
                    </div>
                    @endif
                @endif
                
                @if($task->canBeEditedBy(auth()->user()))
                <a href="{{ route('tasks.edit', $task) }}" class="edit-btn">
                    <i class="fas fa-edit"></i> Edit Task
                </a>
                @else
                <div class="edit-btn" style="background: #6c757d; cursor: not-allowed; opacity: 0.6;" title="You don't have permission to edit this task">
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
        
        <div class="task-details">
            <h1 class="task-title">{{ $task->title }}</h1>
            
            <div class="task-meta">
                <div class="meta-item">
                    <div class="meta-label">Status</div>
                    <div class="meta-value">
                        <i class="fas fa-circle status-{{ $task->status }}"></i>
                        <span class="status-badge status-{{ $task->status }}">{{ ucfirst(str_replace('-', ' ', $task->status)) }}</span>
                    </div>
                </div>
                
                <div class="meta-item">
                    <div class="meta-label">Priority</div>
                    <div class="meta-value">
                        <i class="fas fa-flag priority-{{ $task->priority }}"></i>
                        <span class="priority-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span>
                    </div>
                </div>
                
                @if($task->project_id)
                {{-- For project tasks, show "Assigned To" instead of "Type" --}}
                <div class="meta-item">
                    <div class="meta-label">Assigned To</div>
                    <div class="meta-value">
                        <i class="fas fa-user-check"></i>
                        {{ $task->assigned_to ?: 'Unassigned' }}
                    </div>
                </div>
                @else
                {{-- For normal tasks, show "Type" --}}
                <div class="meta-item">
                    <div class="meta-label">Type</div>
                    <div class="meta-value">
                        <i class="fas fa-{{ $task->task_type === 'solo' ? 'user' : 'users' }}"></i>
                        {{ ucfirst($task->task_type) }}
                    </div>
                </div>
                @endif
                
                @if($task->task_type === 'group' && $currentUserRole)
                <div class="meta-item">
                    <div class="meta-label">My Role</div>
                    <div class="meta-value">
                        <i class="fas fa-user-tag"></i>
                        {{ $currentUserRole }}
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Task Description Section -->
            <div class="task-description">
                <h3 class="section-title">
                    <i class="fas fa-align-left"></i> Description
                </h3>
                
                <div class="description-content">
                    @if($task->description)
                        <p>{{ $task->description }}</p>
                    @else
                        <p class="no-description">No description available.</p>
                    @endif
                </div>
            </div>
        </div>
        
        @php
            $totalSubtasks = $task->subtasks ? count($task->subtasks) : 0;
            $teamSize = 1; // Default for solo tasks
            if ($task->task_type === 'group') {
                if ($task->group_members) {
                    $teamSize = count($task->group_members);
                } elseif ($task->project && $task->project->members) {
                    $teamSize = $task->project->members->count();
                }
            }
        @endphp
        
        <!-- Task Information Tabs -->
        <div class="task-tabs">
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
                @if(!$task->project_id)
                <button class="tab-button" onclick="switchTab(event, 'activity-log')">
                    <i class="fas fa-list-alt"></i> Activity Log
                </button>
                @endif
            </div>
            
            <!-- Overview Tab -->
            <div id="overview" class="tab-content active">
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-title">
                            <i class="fas fa-tasks"></i> Total Subtasks
                        </div>
                        <div class="info-value">{{ $totalSubtasks }}</div>
                        <div class="info-description">Subtasks in this task</div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-title">
                            <i class="fas fa-list"></i> Total Subtasks
                        </div>
                        <div class="info-value" style="color: var(--primary);">{{ $totalSubtasks }}</div>
                        <div class="info-description">Available subtasks</div>
                    </div>
                    
                    <div class="info-card timeline">
                        <div class="info-title">
                            <i class="fas fa-calendar-check"></i> Time Spent
                        </div>
                        <div class="info-value" style="color: var(--warning);" id="time-spent-text">
                            @if($task->status === 'in-progress' && $task->started_at)
                                {{ $task->formatted_time_spent ?? '0 seconds' }}
                            @else
                                {{ $task->formatted_time_spent ?: 'No time tracked' }}
                            @endif
                        </div>
                        <div class="info-description">Total time tracked</div>
                    </div>
                    
                    <div class="info-card activity">
                        <div class="info-title">
                            <i class="fas fa-users"></i> Team Size
                        </div>
                        <div class="info-value" style="color: var(--danger);">{{ $teamSize }}</div>
                        <div class="info-description">{{ $task->task_type === 'group' ? 'Team members' : 'Solo task' }}</div>
                    </div>
                </div>
            </div>
            
            <!-- Timeline Tab -->
            <div id="timeline" class="tab-content">
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-title">
                            <i class="fas fa-calendar-plus"></i> Task Created
                        </div>
                        <div class="info-value" style="font-size: 18px;">{{ $task->created_at->format('M j, Y') }}</div>
                        <div class="info-description">{{ $task->created_at->diffForHumans() }}</div>
                    </div>
                    
                    @if($task->due_date)
                    <div class="info-card timeline">
                        <div class="info-title">
                            <i class="fas fa-flag-checkered"></i> Due Date
                        </div>
                        <div class="info-value" style="font-size: 18px;">{{ $task->due_date->format('M j, Y \a\t g:i A') }}</div>
                        <div class="info-description">{{ $task->due_date->diffForHumans() }}</div>
                    </div>
                    @endif
                    
                    @if($task->started_at)
                    <div class="info-card activity">
                        <div class="info-title">
                            <i class="fas fa-play"></i> Started
                        </div>
                        <div class="info-value" style="font-size: 18px;">{{ $task->started_at->format('M j, Y') }}</div>
                        <div class="info-description">{{ $task->started_at->diffForHumans() }}</div>
                    </div>
                    @endif
                    
                    @if($task->assigned_to)
                    <div class="info-card">
                        <div class="info-title">
                            <i class="fas fa-user"></i> Assigned To
                        </div>
                        <div class="info-value" style="font-size: 16px;">{{ $task->assigned_to }}</div>
                        <div class="info-description">Task assignee</div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Activity Tab -->
            <div id="activity" class="tab-content">
                <div class="info-card">
                    <div class="info-title">
                        <i class="fas fa-history"></i> Recent Activity
                    </div>
                    <ul class="activity-list" style="list-style: none; padding: 0; margin: 0;">
                        <li style="padding: 10px 0; border-bottom: 1px solid var(--light); display: flex; align-items: center; gap: 15px;">
                            <div style="width: 8px; height: 8px; border-radius: 50%; background: var(--primary);"></div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600;">Task created</div>
                                <div style="font-size: 12px; color: var(--text-light);">{{ $task->created_at->diffForHumans() }}</div>
                            </div>
                        </li>
                        @if($task->started_at)
                        <li style="padding: 10px 0; border-bottom: 1px solid var(--light); display: flex; align-items: center; gap: 15px;">
                            <div style="width: 8px; height: 8px; border-radius: 50%; background: var(--success);"></div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600;">Task started</div>
                                <div style="font-size: 12px; color: var(--text-light);">{{ $task->started_at->diffForHumans() }}</div>
                            </div>
                        </li>
                        @endif

                        @if($task->task_type === 'group' && $teamSize > 1)
                        <li style="padding: 10px 0; display: flex; align-items: center; gap: 15px;">
                            <div style="width: 8px; height: 8px; border-radius: 50%; background: var(--danger);"></div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600;">{{ $teamSize }} member(s) involved</div>
                                <div style="font-size: 12px; color: var(--text-light);">Team collaboration</div>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
            
            @if(!$task->project_id)
            <!-- Activity Log Tab (Only for non-project tasks) -->
            <div id="activity-log" class="tab-content">
                <div class="info-card">
                    <div class="info-title">
                        <i class="fas fa-list-alt"></i> Detailed Activity Log
                    </div>
                    <div class="activity-log-container" style="max-height: 400px; overflow-y: auto;">
                        @if(isset($task->activity_logs) && is_array($task->activity_logs) && count($task->activity_logs) > 0)
                            @foreach(array_reverse($task->activity_logs) as $log)
                            <div class="activity-log-item" style="padding: 15px 0; border-bottom: 1px solid var(--light); display: flex; align-items: flex-start; gap: 15px;">
                                <div class="activity-icon" style="width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 14px; flex-shrink: 0;
                                    @if($log['action'] === 'created') background: var(--primary);
                                    @elseif($log['action'] === 'updated') background: var(--warning);
                                    @elseif($log['action'] === 'completed') background: var(--success);
                                    @elseif($log['action'] === 'started') background: var(--success);
                                    @elseif($log['action'] === 'paused') background: var(--secondary);
                                    @elseif($log['action'] === 'resumed') background: var(--primary);
                                    @elseif($log['action'] === 'status_changed') background: var(--warning);
                                    @elseif($log['action'] === 'assigned') background: var(--primary);
                                    @else background: var(--text-light);
                                    @endif
                                ">
                                    @if($log['action'] === 'created')
                                        <i class="fas fa-plus"></i>
                                    @elseif($log['action'] === 'updated')
                                        <i class="fas fa-edit"></i>
                                    @elseif($log['action'] === 'completed')
                                        <i class="fas fa-check"></i>
                                    @elseif($log['action'] === 'started')
                                        <i class="fas fa-play"></i>
                                    @elseif($log['action'] === 'paused')
                                        <i class="fas fa-pause"></i>
                                    @elseif($log['action'] === 'resumed')
                                        <i class="fas fa-play"></i>
                                    @elseif($log['action'] === 'status_changed')
                                        <i class="fas fa-sync"></i>
                                    @elseif($log['action'] === 'assigned')
                                        <i class="fas fa-user-check"></i>
                                    @else
                                        <i class="fas fa-info"></i>
                                    @endif
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="font-weight: 600; color: var(--text); margin-bottom: 5px;">
                                        @if($log['action'] === 'created')
                                            Task created by {{ $log['user_name'] ?? 'Unknown User' }}
                                        @elseif($log['action'] === 'updated')
                                            Task updated by {{ $log['user_name'] ?? 'Unknown User' }}
                                            @if(isset($log['user_role']) && in_array($log['user_role'], ['team_leader', 'admin']))
                                                <span style="color: var(--warning); font-size: 12px;">({{ ucfirst($log['user_role']) }})</span>
                                            @endif
                                        @elseif($log['action'] === 'completed')
                                            Task completed by {{ $log['user_name'] ?? 'Unknown User' }}
                                        @elseif($log['action'] === 'started')
                                            Task started by {{ $log['user_name'] ?? 'Unknown User' }}
                                        @elseif($log['action'] === 'paused')
                                            Timer paused by {{ $log['user_name'] ?? 'Unknown User' }}
                                        @elseif($log['action'] === 'resumed')
                                            Timer resumed by {{ $log['user_name'] ?? 'Unknown User' }}
                                        @elseif($log['action'] === 'status_changed')
                                            Status changed by {{ $log['user_name'] ?? 'Unknown User' }}
                                            @if(isset($log['details']['from']) && isset($log['details']['to']))
                                                <span style="color: var(--text-light); font-size: 12px;">
                                                    ({{ ucfirst(str_replace('-', ' ', $log['details']['from'])) }} → {{ ucfirst(str_replace('-', ' ', $log['details']['to'])) }})
                                                </span>
                                            @endif
                                        @elseif($log['action'] === 'assigned')
                                            Task assigned to {{ $log['details']['assigned_to'] ?? 'Unknown' }} by {{ $log['user_name'] ?? 'Unknown User' }}
                                        @else
                                            {{ ucfirst($log['action']) }} by {{ $log['user_name'] ?? 'Unknown User' }}
                                        @endif
                                    </div>
                                    
                                    @if(isset($log['details']) && is_array($log['details']))
                                        <div style="color: var(--text-light); font-size: 13px; margin-bottom: 5px;">
                                            @if(isset($log['details']['changes']) && is_array($log['details']['changes']))
                                                Changes made:
                                                <ul style="margin: 5px 0 0 15px; padding: 0;">
                                                    @foreach($log['details']['changes'] as $field => $change)
                                                        <li style="margin-bottom: 2px;">
                                                            <strong>{{ ucfirst(str_replace('_', ' ', $field)) }}:</strong>
                                                            @if(is_array($change) && isset($change['from']) && isset($change['to']))
                                                                "{{ $change['from'] }}" → "{{ $change['to'] }}"
                                                            @else
                                                                Updated
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @elseif(isset($log['details']['description']))
                                                {{ $log['details']['description'] }}
                                            @endif
                                        </div>
                                    @endif
                                    
                                    <div style="font-size: 12px; color: var(--text-light); display: flex; align-items: center; gap: 8px;">
                                        <i class="fas fa-clock"></i>
                                        @if(isset($log['timestamp']))
                                            {{ \Carbon\Carbon::parse($log['timestamp'])->format('M j, Y \a\t g:i A') }}
                                            <span style="margin-left: 8px;">({{ \Carbon\Carbon::parse($log['timestamp'])->diffForHumans() }})</span>
                                        @else
                                            Unknown time
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="no-activity" style="text-align: center; padding: 40px 20px; color: var(--text-light);">
                                <i class="fas fa-history" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                                <p style="margin: 0; font-size: 16px;">No activity logs available yet.</p>
                                <p style="margin: 5px 0 0 0; font-size: 14px;">Activity will be tracked as you and your team interact with this task.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        @if($task->project)
        <div class="project-link">
            <i class="fas fa-project-diagram"></i>
            Part of project: <a href="{{ route('projects.show', $task->project) }}">{{ $task->project->name }}</a>
        </div>
        @endif
        
        @if($task->subtasks && count($task->subtasks) > 0)
        <div class="subtasks-section">
            <h2 class="section-title">Subtasks</h2>
            @foreach($task->subtasks as $subtask)
            <div class="subtask-item">
                <div class="subtask-content">
                    <div class="subtask-title">{{ $subtask['name'] ?? $subtask['title'] ?? 'Untitled Subtask' }}</div>
                    @if(isset($subtask['description']) && $subtask['description'])
                        <div class="subtask-description">{{ $subtask['description'] }}</div>
                    @endif
                    @if(isset($subtask['assigned_to']) && $subtask['assigned_to'])
                        <div class="subtask-assigned">
                            <i class="fas fa-user"></i> Assigned to: {{ $subtask['assigned_to'] }}
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
        
        @if($task->group_members && count($task->group_members) > 0)
        <div class="group-members-section">
            <h2 class="section-title">
                <i class="fas fa-users"></i> Group Members ({{ count($task->group_members) }})
            </h2>
            @foreach($task->group_members as $member)
            <div class="member-item">
                <div class="member-avatar">
                    @if(is_array($member) && isset($member['name']))
                        {{ strtoupper(substr($member['name'], 0, 1)) }}
                    @elseif(is_string($member))
                        {{ strtoupper(substr($member, 0, 1)) }}
                    @else
                        U
                    @endif
                </div>
                <div class="member-info">
                    <div class="member-name">
                        @if(is_array($member) && isset($member['name']))
                            {{ $member['name'] }}
                        @elseif(is_string($member))
                            {{ $member }}
                        @else
                            Unknown Member
                        @endif
                    </div>
                    @if(is_array($member) && isset($member['email']))
                    <div class="member-email">{{ $member['email'] }}</div>
                    @endif
                    <div class="member-role {{ is_array($member) && isset($member['role']) ? strtolower($member['role']) : 'member' }}">
                        @if(is_array($member) && isset($member['role']))
                            {{ $member['role'] }}
                        @else
                            Member
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        
        @if($task->project && $task->project->type === 'group' && $task->project->members && $task->project->members->count() > 0)
        <div class="group-members-section">
            <h2 class="section-title">
                <i class="fas fa-project-diagram"></i> Project Team Members ({{ $task->project->members->count() }})
            </h2>
            <div class="project-info" style="background: var(--accent); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <i class="fas fa-info-circle" style="color: var(--primary);"></i>
                <span style="color: var(--text); font-weight: 600;">This task is part of project: {{ $task->project->name }}</span>
            </div>
            @foreach($task->project->members as $member)
            <div class="member-item">
                <div class="member-avatar">
                    {{ strtoupper(substr($member->name, 0, 1)) }}
                </div>
                <div class="member-info">
                    <div class="member-name">{{ $member->name }}</div>
                    <div class="member-email">{{ $member->email }}</div>
                    <div class="member-role {{ strtolower($member->role) }}">
                        {{ $member->role }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        
        @if($task->attachments && count($task->attachments) > 0)
        <div class="attachments-section">
            <h2 class="section-title">Attachments</h2>
            @foreach($task->attachments as $attachment)
            <div class="attachment-item">
                <div class="attachment-info">
                    <i class="fas fa-file"></i>
                    <div>
                        <div class="attachment-name">{{ $attachment['original_name'] ?? $attachment['filename'] }}</div>
                        @if(isset($attachment['size']))
                        <div class="attachment-size">{{ number_format($attachment['size'] / 1024, 2) }} KB</div>
                        @endif
                    </div>
                </div>
                @if(isset($attachment['path']))
                <a href="{{ Storage::url($attachment['path']) }}" class="download-btn" download>
                    <i class="fas fa-download"></i> Download
                </a>
                @endif
            </div>
            @endforeach
        </div>
        @endif
        
                </div>
        
        <!-- Comments Section -->
        <x-comments 
            commentable-type="App\Models\Task"
            :commentable-id="$task->id"
            :comments="$task->threadedComments" />
        
        <!-- Bottom Navigation -->
        <div class="bottom-navigation" style="margin-top: 30px; text-align: center; padding: 20px; border-top: 1px solid #e0e0e0;">
            <a href="{{ route('tasks') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Tasks
            </a>
        </div>
    </div>

    <script>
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
        
        // Timer functionality for in-progress tasks
        @if($task->status === 'in-progress')
        console.log('Timer initialized for task: {{ $task->title }}');
        console.log('Started at: {{ $task->started_at ? $task->started_at->toISOString() : "null" }}');
        console.log('Already spent: {{ $task->time_spent_seconds ?: 0 }} seconds');
        console.log('Is paused: {{ $task->is_paused ? "true" : "false" }}');
        
        let timerInterval;
        let isPaused = {{ $task->is_paused ? 'true' : 'false' }};
        
        function updateTimer() {
            if (isPaused) {
                // When paused, just display the accumulated time
                const totalSeconds = {{ $task->time_spent_seconds ?: 0 }};
                displayTime(totalSeconds);
                return;
            }
            
            @if($task->started_at)
            const startTime = new Date('{{ $task->started_at->toISOString() }}');
            const now = new Date();
            const alreadySpent = {{ $task->time_spent_seconds ?: 0 }};
            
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
                    response = await fetch('{{ route("tasks.resumeTimer", $task->id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                } else {
                    // Pause timer
                    response = await fetch('{{ route("tasks.pauseTimer", $task->id) }}', {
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
        console.log('Timer not initialized. Status: {{ $task->status }}, Started at: {{ $task->started_at ?? "null" }}');
        @endif
        
        // Tab switching functionality
        function switchTab(event, tabName) {
            // Remove active class from all tab contents and buttons
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(tab => tab.classList.remove('active'));
            
            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(button => button.classList.remove('active'));
            
            // Add active class to clicked tab and button
            document.getElementById(tabName).classList.add('active');
            event.currentTarget.classList.add('active');
        }

    </script>
</body>
</html>
