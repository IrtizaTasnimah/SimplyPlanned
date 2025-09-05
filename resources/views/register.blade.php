<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        /* Color palette from the image */
        :root {
            --primary: #8294C4;
            --secondary: #ACB1D6;
            --light: #DBDFEA;
            --accent: #FFEAD2;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: url('/background2.jpg') no-repeat center center/cover;
            filter: blur(12px) brightness(0.9);
            z-index: -1;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            position: relative;
            padding: 20px 0;
        }
        
        /* Background Illustrations */
        .bg-illustration {
            position: absolute;
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
        }
        
        .bg-illustration-1 {
            top: 5%;
            left: 8%;
            transform: rotate(-20deg);
        }
        
        .bg-illustration-2 {
            bottom: 10%;
            right: 5%;
            transform: rotate(25deg);
        }
        
        .bg-illustration-3 {
            top: 50%;
            left: 2%;
            transform: rotate(-35deg);
        }
        
        .bg-illustration-4 {
            top: 15%;
            right: 10%;
            transform: rotate(15deg);
        }
        
        .bg-illustration-5 {
            bottom: 40%;
            left: 15%;
            transform: rotate(45deg);
        }

    /* Removed duplicate body::before. Only one fixed blurry background remains. */

        .container {
            background-color: rgba(255, 255, 255, 0.7); /* More transparent */
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
            padding: 40px;
            margin: 20px;
            position: relative;
            z-index: 10;
        }

        h1 {
            color: var(--primary);
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.2rem;
        }
        
        /* Register Illustration */
        .register-illustration {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        
        .register-illustration svg {
            width: 140px;
            height: 140px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 1rem;
        }

        input, select {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: rgba(255, 255, 255, 0.8);
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(130, 148, 196, 0.3);
        }

        .password-strength {
            height: 5px;
            background-color: #eee;
            border-radius: 5px;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s, background-color 0.3s;
        }

        .terms {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }

        .terms input {
            width: auto;
            margin-right: 10px;
            transform: scale(1.2);
        }

        .terms label {
            margin-bottom: 0;
        }

        button {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            width: 100%;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background-color: #6d7fb0;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #666;
            font-size: 1rem;
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .error {
            color: #e74c3c;
            font-size: 0.9rem;
            margin-top: 5px;
            display: none;
        }

        input.invalid {
            border-color: #e74c3c;
        }

        .photo-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
        }

        .photo-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #f5f5f5;
            overflow: hidden;
            margin-bottom: 15px;
            border: 3px solid var(--secondary);
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-preview i {
            font-size: 30px;
            color: #aaa;
        }

        .photo-upload label {
            background-color: var(--secondary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .photo-upload label:hover {
            background-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .photo-upload input[type="file"] {
            display: none;
        }

        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .container {
                padding: 30px 20px;
                margin: 15px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .home-button {
                font-size: 0.9rem;
                padding: 8px 12px;
            }
        }

        .home-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .home-button:hover {
            background-color: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .home-button i {
            margin-right: 5px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Background Illustrations -->
    <div class="bg-illustration bg-illustration-1">
        <svg width="100" height="100" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="60" y="40" width="80" height="100" rx="12" fill="#ACB1D6"/>
            <rect x="70" y="50" width="60" height="8" rx="4" fill="#8294C4"/>
            <rect x="70" y="65" width="45" height="6" rx="3" fill="#8294C4"/>
            <rect x="70" y="78" width="35" height="6" rx="3" fill="#DBDFEA"/>
            <circle cx="150" cy="50" r="15" fill="#FFEAD2"/>
            <path d="M140 45 L150 40 L160 45 L150 60 Z" fill="#8294C4"/>
        </svg>
    </div>
    
    <div class="bg-illustration bg-illustration-2">
        <svg width="120" height="120" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="100" cy="100" r="70" fill="#FFEAD2"/>
            <circle cx="80" cy="85" r="8" fill="#8294C4"/>
            <circle cx="120" cy="85" r="8" fill="#8294C4"/>
            <path d="M75 125 Q100 145 125 125" stroke="#8294C4" stroke-width="5" fill="none" stroke-linecap="round"/>
            <ellipse cx="60" cy="60" rx="8" ry="15" fill="#ACB1D6" transform="rotate(-30 60 60)"/>
            <ellipse cx="140" cy="60" rx="8" ry="15" fill="#ACB1D6" transform="rotate(30 140 60)"/>
        </svg>
    </div>
    
    <div class="bg-illustration bg-illustration-3">
        <svg width="90" height="90" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="70" y="50" width="60" height="80" rx="8" fill="#ACB1D6"/>
            <rect x="80" y="40" width="40" height="50" rx="20" fill="#8294C4"/>
            <circle cx="90" cy="55" r="3" fill="#FFFFFF"/>
            <circle cx="110" cy="55" r="3" fill="#FFFFFF"/>
            <path d="M85 70 Q100 80 115 70" stroke="#FFFFFF" stroke-width="2" fill="none"/>
            <rect x="95" y="95" width="10" height="25" fill="#DBDFEA"/>
            <rect x="75" y="115" width="15" height="15" fill="#FFEAD2"/>
            <rect x="110" y="115" width="15" height="15" fill="#FFEAD2"/>
        </svg>
    </div>
    
    <div class="bg-illustration bg-illustration-4">
        <svg width="80" height="80" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <polygon points="100,30 130,70 70,70" fill="#FFEAD2"/>
            <rect x="85" y="70" width="30" height="50" fill="#ACB1D6"/>
            <rect x="90" y="80" width="20" height="15" fill="#8294C4"/>
            <circle cx="75" cy="50" r="4" fill="#DBDFEA"/>
            <circle cx="125" cy="50" r="4" fill="#DBDFEA"/>
            <circle cx="60" cy="90" r="3" fill="#8294C4"/>
            <circle cx="140" cy="90" r="3" fill="#8294C4"/>
        </svg>
    </div>
    
    <div class="bg-illustration bg-illustration-5">
        <svg width="70" height="70" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="100" cy="100" r="50" fill="#DBDFEA"/>
            <rect x="80" y="80" width="40" height="40" rx="8" fill="#ACB1D6"/>
            <circle cx="90" cy="90" r="5" fill="#8294C4"/>
            <circle cx="110" cy="90" r="5" fill="#8294C4"/>
            <rect x="85" y="105" width="30" height="4" rx="2" fill="#FFEAD2"/>
            <rect x="90" y="115" width="20" height="4" rx="2" fill="#FFEAD2"/>
        </svg>
    </div>
    
    <a href="{{ route('welcome') }}" class="home-button">
        <i class="fas fa-arrow-left"></i> Go to Home
    </a>
    <div class="container">
        <div class="register-illustration">
            <svg width="140" height="140" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Main character creating account -->
                <ellipse cx="100" cy="180" rx="45" ry="8" fill="#DBDFEA" opacity="0.4"/>
                
                <!-- Body -->
                <rect x="80" y="110" width="40" height="70" rx="20" fill="#ACB1D6"/>
                
                <!-- Head -->
                <circle cx="100" cy="70" r="35" fill="#8294C4"/>
                
                <!-- Face -->
                <circle cx="88" cy="65" r="5" fill="#FFFFFF"/>
                <circle cx="112" cy="65" r="5" fill="#FFFFFF"/>
                <path d="M85 85 Q100 95 115 85" stroke="#FFFFFF" stroke-width="3" fill="none" stroke-linecap="round"/>
                
                <!-- Arms -->
                <ellipse cx="60" cy="130" rx="10" ry="25" fill="#ACB1D6" transform="rotate(-20 60 130)"/>
                <ellipse cx="140" cy="130" rx="10" ry="25" fill="#ACB1D6" transform="rotate(20 140 130)"/>
                
                <!-- Registration form/device -->
                <rect x="35" y="110" width="30" height="45" rx="5" fill="#FFFFFF" stroke="#8294C4" stroke-width="2"/>
                <rect x="40" y="118" width="20" height="3" rx="1" fill="#8294C4"/>
                <rect x="40" y="125" width="15" height="3" rx="1" fill="#ACB1D6"/>
                <rect x="40" y="132" width="18" height="3" rx="1" fill="#ACB1D6"/>
                <rect x="40" y="139" width="12" height="3" rx="1" fill="#DBDFEA"/>
                <circle cx="50" cy="148" r="4" fill="#FFEAD2"/>
                
                <!-- Welcoming gesture device on right -->
                <rect x="135" y="115" width="30" height="40" rx="5" fill="#FFEAD2" stroke="#ACB1D6" stroke-width="2"/>
                <circle cx="150" cy="125" r="3" fill="#8294C4"/>
                <rect x="145" y="135" width="10" height="2" rx="1" fill="#8294C4"/>
                <rect x="143" y="140" width="14" height="2" rx="1" fill="#ACB1D6"/>
                
                <!-- Floating celebration elements -->
                <circle cx="50" cy="50" r="4" fill="#FFEAD2" opacity="0.8"/>
                <circle cx="150" cy="45" r="3" fill="#ACB1D6" opacity="0.8"/>
                <circle cx="40" cy="80" r="2" fill="#8294C4" opacity="0.6"/>
                <circle cx="160" cy="75" r="3" fill="#FFEAD2" opacity="0.7"/>
                <circle cx="170" cy="100" r="2" fill="#DBDFEA" opacity="0.8"/>
                <circle cx="30" cy="100" r="3" fill="#ACB1D6" opacity="0.6"/>
                
                <!-- Welcome stars -->
                <g transform="translate(25,35)">
                    <polygon points="5,0 6,3 10,3 7,5 8,9 5,7 2,9 3,5 0,3 4,3" fill="#FFEAD2"/>
                </g>
                <g transform="translate(170,55)">
                    <polygon points="4,0 5,2 8,2 6,4 7,7 4,5 1,7 2,4 0,2 3,2" fill="#8294C4"/>
                </g>
            </svg>
        </div>
        <h1>Create Your Account</h1>
        <form method="POST" action="{{ url('/register') }}" enctype="multipart/form-data">
            @csrf
            <div class="photo-upload">
                <div class="photo-preview" id="photoPreview">
                    <i class="fas fa-user"></i>
                </div>
                <label for="profile_picture">Choose Profile Photo (Optional)</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/*">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="firstName">First Name*</label>
                    <input type="text" id="firstName" name="firstName" value="{{ old('firstName') }}" required>
                    <div class="error" id="firstNameError">Please enter your first name</div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="lastName">Last Name*</label>
                <input type="text" id="lastName" name="lastName" value="{{ old('lastName') }}" required>
                <div class="error" id="lastNameError">Please enter your last name</div>
            </div>
            
            <div class="form-group">
                <label for="nickname">Nickname (Optional)</label>
                <input type="text" id="nickname" name="nickname" value="{{ old('nickname') }}" placeholder="Enter your nickname">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address*</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="error" style="display: block; color: #e74c3c; font-weight: bold;">{{ $message }}</div>
                @enderror
                <div class="error" id="emailError">Please enter a valid email address</div>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number*</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                <div class="error" id="phoneError">Please enter a valid phone number</div>
            </div>
            
            <div class="form-group">
                <label for="password">Password*</label>
                <input type="password" id="password" name="password" required>
                <div class="password-strength">
                    <div class="strength-bar" id="strengthBar"></div>
                </div>
                <div class="error" id="passwordError">Password must be at least 8 characters</div>
            </div>
            
            <div class="form-group">
                <label for="confirmPassword">Confirm Password*</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
                <div class="error" id="confirmPasswordError">Passwords do not match</div>
            </div>
            
            <!-- Gender field removed -->
            
            <!-- Terms of Service checkbox removed -->
            
            <button type="submit">Register Now</button>
            
            <div class="login-link">
                Already have an account? <a href="{{ route('login') }}">Log in</a>
            </div>
        </form>
    </div>

    <script>
        // JavaScript validation removed to allow form submission to backend
        
    // Password strength indicator removed

        // Photo upload preview
        document.getElementById('photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('photoPreview');
                    preview.innerHTML = '';
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    preview.appendChild(img);
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>