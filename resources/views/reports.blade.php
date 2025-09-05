@extends('layouts.app')

@section('title', 'Reports | SimplyPlanned')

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
            --warning: #FF9107;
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

        .main-content {
            min-height: 100vh;
            padding: 20px;
        }

        /* Report Specific Styles */
        .reports-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-top: 30px;
        }

        .report-section {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(130, 148, 196, 0.1);
            border: 1px solid rgba(130, 148, 196, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .report-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
            border-radius: 15px 15px 0 0;
        }

        .report-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 45px rgba(130, 148, 196, 0.15);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(130, 148, 196, 0.1);
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::before {
            content: '';
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary);
        }

        .completed-tasks .section-title::before {
            background: linear-gradient(135deg, #4caf50 0%, #66bb6a 100%);
        }

        .completed-projects .section-title::before {
            background: linear-gradient(135deg, #2196f3 0%, #42a5f5 100%);
        }

        .section-count {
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

        .report-card {
            background: linear-gradient(145deg, #ffffff 0%, #fafbff 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid var(--success);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .report-card::before {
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

        .report-card:hover::before {
            opacity: 1;
        }

        .report-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 40px rgba(130, 148, 196, 0.2);
            border-left-width: 6px;
        }

        .report-card:active {
            transform: translateY(-4px) scale(1.01);
        }

        .report-card-title {
            font-weight: 600;
            font-size: 16px;
            color: var(--text);
            margin-bottom: 8px;
        }

        .report-card-description {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .report-card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            color: var(--text-light);
        }

        .meta-item i {
            font-size: 12px;
        }

        .meta-item .user-role {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .meta-item .user-role.project-owner {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
        }

        .meta-item .user-role.team-leader {
            background: linear-gradient(135deg, #ffc107 0%, #ffdb4d 100%);
        }

        .meta-item .user-role.member {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: rgba(76, 175, 80, 0.1);
            border-left-color: var(--success);
            color: #2e7d32;
        }

        .alert-error {
            background-color: rgba(255, 107, 107, 0.1);
            border-left-color: var(--danger);
            color: #c62828;
        }

        .no-items {
            text-align: center;
            color: var(--text-light);
            font-style: italic;
            padding: 40px 20px;
        }

        .no-items i {
            font-size: 48px;
            color: var(--light);
            margin-bottom: 15px;
            display: block;
        }

        /* Stats Overview */
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(130, 148, 196, 0.1);
            border: 1px solid rgba(130, 148, 196, 0.1);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.15);
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 14px;
            font-weight: 500;
        }

        /* Deadline time styling */
        .deadline-time {
            display: block;
            font-size: 11px;
            color: var(--text-light);
            margin-top: 2px;
        }

        @media (max-width: 768px) {
            .reports-container {
                grid-template-columns: 1fr;
            }

            .stats-overview {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .stats-overview {
                grid-template-columns: 1fr;
            }
        }
</style>
@endpush

@section('content')
    <!-- Main Content Area -->
    <div class="main-content">
        <div class="container">
            <div class="header">
                <h1 class="page-title">Reports</h1>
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

            <!-- Statistics Overview -->
            <div class="stats-overview">
                <div class="stat-card">
                    <div class="stat-number">{{ isset($taskStats) ? $taskStats['completed'] : 0 }}</div>
                    <div class="stat-label">Completed Tasks</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ isset($projectStats) ? $projectStats['completed'] : 0 }}</div>
                    <div class="stat-label">Completed Projects</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ isset($taskStats) ? $taskStats['completion_rate'] : 0 }}%</div>
                    <div class="stat-label">Task Completion Rate</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">{{ isset($projectStats) ? $projectStats['completion_rate'] : 0 }}%</div>
                    <div class="stat-label">Project Completion Rate</div>
                </div>
            </div>

            <!-- Reports Container -->
            <div class="reports-container">
                <!-- Completed Tasks Section -->
                <div class="report-section completed-tasks">
                    <div class="section-header">
                        <h2 class="section-title">Completed Tasks</h2>
                        <div class="section-count">{{ isset($completedTasks) && $completedTasks ? $completedTasks->count() : 0 }}</div>
                    </div>
                    
                    <div class="report-items">
                        @if(isset($completedTasks) && $completedTasks && $completedTasks->count() > 0)
                            @foreach($completedTasks as $task)
                                <div class="report-card" onclick="window.location.href='{{ route('single.info.report', ['type' => 'task', 'id' => $task->id]) }}'">
                                    <div class="report-card-title">{{ $task->title }}</div>
                                    <div class="report-card-description">{{ Str::limit($task->description ?? '', 100) }}</div>
                                    <div class="report-card-meta">
                                        <div class="meta-item">
                                            <i class="fas fa-flag"></i>
                                            <span>{{ ucfirst($task->priority ?? 'medium') }} Priority</span>
                                        </div>
                                        @if($task->project)
                                            <div class="meta-item">
                                                <i class="fas fa-project-diagram"></i>
                                                <span>{{ $task->project->name }}</span>
                                            </div>
                                        @endif
                                        @if($task->due_date)
                                            <div class="meta-item">
                                                <i class="fas fa-clock"></i>
                                                <span>Due: {{ $task->due_date->format('M d, Y \a\t g:i A') }}</span>
                                            </div>
                                        @endif
                                        <div class="meta-item">
                                            <i class="fas fa-calendar"></i>
                                            <span>{{ $task->completed_at ? $task->completed_at->format('M d, Y') : 'Unknown' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="no-items">
                                <i class="fas fa-tasks"></i>
                                <p>No completed tasks found.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Completed Projects Section -->
                <div class="report-section completed-projects">
                    <div class="section-header">
                        <h2 class="section-title">Completed Projects</h2>
                        <div class="section-count">{{ isset($completedProjects) && $completedProjects ? $completedProjects->count() : 0 }}</div>
                    </div>
                    
                    <div class="report-items">
                        @if(isset($completedProjects) && $completedProjects && $completedProjects->count() > 0)
                            @foreach($completedProjects as $project)
                                <div class="report-card" onclick="window.location.href='{{ route('single.info.report', ['type' => 'project', 'id' => $project->id]) }}'">
                                    <div class="report-card-title">{{ $project->name }}</div>
                                    <div class="report-card-description">{{ Str::limit($project->description ?? '', 100) }}</div>
                                    <div class="report-card-meta">
                                        <div class="meta-item">
                                            <i class="fas fa-user-tag"></i>
                                            <span class="user-role {{ strtolower(str_replace(' ', '-', $project->getUserRole($user))) }}">{{ $project->getUserRole($user) }}</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-users"></i>
                                            <span>{{ $project->members->count() }} Members</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="fas fa-tasks"></i>
                                            <span>{{ $project->tasks->count() }} Tasks</span>
                                        </div>
                                        @if($project->end_date)
                                            <div class="meta-item">
                                                <i class="fas fa-clock"></i>
                                                <span>Due: {{ $project->end_date->format('M d, Y \a\t g:i A') }}</span>
                                                <span class="deadline-time">{{ $project->end_date->format('g:i A') }}</span>
                                            </div>
                                        @endif
                                        <div class="meta-item">
                                            <i class="fas fa-calendar"></i>
                                            <span>{{ $project->completed_at ? $project->completed_at->format('M d, Y') : 'Unknown' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="no-items">
                                <i class="fas fa-project-diagram"></i>
                                <p>No completed projects found.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        });

        // Profile dropdown toggle
        function toggleProfileMenu() {
            const dropdown = document.getElementById('profileDropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        // Close profile dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const userProfile = document.querySelector('.user-profile');
            const dropdown = document.getElementById('profileDropdown');
            
            if (!userProfile.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            
            if (!sidebar.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                sidebar.classList.remove('mobile-open');
            }
        });

        // Dynamic Reports Updates
        let reportsUpdateInterval;
        let lastReportsUpdateTime = Date.now();

        function updateReportsData() {
            fetch('/api/reports/data', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateReportsStats(data.stats);
                    updateCharts(data);
                    updateOverdueTasks(data.overdueTasks);
                    updateUpcomingReportsDeadlines(data.upcomingDeadlines);
                    lastReportsUpdateTime = Date.now();
                    showReportsUpdateNotification('Reports updated successfully');
                }
            })
            .catch(error => {
                console.error('Reports update failed:', error);
                showReportsUpdateNotification('Failed to update reports data', 'error');
            });
        }

        function updateReportsStats(stats) {
            // Update statistics cards
            const totalProjectsEl = document.querySelector('[data-stat="total-projects"]');
            const completedProjectsEl = document.querySelector('[data-stat="completed-projects"]');
            const totalTasksEl = document.querySelector('[data-stat="total-tasks"]');
            const completedTasksEl = document.querySelector('[data-stat="completed-tasks"]');
            const projectCompletionRateEl = document.querySelector('[data-stat="project-completion-rate"]');
            const taskCompletionRateEl = document.querySelector('[data-stat="task-completion-rate"]');

            if (totalProjectsEl) totalProjectsEl.textContent = stats.totalProjects;
            if (completedProjectsEl) completedProjectsEl.textContent = stats.completedProjects;
            if (totalTasksEl) totalTasksEl.textContent = stats.totalTasks;
            if (completedTasksEl) completedTasksEl.textContent = stats.completedTasks;
            if (projectCompletionRateEl) projectCompletionRateEl.textContent = stats.projectCompletionRate + '%';
            if (taskCompletionRateEl) taskCompletionRateEl.textContent = stats.taskCompletionRate + '%';

            // Update progress bars
            const projectProgressBar = document.querySelector('[data-progress="project-completion"]');
            const taskProgressBar = document.querySelector('[data-progress="task-completion"]');
            
            if (projectProgressBar) {
                projectProgressBar.style.width = stats.projectCompletionRate + '%';
            }
            if (taskProgressBar) {
                taskProgressBar.style.width = stats.taskCompletionRate + '%';
            }
        }

        function updateCharts(data) {
            // Update productivity chart if Chart.js is available
            if (typeof Chart !== 'undefined' && window.productivityChart) {
                window.productivityChart.data.datasets[0].data = data.productivityData.map(item => item.tasks_completed);
                window.productivityChart.data.labels = data.productivityData.map(item => item.date);
                window.productivityChart.update();
            }

            // Update project status chart
            if (typeof Chart !== 'undefined' && window.projectStatusChart) {
                window.projectStatusChart.data.datasets[0].data = [
                    data.projectStatusData.todo,
                    data.projectStatusData.in_progress,
                    data.projectStatusData.completed
                ];
                window.projectStatusChart.update();
            }

            // Update task priority chart
            if (typeof Chart !== 'undefined' && window.taskPriorityChart) {
                window.taskPriorityChart.data.datasets[0].data = [
                    data.taskPriorityData.low,
                    data.taskPriorityData.medium,
                    data.taskPriorityData.high,
                    data.taskPriorityData.urgent
                ];
                window.taskPriorityChart.update();
            }
        }

        function updateOverdueTasks(overdueTasks) {
            const overdueContainer = document.querySelector('.overdue-tasks-list');
            if (!overdueContainer) return;

            overdueContainer.innerHTML = '';
            overdueTasks.forEach(task => {
                const taskItem = document.createElement('div');
                taskItem.className = 'overdue-task-item';
                taskItem.innerHTML = `
                    <div class="task-priority priority-${task.priority}">
                        ${task.priority.toUpperCase()}
                    </div>
                    <div class="task-content">
                        <div class="task-title">${task.title}</div>
                        <div class="task-project">${task.project ? task.project.name : 'Personal Task'}</div>
                        <div class="task-due-date">Due: ${new Date(task.due_date).toLocaleDateString()} at ${new Date(task.due_date).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
                    </div>
                    <div class="task-actions">
                        <button class="btn-complete" onclick="markTaskComplete(${task.id})">
                            Complete
                        </button>
                    </div>
                `;
                overdueContainer.appendChild(taskItem);
            });
        }

        function updateUpcomingReportsDeadlines(upcomingDeadlines) {
            const deadlinesContainer = document.querySelector('.upcoming-deadlines-list');
            if (!deadlinesContainer) return;

            deadlinesContainer.innerHTML = '';
            upcomingDeadlines.forEach(deadline => {
                const deadlineItem = document.createElement('div');
                deadlineItem.className = 'deadline-item';
                deadlineItem.innerHTML = `
                    <div class="deadline-date">
                        <span class="deadline-day">${new Date(deadline.due_date).getDate()}</span>
                        <span class="deadline-month">${new Date(deadline.due_date).toLocaleString('default', { month: 'short' })}</span>
                        <span class="deadline-time">${new Date(deadline.due_date).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</span>
                    </div>
                    <div class="deadline-content">
                        <div class="deadline-title">${deadline.title}</div>
                        <div class="deadline-project">${deadline.project ? deadline.project.name : 'Personal Task'}</div>
                        <div class="deadline-priority priority-${deadline.priority}">
                            ${deadline.priority.toUpperCase()}
                        </div>
                    </div>
                `;
                deadlinesContainer.appendChild(deadlineItem);
            });
        }

        function showReportsUpdateNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `reports-update-notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'chart-line' : 'exclamation-triangle'}"></i>
                <span>${message}</span>
                <span class="update-time">Updated: ${new Date().toLocaleTimeString()}</span>
            `;
            
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? 'var(--success)' : 'var(--danger)'};
                color: white;
                padding: 12px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
                z-index: 1000;
                display: flex;
                align-items: center;
                gap: 10px;
                font-size: 14px;
                opacity: 0;
                transform: translateX(100%);
                transition: all 0.3s ease;
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '1';
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => notification.remove(), 300);
            }, 4000);
        }

        // Auto-update reports every 60 seconds (less frequent than dashboard)
        function startReportsAutoUpdate() {
            reportsUpdateInterval = setInterval(updateReportsData, 60000);
        }

        function stopReportsAutoUpdate() {
            if (reportsUpdateInterval) {
                clearInterval(reportsUpdateInterval);
            }
        }

        // Update on visibility change
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden && Date.now() - lastReportsUpdateTime > 120000) {
                updateReportsData();
            }
        });

        // Start auto-update for reports
        document.addEventListener('DOMContentLoaded', function() {
            startReportsAutoUpdate();
            
            // Add manual refresh button for reports
            const header = document.querySelector('.header');
            if (header) {
                const refreshButton = document.createElement('button');
                refreshButton.className = 'btn btn-secondary';
                refreshButton.innerHTML = '<i class="fas fa-sync-alt"></i> Refresh Data';
                refreshButton.onclick = updateReportsData;
                refreshButton.style.marginLeft = '10px';
                
                const headerButtons = header.querySelector('.header-buttons');
                if (headerButtons) {
                    headerButtons.appendChild(refreshButton);
                }
            }
        });

        // Function to mark task as complete (called from overdue tasks)
        function markTaskComplete(taskId) {
            fetch(`/api/tasks/${taskId}/complete`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showReportsUpdateNotification('Task marked as completed');
                    updateReportsData(); // Refresh the reports data
                } else {
                    showReportsUpdateNotification('Failed to complete task', 'error');
                }
            })
            .catch(error => {
                console.error('Error completing task:', error);
                showReportsUpdateNotification('Error completing task', 'error');
            });
        }
    </script>
@endsection
