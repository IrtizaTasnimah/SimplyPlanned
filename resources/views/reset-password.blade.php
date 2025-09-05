<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SimplyPlanned</title>
    <style>
        :root {
            --primary: #8294c4;
            --secondary: #acb1d6;
            --light-bg: #dbdfea;
            --accent: #ffead2;
            --text: #2d3748;
            --light-text: #f8fafc;
            --success: #48bb78;
            --error: #f56565;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        body {
            background-color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            position: relative;
            overflow-x: hidden;
        }
        
        /* Background Illustrations */
        .bg-illustration {
            position: absolute;
            opacity: 0.1;
            pointer-events: none;
            z-index: -1;
        }
        
        .bg-illustration-1 {
            top: 15%;
            left: 5%;
            transform: rotate(-20deg);
        }
        
        .bg-illustration-2 {
            bottom: 20%;
            right: 10%;
            transform: rotate(25deg);
        }
        
        /* Main Container */
        .reset-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(130, 148, 196, 0.15);
            border: 1px solid rgba(130, 148, 196, 0.1);
            width: 100%;
            max-width: 450px;
            text-align: center;
            position: relative;
            z-index: 1;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Header */
        .reset-header h1 {
            color: var(--primary);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }
        
        .reset-header p {
            color: var(--text);
            opacity: 0.8;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        
        /* Illustration */
        .reset-illustration {
            margin: 1.5rem 0;
            display: flex;
            justify-content: center;
        }
        
        /* Form Styles */
        .reset-form {
            text-align: left;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text);
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .input-container {
            position: relative;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 1rem 3rem 1rem 1rem;
            border: 2px solid var(--light-bg);
            border-radius: 12px;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            color: var(--text);
        }
        
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(130, 148, 196, 0.15);
            transform: translateY(-1px);
        }
        
        .input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
            font-size: 1.1rem;
        }
        
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--secondary);
            cursor: pointer;
            font-size: 1.1rem;
            padding: 0.2rem;
        }
        
        .password-toggle:hover {
            color: var(--primary);
        }
        
        .reset-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }
        
        .reset-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(130, 148, 196, 0.4);
        }
        
        .reset-btn:active {
            transform: translateY(0);
        }
        
        /* Success/Error Messages */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        
        .alert-success {
            background: rgba(72, 187, 120, 0.1);
            color: var(--success);
            border: 1px solid rgba(72, 187, 120, 0.2);
        }
        
        .alert-error {
            background: rgba(245, 101, 101, 0.1);
            color: var(--error);
            border: 1px solid rgba(245, 101, 101, 0.2);
        }
        
        /* Password Requirements */
        .password-requirements {
            background: rgba(130, 148, 196, 0.05);
            border: 1px solid rgba(130, 148, 196, 0.1);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        
        .password-requirements h4 {
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }
        
        .password-requirements ul {
            list-style: none;
            margin: 0;
        }
        
        .password-requirements li {
            padding: 0.2rem 0;
            color: var(--text);
            opacity: 0.8;
        }
        
        .password-requirements li:before {
            content: "•";
            color: var(--primary);
            font-weight: bold;
            margin-right: 0.5rem;
        }
        
        /* Back to Login */
        .back-to-login {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--light-bg);
        }
        
        .back-to-login a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .back-to-login a:hover {
            color: var(--secondary);
            transform: translateX(-2px);
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .reset-container {
                margin: 1rem;
                padding: 2rem;
                max-width: none;
            }
            
            .reset-header h1 {
                font-size: 1.6rem;
            }
            
            body {
                overflow-x: hidden;
                overflow-y: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Background Illustrations -->
    <div class="bg-illustration bg-illustration-1">
        <svg width="90" height="90" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- New password creation -->
            <circle cx="100" cy="100" r="50" fill="#FFEAD2" opacity="0.4"/>
            <rect x="70" y="90" width="60" height="40" rx="6" fill="#8294C4"/>
            <circle cx="85" cy="110" r="4" fill="#FFFFFF"/>
            <circle cx="100" cy="110" r="4" fill="#FFFFFF"/>
            <circle cx="115" cy="110" r="4" fill="#FFFFFF"/>
            <path d="M90 75 L90 85 L110 85 L110 75" stroke="#ACB1D6" stroke-width="4" fill="none"/>
        </svg>
    </div>
    
    <div class="bg-illustration bg-illustration-2">
        <svg width="75" height="75" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- Security check -->
            <circle cx="100" cy="100" r="40" fill="#DBDFEA" opacity="0.4"/>
            <path d="M100 70 L115 85 L100 120 L85 85 Z" fill="#8294C4"/>
            <path d="M92 100 L98 106 L108 91" stroke="#FFFFFF" stroke-width="4" fill="none"/>
        </svg>
    </div>

    <div class="reset-container">
        <div class="reset-header">
            <h1>Reset Password</h1>
            <p>Enter your new password below. Make sure it's strong and secure!</p>
        </div>
        
        <div class="reset-illustration">
            <svg width="90" height="90" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Character creating new password -->
                <ellipse cx="100" cy="180" rx="30" ry="4" fill="#DBDFEA" opacity="0.5"/>
                <rect x="85" y="120" width="30" height="60" rx="15" fill="#ACB1D6"/>
                <circle cx="100" cy="80" r="25" fill="#8294C4"/>
                
                <!-- Focused face -->
                <circle cx="92" cy="75" r="3" fill="#FFFFFF"/>
                <circle cx="108" cy="75" r="3" fill="#FFFFFF"/>
                <path d="M90 90 Q100 95 110 90" stroke="#FFFFFF" stroke-width="2" fill="none" stroke-linecap="round"/>
                
                <!-- Arms working on new lock -->
                <ellipse cx="75" cy="130" rx="6" ry="15" fill="#ACB1D6" transform="rotate(-10 75 130)"/>
                <ellipse cx="125" cy="130" rx="6" ry="15" fill="#ACB1D6" transform="rotate(10 125 130)"/>
                
                <!-- New secure lock -->
                <rect x="90" y="140" width="20" height="25" rx="3" fill="#FFEAD2"/>
                <rect x="95" y="135" width="10" height="15" rx="5" stroke="#8294C4" stroke-width="3" fill="none"/>
                <circle cx="100" cy="152" r="3" fill="#8294C4"/>
                <rect x="98" y="154" width="4" height="6" rx="2" fill="#8294C4"/>
                
                <!-- Success sparkles -->
                <circle cx="65" cy="65" r="1.5" fill="#48bb78" opacity="0.8"/>
                <path d="M65 60 L65 70 M60 65 L70 65" stroke="#48bb78" stroke-width="1" opacity="0.8"/>
                
                <circle cx="135" cy="70" r="1.5" fill="#48bb78" opacity="0.8"/>
                <path d="M135 65 L135 75 M130 70 L140 70" stroke="#48bb78" stroke-width="1" opacity="0.8"/>
                
                <circle cx="130" cy="45" r="1.5" fill="#48bb78" opacity="0.6"/>
                <path d="M130 40 L130 50 M125 45 L135 45" stroke="#48bb78" stroke-width="1" opacity="0.6"/>
            </svg>
        </div>
        
        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 1.2rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form class="reset-form" method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-container">
                    <input type="email" id="email" name="email" value="{{ $email ?? old('email') }}" required autofocus>
                    <span class="input-icon">✉</span>
                </div>
            </div>
            
            <div class="password-requirements">
                <h4>Password Requirements:</h4>
                <ul>
                    <li>At least 8 characters long</li>
                    <li>Include uppercase and lowercase letters</li>
                    <li>Include at least one number</li>
                    <li>Include at least one special character</li>
                </ul>
            </div>
            
            <div class="form-group">
                <label for="password">New Password</label>
                <div class="input-container">
                    <input type="password" id="password" name="password" required placeholder="Enter your new password">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">👁</button>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <div class="input-container">
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Confirm your new password">
                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">👁</button>
                </div>
            </div>
            
            <button type="submit" class="reset-btn">Reset Password</button>
        </form>
        
        <div class="back-to-login">
            <a href="{{ route('login') }}">
                ← Back to Login
            </a>
        </div>
    </div>
    
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggle = field.nextElementSibling;
            
            if (field.type === 'password') {
                field.type = 'text';
                toggle.textContent = '🙈';
            } else {
                field.type = 'password';
                toggle.textContent = '👁';
            }
        }
    </script>
</body>
</html>
