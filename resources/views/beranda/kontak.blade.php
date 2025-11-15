<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKD Coffee - Contact Us</title>
    <meta name="description" content="Contact SKD Coffee for reservations, inquiries, or feedback. Visit our cafe or reach us through phone, email, or social media.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        /* Custom CSS for mobile menu animation */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
            width: 85%;
            left: auto;
            right: 0;
        }
        .mobile-menu.active {
            transform: translateX(0);
        }
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
        /* Hero section height */
        .hero-section {
            height: 50vh;
            min-height: 300px;
            max-height: 500px;
        }
        @media (max-width: 768px) {
            .hero-section {
                height: 40vh;
                min-height: 250px;
            }
        }
        /* Input focus styles */
        input:focus, textarea:focus {
            box-shadow: 0 0 0 2px rgba(185, 28, 28, 0.5);
            font-size: 16px; /* Prevent zoom on focus for mobile */
        }
        /* Social icon hover */
        .social-icon:hover {
            transform: translateY(-3px);
            transition: transform 0.2s ease;
        }
        /* Tap targets sizing for mobile */
        a, button, [role="button"] {
            min-width: 44px;
            min-height: 44px;
        }
        /* Disable blue highlight on tap */
        * {
            -webkit-tap-highlight-color: transparent;
        }
    </style>
