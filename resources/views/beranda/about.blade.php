<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SKD Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Custom CSS */
        body {
            scroll-behavior: smooth;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f9f5f0;
            color: #3a2a1f;
        }
        
        main {
            flex: 1;
        }
        
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .mobile-menu.active {
            max-height: 500px;
        }
        
        .hero-section {
            height: 70vh;
            min-height: 500px;
            background: linear-gradient(135deg, rgba(58,42,31,0.8) 0%, rgba(106,76,47,0.6) 100%);
        }
        
        @media (min-width: 768px) {
            .hero-section {
                height: 85vh;
                min-height: 700px;
            }
        }
        
        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .box-shadow-lg {
            box-shadow: 0 15px 30px -10px rgba(0, 0, 0, 0.2);
        }
        
        .transition-slow {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .back-to-top {
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .back-to-top.visible {
            transform: translateY(0);
            opacity: 1;
        }
        
        .gradient-overlay {
            background: linear-gradient(to bottom, rgba(58, 42, 31, 0.8) 0%, rgba(58, 42, 31, 0.4) 100%);
        }
        
        .coffee-divider {
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, #b7874b 50%, transparent 100%);
            margin: 1.5rem auto;
        }
        
        .menu-item:hover .menu-overlay {
            opacity: 1;
            transform: translateY(0);
        }
        
        .menu-overlay {
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }
        
        /* Improved Slider Styles */
        .slider-container {
            position: relative;
            width: 100%;
            height: 600px;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .slider-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: all 0.8s cubic-bezier(0.77, 0, 0.175, 1);
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            text-align: center;
            background-color: rgba(0, 0, 0, 0.5);
            background-blend-mode: overlay;
        }
        
        .slider-slide.active {
            opacity: 1;
        }
        
        .slider-nav {
            position: absolute;
            bottom: 2.5rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.75rem;
            z-index: 10;
        }
        
        .slider-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .slider-dot.active {
            background-color: #d4a762;
            transform: scale(1.3);
            box-shadow: 0 0 10px rgba(212, 167, 98, 0.7);
        }
        
        .slider-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 60px;
            height: 60px;
            background-color: rgba(183, 135, 75, 0.9);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            z-index: 10;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .slider-arrow:hover {
            background-color: rgba(183, 135, 75, 1);
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 0 20px rgba(183, 135, 75, 0.5);
        }
        
        .slider-arrow.prev {
            left: 2.5rem;
        }
        
        .slider-arrow.next {
            right: 2.5rem;
        }
        
        /* Gallery Item Hover Effect */
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
        }
        
        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .gallery-item img {
            transition: transform 0.6s ease;
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(58, 42, 31, 0.7) 0%, transparent 50%);
            display: flex;
            align-items: flex-end;
            padding: 1.5rem;
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        /* Coffee Bean Decoration */
        .coffee-bean {
            position: absolute;
            width: 60px;
            height: 60px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cpath d='M50 15C30 15 20 35 20 50s10 35 30 35 30-20 30-35S70 15 50 15zm0 60c-15 0-25-15-25-25s10-25 25-25 25 15 25 25-10 25-25 25z' fill='%23b7874b' opacity='0.2'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
            z-index: 0;
        }
        
        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .slider-container {
                height: 500px;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                height: 60vh;
                min-height: 400px;
            }
            
            .slider-container {
                height: 450px;
            }
            
            .slider-arrow {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
            }
            
            .slider-slide {
                padding: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .hero-section {
                height: 50vh;
                min-height: 350px;
            }
            
            .slider-container {
                height: 400px;
                border-radius: 8px;
            }
            
            .slider-arrow {
                width: 40px;
                height: 40px;
                font-size: 1.1rem;
            }
            
            .slider-arrow.prev {
                left: 1rem;
            }
            
            .slider-arrow.next {
                right: 1rem;
            }
        }
        
        /* Coffee Stats Cards */
        .stats-card {
            position: relative;
            background: linear-gradient(135deg, #f5eee6 0%, #e6d3b0 100%);
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            z-index: 1;
            overflow: hidden;
        }
        
        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #b7874b 0%, #d4a762 50%, #b7874b 100%);
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .stats-number {
            position: absolute;
            bottom: -0.5rem;
            left: -0.5rem;
            background: #3a2a1f;
            color: #e6d3b0;
            font-weight: bold;
            border-radius: 8px;
            padding: 0.25rem 0.75rem;
            box-shadow: 3px 3px 5px rgba(0, 0, 0, 0.1);
        }
        
        /* Footer Styles */
        .footer-link {
            position: relative;
            display: inline-block;
            transition: color 0.3s ease;
        }
        
        .footer-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: #b7874b;
            transition: width 0.3s ease;
        }
        
        .footer-link:hover {
            color: #b7874b;
        }
        
        .footer-link:hover::after {
            width: 100%;
        }
        
        /* Newsletter Input */
        .newsletter-input {
            transition: all 0.3s ease;
            border: 1px solid #d1c1a7;
        }
        
        .newsletter-input:focus {
            outline: none;
            border-color: #b7874b;
            box-shadow: 0 0 0 2px rgba(183, 135, 75, 0.2);
        }
        
        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #b7874b 0%, #d4a762 100%);
            color: white;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            background: linear-gradient(135deg, #a67642 0%, #c49655 100%);
        }
        
        /* Section Headings */
        .section-heading {
            position: relative;
            display: inline-block;
            margin-bottom: 2rem;
        }
        
        .section-heading::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent 0%, #b7874b 50%, transparent 100%);
        }
        
        /* Coffee Pattern Background */
        .coffee-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23b7874b' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.1;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
        }
    </style>
