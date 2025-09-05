<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add Project - SimplyPlanned</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #7B8FC7;
            --primary-dark: #6B7FB7;
            --secondary: #A8B2D1;
            --background: #f5f7fc;
            --surface: #ffffff;
            --text: #2d3748;
            --text-light: #718096;
            --border: #e2e8f0;
            --success: #A8B2D1;
            --error: #f56565;
            --accent: #F5E6D3;
            --light-gray: #D4D9E7;
            --gradient-start: #7B8FC7;
            --gradient-mid: #A8B2D1;
            --gradient-end: #F5E6D3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg, var(--gradient-start) 0%, var(--gradient-mid) 50%, #E5E9F2 75%, var(--gradient-end) 100%);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            background: var(--surface);
            padding: 1.5rem 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: var(--primary);
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn:hover {
            background: var(--primary-dark);
        }

        .form-card {
            background: var(--surface);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .form-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .form-content {
            padding: 2rem;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .form-section h3 {
            color: var(--primary);
            font-size: 1.3rem;
            margin-bottom: 1rem;
            border-bottom: 2px solid var(--border);
            padding-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            background: var(--background);
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(123, 143, 199, 0.1);
        }

        /* Date input specific styling for dd-mm-yyyy format indication */
        input[type="date"].form-control {
            position: relative;
            cursor: pointer;
        }

        input[type="date"].form-control::-webkit-calendar-picker-indicator {
            cursor: pointer;
            padding: 5px;
            border-radius: 3px;
        }

        input[type="date"].form-control::-webkit-datetime-edit-text {
            color: #6c757d;
            padding: 2px;
        }

        input[type="date"].form-control::-webkit-datetime-edit-month-field,
        input[type="date"].form-control::-webkit-datetime-edit-day-field,
        input[type="date"].form-control::-webkit-datetime-edit-year-field {
            color: var(--text);
            padding: 2px;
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

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* Project Type Selection */
        .project-type-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .project-type-option {
            padding: 1.5rem;
            border: 2px solid var(--border);
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .project-type-option:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(123, 143, 199, 0.15);
        }

        .project-type-option.selected {
            border-color: var(--primary);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(123, 143, 199, 0.3);
        }

        .project-type-option i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .project-type-option h4 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .project-type-option p {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Dynamic Sections */
        .hidden {
            display: none;
        }

        .members-container, .tasks-container {
            border: 2px dashed var(--light-gray);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1rem 0;
            background: var(--accent);
        }

        .member-item, .task-item {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 0.8fr auto;
            gap: 1rem;
            align-items: center;
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            border-left: 3px solid var(--primary);
        }

        .task-deadline-group {
            display: grid;
            grid-template-columns: 1fr 0.8fr;
            gap: 0.5rem;
            align-items: center;
        }

        .member-name-display, .member-email-display, .member-role-display {
            padding: 0.75rem;
            background: #f8f9fa;
            border-radius: 6px;
            border: 1px solid var(--border);
            font-size: 14px;
        }

        .member-item input, .member-item select, .task-item input, .task-item select {
            padding: 0.75rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        .member-item input:focus, .member-item select:focus, .task-item input:focus, .task-item select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(123, 152, 214, 0.1);
        }

        /* Ensure select elements look like dropdowns */
        .member-role {
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .add-btn, .remove-btn {
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
        }

        .add-member-form {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .add-member-form input,
        .add-member-form select {
            padding: 0.75rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        .add-member-form input:focus,
        .add-member-form select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(123, 152, 214, 0.1);
        }

        .add-member-form input[type="text"] {
            flex: 2;
        }

        .add-member-form input[type="email"] {
            flex: 2;
        }

        .add-member-form select {
            flex: 1;
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .add-btn {
            background: #48bb78;
            color: white;
            margin-top: 1rem;
        }

        .add-btn:hover {
            background: #38a169;
            transform: translateY(-1px);
        }

        .btn-success {
            background: #48bb78;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-success:hover {
            background: #38a169;
            transform: translateY(-1px);
        }

        .remove-btn {
            background: var(--error);
            color: white;
            width: 40px;
            height: 40px;
            padding: 0;
        }

        .remove-btn:hover {
            background: #dc2626;
            transform: scale(1.1);
        }

        /* Form Actions */
        .action-buttons {
            padding: 0 2rem 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: flex-end;
            border-top: 2px solid var(--border);
            padding-top: 2rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-secondary {
            background: var(--accent);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(123, 143, 199, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, var(--primary-dark), var(--secondary-dark));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(123, 143, 199, 0.4);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Notification System */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 20px;
            border-radius: 12px;
            color: white;
            font-weight: 500;
            z-index: 10000;
            opacity: 0;
            transform: translateX(100px);
            transition: all 0.3s ease;
        }

        .notification.show {
            opacity: 1;
            transform: translateX(0);
        }

        .notification.success {
            background: linear-gradient(135deg, var(--success), var(--primary));
        }

        .notification.error {
            background: linear-gradient(135deg, var(--error), #dc2626);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .project-type-container {
                grid-template-columns: 1fr;
            }

            .member-item, .task-item {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }

            .action-buttons {
                flex-direction: column;
            }
        }

        /* File Upload Styles */
        .file-upload-area {
            border: 2px dashed var(--light-gray);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background: var(--accent);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .file-upload-area:hover {
            border-color: var(--primary);
            background: #f0f4ff;
        }

        .file-upload-area.dragover {
            border-color: var(--primary);
            background: #e6f3ff;
            transform: scale(1.02);
        }

        .file-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload-content {
            pointer-events: none;
        }

        .file-upload-content i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
            display: block;
        }

        .file-upload-content p {
            font-size: 1.1rem;
            color: var(--text);
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .file-upload-content small {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .file-list {
            margin-top: 1rem;
        }

        .file-item-preview {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .file-item-preview:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex: 1;
        }

        .file-icon {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: white;
        }

        .file-icon.pdf { background: #dc3545; }
        .file-icon.doc { background: #007bff; }
        .file-icon.image { background: #28a745; }
        .file-icon.zip { background: #6f42c1; }
        .file-icon.default { background: var(--text-light); }

        .file-details h4 {
            margin: 0;
            font-size: 0.9rem;
            color: var(--text);
            font-weight: 600;
        }

        .file-details small {
            color: var(--text-light);
            font-size: 0.8rem;
        }

        .file-remove {
            background: var(--error);
            color: white;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .file-remove:hover {
            background: #dc2626;
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-plus-circle"></i> Add New Project</h1>
            <a href="{{ route('projects') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Projects
            </a>
        </div>

        <div class="form-card">
            <div class="form-header">
                <h2>Create Your Project</h2>
                <p>Set up your project details, tasks, and team members</p>
                
                {{-- Display validation errors --}}
                @if ($errors->any())
                    <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin: 15px 0;">
                        <h4>Please fix the following errors:</h4>
                        <ul style="margin: 10px 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                {{-- Display success message --}}
                @if (session('success'))
                    <div style="background: #e8f5e8; color: #2e7d32; padding: 15px; border-radius: 8px; margin: 15px 0;">
                        {{ session('success') }}
                    </div>
                @endif
            </div>

            <div class="form-content">
                <form id="projectForm" method="POST" action="{{ route('projects.create') }}" enctype="multipart/form-data">
                    @csrf
                    <!-- Basic Information Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="projectName" class="form-label">Project Name</label>
                                <input type="text" id="projectName" name="name" class="form-control" placeholder="Enter project name" value="{{ old('name') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <div class="datetime-container">
                                    <label for="projectDeadline" class="form-label">Project Deadline</label>
                                    <input type="date" id="projectDeadline" name="project_deadline" class="form-control" value="{{ old('project_deadline') }}" required placeholder="DD-MM-YYYY">
                                    <div class="time-input-group">
                                        <label for="projectDeadlineTime">Time</label>
                                        <input type="time" id="projectDeadlineTime" name="project_deadline_time" class="form-control" value="{{ old('project_deadline_time', '23:59') }}">
                                    </div>
                                </div>
                                <small class="form-text text-muted"><i class="fas fa-info-circle"></i> Note: Project start date will be set to today ({{ now()->format('j M Y') }}) when you create the project.</small>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="projectDescription" class="form-label">Description</label>
                                <textarea id="projectDescription" name="description" class="form-control" placeholder="Describe your project...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Project Type Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-users"></i> Project Type</h3>
                        <div class="project-type-container">
                            <div class="project-type-option" id="soloOption" onclick="selectProjectType('solo')">
                                <i class="fas fa-user"></i>
                                <h4>Solo Project</h4>
                                <p>Work on this project by yourself</p>
                            </div>
                            <div class="project-type-option" id="groupOption" onclick="selectProjectType('group')">
                                <i class="fas fa-users"></i>
                                <h4>Group Project</h4>
                                <p>Collaborate with team members</p>
                            </div>
                        </div>
                        <input type="hidden" id="projectType" name="project_type" value="{{ old('project_type') }}">
                    </div>

                    <!-- Team Members Section -->
                    <div id="groupFields" class="hidden">
                        <div class="form-section">
                            <h3><i class="fas fa-user-friends"></i> Team Setup</h3>
                            
                            <!-- Your Role Section -->
                            <div class="form-group full-width" style="background: #e8f4fd; border-left-color: #2196F3;">
                                <label class="form-label"><i class="fas fa-user-circle"></i> Your Role in this Project</label>
                                <select id="ownerRole" name="owner_role" class="form-control" required>
                                    <option value="Team Leader" selected>Team Leader</option>
                                    <option value="Team Member">Team Member</option>
                                </select>
                                <small class="form-text text-muted" style="margin-top: 8px; color: #666;">
                                    <i class="fas fa-info-circle"></i> As the project creator, you can choose your role in the team.
                                </small>
                            </div>
                            
                            <!-- Other Team Members -->
                            <h4 style="margin-top: 1.5rem; margin-bottom: 1rem; color: var(--primary);"><i class="fas fa-users"></i> Add Other Team Members</h4>
                            
                            <div id="membersList">
                                <!-- Added members will be displayed here -->
                            </div>
                            
                            <div class="add-member-form">
                                <input type="text" id="memberName" placeholder="Member Name" class="form-control" style="flex: 2;">
                                <input type="email" id="memberEmail" placeholder="Member Email" class="form-control" style="flex: 2;">
                                <select id="memberRole" class="form-control" style="flex: 1;">
                                    <option value="Team Member" selected>Team Member</option>
                                    <option value="Team Leader">Team Leader</option>
                                </select>
                                <button type="button" class="btn-success" onclick="addMember()">
                                    <i class="fas fa-plus"></i> Add
                                </button>
                            </div>
                            
                            <small class="form-text text-muted" style="margin-top: 1rem; color: #666;">
                                <i class="fas fa-lightbulb"></i> <strong>Tip:</strong> You can have multiple Team Leaders in a project for shared responsibility.
                            </small>
                        </div>
                    </div>

                    <!-- Tasks Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-tasks"></i> Project Tasks</h3>
                        <div class="tasks-container" id="tasksContainer">
                            <div class="task-item">
                                <input type="text" name="task_name[]" placeholder="Task Name" class="task-name">
                                <select name="task_assignee[]" class="task-assignee hidden">
                                    <option value="">Assign to</option>
                                </select>
                                <div class="task-deadline-group">
                                    <input type="date" name="task_deadline[]" class="task-deadline" placeholder="Optional deadline">
                                    <input type="time" name="task_deadline_time[]" class="task-deadline-time" value="23:59">
                                </div>
                                <button type="button" class="remove-btn" onclick="removeTask(this)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="add-btn" onclick="addTask()">
                            <i class="fas fa-plus"></i> Add Task
                        </button>
                    </div>

                    <!-- Project Files Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-paperclip"></i> Project Files</h3>
                        <div class="form-group full-width">
                            <label for="projectFiles" class="form-label">Upload Files</label>
                            <div class="file-upload-area" id="fileUploadArea">
                                <input type="file" id="projectFiles" name="project_files[]" class="file-input" multiple accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif,.zip,.rar">
                                <div class="file-upload-content">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p>Drag and drop files here or click to browse</p>
                                    <small>Supported formats: PDF, DOC, DOCX, TXT, Images, ZIP, RAR (Max 5MB per file)</small>
                                </div>
                            </div>
                            <div id="fileList" class="file-list"></div>
                        </div>
                    </div>

                    <!-- Project Settings Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-cogs"></i> Project Settings</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="projectStatus" class="form-label">Status</label>
                                <select id="projectStatus" name="project_status" class="form-control" required>
                                    <option value="todo" {{ old('project_status') == 'todo' ? 'selected' : 'selected' }}>To Do</option>
                                    <option value="in-progress" {{ old('project_status') == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ old('project_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="projectPriority" class="form-label">Priority</label>
                                <select id="projectPriority" name="project_priority" class="form-control" required>
                                    <option value="high" {{ old('project_priority') == 'high' ? 'selected' : '' }}>High</option>
                                    <option value="medium" {{ old('project_priority') == 'medium' ? 'selected' : 'selected' }}>Medium</option>
                                    <option value="low" {{ old('project_priority') == 'low' ? 'selected' : '' }}>Low</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('projects') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" form="projectForm" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Project
                </button>
            </div>
        </div>
    </div>

    <!-- Notification Container -->
    <div id="notification" class="notification"></div>

    <script>
        // Project type selection
        function selectProjectType(type) {
            document.getElementById('projectType').value = type;
            
            // Update UI
            document.querySelectorAll('.project-type-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            if (type === 'solo') {
                document.getElementById('soloOption').classList.add('selected');
                document.getElementById('groupFields').classList.add('hidden');
                // Hide assignee dropdowns
                document.querySelectorAll('.task-assignee').forEach(select => {
                    select.classList.add('hidden');
                });
            } else if (type === 'group') {
                document.getElementById('groupOption').classList.add('selected');
                document.getElementById('groupFields').classList.remove('hidden');
                // Show assignee dropdowns
                document.querySelectorAll('.task-assignee').forEach(select => {
                    select.classList.remove('hidden');
                });
                // Update task assignees to include yourself and any team members
                updateTaskAssignees();
            }
        }

        // Member management
        function addMember() {
            const memberName = document.getElementById('memberName').value.trim();
            const memberEmail = document.getElementById('memberEmail').value.trim();
            const memberRole = document.getElementById('memberRole').value;

            if (!memberName || !memberEmail) {
                alert('Please fill in both member name and email');
                return;
            }

            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(memberEmail)) {
                alert('Please enter a valid email address');
                return;
            }

            const membersList = document.getElementById('membersList');
            
            // Create display element
            const memberDiv = document.createElement('div');
            memberDiv.className = 'member-item';
            memberDiv.innerHTML = `
                <span class="member-name-display">${memberName}</span>
                <span class="member-email-display">${memberEmail}</span>
                <span class="member-role-display">${memberRole}</span>
                <button type="button" class="remove-btn" onclick="removeMember(this)">
                    <i class="fas fa-times"></i>
                </button>
                <input type="hidden" name="member_name[]" value="${memberName}">
                <input type="hidden" name="member_email[]" value="${memberEmail}">
                <input type="hidden" name="member_role[]" value="${memberRole}">
            `;
            
            membersList.appendChild(memberDiv);

            // Clear the form
            document.getElementById('memberName').value = '';
            document.getElementById('memberEmail').value = '';
            document.getElementById('memberRole').value = 'Team Member';

            updateTaskAssignees();
        }

        function removeMember(button) {
            button.parentElement.remove();
            updateTaskAssignees();
        }

        // Task management
        function addTask() {
            const container = document.getElementById('tasksContainer');
            const taskDiv = document.createElement('div');
            taskDiv.className = 'task-item';
            
            const projectType = document.getElementById('projectType').value;
            const assigneeSelect = projectType === 'group' ? '' : 'hidden';
            
            taskDiv.innerHTML = `
                <input type="text" name="task_name[]" placeholder="Task Name" class="task-name">
                <select name="task_assignee[]" class="task-assignee ${assigneeSelect}">
                    <option value="">Assign to</option>
                </select>
                <div class="task-deadline-group">
                    <input type="date" name="task_deadline[]" class="task-deadline" placeholder="Optional deadline">
                    <input type="time" name="task_deadline_time[]" class="task-deadline-time" value="23:59">
                </div>
                <button type="button" class="remove-btn" onclick="removeTask(this)">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(taskDiv);
            
            // If it's a group project, populate the assignee options
            if (projectType === 'group') {
                updateTaskAssignees();
            }
        }

        function removeTask(button) {
            button.parentElement.remove();
        }

        // Update task assignee options
        function updateTaskAssignees() {
            // Get team member names from both display elements and hidden inputs
            const memberInputs = document.querySelectorAll('input[name="member_name[]"]');
            const members = Array.from(memberInputs).map(input => input.value.trim()).filter(name => name);
            
            // Add yourself as an option (you're always part of the team)
            const ownerName = "You (Project Registrar)";
            
            const assigneeSelects = document.querySelectorAll('.task-assignee');
            
            assigneeSelects.forEach(select => {
                const currentValue = select.value;
                select.innerHTML = '<option value="">Assign to</option>';
                
                // Add yourself first
                const ownerOption = document.createElement('option');
                ownerOption.value = ownerName;
                ownerOption.textContent = ownerName;
                if (ownerName === currentValue) {
                    ownerOption.selected = true;
                }
                select.appendChild(ownerOption);
                
                // Add other team members
                members.forEach(member => {
                    const option = document.createElement('option');
                    option.value = member;
                    option.textContent = member;
                    if (member === currentValue) {
                        option.selected = true;
                    }
                    select.appendChild(option);
                });
            });
        }

        // Notification system
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = `notification ${type}`;
            
            setTimeout(() => notification.classList.add('show'), 100);
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Form submission
        document.getElementById('projectForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            console.log('Form submitted!'); // Debug log
            console.log('Current URL:', window.location.href);
            console.log('Form element:', this);
            
            // Add visual feedback immediately
            const submitBtn = document.querySelector('button[form="projectForm"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking...';
            
            // Check authentication first
            try {
                console.log('Checking authentication...');
                const authCheck = await fetch('/test-auth');
                const authData = await authCheck.json();
                console.log('Auth status:', authData);
                
                if (!authData.authenticated) {
                    showNotification('You must be logged in to create a project. Redirecting to login...', 'error');
                    setTimeout(() => {
                        window.location.href = '/login?redirect=' + encodeURIComponent(window.location.pathname);
                    }, 2000);
                    return;
                }
                
                console.log('User authenticated:', authData.user);
            } catch (error) {
                console.error('Auth check failed:', error);
                showNotification('Authentication check failed. Please try logging in again.', 'error');
                setTimeout(() => {
                    window.location.href = '/login';
                }, 2000);
                return;
            }
            
            // Get form values
            const projectName = document.getElementById('projectName').value.trim();
            const projectDescription = document.getElementById('projectDescription').value.trim();
            const projectType = document.getElementById('projectType').value;
            const projectStatus = document.getElementById('projectStatus').value;
            const projectPriority = document.getElementById('projectPriority').value;
            const projectDeadline = document.getElementById('projectDeadline').value;
            
            console.log('Form data:', { // Debug log
                projectName,
                projectDescription,
                projectType,
                projectStatus,
                projectPriority,
                projectDeadline,
                filesCount: selectedFiles.length
            });
            
            // Validation
            if (!projectName) {
                showNotification('Please enter a project name', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return;
            }
            
            if (!projectType) {
                showNotification('Please select a project type', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return;
            }
            
            if (!projectDeadline) {
                showNotification('Please set a project deadline', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                return;
            }
            
            // Validate group project setup
            if (projectType === 'group') {
                const ownerRole = document.getElementById('ownerRole').value;
                if (!ownerRole) {
                    showNotification('Please select your role in the project', 'error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    return;
                }
                
                const memberNameInputs = Array.from(document.querySelectorAll('input[name="member_name[]"]'));
                const memberEmailInputs = Array.from(document.querySelectorAll('input[name="member_email[]"]'));
                
                // Validate existing member entries (if any)
                for (let i = 0; i < memberNameInputs.length; i++) {
                    if (!memberNameInputs[i].value.trim() || !memberEmailInputs[i].value.trim()) {
                        showNotification('Please ensure all member names and emails are filled in, or remove empty entries', 'error');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                        return;
                    }
                }
            }
            
            // Validate tasks - only check if task names are provided
            const taskNames = Array.from(document.querySelectorAll('.task-name'));
            const taskDeadlines = Array.from(document.querySelectorAll('.task-deadline'));
            
            // Note: Task deadlines are now optional
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
            
            try {
                // Use FormData for file uploads
                const formData = new FormData();
                
                // Add basic project data
                formData.append('name', projectName);
                formData.append('description', projectDescription);
                formData.append('start_date', new Date().toISOString().split('T')[0]);
                
                // Combine date and time for project deadline
                const projectDeadlineTime = document.getElementById('projectDeadlineTime').value;
                const projectEndDateTime = projectDeadlineTime ? `${projectDeadline} ${projectDeadlineTime}` : `${projectDeadline} 23:59`;
                formData.append('end_date', projectEndDateTime);
                formData.append('status', projectStatus);
                formData.append('priority', projectPriority);
                formData.append('type', projectType);
                
                // Add owner role for group projects
                if (projectType === 'group') {
                    const ownerRole = document.getElementById('ownerRole').value;
                    formData.append('owner_role', ownerRole);
                }
                
                // Add files
                selectedFiles.forEach((file, index) => {
                    formData.append(`project_files[${index}]`, file);
                });
                
                // Collect tasks
                const taskNames = Array.from(document.querySelectorAll('.task-name'));
                const taskDeadlines = Array.from(document.querySelectorAll('.task-deadline'));
                const taskDeadlineTimes = Array.from(document.querySelectorAll('.task-deadline-time'));
                const taskAssignees = Array.from(document.querySelectorAll('.task-assignee'));
                
                taskNames.forEach((taskInput, index) => {
                    if (taskInput.value.trim()) {
                        formData.append(`tasks[${index}][title]`, taskInput.value.trim());
                        formData.append(`tasks[${index}][description]`, '');
                        formData.append(`tasks[${index}][status]`, 'todo');
                        formData.append(`tasks[${index}][priority]`, 'medium');
                        
                        // Combine date and time for due_date
                        const taskDate = taskDeadlines[index].value;
                        const taskTime = taskDeadlineTimes[index].value;
                        if (taskDate) {
                            const dueDateTime = taskTime ? `${taskDate} ${taskTime}` : `${taskDate} 23:59`;
                            formData.append(`tasks[${index}][due_date]`, dueDateTime);
                        }
                        
                        if (projectType === 'group' && taskAssignees[index]) {
                            formData.append(`tasks[${index}][assigned_to]`, taskAssignees[index].value);
                        }
                    }
                });
                
                // Collect team members for group projects
                if (projectType === 'group') {
                    const memberNameInputs = document.querySelectorAll('input[name="member_name[]"]');
                    const memberEmailInputs = document.querySelectorAll('input[name="member_email[]"]');
                    const memberRoleInputs = document.querySelectorAll('input[name="member_role[]"]');
                    
                    for (let i = 0; i < memberNameInputs.length; i++) {
                        const memberName = memberNameInputs[i].value.trim();
                        const memberEmail = memberEmailInputs[i].value.trim();
                        const memberRole = memberRoleInputs[i].value.trim();
                        
                        if (memberName && memberEmail) {
                            formData.append(`members[${i}][name]`, memberName);
                            formData.append(`members[${i}][email]`, memberEmail);
                            formData.append(`members[${i}][role]`, memberRole || 'Team Member');
                        }
                    }
                }
                
                console.log('Sending request to API...');
                console.log('Files to upload:', selectedFiles.length);
                console.log('CSRF token:', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                
                const response = await fetch('/api/projects', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });
                
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                console.log('Response ok:', response.ok);
                
                if (!response.ok) {
                    // Handle different types of errors
                    if (response.status === 401) {
                        showNotification('You must be logged in to create a project', 'error');
                        setTimeout(() => {
                            window.location.href = '/login';
                        }, 2000);
                        return;
                    } else if (response.status === 419) {
                        showNotification('Session expired. Please refresh the page and try again.', 'error');
                        return;
                    }
                }
                
                const data = await response.json();
                console.log('Response data:', data);
                
                if (response.ok && (data.success || data.id)) {
                    showNotification('Project created successfully! Redirecting...', 'success');
                    console.log('Project created:', data);
                    
                    // Wait a bit then redirect to projects page
                    setTimeout(() => {
                        console.log('Redirecting to projects page...');
                        window.location.href = '{{ route("projects") }}';
                    }, 1500);
                } else {
                    console.error('Server error:', data);
                    let errorMessage = data.message || data.error || 'Failed to create project';
                    if (data.errors) {
                        console.error('Validation errors:', data.errors);
                        // Show first validation error
                        const firstError = Object.values(data.errors)[0];
                        if (Array.isArray(firstError)) {
                            errorMessage = firstError[0];
                        }
                    }
                    showNotification(errorMessage, 'error');
                }
            } catch (error) {
                console.error('Network error:', error);
                showNotification('An error occurred while creating the project: ' + error.message, 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });

        // Set minimum date to today
        document.getElementById('projectDeadline').min = new Date().toISOString().split('T')[0];
        
        // Set default deadline to 30 days from now (matching dd-mm-yyyy format expectation)
        const defaultDate = new Date();
        defaultDate.setDate(defaultDate.getDate() + 30);
        const defaultDateString = defaultDate.toISOString().split('T')[0];
        document.getElementById('projectDeadline').value = defaultDateString;
        
        // Add visual indication of date format expectation
        const deadlineInput = document.getElementById('projectDeadline');
        deadlineInput.addEventListener('focus', function() {
            if (!this.value) {
                // Show placeholder behavior for dd-mm-yyyy format
                this.style.color = '#6c757d';
            }
        });
        
        deadlineInput.addEventListener('blur', function() {
            this.style.color = '';
        });

        // File Upload Functionality
        let selectedFiles = [];

        const fileUploadArea = document.getElementById('fileUploadArea');
        const fileInput = document.getElementById('projectFiles');
        const fileList = document.getElementById('fileList');

        // File upload area click
        fileUploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        // Highlight drop area when dragging over it
        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, unhighlight, false);
        });

        // Handle dropped files
        fileUploadArea.addEventListener('drop', handleDrop, false);

        // Handle file input change
        fileInput.addEventListener('change', function(e) {
            handleFiles(e.target.files);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight(e) {
            fileUploadArea.classList.add('dragover');
        }

        function unhighlight(e) {
            fileUploadArea.classList.remove('dragover');
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }

        function handleFiles(files) {
            [...files].forEach(processFile);
            updateFileInput();
        }

        function processFile(file) {
            // Check file size (5MB limit)
            if (file.size > 5 * 1024 * 1024) {
                showNotification(`File "${file.name}" is too large. Maximum size is 5MB.`, 'error');
                return;
            }

            // Check if file already exists
            if (selectedFiles.some(f => f.name === file.name && f.size === file.size)) {
                showNotification(`File "${file.name}" is already selected.`, 'error');
                return;
            }

            selectedFiles.push(file);
            displayFile(file);
        }

        function displayFile(file) {
            const fileDiv = document.createElement('div');
            fileDiv.className = 'file-item-preview';
            
            const fileExtension = file.name.split('.').pop().toLowerCase();
            let iconClass = 'default';
            let iconSymbol = 'fas fa-file';
            
            if (['pdf'].includes(fileExtension)) {
                iconClass = 'pdf';
                iconSymbol = 'fas fa-file-pdf';
            } else if (['doc', 'docx'].includes(fileExtension)) {
                iconClass = 'doc';
                iconSymbol = 'fas fa-file-word';
            } else if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension)) {
                iconClass = 'image';
                iconSymbol = 'fas fa-file-image';
            } else if (['zip', 'rar'].includes(fileExtension)) {
                iconClass = 'zip';
                iconSymbol = 'fas fa-file-archive';
            }
            
            fileDiv.innerHTML = `
                <div class="file-info">
                    <div class="file-icon ${iconClass}">
                        <i class="${iconSymbol}"></i>
                    </div>
                    <div class="file-details">
                        <h4>${file.name}</h4>
                        <small>${formatFileSize(file.size)}</small>
                    </div>
                </div>
                <button type="button" class="file-remove" onclick="removeFile('${file.name}', ${file.size})">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            fileList.appendChild(fileDiv);
        }

        function removeFile(fileName, fileSize) {
            selectedFiles = selectedFiles.filter(f => !(f.name === fileName && f.size === fileSize));
            updateFileInput();
            renderFileList();
        }

        function renderFileList() {
            fileList.innerHTML = '';
            selectedFiles.forEach(file => displayFile(file));
        }

        function updateFileInput() {
            // Create a new DataTransfer object to update the file input
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            fileInput.files = dt.files;
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Debug: Add click listener to the button as well
        document.querySelector('button[form="projectForm"]').addEventListener('click', function(e) {
            console.log('Create Project button clicked!');
        });
        
        // Debug: Check if form exists
        console.log('Project form element:', document.getElementById('projectForm'));
        console.log('Create button element:', document.querySelector('button[form="projectForm"]'));
    </script>
</body>
</html>
