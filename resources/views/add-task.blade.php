<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add Task - SimplyPlanned</title>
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

        /* Priority Selection */
        .priority-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .priority-option {
            padding: 1rem;
            border: 2px solid var(--border);
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .priority-option:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(123, 143, 199, 0.15);
        }

        .priority-option.selected {
            border-color: var(--primary);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(123, 143, 199, 0.3);
        }

        .priority-option i {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .priority-option h4 {
            font-size: 1rem;
            margin-bottom: 0.3rem;
            font-weight: 600;
        }

        /* Submit Button */
        .btn-primary {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(123, 143, 199, 0.3);
            width: 100%;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, var(--primary-dark), var(--secondary-dark));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(123, 143, 199, 0.4);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Group Members Styles */
        .btn-add-member {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 15px;
        }

        .btn-add-member:hover {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(123, 143, 199, 0.3);
        }

        .group-member-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            position: relative;
        }

        .group-member-item h4 {
            margin: 0 0 15px 0;
            color: var(--primary);
            font-size: 16px;
        }

        .member-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }

        .btn-remove-member {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #f56565, #e53e3e);
            color: white;
            border: none;
            padding: 10px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(245, 101, 101, 0.3);
            z-index: 10;
        }

        .btn-remove-member:hover {
            background: linear-gradient(135deg, #e53e3e, #c53030);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(245, 101, 101, 0.4);
        }

        .btn-remove-member:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 2px 8px rgba(245, 101, 101, 0.3);
        }

        .btn-remove-member i {
            font-size: 10px;
        }

        /* Subtasks Styles */
        .subtasks-container {
            margin-bottom: 15px;
        }

        .subtask-item {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            position: relative;
            border-left: 4px solid var(--secondary);
        }

        .subtask-item h4 {
            margin: 0 0 15px 0;
            color: var(--primary);
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .subtask-form-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 0.8fr;
            gap: 15px;
            align-items: start;
        }

        /* Solo task subtasks only have 2 columns for deadline */
        .subtask-form-grid.solo-task {
            grid-template-columns: 2fr 1fr 0.8fr;
        }

        /* For group tasks with assignee */
        .subtask-form-grid.group-task {
            grid-template-columns: 2fr 1fr 1fr 0.8fr;
        }

        .subtask-deadline-group {
            display: grid;
            grid-template-columns: 1fr 0.8fr;
            gap: 0.5rem;
            align-items: center;
        }

        .btn-remove-subtask {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #f56565, #e53e3e);
            color: white;
            border: none;
            padding: 10px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(245, 101, 101, 0.3);
            z-index: 10;
        }

        .btn-remove-subtask:hover {
            background: linear-gradient(135deg, #e53e3e, #c53030);
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 4px 15px rgba(245, 101, 101, 0.4);
        }

        .btn-remove-subtask:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 2px 8px rgba(245, 101, 101, 0.3);
        }

        .btn-remove-subtask i {
            font-size: 10px;
        }

        /* File Upload Area */
        .file-upload-area {
            border: 2px dashed var(--light-gray);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            background: var(--accent);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload-area:hover {
            border-color: var(--primary);
            background: rgba(123, 143, 199, 0.1);
        }

        .file-upload-area.dragover {
            border-color: var(--primary);
            background: rgba(123, 143, 199, 0.15);
        }

        .file-upload-area i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .file-upload-area h4 {
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .file-upload-area p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .selected-files {
            margin-top: 1rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .file-tag {
            background: var(--primary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .file-tag .remove-file {
            cursor: pointer;
            font-weight: bold;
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

            .priority-container {
                grid-template-columns: 1fr;
            }

            .member-form-grid {
                grid-template-columns: 1fr;
            }

            .subtask-form-grid {
                grid-template-columns: 1fr;
            }

            .subtask-form-grid.solo-task {
                grid-template-columns: 1fr;
            }
        }

        /* Form note styling */
        .form-note {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-top: 0.5rem;
        }

        /* Success/Error messages */
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }

        .alert-success {
            background: #e8f5e8;
            color: #2e7d32;
        }

        .alert-danger {
            background: #ffebee;
            color: #c62828;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-plus-circle"></i> Add New Task</h1>
            <a href="{{ route('tasks.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Tasks
            </a>
        </div>

        <div class="form-card">
            <div class="form-header">
                <h2>Create Your Task</h2>
                <p>Set up your task details, priority, and deadlines</p>
                
                {{-- Display validation errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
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
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
            </div>

            <div class="form-content">
                <form id="taskForm" method="POST" action="{{ route('tasks.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Basic Information Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="taskTitle" class="form-label">Task Title</label>
                                <input type="text" id="taskTitle" name="title" class="form-control" placeholder="Enter task title" value="{{ old('title') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <div class="datetime-container">
                                    <label for="dueDate" class="form-label">Due Date & Time</label>
                                    <input type="date" id="dueDate" name="due_date" class="form-control" value="{{ old('due_date') }}" required placeholder="DD-MM-YYYY">
                                    <div class="time-input-group">
                                        <label for="dueTime">Time</label>
                                        <input type="time" id="dueTime" name="due_time" class="form-control" value="{{ old('due_time', '23:59') }}">
                                    </div>
                                </div>
                                <div class="form-note">When should this task be completed? (DD-MM-YYYY format)</div>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="taskDescription" class="form-label">Description</label>
                                <textarea id="taskDescription" name="description" class="form-control" placeholder="Describe your task...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Tasks Settings Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-cogs"></i> Task Settings</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-control">
                                    <option value="todo" {{ old('status') == 'todo' ? 'selected' : 'selected' }}>To Do</option>
                                    <option value="in-progress" {{ old('status') == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="taskPriority" class="form-label">Priority</label>
                                <select id="taskPriority" name="priority" class="form-control">
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : 'selected' }}>Medium</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="taskType" class="form-label">Task Type</label>
                                <select id="taskType" name="task_type" class="form-control" onchange="toggleGroupMembers()">
                                    <option value="solo" {{ old('task_type') == 'solo' ? 'selected' : 'selected' }}>Solo Task</option>
                                    <option value="group" {{ old('task_type') == 'group' ? 'selected' : '' }}>Group Task</option>
                                </select>
                                <div class="form-note">Choose if this is an individual or group task</div>
                            </div>
                        </div>
                    </div>

                    <!-- Group Members Section (Hidden by default) -->
                    <div class="form-section" id="group-members-section" style="display: none;">
                        <h3><i class="fas fa-users"></i> Group Setup</h3>
                        
                        <!-- Your Role Section -->
                        <div class="form-group full-width" style="background: #e8f4fd; border-left: 4px solid #2196F3; padding: 20px; margin-bottom: 20px; border-radius: 8px;">
                            <label class="form-label"><i class="fas fa-user-circle"></i> Your Role in this Task</label>
                            <select id="ownerRole" name="owner_role" class="form-control" required>
                                <option value="team_leader" selected>Team Leader</option>
                                <option value="team_member">Team Member</option>
                            </select>
                            <div class="form-note" style="margin-top: 8px; color: #666;">
                                <i class="fas fa-info-circle"></i> As the task registrar, you can choose your role in the team.
                            </div>
                        </div>
                        
                        <!-- Other Team Members -->
                        <h4 style="margin-bottom: 15px; color: var(--primary);"><i class="fas fa-users"></i> Add Other Team Members</h4>
                        <div class="form-note">Add team members for this group task (optional - you can work alone)</div>
                        
                        <div id="group-members-container">
                            <!-- Group members will be added here dynamically -->
                        </div>
                        
                        <button type="button" class="btn-add-member" onclick="addGroupMember()">
                            <i class="fas fa-plus"></i> Add Group Member
                        </button>
                        
                        <div class="form-note" style="margin-top: 15px; color: #666;">
                            <i class="fas fa-lightbulb"></i> <strong>Tip:</strong> You can have multiple Team Leaders in a task for shared responsibility.
                        </div>
                    </div>

                    <!-- Subtasks Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-list-ul"></i> Subtasks</h3>
                        <div class="form-group full-width">
                            <div class="subtasks-container" id="subtasks-container">
                                <!-- Subtasks will be added here dynamically -->
                            </div>
                            <button type="button" class="btn-add-member" onclick="addSubtask()">
                                <i class="fas fa-plus"></i> Add Subtask
                            </button>
                            <div class="form-note" style="margin-top: 15px; color: #666;">
                                <i class="fas fa-lightbulb"></i> <strong>Tip:</strong> Break down your main task into smaller, manageable subtasks with individual due dates.
                            </div>
                        </div>
                    </div>

                    <!-- File Attachments Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-paperclip"></i> File Attachments</h3>
                        <div class="file-upload-area" id="fileUploadArea">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <h4>Drop files here or click to browse</h4>
                            <p>Support for multiple file types</p>
                            <input type="file" id="fileInput" name="attachments[]" multiple style="display: none;">
                        </div>
                        <div class="selected-files" id="selectedFiles"></div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-plus-circle"></i> Create Task
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let selectedFiles = [];

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Set minimum date to today
            const dueDateInput = document.getElementById('dueDate');
            const today = new Date();
            const todayString = today.toISOString().split('T')[0];
            dueDateInput.setAttribute('min', todayString);

            // File upload handlers
            const fileUploadArea = document.getElementById('fileUploadArea');
            const fileInput = document.getElementById('fileInput');

            fileUploadArea.addEventListener('click', () => fileInput.click());
            fileUploadArea.addEventListener('dragover', handleDragOver);
            fileUploadArea.addEventListener('dragleave', handleDragLeave);
            fileUploadArea.addEventListener('drop', handleDrop);
            fileInput.addEventListener('change', handleFileSelect);

            // Load projects
            loadProjects();

            // Initialize group members section based on task type
            toggleGroupMembers();

            // Form submission - Use regular form submission instead of AJAX
            // document.getElementById('taskForm').addEventListener('submit', handleFormSubmit);
        });

        // File handling functions
        function handleDragOver(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.add('dragover');
        }

        function handleDragLeave(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('dragover');
        }

        function handleDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('dragover');
            
            const files = Array.from(e.dataTransfer.files);
            addFiles(files);
        }

        function handleFileSelect(e) {
            const files = Array.from(e.target.files);
            addFiles(files);
        }

        function addFiles(files) {
            files.forEach(file => {
                if (!selectedFiles.find(f => f.name === file.name && f.size === file.size)) {
                    selectedFiles.push(file);
                }
            });
            updateFileDisplay();
        }

        function removeFile(index) {
            selectedFiles.splice(index, 1);
            updateFileDisplay();
        }

        function updateFileDisplay() {
            const container = document.getElementById('selectedFiles');
            container.innerHTML = '';
            
            selectedFiles.forEach((file, index) => {
                const fileTag = document.createElement('div');
                fileTag.className = 'file-tag';
                fileTag.innerHTML = `
                    <span>${file.name}</span>
                    <span class="remove-file" onclick="removeFile(${index})">×</span>
                `;
                container.appendChild(fileTag);
            });
        }

        // Load projects for dropdown
        function loadProjects() {
            // This would typically be an AJAX call to fetch projects
            // For now, we'll leave it empty as it depends on your backend implementation
        }

        // Form submission
        function handleFormSubmit(e) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            
            // Add selected files to form data
            selectedFiles.forEach(file => {
                formData.append('attachments[]', file);
            });

            // Submit the form
            const submitBtn = document.querySelector('.btn-primary');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Task...';

            fetch(e.target.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message or redirect
                    window.location.href = data.redirect || '/tasks';
                } else {
                    // Show error message
                    alert('Error creating task: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error creating task. Please try again.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        }

        // Show notification function
        function showNotification(message, type = 'info') {
            // You can implement a notification system here
            alert(message);
        }

        // Group member management functions
        let memberIndex = 0;

        function toggleGroupMembers() {
            const taskType = document.getElementById('taskType').value;
            const groupMembersSection = document.getElementById('group-members-section');
            const assignedToSelect = document.getElementById('assignedTo');
            const assignedToText = document.getElementById('assignedToText');
            const yourselfOption = document.getElementById('yourselfOption');
            
            if (taskType === 'group') {
                groupMembersSection.style.display = 'block';
                // Show dropdown for group tasks
                assignedToSelect.style.display = 'block';
                assignedToText.style.display = 'none';
                yourselfOption.style.display = 'block';
                
                // Update assignment options
                updateAssignmentOptions();
                
                // Update existing subtasks to show assign-to field
                updateSubtaskLayoutForTaskType();
            } else {
                groupMembersSection.style.display = 'none';
                // Show text input for solo tasks
                assignedToSelect.style.display = 'none';
                assignedToText.style.display = 'block';
                yourselfOption.style.display = 'none';
                
                // Update existing subtasks to hide assign-to field
                updateSubtaskLayoutForTaskType();
            }
        }

        function updateSubtaskLayoutForTaskType() {
            const taskType = document.getElementById('taskType').value;
            const existingSubtasks = document.querySelectorAll('.subtask-item');
            
            existingSubtasks.forEach(subtask => {
                const grid = subtask.querySelector('.subtask-form-grid');
                const assignToGroup = subtask.querySelector('.form-group:last-child');
                
                if (taskType === 'group') {
                    // Remove solo-task class and ensure assign-to field exists
                    grid.classList.remove('solo-task');
                    if (!assignToGroup || !assignToGroup.querySelector('select[name*="assigned_to"]')) {
                        // Add assign-to field if it doesn't exist
                        const assignToDiv = document.createElement('div');
                        assignToDiv.className = 'form-group';
                        assignToDiv.innerHTML = `
                            <label class="form-label">Assign To</label>
                            <select name="subtasks[${Array.from(existingSubtasks).indexOf(subtask)}][assigned_to]" class="form-control subtask-assignment">
                                <option value="">Select assignee</option>
                                <option value="yourself">You (Task Registrar)</option>
                            </select>
                        `;
                        grid.appendChild(assignToDiv);
                    }
                } else {
                    // Add solo-task class and remove assign-to field
                    grid.classList.add('solo-task');
                    if (assignToGroup && assignToGroup.querySelector('select[name*="assigned_to"]')) {
                        assignToGroup.remove();
                    }
                }
            });
            
            if (taskType === 'group') {
                updateSubtaskAssignmentOptions();
            }
        }

        function updateAssignmentOptions() {
            const assignedToSelect = document.getElementById('assignedTo');
            const currentValue = assignedToSelect.value;
            
            // Clear existing options except the default and yourself
            assignedToSelect.innerHTML = `
                <option value="">Select assignee</option>
                <option value="yourself">You (Task Registrar)</option>
            `;
            
            // Add group members to assignment options
            const memberInputs = document.querySelectorAll('input[name*="[name]"]');
            memberInputs.forEach(input => {
                if (input.value.trim()) {
                    const option = document.createElement('option');
                    option.value = input.value.trim();
                    option.textContent = input.value.trim();
                    if (input.value.trim() === currentValue) {
                        option.selected = true;
                    }
                    assignedToSelect.appendChild(option);
                }
            });
        }

        function addGroupMember() {
            const container = document.getElementById('group-members-container');
            const memberDiv = document.createElement('div');
            memberDiv.className = 'group-member-item';
            memberDiv.innerHTML = `
                <h4>Team Member ${memberIndex + 1}</h4>
                <button type="button" class="btn-remove-member" onclick="removeGroupMember(this)">
                    <i class="fas fa-times"></i> Remove
                </button>
                <div class="member-form-grid">
                    <div class="form-group">
                        <label class="form-label">Name *</label>
                        <input type="text" name="group_members[${memberIndex}][name]" class="form-control" placeholder="Member name" required onblur="updateAssignmentOptions(); updateSubtaskAssignmentOptions();">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="group_members[${memberIndex}][email]" class="form-control" placeholder="member@email.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select name="group_members[${memberIndex}][role]" class="form-control" required>
                            <option value="">Select role</option>
                            <option value="team_member">Team Member</option>
                            <option value="team_leader">Team Leader</option>
                        </select>
                    </div>
                </div>
            `;
            container.appendChild(memberDiv);
            memberIndex++;
        }

        function removeGroupMember(button) {
            button.closest('.group-member-item').remove();
            // Update assignment options after removing a member
            setTimeout(updateAssignmentOptions, 100);
            setTimeout(updateSubtaskAssignmentOptions, 100);
        }

        // Subtask management functions
        let subtaskIndex = 0;

        function addSubtask() {
            const container = document.getElementById('subtasks-container');
            const taskType = document.getElementById('taskType').value;
            const subtaskDiv = document.createElement('div');
            subtaskDiv.className = 'subtask-item';
            
            let gridClass = taskType === 'solo' ? 'subtask-form-grid solo-task' : 'subtask-form-grid group-task';
            
            let subtaskContent = `
                <h4><i class="fas fa-check-circle"></i> Subtask ${subtaskIndex + 1}</h4>
                <button type="button" class="btn-remove-subtask" onclick="removeSubtask(this)">
                    <i class="fas fa-times"></i> Remove
                </button>
                <div class="${gridClass}">
                    <div class="form-group">
                        <label class="form-label">Subtask Title *</label>
                        <input type="text" name="subtasks[${subtaskIndex}][title]" class="form-control" placeholder="Enter subtask title" required>
                    </div>`;
            
            // Add assign to field only for group tasks
            if (taskType === 'group') {
                subtaskContent += `
                    <div class="form-group">
                        <label class="form-label">Assign To</label>
                        <select name="subtasks[${subtaskIndex}][assigned_to]" class="form-control subtask-assignment">
                            <option value="">Select assignee</option>
                            <option value="yourself">You (Task Registrar)</option>
                        </select>
                    </div>`;
            }
            
            subtaskContent += `
                    <div class="subtask-deadline-group">
                        <div class="form-group">
                            <label class="form-label">Due Date</label>
                            <input type="date" name="subtasks[${subtaskIndex}][due_date]" class="form-control" min="${new Date().toISOString().split('T')[0]}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Time</label>
                            <input type="time" name="subtasks[${subtaskIndex}][due_time]" class="form-control" value="23:59">
                        </div>
                    </div>
                </div>`;
            
            subtaskDiv.innerHTML = subtaskContent;
            container.appendChild(subtaskDiv);
            
            // Update assignment options for group tasks
            if (taskType === 'group') {
                updateSubtaskAssignmentOptions();
            }
            
            subtaskIndex++;
        }

        function removeSubtask(button) {
            button.closest('.subtask-item').remove();
        }

        function updateSubtaskAssignmentOptions() {
            // Get all group member names
            const memberInputs = document.querySelectorAll('input[name*="group_members"][name*="[name]"]');
            const subtaskSelects = document.querySelectorAll('.subtask-assignment');
            
            subtaskSelects.forEach(select => {
                const currentValue = select.value;
                // Clear and rebuild options
                select.innerHTML = `
                    <option value="">Select assignee</option>
                    <option value="yourself">You (Task Registrar)</option>
                `;
                
                // Add group members
                memberInputs.forEach(input => {
                    if (input.value.trim()) {
                        const option = document.createElement('option');
                        option.value = input.value.trim();
                        option.textContent = input.value.trim();
                        if (input.value.trim() === currentValue) {
                            option.selected = true;
                        }
                        select.appendChild(option);
                    }
                });
            });
        }
    </script>
</body>
