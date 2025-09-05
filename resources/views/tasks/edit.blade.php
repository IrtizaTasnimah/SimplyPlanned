<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit {{ $task->title }} - Task Manager</title>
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
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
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
        
        .form-control.textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .form-row-triple {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(130, 148, 196, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.4);
        }
        
        .btn-secondary {
            background: var(--surface);
            color: var(--text);
            border: 2px solid var(--border);
        }
        
        .btn-secondary:hover {
            background: var(--border);
        }
        
        .btn-danger {
            background: var(--danger);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
        }
        
        .section-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .subtask-item, .member-item {
            background: var(--surface);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 1rem;
            border: 1px solid var(--border);
            position: relative;
        }
        
        .subtask-content, .member-content {
            padding-right: 60px; /* Add space for the remove button */
        }
        
        .subtask-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .subtask-deadline-group {
            display: grid;
            grid-template-columns: 1fr 0.8fr;
            gap: 0.5rem;
            align-items: center;
        }
        
        .remove-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f56565, #e53e3e);
            color: white;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(245, 101, 101, 0.3);
            z-index: 10;
        }
        
        .remove-btn:hover {
            background: linear-gradient(135deg, #e53e3e, #c53030);
            transform: translateY(-2px) scale(1.1);
            box-shadow: 0 4px 15px rgba(245, 101, 101, 0.4);
        }

        .remove-btn:active {
            transform: translateY(0) scale(0.95);
            box-shadow: 0 2px 8px rgba(245, 101, 101, 0.3);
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

        .group-member-item {
            background: var(--surface);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border: 1px solid var(--border);
            position: relative;
        }

        .group-member-item h4 {
            margin: 0 0 15px 0;
            color: var(--primary);
            font-size: 16px;
            padding-right: 60px; /* Add space for the remove button */
        }

        .member-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }
        
        .add-btn {
            background: var(--success);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }
        
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        
        .alert-success {
            background: linear-gradient(135deg, var(--success) 0%, #27ae60 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }
        
        .alert-error {
            background: linear-gradient(135deg, var(--danger) 0%, #c0392b 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        
        .project-info {
            background: var(--accent);
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .form-row, .form-row-triple {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .subtask-meta {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="{{ route('tasks.show', $task) }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Task
            </a>
            <h1 class="page-title">Edit Task</h1>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                {{ session('success') }}
            </div>
        @endif
        
        @if(isset($currentUserRole))
        <div class="alert" style="background: rgba(130, 148, 196, 0.1); color: var(--primary); border: 1px solid rgba(130, 148, 196, 0.3); margin-bottom: 1rem; padding: 1rem 1.5rem; border-radius: 10px; font-weight: 500;">
            <i class="fas fa-user-shield" style="margin-right: 8px;"></i>
            <strong>Your Role:</strong> {{ $currentUserRole }} 
            @if($currentUserRole === 'Team Leader' || $currentUserRole === 'Task Owner')
                - You have full editing permissions for this task.
            @else
                - Only Team Leaders can edit this task.
            @endif
        </div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>
                Please fix the following errors:
                <ul style="margin-top: 0.5rem; margin-left: 1rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('tasks.update', $task) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-card">
                <h2 class="section-title">
                    <i class="fas fa-tasks"></i>
                    Task Information
                </h2>
                
                @if($task->project)
                <div class="project-info">
                    <i class="fas fa-project-diagram"></i>
                    <strong>Part of project:</strong> 
                    <a href="{{ route('projects.show', $task->project) }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">
                        {{ $task->project->name }}
                    </a>
                </div>
                @endif
                
                <div class="form-group">
                    <label for="title" class="form-label">Task Title *</label>
                    <input type="text" id="title" name="title" class="form-control" 
                           value="{{ old('title', $task->title) }}" required>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control textarea" 
                              placeholder="Describe the task details...">{{ old('description', $task->description) }}</textarea>
                </div>
                
                <div class="form-row-triple">
                    <div class="form-group">
                        <label for="task_type" class="form-label">Task Type *</label>
                        <select id="task_type" name="task_type" class="form-control" required>
                            <option value="solo" {{ old('task_type', $task->task_type) == 'solo' ? 'selected' : '' }}>Solo</option>
                            <option value="group" {{ old('task_type', $task->task_type) == 'group' ? 'selected' : '' }}>Group</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="priority" class="form-label">Priority *</label>
                        <select id="priority" name="priority" class="form-control" required>
                            <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status" class="form-label">Status *</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="todo" {{ old('status', $task->status) == 'todo' ? 'selected' : '' }}>To Do</option>
                            <option value="in-progress" {{ old('status', $task->status) == 'in-progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="datetime-container">
                        <label for="due_date" class="form-label">Due Date & Time</label>
                        <input type="date" id="due_date" name="due_date" class="form-control" 
                               value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
                        <div class="time-input-group">
                            <label for="due_time">Time</label>
                            <input type="time" id="due_time" name="due_time" class="form-control" 
                                   value="{{ old('due_time', $task->due_date ? $task->due_date->format('H:i') : '23:59') }}">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Group Members Section -->
            <div class="form-card" id="group-members-section" style="{{ old('task_type', $task->task_type) == 'group' ? '' : 'display: none;' }}">
                <h2 class="section-title">
                    <i class="fas fa-users"></i>
                    Group Members
                </h2>
                
                <div id="group-members-container">
                    @if($task->group_members && count($task->group_members) > 0)
                        @foreach($task->group_members as $index => $member)
                        <div class="group-member-item">
                            <h4>Team Member {{ $index + 1 }}</h4>
                            <button type="button" class="btn-remove-member" onclick="removeGroupMember(this)">
                                <i class="fas fa-times"></i> Remove
                            </button>
                            <div class="member-form-grid">
                                <div class="form-group">
                                    <label class="form-label">Name *</label>
                                    <input type="text" name="group_members[{{ $index }}][name]" class="form-control" 
                                           placeholder="Member name" 
                                           value="{{ is_array($member) ? ($member['name'] ?? '') : $member }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="group_members[{{ $index }}][email]" class="form-control" 
                                           placeholder="member@email.com" 
                                           value="{{ is_array($member) ? ($member['email'] ?? '') : '' }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Role *</label>
                                    <select name="group_members[{{ $index }}][role]" class="form-control" required>
                                        <option value="">Select role</option>
                                        <option value="team_member" {{ is_array($member) && ($member['role'] ?? '') === 'team_member' ? 'selected' : '' }}>Team Member</option>
                                        <option value="team_leader" {{ is_array($member) && ($member['role'] ?? '') === 'team_leader' ? 'selected' : '' }}>Team Leader</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
                
                <button type="button" class="add-btn" onclick="addMember()">
                    <i class="fas fa-plus"></i> Add Member
                </button>
            </div>
            
            <!-- Subtasks Section -->
            <div class="form-card">
                <h2 class="section-title">
                    <i class="fas fa-list-check"></i>
                    Subtasks
                </h2>
                
                <div id="subtasks-container">
                    @if($task->subtasks && count($task->subtasks) > 0)
                        @foreach($task->subtasks as $index => $subtask)
                        <div class="subtask-item">
                            <div class="subtask-content">
                                <input type="text" name="subtasks[{{ $index }}][title]" class="form-control" 
                                       value="{{ $subtask['name'] ?? $subtask['title'] ?? '' }}" 
                                       placeholder="Subtask title" required>
                                <div class="subtask-meta">
                                    <div class="subtask-deadline-group">
                                        <div class="form-group">
                                            @if(isset($subtask['due_date']))
                                            <input type="date" name="subtasks[{{ $index }}][due_date]" class="form-control" 
                                                   value="{{ \Carbon\Carbon::parse($subtask['due_date'])->format('Y-m-d') }}" 
                                                   style="margin-top: 0.5rem;">
                                            @else
                                            <input type="date" name="subtasks[{{ $index }}][due_date]" class="form-control" 
                                                   style="margin-top: 0.5rem;">
                                            @endif
                                        </div>
                                        <div class="form-group">
                                            @if(isset($subtask['due_date']))
                                            <input type="time" name="subtasks[{{ $index }}][due_time]" class="form-control" 
                                                   value="{{ \Carbon\Carbon::parse($subtask['due_date'])->format('H:i') }}" 
                                                   style="margin-top: 0.5rem;">
                                            @else
                                            <input type="time" name="subtasks[{{ $index }}][due_time]" class="form-control" 
                                                   value="23:59" style="margin-top: 0.5rem;">
                                            @endif
                                        </div>
                                    </div>
                                    <!-- Assignment field - dropdown for group tasks, text input for solo -->
                                    @if($task->task_type === 'group' && $task->group_members && count($task->group_members) > 0)
                                        <select name="subtasks[{{ $index }}][assigned_to]" class="form-control" style="margin-top: 0.5rem;">
                                            <option value="">Select team member (optional)</option>
                                            @foreach($task->group_members as $member)
                                                @php
                                                    $memberName = is_array($member) && isset($member['name']) ? $member['name'] : (is_string($member) ? $member : 'Unknown');
                                                    $memberRole = is_array($member) && isset($member['role']) ? ' (' . $member['role'] . ')' : '';
                                                    $currentAssignment = $subtask['assigned_to'] ?? '';
                                                @endphp
                                                <option value="{{ $memberName }}" {{ $currentAssignment === $memberName ? 'selected' : '' }}>
                                                    {{ $memberName }}{{ $memberRole }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="text" name="subtasks[{{ $index }}][assigned_to]" class="form-control" 
                                               value="{{ $subtask['assigned_to'] ?? '' }}" 
                                               placeholder="Assigned to (optional)" style="margin-top: 0.5rem;">
                                    @endif
                                </div>
                            </div>
                            <button type="button" class="remove-btn" onclick="removeSubtask(this)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        @endforeach
                    @endif
                </div>
                
                <button type="button" class="add-btn" onclick="addSubtask()">
                    <i class="fas fa-plus"></i> Add Subtask
                </button>
            </div>
            
            <div class="form-actions">
                <a href="{{ route('tasks.show', $task) }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="button" class="btn btn-danger" onclick="deleteTask({{ $task->id }})">
                    <i class="fas fa-trash"></i> Delete Task
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Task
                </button>
            </div>
        </form>
    </div>

    <script>
        let memberIndex = {{ $task->group_members ? count($task->group_members) : 0 }};
        let subtaskIndex = {{ $task->subtasks ? count($task->subtasks) : 0 }};
        
        // Store group members data for use in JavaScript
        const groupMembers = @json($task->group_members ?? []);
        
        // Toggle group members section based on task type
        document.getElementById('task_type').addEventListener('change', function() {
            const groupMembersSection = document.getElementById('group-members-section');
            if (this.value === 'group') {
                groupMembersSection.style.display = 'block';
            } else {
                groupMembersSection.style.display = 'none';
            }
        });
        
        function addMember() {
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
                        <input type="text" name="group_members[${memberIndex}][name]" class="form-control" placeholder="Member name" required>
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
        
        function removeMember(button) {
            button.closest('.group-member-item').remove();
        }
        
        function removeGroupMember(button) {
            button.closest('.group-member-item').remove();
        }
        
        function addSubtask() {
            const container = document.getElementById('subtasks-container');
            const subtaskDiv = document.createElement('div');
            subtaskDiv.className = 'subtask-item';
            
            // Check if this is a group task to determine assignment field type
            const taskType = document.getElementById('task_type').value;
            let assignmentField = '';
            
            if (taskType === 'group' && groupMembers.length > 0) {
                // Create dropdown with group members
                let options = '<option value="">Select team member (optional)</option>';
                groupMembers.forEach(member => {
                    const memberName = (typeof member === 'object' && member.name) ? member.name : 
                                     (typeof member === 'string') ? member : 'Unknown';
                    const memberRole = (typeof member === 'object' && member.role) ? ` (${member.role})` : '';
                    options += `<option value="${memberName}">${memberName}${memberRole}</option>`;
                });
                assignmentField = `<select name="subtasks[\${subtaskIndex}][assigned_to]" class="form-control">${options}</select>`;
            } else {
                // Regular text input for solo tasks or group tasks without members
                assignmentField = `<input type="text" name="subtasks[\${subtaskIndex}][assigned_to]" class="form-control" placeholder="Assigned to (optional)">`;
            }
            
            subtaskDiv.innerHTML = `
                <div class="subtask-content">
                    <input type="text" name="subtasks[\${subtaskIndex}][title]" class="form-control" 
                           placeholder="Subtask title" required>
                    <textarea name="subtasks[\${subtaskIndex}][description]" class="form-control" 
                              placeholder="Subtask description (optional)" 
                              style="margin-top: 0.5rem; min-height: 60px;"></textarea>
                    <div class="subtask-meta">
                        ${assignmentField}
                        <div class="subtask-deadline-group" style="margin-top: 0.5rem;">
                            <div class="form-group">
                                <input type="date" name="subtasks[\${subtaskIndex}][due_date]" class="form-control" 
                                       placeholder="Due date">
                            </div>
                            <div class="form-group">
                                <input type="time" name="subtasks[\${subtaskIndex}][due_time]" class="form-control" 
                                       value="23:59">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="remove-btn" onclick="removeSubtask(this)">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(subtaskDiv);
            subtaskIndex++;
        }
        
        function removeSubtask(button) {
            button.closest('.subtask-item').remove();
        }
        
        // Delete task function
        function deleteTask(taskId) {
            if (confirm('Are you sure you want to delete this task? This action cannot be undone.')) {
                fetch(`/tasks/${taskId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Redirect to tasks index page
                        window.location.href = '{{ route('tasks.index') }}';
                    } else {
                        alert('Error deleting task: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting task. Please try again.');
                });
            }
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
    </script>
</body>
</html>
