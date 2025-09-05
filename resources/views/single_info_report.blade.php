@extends('layouts.app')

@section('title', ucfirst($type) . ' Details | SimplyPlanned')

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
            max-width: 900px;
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
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .page-title i {
            color: var(--primary);
        }
        
        .header-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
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
        
        .btn-secondary {
            background: var(--white);
            color: var(--text);
            border: 2px solid var(--light);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .btn-secondary:hover {
            background: var(--light);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #ff8a80 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #ff8a80 0%, var(--danger) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
            color: white;
        }
        
        /* Item Detail Card */
        .item-detail-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(130, 148, 196, 0.1);
            border: 1px solid rgba(130, 148, 196, 0.1);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .item-detail-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 50%, var(--success) 100%);
            border-radius: 15px 15px 0 0;
        }
        
        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(130, 148, 196, 0.1);
        }
        
        .item-title-section {
            flex: 1;
        }
        
        .item-title {
            font-size: 32px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 10px;
            line-height: 1.2;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            background: rgba(76, 175, 80, 0.15);
            color: var(--success);
            margin-left: 20px;
        }
        
        .priority-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            margin-top: 10px;
        }
        
        .priority-high {
            background: rgba(255, 107, 107, 0.15);
            color: var(--danger);
        }
        
        .priority-medium {
            background: rgba(255, 193, 7, 0.15);
            color: var(--warning);
        }
        
        .priority-low {
            background: rgba(76, 175, 80, 0.15);
            color: var(--success);
        }
        
        .item-description {
            background: rgba(130, 148, 196, 0.05);
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            color: var(--text);
            font-size: 16px;
            line-height: 1.6;
            border-left: 4px solid var(--primary);
        }
        
        .item-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .meta-section {
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid rgba(130, 148, 196, 0.1);
        }
        
        .meta-section h3 {
            color: var(--primary);
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .meta-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(130, 148, 196, 0.1);
        }
        
        .meta-item:last-child {
            border-bottom: none;
        }
        
        .meta-label {
            font-weight: 500;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .meta-value {
            font-weight: 600;
            color: var(--text);
            text-align: right;
        }
        
        .project-tasks-section {
            margin-top: 30px;
            background: rgba(255, 255, 255, 0.8);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid rgba(130, 148, 196, 0.1);
        }
        
        .project-tasks-section h3 {
            color: var(--primary);
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .task-item {
            background: var(--white);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 12px;
            border-left: 4px solid var(--secondary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        .task-item:last-child {
            margin-bottom: 0;
        }
        
        .task-title {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 5px;
        }
        
        .task-meta {
            display: flex;
            gap: 15px;
            font-size: 13px;
            color: var(--text-light);
        }
        
        /* Group Members Section */
        .group-members-section {
            background: rgba(255, 255, 255, 0.8);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid rgba(130, 148, 196, 0.1);
            margin-bottom: 25px;
        }
        
        .group-members-section h3 {
            color: var(--primary);
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .member-item {
            background: var(--white);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 12px;
            border-left: 4px solid var(--primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .member-item:last-child {
            margin-bottom: 0;
        }
        
        .member-name {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 4px;
        }
        
        .member-details {
            font-size: 13px;
            color: var(--text-light);
        }
        
        .group-members-list {
            background: rgba(130, 148, 196, 0.05);
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }
        
        .group-member {
            padding: 6px 0;
            color: var(--text);
            font-weight: 500;
        }
        
        .group-member:before {
            content: "•";
            color: var(--primary);
            font-weight: bold;
            margin-right: 8px;
        }

        /* Files Section */
        .files-section {
            background: rgba(255, 255, 255, 0.8);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid rgba(130, 148, 196, 0.1);
            margin-bottom: 25px;
        }
        
        .files-section h3 {
            color: var(--primary);
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .file-item {
            background: var(--white);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 12px;
            border-left: 4px solid var(--secondary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .file-item:last-child {
            margin-bottom: 0;
        }
        
        .file-info {
            flex: 1;
        }
        
        .file-name {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 4px;
        }
        
        .file-details {
            font-size: 13px;
            color: var(--text-light);
        }
        
        .file-icon {
            font-size: 24px;
            color: var(--primary);
            margin-right: 15px;
        }
        
        .file-download {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }
        
        .file-download:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(130, 148, 196, 0.3);
            text-decoration: none;
            color: white;
        }
        
        .attachments-list {
            background: rgba(130, 148, 196, 0.05);
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }
        
        .attachment-item {
            padding: 8px 0;
            color: var(--text);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .attachment-item:before {
            content: "📎";
            font-size: 16px;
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
        
        /* Print Styles */
        @media print {
            .header-buttons,
            .btn {
                display: none !important;
            }
            
            body {
                background: white;
            }
            
            .item-detail-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .header-buttons {
                justify-content: center;
            }
            
            .item-header {
                flex-direction: column;
                gap: 15px;
            }
            
            .status-badge {
                margin-left: 0;
                align-self: flex-start;
            }
            
            .item-meta-grid {
                grid-template-columns: 1fr;
            }
            
            .item-title {
                font-size: 24px;
            }
        }
</style>
@endpush

@section('content')
    <div class="container">
        <div class="header">
            <h1 class="page-title">
                @if($type === 'task')
                    <i class="fas fa-tasks"></i> Task Details
                @else
                    <i class="fas fa-project-diagram"></i> Project Details
                @endif
            </h1>
            <div class="header-buttons">
                <a href="{{ route('info.report', ['type' => $type . 's']) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <button onclick="downloadPDF()" class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </button>
            </div>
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

        <div class="item-detail-card">
            <div class="item-header">
                <div class="item-title-section">
                    <h1 class="item-title">
                        @if($type === 'task')
                            {{ $item->title }}
                        @else
                            {{ $item->name }}
                        @endif
                    </h1>
                    @if($type === 'task' && isset($item->priority))
                        <div class="priority-badge priority-{{ $item->priority }}">
                            <i class="fas fa-flag"></i>
                            {{ ucfirst($item->priority) }} Priority
                        </div>
                    @endif
                </div>
                <div class="status-badge">
                    <i class="fas fa-check-circle"></i>
                    Completed
                </div>
            </div>

            @if($item->description)
                <div class="item-description">
                    <strong>Description:</strong><br>
                    {{ $item->description }}
                </div>
            @endif

            <div class="item-meta-grid">
                <!-- General Information -->
                <div class="meta-section">
                    <h3><i class="fas fa-info-circle"></i> General Information</h3>
                    <div class="meta-item">
                        <span class="meta-label">
                            <i class="fas fa-calendar-plus"></i>
                            Created
                        </span>
                        <span class="meta-value">{{ $item->created_at->format('M d, Y \a\t g:i A') }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">
                            <i class="fas fa-calendar-check"></i>
                            Completed
                        </span>
                        <span class="meta-value">{{ $item->updated_at->format('M d, Y \a\t g:i A') }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">
                            <i class="fas fa-user"></i>
                            Created By
                        </span>
                        <span class="meta-value">{{ $item->user->name ?? 'Unknown' }}</span>
                    </div>
                    @if($item->description)
                        <div class="meta-item">
                            <span class="meta-label">
                                <i class="fas fa-align-left"></i>
                                Description
                            </span>
                            <span class="meta-value">
                                {{ Str::limit($item->description, 100) }}
                                @if(strlen($item->description) > 100)
                                    <span style="color: var(--text-light); font-style: italic;">...</span>
                                @endif
                            </span>
                        </div>
                    @endif
                    @if($type === 'task' && ($item->assigned_to || ($item->group_members && count($item->group_members) > 0)))
                        <div class="meta-item">
                            <span class="meta-label">
                                <i class="fas fa-user-check"></i>
                                Assigned to
                            </span>
                            <span class="meta-value">
                                @if($item->assigned_to)
                                    {{ $item->assigned_to }}
                                @elseif($item->group_members && count($item->group_members) > 0)
                                    Group Task ({{ count($item->group_members) }} members)
                                @endif
                            </span>
                        </div>
                    @endif
                    <div class="meta-item">
                        <span class="meta-label">
                            <i class="fas fa-check-circle"></i>
                            Status
                        </span>
                        <span class="meta-value">{{ ucfirst($item->status) }}</span>
                    </div>
                </div>

                <!-- Dates & Timeline -->
                <div class="meta-section">
                    <h3><i class="fas fa-calendar"></i> Timeline</h3>
                    @if($type === 'task')
                        @if($item->due_date)
                            <div class="meta-item">
                                <span class="meta-label">
                                    <i class="fas fa-clock"></i>
                                    Due Date
                                </span>
                                <span class="meta-value">{{ \Carbon\Carbon::parse($item->due_date)->format('M d, Y \a\t g:i A') }}</span>
                            </div>
                        @endif
                        @if($item->project)
                            <div class="meta-item">
                                <span class="meta-label">
                                    <i class="fas fa-project-diagram"></i>
                                    Project
                                </span>
                                <span class="meta-value">{{ $item->project->name }}</span>
                            </div>
                        @endif
                    @else
                        @if($item->end_date)
                            <div class="meta-item">
                                <span class="meta-label">
                                    <i class="fas fa-calendar-alt"></i>
                                    Due Date
                                </span>
                                <span class="meta-value">{{ \Carbon\Carbon::parse($item->end_date)->format('M d, Y \a\t g:i A') }}</span>
                            </div>
                        @endif
                        <div class="meta-item">
                            <span class="meta-label">
                                <i class="fas fa-tasks"></i>
                                Total Tasks
                            </span>
                            <span class="meta-value">{{ $item->tasks()->count() }}</span>
                        </div>
                    @endif
                    
                    @php
                        $startTime = $item->created_at;
                        $endTime = $item->updated_at;
                        
                        $totalMinutes = $startTime->diffInMinutes($endTime);
                        $days = intval($totalMinutes / (24 * 60));
                        $hours = intval(($totalMinutes % (24 * 60)) / 60);
                        $minutes = $totalMinutes % 60;
                        
                        $durationText = '';
                        if ($days > 0) {
                            $durationText .= $days . ' day' . ($days > 1 ? 's' : '');
                        }
                        if ($hours > 0) {
                            if ($durationText) $durationText .= ', ';
                            $durationText .= $hours . ' hour' . ($hours > 1 ? 's' : '');
                        }
                        if ($minutes > 0) {
                            if ($durationText) $durationText .= ', ';
                            $durationText .= $minutes . ' minute' . ($minutes > 1 ? 's' : '');
                        }
                        if (!$durationText) {
                            $durationText = '0 minutes';
                        }
                    @endphp
                    <div class="meta-item">
                        <span class="meta-label">
                            <i class="fas fa-hourglass"></i>
                            Duration
                        </span>
                        <span class="meta-value">{{ $durationText }}</span>
                    </div>
                    
                    @if($item->time_spent_seconds > 0)
                    <div class="meta-item">
                        <span class="meta-label">
                            <i class="fas fa-clock"></i>
                            Time Spent
                        </span>
                        <span class="meta-value">
                            @php
                                $timeSpent = $item->time_spent_seconds ?? 0;
                                $hours = floor($timeSpent / 3600);
                                $minutes = floor(($timeSpent % 3600) / 60);
                                if ($hours > 0) {
                                    echo $hours . 'h ' . $minutes . 'm';
                                } elseif ($minutes > 0) {
                                    echo $minutes . 'm';
                                } else {
                                    echo '0m';
                                }
                            @endphp
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Group Members Section --}}
            @if($type === 'project' && $item->members && $item->members->count() > 0)
                <div class="group-members-section">
                    <h3><i class="fas fa-users"></i> Project Members ({{ $item->members->count() }})</h3>
                    @foreach($item->members as $member)
                        <div class="member-item">
                            <div>
                                <div class="member-name">{{ $member->name }}</div>
                                <div class="member-details">{{ $member->email ?? 'No email provided' }} • {{ ucfirst($member->role ?? 'Member') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($type === 'task' && $item->group_members && count($item->group_members) > 0)
                <div class="group-members-section">
                    <h3><i class="fas fa-users"></i> Task Group Members ({{ count($item->group_members) }})</h3>
                    <div class="group-members-list">
                        @foreach($item->group_members as $member)
                            <div class="group-member">
                                <div class="member-name">{{ $member['name'] ?? 'Unknown Member' }}</div>
                                @if(isset($member['email']))
                                    <div class="member-details">{{ $member['email'] }} • {{ ucfirst($member['role'] ?? 'Member') }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($type === 'task' && $item->project && $item->project->members && $item->project->members->count() > 0)
                <div class="group-members-section">
                    <h3><i class="fas fa-users"></i> Project Members ({{ $item->project->members->count() }})</h3>
                    @foreach($item->project->members as $member)
                        <div class="member-item">
                            <div>
                                <div class="member-name">{{ $member->name }}</div>
                                <div class="member-details">{{ $member->email ?? 'No email provided' }} • {{ ucfirst($member->role ?? 'Member') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Files Section --}}
            @if($type === 'project' && $item->files && $item->files->count() > 0)
                <div class="files-section">
                    <h3><i class="fas fa-paperclip"></i> Project Files ({{ $item->files->count() }})</h3>
                    @foreach($item->files as $file)
                        <div class="file-item">
                            <div class="file-info">
                                <div class="file-name">{{ $file->original_name }}</div>
                                <div class="file-details">
                                    {{ $file->formatted_file_size ?? 'Unknown size' }} • 
                                    {{ ucfirst($file->file_type ?? 'Unknown type') }} • 
                                    Uploaded {{ $file->created_at->format('M d, Y') }}
                                </div>
                            </div>
                            <a href="{{ route('file.download', $file->id) }}" class="file-download" download="{{ $file->original_name }}">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($type === 'task' && $item->attachments && count($item->attachments) > 0)
                <div class="files-section">
                    <h3><i class="fas fa-paperclip"></i> Task Attachments ({{ count($item->attachments) }})</h3>
                    <div class="attachments-list">
                        @foreach($item->attachments as $attachment)
                            <div class="attachment-item">{{ $attachment }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($type === 'task' && $item->project && $item->project->files && $item->project->files->count() > 0)
                <div class="files-section">
                    <h3><i class="fas fa-paperclip"></i> Project Files ({{ $item->project->files->count() }})</h3>
                    @foreach($item->project->files as $file)
                        <div class="file-item">
                            <div class="file-info">
                                <div class="file-name">{{ $file->original_name }}</div>
                                <div class="file-details">
                                    {{ $file->formatted_file_size ?? 'Unknown size' }} • 
                                    {{ ucfirst($file->file_type ?? 'Unknown type') }} • 
                                    Uploaded {{ $file->created_at->format('M d, Y') }}
                                </div>
                            </div>
                            <a href="{{ route('file.download', $file->id) }}" class="file-download" download="{{ $file->original_name }}">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($type === 'project' && $item->tasks()->count() > 0)
                <div class="project-tasks-section">
                    <h3><i class="fas fa-list"></i> Project Tasks ({{ $item->tasks()->count() }})</h3>
                    @foreach($item->tasks as $task)
                        <div class="task-item">
                            <div class="task-title">{{ $task->title }}</div>
                            <div class="task-meta">
                                <span><i class="fas fa-flag"></i> {{ ucfirst($task->priority ?? 'medium') }}</span>
                                <span><i class="fas fa-check-circle"></i> {{ ucfirst($task->status) }}</span>
                                @if($task->due_date)
                                    <span><i class="fas fa-clock"></i> Due: {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        function downloadPDF() {
            // Create a form for PDF download
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("single.info.report.download", ["type" => $type, "id" => $item->id]) }}';
            
            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            // Submit the form
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
    </script>
    </div>
@endsection

@push('scripts')
<script>
    // Additional scripts if needed
</script>
@endpush
