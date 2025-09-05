<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - SimplyPlanned</title>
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
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            background: var(--surface);
            padding: 1.5rem 2rem;
            border-radius: 15px;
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
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid;
        }

        .alert-success {
            background: rgba(72, 187, 120, 0.1);
            color: var(--success);
            border-color: var(--success);
        }

        .alert-error {
            background: rgba(245, 101, 101, 0.1);
            color: var(--error);
            border-color: var(--error);
        }

        /* Main Form Card */
        .edit-card {
            background: var(--surface);
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
            border: 3px solid rgba(255, 255, 255, 0.3);
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
            background-size: cover;
            background-position: center;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
            background-color: rgba(255, 255, 255, 0.3);
        }

        .avatar-upload {
            position: absolute;
            bottom: -5px;
            right: -5px;
            width: 30px;
            height: 30px;
            background: var(--accent);
            border: 2px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 0.9rem;
        }

        .file-upload {
            display: none;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .card-body {
            padding: 2rem;
        }

        .form-sections {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .form-section {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            background: var(--background);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
            font-weight: 600;
            font-size: 1.1rem;
            border-bottom: 2px solid var(--border);
            padding-bottom: 0.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="url"],
        input[type="date"],
        select,
        textarea {
            padding: 0.75rem 1rem;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            background: var(--surface);
            transition: all 0.3s;
            color: var(--text);
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(130, 148, 196, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        select {
            cursor: pointer;
        }

        /* Action Buttons */
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            padding: 2rem;
            background: var(--background);
            border-top: 1px solid var(--border);
        }

        .btn {
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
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
            background: var(--border);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--text-light);
            color: white;
        }

        .btn-danger {
            background: var(--error);
            color: white;
        }

        .btn-danger:hover {
            background: #e53e3e;
            transform: translateY(-2px);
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

            .form-actions {
                flex-direction: column;
            }
        }

        /* Loading State */
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Custom File Upload */
        .file-upload {
            display: none;
        }

        .upload-placeholder {
            text-align: center;
            padding: 2rem;
            border: 2px dashed var(--border);
            border-radius: 8px;
            color: var(--text-light);
            cursor: pointer;
            transition: all 0.3s;
        }

        .upload-placeholder:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(130, 148, 196, 0.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-edit"></i>
                Edit Profile
            </h1>
            <a href="{{ route('profile') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Profile
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                Please correct the following errors:
                <ul style="margin: 0.5rem 0 0 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="MAX_FILE_SIZE" value="5242880"> <!-- 5MB in bytes -->
            
            <div class="edit-card">
                <div class="card-header">
                    @php
                        $user = auth()->user();
                        $nameParts = explode(' ', trim($user->name));
                        $initials = '';
                        foreach($nameParts as $part) {
                            $initials .= strtoupper(substr($part, 0, 1));
                        }
                        $initials = substr($initials, 0, 2);
                    @endphp
                    <div class="profile-avatar" onclick="document.getElementById('profile_picture').click()" 
                         @if($user->profile_picture) style="background-image: url('{{ asset($user->profile_picture) }}'); color: transparent;" @endif>
                        @if(!$user->profile_picture){{ $initials }}@endif
                        <div class="avatar-upload">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*" class="file-upload">
                    @error('profile_picture')
                        <div class="error-message" style="color: #f56565; background: rgba(245, 101, 101, 0.1); padding: 0.5rem; border-radius: 5px; margin-top: 0.5rem; font-size: 0.9rem; text-align: center;">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </div>
                    @enderror
                    <h2>Update Your Information</h2>
                    @if($user->profile_picture)
                        <p style="margin-top: 0.5rem; opacity: 0.9; font-size: 0.9rem;">Click on your photo to change it</p>
                    @else
                        <p style="margin-top: 0.5rem; opacity: 0.9; font-size: 0.9rem;">Click the camera icon to add a profile photo</p>
                    @endif
                </div>

                <div class="card-body">
                    <div class="form-sections">
                        <!-- Personal Information -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fas fa-user"></i>
                                Personal Information
                            </div>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="first_name">
                                        <i class="fas fa-user"></i>
                                        First Name
                                    </label>
                                    <input type="text" id="first_name" name="first_name" 
                                           value="{{ old('first_name', $user->first_name) }}" 
                                           placeholder="Enter your first name">
                                </div>
                                <div class="form-group">
                                    <label for="last_name">
                                        <i class="fas fa-user"></i>
                                        Last Name
                                    </label>
                                    <input type="text" id="last_name" name="last_name" 
                                           value="{{ old('last_name', $user->last_name) }}" 
                                           placeholder="Enter your last name">
                                </div>
                                <div class="form-group">
                                    <label for="nickname">
                                        <i class="fas fa-smile"></i>
                                        Nickname (Optional)
                                    </label>
                                    <input type="text" id="nickname" name="nickname" 
                                           value="{{ old('nickname', $user->nickname) }}" 
                                           placeholder="Enter your nickname">
                                </div>
                                <div class="form-group">
                                    <label for="date_of_birth">
                                        <i class="fas fa-birthday-cake"></i>
                                        Date of Birth
                                    </label>
                                    <input type="date" id="date_of_birth" name="date_of_birth" 
                                           value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}">
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fas fa-envelope"></i>
                                Contact Information
                            </div>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="email">
                                        <i class="fas fa-envelope"></i>
                                        Email Address *
                                    </label>
                                    <input type="email" id="email" name="email" required
                                           value="{{ old('email', $user->email) }}" 
                                           placeholder="Enter your email address">
                                </div>
                                <div class="form-group">
                                    <label for="phone">
                                        <i class="fas fa-phone"></i>
                                        Phone Number
                                    </label>
                                    <input type="tel" id="phone" name="phone" 
                                           value="{{ old('phone', $user->phone) }}" 
                                           placeholder="Enter your phone number">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('profile') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Auto-update full name based on first and last name
        function updateFullName() {
            const firstName = document.getElementById('first_name').value.trim();
            const lastName = document.getElementById('last_name').value.trim();
            const nickname = document.getElementById('nickname').value.trim();
            
            let fullName = '';
            if (firstName) fullName += firstName;
            if (lastName) fullName += (fullName ? ' ' : '') + lastName;
            // Note: nickname is not included in the full name display
            
            // Update the avatar initials
            if (fullName) {
                const nameParts = fullName.split(' ');
                let initials = '';
                nameParts.forEach(part => {
                    if (part) {
                        initials += part.charAt(0).toUpperCase();
                    }
                });
                document.querySelector('.profile-avatar').textContent = initials.substring(0, 2) || 'U';
            }
        }

        document.getElementById('first_name').addEventListener('input', updateFullName);
        document.getElementById('last_name').addEventListener('input', updateFullName);
        document.getElementById('nickname').addEventListener('input', updateFullName);

        // Profile picture preview and validation
        document.getElementById('profile_picture').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file size (5MB)
                if (file.size > 5120 * 1024) {
                    alert('File is too large. Please choose a file smaller than 5MB.');
                    e.target.value = '';
                    return;
                }
                
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Please choose a valid image file (JPG, PNG, or GIF).');
                    e.target.value = '';
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    const avatar = document.querySelector('.profile-avatar');
                    avatar.style.backgroundImage = `url(${e.target.result})`;
                    avatar.style.backgroundSize = 'cover';
                    avatar.style.backgroundPosition = 'center';
                    avatar.style.color = 'transparent';
                    avatar.textContent = '';
                };
                reader.readAsDataURL(file);
            }
        });

        // Add form submission feedback
        document.querySelector('form').addEventListener('submit', function(e) {
            const submitBtn = document.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating Profile...';
            submitBtn.disabled = true;
            
            // Re-enable button after 5 seconds in case of error
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        });
    </script>
</body>
</html>
