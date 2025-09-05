<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($type) }} Report - {{ $type === 'task' ? $item->title : $item->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            background: #fff;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #8294C4;
        }
        
        .header h1 {
            font-size: 24px;
            color: #8294C4;
            margin-bottom: 5px;
        }
        
        .header .subtitle {
            font-size: 14px;
            color: #666;
        }
        
        .item-info {
            background: #f8f9ff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 5px solid #8294C4;
        }
        
        .item-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .status-badge {
            background: #4CAF50;
            color: white;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
        }
        
        .priority-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
            margin-left: 10px;
        }
        
        .priority-high {
            background: #ffebee;
            color: #c62828;
        }
        
        .priority-medium {
            background: #fff8e1;
            color: #f57c00;
        }
        
        .priority-low {
            background: #e8f5e8;
            color: #388e3c;
        }
        
        .description {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
            border-left: 4px solid #8294C4;
        }
        
        .description strong {
            color: #8294C4;
            font-size: 13px;
        }
        
        .meta-grid {
            display: table;
            width: 100%;
            margin-top: 20px;
        }
        
        .meta-section {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding: 0 10px;
        }
        
        .meta-section:first-child {
            padding-left: 0;
        }
        
        .meta-section:last-child {
            padding-right: 0;
        }
        
        .meta-section h3 {
            font-size: 14px;
            color: #8294C4;
            margin-bottom: 12px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        
        .meta-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .meta-item:last-child {
            border-bottom: none;
        }
        
        .meta-label {
            font-weight: 600;
            color: #666;
            flex: 1;
        }
        
        .meta-value {
            font-weight: bold;
            color: #333;
            text-align: right;
            flex: 1;
        }
        
        .tasks-section {
            margin-top: 25px;
            page-break-inside: avoid;
        }
        
        .tasks-section h3 {
            font-size: 16px;
            color: #8294C4;
            margin-bottom: 15px;
            border-bottom: 2px solid #8294C4;
            padding-bottom: 5px;
        }
        
        .task-item {
            background: #fafafa;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 4px;
            border-left: 3px solid #ACB1D6;
        }
        
        .task-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .task-meta {
            font-size: 11px;
            color: #666;
        }
        
        .task-meta span {
            margin-right: 15px;
        }
        
        .members-section {
            margin-top: 25px;
            page-break-inside: avoid;
        }
        
        .members-section h3 {
            font-size: 16px;
            color: #8294C4;
            margin-bottom: 15px;
            border-bottom: 2px solid #8294C4;
            padding-bottom: 5px;
        }
        
        .member-item {
            background: #f8f9ff;
            padding: 10px;
            margin-bottom: 6px;
            border-radius: 4px;
            border-left: 3px solid #8294C4;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .member-name {
            font-weight: bold;
            color: #333;
        }
        
        .member-details {
            font-size: 11px;
            color: #666;
        }
        
        .group-members-list {
            background: #f8f9ff;
            padding: 12px;
            border-radius: 4px;
            border-left: 3px solid #8294C4;
            margin-top: 10px;
        }
        
        .group-member {
            padding: 4px 0;
            font-size: 12px;
            color: #333;
        }
        
        .files-section {
            margin-top: 25px;
            page-break-inside: avoid;
        }
        
        .files-section h3 {
            font-size: 16px;
            color: #8294C4;
            margin-bottom: 15px;
            border-bottom: 2px solid #8294C4;
            padding-bottom: 5px;
        }
        
        .file-item {
            background: #f8f9ff;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 4px;
            border-left: 3px solid #8294C4;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .file-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 3px;
        }
        
        .file-name a {
            color: #8294C4;
            text-decoration: none;
            font-weight: bold;
        }
        
        .file-name a:hover {
            text-decoration: underline;
        }
        
        .file-details {
            font-size: 10px;
            color: #666;
        }
        
        .attachments-list {
            background: #f8f9ff;
            padding: 12px;
            border-radius: 4px;
            border-left: 3px solid #8294C4;
            margin-top: 10px;
        }
        
        .attachment-item {
            padding: 3px 0;
            font-size: 11px;
            color: #333;
        }
        
        .attachment-item a {
            color: #8294C4;
            text-decoration: none;
            font-weight: bold;
        }
        
        .attachment-item a:hover {
            text-decoration: underline;
        }
        
        .footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        .no-break {
            page-break-inside: avoid;
        }
        
        @page {
            margin: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ ucfirst($type) }} Report</h1>
        <div class="subtitle">Generated on {{ now()->format('F d, Y \a\t g:i A') }}</div>
    </div>

    <div class="item-info">
        <div class="item-title">
            @if($type === 'task')
                {{ $item->title }}
            @else
                {{ $item->name }}
            @endif
        </div>
        <div class="status-badge">✓ Completed</div>
        @if($type === 'task' && isset($item->priority))
            <span class="priority-badge priority-{{ $item->priority }}">
                {{ ucfirst($item->priority) }} Priority
            </span>
        @endif

        @if($item->description)
            <div class="description">
                <strong>Description:</strong><br>
                {{ $item->description }}
            </div>
        @endif
    </div>

    <div class="meta-grid">
        <div class="meta-section">
            <h3>General Information</h3>
            <div class="meta-item">
                <span class="meta-label">Created:</span>
                <span class="meta-value">{{ $item->created_at->format('M d, Y g:i A') }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Completed:</span>
                <span class="meta-value">{{ $item->updated_at->format('M d, Y g:i A') }}</span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Created By:</span>
                <span class="meta-value">{{ $item->user->name ?? 'Unknown' }}</span>
            </div>
            @if($item->description)
                <div class="meta-item">
                    <span class="meta-label">Description:</span>
                    <span class="meta-value">{{ Str::limit($item->description, 80) }}</span>
                </div>
            @endif
            @if($type === 'task' && ($item->assigned_to || ($item->group_members && count($item->group_members) > 0)))
                <div class="meta-item">
                    <span class="meta-label">Assigned to:</span>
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
                <span class="meta-label">Status:</span>
                <span class="meta-value">{{ ucfirst($item->status) }}</span>
            </div>
        </div>

        <div class="meta-section">
            <h3>Timeline</h3>
            @if($type === 'task')
                @if($item->due_date)
                    <div class="meta-item">
                        <span class="meta-label">Due Date:</span>
                        <span class="meta-value">{{ \Carbon\Carbon::parse($item->due_date)->format('M d, Y \a\t g:i A') }}</span>
                    </div>
                @endif
                @if($item->project)
                    <div class="meta-item">
                        <span class="meta-label">Project:</span>
                        <span class="meta-value">{{ $item->project->name }}</span>
                    </div>
                @endif
            @else
                @if($item->end_date)
                    <div class="meta-item">
                        <span class="meta-label">Due Date:</span>
                        <span class="meta-value">{{ \Carbon\Carbon::parse($item->end_date)->format('M d, Y \a\t g:i A') }}</span>
                    </div>
                @endif
                <div class="meta-item">
                    <span class="meta-label">Total Tasks:</span>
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
                <span class="meta-label">Duration:</span>
                <span class="meta-value">{{ $durationText }}</span>
            </div>
            
            @if($item->time_spent_seconds > 0)
            <div class="meta-item">
                <span class="meta-label">Time Spent:</span>
                <span class="meta-value">{{ $item->formatted_time_spent }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Group Members Section --}}
    @if($type === 'project' && $item->members && $item->members->count() > 0)
        <div class="members-section">
            <h3>Project Members ({{ $item->members->count() }})</h3>
            @foreach($item->members as $member)
                <div class="member-item">
                    <div>
                        <div class="member-name">{{ $member->name }}</div>
                        <div class="member-details">{{ $member->email ?? 'No email' }} • {{ ucfirst($member->role ?? 'Member') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if($type === 'task' && $item->group_members && count($item->group_members) > 0)
        <div class="members-section">
            <h3>Task Group Members ({{ count($item->group_members) }})</h3>
            <div class="group-members-list">
                @foreach($item->group_members as $member)
                    <div class="group-member">• {{ $member }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @if($type === 'task' && $item->project && $item->project->members && $item->project->members->count() > 0)
        <div class="members-section">
            <h3>Project Members ({{ $item->project->members->count() }})</h3>
            @foreach($item->project->members as $member)
                <div class="member-item">
                    <div>
                        <div class="member-name">{{ $member->name }}</div>
                        <div class="member-details">{{ $member->email ?? 'No email' }} • {{ ucfirst($member->role ?? 'Member') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Files Section --}}
    @if($type === 'project' && $item->files && $item->files->count() > 0)
        <div class="files-section">
            <h3>Project Files ({{ $item->files->count() }})</h3>
            @foreach($item->files as $file)
                <div class="file-item">
                    <div>
                        <div class="file-name">
                            <a href="{{ route('file.download', $file->id) }}" target="_blank">{{ $file->original_name }}</a>
                        </div>
                        <div class="file-details">
                            {{ $file->formatted_file_size ?? 'Unknown size' }} • 
                            {{ ucfirst($file->file_type ?? 'Unknown type') }} • 
                            Uploaded {{ $file->created_at->format('M d, Y') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if($type === 'task' && $item->attachments && count($item->attachments) > 0)
        <div class="files-section">
            <h3>Task Attachments ({{ count($item->attachments) }})</h3>
            <div class="attachments-list">
                @foreach($item->attachments as $attachment)
                    <div class="attachment-item">
                        📎 <a href="{{ route('task.attachment.download', ['taskId' => $item->id, 'filename' => $attachment]) }}" target="_blank">{{ $attachment }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($type === 'task' && $item->project && $item->project->files && $item->project->files->count() > 0)
        <div class="files-section">
            <h3>Project Files ({{ $item->project->files->count() }})</h3>
            @foreach($item->project->files as $file)
                <div class="file-item">
                    <div>
                        <div class="file-name">
                            <a href="{{ route('file.download', $file->id) }}" target="_blank">{{ $file->original_name }}</a>
                        </div>
                        <div class="file-details">
                            {{ $file->formatted_file_size ?? 'Unknown size' }} • 
                            {{ ucfirst($file->file_type ?? 'Unknown type') }} • 
                            Uploaded {{ $file->created_at->format('M d, Y') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if($type === 'project' && $item->tasks()->count() > 0)
        <div class="tasks-section no-break">
            <h3>Project Tasks ({{ $item->tasks()->count() }})</h3>
            @foreach($item->tasks as $task)
                <div class="task-item">
                    <div class="task-title">{{ $task->title }}</div>
                    <div class="task-meta">
                        <span>Priority: {{ ucfirst($task->priority ?? 'medium') }}</span>
                        <span>Status: {{ ucfirst($task->status) }}</span>
                        @if($task->due_date)
                            <span>Due: {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y \a\t g:i A') }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="footer">
        <div>{{ config('app.name', 'DisplayPlanned') }} - {{ ucfirst($type) }} Report</div>
        <div>{{ $user->name ?? 'User' }} - {{ now()->format('Y') }}</div>
    </div>
</body>
</html>
