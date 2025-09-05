@extends('layouts.app')

@section('title', ucfirst($type) . ' Report Details | SimplyPlanned')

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
            color: var(--text);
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
        
        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #66bb6a 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #66bb6a 0%, var(--success) 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
            color: white;
        }
        
        /* Report Container */
        .report-container {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(130, 148, 196, 0.1);
            border: 1px solid rgba(130, 148, 196, 0.1);
            margin-bottom: 30px;
        }
        
        .report-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(130, 148, 196, 0.1);
        }
        
        .report-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .report-title i {
            color: var(--primary);
            font-size: 28px;
        }
        
        .report-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: var(--text-light);
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Items List */
        .items-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .item-card {
            background: linear-gradient(145deg, #ffffff 0%, #fafbff 100%);
            border-radius: 12px;
            padding: 25px;
            border-left: 5px solid var(--success);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        
        .item-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 40px rgba(130, 148, 196, 0.2);
            border-left-width: 6px;
        }
        
        .item-header {
            display: flex;
            justify-content: between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .item-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
        }
        
        .item-id {
            background: var(--light);
            color: var(--text-light);
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .item-description {
            color: var(--text-light);
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .item-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-light);
        }
        
        .meta-item i {
            width: 16px;
            color: var(--primary);
        }
        
        .meta-value {
            font-weight: 500;
            color: var(--text);
        }
        
        .priority-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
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
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            background: rgba(76, 175, 80, 0.15);
            color: var(--success);
        }
        
        .no-items {
            text-align: center;
            color: var(--text-light);
            font-style: italic;
            padding: 60px 20px;
        }
        
        .no-items i {
            font-size: 64px;
            color: var(--light);
            margin-bottom: 20px;
            display: block;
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
            
            .report-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            .item-card {
                break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
                margin-bottom: 20px;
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
            
            .report-stats {
                grid-template-columns: 1fr;
            }
            
            .item-meta {
                grid-template-columns: 1fr;
            }
        }
</style>
@endpush

@section('content')
    <div class="container">
        <div class="header">
            <h1 class="page-title">
                @if($type === 'tasks')
                    <i class="fas fa-tasks"></i> Completed Tasks Report
                @else
                    <i class="fas fa-project-diagram"></i> Completed Projects Report
                @endif
            </h1>
            <div class="header-buttons">
                <a href="{{ route('reports') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Reports
                </a>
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

        <div class="report-container">
            <div class="report-header">
                <div class="report-title">
                    @if($type === 'tasks')
                        <i class="fas fa-tasks"></i>
                        Completed Tasks Details
                    @else
                        <i class="fas fa-project-diagram"></i>
                        Completed Projects Details
                    @endif
                </div>
            </div>

            <!-- Statistics -->
            <div class="report-stats">
                @if($type === 'tasks')
                    <div class="stat-card">
                        <div class="stat-number">{{ count($items) }}</div>
                        <div class="stat-label">Total Completed Tasks</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $items->where('priority', 'high')->count() }}</div>
                        <div class="stat-label">High Priority Tasks</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $items->where('priority', 'medium')->count() }}</div>
                        <div class="stat-label">Medium Priority Tasks</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $items->where('priority', 'low')->count() }}</div>
                        <div class="stat-label">Low Priority Tasks</div>
                    </div>
                @else
                    <div class="stat-card">
                        <div class="stat-number">{{ count($items) }}</div>
                        <div class="stat-label">Total Completed Projects</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $items->sum(function($project) { return $project->tasks()->count(); }) }}</div>
                        <div class="stat-label">Total Tasks in Projects</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $items->where('end_date', '!=', null)->count() }}</div>
                        <div class="stat-label">Projects with Due Dates</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $items->whereNotNull('start_date')->count() }}</div>
                        <div class="stat-label">Projects with Start Dates</div>
                    </div>
                @endif
            </div>

            <!-- Items List -->
            <div class="items-list">
                @if(count($items) > 0)
                    @foreach($items as $item)
                        <div class="item-card" onclick="window.location.href='{{ route('single.info.report', ['type' => substr($type, 0, -1), 'id' => $item->id]) }}'">
                            <div class="item-header">
                                <div>
                                    <div class="item-title">
                                        @if($type === 'tasks')
                                            {{ $item->title }}
                                        @else
                                            {{ $item->name }}
                                        @endif
                                    </div>
                                    <div class="item-id">ID: {{ $item->id }}</div>
                                </div>
                                <div class="status-badge">
                                    <i class="fas fa-check"></i>
                                    Completed
                                </div>
                            </div>

                            @if($item->description)
                                <div class="item-description">
                                    {{ $item->description }}
                                </div>
                            @endif

                            <div class="item-meta">
                                @if($type === 'tasks')
                                    <!-- Task specific meta -->
                                    <div class="meta-item">
                                        <i class="fas fa-flag"></i>
                                        <span>Priority:</span>
                                        <span class="priority-badge priority-{{ $item->priority ?? 'medium' }}">
                                            {{ ucfirst($item->priority ?? 'medium') }}
                                        </span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-calendar-check"></i>
                                        <span>Completed:</span>
                                        <span class="meta-value">{{ $item->updated_at->format('M d, Y \a\t g:i A') }}</span>
                                    </div>
                                    @if($item->due_date)
                                        <div class="meta-item">
                                            <i class="fas fa-clock"></i>
                                            <span>Due Date:</span>
                                            <span class="meta-value">{{ \Carbon\Carbon::parse($item->due_date)->format('M d, Y') }}</span>
                                        </div>
                                    @endif
                                    @if($item->project)
                                        <div class="meta-item">
                                            <i class="fas fa-project-diagram"></i>
                                            <span>Project:</span>
                                            <span class="meta-value">{{ $item->project->name }}</span>
                                        </div>
                                    @endif
                                    <div class="meta-item">
                                        <i class="fas fa-user"></i>
                                        <span>Created by:</span>
                                        <span class="meta-value">{{ $item->user->name ?? 'Unknown' }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-calendar-plus"></i>
                                        <span>Created:</span>
                                        <span class="meta-value">{{ $item->created_at->format('M d, Y \a\t g:i A') }}</span>
                                    </div>
                                @else
                                    <!-- Project specific meta -->
                                    <div class="meta-item">
                                        <i class="fas fa-calendar-check"></i>
                                        <span>Completed:</span>
                                        <span class="meta-value">{{ $item->updated_at->format('M d, Y \a\t g:i A') }}</span>
                                    </div>
                                    @if($item->start_date)
                                        <div class="meta-item">
                                            <i class="fas fa-play"></i>
                                            <span>Start Date:</span>
                                            <span class="meta-value">{{ \Carbon\Carbon::parse($item->start_date)->format('M d, Y') }}</span>
                                        </div>
                                    @endif
                                    @if($item->end_date)
                                        <div class="meta-item">
                                            <i class="fas fa-clock"></i>
                                            <span>Due Date:</span>
                                            <span class="meta-value">{{ \Carbon\Carbon::parse($item->end_date)->format('M d, Y') }}</span>
                                        </div>
                                    @endif
                                    <div class="meta-item">
                                        <i class="fas fa-tasks"></i>
                                        <span>Total Tasks:</span>
                                        <span class="meta-value">{{ $item->tasks()->count() }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-user"></i>
                                        <span>Created by:</span>
                                        <span class="meta-value">{{ $item->user->name ?? 'Unknown' }}</span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-calendar-plus"></i>
                                        <span>Created:</span>
                                        <span class="meta-value">{{ $item->created_at->format('M d, Y \a\t g:i A') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="no-items">
                        @if($type === 'tasks')
                            <i class="fas fa-tasks"></i>
                            <div>No completed tasks found</div>
                        @else
                            <i class="fas fa-project-diagram"></i>
                            <div>No completed projects found</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Script section can be used for future functionality
    </script>
    </div>
@endsection
