<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Rumah Sakit Sehat Sentosa')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    
    <style>
        /* Chatbot Styles */
        .chatbot-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
        }

        .chatbot-button {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(46, 204, 113, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            transition: all 0.3s ease;
            position: relative;
        }

        .chatbot-button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(46, 204, 113, 0.6);
        }

        .chatbot-button.active {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }

        .chatbot-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .chatbot-window {
            position: fixed;
            bottom: 100px;
            right: 20px;
            width: 380px;
            height: 550px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: slideUp 0.3s ease;
        }

        .chatbot-window.active {
            display: flex;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chatbot-header {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chatbot-header-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chatbot-avatar {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2ecc71;
            font-size: 20px;
        }

        .chatbot-title h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .chatbot-status {
            font-size: 12px;
            opacity: 0.9;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #2ecc71;
            border-radius: 50%;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .chatbot-close {
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            padding: 5px;
            transition: transform 0.2s;
        }

        .chatbot-close:hover {
            transform: rotate(90deg);
        }

        .chatbot-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .chatbot-messages::-webkit-scrollbar {
            width: 6px;
        }

        .chatbot-messages::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 3px;
        }

        .message {
            margin-bottom: 15px;
            display: flex;
            gap: 10px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.bot {
            flex-direction: row;
        }

        .message.user {
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .message.bot .message-avatar {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
        }

        .message.user .message-avatar {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .message-content {
            max-width: 75%;
            padding: 12px 16px;
            border-radius: 15px;
            font-size: 14px;
            line-height: 1.5;
        }

        .message.bot .message-content {
            background: white;
            color: #333;
            border-bottom-left-radius: 5px;
        }

        .message.user .message-content {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border-bottom-right-radius: 5px;
        }

        .message-time {
            font-size: 11px;
            color: #999;
            margin-top: 5px;
            text-align: right;
        }

        .quick-replies {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .quick-reply-btn {
            background: white;
            border: 2px solid #2ecc71;
            color: #2ecc71;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .quick-reply-btn:hover {
            background: #2ecc71;
            color: white;
            transform: translateY(-2px);
        }

        .typing-indicator {
            display: flex;
            gap: 5px;
            padding: 15px;
            background: white;
            border-radius: 15px;
            width: fit-content;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: #2ecc71;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); }
            30% { transform: translateY(-10px); }
        }

        .chatbot-input-area {
            padding: 15px;
            background: white;
            border-top: 1px solid #e0e0e0;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .chatbot-input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .chatbot-input:focus {
            border-color: #2ecc71;
        }

        .chatbot-send-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.3s;
        }

        .chatbot-send-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
        }

        .chatbot-send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Mobile Responsive */
        @media (max-width: 480px) {
            .chatbot-window {
                width: calc(100vw - 20px);
                height: calc(100vh - 100px);
                right: 10px;
                bottom: 80px;
            }

            .chatbot-button {
                width: 55px;
                height: 55px;
                font-size: 24px;
            }
        }

        /* Service Cards in Chat */
        .service-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 10px;
        }

        .service-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .service-card:hover {
            border-color: #2ecc71;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.2);
        }

        .service-card i {
            font-size: 28px;
            color: #2ecc71;
            margin-bottom: 8px;
        }

        .service-card span {
            display: block;
            font-size: 12px;
            color: #333;
            font-weight: 500;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Modern Header / Navbar -->
    <header class="site-header">
        <div class="header-container">
            <div class="logo-container">
                <a href="{{ url('/') }}" class="logo">
                    <i class="fas fa-hospital-alt logo-icon"></i>
                    <span class="logo-text">RS Sehat Sentosa</span>
                </a>
            </div>
            
            <nav class="main-nav">
                <ul class="nav-links">
                    <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                        <a href="{{ route('home') }}" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('tentang-kami') ? 'active' : '' }}">
                        <a href="{{ route('tentangkami') }}" class="nav-link">
                            <i class="fas fa-info-circle"></i>
                            <span>Tentang Kami</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('pelayanan') ? 'active' : '' }}">
                        <a href="{{ route('pelayanan') }}" class="nav-link">
                            <i class="fas fa-stethoscope"></i>
                            <span>Pelayanan</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('jadwal-dokter') ? 'active' : '' }}">
                        <a href="{{ route('jadwaldokter') }}" class="nav-link">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Jadwal Dokter</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('informasi-antrian') ? 'active' : '' }}">
                        <a href="{{ route('informasiantrian') }}" class="nav-link">
                            <i class="fas fa-clipboard-list"></i>
                            <span>Informasi Antrian</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            @auth
                <!-- User Profile Dropdown -->
                <div class="user-profile">
                    <div class="dropdown user-dropdown">
                        <button class="user-btn" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <span class="user-name">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down dropdown-arrow"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user-cog me-2"></i>Akun Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('pasien.index') }}">
                                    <i class="fas fa-calendar-check me-2"></i>Janji Saya
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @else
                        <!-- Login/Register Buttons -->
                        <div class="auth-buttons">
                            <a href="{{ route('login') }}" class="btn btn-login">
                                <i class="fas fa-sign-in-alt me-1"></i> Masuk
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-register">
                                <i class="fas fa-user-plus me-1"></i> Daftar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>
    
    <!-- Mobile Menu Toggle (for small screens) -->
    <button class="mobile-menu-toggle d-lg-none" id="mobileMenuToggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
            <div class="mobile-nav-links">
                <a href="{{ url('/') }}" class="mobile-nav-link">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <a href="{{ url('/tentang-kami') }}" class="mobile-nav-link">
                    <i class="fas fa-info-circle"></i> Tentang Kami
                </a>
                <a href="{{ url('/pelayanan') }}" class="mobile-nav-link">
                    <i class="fas fa-stethoscope"></i> Pelayanan
                </a>
                <a href="{{ url('/jadwal-dokter') }}" class="mobile-nav-link">
                    <i class="fas fa-calendar-alt"></i> Jadwal Dokter
                </a>
            </div>
            <div class="mobile-nav-actions">
                <a href="{{ url('/login') }}" class="btn-nav btn-login mobile-btn-full">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="{{ url('/register') }}" class="btn-nav btn-register mobile-btn-full">
                    <i class="fas fa-user-plus"></i> Daftar
                </a>
            </div>
        </div>
        
        <div class="nav-underline"></div>
    </header>

    <!-- Hero Section (Only on Homepage) -->
    @if(Request::is('/'))
    <section class="hero-homepage">
        <div class="hero-content-home">
            <h1>
                Selamat Datang di<br>
                <span class="hero-highlight">Rumah Sakit Sehat Sentosa</span>
            </h1>
            <p>
                Kami siap melayani dengan sepenuh hati untuk kesehatan Anda dan keluarga.<br>
                Fasilitas modern, dokter berpengalaman, dan layanan terbaik untuk Anda.
            </p>
            <div class="hero-buttons">
                <a href="{{ url('/pelayanan') }}" class="hero-btn hero-btn-primary">
                    <i class="fas fa-heartbeat"></i>
                    Lihat Layanan Kami
                </a>
                <a href="{{ url('/jadwal-dokter') }}" class="hero-btn hero-btn-secondary">
                    <i class="fas fa-user-md"></i>
                    Jadwal Dokter
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-hospital">
        <div class="footer-content">
            <!-- About Section -->
            <div class="footer-section">
                <div class="footer-logo">
                    <i class="fas fa-hospital-alt"></i>
                    RS Sehat Sentosa
                </div>
                <p>
                    Rumah sakit terpercaya dengan layanan kesehatan berkualitas dan tenaga medis profesional.
                </p>
                <div class="footer-social">
                    <a href="#" class="social-icon" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-icon" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-icon" title="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-icon" title="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
            
            <!-- Contact Section -->
            <div class="footer-section">
                <h3>Hubungi Kami</h3>
                <div class="footer-contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Jl. Kesehatan No. 123, Jakarta Selatan</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-phone"></i>
                    <span>(021) 1234-5678</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <span>0812-3456-7890</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@sehatsentosa.com</span>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="footer-section">
                <h3>Link Cepat</h3>
                <div class="footer-links">
                    <a href="{{ url('/') }}" class="footer-link">
                        <i class="fas fa-chevron-right"></i> Beranda
                    </a>
                    <a href="{{ url('/tentang-kami') }}" class="footer-link">
                        <i class="fas fa-chevron-right"></i> Tentang Kami
                    </a>
                    <a href="{{ url('/pelayanan') }}" class="footer-link">
                        <i class="fas fa-chevron-right"></i> Pelayanan
                    </a>
                    <a href="{{ url('/jadwal-dokter') }}" class="footer-link">
                        <i class="fas fa-chevron-right"></i> Jadwal Dokter
                    </a>
                    <a href="{{ url('/kontak') }}" class="footer-link">
                        <i class="fas fa-chevron-right"></i> Kontak
                    </a>
                </div>
            </div>
            
            <!-- Operating Hours -->
            <div class="footer-section">
                <h3>Jam Operasional</h3>
                <div class="footer-contact-item">
                    <i class="fas fa-clock"></i>
                    <span>Senin - Jumat: 08:00 - 20:00</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-clock"></i>
                    <span>Sabtu: 08:00 - 18:00</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-clock"></i>
                    <span>Minggu: 08:00 - 14:00</span>
                </div>
                <div class="footer-contact-item footer-igd">
                    <i class="fas fa-ambulance"></i>
                    <span>IGD 24 Jam</span>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 Rumah Sakit Sehat Sentosa. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Chatbot Widget -->
    <div class="chatbot-container">
        <button class="chatbot-button" id="chatbotToggle">
            <i class="fas fa-comment-medical"></i>
            <span class="chatbot-badge">1</span>
        </button>
        
        <div class="chatbot-window" id="chatbotWindow">
            <div class="chatbot-header">
                <div class="chatbot-header-info">
                    <div class="chatbot-avatar">
                        <i class="fas fa-user-nurse"></i>
                    </div>
                    <div class="chatbot-title">
                        <h3>Asisten Virtual</h3>
                        <div class="chatbot-status">
                            <span class="status-dot"></span>
                            <span>Online</span>
                        </div>
                    </div>
                </div>
                <button class="chatbot-close" id="chatbotClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="chatbot-messages" id="chatbotMessages">
                <!-- Messages will be added here dynamically -->
            </div>
            
            <div class="chatbot-input-area">
                <input type="text" 
                       class="chatbot-input" 
                       id="chatbotInput" 
                       placeholder="Ketik pesan Anda..."
                       autocomplete="off">
                <button class="chatbot-send-btn" id="chatbotSend">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <script>
        // Mobile Menu Toggle
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        
        mobileMenuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
            const icon = mobileMenuToggle.querySelector('i');
            if (mobileMenu.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                mobileMenu.classList.remove('active');
                const icon = mobileMenuToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
        
        // Scroll to Top Button
        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.add('show');
            } else {
                scrollToTopBtn.classList.remove('show');
            }
        });
        
        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Smooth scrolling for all internal links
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

        // ============================================
        // CHATBOT FUNCTIONALITY
        // ============================================
        
        const chatbotToggle = document.getElementById('chatbotToggle');
        const chatbotWindow = document.getElementById('chatbotWindow');
        const chatbotClose = document.getElementById('chatbotClose');
        const chatbotMessages = document.getElementById('chatbotMessages');
        const chatbotInput = document.getElementById('chatbotInput');
        const chatbotSend = document.getElementById('chatbotSend');
        const chatbotBadge = document.querySelector('.chatbot-badge');
        
        let chatHistory = [];
        
        // Toggle chatbot window
        chatbotToggle.addEventListener('click', () => {
            chatbotWindow.classList.toggle('active');
            chatbotToggle.classList.toggle('active');
            
            if (chatbotWindow.classList.contains('active')) {
                chatbotBadge.style.display = 'none';
                if (chatHistory.length === 0) {
                    initializeChat();
                }
                chatbotInput.focus();
            }
        });
        
        chatbotClose.addEventListener('click', () => {
            chatbotWindow.classList.remove('active');
            chatbotToggle.classList.remove('active');
        });
        
        // Initialize chat with welcome message
        function initializeChat() {
            addBotMessage(
                'Halo! 👋 Selamat datang di RS Sehat Sentosa. Saya Asisten Virtual yang siap membantu Anda. Bagaimana saya bisa membantu Anda hari ini?',
                [
                    { text: '📅 Jadwal Dokter', action: 'jadwal' },
                    { text: '🏥 Info Layanan', action: 'layanan' },
                    { text: '📞 Kontak', action: 'kontak' },
                    { text: '🚑 IGD', action: 'igd' }
                ]
            );
        }
        
        // Add bot message
        function addBotMessage(text, quickReplies = null) {
            const time = getCurrentTime();
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message bot';
            
            let quickReplyHTML = '';
            if (quickReplies) {
                quickReplyHTML = '<div class="quick-replies">';
                quickReplies.forEach(reply => {
                    quickReplyHTML += <button class="quick-reply-btn" data-action="${reply.action}">${reply.text}</button>;
                });
                quickReplyHTML += '</div>';
            }
            
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div>
                    <div class="message-content">
                        ${text}
                        ${quickReplyHTML}
                    </div>
                    <div class="message-time">${time}</div>
                </div>
            `;
            
            chatbotMessages.appendChild(messageDiv);
            scrollToBottom();
            
            // Add event listeners to quick reply buttons
            if (quickReplies) {
                messageDiv.querySelectorAll('.quick-reply-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        handleQuickReply(btn.dataset.action, btn.textContent);
                    });
                });
            }
            
            chatHistory.push({ type: 'bot', message: text, time });
        }
        
        // Add user message
        function addUserMessage(text) {
            const time = getCurrentTime();
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message user';
            
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <div class="message-content">${text}</div>
                    <div class="message-time">${time}</div>
                </div>
            `;
            
            chatbotMessages.appendChild(messageDiv);
            scrollToBottom();
            
            chatHistory.push({ type: 'user', message: text, time });
        }
        
        // Show typing indicator
        function showTypingIndicator() {
            const typingDiv = document.createElement('div');
            typingDiv.className = 'message bot';
            typingDiv.id = 'typingIndicator';
            
            typingDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="typing-indicator">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            `;
            
            chatbotMessages.appendChild(typingDiv);
            scrollToBottom();
        }
        
        function removeTypingIndicator() {
            const typingIndicator = document.getElementById('typingIndicator');
            if (typingIndicator) {
                typingIndicator.remove();
            }
        }
        
        // Handle quick reply
        function handleQuickReply(action, text) {
            addUserMessage(text);
            showTypingIndicator();
            
            setTimeout(() => {
                removeTypingIndicator();
                processUserIntent(action);
            }, 1000);
        }
        
        // Process user intent
        function processUserIntent(intent) {
            switch(intent) {
                case 'jadwal':
                    addBotMessage(
                        'Berikut informasi jadwal dokter kami:\n\n📋 <strong>Jadwal Praktek Dokter</strong>\n\n• Senin - Jumat: 08:00 - 20:00\n• Sabtu: 08:00 - 18:00\n• Minggu: 08:00 - 14:00\n\nAnda bisa melihat jadwal lengkap dokter spesialis kami dengan mengklik tombol di bawah ini.',
                        [
                            { text: '👨‍⚕ Lihat Jadwal Lengkap', action: 'lihat_jadwal' },
                            { text: '📞 Buat Janji', action: 'buat_janji' },
                            { text: '🏠 Menu Utama', action: 'menu' }
                        ]
                    );
                    break;
                    
                case 'lihat_jadwal':
                    window.open('{{ url("/jadwal-dokter") }}', '_blank');
                    addBotMessage(
                        'Halaman jadwal dokter telah dibuka di tab baru. Apakah ada yang bisa saya bantu lagi?',
                        [
                            { text: '📞 Buat Janji', action: 'buat_janji' },
                            { text: '🏥 Info Layanan', action: 'layanan' },
                            { text: '🏠 Menu Utama', action: 'menu' }
                        ]
                    );
                    break;
                    
                case 'buat_janji':
                    addBotMessage(
                        '📞 <strong>Cara Membuat Janji Temu:</strong>\n\n1. Telepon: (021) 1234-5678\n2. WhatsApp: 0812-3456-7890\n3. Datang langsung ke RS\n\nAtau Anda bisa login untuk membuat janji online!',
                        [
                            { text: '💬 Chat WhatsApp', action: 'whatsapp' },
                            { text: '🔐 Login', action: 'login' },
                            { text: '🏠 Menu Utama', action: 'menu' }
                        ]
                    );
                    break;
                    
                case 'whatsapp':
                    window.open('https://wa.me/6281234567890?text=Halo, saya ingin membuat janji temu dengan dokter', '_blank');
                    addBotMessage(
                        'WhatsApp telah dibuka. Silakan kirim pesan Anda. Ada yang bisa saya bantu lagi?',
                        [
                            { text: '🏠 Menu Utama', action: 'menu' },
                            { text: '🏥 Info Layanan', action: 'layanan' }
                        ]
                    );
                    break;
                    
                case 'login':
                    window.location.href = '{{ url("/login") }}';
                    break;
                    
                case 'layanan':
                    addBotMessage(
                        '🏥 <strong>Layanan Unggulan Kami:</strong>\n\nSilakan pilih layanan yang ingin Anda ketahui lebih lanjut:'
                    );
                    
                    // Add service cards
                    const serviceCardsDiv = document.createElement('div');
                    serviceCardsDiv.className = 'message bot';
                    serviceCardsDiv.innerHTML = `
                        <div class="message-avatar">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div style="max-width: 85%;">
                            <div class="service-cards">
                                <div class="service-card" data-service="igd">
                                    <i class="fas fa-ambulance"></i>
                                    <span>IGD 24 Jam</span>
                                </div>
                                <div class="service-card" data-service="rawat-inap">
                                    <i class="fas fa-bed"></i>
                                    <span>Rawat Inap</span>
                                </div>
                                <div class="service-card" data-service="poliklinik">
                                    <i class="fas fa-stethoscope"></i>
                                    <span>Poliklinik</span>
                                </div>
                                <div class="service-card" data-service="laboratorium">
                                    <i class="fas fa-microscope"></i>
                                    <span>Laboratorium</span>
                                </div>
                                <div class="service-card" data-service="radiologi">
                                    <i class="fas fa-x-ray"></i>
                                    <span>Radiologi</span>
                                </div>
                                <div class="service-card" data-service="farmasi">
                                    <i class="fas fa-pills"></i>
                                    <span>Farmasi</span>
                                </div>
                            </div>
                        </div>
                    `;
                    chatbotMessages.appendChild(serviceCardsDiv);
                    scrollToBottom();
                    
                    // Add click events to service cards
                    serviceCardsDiv.querySelectorAll('.service-card').forEach(card => {
                        card.addEventListener('click', () => {
                            handleServiceClick(card.dataset.service);
                        });
                    });
                    break;
                    
                case 'igd':
                    addBotMessage(
                        '🚑 <strong>Instalasi Gawat Darurat (IGD)</strong>\n\n✅ Buka 24 Jam Nonstop\n✅ Dokter Jaga & Perawat Siaga\n✅ Ambulance Siap Sedia\n✅ Penanganan Cepat & Tepat\n\n📞 Hotline IGD: (021) 1234-5678\n\n<em>Untuk kondisi darurat, segera datang atau hubungi ambulans kami!</em>',
                        [
                            { text: '📞 Hubungi IGD', action: 'hubungi_igd' },
                            { text: '🏥 Layanan Lain', action: 'layanan' },
                            { text: '🏠 Menu Utama', action: 'menu' }
                        ]
                    );
                    break;
                    
                case 'hubungi_igd':
                    window.open('tel:02112345678');
                    addBotMessage(
                        'Telepon sedang terhubung ke IGD kami. Tim medis kami siap membantu Anda.',
                        [
                            { text: '🏠 Menu Utama', action: 'menu' }
                        ]
                    );
                    break;
                    
                case 'kontak':
                    addBotMessage(
                        '📞 <strong>Hubungi Kami</strong>\n\n📍 Alamat:\nJl. Kesehatan No. 123\nJakarta Selatan\n\n☎ Telepon: (021) 1234-5678\n📱 WhatsApp: 0812-3456-7890\n✉ Email: info@sehatsentosa.com\n\n⏰ <strong>Jam Operasional:</strong>\n• Senin - Jumat: 08:00 - 20:00\n• Sabtu: 08:00 - 18:00\n• Minggu: 08:00 - 14:00\n• IGD: 24 Jam',
                        [
                            { text: '📞 Telepon', action: 'telepon' },
                            { text: '💬 WhatsApp', action: 'whatsapp' },
                            { text: '🏠 Menu Utama', action: 'menu' }
                        ]
                    );
                    break;
                    
                case 'telepon':
                    window.open('tel:02112345678');
                    addBotMessage(
                        'Telepon sedang terhubung. Terima kasih!',
                        [
                            { text: '🏠 Menu Utama', action: 'menu' }
                        ]
                    );
                    break;
                    
                case 'menu':
                    addBotMessage(
                        'Silakan pilih menu yang Anda butuhkan:',
                        [
                            { text: '📅 Jadwal Dokter', action: 'jadwal' },
                            { text: '🏥 Info Layanan', action: 'layanan' },
                            { text: '📞 Kontak', action: 'kontak' },
                            { text: '🚑 IGD', action: 'igd' }
                        ]
                    );
                    break;
                    
                default:
                    addBotMessage(
                        'Maaf, saya kurang memahami. Silakan pilih menu yang tersedia atau ketik pertanyaan Anda.',
                        [
                            { text: '🏠 Menu Utama', action: 'menu' }
                        ]
                    );
            }
        }
        
        // Handle service card click
        function handleServiceClick(service) {
            const serviceNames = {
                'igd': '🚑 IGD 24 Jam',
                'rawat-inap': '🛏 Rawat Inap',
                'poliklinik': '👨‍⚕ Poliklinik',
                'laboratorium': '🔬 Laboratorium',
                'radiologi': '📡 Radiologi',
                'farmasi': '💊 Farmasi'
            };
            
            addUserMessage(serviceNames[service]);
            showTypingIndicator();
            
            setTimeout(() => {
                removeTypingIndicator();
                
                switch(service) {
                    case 'igd':
                        processUserIntent('igd');
                        break;
                        
                    case 'rawat-inap':
                        addBotMessage(
                            '🛏 <strong>Rawat Inap</strong>\n\n✅ Kamar VIP, Kelas 1, 2, dan 3\n✅ Fasilitas AC & TV\n✅ Perawat 24 Jam\n✅ Makanan Bergizi\n\nUntuk informasi ketersediaan kamar dan biaya, silakan hubungi kami.',
                            [
                                { text: '📞 Tanya Ketersediaan', action: 'telepon' },
                                { text: '🏥 Layanan Lain', action: 'layanan' },
                                { text: '🏠 Menu Utama', action: 'menu' }
                            ]
                        );
                        break;
                        
                    case 'poliklinik':
                        addBotMessage(
                            '👨‍⚕ <strong>Poliklinik Spesialis</strong>\n\n• Penyakit Dalam\n• Anak\n• Bedah\n• Kandungan\n• Jantung\n• Mata\n• THT\n• Kulit & Kelamin\n• Saraf\n• Ortopedi\n\nLihat jadwal dokter untuk membuat janji.',
                            [
                                { text: '📅 Jadwal Dokter', action: 'jadwal' },
                                { text: '📞 Buat Janji', action: 'buat_janji' },
                                { text: '🏠 Menu Utama', action: 'menu' }
                            ]
                        );
                        break;
                        
                    case 'laboratorium':
                        addBotMessage(
                            '🔬 <strong>Laboratorium</strong>\n\n✅ Pemeriksaan Darah Lengkap\n✅ Tes Urine & Feses\n✅ Tes Gula Darah\n✅ Tes Kolesterol\n✅ Tes Fungsi Hati & Ginjal\n✅ Medical Check Up\n\n⏰ Senin - Sabtu: 07:00 - 14:00\n📋 Puasa 10-12 jam untuk tes tertentu',
                            [
                                { text: '📞 Info Lebih Lanjut', action: 'telepon' },
                                { text: '🏥 Layanan Lain', action: 'layanan' },
                                { text: '🏠 Menu Utama', action: 'menu' }
                            ]
                        );
                        break;
                        
                    case 'radiologi':
                        addBotMessage(
                            '📡 <strong>Radiologi</strong>\n\n✅ Rontgen (X-Ray)\n✅ USG\n✅ CT Scan\n✅ MRI\n✅ Mammografi\n\nDilayani oleh radiolog berpengalaman dengan alat modern.',
                            [
                                { text: '📅 Buat Jadwal', action: 'buat_janji' },
                                { text: '🏥 Layanan Lain', action: 'layanan' },
                                { text: '🏠 Menu Utama', action: 'menu' }
                            ]
                        );
                        break;
                        
                    case 'farmasi':
                        addBotMessage(
                            '💊 <strong>Farmasi</strong>\n\n✅ Obat Resep Dokter\n✅ Obat Bebas\n✅ Konsultasi Apoteker\n✅ Vitamin & Suplemen\n\n⏰ Buka sesuai jam operasional RS\n\nApoteker kami siap memberikan konsultasi obat.',
                            [
                                { text: '📞 Hubungi Farmasi', action: 'telepon' },
                                { text: '🏥 Layanan Lain', action: 'layanan' },
                                { text: '🏠 Menu Utama', action: 'menu' }
                            ]
                        );
                        break;
                }
            }, 1000);
        }
        
        // Send message
        function sendMessage() {
            const message = chatbotInput.value.trim();
            if (message === '') return;
            
            addUserMessage(message);
            chatbotInput.value = '';
            
            showTypingIndicator();
            
            setTimeout(() => {
                removeTypingIndicator();
                respondToMessage(message.toLowerCase());
            }, 1500);
        }
        
        // AI Response based on keywords
        function respondToMessage(message) {
            if (message.includes('jadwal') || message.includes('dokter') || message.includes('jam praktek')) {
                processUserIntent('jadwal');
            } else if (message.includes('layanan') || message.includes('fasilitas') || message.includes('pelayanan')) {
                processUserIntent('layanan');
            } else if (message.includes('kontak') || message.includes('alamat') || message.includes('telepon') || message.includes('nomor')) {
                processUserIntent('kontak');
            } else if (message.includes('igd') || message.includes('darurat') || message.includes('emergency') || message.includes('ambulan')) {
                processUserIntent('igd');
            } else if (message.includes('harga') || message.includes('biaya') || message.includes('tarif')) {
                addBotMessage(
                    'Untuk informasi biaya dan tarif layanan, Anda bisa menghubungi customer service kami atau datang langsung ke rumah sakit.',
                    [
                        { text: '📞 Hubungi CS', action: 'telepon' },
                        { text: '🏠 Menu Utama', action: 'menu' }
                    ]
                );
            } else if (message.includes('covid') || message.includes('vaksin')) {
                addBotMessage(
                    '💉 <strong>Layanan COVID-19</strong>\n\nKami menyediakan:\n• Tes PCR & Antigen\n• Vaksinasi COVID-19\n• Konsultasi & Pemeriksaan\n\nSilakan hubungi kami untuk informasi lebih lanjut.',
                    [
                        { text: '📞 Info Vaksin', action: 'telepon' },
                        { text: '🏠 Menu Utama', action: 'menu' }
                    ]
                );
            } else if (message.includes('bpjs') || message.includes('asuransi')) {
                addBotMessage(
                    '💳 <strong>Asuransi & BPJS</strong>\n\nKami menerima:\n✅ BPJS Kesehatan\n✅ Asuransi Swasta\n✅ Pembayaran Tunai\n✅ Kartu Kredit/Debit\n\nSilakan membawa kartu asuransi saat berkunjung.',
                    [
                        { text: '📞 Info Lebih Lanjut', action: 'telepon' },
                        { text: '🏠 Menu Utama', action: 'menu' }
                    ]
                );
            } else if (message.includes('terima kasih') || message.includes('thanks') || message.includes('makasih')) {
                addBotMessage(
                    'Sama-sama! 😊 Senang bisa membantu Anda. Jika ada pertanyaan lain, jangan ragu untuk bertanya ya!',
                    [
                        { text: '🏠 Menu Utama', action: 'menu' }
                    ]
                );
            } else if (message.includes('halo') || message.includes('hai') || message.includes('hello') || message.includes('hi')) {
                addBotMessage(
                    'Halo! 👋 Ada yang bisa saya bantu?',
                    [
                        { text: '📅 Jadwal Dokter', action: 'jadwal' },
                        { text: '🏥 Info Layanan', action: 'layanan' },
                        { text: '📞 Kontak', action: 'kontak' }
                    ]
                );
            } else {
                addBotMessage(
                    'Terima kasih atas pertanyaannya. Untuk informasi lebih detail, Anda bisa memilih menu di bawah atau menghubungi customer service kami.',
                    [
                        { text: '📅 Jadwal Dokter', action: 'jadwal' },
                        { text: '🏥 Info Layanan', action: 'layanan' },
                        { text: '📞 Kontak', action: 'kontak' },
                        { text: '🏠 Menu Utama', action: 'menu' }
                    ]
                );
            }
        }
        
        // Event listeners
        chatbotSend.addEventListener('click', sendMessage);
        
        chatbotInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
        
        // Utility functions
        function getCurrentTime() {
            const now = new Date();
            return now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        }
        
        function scrollToBottom() {
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }
        
        // Show welcome badge after page load
        setTimeout(() => {
            if (!chatbotWindow.classList.contains('active')) {
                chatbotBadge.style.display = 'flex';
            }
        }, 3000);
    </script>
    
    @stack('scripts')
    
    <script>
        // Header scroll effect
        const header = document.querySelector('.site-header');
        let lastScroll = 0;

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll <= 0) {
                header.classList.remove('scrolled');
                return;
            }
            
            if (currentScroll > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });

        // Mobile menu toggle
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const mobileMenu = document.querySelector('.mobile-menu');
        
        if (mobileMenuToggle && mobileMenu) {
            mobileMenuToggle.addEventListener('click', () => {
                mobileMenu.classList.toggle('active');
                mobileMenuToggle.classList.toggle('active');
            });
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (mobileMenu && mobileMenuToggle && !mobileMenu.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                mobileMenu.classList.remove('active');
                mobileMenuToggle.classList.remove('active');
            }
        });

        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>