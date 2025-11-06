<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Hospital Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
            text-decoration: none;
        }

        .logo span {
            color: #3498db;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: #3498db;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #3498db;
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
        }

        /* 3D Button Styles */
        .btn-3d {
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .btn-3d::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .btn-3d:hover::before {
            transform: translateX(100%);
        }

        .btn-primary {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px) rotateX(10deg);
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.6);
        }

        .btn-secondary {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        }

        .btn-secondary:hover {
            transform: translateY(-3px) rotateX(10deg);
            box-shadow: 0 8px 25px rgba(231, 76, 60, 0.6);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding-top: 80px;
        }

        .hero-content {
            flex: 1;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.9);
            max-width: 600px;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 3rem;
        }

        /* 3D Medical Elements */
        .medical-elements {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 50%;
            height: 100%;
            perspective: 1000px;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: float 6s ease-in-out infinite;
            transform-style: preserve-3d;
        }

        .element-1 {
            width: 200px;
            height: 200px;
            top: 20%;
            right: 10%;
            animation-delay: 0s;
            transform: rotateX(15deg) rotateY(15deg);
        }

        .element-2 {
            width: 150px;
            height: 150px;
            bottom: 30%;
            right: 25%;
            animation-delay: 2s;
            transform: rotateX(-10deg) rotateY(-10deg);
        }

        .element-3 {
            width: 180px;
            height: 180px;
            top: 60%;
            right: 40%;
            animation-delay: 4s;
            transform: rotateX(20deg) rotateY(-20deg);
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotateX(15deg) rotateY(15deg);
            }
            50% {
                transform: translateY(-20px) rotateX(20deg) rotateY(20deg);
            }
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: rgba(255, 255, 255, 0.95);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .feature-card:hover {
            transform: translateY(-10px) rotateX(5deg);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            background: linear-gradient(45deg, #3498db, #2980b9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        /* Stats Section */
        .stats {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .stat-item {
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: block;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Timeline Section */
        .timeline-section {
            padding: 100px 0;
            background: white;
        }

        .timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #3498db;
            transform: translateX(-50%);
        }

        .timeline-item {
            margin: 2rem 0;
            position: relative;
            width: 50%;
            padding: 1.5rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform-style: preserve-3d;
            transition: all 0.3s ease;
        }

        .timeline-item:hover {
            transform: translateY(-5px) rotateY(5deg);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .timeline-item:nth-child(odd) {
            left: 0;
        }

        .timeline-item:nth-child(even) {
            left: 50%;
        }

        .timeline-date {
            font-weight: 600;
            color: #3498db;
            margin-bottom: 0.5rem;
        }

        /* Footer */
        footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            color: #3498db;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .nav-links {
                display: none;
            }

            .timeline::before {
                left: 30px;
            }

            .timeline-item {
                width: calc(100% - 60px);
                left: 60px !important;
            }

            .medical-elements {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo">Medi<span>Care</span></a>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <div class="auth-buttons">
                    <button class="btn-3d btn-primary">Login</button>
                    <button class="btn-3d btn-secondary">Register</button>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>Advanced Hospital Management System</h1>
                <p>Streamline your healthcare operations with our comprehensive management solution. Manage patient records, appointments, doctors, and billing all in one place.</p>
                <div class="hero-buttons">
                    <button class="btn-3d btn-primary">Get Started</button>
                    <button class="btn-3d btn-secondary">Watch Demo</button>
                </div>
                <div class="stats-preview">
                    <div style="display: flex; gap: 2rem; color: white;">
                        <div>
                            <h3 style="font-size: 2rem; margin-bottom: 0.5rem;">500+</h3>
                            <p>Patients Served</p>
                        </div>
                        <div>
                            <h3 style="font-size: 2rem; margin-bottom: 0.5rem;">50+</h3>
                            <p>Expert Doctors</p>
                        </div>
                        <div>
                            <h3 style="font-size: 2rem; margin-bottom: 0.5rem;">24/7</h3>
                            <p>Support Available</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="medical-elements">
            <div class="floating-element element-1"></div>
            <div class="floating-element element-2"></div>
            <div class="floating-element element-3"></div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title">Key Features</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3>Patient Records</h3>
                    <p>Comprehensive patient management with medical history, treatment plans, and progress tracking.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3>Appointment Scheduling</h3>
                    <p>Efficient appointment management with automated reminders and calendar integration.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👨‍⚕️</div>
                    <h3>Doctor Management</h3>
                    <p>Manage doctor profiles, schedules, specialties, and availability in real-time.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Billing & Invoicing</h3>
                    <p>Automated billing system with insurance integration and payment tracking.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Analytics & Reports</h3>
                    <p>Comprehensive reporting and analytics for better decision making.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure & Compliant</h3>
                    <p>HIPAA compliant system with advanced security and data protection.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number" id="stat1">0</span>
                    <span class="stat-label">Happy Patients</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" id="stat2">0</span>
                    <span class="stat-label">Expert Doctors</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" id="stat3">0</span>
                    <span class="stat-label">Years Experience</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" id="stat4">0</span>
                    <span class="stat-label">Awards Won</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="timeline-section" id="about">
        <div class="container">
            <h2 class="section-title">Our Journey</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">2018</div>
                    <h3>Foundation</h3>
                    <p>Started with a vision to revolutionize healthcare management through technology.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2019</div>
                    <h3>First Implementation</h3>
                    <p>Successfully implemented our system in 5 major hospitals across the country.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2020</div>
                    <h3>Mobile App Launch</h3>
                    <p>Launched our mobile application for better accessibility and patient engagement.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2021</div>
                    <h3>AI Integration</h3>
                    <p>Integrated AI-powered diagnostics and predictive analytics into our platform.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2022</div>
                    <h3>Global Expansion</h3>
                    <p>Expanded our services to 3 new countries with localized solutions.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2023</div>
                    <h3>Innovation Award</h3>
                    <p>Received the Healthcare Innovation Award for outstanding contribution to medical technology.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>MediCare HMS</h3>
                    <p>Advanced Hospital Management System for modern healthcare facilities. Streamline your operations and provide better patient care.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul style="list-style: none;">
                        <li><a href="#home" style="color: white; text-decoration: none;">Home</a></li>
                        <li><a href="#features" style="color: white; text-decoration: none;">Features</a></li>
                        <li><a href="#about" style="color: white; text-decoration: none;">About</a></li>
                        <li><a href="#services" style="color: white; text-decoration: none;">Services</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p>Email: info@medicare.com</p>
                    <p>Phone: +1 (555) 123-4567</p>
                    <p>Address: 123 Healthcare St, Medical City</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 MediCare Hospital Management System. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Animated counter for stats
        function animateCounter(element, target, duration) {
            let start = 0;
            const increment = target / (duration / 16);
            const timer = setInterval(() => {
                start += increment;
                if (start >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(start);
                }
            }, 16);
        }

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    if (entry.target.id === 'stat1') {
                        animateCounter(entry.target, 5000, 2000);
                    } else if (entry.target.id === 'stat2') {
                        animateCounter(entry.target, 150, 2000);
                    } else if (entry.target.id === 'stat3') {
                        animateCounter(entry.target, 15, 2000);
                    } else if (entry.target.id === 'stat4') {
                        animateCounter(entry.target, 25, 2000);
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe stat elements
        document.querySelectorAll('.stat-number').forEach(stat => {
            observer.observe(stat);
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // 3D hover effects for buttons
        document.querySelectorAll('.btn-3d').forEach(button => {
            button.addEventListener('mousemove', (e) => {
                const rect = button.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const angleY = (x - centerX) / 25;
                const angleX = (centerY - y) / 25;
                
                button.style.transform = `perspective(1000px) rotateX(${angleX}deg) rotateY(${angleY}deg) translateZ(10px)`;
            });
            
            button.addEventListener('mouseleave', () => {
                button.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
            });
        });
    </script>
</body>
</html>