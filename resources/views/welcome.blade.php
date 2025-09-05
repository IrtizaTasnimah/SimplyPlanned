<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SimplyPlanned - Project and Task Management</title>
    <style>
        :root {
            --primary: #8294c4;
            --secondary: #acb1d6;
            --accent: #dbdfea;
            --highlight: #ffead2;
            --text: #333333;
            --light-text: #f8f8f8;
            --bg: #f5f5f5;
            --card-bg: rgba(255, 255, 255, 0.85);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--bg);
            color: var(--text);
            background-image: linear-gradient(135deg, rgba(130, 148, 196, 0.1) 0%, rgba(255, 234, 210, 0.1) 100%);
        }
        
        header {
            background-color: var(--primary);
            color: var(--light-text);
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 1.5rem;
        }
        
        nav ul li a {
            color: var(--light-text);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        nav ul li a:hover {
            color: var(--highlight);
        }
        
        .auth-buttons {
            display: flex;
            gap: 1rem;
        }
        
        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 4px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: var(--highlight);
            color: var(--text);
        }
        
        .btn-primary:hover {
            background-color: #ffe0b9;
        }
        
        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--highlight);
            color: var(--highlight);
        }
        
        .btn-outline:hover {
            background-color: var(--highlight);
            color: var(--text);
        }
        
        main {
            padding: 3rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .hero {
            margin-bottom: 4rem;
            padding: 2rem 0;
        }
        
        .hero-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .hero-text {
            flex: 1;
            text-align: left;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            line-height: 1.6;
            color: var(--text);
        }
        
        .hero-illustration {
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .hero-illustration svg {
            max-width: 100%;
            height: auto;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }
        
        /* Illustration Slideshow Styles */
        .illustration-slideshow {
            position: relative;
            width: 300px;
            height: 250px;
        }
        
        .illustration-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 0.8s ease-in-out;
        }
        
        .illustration-slide.active {
            opacity: 1;
        }
        
        .illustration-slide svg {
            width: 100%;
            height: 100%;
        }
        
        /* Slideshow Styles */
        .slideshow-container {
            position: relative;
            max-width: 1000px;
            margin: 0 auto;
            perspective: 1000px;
        }
        
        .slideshow {
            position: relative;
            height: 500px;
            overflow: hidden;
        }
        
        .feature-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            padding: 2rem;
            background-color: var(--card-bg);
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            opacity: 0;
            transition: opacity 0.7s ease-in-out, transform 0.7s ease-in-out;
            transform-style: preserve-3d;
        }
        
        .feature-slide.active {
            opacity: 1;
            transform: translateX(0) rotateY(0deg);
            z-index: 10;
        }
        
        .feature-slide.next {
            transform: translateX(100%) rotateY(20deg);
            z-index: 5;
        }
        
        .feature-slide.prev {
            transform: translateX(-100%) rotateY(-20deg);
            z-index: 5;
        }
        
        .feature-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 1rem;
        }
        
        .feature-title {
            font-size: 1.8rem;
            color: var(--primary);
        }
        
        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1.5rem;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.7);
            transition: transform 0.3s, box-shadow 0.3s;
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        
        .feature-content h3 {
            margin-bottom: 0.5rem;
            color: var(--primary);
        }
        
        .slideshow-nav {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
            gap: 1rem;
        }
        
        .slide-btn {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: var(--secondary);
            border: none;
            cursor: pointer;
            opacity: 0.5;
            transition: opacity 0.3s;
        }
        
        .slide-btn.active {
            opacity: 1;
            background-color: var(--primary);
        }
        
        footer {
            background-color: var(--primary);
            color: var(--light-text);
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @media (max-width: 768px) {
            .hero-content {
                flex-direction: column;
                text-align: center;
                gap: 2rem;
            }
            
            .hero-text {
                text-align: center;
            }
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .hero-illustration svg {
                width: 250px;
                height: auto;
            }
            
            .slideshow {
                height: auto;
                min-height: 500px;
            }
            
            .feature-slide {
                position: relative;
                opacity: 0;
                height: auto;
                margin-bottom: 2rem;
            }
            
            .feature-slide.active {
                opacity: 1;
                transform: none;
            }
            
            .feature-list {
                gap: 1rem;
            }
            
            .feature-item {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    @if(session('success'))
        <div style="background: #dbdfea; color: #2d3748; padding: 1rem; text-align: center; font-weight: 600; border-radius: 8px; margin: 1rem auto; max-width: 500px;">
            {{ session('success') }}
        </div>
    @endif
    <header>
        <div class="logo">SimplyPlanned</div>
        <div class="auth-buttons">
            <a href="{{ route('login') }}">
                <button class="btn btn-outline">Login</button>
            </a>
            <a href="{{ route('register') }}">
                <button class="btn btn-primary">Create an Account</button>
            </a>
        </div>
    </header>
    
    <main>
        <section class="hero">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Streamline Your Projects with Ease</h1>
                    <p>SimplyPlanned helps teams organize, track, and manage their work in one collaborative space. From simple task lists to complex project management, we've got you covered.</p>
                    <!-- Get Started button removed -->
                </div>
                <div class="hero-illustration">
                    <div class="illustration-slideshow">
                        <!-- Illustration 1 - Planning -->
                        <div class="illustration-slide active">
                            <svg width="300" height="250" viewBox="0 0 300 250" xmlns="http://www.w3.org/2000/svg">
                                <!-- Background circle -->
                                <circle cx="150" cy="125" r="110" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
                                
                                <!-- Stick figure -->
                                <!-- Head -->
                                <circle cx="150" cy="60" r="15" fill="#6b7280" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Body -->
                                <line x1="150" y1="75" x2="150" y2="140" stroke="#374151" stroke-width="3"/>
                                
                                <!-- Arms pointing to notes -->
                                <line x1="150" y1="95" x2="120" y2="90" stroke="#374151" stroke-width="2"/>
                                <line x1="150" y1="95" x2="180" y2="85" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Legs -->
                                <line x1="150" y1="140" x2="130" y2="170" stroke="#374151" stroke-width="2"/>
                                <line x1="150" y1="140" x2="170" y2="170" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Colorful sticky notes in organized pattern -->
                                <!-- Note 1 - Red (To Do) -->
                                <rect x="85" y="75" width="25" height="25" fill="#ef4444" rx="2"/>
                                <rect x="85" y="70" width="25" height="5" fill="#dc2626" rx="1"/>
                                <line x1="90" y1="83" x2="105" y2="83" stroke="#ffffff" stroke-width="1"/>
                                <line x1="90" y1="88" x2="100" y2="88" stroke="#ffffff" stroke-width="1"/>
                                <line x1="90" y1="93" x2="105" y2="93" stroke="#ffffff" stroke-width="1"/>
                                
                                <!-- Note 2 - Blue (In Progress) -->
                                <rect x="190" y="70" width="25" height="25" fill="#3b82f6" rx="2"/>
                                <rect x="190" y="65" width="25" height="5" fill="#2563eb" rx="1"/>
                                <line x1="195" y1="78" x2="210" y2="78" stroke="#ffffff" stroke-width="1"/>
                                <line x1="195" y1="83" x2="205" y2="83" stroke="#ffffff" stroke-width="1"/>
                                <line x1="195" y1="88" x2="210" y2="88" stroke="#ffffff" stroke-width="1"/>
                                
                                <!-- Note 3 - Green (Done) -->
                                <rect x="110" y="145" width="25" height="25" fill="#10b981" rx="2"/>
                                <rect x="110" y="140" width="25" height="5" fill="#059669" rx="1"/>
                                <line x1="115" y1="153" x2="130" y2="153" stroke="#ffffff" stroke-width="1"/>
                                <line x1="115" y1="158" x2="125" y2="158" stroke="#ffffff" stroke-width="1"/>
                                <line x1="115" y1="163" x2="130" y2="163" stroke="#ffffff" stroke-width="1"/>
                                
                                <!-- Note 4 - Yellow (Review) -->
                                <rect x="175" y="140" width="25" height="25" fill="#f59e0b" rx="2"/>
                                <rect x="175" y="135" width="25" height="5" fill="#d97706" rx="1"/>
                                <line x1="180" y1="148" x2="195" y2="148" stroke="#ffffff" stroke-width="1"/>
                                <line x1="180" y1="153" x2="190" y2="153" stroke="#ffffff" stroke-width="1"/>
                                <line x1="180" y1="158" x2="195" y2="158" stroke="#ffffff" stroke-width="1"/>
                                
                                <!-- Happy focused face -->
                                <circle cx="145" cy="58" r="1.5" fill="#374151"/>
                                <circle cx="155" cy="58" r="1.5" fill="#374151"/>
                                <path d="M 145 65 Q 150 68 155 65" stroke="#374151" stroke-width="1.5" fill="none"/>
                            </svg>
                        </div>

                        <!-- Illustration 2 - Organizing -->
                        <div class="illustration-slide">
                            <svg width="300" height="250" viewBox="0 0 300 250" xmlns="http://www.w3.org/2000/svg">
                                <!-- Background circle -->
                                <circle cx="150" cy="125" r="110" fill="#f0fdf4" stroke="#bbf7d0" stroke-width="2"/>
                                
                                <!-- Stick figure -->
                                <!-- Head -->
                                <circle cx="150" cy="60" r="15" fill="#6b7280" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Body -->
                                <line x1="150" y1="75" x2="150" y2="140" stroke="#374151" stroke-width="3"/>
                                
                                <!-- Arms organizing notes -->
                                <line x1="150" y1="95" x2="110" y2="105" stroke="#374151" stroke-width="2"/>
                                <line x1="150" y1="95" x2="190" y2="105" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Legs -->
                                <line x1="150" y1="140" x2="135" y2="170" stroke="#374151" stroke-width="2"/>
                                <line x1="150" y1="140" x2="165" y2="170" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Organized sticky notes in columns -->
                                <!-- Column 1 - Purple notes -->
                                <rect x="70" y="85" width="22" height="22" fill="#8b5cf6" rx="2"/>
                                <rect x="70" y="81" width="22" height="4" fill="#7c3aed" rx="1"/>
                                <rect x="70" y="110" width="22" height="22" fill="#a855f7" rx="2"/>
                                <rect x="70" y="106" width="22" height="4" fill="#9333ea" rx="1"/>
                                
                                <!-- Column 2 - Orange notes -->
                                <rect x="210" y="90" width="22" height="22" fill="#f97316" rx="2"/>
                                <rect x="210" y="86" width="22" height="4" fill="#ea580c" rx="1"/>
                                <rect x="210" y="115" width="22" height="22" fill="#fb923c" rx="2"/>
                                <rect x="210" y="111" width="22" height="4" fill="#f97316" rx="1"/>
                                
                                <!-- Center notes being organized -->
                                <rect x="125" y="155" width="22" height="22" fill="#06b6d4" rx="2"/>
                                <rect x="125" y="151" width="22" height="4" fill="#0891b2" rx="1"/>
                                <rect x="155" y="155" width="22" height="22" fill="#ec4899" rx="2"/>
                                <rect x="155" y="151" width="22" height="4" fill="#db2777" rx="1"/>
                                
                                <!-- Concentrated face -->
                                <circle cx="145" cy="57" r="1" fill="#374151"/>
                                <circle cx="155" cy="57" r="1" fill="#374151"/>
                                <line x1="148" y1="64" x2="152" y2="64" stroke="#374151" stroke-width="1"/>
                            </svg>
                        </div>

                        <!-- Illustration 3 - Celebrating -->
                        <div class="illustration-slide">
                            <svg width="300" height="250" viewBox="0 0 300 250" xmlns="http://www.w3.org/2000/svg">
                                <!-- Background circle -->
                                <circle cx="150" cy="125" r="110" fill="#fefce8" stroke="#fde047" stroke-width="2"/>
                                
                                <!-- Stick figure -->
                                <!-- Head -->
                                <circle cx="150" cy="60" r="15" fill="#6b7280" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Body -->
                                <line x1="150" y1="75" x2="150" y2="140" stroke="#374151" stroke-width="3"/>
                                
                                <!-- Arms raised in celebration -->
                                <line x1="150" y1="95" x2="130" y2="75" stroke="#374151" stroke-width="2"/>
                                <line x1="150" y1="95" x2="170" y2="75" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Legs in celebration pose -->
                                <line x1="150" y1="140" x2="135" y2="165" stroke="#374151" stroke-width="2"/>
                                <line x1="150" y1="140" x2="165" y2="165" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Completed project notes floating around -->
                                <rect x="90" y="50" width="20" height="20" fill="#22c55e" rx="2" transform="rotate(15 100 60)"/>
                                <rect x="90" y="47" width="20" height="3" fill="#16a34a" rx="1" transform="rotate(15 100 57)"/>
                                <text x="95" y="63" fill="white" font-size="12" transform="rotate(15 100 60)">✓</text>
                                
                                <rect x="200" y="60" width="20" height="20" fill="#22c55e" rx="2" transform="rotate(-10 210 70)"/>
                                <rect x="200" y="57" width="20" height="3" fill="#16a34a" rx="1" transform="rotate(-10 210 67)"/>
                                <text x="205" y="73" fill="white" font-size="12" transform="rotate(-10 210 70)">✓</text>
                                
                                <rect x="95" y="155" width="20" height="20" fill="#22c55e" rx="2" transform="rotate(20 105 165)"/>
                                <rect x="95" y="152" width="20" height="3" fill="#16a34a" rx="1" transform="rotate(20 105 162)"/>
                                <text x="100" y="168" fill="white" font-size="12" transform="rotate(20 105 165)">✓</text>
                                
                                <rect x="190" y="150" width="20" height="20" fill="#22c55e" rx="2" transform="rotate(-15 200 160)"/>
                                <rect x="190" y="147" width="20" height="3" fill="#16a34a" rx="1" transform="rotate(-15 200 157)"/>
                                <text x="195" y="163" fill="white" font-size="12" transform="rotate(-15 200 160)">✓</text>
                                
                                <!-- Very happy face -->
                                <circle cx="145" cy="58" r="2" fill="#374151"/>
                                <circle cx="155" cy="58" r="2" fill="#374151"/>
                                <path d="M 142 65 Q 150 72 158 65" stroke="#374151" stroke-width="2" fill="none"/>
                            </svg>
                        </div>

                        <!-- Illustration 4 - Collaborating -->
                        <div class="illustration-slide">
                            <svg width="300" height="250" viewBox="0 0 300 250" xmlns="http://www.w3.org/2000/svg">
                                <!-- Background circle -->
                                <circle cx="150" cy="125" r="110" fill="#f0f9ff" stroke="#7dd3fc" stroke-width="2"/>
                                
                                <!-- Main stick figure -->
                                <!-- Head -->
                                <circle cx="150" cy="60" r="15" fill="#6b7280" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Body -->
                                <line x1="150" y1="75" x2="150" y2="140" stroke="#374151" stroke-width="3"/>
                                
                                <!-- Arms reaching out to team -->
                                <line x1="150" y1="95" x2="120" y2="100" stroke="#374151" stroke-width="2"/>
                                <line x1="150" y1="95" x2="180" y2="100" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Legs -->
                                <line x1="150" y1="140" x2="135" y2="170" stroke="#374151" stroke-width="2"/>
                                <line x1="150" y1="140" x2="165" y2="170" stroke="#374151" stroke-width="2"/>
                                
                                <!-- Shared notes connecting team -->
                                <rect x="75" y="90" width="25" height="25" fill="#3b82f6" rx="2"/>
                                <rect x="75" y="85" width="25" height="5" fill="#2563eb" rx="1"/>
                                <line x1="80" y1="98" x2="95" y2="98" stroke="#ffffff" stroke-width="1"/>
                                <line x1="80" y1="103" x2="90" y2="103" stroke="#ffffff" stroke-width="1"/>
                                <line x1="80" y1="108" x2="95" y2="108" stroke="#ffffff" stroke-width="1"/>
                                
                                <rect x="200" y="85" width="25" height="25" fill="#10b981" rx="2"/>
                                <rect x="200" y="80" width="25" height="5" fill="#059669" rx="1"/>
                                <line x1="205" y1="93" x2="220" y2="93" stroke="#ffffff" stroke-width="1"/>
                                <line x1="205" y1="98" x2="215" y2="98" stroke="#ffffff" stroke-width="1"/>
                                <line x1="205" y1="103" x2="220" y2="103" stroke="#ffffff" stroke-width="1"/>
                                
                                <rect x="110" y="155" width="25" height="25" fill="#f59e0b" rx="2"/>
                                <rect x="110" y="150" width="25" height="5" fill="#d97706" rx="1"/>
                                <line x1="115" y1="163" x2="130" y2="163" stroke="#ffffff" stroke-width="1"/>
                                <line x1="115" y1="168" x2="125" y2="168" stroke="#ffffff" stroke-width="1"/>
                                <line x1="115" y1="173" x2="130" y2="173" stroke="#ffffff" stroke-width="1"/>
                                
                                <rect x="165" y="155" width="25" height="25" fill="#ec4899" rx="2"/>
                                <rect x="165" y="150" width="25" height="5" fill="#db2777" rx="1"/>
                                <line x1="170" y1="163" x2="185" y2="163" stroke="#ffffff" stroke-width="1"/>
                                <line x1="170" y1="168" x2="180" y2="168" stroke="#ffffff" stroke-width="1"/>
                                <line x1="170" y1="173" x2="185" y2="173" stroke="#ffffff" stroke-width="1"/>
                                
                                <!-- Connection lines showing collaboration -->
                                <line x1="100" y1="103" x2="120" y2="100" stroke="#94a3b8" stroke-width="1" stroke-dasharray="3,3"/>
                                <line x1="180" y1="100" x2="200" y2="98" stroke="#94a3b8" stroke-width="1" stroke-dasharray="3,3"/>
                                <line x1="135" y1="155" x2="150" y2="140" stroke="#94a3b8" stroke-width="1" stroke-dasharray="3,3"/>
                                <line x1="165" y1="155" x2="150" y2="140" stroke="#94a3b8" stroke-width="1" stroke-dasharray="3,3"/>
                                
                                <!-- Happy collaborative face -->
                                <circle cx="145" cy="58" r="1.5" fill="#374151"/>
                                <circle cx="155" cy="58" r="1.5" fill="#374151"/>
                                <path d="M 145 65 Q 150 68 155 65" stroke="#374151" stroke-width="1.5" fill="none"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="features-container">
            <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary);">Powerful Features</h2>
            
            <div class="slideshow-container">
                <div class="slideshow">
                    <!-- Project Management Slide -->
                    <div class="feature-slide active" id="projects">
                        <div class="feature-header">
                            <h3 class="feature-title">Project Management</h3>
                        </div>
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-icon">📋</div>
                                <div class="feature-content">
                                    <h3>Solo & Team Projects</h3>
                                    <p>Create and manage both individual and collaborative projects with role-based access control and team member management.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">⏱️</div>
                                <div class="feature-content">
                                    <h3>Time Tracking</h3>
                                    <p>Built-in timer to track time spent on projects with pause/resume functionality and automatic time calculations.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">�</div>
                                <div class="feature-content">
                                    <h3>File Management</h3>
                                    <p>Upload and organize project files with secure storage and easy access for all team members.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Task Management Slide -->
                    <div class="feature-slide" id="tasks">
                        <div class="feature-header">
                            <h3 class="feature-title">Task Management</h3>
                        </div>
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-icon">✅</div>
                                <div class="feature-content">
                                    <h3>Smart Task Creation</h3>
                                    <p>Create individual or group tasks with priority levels, due dates, and assignment capabilities to specific team members.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">�</div>
                                <div class="feature-content">
                                    <h3>Subtasks & Attachments</h3>
                                    <p>Break down complex tasks into manageable subtasks and attach relevant files for comprehensive task management.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">🏃</div>
                                <div class="feature-content">
                                    <h3>Status Tracking</h3>
                                    <p>Monitor task progress with status indicators (To-Do, In Progress, Completed) and time tracking capabilities.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dashboard & Analytics Slide -->
                    <div class="feature-slide" id="dashboard">
                        <div class="feature-header">
                            <h3 class="feature-title">Dashboard & Analytics</h3>
                        </div>
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-icon">�</div>
                                <div class="feature-content">
                                    <h3>Real-time Dashboard</h3>
                                    <p>Comprehensive overview of your tasks, projects, deadlines, and progress with dynamic updates and statistics.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">📈</div>
                                <div class="feature-content">
                                    <h3>Progress Reports</h3>
                                    <p>Generate detailed reports with completion rates, time analysis, and productivity insights for better project management.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">📅</div>
                                <div class="feature-content">
                                    <h3>Calendar Integration</h3>
                                    <p>View all your deadlines, project timelines, and important dates in an integrated calendar interface.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Collaboration & Comments Slide -->
                    <div class="feature-slide" id="collaboration">
                        <div class="feature-header">
                            <h3 class="feature-title">Team Collaboration</h3>
                        </div>
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-icon">�</div>
                                <div class="feature-content">
                                    <h3>Team Management</h3>
                                    <p>Add team members to projects with role-based permissions, manage assignments, and track member contributions.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">�</div>
                                <div class="feature-content">
                                    <h3>Threaded Comments</h3>
                                    <p>Communicate with team members through threaded comments on projects and tasks with real-time updates.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">�</div>
                                <div class="feature-content">
                                    <h3>Activity Tracking</h3>
                                    <p>Monitor all project activities, member actions, and changes with detailed activity logs and notifications.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Workflow & Organization Slide -->
                    <div class="feature-slide" id="workflow">
                        <div class="feature-header">
                            <h3 class="feature-title">Workflow & Organization</h3>
                        </div>
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-icon">�️</div>
                                <div class="feature-content">
                                    <h3>Kanban Boards</h3>
                                    <p>Visualize your workflow with customizable Kanban boards showing tasks in To-Do, In Progress, and Completed states.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">🎯</div>
                                <div class="feature-content">
                                    <h3>Priority Management</h3>
                                    <p>Organize tasks and projects by priority levels (Low, Medium, High) to focus on what matters most.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">⚡</div>
                                <div class="feature-content">
                                    <h3>Quick Actions</h3>
                                    <p>Efficient task and project creation with bulk operations, status updates, and streamlined management.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Security & Export Slide -->
                    <div class="feature-slide" id="security">
                        <div class="feature-header">
                            <h3 class="feature-title">Security & Export</h3>
                        </div>
                        <div class="feature-list">
                            <div class="feature-item">
                                <div class="feature-icon">�</div>
                                <div class="feature-content">
                                    <h3>Secure Platform</h3>
                                    <p>Your data is protected with secure authentication, encrypted storage, and role-based access controls.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">📄</div>
                                <div class="feature-content">
                                    <h3>Export & Reports</h3>
                                    <p>Export your data to CSV/PDF formats and generate comprehensive reports for project documentation.</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">⚙️</div>
                                <div class="feature-content">
                                    <h3>User Profiles</h3>
                                    <p>Manage your personal profile, preferences, and account settings with easy profile customization.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="slideshow-nav">
                    <button class="slide-btn active" data-slide="0"></button>
                    <button class="slide-btn" data-slide="1"></button>
                    <button class="slide-btn" data-slide="2"></button>
                    <button class="slide-btn" data-slide="3"></button>
                    <button class="slide-btn" data-slide="4"></button>
                    <button class="slide-btn" data-slide="5"></button>
                </div>
            </div>
        </section>
    </main>
    <script>
        // Automatic Slideshow functionality
        const slides = document.querySelectorAll('.feature-slide');
        const dots = document.querySelectorAll('.slide-btn');
        let currentSlide = 0;
        let slideInterval;
        
        function showSlide(n) {
            // Wrap around if at beginning or end
            currentSlide = (n + slides.length) % slides.length;
            
            // Update all slides
            slides.forEach((slide, index) => {
                slide.classList.remove('active', 'prev', 'next');
                
                if (index === currentSlide) {
                    slide.classList.add('active');
                } else if (index === (currentSlide + 1) % slides.length) {
                    slide.classList.add('next');
                } else if (index === (currentSlide - 1 + slides.length) % slides.length) {
                    slide.classList.add('prev');
                }
            });
            
            // Update dots
            dots.forEach(dot => dot.classList.remove('active'));
            dots[currentSlide].classList.add('active');
        }
        

        function prevSlide() {
            showSlide(currentSlide - 1);
        }
        function nextSlide() {
            showSlide(currentSlide + 1);
        }
        
        // Start the slideshow with faster transitions
        function startSlideshow() {
            slideInterval = setInterval(nextSlide, 3000); // 3 seconds per slide
        }
        
        // Initialize
        showSlide(0);
        startSlideshow();
        
        // Pause on hover (optional)
        const slideshow = document.querySelector('.slideshow');
        slideshow.addEventListener('mouseenter', () => {
            clearInterval(slideInterval);
        });
        
        slideshow.addEventListener('mouseleave', startSlideshow);
        
        // Dot navigation (optional)
        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                clearInterval(slideInterval);
                showSlide(parseInt(dot.getAttribute('data-slide')));
                startSlideshow();
            });
        });

        // Keyboard navigation for slideshow
        document.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowRight') {
                clearInterval(slideInterval);
                nextSlide();
                startSlideshow();
            } else if (e.key === 'ArrowLeft') {
                clearInterval(slideInterval);
                prevSlide();
                startSlideshow();
            }
        });

        // Illustration Slideshow
        const illustrationSlides = document.querySelectorAll('.illustration-slide');
        let currentIllustration = 0;
        let illustrationInterval;

        function showIllustration(index) {
            illustrationSlides.forEach(slide => slide.classList.remove('active'));
            
            if (index >= illustrationSlides.length) {
                currentIllustration = 0;
            } else if (index < 0) {
                currentIllustration = illustrationSlides.length - 1;
            } else {
                currentIllustration = index;
            }
            
            illustrationSlides[currentIllustration].classList.add('active');
        }

        function nextIllustration() {
            showIllustration(currentIllustration + 1);
        }

        function startIllustrationSlideshow() {
            illustrationInterval = setInterval(nextIllustration, 1000); // 1 second per illustration
        }

        // Initialize illustration slideshow
        if (illustrationSlides.length > 0) {
            showIllustration(0);
            startIllustrationSlideshow();
            
            // Pause illustration slideshow on hover
            const illustrationContainer = document.querySelector('.illustration-slideshow');
            illustrationContainer.addEventListener('mouseenter', () => {
                clearInterval(illustrationInterval);
            });
            
            illustrationContainer.addEventListener('mouseleave', startIllustrationSlideshow);
        }
    </script>
</body>
</html>