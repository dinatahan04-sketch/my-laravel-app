<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SI JALAN RUSAK (SIJARU)') }}</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
<style>
                * {
                    margin: 0;
                    padding: 0;
                    left: 6%;
                    box-sizing: border-box;
                }

                body {
                    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                    background: linear-gradient(135deg, #10b981 0%, #8b5cf6 50%, #059669 100%);
                    background-attachment: fixed;
                    overflow-x: hidden;
                    margin: 0;
                    padding: 0;
                }
                
                /* Animated background particles */
                body::before {
                    content: '';
                    position: absolute;
                    width: 200%;
                    height: 200%;
                    background: 
                        radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(16, 185, 129, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 40% 20%, rgba(139, 92, 246, 0.12) 0%, transparent 50%);
                    animation: float 20s ease-in-out infinite;
                }
                
                @keyframes float {
                    0%, 100% { transform: translate(0, 0) rotate(0deg); }
                    33% { transform: translate(30px, -30px) rotate(120deg); }
                    66% { transform: translate(-20px, 20px) rotate(240deg); }
                }
                
                .container {
                    position: relative;
                    z-index: 1;
                    width: 90%;
                    max-width: 1200px;
                    padding: 2rem;
                }
                
                /* Glassmorphism card */
                .card {
                    background: rgba(255, 255, 255, 0.1);
                    backdrop-filter: blur(20px);
                    border-radius: 30px;
                    padding: 3rem;
                    box-shadow: 
                        0 8px 32px 0 rgba(16, 185, 129, 0.37),
                        inset 0 0 0 1px rgba(255, 255, 255, 0.18);
                    border: 1px solid rgba(255, 255, 255, 0.18);
                    animation: fadeInUp 0.8s ease-out;
                }
                
                @keyframes fadeInUp {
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
                .header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 3rem;
                    flex-wrap: wrap;
                    gap: 1rem;
                }
                
                .logo {
                    font-size: 2rem;
                    font-weight: 700;
                    color: white;
                    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                }
                
                .logo-icon {
                    width: 40px;
                    height: 40px;
                    background: linear-gradient(135deg, #10b981 0%, #8b5cf6 100%);
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
                }
                
                .nav {
                    display: flex;
                    gap: 1rem;
                }
                
                /* Buttons */
                .btn {
                    padding: 0.75rem 2rem;
                    border-radius: 50px;
                    text-decoration: none;
                    font-weight: 600;
                    transition: all 0.3s ease;
                    border: none;
                    cursor: pointer;
                    font-size: 0.95rem;
                    display: inline-block;
                }
                
                .btn-primary {
                    background: linear-gradient(135deg, #10b981 0%, #8b5cf6 100%);
                    color: white;
                    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
                }
                
                .btn-primary:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.6);
                }
                
                .btn-outline {
                    background: rgba(255, 255, 255, 0.2);
                    color: white;
                    border: 2px solid rgba(255, 255, 255, 0.3);
                }
                
                .btn-outline:hover {
                    background: rgba(255, 255, 255, 0.3);
                    transform: translateY(-2px);
                }
                
                /* Main content */
                .main-content {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 4rem;
                    align-items: center;
                }
                
                .content-left h1 {
                    font-size: 3.5rem;
                    font-weight: 700;
                    color: white;
                    margin-bottom: 1.5rem;
                    line-height: 1.2;
                    text-shadow: 0 2px 20px rgba(0, 0, 0, 0.2);
                }
                
                .gradient-text {
                    background: linear-gradient(135deg, #ffffff 0%, #10b981 50%, #8b5cf6 100%);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    background-clip: text;
                }
                
                .content-left p {
                    color: rgba(255, 255, 255, 0.9);
                    font-size: 1.2rem;
                    line-height: 1.8;
                    margin-bottom: 2rem;
                }
                
                .features {
                    display: grid;
                    gap: 1rem;
                    margin-top: 2rem;
                }
                
                .feature-item {
                    display: flex;
                    align-items: center;
                    gap: 1rem;
                    padding: 1rem;
                    background: rgba(255, 255, 255, 0.1);
                    border-radius: 15px;
                    backdrop-filter: blur(10px);
                    transition: all 0.3s ease;
                }
                
                .feature-item:hover {
                    background: rgba(255, 255, 255, 0.15);
                    transform: translateX(5px);
                }
                
                .feature-icon {
                    width: 50px;
                    height: 50px;
                    background: linear-gradient(135deg, #10b981 0%, #8b5cf6 100%);
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 1.5rem;
                    flex-shrink: 0;
                }
                
                .feature-text h3 {
                    color: white;
                    font-size: 1.1rem;
                    margin-bottom: 0.25rem;
                }
                
                .feature-text p {
                    color: rgba(255, 255, 255, 0.7);
                    font-size: 0.9rem;
                    margin: 0;
                }
                
                /* Right side illustration */
                .content-right {
                    position: relative;
                }
                
                .illustration {
                    position: relative;
                    width: 100%;
                    height: 500px;
                }
                
                .floating-card {
                    position: absolute;
                    background: rgba(255, 255, 255, 0.15);
                    backdrop-filter: blur(10px);
                    border-radius: 20px;
                    padding: 1.5rem;
                    box-shadow: 0 8px 32px 0 rgba(16, 185, 129, 0.25);
                    border: 1px solid rgba(255, 255, 255, 0.18);
                    animation: floatCard 6s ease-in-out infinite;
                }
                
                @keyframes floatCard {
                    0%, 100% { transform: translateY(0px); }
                    50% { transform: translateY(-20px); }
                }
                
                .floating-card:nth-child(1) {
                    top: 0%;
                    left: 0%;
                    animation-delay: 0s;
                }
                
                .floating-card:nth-child(2) {
                    top: 30%;
                    right: 10%;
                    left: 40%;
                    animation-delay: 1s;
                }
                
                .floating-card:nth-child(3) {
                    bottom: 0%;
                    left: 0%;
                    animation-delay: 2s;
                }
                
                .card-icon {
                    width: 60px;
                    height: 60px;
                    background: linear-gradient(135deg, #10b981 0%, #8b5cf6 100%);
                    border-radius: 15px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 2rem;
                    margin-bottom: 1rem;
                }
                
                .floating-card h4 {
                    color: white;
                    font-size: 1rem;
                    margin-bottom: 0.5rem;
                }
                
                .floating-card p {
                    color: rgba(255, 255, 255, 0.8);
                    font-size: 0.85rem;
                    margin: 0;
                }
                
                /* CTA Section */
                .cta-section {
                    margin-top: 3rem;
                    display: flex;
                    gap: 1rem;
                    flex-wrap: wrap;
                }
                
                /* Responsive */
                @media (max-width: 968px) {
                    .main-content {
                        grid-template-columns: 1fr;
                        gap: 3rem;
                    }
                    
                    .content-left h1 {
                        font-size: 2.5rem;
                    }
                    
                    .illustration {
                        height: 400px;
                    }
                }
                
                @media (max-width: 640px) {
                    .card {
                        padding: 2rem 1.5rem;
                    }
                    
                    .header {
                        flex-direction: column;
                        align-items: flex-start;
                    }
                    
                    .content-left h1 {
                        font-size: 2rem;
                    }
                    
                    .content-left p {
                        font-size: 1rem;
                    }
                    
                    .nav {
                        width: 100%;
                    }
                    
                    .btn {
                        flex: 1;
                        text-align: center;
                    }
                    
                    .illustration {
                        height: 300px;
                    }
                    
                    .floating-card {
                        padding: 1rem;
                    }
                }
            </style>
        @endif
    </head>
    <body>

        <div class="container">
            <div class="card">
                <!-- Header -->
                <div class="header">
                    <div class="logo">
                        <div class="logo-icon">🛣️</div>
                        <span>SI JALAN RUSAK (SIJARU)</span>
                    </div>
                    
                    @if (Route::has('login'))
                        <nav class="nav">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline">
                                    Masuk
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </div>
                
                    <!-- Main Content -->
    <div class="main-content">
        <div class="content-left">
            <h1>
                <span class="gradient-text">
                    Sistem Informasi Jalan Rusak (SIJARU)
                </span>
            </h1>

            <p>
                Platform modern berbasis web untuk mencatat, memantau, dan melaporkan
                kondisi jalan rusak di wilayah Sumatera Utara secara cepat, akurat,
                dan terintegrasi.
            </p>

            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon">🛣️</div>
                    <div class="feature-text">
                        <h3>Data Jalan Terpusat</h3>
                        <p>Seluruh data jalan rusak tersimpan dalam satu sistem terintegrasi</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">🚧</div>
                    <div class="feature-text">
                        <h3>Pelaporan Cepat</h3>
                        <p>Laporan kerusakan jalan dapat diproses lebih cepat dan efisien</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">🗺️</div>
                    <div class="feature-text">
                        <h3>Monitoring Wilayah</h3>
                        <p>Pemantauan kondisi jalan berdasarkan lokasi dan wilayah</p>
                    </div>
                </div>
            </div>

            <div class="cta-section">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Mulai Sekarang →
                </a>
                <a href="#" class="btn btn-outline">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>

        <div class="content-right">
            <div class="illustration">
                <div class="floating-card">
                    <div class="card-icon">🛣️</div>
                    <h4>12 Jalan</h4>
                    <p>Terdata dalam sistem</p>
                </div>

                <div class="floating-card">
                    <div class="card-icon">📋</div>
                    <h4>8 Laporan</h4>
                    <p>Kerusakan telah dilaporkan</p>
                </div>

                <div class="floating-card">
                    <div class="card-icon">🚧</div>
                    <h4>5 Perbaikan</h4>
                    <p>Dalam proses penanganan</p>
                </div>
            </div>
        </div>
    </div>
