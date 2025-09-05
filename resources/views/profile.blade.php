<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - SimplyPlanned</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #8294c4;
            --primary-dark: #6a7cb0;
            --secondary: #acb1d6;
            --background: #f7fafc;
            --surface: #ffffff;
            --text: #2d3748;
            --text-light: #718096;
            --border: #e2e8f0;
            --success: #48bb78;
            --warning: #ed8936;
            --error: #f56565;
            --accent: #ffead2;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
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
        }

        .back-btn:hover {
            background: var(--primary-dark);
        }

        .profile-card {
            background: var(--surface);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: bold;
            margin: 0 auto 1rem;
            border: 4px solid rgba(255, 255, 255, 0.3);
            background-size: cover;
            background-position: center;
        }

        .profile-name {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .profile-email {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .profile-info {
            padding: 2rem;
        }

        .info-section {
            margin-bottom: 2rem;
        }

        .info-section h3 {
            color: var(--primary);
            font-size: 1.3rem;
            margin-bottom: 1rem;
            border-bottom: 2px solid var(--border);
            padding-bottom: 0.5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .info-item {
            background: var(--background);
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }

        .info-label {
            font-weight: 600;
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: var(--text);
        }

        .action-buttons {
            padding: 0 2rem 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--accent);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--secondary);
            color: white;
        }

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

            .profile-avatar {
                width: 100px;
                height: 100px;
                font-size: 2.5rem;
            }

            .profile-name {
                font-size: 1.5rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-user-circle"></i> Profile Information</h1>
            <a href="{{ route('dashboard') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <div class="profile-card">
            <div class="profile-header">
                @if($user)
                    @php
                        $nameParts = explode(' ', trim($user->name));
                        $initials = '';
                        foreach($nameParts as $part) {
                            $initials .= strtoupper(substr($part, 0, 1));
                        }
                        $initials = substr($initials, 0, 2); // Limit to 2 characters
                    @endphp
                    <div class="profile-avatar" 
                         @if($user->profile_picture) style="background-image: url('{{ asset($user->profile_picture) }}'); color: transparent;" @endif>
                        @if(!$user->profile_picture){{ $initials }}@endif
                    </div>
                    <div class="profile-name">{{ $user->name }}</div>
                    <div class="profile-email">{{ $user->email }}</div>
                @endif
            </div>

            <div class="profile-info">
                <div class="info-section">
                    <h3><i class="fas fa-info-circle"></i> Account Information</h3>
                    <div class="info-grid">
                        @if($user)
                            <div class="info-item">
                                <div class="info-label">Full Name</div>
                                <div class="info-value">{{ $user->name }}</div>
                            </div>
                            @if($user->first_name || $user->last_name)
                                <div class="info-item">
                                    <div class="info-label">First Name</div>
                                    <div class="info-value">{{ $user->first_name ?: 'Not set' }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Last Name</div>
                                    <div class="info-value">{{ $user->last_name ?: 'Not set' }}</div>
                                </div>
                            @endif
                            @if($user->nickname)
                                <div class="info-item">
                                    <div class="info-label">Nickname</div>
                                    <div class="info-value">{{ $user->nickname }}</div>
                                </div>
                            @endif
                            <div class="info-item">
                                <div class="info-label">Email Address</div>
                                <div class="info-value">{{ $user->email }}</div>
                            </div>
                            @if($user->phone)
                                <div class="info-item">
                                    <div class="info-label">Phone</div>
                                    <div class="info-value">{{ $user->phone }}</div>
                                </div>
                            @endif
                            @if($user->date_of_birth)
                                <div class="info-item">
                                    <div class="info-label">Date of Birth</div>
                                    <div class="info-value">{{ $user->date_of_birth->format('F d, Y') }}</div>
                                </div>
                            @endif
                            @if($user->gender)
                                <div class="info-item">
                                    <div class="info-label">Gender</div>
                                    <div class="info-value">{{ ucfirst(str_replace('_', ' ', $user->gender)) }}</div>
                                </div>
                            @endif
                            <div class="info-item">
                                <div class="info-label">Member Since</div>
                                <div class="info-value">{{ $user->created_at->format('F d, Y') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                @if($user && ($user->job_title || $user->company || $user->bio))
                    <div class="info-section">
                        <h3><i class="fas fa-briefcase"></i> Professional Information</h3>
                        <div class="info-grid">
                            @if($user->job_title)
                                <div class="info-item">
                                    <div class="info-label">Job Title</div>
                                    <div class="info-value">{{ $user->job_title }}</div>
                                </div>
                            @endif
                            @if($user->company)
                                <div class="info-item">
                                    <div class="info-label">Company</div>
                                    <div class="info-value">{{ $user->company }}</div>
                                </div>
                            @endif
                            @if($user->location)
                                <div class="info-item">
                                    <div class="info-label">Location</div>
                                    <div class="info-value">{{ $user->location }}</div>
                                </div>
                            @endif
                            @if($user->website)
                                <div class="info-item">
                                    <div class="info-label">Website</div>
                                    <div class="info-value">
                                        <a href="{{ $user->website }}" target="_blank" style="color: var(--primary); text-decoration: none;">
                                            {{ $user->website }} <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
                            @if($user->bio)
                                <div class="info-item" style="grid-column: 1 / -1;">
                                    <div class="info-label">Bio</div>
                                    <div class="info-value" style="white-space: pre-wrap;">{{ $user->bio }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                @if($user && $user->social_links && array_filter($user->social_links))
                    <div class="info-section">
                        <h3><i class="fas fa-share-alt"></i> Social Links</h3>
                        <div class="info-grid">
                            @foreach($user->social_links as $platform => $url)
                                @if($url)
                                    <div class="info-item">
                                        <div class="info-label">{{ ucfirst($platform) }}</div>
                                        <div class="info-value">
                                            <a href="{{ $url }}" target="_blank" style="color: var(--primary); text-decoration: none;">
                                                <i class="fab fa-{{ $platform }}"></i> 
                                                {{ parse_url($url, PHP_URL_HOST) }} 
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="action-buttons">
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit Profile
                </a>
                <button onclick="showComingSoonMessage()" class="btn btn-secondary">
                    <i class="fas fa-key"></i> Change Password
                </button>
            </div>
        </div>
    </div>

    <!-- Coming Soon Modal -->
    <div id="comingSoonModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeComingSoonMessage()">&times;</span>
            <div class="modal-body">
                <i class="fas fa-tools modal-icon"></i>
                <h3>Feature Coming Soon</h3>
                <p>The password change feature is currently under development and will be available soon!</p>
                <button onclick="closeComingSoonMessage()" class="btn btn-primary">Got it!</button>
            </div>
        </div>
    </div>

    <style>
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background-color: var(--surface);
            margin: 10% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 400px;
            position: relative;
            animation: slideIn 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .modal-body {
            padding: 2rem;
            text-align: center;
        }

        .modal-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .modal-body h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .modal-body p {
            color: var(--text-light);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .close {
            position: absolute;
            right: 15px;
            top: 15px;
            color: var(--text-light);
            font-size: 1.5rem;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close:hover,
        .close:focus {
            color: var(--text);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { 
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to { 
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 768px) {
            .modal-content {
                margin: 20% auto;
                width: 95%;
            }
            
            .modal-body {
                padding: 1.5rem;
            }
        }
    </style>

    <script>
        function showComingSoonMessage() {
            document.getElementById('comingSoonModal').style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }

        function closeComingSoonMessage() {
            document.getElementById('comingSoonModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('comingSoonModal');
            if (event.target === modal) {
                closeComingSoonMessage();
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeComingSoonMessage();
            }
        });
    </script>
</body>
</html>