</head>
<body class="bg-coffee-50 text-coffee-900 font-sans">
    
    <!-- Header -->
    <header class="bg-white sticky top-0 z-50 shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-bold flex items-center font-serif">
                <i class="fas fa-mug-hot text-coffee-500 mr-3"></i> 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-coffee-500 to-coffee-700">SKD COFFEE</span>
            </a>
            
            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center space-x-8">
                <a href="#" class="hover:text-coffee-500 transition-slow">Beranda</a>
                <a href="#" class="font-bold text-coffee-500 border-b-2 border-coffee-500 pb-1 transition-slow">About</a>
                <a href="#" class="hover:text-coffee-500 transition-slow">Menu</a>
                <a href="#" class="hover:text-coffee-500 transition-slow">Reservasi</a>
                <a href="#" class="hover:text-coffee-500 transition-slow">Contact</a>
                <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-coffee-300 ml-6 transition-slow hover:scale-110 hover:border-coffee-500">
                    <img src="https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg" 
                         alt="Profile" class="w-full h-full object-cover">
                </div>
            </nav>
            
            <!-- Mobile Menu Button -->
            <button id="menuBtn" class="md:hidden text-2xl focus:outline-none text-coffee-500">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="mobile-menu bg-white w-full absolute z-40 shadow-lg">
            <div class="container mx-auto px-6 py-4 flex flex-col space-y-4">
                <a href="#" class="text-coffee-800 hover:bg-coffee-100 px-4 py-3 rounded-lg transition-slow">Beranda</a>
                <a href="#" class="text-white bg-coffee-500 px-4 py-3 rounded-lg font-medium">About</a>
                <a href="#" class="text-coffee-800 hover:bg-coffee-100 px-4 py-3 rounded-lg transition-slow">Menu</a>
                <a href="#" class="text-coffee-800 hover:bg-coffee-100 px-4 py-3 rounded-lg transition-slow">Reservasi</a>
                <a href="#" class="text-coffee-800 hover:bg-coffee-100 px-4 py-3 rounded-lg transition-slow">Contact</a>
                <div class="flex items-center px-4 py-3 mt-2 rounded-lg hover:bg-coffee-100 transition-slow">
                    <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-coffee-300 mr-3">
                        <img src="https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg" 
                             alt="Profile" class="w-full h-full object-cover">
                    </div>
                    <span class="text-coffee-800">My Profile</span>
                </div>
            </div>
        </div>
    </header>
    
    <main class="pb-16">
        <!-- Hero Section -->
        <section class="hero-section relative w-full overflow-hidden flex items-center justify-center">
            <div class="absolute inset-0 gradient-overlay"></div>
            <div class="absolute inset-0 bg-black/30"></div>
            <img id="randomImage" 
                 alt="Coffee shop interior" 
                 class="w-full h-full object-cover transition-opacity duration-1000">
            <div class="absolute text-center px-6 animate__animated animate__fadeIn animate__delay-1s">
                <h1 class="text-4xl md:text-6xl font-bold mb-6 text-shadow font-serif text-white">About Us</h1>
                <div class="coffee-divider w-32 mx-auto my-6"></div>
                <p class="text-xl md:text-2xl max-w-2xl mx-auto text-shadow text-coffee-100">Discover our story and passion for quality coffee</p>
            </div>
            
            <!-- Decorative coffee beans -->
            <div class="coffee-bean hidden md:block" style="top: 20%; left: 5%; transform: rotate(30deg);"></div>
            <div class="coffee-bean hidden md:block" style="bottom: 15%; right: 8%; transform: rotate(-15deg); width: 80px; height: 80px;"></div>
        </section>
        
        <!-- Vision Section -->
        <section class="py-20 px-6 md:px-12 relative overflow-hidden">
            <div class="coffee-pattern"></div>
            <div class="container mx-auto flex flex-col md:flex-row items-center gap-12 relative">
                <div class="w-full md:w-1/2 h-80 md:h-[500px] rounded-2xl overflow-hidden shadow-xl transition-slow hover:shadow-2xl">
                    <img src="https://storage.googleapis.com/a1aa/image/oG6f7yXQ-VKYr3GmYkxhyNSjuKDjs9QKqKduAAl9KgQ.jpg" 
                         alt="Our coffee shop" class="w-full h-full object-cover transition-slow hover:scale-105">
                </div>
                
                <div class="w-full md:w-1/2 animate__animated animate__fadeIn">
                    <h2 class="text-3xl md:text-4xl font-bold mb-6 font-serif text-coffee-800">Our Vision & Mission</h2>
                    <div class="coffee-divider w-24 mb-8"></div>
                    <p class="text-lg leading-relaxed mb-6 text-coffee-700">
                        At SKD Coffee, we believe in serving the finest coffee with a commitment to quality and sustainability. 
                        Our vision is to create a community space where people can enjoy exceptional coffee experiences.
                    </p>
                    <p class="text-lg leading-relaxed text-coffee-700">
                        Our mission is to source the best beans ethically, roast them to perfection, and serve them with passion. 
                        We strive to make every cup tell a story of craftsmanship and care.
                    </p>
                    
                    <div class="mt-8 flex flex-wrap gap-4">
                        <div class="bg-coffee-100 text-coffee-800 px-4 py-2 rounded-full text-sm font-medium flex items-center">
                            <i class="fas fa-leaf text-coffee-500 mr-2"></i> Sustainable Sourcing
                        </div>
                        <div class="bg-coffee-100 text-coffee-800 px-4 py-2 rounded-full text-sm font-medium flex items-center">
                            <i class="fas fa-heart text-coffee-500 mr-2"></i> Passionate Service
                        </div>
                        <div class="bg-coffee-100 text-coffee-800 px-4 py-2 rounded-full text-sm font-medium flex items-center">
                            <i class="fas fa-medal text-coffee-500 mr-2"></i> Quality Focus
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Improved Slider Section -->
        <section class="py-20 px-6 md:px-12 bg-coffee-800 relative">
            <div class="container mx-auto">
                <h2 class="section-heading text-3xl md:text-4xl font-bold text-center font-serif text-white">Our Commitment</h2>
                
                <div class="slider-container">
                    <!-- Slide 1 - Vision -->
                    <div class="slider-slide active" style="background-image: url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80')">
                        <div class="max-w-2xl mx-auto">
                            <div class="w-16 h-1 bg-coffee-300 mb-6 mx-auto"></div>
                            <h3 class="text-3xl md:text-4xl font-bold mb-6 text-white font-serif">Our Vision</h3>
                            <p class="text-lg md:text-xl text-coffee-100 mb-8">
                                "To become the most beloved coffee brand in Indonesia by delivering exceptional quality and creating memorable experiences for our customers."
                            </p>
                            <ul class="text-left max-w-md mx-auto space-y-3 text-coffee-100">
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-coffee-300 mt-1 mr-3"></i>
                                    <span>Create a welcoming space for coffee lovers</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-coffee-300 mt-1 mr-3"></i>
                                    <span>Promote sustainable coffee practices</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-coffee-300 mt-1 mr-3"></i>
                                    <span>Innovate in coffee preparation and service</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Slide 2 - Mission -->
                    <div class="slider-slide" style="background-image: url('https://images.unsplash.com/photo-1511920170033-f8396924c348?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80')">
                        <div class="max-w-2xl mx-auto">
                            <div class="w-16 h-1 bg-coffee-300 mb-6 mx-auto"></div>
                            <h3 class="text-3xl md:text-4xl font-bold mb-6 text-white font-serif">Our Mission</h3>
                            <p class="text-lg md:text-xl text-coffee-100 mb-8">
                                "To serve the highest quality coffee while supporting local farmers and providing exceptional service to every customer."
                            </p>
                            <ul class="text-left max-w-md mx-auto space-y-3 text-coffee-100">
                                <li class="flex items-start">
                                    <i class="fas fa-coffee text-coffee-300 mt-1 mr-3"></i>
                                    <span>Source only the finest coffee beans from ethical suppliers</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-users text-coffee-300 mt-1 mr-3"></i>
                                    <span>Train our baristas to the highest standards</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-leaf text-coffee-300 mt-1 mr-3"></i>
                                    <span>Implement sustainable practices in all our operations</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-heart text-coffee-300 mt-1 mr-3"></i>
                                    <span>Create a welcoming environment for all customers</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Slide 3 - Values -->
                    <div class="slider-slide" style="background-image: url('https://images.unsplash.com/photo-1453614512568-c4024d13c247?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1332&q=80')">
                        <div class="max-w-2xl mx-auto">
                            <div class="w-16 h-1 bg-coffee-300 mb-6 mx-auto"></div>
                            <h3 class="text-3xl md:text-4xl font-bold mb-6 text-white font-serif">Our Values</h3>
                            <p class="text-lg md:text-xl text-coffee-100 mb-8">
                                "The principles that guide every decision we make and every cup we serve."
                            </p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto">
                                <div class="bg-coffee-800 bg-opacity-70 p-6 rounded-lg border border-coffee-700 transition-slow hover:border-coffee-500">
                                    <div class="text-coffee-300 text-2xl mb-3">
                                        <i class="fas fa-medal"></i>
                                    </div>
                                    <h4 class="font-bold text-white mb-2">Quality</h4>
                                    <p class="text-coffee-100">We never compromise on the quality of our products and services.</p>
                                </div>
                                <div class="bg-coffee-800 bg-opacity-70 p-6 rounded-lg border border-coffee-700 transition-slow hover:border-coffee-500">
                                    <div class="text-coffee-300 text-2xl mb-3">
                                        <i class="fas fa-hand-holding-heart"></i>
                                    </div>
                                    <h4 class="font-bold text-white mb-2">Integrity</h4>
                                    <p class="text-coffee-100">We conduct business with honesty and transparency.</p>
                                </div>
                                <div class="bg-coffee-800 bg-opacity-70 p-6 rounded-lg border border-coffee-700 transition-slow hover:border-coffee-500">
                                    <div class="text-coffee-300 text-2xl mb-3">
                                        <i class="fas fa-globe-asia"></i>
                                    </div>
                                    <h4 class="font-bold text-white mb-2">Sustainability</h4>
                                    <p class="text-coffee-100">We're committed to environmentally friendly practices.</p>
                                </div>
                                <div class="bg-coffee-800 bg-opacity-70 p-6 rounded-lg border border-coffee-700 transition-slow hover:border-coffee-500">
                                    <div class="text-coffee-300 text-2xl mb-3">
                                        <i class="fas fa-smile"></i>
                                    </div>
                                    <h4 class="font-bold text-white mb-2">Community</h4>
                                    <p class="text-coffee-100">We build relationships and give back to our community.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Navigation Arrows -->
                    <div class="slider-arrow prev" onclick="window.prevSlide()">
                        <i class="fas fa-chevron-left"></i>
                    </div>
                    <div class="slider-arrow next" onclick="window.nextSlide()">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                    
                    <!-- Navigation Dots -->
                    <div class="slider-nav">
                        <div class="slider-dot active" onclick="window.goToSlide(0)"></div>
                        <div class="slider-dot" onclick="window.goToSlide(1)"></div>
                        <div class="slider-dot" onclick="window.goToSlide(2)"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Gallery Section -->
        <section class="py-20 px-6 md:px-12 relative overflow-hidden">
            <div class="coffee-pattern"></div>
            <div class="container mx-auto relative">
                <h2 class="section-heading text-3xl md:text-4xl font-bold text-center font-serif text-coffee-800">Our Gallery</h2>
                <p class="text-center mb-12 max-w-2xl mx-auto text-lg text-coffee-600">
                    Take a look at our coffee creations and the cozy atmosphere we've built
                </p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    <div class="gallery-item h-48 md:h-64">
                        <img src="https://storage.googleapis.com/a1aa/image/PIdSqghg853Ub3Fkieso122y6-dSczVgfRIVnzI9i5c.jpg" 
                             class="w-full h-full object-cover">
                        <div class="gallery-overlay">
                            <h3 class="text-white font-medium">Coffee Art</h3>
                        </div>
                    </div>
                    <div class="gallery-item h-48 md:h-64">
                        <img src="https://storage.googleapis.com/a1aa/image/oG6f7yXQ-VKYr3GmYkxhyNSjuKDjs9QKqKduAAl9KgQ.jpg" 
                             class="w-full h-full object-cover">
                        <div class="gallery-overlay">
                            <h3 class="text-white font-medium">Shop Interior</h3>
                        </div>
                    </div>
                    <div class="gallery-item h-48 md:h-64">
                        <img src="https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg" 
                             class="w-full h-full object-cover">
                        <div class="gallery-overlay">
                            <h3 class="text-white font-medium">Barista Team</h3>
                        </div>
                    </div>
                    <div class="gallery-item h-48 md:h-64">
                        <img src="https://images.unsplash.com/photo-1517705008128-361805f42e86?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" 
                             class="w-full h-full object-cover">
                        <div class="gallery-overlay">
                            <h3 class="text-white font-medium">Coffee Beans</h3>
                        </div>
                    </div>
                    <div class="gallery-item h-48 md:h-64">
                        <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" 
                             class="w-full h-full object-cover">
                        <div class="gallery-overlay">
                            <h3 class="text-white font-medium">Brewing Process</h3>
                        </div>
                    </div>
                    <div class="gallery-item h-48 md:h-64">
                        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" 
                             class="w-full h-full object-cover">
                        <div class="gallery-overlay">
                            <h3 class="text-white font-medium">Coffee Menu</h3>
                        </div>
                    </div>
                    <div class="gallery-item h-48 md:h-64">
                        <img src="https://images.unsplash.com/photo-1497935588371-414970be6b79?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1171&q=80" 
                             class="w-full h-full object-cover">
                        <div class="gallery-overlay">
                            <h3 class="text-white font-medium">Coffee Cup</h3>
                        </div>
                    </div>
                    <div class="gallery-item h-48 md:h-64">
                        <img src="https://images.unsplash.com/photo-1453614512568-c4024d13c247?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1332&q=80" 
                             class="w-full h-full object-cover">
                        <div class="gallery-overlay">
                            <h3 class="text-white font-medium">Coffee Break</h3>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-12">
                    <button class="btn-primary px-8 py-3 rounded-full font-medium transition-slow flex items-center mx-auto">
                        View More Photos <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-coffee-900 py-16 px-6 md:px-12 text-coffee-100 relative">
        <div class="coffee-pattern"></div>
        <div class="container mx-auto max-w-6xl relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- About -->
                <div>
                    <h3 class="text-xl font-bold mb-6 flex items-center font-serif">
                        <i class="fas fa-mug-hot text-coffee-300 mr-3"></i> 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-coffee-300 to-coffee-200">SKD Coffee</span>
                    </h3>
                    <p class="mb-4 text-coffee-300">Specialty coffee served with passion since 2020.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-coffee-300 hover:text-white text-lg transition-slow">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-coffee-300 hover:text-white text-lg transition-slow">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-coffee-300 hover:text-white text-lg transition-slow">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-coffee-300 hover:text-white text-lg transition-slow">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Contact -->
                <div>
                    <h3 class="text-xl font-bold mb-6 font-serif">Contact Us</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-coffee-300 mt-1 mr-3"></i>
                            <span class="footer-link">Jl. Kopi No. 123, Kota Aroma</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-coffee-300 mr-3"></i>
                            <span class="footer-link">(021) 1234-5678</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-coffee-300 mr-3"></i>
                            <span class="footer-link">info@skdcoffee.com</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Hours -->
                <div>
                    <h3 class="text-xl font-bold mb-6 font-serif">Opening Hours</h3>
                    <ul class="space-y-3">
                        <li class="flex justify-between">
                            <span class="footer-link">Monday - Friday</span>
                            <span class="text-coffee-300">8:00 - 22:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="footer-link">Saturday</span>
                            <span class="text-coffee-300">9:00 - 23:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="footer-link">Sunday</span>
                            <span class="text-coffee-300">9:00 - 21:00</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div>
                    <h3 class="text-xl font-bold mb-6 font-serif">Newsletter</h3>
                    <p class="mb-4 text-coffee-300">Subscribe to get special offers and updates</p>
                    <form class="flex">
                        <input type="email" placeholder="Your email" class="newsletter-input px-4 py-3 rounded-l-lg bg-coffee-800 text-white w-full focus:outline-none">
                        <button type="submit" class="btn-primary px-4 py-3 rounded-r-lg font-bold">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                    <p class="mt-2 text-sm text-coffee-400">We'll never share your email with anyone else.</p>
                </div>
            </div>
            
            <div class="border-t border-coffee-800 pt-8 text-center text-coffee-400">
                <p>&copy; 2025 SKD Coffee. All rights reserved. | <a href="#" class="footer-link">Privacy Policy</a> | <a href="#" class="footer-link">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top fixed bottom-6 right-6 bg-coffee-600 text-white w-12 h-12 rounded-full shadow-lg flex items-center justify-center hover:bg-coffee-500 transition-slow">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        coffee: {
                            50:  '#f9f5f0',
                            100: '#f0e6d9',
                            200: '#e0cdb3',
                            300: '#d1b48e',
                            400: '#c29b68',
                            500: '#b7874b',
                            600: '#936c3c',
                            700: '#6f512d',
                            800: '#4a361e',
                            900: '#261b0f',
                            DEFAULT: '#6F4E37',
                        },
                        primary: {
                            DEFAULT: '#b7874b',
                            light: '#d4a762',
                            dark: '#8a6d58'
                        },
                        secondary: {
                            DEFAULT: '#F5F5DC',
                            light: '#f5eee6',
                            dark: '#e6d3b0'
                        },
                        latte: '#F5F5DC',
                        espresso: '#3A2A1F'
                    },
                    fontFamily: {
                        sans: ['"Poppins"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                }
            }
        }

        // Mobile Menu Toggle
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
            menuBtn.innerHTML = mobileMenu.classList.contains('active') ? 
                '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
                mobileMenu.classList.remove('active');
                menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            }
        });

        // Back to Top Button
        const backToTopBtn = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        });
        
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Random Hero Image with fade effect
        const images = [
            "https://storage.googleapis.com/a1aa/image/PIdSqghg853Ub3Fkieso122y6-dSczVgfRIVnzI9i5c.jpg",
            "https://storage.googleapis.com/a1aa/image/oG6f7yXQ-VKYr3GmYkxhyNSjuKDjs9QKqKduAAl9KgQ.jpg",
            "https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg",
            "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80"
        ];
        
        const heroImage = document.getElementById("randomImage");
        
        function changeHeroImage() {
            heroImage.style.opacity = 0;
            
            setTimeout(() => {
                const randomIndex = Math.floor(Math.random() * images.length);
                heroImage.src = images[randomIndex];
                heroImage.style.opacity = 1;
            }, 1000);
        }
        
        // Change image every 5 seconds
        setInterval(changeHeroImage, 5000);
        
        // Initialize with random image
        heroImage.src = images[Math.floor(Math.random() * images.length)];
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    if (mobileMenu.classList.contains('active')) {
                        mobileMenu.classList.remove('active');
                        menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                    }
                }
            });
        });
        
        // Animate elements when they come into view
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.animate-on-scroll');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (elementPosition < windowHeight - 100) {
                    element.classList.add('animate__animated', 'animate__fadeInUp');
                }
            });
        };
        
        // Add animate-on-scroll class to elements you want to animate
        document.querySelectorAll('section').forEach((section, index) => {
            if (index > 0) { // Skip first section
                section.classList.add('animate-on-scroll');
            }
        });
        
        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);
        
        // Slider Functionality
        let currentSlide = 0;
        let slideInterval;
        const slides = document.querySelectorAll('.slider-slide');
        const dots = document.querySelectorAll('.slider-dot');
        const totalSlides = slides.length;
        
        function showSlide(index) {
            // Wrap around if index is out of bounds
            if (index >= totalSlides) {
                currentSlide = 0;
            } else if (index < 0) {
                currentSlide = totalSlides - 1;
            } else {
                currentSlide = index;
            }

            // Hide all slides and deactivate dots
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));

            // Show current slide and activate corresponding dot
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
            resetInterval();
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
            resetInterval();
        }

        function goToSlide(index) {
            showSlide(index);
            resetInterval();
        }

        function resetInterval() {
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
        }

        // Initialize slider
        document.addEventListener('DOMContentLoaded', () => {
            showSlide(0);
            slideInterval = setInterval(nextSlide, 5000);
            
            // Pause on hover
            const sliderContainer = document.querySelector('.slider-container');
            if (sliderContainer) {
                sliderContainer.addEventListener('mouseenter', () => clearInterval(slideInterval));
                sliderContainer.addEventListener('mouseleave', resetInterval);
            }
        });

        // Expose functions to global scope for HTML onclick
        window.prevSlide = prevSlide;
        window.nextSlide = nextSlide;
        window.goToSlide = goToSlide;
    </script>
</body>
</html>