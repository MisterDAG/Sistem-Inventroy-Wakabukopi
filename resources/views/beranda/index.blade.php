<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKD Coffee - Premium Coffee Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        /* Custom CSS */
        .mobile-menu {
            transform: translateY(-100%);
            transition: transform 0.3s ease-out;
            display: none;
        }
        .mobile-menu.active {
            transform: translateY(0);
            display: flex;
        }

        .hero-overlay {
            background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.7) 100%);
        }

        .menu-item:hover .menu-overlay {
            opacity: 1;
        }

        .menu-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%);
            transition: opacity 0.3s ease;
        }

        .floating-button {
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .floating-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .seat {
            transition: all 0.2s ease;
        }
        .seat:hover {
            transform: scale(1.1);
        }

        .text-shadow {
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        .transition-slow {
            transition: all 0.5s ease;
        }

        .smooth-scroll {
            scroll-behavior: smooth;
        }
        
        /* Improved contrast for better readability */
        .text-coffee-50 {
            color: #f8f3ed;
        }
        .text-coffee-100 {
            color: #f1e7db;
        }
        .text-coffee-200 {
            color: #e3cfb7;
        }
        
        /* Better section spacing */
        section {
            padding: 3rem 1rem;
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
        
        /* Additional responsive styles for stats cards */
        @media (max-width: 640px) {
            .stats-card {
                width: 28vw;
                height: 28vw;
                font-size: 12px;
            }
            
            .stats-card i {
                font-size: 24px;
            }
            
            .stats-number {
                font-size: 12px;
                padding: 0.15rem 0.5rem;
            }
        }
        
        /* Improved button styling */
        .btn-primary {
            background-color: #C69F6F;
            color: #6F4E37;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 9999px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #d8b78a;
            transform: translateY(-2px);
        }
        
        /* Better image hover effects */
        .img-hover-zoom {
            overflow: hidden;
        }
        .img-hover-zoom img {
            transition: transform 0.5s ease;
        }
        .img-hover-zoom:hover img {
            transform: scale(1.05);
        }

        /* Improved mobile menu styling */
        .mobile-menu-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background-color: rgba(0,0,0,0.8);
            z-index: 40;
            display: none;
        }
        
        .mobile-menu-container.active {
            display: block;
        }
        
        .mobile-menu-content {
            background-color: #800000;
            width: 80%;
            max-width: 300px;
            height: 100%;
            padding: 1rem;
            box-shadow: -2px 0 10px rgba(0,0,0,0.2);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .mobile-menu-container.active .mobile-menu-content {
            transform: translateX(0);
        }
        
        .mobile-menu-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #F5F5DC;
            font-size: 1.2rem;
            cursor: pointer;
        }
        
        /* Better mobile button styling */
        .mobile-menu-button {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.5rem;
        }
        
        .mobile-menu-button span {
            display: block;
            width: 24px;
            height: 2px;
            background: white;
            margin: 3px 0;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-button.active span:nth-child(1) {
            transform: translateY(5px) rotate(45deg);
        }
        
        .mobile-menu-button.active span:nth-child(2) {
            opacity: 0;
        }
        
        .mobile-menu-button.active span:nth-child(3) {
            transform: translateY(-5px) rotate(-45deg);
        }
    </style>
</head>
<body class="smooth-scroll">
    
<!-- Improved Header with better mobile menu -->
<header class="bg-primary text-secondary p-4 flex justify-between items-center sticky top-0 z-50">
    <div class="flex items-center">
        <h1 class="text-xl font-bold">SKD COFFEE</h1>
    </div>
    
    <!-- Desktop Navigation -->
    <nav class="hidden md:flex items-center space-x-4 text-secondary">
        <ul class="flex space-x-4">
            <li><a href="#" class="hover:underline px-2 py-1 rounded transition-slow">Beranda</a></li>
            <li><a href="#" class="hover:underline px-2 py-1 rounded transition-slow">About</a></li>
            <li><a href="#" class="hover:underline px-2 py-1 rounded transition-slow">Menu</a></li>
            <li><a href="#" class="hover:underline px-2 py-1 rounded transition-slow">Reservasi</a></li>
            <li><a href="#" class="hover:underline px-2 py-1 rounded transition-slow">Contact</a></li>
        </ul>
        <div class="w-8 h-8 rounded-full overflow-hidden border-2 border-white">
            <img src="https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg" 
                 alt="User profile picture" class="w-full h-full object-cover">
        </div>
    </nav>
    
    <!-- Improved Mobile Menu Button -->
    <button id="mobile-menu-button" class="md:hidden focus:outline-none mobile-menu-button">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <!-- Improved Mobile Menu -->
    <div id="mobile-menu-container" class="mobile-menu-container">
        <div class="mobile-menu-content">
            <div class="mobile-menu-close" id="mobile-menu-close">
                <i class="fas fa-times"></i>
            </div>
            
            <div class="pt-16">
                <div class="flex items-center px-4 py-4 mb-6 border-b border-coffee-700">
                    <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white mr-3">
                        <img src="https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg" 
                             alt="User profile picture" class="w-full h-full object-cover">
                    </div>
                    <span class="font-medium text-white">Hai, Pengunjung</span>
                </div>
                
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="block py-3 px-4 text-white hover:bg-coffee-600 rounded-lg transition-colors duration-300 flex items-center">
                            <i class="fas fa-home mr-3 text-coffee-200"></i>
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="#" class="block py-3 px-4 text-white hover:bg-coffee-600 rounded-lg transition-colors duration-300 flex items-center">
                            <i class="fas fa-info-circle mr-3 text-coffee-200"></i>
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="#" class="block py-3 px-4 text-white hover:bg-coffee-600 rounded-lg transition-colors duration-300 flex items-center">
                            <i class="fas fa-coffee mr-3 text-coffee-200"></i>
                            Menu
                        </a>
                    </li>
                    <li>
                        <a href="#" class="block py-3 px-4 text-white hover:bg-coffee-600 rounded-lg transition-colors duration-300 flex items-center">
                            <i class="fas fa-calendar-alt mr-3 text-coffee-200"></i>
                            Reservasi
                        </a>
                    </li>
                    <li>
                        <a href="#" class="block py-3 px-4 text-white hover:bg-coffee-600 rounded-lg transition-colors duration-300 flex items-center">
                            <i class="fas fa-phone-alt mr-3 text-coffee-200"></i>
                            Kontak
                        </a>
                    </li>
                </ul>
                
                <div class="mt-8 px-4">
                    <a href="#" class="btn-primary w-full text-center block">
                        Reservasi Sekarang
                    </a>
                </div>
                
                <div class="mt-8 px-4 pt-4 border-t border-coffee-700">
                    <div class="flex justify-center space-x-4">
                        <a href="#" class="text-coffee-200 hover:text-white text-xl">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-coffee-200 hover:text-white text-xl">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-coffee-200 hover:text-white text-xl">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Rest of your content remains the same -->
<main>
    <!-- Hero Section -->
    <section id="home" x-data="{ currentSlide: 0, slides: [
        { image: 'https://storage.googleapis.com/a1aa/image/PIdSqghg853Ub3Fkieso122y6-dSczVgfRIVnzI9i5c.jpg', title: 'Premium Coffee Experience', subtitle: 'Rasakan kenikmatan kopi pilihan dari biji terbaik' },
        { image: 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085', title: 'Atmosphere yang Nyaman', subtitle: 'Tempat yang sempurna untuk bekerja atau bersantai' },
        { image: 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5', title: 'Menu Spesial Harian', subtitle: 'Temukan kejutan menu spesial setiap harinya' }
    ] }" class="relative w-full h-[70vh] max-h-[90vh] overflow-hidden">
        
        <!-- Slides -->
        <template x-for="(slide, index) in slides" :key="index">
            <div class="absolute inset-0 w-full h-full transition-opacity duration-1000"
            :class="{ 'opacity-100': currentSlide === index, 'opacity-0': currentSlide !== index }">
            <img :src="slide.image" 
                 alt="Coffee shop" 
                 class="w-full h-full object-cover">
                 <div class="hero-overlay absolute inset-0 flex items-center justify-center text-center px-4">
                    <div class="max-w-4xl mx-auto px-4">
                        <h2 x-text="slide.title" class="text-3xl md:text-5xl font-bold text-white mb-6 text-shadow leading-tight"></h2>
                        <p x-text="slide.subtitle" class="text-xl md:text-2xl text-coffee-200 mb-8 text-shadow max-w-2xl mx-auto"></p>
                        <a href="#reservation" class="btn-primary inline-block floating-button">
                            Reservasi Sekarang
                        </a>
                    </div>
                 </div>
        </template>
    
        <!-- Navigation Buttons -->
        <button @click="currentSlide = (currentSlide - 1 + slides.length) % slides.length"
                class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white p-3 rounded-full transition-colors duration-300 focus:outline-none">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button @click="currentSlide = (currentSlide + 1) % slides.length"
                class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white p-3 rounded-full transition-colors duration-300 focus:outline-none">
            <i class="fas fa-chevron-right"></i>
        </button>
    
        <!-- Indicators -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-2">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="currentSlide = index" 
                      class="w-3 h-3 rounded-full cursor-pointer transition-all duration-300 focus:outline-none"
                      :class="{ 'bg-secondary w-6': currentSlide === index, 'bg-white/50': currentSlide !== index }">
                </button>
            </template>
        </div>

        <!-- Scroll Down Indicator -->
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 animate-bounce">
            <a href="#about" class="text-white hover:text-secondary transition-colors duration-300">
                <i class="fas fa-chevron-down text-2xl"></i>
            </a>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="menu" class="py-16 px-4 bg-coffee-900">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Menu Pilihan Kami</h2>
                <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>
                <p class="text-coffee-200 mt-4 max-w-2xl mx-auto">Temukan berbagai pilihan menu yang dibuat dengan bahan-bahan premium dan racikan khusus</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                <!-- Coffee -->
                <div class="menu-item relative rounded-xl overflow-hidden shadow-lg group img-hover-zoom">
                    <img src="https://storage.googleapis.com/a1aa/image/UOam9qVIXXFDH8uMSrrUUxZjkHBAoY3Veow542AALLM.jpg" 
                         alt="Coffee" 
                         class="w-full h-48 md:h-64 object-cover">
                    <div class="menu-overlay absolute inset-0 flex items-end p-6 opacity-0">
                        <div>
                            <h3 class="text-xl font-bold text-white">Coffee</h3>
                            <p class="text-coffee-100 mb-3">10+ varian</p>
                            <a href="#" class="btn-primary inline-block text-sm py-2 px-4">
                                Lihat Menu
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Food -->
                <div class="menu-item relative rounded-xl overflow-hidden shadow-lg group img-hover-zoom">
                    <img src="https://storage.googleapis.com/a1aa/image/MIYrGYyGDjvUePyY75zoM14oUn0ftkoYMFzHXeUSoKs.jpg" 
                         alt="Food" 
                         class="w-full h-48 md:h-64 object-cover">
                    <div class="menu-overlay absolute inset-0 flex items-end p-6 opacity-0">
                        <div>
                            <h3 class="text-xl font-bold text-white">Makanan</h3>
                            <p class="text-coffee-100 mb-3">15+ pilihan</p>
                            <a href="#" class="btn-primary inline-block text-sm py-2 px-4">
                                Lihat Menu
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Non-Coffee -->
                <div class="menu-item relative rounded-xl overflow-hidden shadow-lg group img-hover-zoom">
                    <img src="https://storage.googleapis.com/a1aa/image/ptbw1uinwG7BItP6Qc9yRjkkTovlWsg-bvmTpgfPnv4.jpg" 
                         alt="Non-coffee drinks" 
                         class="w-full h-48 md:h-64 object-cover">
                    <div class="menu-overlay absolute inset-0 flex items-end p-6 opacity-0">
                        <div>
                            <h3 class="text-xl font-bold text-white">Minuman Non-Coffee</h3>
                            <p class="text-coffee-100 mb-3">8+ varian</p>
                            <a href="#" class="btn-primary inline-block text-sm py-2 px-4">
                                Lihat Menu
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Snacks -->
                <div class="menu-item relative rounded-xl overflow-hidden shadow-lg group img-hover-zoom">
                    <img src="https://storage.googleapis.com/a1aa/image/WiDafvNqRpB4BiGdyJh_1wFRwDpzUIr6a7qJFa4G0HQ.jpg" 
                         alt="Snacks" 
                         class="w-full h-48 md:h-64 object-cover">
                    <div class="menu-overlay absolute inset-0 flex items-end p-6 opacity-0">
                        <div>
                            <h3 class="text-xl font-bold text-white">Snack</h3>
                            <p class="text-coffee-100 mb-3">12+ pilihan</p>
                            <a href="#" class="btn-primary inline-block text-sm py-2 px-4">
                                Lihat Menu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <a href="#" class="inline-flex items-center text-secondary hover:text-coffee-100 font-medium transition-colors duration-300">
                    Lihat Semua Menu
                    <i class="fas fa-chevron-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>
    

    <!-- About Section with improved mobile layout -->
    <section id="about" 
         x-data="{
             currentSlide: 0,
             slides: [
                 {
                     image: 'https://storage.googleapis.com/a1aa/image/gikKLcRx3PzRDXYNiIa2abqoD30ifl52K6a5btCXTbw.jpg',
                     title: 'Tentang SKD Coffee',
                     description1: 'SKD Coffee hadir sejak 2018 dengan komitmen untuk menyajikan pengalaman ngopi yang berbeda. Kami memilih biji kopi terbaik dari berbagai daerah di Indonesia dan mengolahnya dengan teknik roasting khusus untuk menghasilkan cita rasa yang unik.',
                     description2: 'Selain kopi, kami juga menyediakan berbagai makanan dan minuman pendamping yang dibuat dengan bahan-bahan berkualitas tinggi. Atmosfer yang nyaman dan pelayanan yang ramah membuat SKD Coffee menjadi tempat favorit untuk bersantai, bekerja, atau bertemu dengan teman.',
                     years: '5+',
                     features: [
                         { icon: 'fa-coffee', text: 'Biji Kopi Pilihan' },
                         { icon: 'fa-utensils', text: 'Menu Berkualitas' },
                         { icon: 'fa-wifi', text: 'Free WiFi' },
                         { icon: 'fa-parking', text: 'Area Parkir Luas' }
                     ]
                 },
                 {
                     image: 'https://images.unsplash.com/photo-1517705008128-361805f42e86',
                     title: 'Visi Kami',
                     description1: 'Menjadi coffee shop terdepan yang memberikan pengalaman ngopi berkualitas tinggi dengan suasana yang nyaman dan pelayanan terbaik.',
                     description2: 'Kami berkomitmen untuk terus berinovasi dalam menyajikan kopi dan makanan pendamping dengan kualitas terbaik bagi pelanggan kami.',
                     years: '3+',
                     features: [
                         { icon: 'fa-award', text: 'Penghargaan' },
                         { icon: 'fa-heart', text: 'Pelayanan Ramah' },
                         { icon: 'fa-leaf', text: 'Bahan Organik' },
                         { icon: 'fa-recycle', text: 'Ramah Lingkungan' }
                     ]
                 },
                 {
                     image: 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085',
                     title: 'Misi Kami',
                     description1: 'Menyediakan kopi dengan kualitas terbaik dari biji pilihan yang diproses dengan teknik khusus untuk menghasilkan cita rasa unik.',
                     description2: 'Menciptakan suasana yang nyaman dan hangat bagi pelanggan untuk bersantai, bekerja, atau berkumpul dengan teman dan keluarga.',
                     years: '2+',
                     features: [
                         { icon: 'fa-coffee', text: 'Spesialis Kopi' },
                         { icon: 'fa-clock', text: 'Buka Setiap Hari' },
                         { icon: 'fa-users', text: 'Tim Profesional' },
                         { icon: 'fa-smile', text: 'Kepuasan Pelanggan' }
                     ]
                 }
             ],
             next() {
                 this.currentSlide = (this.currentSlide + 1) % this.slides.length;
             },
             prev() {
                 this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
             },
             goToSlide(index) {
                 this.currentSlide = index;
             }
         }" 
         class="py-12 sm:py-16 px-4 bg-coffee-800 container-padding">
    <div class="container mx-auto max-w-6xl">
        <!-- Navigation Arrows -->
        <div class="flex justify-between items-center mb-6">
            <button @click="prev()" class="text-white hover:text-secondary text-2xl focus:outline-none">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="flex space-x-2">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="goToSlide(index)" 
                            class="w-3 h-3 rounded-full transition-all duration-300"
                            :class="{
                                'bg-secondary w-6': currentSlide === index,
                                'bg-white/50': currentSlide !== index
                            }">
                    </button>
                </template>
            </div>
            
            <button @click="next()" class="text-white hover:text-secondary text-2xl focus:outline-none">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        
        <!-- Slider Content -->
        <div class="relative overflow-hidden">
            <div class="flex transition-transform duration-500 ease-in-out"
                 :style="`transform: translateX(-${currentSlide * 100}%)`">
                <template x-for="(slide, index) in slides" :key="index">
                    <div class="w-full flex-shrink-0">
                        <div class="bg-red-900 text-white p-6 sm:p-8 md:p-12 rounded-lg shadow-xl flex flex-col lg:flex-row gap-6 sm:gap-8">
                            <!-- Image Section -->
                            <div class="lg:w-1/2 flex justify-center items-center">
                                <div class="relative w-full max-w-md">
                                    <img :src="slide.image" 
                                         :alt="slide.title" 
                                         class="w-full h-auto rounded-lg shadow-xl img-hover-zoom">
                                    <div class="absolute -bottom-3 -right-3 sm:-bottom-4 sm:-right-4 bg-secondary p-3 sm:p-4 rounded-lg shadow-lg">
                                        <div class="text-center">
                                            <p class="text-2xl sm:text-3xl font-bold text-primary" x-text="slide.years"></p>
                                            <p class="text-xs sm:text-sm text-primary">Tahun Pengalaman</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Content Section -->
                            <div class="lg:w-1/2">
                                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-4 sm:mb-6" x-text="slide.title"></h2>
                                <div class="w-16 sm:w-20 h-1 bg-secondary mb-4 sm:mb-6"></div>
                                <p class="text-coffee-200 mb-4 sm:mb-6 text-sm sm:text-base" x-text="slide.description1"></p>
                                <p class="text-coffee-200 mb-6 sm:mb-8 text-sm sm:text-base" x-text="slide.description2"></p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                    <template x-for="(feature, featureIndex) in slide.features" :key="featureIndex">
                                        <div class="flex items-center">
                                            <div class="bg-secondary p-1 sm:p-2 rounded-full mr-2 sm:mr-3">
                                                <i :class="`fas ${feature.icon} text-primary text-sm sm:text-base`"></i>
                                            </div>
                                            <span class="text-coffee-100 text-sm sm:text-base" x-text="feature.text"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</section>

    <section class="bg-[#472514] py-12 px-4">
        <div class="text-center text-white mb-8">
            <h2 class="text-3xl font-bold">Detail Meja</h2>
            <div class="mt-2 w-24 h-1 mx-auto bg-[#D9D9D9] rounded-full"></div>
        </div>
        
        <div class="relative max-w-6xl mx-auto" x-data="{
            currentIndex: 0,
            images: [
                'https://storage.googleapis.com/a1aa/image/PIdSqghg853Ub3Fkieso122y6-dSczVgfRIVnzI9i5c.jpg',
                'https://storage.googleapis.com/a1aa/image/UOam9qVIXXFDH8uMSrrUUxZjkHBAoY3Veow542AALLM.jpg',
                'https://storage.googleapis.com/a1aa/image/MIYrGYyGDjvUePyY75zoM14oUn0ftkoYMFzHXeUSoKs.jpg',
                'https://storage.googleapis.com/a1aa/image/ptbw1uinwG7BItP6Qc9yRjkkTovlWsg-bvmTpgfPnv4.jpg',
                'https://storage.googleapis.com/a1aa/image/WiDafvNqRpB4BiGdyJh_1wFRwDpzUIr6a7qJFa4G0HQ.jpg',
                'https://storage.googleapis.com/a1aa/image/gikKLcRx3PzRDXYNiIa2abqoD30ifl52K6a5btCXTbw.jpg',
                'https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg'
            ],
            next() {
                this.currentIndex = (this.currentIndex + 4) % this.images.length;
            },
            prev() {
                this.currentIndex = (this.currentIndex - 4 + this.images.length) % this.images.length;
            },
            getVisibleImages() {
                const endIndex = Math.min(this.currentIndex + 4, this.images.length);
                let visibleImages = this.images.slice(this.currentIndex, endIndex);
                
                // If we don't have enough images to fill 4, take from the beginning
                if (visibleImages.length < 4) {
                    visibleImages = visibleImages.concat(this.images.slice(0, 4 - visibleImages.length));
                }
                
                return visibleImages;
            },
            getActiveDot() {
                return Math.floor(this.currentIndex / 4);
            },
            goToSlide(index) {
                this.currentIndex = index * 4;
            }
        }">
            <!-- Tombol kiri -->
            <button @click="prev()" class="absolute left-0 top-1/2 transform -translate-y-1/2 z-10 bg-[#D9D9D9] bg-opacity-30 rounded-full p-3 hover:bg-opacity-50">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
        
            <!-- Kontainer gambar -->
            <div class="flex justify-center gap-6 overflow-hidden px-12">
                <template x-for="(image, index) in getVisibleImages()" :key="index">
                    <img :src="image" 
                         :alt="'Meja ' + (currentIndex + index + 1)" 
                         class="w-64 h-64 object-cover rounded-xl transition-transform duration-300 hover:scale-105">
                </template>
            </div>
        
            <!-- Tombol kanan -->
            <button @click="next()" class="absolute right-0 top-1/2 transform -translate-y-1/2 z-10 bg-[#D9D9D9] bg-opacity-30 rounded-full p-3 hover:bg-opacity-50">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        
            <!-- Navigasi dot -->
            <div class="flex justify-center mt-6 space-x-3">
                <template x-for="(dot, index) in Math.ceil(images.length / 4)" :key="index">
                    <button @click="goToSlide(index)" 
                            class="w-4 h-4 rounded-full inline-block transition-all duration-300"
                            :class="{
                                'bg-[#D9D9D9]': index === getActiveDot(),
                                'bg-[#D9D9D9] opacity-50': index !== getActiveDot()
                            }">
                    </button>
                </template>
            </div>
        </div>
    </section>
      
    <section class="bg-[#3C1F0F] py-12 px-4">
        <div class="text-center text-white mb-8">
            <h2 class="text-3xl font-bold">Warkop Kami</h2>
            <div class="mt-2 w-24 h-1 mx-auto bg-[#D9C6A2] rounded-full"></div>
        </div>
    
        <div class="relative max-w-6xl mx-auto" x-data="{
            currentIndex: 1,
            images: [
                'https://storage.googleapis.com/a1aa/image/PIdSqghg853Ub3Fkieso122y6-dSczVgfRIVnzI9i5c.jpg',
                'https://storage.googleapis.com/a1aa/image/UOam9qVIXXFDH8uMSrrUUxZjkHBAoY3Veow542AALLM.jpg',
                'https://storage.googleapis.com/a1aa/image/MIYrGYyGDjvUePyY75zoM14oUn0ftkoYMFzHXeUSoKs.jpg',
                'https://storage.googleapis.com/a1aa/image/ptbw1uinwG7BItP6Qc9yRjkkTovlWsg-bvmTpgfPnv4.jpg',
                'https://storage.googleapis.com/a1aa/image/WiDafvNqRpB4BiGdyJh_1wFRwDpzUIr6a7qJFa4G0HQ.jpg'
            ],
            touchStartX: 0,
            touchEndX: 0,
            handleTouchStart(e) {
                this.touchStartX = e.changedTouches[0].screenX;
            },
            handleTouchEnd(e) {
                this.touchEndX = e.changedTouches[0].screenX;
                this.handleSwipe();
            },
            handleSwipe() {
                const threshold = 50; // Minimum swipe distance
                const swipeDistance = this.touchEndX - this.touchStartX;
                
                if (swipeDistance > threshold) {
                    // Swipe right - go to previous
                    this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
                } else if (swipeDistance < -threshold) {
                    // Swipe left - go to next
                    this.currentIndex = (this.currentIndex + 1) % this.images.length;
                }
            },
            getActiveDot() {
                return this.currentIndex;
            },
            goToSlide(index) {
                this.currentIndex = index;
            }
        }">
            <!-- Slider Container -->
            <div class="relative overflow-hidden w-full">
                <!-- Slides -->
                <div class="flex transition-transform duration-300 ease-out"
                     :style="`transform: translateX(-${currentIndex * 100}%)`"
                     @touchstart="handleTouchStart"
                     @touchend="handleTouchEnd">
                    <template x-for="(image, index) in images" :key="index">
                        <div class="w-full flex-shrink-0 px-4">
                            <img :src="image" 
                                 :alt="'Warkop ' + (index + 1)" 
                                 class="w-full h-[300px] object-cover rounded-xl"
                                 :class="{
                                    'opacity-100': currentIndex === index,
                                    'opacity-50': currentIndex !== index
                                 }">
                        </div>
                    </template>
                </div>
            </div>
    
            <!-- Navigasi dot -->
            <div class="flex justify-center mt-6 space-x-3">
                <template x-for="(dot, index) in images.length" :key="index">
                    <button @click="goToSlide(index)" 
                            class="w-4 h-4 rounded-full inline-block transition-all duration-300"
                            :class="{
                                'bg-[#D9D9D9]': index === currentIndex,
                                'bg-[#D9D9D9] opacity-50': index !== currentIndex
                            }">
                    </button>
                </template>
            </div>
        </div>
    </section>
      

    <!-- Gallery Section -->
    <section class="py-16 px-4 bg-coffee-800">
        <div class="container mx-auto max-w-6xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Our Kami</h2>
                <div class="w-20 h-1 bg-secondary mx-auto mb-6"></div>
                <p class="text-coffee-200 mt-4 max-w-2xl mx-auto">Momen-momen spesial di SKD Coffee</p>
            </div>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                <div class="gallery-item overflow-hidden rounded-lg shadow-lg group img-hover-zoom">
                    <img src="https://storage.googleapis.com/a1aa/image/PIdSqghg853Ub3Fkieso122y6-dSczVgfRIVnzI9i5c.jpg" 
                         alt="Coffee shop" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="gallery-item overflow-hidden rounded-lg shadow-lg group img-hover-zoom">
                    <img src="https://images.unsplash.com/photo-1517705008128-361805f42e86" 
                         alt="Coffee making" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="gallery-item overflow-hidden rounded-lg shadow-lg group img-hover-zoom">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085" 
                         alt="Coffee cup" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="gallery-item overflow-hidden rounded-lg shadow-lg group img-hover-zoom">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5" 
                         alt="Coffee beans" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="gallery-item overflow-hidden rounded-lg shadow-lg group img-hover-zoom">
                    <img src="https://images.unsplash.com/photo-1493857671505-72967e2e7440" 
                         alt="Coffee shop customers" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="gallery-item overflow-hidden rounded-lg shadow-lg group img-hover-zoom">
                    <img src="https://images.unsplash.com/photo-1445116572660-236099ec97a0" 
                         alt="Coffee shop exterior" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="gallery-item overflow-hidden rounded-lg shadow-lg group img-hover-zoom">
                    <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93" 
                         alt="Coffee and croissant" 
                         class="w-full h-48 object-cover">
                </div>
                <div class="gallery-item overflow-hidden rounded-lg shadow-lg group img-hover-zoom">
                    <img src="https://images.unsplash.com/photo-1498804103079-a6351b050096" 
                         alt="Coffee bar" 
                         class="w-full h-48 object-cover">
                </div>
            </div>                
        </div>
    </section>
    
    <!-- Contact Section -->
    <section id="contact" class="relative py-16 px-4">
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1517705008128-361805f42e86')] bg-cover bg-center"></div>
        <div class="relative container mx-auto max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-black/80 p-6 md:p-8 rounded-lg shadow-xl">
                    <h3 class="text-2xl font-bold text-white mb-6">Hubungi Kami</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="bg-secondary p-3 rounded-full mr-4 flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-primary text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Alamat</h4>
                                <p class="text-coffee-200">Jl. Tengiri No.5, Tambakboyo, Kec. Tuban, Jawa Timur</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-secondary p-3 rounded-full mr-4 flex-shrink-0">
                                <i class="fas fa-clock text-primary text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Jam Operasional</h4>
                                <p class="text-coffee-200">Setiap Hari, 08:00 - 21:00 WIB</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-secondary p-3 rounded-full mr-4 flex-shrink-0">
                                <i class="fas fa-phone-alt text-primary text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Telepon</h4>
                                <p class="text-coffee-200">+62 812-3456-7890</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="bg-secondary p-3 rounded-full mr-4 flex-shrink-0">
                                <i class="fas fa-envelope text-primary text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white mb-1">Email</h4>
                                <p class="text-coffee-200">info@skdcoffee.com</p>
                            </div>
                        </div>
                    </div>
                </div>                    
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-coffee-900 text-coffee-200 py-12 px-4">
        <div class="container mx-auto max-w-6xl">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-white mb-4">SKD Coffee</h3>
                    <p class="mb-4">Tempat yang sempurna untuk menikmati kopi berkualitas tinggi dan suasana yang nyaman.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-coffee-200 hover:text-secondary transition-colors duration-300 text-xl">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-coffee-200 hover:text-secondary transition-colors duration-300 text-xl">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-coffee-200 hover:text-secondary transition-colors duration-300 text-xl">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-coffee-200 hover:text-secondary transition-colors duration-300 text-xl">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold text-white mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="#home" class="hover:text-secondary transition-colors duration-300">Beranda</a></li>
                        <li><a href="#about" class="hover:text-secondary transition-colors duration-300">Tentang Kami</a></li>
                        <li><a href="#menu" class="hover:text-secondary transition-colors duration-300">Menu</a></li>
                        <li><a href="#reservation" class="hover:text-secondary transition-colors duration-300">Reservasi</a></li>
                        <li><a href="#contact" class="hover:text-secondary transition-colors duration-300">Kontak</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold text-white mb-4">Jam Buka</h3>
                    <ul class="space-y-2">
                        <li class="flex justify-between">
                            <span>Senin - Jumat</span>
                            <span>08:00 - 21:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Sabtu - Minggu</span>
                            <span>08:00 - 22:00</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Hari Libur</span>
                            <span>09:00 - 23:00</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-6 text-center">
                    <a href="#home" class="inline-block text-coffee-400 hover:text-secondary transition">
                        ↑ Kembali ke atas
                    </a>
                </div>
                               
         
            </div>
            
            <div class="border-t border-coffee-800 mt-12 pt-8 text-center">
                <p>&copy; 2023 SKD Coffee. All rights reserved.</p>
                <p class="mt-2 text-sm text-coffee-400">Designed with <i class="fas fa-heart text-red-400"></i> for coffee lovers</p>
            </div>
        </div>
    </footer>
