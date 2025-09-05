@extends('layouts.app')

@section('title', 'Dashboard | SimplyPlanned')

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
        
        /* Slightly increase navbar height for dashboard */
        .navbar {
            padding: 1rem 0 !important; /* Increased from default 0.75rem */
        }
        
        .main-content {
            padding: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            color: var(--text);
        }
        
        .notification-btn {
            position: relative;
            background: none;
            border: none;
            color: var(--text);
            cursor: pointer;
            font-size: 18px;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Dashboard Widgets */
        .widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .widget {
            background-color: var(--white);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(130, 148, 196, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .widget::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 50%, var(--accent) 100%);
            border-radius: 15px 15px 0 0;
        }

        .widget:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(130, 148, 196, 0.15);
        }
        
        .widget-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .widget-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text);
        }

        .widget-header i {
            font-size: 24px;
            color: var(--primary);
            opacity: 0.7;
        }
        
        .widget-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--primary);
            line-height: 1.2;
        }
        
        .widget-description {
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.4;
        }

        /* Widget Progress Bars */
        .widget-progress {
            margin-top: 15px;
        }

        .progress-bar-container {
            width: 100%;
            height: 8px;
            background-color: var(--light);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 4px;
            transition: width 0.6s ease;
            position: relative;
        }

        .progress-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        
        /* Task Sections */
        .task-sections {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .main-tabs {
            background-color: var(--white);
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .tab-nav {
            display: flex;
            border-bottom: 1px solid var(--light);
            padding: 0 20px;
        }
        
        .tab-btn {
            background: none;
            border: none;
            padding: 15px 20px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-light);
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
        }
        
        .tab-btn.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        
        .tab-content {
            padding: 20px;
        }
        
        .tab-pane {
            display: none;
        }
        
        .tab-pane.active {
            display: block;
        }
        
        /* Today's Work Tab */
        .today-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .today-date {
            font-size: 18px;
            font-weight: 600;
        }
        
        .today-summary {
            font-size: 14px;
            color: var(--text-light);
        }
        
        .task-list {
            margin-top: 20px;
        }
        
        .task {
            display: flex;
            align-items: center;
            padding: 15px;
            border-radius: 8px;
            background-color: var(--accent);
            margin-bottom: 10px;
        }
        
        .task-checkbox {
            margin-right: 15px;
            cursor: pointer;
        }
        
        .task-details {
            flex: 1;
        }
        
        .task-title {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .task-meta {
            display: flex;
            font-size: 12px;
            color: var(--text-light);
        }
        
        .task-meta span {
            margin-right: 15px;
            display: flex;
            align-items: center;
        }
        
        .task-meta i {
            margin-right: 5px;
        }
        
        .task-priority {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .priority-high {
            background-color: #FFE5E5;
            color: #D33;
        }
        
        .priority-medium {
            background-color: #FFF4E5;
            color: #E67E22;
        }
        
        .priority-low {
            background-color: #E8F5E9;
            color: #2E7D32;
        }
        
        /* Enhanced Widgets */
        .widgets {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .widget-progress {
            margin-top: 10px;
        }
        
        .progress-bar-container {
            width: 100%;
            height: 4px;
            background-color: var(--light);
            border-radius: 2px;
        }
        
        .progress-bar {
            height: 4px;
            background-color: var(--primary);
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        
        /* Tab Navigation Enhancement */
        .tab-nav {
            display: flex;
            gap: 5px;
            margin-bottom: 30px;
            background: var(--white);
            padding: 5px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .tab-btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .tab-btn.active {
            background: var(--primary);
            color: var(--white);
        }
        
        /* Overview Tab Styles */
        .overview-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .overview-section {
            background: var(--white);
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }
        
        .overview-section.full-width {
            grid-column: 1 / -1;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--light);
            padding-bottom: 15px;
        }
        
        .section-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-subtitle {
            font-size: 14px;
            color: var(--text-light);
        }
        
        /* Activity List */
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: var(--white);
            border-radius: 12px;
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 8px;
        }
        
        .activity-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .activity-item:hover .activity-icon {
            transform: scale(1.1);
        }
        
        .activity-item:hover .activity-icon .checkmark {
            animation: bounce 0.6s ease infinite alternate;
        }
        
        @keyframes bounce {
            from { transform: scale(1); }
            to { transform: scale(1.2); }
        }
        
        .activity-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 16px;
            position: relative;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border: 3px solid #ffd700;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .activity-icon::before {
            content: '';
            position: absolute;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: repeating-conic-gradient(
                from 0deg,
                transparent 0deg 45deg,
                #28a745 45deg 90deg
            );
            top: -8px;
            left: -8px;
            z-index: -1;
            animation: rotate 3s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .activity-icon .stick-figure {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
        }
        
        .activity-icon.completed {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            border-color: #28a745;
        }
        
        .activity-icon.completed::before {
            background: repeating-conic-gradient(
                from 0deg,
                transparent 0deg 30deg,
                #28a745 30deg 60deg
            );
        }
        
        .activity-icon.started {
            background: linear-gradient(135deg, var(--primary) 0%, #6b7db8 100%);
            border-color: #4a90e2;
        }
        
        .activity-icon.started::before {
            background: repeating-conic-gradient(
                from 0deg,
                transparent 0deg 30deg,
                #4a90e2 30deg 60deg
            );
        }
        
        .activity-icon.updated {
            background: linear-gradient(135deg, #ed8936 0%, #c05621 100%);
            border-color: #ff8c00;
        }
        
        .activity-icon.updated::before {
            background: repeating-conic-gradient(
                from 0deg,
                transparent 0deg 30deg,
                #ff8c00 30deg 60deg
            );
        }
        
        .activity-icon.added {
            background: linear-gradient(135deg, #9d4edd 0%, #7b2cbf 100%);
            border-color: #9d4edd;
        }
        
        .activity-icon.added::before {
            background: repeating-conic-gradient(
                from 0deg,
                transparent 0deg 30deg,
                #9d4edd 30deg 60deg
            );
        }
        
        .activity-icon.assigned {
            background: linear-gradient(135deg, #06d6a0 0%, #048a81 100%);
            border-color: #06d6a0;
        }
        
        .activity-icon.assigned::before {
            background: repeating-conic-gradient(
                from 0deg,
                transparent 0deg 30deg,
                #06d6a0 30deg 60deg
            );
        }
        
        /* Checkmark positions around the circle */
        .activity-icon .checkmark {
            position: absolute;
            width: 12px;
            height: 12px;
            background: #28a745;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            color: white;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .activity-icon .checkmark:nth-child(2) { top: -6px; right: 8px; }
        .activity-icon .checkmark:nth-child(3) { top: 8px; right: -6px; }
        .activity-icon .checkmark:nth-child(4) { bottom: -6px; right: 8px; }
        .activity-icon .checkmark:nth-child(5) { bottom: 8px; left: -6px; }
        .activity-icon .checkmark:nth-child(6) { top: 8px; left: -6px; }
        .activity-icon .checkmark:nth-child(7) { top: -6px; left: 8px; }
        
        .activity-title {
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .activity-meta {
            font-size: 13px;
            color: var(--text-light);
        }
        
        /* Deadline List */
        .deadline-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .deadline-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid;
            background: var(--light);
        }
        
        .deadline-item.urgent {
            border-left-color: var(--danger);
            background: rgba(245, 101, 101, 0.1);
        }
        
        .deadline-item.warning {
            border-left-color: #ed8936;
            background: rgba(237, 137, 54, 0.1);
        }
        
        .deadline-item.normal {
            border-left-color: var(--primary);
        }
        
        .deadline-date {
            min-width: 60px;
            text-align: center;
        }
        
        .deadline-date .day {
            display: block;
            font-weight: 600;
            font-size: 14px;
        }
        
        .deadline-date .time {
            display: block;
            font-size: 12px;
            color: var(--text-light);
        }
        
        .deadline-title {
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .deadline-project {
            font-size: 13px;
            color: var(--text-light);
        }
        
        /* Progress Grid */
        .progress-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .progress-card {
            background: var(--light);
            border-radius: 8px;
            padding: 20px;
            transition: transform 0.2s ease;
        }
        
        .progress-card:hover {
            transform: translateY(-3px);
        }
        
        .progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .progress-header h4 {
            font-size: 16px;
            font-weight: 600;
        }
        
        .progress-percentage {
            font-size: 18px;
            font-weight: bold;
            color: var(--primary);
        }
        
        .progress-details {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: var(--text-light);
            margin-top: 10px;
        }
        
        .progress-details .deadline {
            color: var(--danger);
            font-weight: 600;
        }
        
        /* Tasks Tab Styles */
        .tasks-header, .projects-header, .deadlines-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background: var(--white);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .btn-primary {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .btn-primary:hover {
            background: var(--secondary);
        }
        
        /* Detailed Task List */
        .task-list-detailed {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .task-item {
            background: var(--white);
            border-radius: 10px;
            padding: 20px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid transparent;
            position: relative;
        }
        
        .task-item.priority-high {
            border-left-color: var(--danger);
        }
        
        .task-item.priority-medium {
            border-left-color: #ed8936;
        }
        
        .task-item.priority-low {
            border-left-color: #48bb78;
        }
        
        .task-content {
            flex: 1;
        }
        
        .task-content .task-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .task-description {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 10px;
            line-height: 1.5;
        }
        
        .task-meta {
            display: flex;
            gap: 20px;
            font-size: 13px;
            color: var(--text-light);
        }
        
        .task-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .task-due.urgent {
            color: var(--danger);
            font-weight: 600;
        }
        
        .task-due.overdue {
            color: var(--danger);
            font-weight: 600;
            background: rgba(245, 101, 101, 0.1);
            padding: 2px 8px;
            border-radius: 4px;
        }
        
        
        .task-priority-indicator {
            position: absolute;
            right: 15px;
            top: 15px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        
        .task-priority-indicator.priority-high {
            background: var(--danger);
        }
        
        .task-priority-indicator.priority-medium {
            background: #ed8936;
        }
        
        .task-priority-indicator.priority-low {
            background: #48bb78;
        }
        
        /* Projects Grid */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
        }
        
        .project-card {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }
        
        .project-card:hover {
            transform: translateY(-5px);
        }
        
        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .project-title {
            font-size: 18px;
            font-weight: 600;
        }
        
        .project-status {
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-active {
            background: rgba(72, 187, 120, 0.2);
            color: #38a169;
        }
        
        .project-description {
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.5;
            margin-bottom: 20px;
        }
        
        .project-progress {
            margin-bottom: 20px;
        }
        
        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }
        
        .project-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13px;
            color: var(--text-light);
        }
        
        .project-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .project-deadline.warning {
            color: #ed8936;
            font-weight: 600;
        }
        
        .project-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-secondary {
            background: var(--light);
            color: var(--text);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: var(--secondary);
            color: var(--white);
        }
        
        /* Timeline Styles */
        .timeline-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        
        .timeline-section {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }
        
        .timeline-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light);
        }
        
        .timeline-header h3 {
            font-size: 18px;
            font-weight: 600;
        }
        
        .timeline-header.urgent h3 {
            color: var(--danger);
        }
        
        .timeline-header.warning h3 {
            color: #ed8936;
        }
        
        .timeline-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .timeline-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid;
            background: var(--light);
        }
        
        .timeline-item.urgent {
            border-left-color: var(--danger);
            background: rgba(245, 101, 101, 0.05);
        }
        
        .timeline-item.warning {
            border-left-color: #ed8936;
            background: rgba(237, 137, 54, 0.05);
        }
        
        .timeline-item.normal {
            border-left-color: var(--primary);
        }
        
        .timeline-time {
            min-width: 80px;
            text-align: center;
        }
        
        .timeline-time .time {
            display: block;
            font-weight: 600;
            font-size: 16px;
        }
        
        .timeline-time .date {
            display: block;
            font-size: 13px;
            color: var(--text-light);
        }
        
        .timeline-content {
            flex: 1;
        }
        
        .timeline-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .timeline-project {
            font-size: 13px;
            color: var(--text-light);
            margin-bottom: 8px;
        }
        
        .timeline-description {
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.4;
        }
        
        .timeline-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-urgent {
            background: var(--danger);
            color: var(--white);
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .btn-warning {
            background: #ed8936;
            color: var(--white);
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .widgets {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 20px;
            }
            
            .overview-grid {
                grid-template-columns: 1fr;
            }
            
            .projects-grid {
                grid-template-columns: 1fr;
            }

            .main-content {
                padding: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                display: none;
            }
            
            .header {
                flex-direction: column;
                align-items: stretch;
                gap: 20px;
                text-align: center;
            }

            .header h1 {
                font-size: 24px;
                text-align: left;
                margin-bottom: 0;
            }

            .header-actions {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }
            
            .widgets {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .widget {
                padding: 20px;
            }

            .widget-value {
                font-size: 28px;
            }
            
            .tab-nav {
                flex-wrap: wrap;
            }
            
            .tasks-header, .projects-header, .deadlines-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .tasks-filters, .projects-filters, .deadlines-filters {
                flex-wrap: wrap;
            }
            
            .timeline-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .main-content {
                padding: 15px;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 20px;
            }

            .widget-title {
                font-size: 16px;
            }

            .widget-value {
                font-size: 24px;
            }

            .main-content {
                padding: 10px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $user = auth()->user();
        $nameParts = explode(' ', trim($user->name));
        $initials = '';
        foreach($nameParts as $part) {
            if (trim($part)) {
                $initials .= strtoupper(substr(trim($part), 0, 1));
            }
        }
        $initials = substr($initials, 0, 2);
        if (empty($initials)) {
            $initials = 'U';
        }
        
        // Get current date
        $currentDate = now();
        $todayFormatted = $currentDate->format('l, F d, Y');
    @endphp

        <div class="main-content">
            <div class="header">
                <h1>Dashboard</h1>
            </div>
            
            <!-- Dashboard Overview Widgets -->
            <div class="widgets">
                <div class="widget">
                    <div class="widget-header">
                        <div class="widget-title">Tasks Due Today</div>
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="widget-value">{{ $stats['tasks_due_today'] }}</div>
                    <div class="widget-description">{{ $stats['tasks_overdue'] }} overdue, {{ $stats['tasks_pending'] }} pending</div>
                </div>
                
                <div class="widget">
                    <div class="widget-header">
                        <div class="widget-title">Active Projects</div>
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="widget-value">{{ $stats['active_projects'] }}</div>
                    <div class="widget-description">{{ $stats['projects_nearing_deadline'] }} nearing deadline</div>
                </div>
                
                <div class="widget">
                    <div class="widget-header">
                        <div class="widget-title">Completed This Week</div>
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="widget-value">{{ $stats['completed_this_week'] }}</div>
                </div>
                
                <div class="widget">
                    <div class="widget-header">
                        <div class="widget-title">Overall Progress</div>
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="widget-value">{{ $stats['overall_progress'] }}%</div>
                </div>
            </div>
            
            <!-- Main Tabs -->
            <div class="task-sections">
                <div class="main-tabs">
                    <div class="tab-nav">
                        <button class="tab-btn active" data-tab="overview">Overview</button>
                        <button class="tab-btn" data-tab="tasks">Tasks</button>
                        <button class="tab-btn" data-tab="projects">Projects</button>
                        <button class="tab-btn" data-tab="deadlines">Deadlines</button>
                    </div>
                    
                    <div class="tab-content">
                        <!-- Overview Tab -->
                        <div class="tab-pane active" id="overview">
                            <div class="overview-grid">
                                <!-- Recent Activity -->
                                <div class="overview-section">
                                    <div class="section-header">
                                        <h3><i class="fas fa-clock"></i> Recent Activity</h3>
                                        <span class="section-subtitle">Last 7 days</span>
                                    </div>
                                    <div class="activity-list">
                                        @forelse($activities as $activity)
                                            <div class="activity-item">
                                                <div class="activity-details">
                                                    <div class="activity-title">{{ $activity['title'] }}</div>
                                                    <div class="activity-meta">{{ $activity['meta'] }} • {{ $activity['time'] }}</div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="activity-item">
                                                <div class="activity-details">
                                                    <div class="activity-title">No recent activity</div>
                                                    <div class="activity-meta">Start working on tasks to see activity here</div>
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>

                                <!-- Upcoming Deadlines -->
                                <div class="overview-section">
                                    <div class="section-header">
                                        <h3><i class="fas fa-exclamation-triangle"></i> Urgent Deadlines</h3>
                                        <span class="section-subtitle">Next 7 days</span>
                                    </div>
                                    <div class="deadline-list">
                                        @forelse($upcomingDeadlines as $deadline)
                                            <div class="deadline-item {{ $deadline['urgency'] }}">
                                                <div class="deadline-date">
                                                    <span class="day">{{ $deadline['day'] }}</span>
                                                    <span class="time">{{ $deadline['time'] }}</span>
                                                </div>
                                                <div class="deadline-details">
                                                    <div class="deadline-title">{{ $deadline['title'] }}</div>
                                                    <div class="deadline-project">{{ $deadline['project'] }}</div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="deadline-item normal">
                                                <div class="deadline-date">
                                                    <span class="day">None</span>
                                                    <span class="time">--</span>
                                                </div>
                                                <div class="deadline-details">
                                                    <div class="deadline-title">No upcoming deadlines</div>
                                                    <div class="deadline-project">All caught up!</div>
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- My Tasks Tab -->
                        <div class="tab-pane" id="tasks">
                            
                            <div class="task-list-detailed">
                                @forelse($detailedTasks as $task)
                                    <div class="task-item priority-{{ $task['priority'] }}" data-status="{{ $task['is_overdue'] ? 'overdue' : ($task['is_due_today'] ? 'today' : $task['status']) }}">
                                        <div class="task-content">
                                            <div class="task-title">{{ $task['title'] }}</div>
                                            <div class="task-description">{{ $task['description'] ?: 'No description provided' }}</div>
                                            <div class="task-meta">
                                                <span class="task-project"><i class="fas fa-folder"></i> {{ $task['project'] }}</span>
                                                @if($task['assigned_to'])
                                                    <span class="task-assignee"><i class="fas fa-user"></i> {{ $task['assigned_to'] }}</span>
                                                @else
                                                    <span class="task-assignee"><i class="fas fa-user"></i> Assigned to me</span>
                                                @endif
                                                @if($task['due_date'])
                                                    <span class="task-due {{ $task['urgency_class'] }}">
                                                        <i class="fas fa-{{ $task['is_overdue'] ? 'exclamation' : 'clock' }}"></i> 
                                                        @if($task['is_overdue'])
                                                            Overdue by {{ $task['time_until_due'] }}
                                                        @elseif($task['is_due_today'])
                                                            Due today {{ $task['due_date']->format('H:i') }}
                                                        @else
                                                            Due {{ $task['formatted_due_date'] }}
                                                        @endif
                                                    </span>
                                                @else
                                                    <span class="task-due"><i class="fas fa-clock"></i> No deadline</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="task-priority-indicator priority-{{ $task['priority'] }}"></div>
                                    </div>
                                @empty
                                    <div class="task-item">
                                        <div class="task-content">
                                            <div class="task-title">No tasks found</div>
                                            <div class="task-description">Create your first task to get started!</div>
                                            <div class="task-meta">
                                                <span class="task-project"><i class="fas fa-info"></i> Getting Started</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Projects Tab -->
                        <div class="tab-pane" id="projects">
                            <div class="projects-header">
                                <div class="projects-title">
                                    <h3>Projects ({{ $projects->count() }})</h3>
                                </div>
                            </div>

                            <div class="projects-grid">
                                @forelse($projects as $project)
                                    <div class="project-card {{ strtolower($project['status']) }}">
                                        <div class="project-header">
                                            <div class="project-title">{{ $project['name'] }}</div>
                                            <div class="project-status status-{{ strtolower($project['status']) }}">{{ ucfirst($project['status']) }}</div>
                                        </div>
                                        <div class="project-description">{{ $project['description'] ?: 'No description provided' }}</div>
                                        <div class="project-progress">
                                            <div class="progress-info">
                                                <span>{{ $project['progress'] }}% Complete</span>
                                                <span>{{ $project['formatted_progress'] }}</span>
                                            </div>
                                            <div class="progress-bar-container">
                                                <div class="progress-bar" style="width: {{ $project['progress'] }}%"></div>
                                            </div>
                                        </div>
                                        <div class="project-meta">
                                            <div class="project-team">
                                                <i class="fas fa-{{ $project['type'] === 'group' ? 'users' : 'user' }}"></i>
                                                <span>{{ $project['type'] === 'group' ? $project['team_size'] . ' members' : 'Solo project' }}</span>
                                            </div>
                                            <div class="project-deadline {{ $project['is_near_deadline'] ? 'warning' : '' }}">
                                                <i class="fas fa-{{ $project['is_near_deadline'] ? 'exclamation-triangle' : 'calendar' }}"></i>
                                                <span>{{ $project['deadline'] }}</span>
                                            </div>
                                        </div>
                                        <!-- project-actions removed -->
                                    </div>
                                @empty
                                    <div class="project-card">
                                        <div class="project-header">
                                            <div class="project-title">No Projects Yet</div>
                                            <div class="project-status status-active">Getting Started</div>
                                        </div>
                                        <div class="project-description">Create your first project to start organizing your tasks and tracking progress.</div>
                                        <div class="project-progress">
                                            <div class="progress-info">
                                                <span>0% Complete</span>
                                                <span>0/0 tasks</span>
                                            </div>
                                            <div class="progress-bar-container">
                                                <div class="progress-bar" style="width: 0%"></div>
                                            </div>
                                        </div>
                                        <div class="project-meta">
                                            <div class="project-team">
                                                <i class="fas fa-info"></i>
                                                <span>Getting Started</span>
                                            </div>
                                            <div class="project-deadline">
                                                <i class="fas fa-calendar"></i>
                                                <span>No deadline</span>
                                            </div>
                                        </div>
                                        <div class="project-actions">
                                            <a href="{{ route('projects') }}" class="btn-primary">Create Project</a>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Deadlines Tab -->
                        <div class="tab-pane" id="deadlines">
                            <div class="deadlines-header">
                                <div class="deadlines-title">
                                    <h3>Deadlines ({{ $upcomingDeadlines->count() }})</h3>
                                </div>
                            </div>
                            
                            <div class="timeline-container">
                                @if($timelineData['urgent']->count() > 0)
                                    <div class="timeline-section">
                                        <div class="timeline-header urgent">
                                            <h3>Urgent - Next 24 Hours</h3>
                                        </div>
                                        <div class="timeline-items">
                                            @foreach($timelineData['urgent'] as $item)
                                                <div class="timeline-item urgent">
                                                    <div class="timeline-time">
                                                        <div class="time">{{ $item['time'] }}</div>
                                                        <div class="date">{{ $item['date'] }}</div>
                                                    </div>
                                                    <div class="timeline-content">
                                                        <div class="timeline-title">{{ $item['title'] }}</div>
                                                        <div class="timeline-project">{{ $item['project'] }}</div>
                                                        <div class="timeline-description">{{ $item['description'] ?: 'No description provided' }}</div>
                                                    </div>
                                                    <!-- timeline-actions removed -->
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                
                                @if($timelineData['week']->count() > 0)
                                    <div class="timeline-section">
                                        <div class="timeline-header warning">
                                            <h3>This Week</h3>
                                        </div>
                                        <div class="timeline-items">
                                            @foreach($timelineData['week'] as $item)
                                                <div class="timeline-item {{ $item['urgency'] }}">
                                                    <div class="timeline-time">
                                                        <div class="time">{{ $item['time'] }}</div>
                                                        <div class="date">{{ $item['date'] }}</div>
                                                    </div>
                                                    <div class="timeline-content">
                                                        <div class="timeline-title">{{ $item['title'] }}</div>
                                                        <div class="timeline-project">{{ $item['project'] }}</div>
                                                        <div class="timeline-description">{{ $item['description'] ?: 'No description provided' }}</div>
                                                    </div>
                                                    <!-- timeline-actions removed -->
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                
                                @if($timelineData['month']->count() > 0)
                                    <div class="timeline-section">
                                        <div class="timeline-header">
                                            <h3>This Month</h3>
                                        </div>
                                        <div class="timeline-items">
                                            @foreach($timelineData['month'] as $item)
                                                <div class="timeline-item {{ $item['urgency'] }}">
                                                    <div class="timeline-time">
                                                        <div class="time">{{ $item['time'] }}</div>
                                                        <div class="date">{{ $item['date'] }}</div>
                                                    </div>
                                                    <div class="timeline-content">
                                                        <div class="timeline-title">{{ $item['title'] }}</div>
                                                        <div class="timeline-project">{{ $item['project'] }}</div>
                                                        <div class="timeline-description">{{ $item['description'] ?: 'No description provided' }}</div>
                                                    </div>
                                                    <!-- timeline-actions removed -->
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                
                                @if($timelineData['urgent']->count() === 0 && $timelineData['week']->count() === 0 && $timelineData['month']->count() === 0)
                                    <div class="timeline-section">
                                        <div class="timeline-header">
                                            <h3>No Upcoming Deadlines</h3>
                                        </div>
                                        <div class="timeline-items">
                                            <div class="timeline-item normal">
                                                <div class="timeline-time">
                                                    <div class="time">--</div>
                                                    <div class="date">None</div>
                                                </div>
                                                <div class="timeline-content">
                                                    <div class="timeline-title">All caught up!</div>
                                                    <div class="timeline-project">No urgent deadlines</div>
                                                    <div class="timeline-description">You're all set with your current tasks and projects.</div>
                                                </div>
                                                <!-- timeline-actions removed -->
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab functionality
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', function() {
                const tabId = this.getAttribute('data-tab');
                
                // Remove active class from all buttons and panes
                document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
                
                // Add active class to clicked button and corresponding pane
                this.classList.add('active');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        // Filter functionality for tasks, projects, and deadlines
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from sibling filter buttons
                const siblings = this.parentElement.querySelectorAll('.filter-btn');
                siblings.forEach(btn => btn.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                console.log('Filtering by:', filter);
                
                // Here you would implement actual filtering logic
                // For now, we'll just log the filter value
            });
        });
        
        // Animate progress bars on page load
        document.addEventListener('DOMContentLoaded', function() {
            const progressBars = document.querySelectorAll('.progress-bar');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 500);
            });
        });
        
        // Add click handlers for action buttons
        document.querySelectorAll('.btn-primary, .btn-secondary, .btn-urgent, .btn-warning').forEach(button => {
            if (!button.type || button.type !== 'submit') {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Action button clicked:', this.textContent.trim());
                    // Here you would implement the actual action
                    alert('Feature coming soon: ' + this.textContent.trim());
                });
            }
        });
        
        // Progress card hover effects
        document.querySelectorAll('.progress-card, .project-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.15)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.boxShadow = '';
            });
        });

        // Dynamic Dashboard Updates
        let dashboardUpdateInterval;
        let lastUpdateTime = Date.now();

        function updateDashboardData() {
            fetch('/api/dashboard/stats', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    updateWidgets(data.stats);
                    updateTaskCounts(data.tasksByStatus);
                    updateProjectProgress(data.projectProgress);
                    updateUpcomingDeadlines(data.upcomingDeadlines);
                    updateRecentActivities(data.activities);
                    lastUpdateTime = Date.now();
                    showUpdateNotification('Dashboard updated successfully');
                } else {
                    console.error('Dashboard update failed:', data.message);
                    showUpdateNotification('Failed to update dashboard: ' + (data.message || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Dashboard update failed:', error);
                showUpdateNotification('Failed to update dashboard data', 'error');
            });
        }

        function updateWidgets(stats) {
            if (!stats) return;
            
            // Update Tasks Due Today widget
            const tasksDueTodayValue = document.querySelector('.widget:nth-child(1) .widget-value');
            const tasksDueTodayDesc = document.querySelector('.widget:nth-child(1) .widget-description');
            
            if (tasksDueTodayValue && stats.tasks_due_today !== undefined) {
                tasksDueTodayValue.textContent = stats.tasks_due_today;
                tasksDueTodayDesc.textContent = `${stats.tasks_overdue || 0} overdue, ${stats.tasks_pending || 0} pending`;
            }

            // Update Active Projects widget
            const activeProjectsValue = document.querySelector('.widget:nth-child(2) .widget-value');
            const activeProjectsDesc = document.querySelector('.widget:nth-child(2) .widget-description');
            
            if (activeProjectsValue && stats.active_projects !== undefined) {
                activeProjectsValue.textContent = stats.active_projects;
                activeProjectsDesc.textContent = `${stats.projects_nearing_deadline || 0} nearing deadline`;
            }

            // Update Completed This Week widget
            const completedThisWeekValue = document.querySelector('.widget:nth-child(3) .widget-value');
            
            if (completedThisWeekValue && stats.completed_this_week !== undefined) {
                completedThisWeekValue.textContent = stats.completed_this_week;
            }

            // Update Overall Progress widget
            const overallProgressValue = document.querySelector('.widget:nth-child(4) .widget-value');
            
            if (overallProgressValue && stats.overall_progress !== undefined) {
                overallProgressValue.textContent = stats.overall_progress + '%';
            }
        }

        function updateTaskCounts(tasksByStatus) {
            if (!tasksByStatus) return;
            
            // Update kanban column counts
            const todoCount = document.querySelector('.kanban-column:nth-child(1) .kanban-count');
            const inProgressCount = document.querySelector('.kanban-column:nth-child(2) .kanban-count');
            const completedCount = document.querySelector('.kanban-column:nth-child(3) .kanban-count');

            if (todoCount && tasksByStatus.todo) {
                const count = Array.isArray(tasksByStatus.todo) ? tasksByStatus.todo.length : (tasksByStatus.todo.length || 0);
                todoCount.textContent = count;
            }
            if (inProgressCount && tasksByStatus.in_progress) {
                const count = Array.isArray(tasksByStatus.in_progress) ? tasksByStatus.in_progress.length : (tasksByStatus.in_progress.length || 0);
                inProgressCount.textContent = count;
            }
            if (completedCount && tasksByStatus.completed) {
                const count = Array.isArray(tasksByStatus.completed) ? tasksByStatus.completed.length : (tasksByStatus.completed.length || 0);
                completedCount.textContent = count;
            }
        }

        function updateProjectProgress(projectProgress) {
            // Update project progress cards
            const progressCards = document.querySelectorAll('.progress-card');
            projectProgress.forEach((project, index) => {
                if (progressCards[index]) {
                    const progressBar = progressCards[index].querySelector('.progress-bar');
                    const percentage = progressCards[index].querySelector('.progress-percentage');
                    if (progressBar) progressBar.style.width = project.completion_percentage + '%';
                    if (percentage) percentage.textContent = project.completion_percentage + '%';
                }
            });
        }

        function updateUpcomingDeadlines(deadlines) {
            const deadlinesContainer = document.querySelector('.deadlines-list');
            if (!deadlinesContainer) return;

            deadlinesContainer.innerHTML = '';
            deadlines.forEach(deadline => {
                const deadlineItem = document.createElement('div');
                deadlineItem.className = 'deadline-item';
                deadlineItem.innerHTML = `
                    <div class="deadline-date">
                        <span class="deadline-day">${new Date(deadline.due_date).getDate()}</span>
                        <span class="deadline-month">${new Date(deadline.due_date).toLocaleString('default', { month: 'short' })}</span>
                    </div>
                    <div class="deadline-content">
                        <div class="deadline-title">${deadline.title}</div>
                        <div class="deadline-project">${deadline.project ? deadline.project.name : 'Personal Task'}</div>
                    </div>
                `;
                deadlinesContainer.appendChild(deadlineItem);
            });
        }

        function updateRecentActivities(activities) {
            const activitiesContainer = document.querySelector('.activities-list');
            if (!activitiesContainer) return;

            activitiesContainer.innerHTML = '';
            activities.forEach(activity => {
                const activityItem = document.createElement('div');
                activityItem.className = 'activity-item';
                activityItem.innerHTML = `
                    <div class="activity-icon">
                        <i class="fas fa-${activity.type === 'task_completed' ? 'check-circle' : 'plus-circle'}"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">${activity.description}</div>
                        <div class="activity-time">${formatTimeAgo(activity.created_at)}</div>
                    </div>
                `;
                activitiesContainer.appendChild(activityItem);
            });
        }

        function formatTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);
            const diffHours = Math.floor(diffMs / 3600000);
            const diffDays = Math.floor(diffMs / 86400000);

            if (diffMins < 60) return `${diffMins} minutes ago`;
            if (diffHours < 24) return `${diffHours} hours ago`;
            return `${diffDays} days ago`;
        }

        function showUpdateNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `update-notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
                <span>${message}</span>
                <span class="update-time">Last updated: ${new Date().toLocaleTimeString()}</span>
            `;
            
            // Add notification styles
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

        // Auto-update dashboard every 30 seconds
        function startDashboardAutoUpdate() {
            dashboardUpdateInterval = setInterval(updateDashboardData, 30000);
        }

        // Stop auto-update
        function stopDashboardAutoUpdate() {
            if (dashboardUpdateInterval) {
                clearInterval(dashboardUpdateInterval);
            }
        }

        // Update on visibility change (when user returns to tab)
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden && Date.now() - lastUpdateTime > 60000) {
                updateDashboardData();
            }
        });

        // Update on window focus
        window.addEventListener('focus', function() {
            if (Date.now() - lastUpdateTime > 60000) {
                updateDashboardData();
            }
        });

        // Start auto-update when page loads
        document.addEventListener('DOMContentLoaded', function() {
            startDashboardAutoUpdate();
        });
    </script>
        </div>
@endsection
