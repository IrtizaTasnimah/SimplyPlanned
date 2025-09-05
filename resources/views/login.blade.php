<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SimplyPlanned</title>
    <style>
        :root {
            --primary: #8294c4;
            --secondary: #acb1d6;
            --light-bg: #dbdfea;
            --accent: #ffead2;
            --text: #2d3748;
            --light-text: #f8fafc;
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
            padding: 2rem 1rem;
            /* Hide scrollbar but keep scroll functionality */
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* Internet Explorer 10+ */
        }
        
        /* Hide scrollbar for Chrome, Safari and Opera */
        body::-webkit-scrollbar {
            display: none;
        }
        
        /* Background Illustrations */
        .bg-illustration {
            position: fixed;
            opacity: 0.1;
            pointer-events: none;
            z-index: -1;
        }
        
        .bg-illustration-1 {
            top: 10%;
            left: 10%;
            transform: rotate(-15deg);
        }
        
        .bg-illustration-2 {
            bottom: 15%;
            right: 10%;
            transform: rotate(15deg);
        }
        
        .bg-illustration-3 {
            top: 60%;
            left: 5%;
            transform: rotate(-25deg);
        }
        
        .bg-illustration-4 {
            top: 20%;
            right: 15%;
            transform: rotate(10deg);
        }
        
        .login-container {
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(130, 148, 196, 0.15);
            padding: 3rem;
            width: 100%;
            max-width: 420px;
            position: relative;
            overflow: visible;
            max-height: 90vh;
            overflow-y: auto;
            /* Hide scrollbar but keep scroll functionality */
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* Internet Explorer 10+ */
        }
        
        /* Hide scrollbar for Chrome, Safari and Opera */
        .login-container::-webkit-scrollbar {
            display: none;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            background-color: var(--primary);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .logo h2 {
            color: var(--primary);
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-header h1 {
            color: var(--text);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .login-header p {
            color: #64748b;
            font-size: 0.95rem;
        }
        
        /* Main Login Illustration */
        .login-illustration {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        
        .login-illustration svg {
            width: 120px;
            height: 120px;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text);
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s;
            background-color: #fafafa;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(130, 148, 196, 0.1);
        }
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .remember-me input[type="checkbox"] {
            width: auto;
        }
        
        .forgot-password {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .forgot-password:hover {
            text-decoration: underline;
        }
        
        .login-btn {
            width: 100%;
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0.9rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 1.5rem;
        }
        
        .login-btn:hover {
            background-color: #6d83bb;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(130, 148, 196, 0.3);
        }
        
        .signup-link {
            text-align: center;
            font-size: 0.9rem;
            color: #64748b;
        }
        
        .signup-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }
        
        .signup-link a:hover {
            text-decoration: underline;
        }
        
        .back-home {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(130, 148, 196, 0.2);
        }
        
        .back-home:hover {
            background-color: var(--secondary);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(130, 148, 196, 0.3);
            text-decoration: none;
        }
        
        .alert {
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        
        .alert-danger {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        @media (max-width: 480px) {
            body {
                padding: 1rem;
                align-items: flex-start;
                padding-top: 2rem;
            }
            
            .login-container {
                padding: 2rem;
                max-height: none;
            }
        }
    </style>
</head>
<body>
    <!-- Background Illustrations -->
    <div class="bg-illustration bg-illustration-1">
        <svg width="80" height="80" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="50" y="70" width="100" height="80" rx="12" fill="#8294C4"/>
            <circle cx="100" cy="90" r="8" fill="#FFFFFF"/>
            <rect x="85" y="110" width="30" height="4" rx="2" fill="#FFFFFF"/>
            <rect x="80" y="120" width="40" height="4" rx="2" fill="#ACB1D6"/>
            <rect x="90" y="130" width="20" height="4" rx="2" fill="#FFEAD2"/>
            <circle cx="70" cy="50" r="6" fill="#FFEAD2"/>
            <circle cx="130" cy="45" r="4" fill="#DBDFEA"/>
        </svg>
    </div>
    
    <div class="bg-illustration bg-illustration-2">
        <svg width="100" height="100" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="60" y="60" width="80" height="80" rx="20" fill="#ACB1D6"/>
            <circle cx="85" cy="85" r="6" fill="#8294C4"/>
            <circle cx="115" cy="85" r="6" fill="#8294C4"/>
            <path d="M85 115 Q100 125 115 115" stroke="#8294C4" stroke-width="3" fill="none" stroke-linecap="round"/>
            <rect x="90" y="40" width="20" height="25" rx="10" fill="#FFEAD2"/>
            <circle cx="100" cy="35" r="8" fill="#DBDFEA"/>
        </svg>
    </div>
    
    <div class="bg-illustration bg-illustration-3">
        <svg width="90" height="90" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="100" cy="100" r="50" fill="#FFEAD2"/>
            <rect x="80" y="80" width="8" height="40" rx="4" fill="#8294C4"/>
            <rect x="92" y="85" width="16" height="30" rx="8" fill="#ACB1D6"/>
            <rect x="112" y="80" width="8" height="40" rx="4" fill="#8294C4"/>
            <circle cx="100" cy="60" r="12" fill="#DBDFEA"/>
            <rect x="95" y="50" width="10" height="8" rx="5" fill="#8294C4"/>
        </svg>
    </div>
    
    <div class="bg-illustration bg-illustration-4">
        <svg width="70" height="70" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="70" y="50" width="60" height="80" rx="8" fill="#DBDFEA"/>
            <rect x="80" y="60" width="40" height="6" rx="3" fill="#8294C4"/>
            <rect x="80" y="75" width="30" height="6" rx="3" fill="#ACB1D6"/>
            <rect x="80" y="90" width="35" height="6" rx="3" fill="#8294C4"/>
            <rect x="80" y="105" width="25" height="6" rx="3" fill="#FFEAD2"/>
            <circle cx="150" cy="70" r="15" fill="#ACB1D6"/>
            <rect x="145" y="65" width="10" height="10" rx="2" fill="#8294C4"/>
        </svg>
    </div>
    
    <a href="{{ url('/') }}" class="back-home">
        ← Back to Home
    </a>
    
    <div class="login-container">
        <div class="logo">
            <h2>SimplyPlanned</h2>
        </div>
        
        <div class="login-header">
            <div class="login-illustration">
                <svg width="120" height="120" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Welcome back character -->
                    <ellipse cx="100" cy="180" rx="35" ry="5" fill="#DBDFEA" opacity="0.5"/>
                    
                    <!-- Character body -->
                    <rect x="85" y="120" width="30" height="60" rx="15" fill="#ACB1D6"/>
                    <circle cx="100" cy="80" r="28" fill="#8294C4"/>
                    
                    <!-- Welcoming face -->
                    <circle cx="92" cy="75" r="3" fill="#FFFFFF"/>
                    <circle cx="108" cy="75" r="3" fill="#FFFFFF"/>
                    <path d="M88 95 Q100 105 112 95" stroke="#FFFFFF" stroke-width="2" fill="none" stroke-linecap="round"/>
                    
                    <!-- Arms in welcoming gesture -->
                    <ellipse cx="65" cy="135" rx="7" ry="18" fill="#ACB1D6" transform="rotate(-45 65 135)"/>
                    <ellipse cx="135" cy="135" rx="7" ry="18" fill="#ACB1D6" transform="rotate(45 135 135)"/>
                    
                    <!-- Login key/access symbol -->
                    <circle cx="45" cy="110" r="12" fill="#FFEAD2"/>
                    <rect x="42" y="106" width="6" height="8" rx="3" fill="#8294C4"/>
                    <rect x="35" y="115" width="20" height="4" rx="2" fill="#8294C4"/>
                    <rect x="35" y="122" width="8" height="3" rx="1" fill="#8294C4"/>
                    <rect x="47" y="122" width="8" height="3" rx="1" fill="#8294C4"/>
                    
                    <!-- Security shield -->
                    <path d="M155 100 L165 110 L155 130 L145 110 Z" fill="#FFEAD2"/>
                    <circle cx="155" cy="115" r="6" fill="#8294C4"/>
                    <path d="M152 115 L154 117 L158 113" stroke="#FFFFFF" stroke-width="2" fill="none" stroke-linecap="round"/>
                    
                    <!-- Floating welcome elements -->
                    <circle cx="55" cy="55" r="2" fill="#FFEAD2" opacity="0.8"/>
                    <circle cx="145" cy="50" r="3" fill="#ACB1D6" opacity="0.8"/>
                    <circle cx="40" cy="85" r="2" fill="#8294C4" opacity="0.6"/>
                    <circle cx="160" cy="80" r="2" fill="#DBDFEA" opacity="0.7"/>
                    
                    <!-- Login arrows/direction -->
                    <path d="M25 70 L35 75 L25 80" stroke="#ACB1D6" stroke-width="2" fill="none" stroke-linecap="round"/>
                    <path d="M175 70 L165 75 L175 80" stroke="#ACB1D6" stroke-width="2" fill="none" stroke-linecap="round"/>
                </svg>
            </div>
            <h1>Welcome back</h1>
            <p>log in to your account to continue</p>
        </div>
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="Enter your email" autofocus>
                @error('email')
                    <div style="color: #FF6B6B; font-size: 0.9rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
                @error('password')
                    <div style="color: #FF6B6B; font-size: 0.9rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-options">
                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>
                <a href="{{ route('password.request') }}" class="forgot-password">Forgot password?</a>
            </div>
            
            <button type="submit" class="login-btn">Log In</button>
        </form>
        
        <div class="signup-link">
            Don't have an account? <a href="{{ route('register') }}">Sign up</a>
        </div>
    </div>
</body>
</html>