</main>

<!-- Floating Action Button -->
<div class="fixed bottom-6 right-6 z-50">
    <a href="#reservation" class="bg-secondary hover:bg-secondary-light text-primary w-14 h-14 rounded-full flex items-center justify-center shadow-xl floating-button transition-all duration-300">
        <i class="fas fa-calendar-alt text-xl"></i>
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    coffee: {
                        50:  '#f8f4f1',
                        100: '#ede2d8',
                        200: '#d6bda9',
                        300: '#bf997a',
                        400: '#a67458',
                        500: '#8c573f',
                        600: '#734530',
                        700: '#5a3525',
                        800: '#412419',
                        900: '#29140d',
                        DEFAULT: '#6F4E37', // Warna utama
                    },
                    primary: {
                        DEFAULT: '#800000',
                        light: '#8a6d58',
                        dark: '#553a26'
                    },
                    secondary: {
                        DEFAULT: '#F5F5DC',
                        light: '#d8b78a',
                        dark: '#b48754'
                    }
                },
                fontFamily: {
                    sans: ['"Poppins"', 'sans-serif'],
                    serif: ['"Playfair Display"', 'serif'],
                },
            }
        }
    }
</script>

<script>
    // Improved Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenuContainer = document.getElementById('mobile-menu-container');
    const mobileMenuClose = document.getElementById('mobile-menu-close');
    
    mobileMenuButton.addEventListener('click', function(e) {
        e.stopPropagation();
        this.classList.toggle('active');
        mobileMenuContainer.classList.toggle('active');
        
        // Disable scroll when menu is open
        if (mobileMenuContainer.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    });
    
    mobileMenuClose.addEventListener('click', function() {
        mobileMenuButton.classList.remove('active');
        mobileMenuContainer.classList.remove('active');
        document.body.style.overflow = '';
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!mobileMenuContainer.contains(e.target) && e.target !== mobileMenuButton) {
            mobileMenuButton.classList.remove('active');
            mobileMenuContainer.classList.remove('active');
            document.body.style.overflow = '';
        }
    });

    // Update time for seat availability
    function updateTime() {
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        document.getElementById('update-time').textContent = `${hours}:${minutes}`;
    }
    updateTime();
    setInterval(updateTime, 60000); // Update every minute

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                mobileMenuButton.classList.remove('active');
                mobileMenuContainer.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });

    // Auto-rotate hero slider
    function autoRotateSlider() {
        const heroSection = document.querySelector('[x-data]');
        if (heroSection) {
            const sliderData = Alpine.store(heroSection.__x.$data);
            if (sliderData && sliderData.slides) {
                sliderData.currentSlide = (sliderData.currentSlide + 1) % sliderData.slides.length;
            }
        }
    }
    
    // Rotate every 5 seconds
    setInterval(autoRotateSlider, 5000);

    // Initialize Alpine.js store
    document.addEventListener('alpine:init', () => {
        Alpine.store('currentSlide', 0);
    });

    // Add focus styles for accessibility
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            document.body.classList.add('user-tabbing');
        }
    });

    document.addEventListener('mousedown', function() {
        document.body.classList.remove('user-tabbing');
    });

    // Function to animate stats cards on scroll
    function animateStatsCards() {
        const statsSection = document.querySelector('.stats-section');
        const statsCards = document.querySelectorAll('.stats-card');
        
        if (!statsSection) return;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    statsCards.forEach((card, index) => {
                        setTimeout(() => {
                            card.classList.add('animate__animated', 'animate__fadeInUp');
                            card.style.setProperty('--animate-duration', `${0.5 + index * 0.2}s`);
                        }, index * 100);
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        observer.observe(statsSection);
    }

    // Function to update stats dynamically (example)
    function updateStats() {
        // In a real application, you would fetch this data from an API
        const stats = {
            totalTables: 29,
            availableTables: 10,
            bookedTables: 15
        };
        
        document.querySelectorAll('.stats-number')[0].textContent = stats.totalTables;
        document.querySelectorAll('.stats-number')[1].textContent = stats.availableTables;
        document.querySelectorAll('.stats-number')[2].textContent = stats.bookedTables;
        
        // Add animation to numbers
        const numbers = document.querySelectorAll('.stats-number');
        numbers.forEach(num => {
            num.classList.add('animate__animated', 'animate__pulse');
            num.style.setProperty('--animate-duration', '1s');
            
            // Remove animation class after it completes to allow it to run again
            setTimeout(() => {
                num.classList.remove('animate__animated', 'animate__pulse');
            }, 1000);
        });
    }

    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', () => {
        animateStatsCards();
        updateStats();
        
        // You could also set up an interval to update stats periodically
        // setInterval(updateStats, 30000); // Update every 30 seconds
        
        // If you want to make the stats cards clickable
        document.querySelectorAll('.stats-card').forEach(card => {
            card.addEventListener('click', function() {
                this.classList.add('animate__animated', 'animate__pulse');
                setTimeout(() => {
                    this.classList.remove('animate__animated', 'animate__pulse');
                }, 1000);
            });
        });
    });
</script>
</body>
</html>