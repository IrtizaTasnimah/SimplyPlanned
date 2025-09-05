<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit {{ $project->name }} - SimplyPlanned</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #8294C4;
            --secondary: #ACB1D6;
            --surface: #DBDFEA;
            --accent: #FFEAD2;
            --text: #333333;
            --text-light: #666666;
            --white: #ffffff;
            --success: #4CAF50;
            --warning: #FFC107;
            --danger: #FF6B6B;
            --border: #e0e0e0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--surface) 0%, var(--white) 100%);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: var(--white);
            padding: 1.5rem 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .back-btn {
            background: var(--secondary);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .back-btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.3);
        }
        
        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text);
        }
        
        .form-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text);
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
            background: var(--white);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(130, 148, 196, 0.1);
        }
        
        /* Time input specific styling */
        input[type="time"].form-control {
            position: relative;
            cursor: pointer;
        }

        input[type="time"].form-control::-webkit-calendar-picker-indicator {
            cursor: pointer;
            padding: 5px;
            border-radius: 3px;
        }

        input[type="time"].form-control::-webkit-datetime-edit-hour-field,
        input[type="time"].form-control::-webkit-datetime-edit-minute-field {
            color: var(--text);
            padding: 2px;
        }

        /* DateTime container for side-by-side layout */
        .datetime-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 0.5rem;
            align-items: end;
        }

        .datetime-container .form-label {
            grid-column: 1 / -1;
            margin-bottom: 0.5rem;
        }

        .time-input-group {
            display: flex;
            flex-direction: column;
        }

        .time-input-group label {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-bottom: 0.25rem;
        }
        
        .form-control[readonly] {
            background-color: #f8f9fa !important;
            color: #6c757d !important;
            cursor: not-allowed !important;
            border-color: #dee2e6 !important;
        }
        
        .form-text {
            font-size: 0.875rem;
            color: var(--text-light);
            margin-top: 0.25rem;
            display: block;
        }
        
        .form-row {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .form-row .form-group .form-label {
            min-height: 2rem;
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .form-row .form-group .form-text {
            min-height: 2.5rem;
            display: flex;
            align-items: flex-start;
        }
        
        /* Tab Styles */
        .tab-container {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .tab-buttons {
            display: flex;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }
        
        .tab-button {
            flex: 1;
            padding: 1rem;
            border: none;
            background: transparent;
            cursor: pointer;
            font-weight: 600;
            color: var(--text-light);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .tab-button.active {
            background: var(--white);
            color: var(--primary);
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .tab-button:hover {
            background: var(--white);
            color: var(--primary);
        }
        
        .tab-content {
            display: none;
            padding: 2rem;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Task Management Styles */
        .task-item-edit {
            background: var(--surface);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid var(--border);
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }
        
        .task-edit-content {
            flex: 1;
        }
        
        .task-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        
        .task-description {
            margin-bottom: 1rem;
            resize: vertical;
        }
        
        .task-edit-meta {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0.5rem;
        }
        
        .task-edit-meta.with-assignee {
            grid-template-columns: 1fr 1fr 1fr 1fr;
        }
        
        .task-deadline-group {
            display: grid;
            grid-template-columns: 1fr 0.8fr;
            gap: 0.5rem;
            align-items: center;
        }
        
        .new-task-deadline-group {
            display: grid;
            grid-template-columns: 1fr 0.8fr;
            gap: 0.5rem;
            align-items: center;
        }
        
        .delete-task-btn {
            align-self: flex-start;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .no-tasks-message {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
        }
        
        .new-task-item {
            background: #f8f9fa;
            border: 2px dashed var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            display: flex;
            gap: 1rem;
            align-items: flex-start;
        }
        
        .new-task-content {
            flex: 1;
        }
        
        .new-task-meta {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .new-task-meta.with-assignee {
            grid-template-columns: 1fr 1fr 1fr 1fr;
        }
        
        .task-edit-meta {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0.5rem;
        }
        
        .task-edit-meta.with-assignee {
            grid-template-columns: 1fr 1fr 1fr 1fr;
        }
        
        .remove-new-task-btn {
            align-self: flex-start;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--danger);
            color: white;
            border: none;
            cursor: pointer;
        }
        
        /* File Upload Styles */
        .upload-area {
            border: 2px dashed var(--border);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            margin-bottom: 1rem;
        }
        
        .upload-area:hover,
        .upload-area.dragover {
            border-color: var(--primary);
            background: rgba(130, 148, 196, 0.1);
        }
        
        .upload-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        .file-list {
            margin-top: 1rem;
        }
        
        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface);
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }
        
        .file-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .remove-file {
            background: var(--danger);
            color: white;
            border: none;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
        }
        
        /* View Button Styles */
        .btn-view {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
        }
        
        .btn-view:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .btn-view:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
        }
        
        .btn-view i {
            font-size: 1rem;
        }
        
        /* Small view button for compact layouts */
        .btn-view-sm {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border: none;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 1px 6px rgba(99, 102, 241, 0.25);
        }
        
        .btn-view-sm:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            transform: translateY(-1px);
            box-shadow: 0 3px 12px rgba(99, 102, 241, 0.35);
            color: white;
            text-decoration: none;
        }
        
        .btn-view-sm i {
            font-size: 0.875rem;
        }
        
        /* Icon-only view button */
        .btn-view-icon {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(99, 102, 241, 0.3);
        }
        
        .btn-view-icon:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .btn-view-icon i {
            font-size: 1rem;
        }
        
        /* Member Management */
        .member-item {
            display: flex;
            align-items: center;
            background: var(--surface);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }
        
        .member-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 1rem;
        }
        
        .member-info {
            flex: 1;
        }
        
        .member-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .member-role {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .member-email {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .member-role-container {
            margin-top: 8px;
        }

        .member-role-select {
            background: var(--primary);
            color: white;
            border: none;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            outline: none;
            min-width: 120px;
        }

        .member-role-select:focus {
            background: var(--secondary);
            box-shadow: 0 0 0 2px rgba(130, 148, 196, 0.3);
        }

        .member-role-select option {
            background: white;
            color: var(--text);
            font-weight: normal;
        }
        
        .remove-member {
            background: var(--danger);
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .add-member-form {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.4);
        }
        
        .btn-secondary {
            background: var(--surface);
            color: var(--text);
            border: 2px solid var(--secondary);
        }
        
        .btn-secondary:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: var(--success);
            color: white;
        }
        
        .btn-success:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: var(--danger);
            color: white;
        }
        
        .btn-danger:hover {
            background: #e55555;
            transform: translateY(-2px);
        }
        
        .btn-view {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 10px rgba(76, 175, 80, 0.3);
        }
        
        .btn-view:hover {
            background: linear-gradient(135deg, #45a049 0%, #4CAF50 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .btn-view:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
        }
        
        .btn-view:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(76, 175, 80, 0.3);
        }
        
        /* Small view button variant for compact spaces */
        .btn-view-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.75rem;
            border-radius: 6px;
        }
        
        /* View button with icon styling */
        .btn-view i {
            font-size: 0.875rem;
        }
        
        .btn-view-sm i {
            font-size: 0.75rem;
        }
        
        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            color: var(--success);
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .alert-error {
            background: rgba(255, 107, 107, 0.1);
            color: var(--danger);
            border: 1px solid rgba(255, 107, 107, 0.3);
        }
        
        .required {
            color: var(--danger);
        }
        
        .existing-files {
            margin-bottom: 1rem;
        }
        
        .existing-file {
            display: flex;
            align-items: center;
            justify-content: between;
            background: var(--accent);
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }
        
        .existing-file-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex: 1;
        }
        
        .file-icon {
            color: var(--primary);
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
            }
            
            .tab-buttons {
                flex-direction: column;
            }
            
            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="{{ route('projects.show', $project) }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Project Overview
            </a>
            <h1 class="page-title">Edit Project</h1>
        </div>
        
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
        @endif
        
        @if(isset($currentUserRole))
        <div class="alert" style="background: rgba(130, 148, 196, 0.1); color: var(--primary); border: 1px solid rgba(130, 148, 196, 0.3); margin-bottom: 1rem;">
            <i class="fas fa-user-shield"></i>
            <div>
                <strong>Your Role:</strong> {{ $currentUserRole }} 
                @if($currentUserRole === 'Team Leader')
                    - You have full editing permissions for this project.
                @else
                    - Only Team Leaders can edit this project.
                @endif
            </div>
        </div>
        @endif
        
        @if($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>Please fix the following errors:</strong>
                <ul style="margin: 5px 0 0 20px;">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
        
        <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data" id="editProjectForm">
            @csrf
            @method('PUT')
            
            <!-- Basic Info Card -->
            <div class="form-card">
                <h2 style="margin-bottom: 1.5rem; color: var(--primary);"><i class="fas fa-project-diagram"></i> Basic Information</h2>
                
                <div class="form-group">
                    <label for="name" class="form-label"><i class="fas fa-tag"></i> Project Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $project->name) }}" required placeholder="Enter project name">
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label"><i class="fas fa-align-left"></i> Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="Describe your project...">{{ old('description', $project->description) }}</textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="start_date" class="form-label"><i class="fas fa-calendar-plus"></i> Start Date (Project Creation)</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" value="{{ $project->created_at->format('Y-m-d') }}" readonly>
                        <small class="form-text text-muted">This is the date when the project was created and cannot be changed.</small>
                    </div>
                    
                    <div class="form-group">
                        <div class="datetime-container">
                            <label for="end_date" class="form-label"><i class="fas fa-calendar-check"></i> Deadline <span class="required">*</span></label>
                            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}" required>
                            <div class="time-input-group">
                                <label for="end_time">Time</label>
                                <input type="time" id="end_time" name="end_time" class="form-control" value="{{ old('end_time', $project->end_date?->format('H:i') ?? '23:59') }}">
                            </div>
                        </div>
                        <small class="form-text text-muted">&nbsp;</small>
                    </div>
                </div>
            </div>
            
            <!-- Tabbed Content -->
            <div class="tab-container">
                <div class="tab-buttons">
                    <button type="button" class="tab-button active" data-tab="details">
                        <i class="fas fa-info-circle"></i> Project Details
                    </button>
                    <button type="button" class="tab-button" data-tab="tasks">
                        <i class="fas fa-tasks"></i> Tasks
                    </button>
                    <button type="button" class="tab-button" data-tab="files">
                        <i class="fas fa-file-upload"></i> Files & Documents
                    </button>
                    <button type="button" class="tab-button" data-tab="team">
                        <i class="fas fa-users"></i> Team Management
                    </button>
                </div>
                
                <!-- Tab 1: Project Details -->
                <div class="tab-content active" id="details-tab">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="priority" class="form-label"><i class="fas fa-exclamation"></i> Priority <span class="required">*</span></label>
                            <select id="priority" name="priority" class="form-control" required>
                                <option value="">Select Priority</option>
                                <option value="low" {{ old('priority', $project->priority) === 'low' ? 'selected' : '' }}>Low Priority</option>
                                <option value="medium" {{ old('priority', $project->priority) === 'medium' ? 'selected' : '' }}>Medium Priority</option>
                                <option value="high" {{ old('priority', $project->priority) === 'high' ? 'selected' : '' }}>High Priority</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="status" class="form-label"><i class="fas fa-tasks"></i> Status <span class="required">*</span></label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="">Select Status</option>
                                <option value="todo" {{ old('status', $project->status) === 'todo' ? 'selected' : '' }}>To Do</option>
                                <option value="in-progress" {{ old('status', $project->status) === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ old('status', $project->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="type" class="form-label"><i class="fas fa-user-friends"></i> Project Type <span class="required">*</span></label>
                        <select id="type" name="type" class="form-control" required onchange="toggleTeamTab()">
                            <option value="">Select Type</option>
                            <option value="solo" {{ old('type', $project->type) === 'solo' ? 'selected' : '' }}>Solo Project</option>
                            <option value="group" {{ old('type', $project->type) === 'group' ? 'selected' : '' }}>Group Project</option>
                        </select>
                    </div>
                </div>
                
                <!-- Tab 2: Tasks Management -->
                <div class="tab-content" id="tasks-tab">
                    <h3 style="margin-bottom: 1rem; color: var(--primary);"><i class="fas fa-tasks"></i> Current Tasks</h3>
                    
                    <!-- Display existing tasks -->
                    <div class="existing-tasks" id="existingTasks">
                        @if($project->tasks->count() > 0)
                            @foreach($project->tasks as $task)
                            <div class="task-item-edit" data-task-id="{{ $task->id }}">
                                <div class="task-edit-content">
                                    <input type="text" class="form-control task-title" name="existing_tasks[{{ $task->id }}][title]" value="{{ $task->title }}" placeholder="Task Title">
                                    <textarea class="form-control task-description" name="existing_tasks[{{ $task->id }}][description]" placeholder="Task Description" rows="2">{{ $task->description }}</textarea>
                                    <div class="task-edit-meta {{ $project->type === 'group' ? 'with-assignee' : '' }}">
                                        <div class="task-deadline-group">
                                            <input type="date" class="form-control task-due-date" name="existing_tasks[{{ $task->id }}][due_date]" value="{{ $task->due_date?->format('Y-m-d') }}">
                                            <input type="time" class="form-control task-due-time" name="existing_tasks[{{ $task->id }}][due_time]" value="{{ $task->due_date?->format('H:i') ?? '23:59' }}">
                                        </div>
                                        <select class="form-control task-priority" name="existing_tasks[{{ $task->id }}][priority]">
                                            <option value="low" {{ $task->priority === 'low' ? 'selected' : '' }}>Low</option>
                                            <option value="medium" {{ $task->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                                            <option value="high" {{ $task->priority === 'high' ? 'selected' : '' }}>High</option>
                                        </select>
                                        <select class="form-control task-status" name="existing_tasks[{{ $task->id }}][status]">
                                            <option value="todo" {{ $task->status === 'todo' ? 'selected' : '' }}>To Do</option>
                                            <option value="in-progress" {{ $task->status === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                        </select>
                                        @if($project->type === 'group')
                                        <select class="form-control task-assigned-to" name="existing_tasks[{{ $task->id }}][assigned_to]">
                                            <option value="">Assign to member</option>
                                            @if($project->members)
                                                @foreach($project->members as $member)
                                                    <option value="{{ $member['name'] }}" {{ $task->assigned_to === $member['name'] ? 'selected' : '' }}>
                                                        {{ $member['name'] }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @else
                                        <select class="form-control task-assigned-to" name="existing_tasks[{{ $task->id }}][assigned_to]" style="display: none;">
                                            <option value="">Assign to member</option>
                                        </select>
                                        @endif
                                    </div>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm delete-task-btn" onclick="deleteTask({{ $task->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            @endforeach
                        @else
                            <div class="no-tasks-message">
                                <i class="fas fa-tasks" style="font-size: 3rem; margin-bottom: 1rem; color: var(--primary); opacity: 0.5;"></i>
                                <p>No tasks have been added to this project yet.</p>
                            </div>
                        @endif
                    </div>
                    
                    <h3 style="margin-bottom: 1rem; color: var(--primary); margin-top: 2rem;"><i class="fas fa-plus"></i> Add New Tasks</h3>
                    
                    <div id="newTasksContainer">
                        <!-- New tasks will be added here -->
                    </div>
                    
                    <button type="button" class="btn btn-success" onclick="addNewTask()">
                        <i class="fas fa-plus"></i> Add New Task
                    </button>
                </div>
                
                <!-- Tab 3: Files & Documents -->
                <div class="tab-content" id="files-tab">
                    <h3 style="margin-bottom: 1rem; color: var(--primary);"><i class="fas fa-folder-open"></i> Current Files</h3>
                    
                    <!-- Display existing files if any -->
                    <div class="existing-files" id="existingFiles">
                        <!-- This will be populated with existing files -->
                        <div class="existing-file">
                            <div class="existing-file-info">
                                <i class="fas fa-file file-icon"></i>
                                <span>No files uploaded yet</span>
                            </div>
                        </div>
                    </div>
                    
                    <h3 style="margin-bottom: 1rem; color: var(--primary);"><i class="fas fa-upload"></i> Upload New Files</h3>
                    
                    <div class="upload-area" id="uploadArea">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <h3>Drag & Drop Files Here</h3>
                        <p>or click to browse files</p>
                        <input type="file" name="files[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.gif" id="fileInput" style="display: none;">
                    </div>
                    
                    <div class="file-list" id="fileList">
                        <!-- Selected files will appear here -->
                    </div>
                    
                    <small style="color: var(--text-light); margin-top: 0.5rem; display: block;">
                        <i class="fas fa-info-circle"></i> Supported formats: PDF, Word, Excel, PowerPoint, Images (Max 10MB per file)
                    </small>
                </div>
                
                <!-- Tab 4: Team Management -->
                <div class="tab-content" id="team-tab">
                    <div id="teamManagement" style="display: {{ old('type', $project->type) === 'group' ? 'block' : 'none' }};">
                        <h3 style="margin-bottom: 1rem; color: var(--primary);"><i class="fas fa-users"></i> Team Members</h3>
                        
                        <div id="membersList">
                            <!-- Existing members will be populated here -->
                        </div>
                        
                        <div class="add-member-form">
                            <input type="text" id="memberName" placeholder="Member Name" class="form-control" style="flex: 2;">
                            <input type="email" id="memberEmail" placeholder="Member Email" class="form-control" style="flex: 2;">
                            <select id="memberRole" class="form-control" style="flex: 1;">
                                <option value="Team Member">Team Member</option>
                                <option value="Team Leader">Team Leader</option>
                            </select>
                            <button type="button" class="btn btn-success" onclick="addMember()">
                                <i class="fas fa-plus"></i> Add
                            </button>
                        </div>
                    </div>
                    
                    <div id="soloMessage" style="display: {{ old('type', $project->type) === 'solo' ? 'block' : 'none' }}; text-align: center; color: var(--text-light); padding: 2rem;">
                        <i class="fas fa-user" style="font-size: 3rem; margin-bottom: 1rem; color: var(--primary);"></i>
                        <h3>Solo Project</h3>
                        <p>This is a solo project. No team management needed.</p>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="btn-group">
                <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="button" class="btn btn-danger" onclick="deleteProject()">
                    <i class="fas fa-trash"></i> Delete Project
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Project
                </button>
            </div>
        </form>
    </div>
    
    <script>
        // Global flag to track initial load
        let isInitialLoad = true;
        
        // Tab functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const targetTab = button.getAttribute('data-tab');
                    
                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));
                    
                    // Add active class to clicked button and corresponding content
                    button.classList.add('active');
                    document.getElementById(targetTab + '-tab').classList.add('active');
                });
            });
            
            // Initialize form validation
            setupFormValidation();
            
            // Initialize file upload
            setupFileUpload();
            
            // Note: Task assignee initialization will be handled by toggleTeamTab()
            // to avoid resetting existing assignments
            
            // Load existing members if group project
            if (document.getElementById('type').value === 'group') {
                loadExistingMembers();
            }
        });
        
        // Task Management Functions
        let newTaskCounter = 0;
        
        function addNewTask() {
            const container = document.getElementById('newTasksContainer');
            const projectType = document.getElementById('type').value;
            const isGroup = projectType === 'group';
            
            const taskDiv = document.createElement('div');
            taskDiv.className = 'new-task-item';
            taskDiv.setAttribute('data-task-id', 'new-' + newTaskCounter);
            
            taskDiv.innerHTML = `
                <div class="new-task-content">
                    <input type="text" class="form-control task-title" name="new_tasks[${newTaskCounter}][title]" placeholder="Task Title" required>
                    <textarea class="form-control task-description" name="new_tasks[${newTaskCounter}][description]" placeholder="Task Description (optional)" rows="2"></textarea>
                    <div class="new-task-meta ${isGroup ? 'with-assignee' : ''}">
                        <div class="new-task-deadline-group">
                            <input type="date" class="form-control task-due-date" name="new_tasks[${newTaskCounter}][due_date]" placeholder="Due Date">
                            <input type="time" class="form-control task-due-time" name="new_tasks[${newTaskCounter}][due_time]" value="23:59">
                        </div>
                        <select class="form-control task-priority" name="new_tasks[${newTaskCounter}][priority]">
                            <option value="low">Low Priority</option>
                            <option value="medium" selected>Medium Priority</option>
                            <option value="high">High Priority</option>
                        </select>
                        <select class="form-control task-status" name="new_tasks[${newTaskCounter}][status]">
                            <option value="todo" selected>To Do</option>
                            <option value="in-progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </select>
                        ${isGroup ? `<select class="form-control task-assigned-to" name="new_tasks[${newTaskCounter}][assigned_to]">
                            <option value="">Assign to member</option>
                        </select>` : ''}
                    </div>
                </div>
                <button type="button" class="remove-new-task-btn" onclick="removeNewTask(this)">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            
            container.appendChild(taskDiv);
            newTaskCounter++;
            
            // Update assignees if group project
            if (isGroup) {
                updateTaskAssignees();
            }
        }
        
        function removeNewTask(button) {
            button.closest('.new-task-item').remove();
        }
        
        function deleteTask(taskId) {
            if (confirm('Are you sure you want to delete this task? This action cannot be undone.')) {
                const taskElement = document.querySelector(`[data-task-id="${taskId}"]`);
                if (taskElement) {
                    // Add a hidden input to mark the task for deletion
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'deleted_tasks[]';
                    hiddenInput.value = taskId;
                    document.querySelector('form').appendChild(hiddenInput);
                    
                    // Hide the task element
                    taskElement.style.display = 'none';
                }
            }
        }
        
        function updateTaskAssignees() {
            const projectType = document.getElementById('type').value;
            if (projectType !== 'group') return;
            
            // Get team member names from both display elements and hidden inputs
            const memberNames = [];
            document.querySelectorAll('.member-item .member-name').forEach(nameEl => {
                const name = nameEl.textContent.trim();
                if (name) {
                    memberNames.push(name);
                }
            });
            
            // Also get from hidden inputs as backup
            document.querySelectorAll('.member-name-input').forEach(input => {
                const name = input.value.trim();
                if (name && !memberNames.includes(name)) {
                    memberNames.push(name);
                }
            });
            
            // Update all task assignee fields (both existing and new task forms)
            document.querySelectorAll('.task-assigned-to').forEach(field => {
                // Store the current selection (either from user interaction or initial load)
                const currentValue = field.value;
                
                // Don't update existing task dropdowns that already have their assignments from the server
                // Only update if this is a new task field or if we're adding new members
                const isExistingTaskField = field.closest('.task-item-edit') !== null;
                
                // During initial load, be very conservative about rebuilding existing task dropdowns
                if (isInitialLoad && isExistingTaskField) {
                    // For existing tasks during initial load, only add missing members without clearing
                    const existingValues = Array.from(field.options).map(opt => opt.value);
                    memberNames.forEach(name => {
                        if (!existingValues.includes(name)) {
                            const option = document.createElement('option');
                            option.value = name;
                            option.textContent = name;
                            field.appendChild(option);
                        }
                    });
                    return; // Don't rebuild the entire dropdown during initial load
                }
                
                // For existing tasks after initial load, only update if current value is not in member list
                // or if the dropdown is empty (no options except default)
                if (isExistingTaskField && !isInitialLoad) {
                    const currentOptions = Array.from(field.options).map(opt => opt.value).filter(val => val !== '');
                    const hasCurrentAssignment = currentValue && currentValue !== '';
                    
                    // If the field has a current assignment and that person is still a member, don't rebuild
                    if (hasCurrentAssignment && memberNames.includes(currentValue)) {
                        // Just add any missing members to the dropdown without clearing existing selection
                        const existingValues = Array.from(field.options).map(opt => opt.value);
                        memberNames.forEach(name => {
                            if (!existingValues.includes(name)) {
                                const option = document.createElement('option');
                                option.value = name;
                                option.textContent = name;
                                field.appendChild(option);
                            }
                        });
                        return; // Don't rebuild the entire dropdown
                    }
                }
                
                // Rebuild the dropdown (for new tasks or when necessary)
                field.innerHTML = '<option value="">Assign to member</option>';
                
                memberNames.forEach(name => {
                    const option = document.createElement('option');
                    option.value = name;
                    option.textContent = name;
                    if (name === currentValue) {
                        option.selected = true;
                    }
                    field.appendChild(option);
                });
            });
        }
        
        // Toggle team tab visibility based on project type
        function toggleTeamTab() {
            const projectType = document.getElementById('type').value;
            const teamManagement = document.getElementById('teamManagement');
            const soloMessage = document.getElementById('soloMessage');
            const teamTab = document.querySelector('[data-tab="team"]');
            
            // Store previous state to avoid unnecessary updates
            const wasGroup = teamManagement && teamManagement.style.display !== 'none';
            
            if (projectType === 'group') {
                teamManagement.style.display = 'block';
                soloMessage.style.display = 'none';
                teamTab.style.display = 'flex';
                loadExistingMembers();
                
                // Only update task assignees in specific scenarios
                if (!wasGroup || !isInitialLoad) {
                    // During initial load, check if any existing tasks have assignments
                    if (isInitialLoad) {
                        const hasExistingAssignments = Array.from(document.querySelectorAll('.task-assigned-to')).some(field => 
                            field.value && field.value !== ''
                        );
                        
                        // Only call updateTaskAssignees if there are no existing assignments
                        // or if we're absolutely sure it won't reset them
                        if (!hasExistingAssignments) {
                            updateTaskAssignees();
                        }
                    } else {
                        // Not initial load, safe to update (user changed project type)
                        updateTaskAssignees();
                    }
                }
                showTaskAssigneeFields();
            } else if (projectType === 'solo') {
                teamManagement.style.display = 'none';
                soloMessage.style.display = 'block';
                teamTab.style.display = 'flex';
                hideTaskAssigneeFields();
            } else {
                teamTab.style.display = 'none';
            }
        }
        
        function showTaskAssigneeFields() {
            document.querySelectorAll('.task-edit-meta').forEach(meta => {
                if (!meta.classList.contains('with-assignee')) {
                    meta.classList.add('with-assignee');
                }
            });
            document.querySelectorAll('.new-task-meta').forEach(meta => {
                if (!meta.classList.contains('with-assignee')) {
                    meta.classList.add('with-assignee');
                }
            });
            document.querySelectorAll('.task-assigned-to').forEach(field => {
                field.style.display = 'block';
            });
        }
        
        function hideTaskAssigneeFields() {
            document.querySelectorAll('.task-edit-meta').forEach(meta => {
                meta.classList.remove('with-assignee');
            });
            document.querySelectorAll('.new-task-meta').forEach(meta => {
                meta.classList.remove('with-assignee');
            });
            document.querySelectorAll('.task-assigned-to').forEach(field => {
                field.style.display = 'none';
            });
        }
        
        // File upload functionality
        function setupFileUpload() {
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('fileInput');
            const fileList = document.getElementById('fileList');
            
            uploadArea.addEventListener('click', () => fileInput.click());
            
            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });
            
            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('dragover');
            });
            
            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                
                const files = Array.from(e.dataTransfer.files);
                handleFiles(files);
            });
            
            fileInput.addEventListener('change', (e) => {
                const files = Array.from(e.target.files);
                handleFiles(files);
            });
        }
        
        function handleFiles(files) {
            const fileList = document.getElementById('fileList');
            
            files.forEach((file, index) => {
                if (file.size > 10 * 1024 * 1024) { // 10MB limit
                    alert(`File "${file.name}" is too large. Maximum size is 10MB.`);
                    return;
                }
                
                const fileItem = createFileItem(file, index);
                fileList.appendChild(fileItem);
            });
        }
        
        function createFileItem(file, index) {
            const fileItem = document.createElement('div');
            fileItem.className = 'file-item';
            fileItem.innerHTML = `
                <div class="file-info">
                    <i class="fas fa-file"></i>
                    <span>${file.name}</span>
                    <small style="color: var(--text-light);">(${formatFileSize(file.size)})</small>
                </div>
                <button type="button" class="remove-file" onclick="removeFile(this)">
                    <i class="fas fa-times"></i>
                </button>
            `;
            return fileItem;
        }
        
        function removeFile(button) {
            button.closest('.file-item').remove();
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Team member management
        let memberCount = 0;
        
        function addMember() {
            const name = document.getElementById('memberName').value.trim();
            const email = document.getElementById('memberEmail').value.trim();
            const role = document.getElementById('memberRole').value;
            
            if (!name || !email) {
                alert('Please enter both name and email for the member.');
                return;
            }
            
            const membersList = document.getElementById('membersList');
            const memberItem = createMemberItem(name, email, role, memberCount++);
            membersList.appendChild(memberItem);
            
            // Clear form
            document.getElementById('memberName').value = '';
            document.getElementById('memberEmail').value = '';
            document.getElementById('memberRole').value = 'member';
            
            // Update task assignees
            updateTaskAssignees();
        }
        
        function createMemberItem(name, email, role, index) {
            const memberItem = document.createElement('div');
            memberItem.className = 'member-item';
            memberItem.innerHTML = `
                <div class="member-avatar">
                    ${name.charAt(0).toUpperCase()}
                </div>
                <div class="member-info">
                    <div class="member-name">${name}</div>
                    <div class="member-email">${email}</div>
                    <div class="member-role-container">
                        <select class="member-role-select" name="members[${index}][role]" onchange="updateMemberRoleValue(this, ${index})">
                            <option value="Team Member" ${(role === 'Team Member' || role === 'member' || role === 'Member') ? 'selected' : ''}>Team Member</option>
                            <option value="Team Leader" ${(role === 'Team Leader' || role === 'lead' || role === 'Leader') ? 'selected' : ''}>Team Leader</option>
                        </select>
                    </div>
                </div>
                <button type="button" class="remove-member" onclick="removeMember(this)">
                    <i class="fas fa-times"></i>
                </button>
                <input type="hidden" name="members[${index}][name]" value="${name}" class="member-name-input">
                <input type="hidden" name="members[${index}][email]" value="${email}">
            `;
            return memberItem;
        }
        
        function removeMember(button) {
            button.closest('.member-item').remove();
            updateTaskAssignees();
        }
        
        function updateMemberRoleValue(selectElement, index) {
            // This function handles the role change for form submission
            // The value is automatically updated in the select element's name attribute
            console.log(`Member ${index} role updated to: ${selectElement.value}`);
        }
        
        function loadExistingMembers() {
            const membersList = document.getElementById('membersList');
            
            // Check if members are already loaded to prevent duplicates
            if (membersList.children.length > 0) {
                return;
            }
            
            const existingMembers = @json($project->members ?? []);
            
            existingMembers.forEach((member, index) => {
                const memberItem = createMemberItem(member.name, member.email, member.role, memberCount++);
                membersList.appendChild(memberItem);
            });
        }
        
        function loadExistingFiles() {
            const existingFiles = document.getElementById('existingFiles');
            const projectFiles = @json($project->files ?? []);
            
            if (projectFiles.length > 0) {
                existingFiles.innerHTML = '';
                projectFiles.forEach(file => {
                    const fileElement = document.createElement('div');
                    fileElement.className = 'existing-file';
                    fileElement.innerHTML = `
                        <div class="existing-file-info">
                            <i class="fas fa-file file-icon"></i>
                            <span>${file.original_name}</span>
                            <small style="color: var(--text-light); margin-left: 10px;">(${formatFileSize(file.file_size)})</small>
                        </div>
                        <div>
                            <a href="/storage/${file.file_path}" target="_blank" class="btn btn-sm" style="padding: 0.25rem 0.5rem; margin-right: 0.25rem; background: var(--primary); color: white; text-decoration: none; border-radius: 4px;">
                                <i class="fas fa-download"></i>
                            </a>
                            <button type="button" class="remove-file" onclick="removeExistingFile(${file.id}, this)" style="padding: 0.25rem 0.5rem;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                    existingFiles.appendChild(fileElement);
                });
            }
        }
        
        function removeExistingFile(fileId, button) {
            if (confirm('Are you sure you want to delete this file?')) {
                // Add hidden input to mark file for deletion
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'delete_files[]';
                hiddenInput.value = fileId;
                document.getElementById('editProjectForm').appendChild(hiddenInput);
                
                // Remove from display
                button.closest('.existing-file').remove();
            }
        }
        
        // Form validation
        function setupFormValidation() {
            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');
            
            // Since start date is readonly (project creation date), just set min date for deadline
            // Set minimum deadline date to today (can't set deadline in the past)
            const today = new Date().toISOString().split('T')[0];
            endDate.min = today;
            
            // Validate that deadline is not in the past
            endDate.addEventListener('change', function() {
                if (this.value && this.value < today) {
                    alert('Project deadline cannot be in the past.');
                    this.value = '';
                }
            });
        }
        
        // Delete project function
        function deleteProject() {
            if (confirm('Are you sure you want to delete this project? This action cannot be undone.')) {
                // Create a form for DELETE request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("projects.destroy", $project) }}';
                
                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                // Add method spoofing for DELETE
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);
                
                // Submit the form
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleTeamTab();
            loadExistingFiles();
            setupFormValidation();
            
            // Mark initial load as complete after all initialization
            setTimeout(() => {
                isInitialLoad = false;
            }, 100);
            
            // Handle form submission
            const form = document.getElementById('editProjectForm');
            form.addEventListener('submit', function(e) {
                // Let the form submit normally, but after successful submission,
                // the controller should redirect back to projects page with updated data
                
                // Optional: Add loading state
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
                submitBtn.disabled = true;
                
                // Re-enable button after a delay in case of errors
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 3000);
            });
        });
    </script>
</body>
</html>