</head>
<body class="bg-coffee-800 text-secondary">
    
    <!-- Header -->
    <header class="bg-primary text-secondary p-3 md:p-4 flex justify-between items-center sticky top-0 z-50 shadow-md">
        <a href="index.html" class="text-xl md:text-2xl font-bold hover:text-red-200 transition-colors">SKD COFFEE</a>
        
        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center space-x-6">
            <ul class="flex space-x-6">
                <li><a href="index.html" class="hover:text-red-200 transition-colors">Beranda</a></li>
                <li><a href="about.html" class="hover:text-red-200 transition-colors">About</a></li>
                <li><a href="menu.html" class="hover:text-red-200 transition-colors">Menu</a></li>
                <li><a href="reservation.html" class="hover:text-red-200 transition-colors">Reservasi</a></li>
                <li><a href="contact.html" class="font-semibold text-red-200 underline">Contact</a></li>
            </ul>
            <div class="w-8 h-8 rounded-full overflow-hidden border-2 border-white hover:border-red-200 transition-colors cursor-pointer">
                <img src="https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg" 
                     alt="User profile" width="40" height="40" class="w-full h-full object-cover">
            </div>
        </nav>
        
        <!-- Mobile Menu Button -->
        <button id="mobile-menu-button" class="md:hidden text-secondary focus:outline-none p-2" aria-label="Toggle menu">
            <i class="fas fa-bars text-2xl"></i>
        </button>
    </header>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="mobile-menu fixed top-0 bottom-0 bg-primary text-secondary z-40 p-6 pt-16 md:p-8 md:pt-20 overflow-y-auto">
        <button id="close-menu" class="absolute top-4 right-4 text-2xl p-2 focus:outline-none" aria-label="Close menu">
            <i class="fas fa-times"></i>
        </button>
        <ul class="space-y-5 md:space-y-6 text-lg md:text-xl">
            <li><a href="index.html" class="block py-3 md:py-2 hover:bg-red-800 px-4 rounded transition-colors">Beranda</a></li>
            <li><a href="about.html" class="block py-3 md:py-2 hover:bg-red-800 px-4 rounded transition-colors">About</a></li>
            <li><a href="menu.html" class="block py-3 md:py-2 hover:bg-red-800 px-4 rounded transition-colors">Menu</a></li>
            <li><a href="reservation.html" class="block py-3 md:py-2 hover:bg-red-800 px-4 rounded transition-colors">Reservasi</a></li>
            <li><a href="contact.html" class="block py-3 md:py-2 bg-red-800 px-4 rounded font-semibold">Contact</a></li>
        </ul>
        <div class="mt-8 flex items-center space-x-4 p-4">
            <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white">
                <img src="https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg" 
                     alt="User profile" class="w-full h-full object-cover">
            </div>
            <span>My Account</span>
        </div>
    </div>
    
    <!-- Hero Section -->
    <section class="relative w-full hero-section overflow-hidden flex items-center justify-center">
        <!-- Dark overlay -->
        <div class="absolute inset-0 bg-black opacity-50"></div>
    
        <!-- Background image -->
        <img id="randomImage" 
             alt="Coffee shop interior" 
             class="w-full h-full object-cover transition-opacity duration-700"
             loading="lazy">
        
        <!-- Hero text -->
        <div class="absolute text-center px-4">
            <h1 class="text-2xl sm:text-3xl md:text-5xl font-bold mb-3 md:mb-4">Hubungi Kami</h1>
            <p class="text-sm sm:text-base md:text-xl max-w-md md:max-w-2xl">Punya pertanyaan atau ingin reservasi? Tim kami siap membantu Anda.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <div class="w-full max-w-6xl flex flex-col md:flex-row p-4 md:p-8 mx-auto gap-5 md:gap-8">
        <!-- Contact Information -->
        <div class="w-full md:w-1/2 bg-black p-5 md:p-6 lg:p-8 rounded-lg shadow-lg">
            <h2 class="text-xl md:text-2xl font-bold mb-5 md:mb-6 text-red-400">Informasi Kontak</h2>
            <div class="space-y-4">
                <div class="flex items-start">
                    <i class="fas fa-map-marker-alt mt-1 mr-3 md:mr-4 text-red-500 text-lg"></i>
                    <div>
                        <h3 class="font-semibold">Alamat</h3>
                        <p class="text-sm md:text-base">Jl. Mawar No. 10, Jakarta Selatan<br>DKI Jakarta, 12120</p>
                    </div>
                </div>
                
                <div class="flex items-center">
                    <i class="fas fa-phone-alt mr-3 md:mr-4 text-red-500 text-lg"></i>
                    <div>
                        <h3 class="font-semibold">Telepon</h3>
                        <p class="text-sm md:text-base">+62 812 3456 7890</p>
                    </div>
                </div>
                
                <div class="flex items-center">
                    <i class="fas fa-envelope mr-3 md:mr-4 text-red-500 text-lg"></i>
                    <div>
                        <h3 class="font-semibold">Email</h3>
                        <p class="text-sm md:text-base">info@skdcoffee.com</p>
                    </div>
                </div>
                
                <div class="flex items-start">
                    <i class="fas fa-clock mt-1 mr-3 md:mr-4 text-red-500 text-lg"></i>
                    <div>
                        <h3 class="font-semibold">Jam Operasional</h3>
                        <p class="text-sm md:text-base">Senin - Jumat: 09:00 - 17:00<br>Sabtu - Minggu: 10:00 - 18:00</p>
                    </div>
                </div>
            </div>
            
            <!-- Map Embed -->
            <div class="mt-6 md:mt-8 h-48 md:h-64 bg-gray-800 rounded-lg overflow-hidden shadow">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8191613507864!3d-6.194741395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390917b759%3A0x6b45e67356080477!2sMonumen%20Nasional!5e0!3m2!1sen!2sid!4v1629997981721!5m2!1sen!2sid" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" title="Our Location on Google Maps"></iframe>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="w-full md:w-1/2">
            <div class="bg-black p-5 md:p-6 lg:p-8 rounded-lg shadow-lg">
                <h2 class="text-xl md:text-2xl font-bold mb-5 md:mb-6 text-red-400">Kirim Pesan</h2>
                <form class="space-y-4 md:space-y-5">
                    <div>
                        <label class="block font-semibold mb-1 md:mb-2 text-sm md:text-base" for="name">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" id="name" required class="w-full bg-gray-900 text-white p-3 rounded border border-gray-700 focus:border-red-500 focus:outline-none text-sm md:text-base">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-1 md:mb-2 text-sm md:text-base" for="email">Email <span class="text-red-500">*</span></label>
                        <input type="email" id="email" required class="w-full bg-gray-900 text-white p-3 rounded border border-gray-700 focus:border-red-500 focus:outline-none text-sm md:text-base">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-1 md:mb-2 text-sm md:text-base" for="phone">Nomor Telepon</label>
                        <input type="tel" id="phone" class="w-full bg-gray-900 text-white p-3 rounded border border-gray-700 focus:border-red-500 focus:outline-none text-sm md:text-base">
                    </div>
                    
                    <div>
                        <label class="block font-semibold mb-1 md:mb-2 text-sm md:text-base" for="message">Pesan <span class="text-red-500">*</span></label>
                        <textarea id="message" required class="w-full bg-gray-900 text-white p-3 rounded border border-gray-700 focus:border-red-500 focus:outline-none h-32 text-sm md:text-base"></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-red-700 hover:bg-red-600 text-white px-4 py-3 rounded font-bold transition-colors duration-300 text-sm md:text-base">
                        Kirim Pesan
                    </button>
                </form>
            </div>
            
            <!-- Social Media Links -->
            <div class="mt-5 md:mt-8 bg-black p-5 md:p-6 lg:p-8 rounded-lg shadow-lg">
                <h3 class="text-lg md:text-xl font-bold mb-3 md:mb-4 text-red-400">Media Sosial Kami</h3>
                <p class="mb-4 text-sm md:text-base">Ikuti kami di media sosial untuk update terbaru dan promo spesial.</p>
                <div class="flex justify-center md:justify-start space-x-3 md:space-x-4">
                    <a href="#" aria-label="Facebook" class="social-icon w-10 h-10 md:w-12 md:h-12 bg-red-700 rounded-full flex items-center justify-center text-white hover:bg-red-600 transition-colors">
                        <i class="fab fa-facebook-f text-lg"></i>
                    </a>
                    <a href="#" aria-label="Instagram" class="social-icon w-10 h-10 md:w-12 md:h-12 bg-red-700 rounded-full flex items-center justify-center text-white hover:bg-red-600 transition-colors">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                    <a href="#" aria-label="WhatsApp" class="social-icon w-10 h-10 md:w-12 md:h-12 bg-red-700 rounded-full flex items-center justify-center text-white hover:bg-red-600 transition-colors">
                        <i class="fab fa-whatsapp text-lg"></i>
                    </a>
                    <a href="#" aria-label="Twitter" class="social-icon w-10 h-10 md:w-12 md:h-12 bg-red-700 rounded-full flex items-center justify-center text-white hover:bg-red-600 transition-colors hidden md:flex">
                        <i class="fab fa-twitter text-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-coffee-900 py-8 md:py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 mb-6 md:mb-8">
                <div class="text-center md:text-left">
                    <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-4">SKD Coffee</h3>
                    <p class="mb-4 text-sm md:text-base">Kopi berkualitas dengan racikan khusus untuk pengalaman minum kopi yang tak terlupakan.</p>
                    <div class="flex justify-center md:justify-start space-x-3 md:space-x-4">
                        <a href="#" aria-label="Facebook" class="social-icon w-9 h-9 md:w-10 md:h-10 bg-red-800 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" aria-label="Instagram" class="social-icon w-9 h-9 md:w-10 md:h-10 bg-red-800 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" aria-label="Twitter" class="social-icon w-9 h-9 md:w-10 md:h-10 bg-red-800 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
                
                <div class="text-center md:text-left">
                    <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-4">Jam Buka</h3>
                    <ul class="text-sm md:text-base space-y-1 md:space-y-2">
                        <li class="flex justify-between max-w-xs mx-auto md:mx-0">
                            <span>Senin - Jumat</span>
                            <span>09:00 - 17:00</span>
                        </li>
                        <li class="flex justify-between max-w-xs mx-auto md:mx-0">
                            <span>Sabtu - Minggu</span>
                            <span>10:00 - 18:00</span>
                        </li>
                    </ul>
                </div>
                
                <div class="text-center md:text-left">
                    <h3 class="text-lg md:text-xl font-bold mb-2 md:mb-4">Newsletter</h3>
                    <p class="mb-4 text-sm md:text-base">Daftar untuk mendapatkan promo dan update terbaru.</p>
                    <form class="flex max-w-md mx-auto md:mx-0">
                        <input type="email" placeholder="Email Anda" class="flex-grow bg-red-800 text-white px-4 py-2 rounded-l focus:outline-none focus:ring-2 focus:ring-red-500 text-sm md:text-base">
                        <button type="submit" class="bg-red-700 hover:bg-red-600 px-4 py-2 rounded-r font-semibold transition-colors">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="border-t border-red-800 pt-6 md:pt-8 text-center text-sm md:text-base">
                <p>&copy; 2025 SKD Coffee. All rights reserved.</p>
                <div class="mt-2 flex justify-center space-x-3 md:space-x-4">
                    <a href="#" class="hover:underline">Privacy Policy</a>
                    <a href="#" class="hover:underline">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>                
            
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
        // Mobile Menu Toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMenuButton = document.getElementById('close-menu');
        
        function toggleMenu() {
            mobileMenu.classList.toggle('active');
            document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : 'auto';
            // Toggle aria-expanded for accessibility
            mobileMenuButton.setAttribute('aria-expanded', mobileMenu.classList.contains('active'));
        }
        
        mobileMenuButton.addEventListener('click', toggleMenu);
        closeMenuButton.addEventListener('click', toggleMenu);
        
        // Close menu when clicking outside
        mobileMenu.addEventListener('click', (e) => {
            if (e.target === mobileMenu) {
                toggleMenu();
            }
        });
        
        // Close menu on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
                toggleMenu();
            }
        });
        
        // Background images
        const images = [
            {
                url: "https://storage.googleapis.com/a1aa/image/PIdSqghg853Ub3Fkieso122y6-dSczVgfRIVnzI9i5c.jpg",
                alt: "Coffee beans and brewing equipment"
            },
            {
                url: window.innerWidth < 768 ? 
                    "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" : 
                    "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                alt: "Barista making coffee"
            },
            {
                url: window.innerWidth < 768 ? 
                    "https://images.unsplash.com/photo-1511920170033-f8396924c348?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" : 
                    "https://images.unsplash.com/photo-1511920170033-f8396924c348?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
                alt: "Coffee shop interior"
            }
        ];
    
        // Set random background image (mobile-optimized versions for small screens)
        const randomImage = document.getElementById("randomImage");
        const randomIndex = Math.floor(Math.random() * images.length);
        randomImage.src = images[randomIndex].url;
        randomImage.alt = images[randomIndex].alt;
        
        // Form submission
        const contactForm = document.querySelector('form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Simple validation
                const requiredFields = this.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('border-red-500');
                        isValid = false;
                        
                        // On mobile, scroll to first error
                        if (window.innerWidth < 768 && isValid) {
                            field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            isValid = false; // Only scroll to first error
                        }
                    } else {
                        field.classList.remove('border-red-500');
                    }
                });
                
                if (isValid) {
                    // Show different feedback for mobile vs desktop
                    if (window.innerWidth < 768) {
                        // Mobile-friendly alert
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'fixed top-4 left-4 right-4 bg-green-600 text-white p-4 rounded-lg shadow-lg z-50 text-center';
                        alertDiv.textContent = 'Pesan terkirim! Kami akan segera menghubungi Anda.';
                        document.body.appendChild(alertDiv);
                        
                        // Remove alert after 3 seconds
                        setTimeout(() => {
                            alertDiv.remove();
                        }, 3000);
                    } else {
                        // Desktop alert
                        alert('Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
                    }
                    
                    this.reset();
                } else if (window.innerWidth >= 768) {
                    // Desktop error message
                    alert('Harap lengkapi semua field yang wajib diisi.');
                }
            });
        }
        
        // Remove error class when user starts typing
        document.querySelectorAll('input, textarea').forEach(input => {
            input.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('border-red-500');
                }
            });
            
            // Prevent zoom on focus in iOS
            input.addEventListener('focus', function() {
                if (window.innerWidth < 768) {
                    this.style.fontSize = '16px';
                }
            });
        });
        
        // Handle window resize for background images
        window.addEventListener('resize', function() {
            const currentSrc = randomImage.src;
            const newSrc = currentSrc.replace(/w=\d+/, window.innerWidth < 768 ? 'w=600' : 'w=1350');
            if (currentSrc !== newSrc) {
                randomImage.src = newSrc;
            }
        });
    </script>

</body>
</html>