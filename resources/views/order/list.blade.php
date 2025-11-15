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
        /* Order card animation */
        .order-card {
            transition: all 0.3s ease;
        }
        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        /* Search highlight */
        .highlight {
            background-color: #fef08a;
            padding: 0 2px;
            border-radius: 2px;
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

    <!-- Search and Order List Section -->
    <section class="container mx-auto px-4 py-8 md:py-12">
    <!-- Search dan filter tetap -->
    <div class="mb-8 relative max-w-2xl mx-auto">
        <form method="GET" action="{{ route('order.list') }}">
            <input type="hidden" name="no_hp" value="{{ $no_hp }}">
            <div class="relative">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari pesanan..."
                       class="w-full py-3 px-5 pr-12 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800">
                <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-red-700">
                    <i class="fas fa-search text-lg"></i>
                </button>
            </div>
            <div class="flex justify-between items-center mt-2">
                <span class="text-sm text-gray-600">{{ $orders->total() }} hasil ditemukan</span>
                <div class="flex space-x-2">
                    <select name="status" onchange="this.form.submit()" class="text-sm px-3 py-1 rounded bg-red-100 text-red-800">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ $status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="terima" {{ $status == 'terima' ? 'selected' : '' }}>Diterima</option>
                        <option value="tolak" {{ $status == 'tolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- List Pesanan -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($orders as $order)
            <div class="order-card bg-white rounded-lg shadow-md overflow-hidden" data-status="{{ $order->status }}" data-date="{{ $order->created_at->format('Y-m-d') }}">
                <div class="p-5">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">Order #{{ $order->id }}</h3>
                            <p class="text-sm text-gray-500">{{ $order->created_at->translatedFormat('d F Y') }} • {{ $order->created_at->format('H:i') }} WIB</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                            {{ $order->status === 'terima' ? 'bg-green-100 text-green-800' : ($order->status === 'tolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    @if($order->status === 'tolak' && $order->alasan_penolakan)
    <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded p-3 mb-4">
        <strong>Alasan Penolakan:</strong><br>
        {{ $order->alasan_penolakan }}
    </div>
@endif

                    <div class="mb-4">
                        <p class="text-gray-700 mb-1"><span class="font-semibold">Pemesan:</span> {{ $order->nama_pemesan }}</p>
                        <p class="text-gray-700 mb-1"><span class="font-semibold">No. HP:</span> {{ $order->no_hp }}</p>
                    </div>

                    <div class="border-t border-b border-gray-100 py-3 mb-4">
                        @foreach($order->details as $item)
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-700">{{ $item->menu->name }} x{{ $item->jumlah }}</span>
                                <span class="text-gray-800 font-medium">Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-900">Total: Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</span>
                        <a href="{{ route('menuser.index') }}" class="text-red-600 hover:text-red-800 text-sm font-medium">
                            <i class="fas fa-redo mr-1"></i> Pesan Lagi
                        </a>
                    </div>
                    <!-- Tombol Lihat Detail -->
<button
    onclick="openModal({{ $order->id }})"
    class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm mt-2">
    Lihat Detail
</button>

                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-3 text-center">Tidak ada pesanan ditemukan.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $orders->appends(request()->query())->links() }}
    </div>
</section>

<!-- Modal -->
<div id="verifyModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-6 rounded-lg w-full max-w-sm shadow-lg">
        <h2 class="text-lg font-semibold mb-4">Verifikasi Nomor HP</h2>
        <form id="verifyForm">
            @csrf
            <input type="hidden" id="orderId" name="order_id">
            <input type="text" name="no_hp" id="no_hp" placeholder="Masukkan No HP"
                   class="w-full border border-gray-300 rounded px-3 py-2 mb-4" required>
            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeModal()" class="text-gray-600 hover:underline">Batal</button>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Lihat</button>
            </div>
        </form>
        <div id="errorMsg" class="text-red-500 text-sm mt-2 hidden"></div>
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
    function openModal(orderId) {
        document.getElementById('orderId').value = orderId;
        document.getElementById('verifyModal').classList.remove('hidden');
        document.getElementById('errorMsg').classList.add('hidden');
        document.getElementById('no_hp').value = '';
    }

    function closeModal() {
        document.getElementById('verifyModal').classList.add('hidden');
    }

    document.getElementById('verifyForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const orderId = document.getElementById('orderId').value;
        const noHp = document.getElementById('no_hp').value;
        const errorMsg = document.getElementById('errorMsg');

        fetch(`/verify-order/${orderId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ no_hp: noHp })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = `/order-detail/${orderId}?access_key=${data.token}`;
            } else {
                errorMsg.innerText = data.message;
                errorMsg.classList.remove('hidden');
            }
        })
        .catch(() => {
            errorMsg.innerText = "Terjadi kesalahan.";
            errorMsg.classList.remove('hidden');
        });
    });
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

        document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');
    const orderCards = Array.from(document.querySelectorAll('.order-card'));
    const resultCount = document.getElementById('resultCount');
    const sortDate = document.getElementById('sortDate');
    const sortStatus = document.getElementById('sortStatus');
    const orderList = document.getElementById('orderList');

    let currentSort = 'date-desc';
    let currentStatusFilter = 'all';

    function clearHighlights(card) {
        const highlights = card.querySelectorAll('.highlight');
        highlights.forEach(span => {
            const parent = span.parentNode;
            parent.replaceChild(document.createTextNode(span.textContent), span);
            parent.normalize(); // merge adjacent text nodes
        });
    }

    function highlightText(card, term) {
        const elementsToHighlight = [
            card.querySelector('h3'),
            card.querySelector('p.text-sm'),
            card.querySelector('p.text-gray-700:nth-child(1)'),
            card.querySelector('p.text-gray-700:nth-child(2)')
        ];

        elementsToHighlight.forEach(el => {
            if (el && term !== '') {
                const regex = new RegExp(`(${term})`, 'gi');
                el.innerHTML = el.textContent.replace(regex, '<span class="highlight">$1</span>');
            }
        });
    }

    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase();
        let visibleCount = 0;

        orderCards.forEach(card => {
            clearHighlights(card); // clear old highlights

            const cardText = card.textContent.toLowerCase();
            const status = card.dataset.status;

            const matchesSearch = searchTerm === '' || cardText.includes(searchTerm);
            const matchesStatus = currentStatusFilter === 'all' || status === currentStatusFilter;

            if (matchesSearch && matchesStatus) {
                card.style.display = 'block';
                highlightText(card, searchTerm);
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        resultCount.textContent = `${visibleCount} hasil ditemukan`;
    }

    function sortCards() {
        const visibleCards = orderCards.filter(card => card.style.display !== 'none');

        visibleCards.sort((a, b) => {
            const dateA = new Date(a.dataset.date);
            const dateB = new Date(b.dataset.date);
            return currentSort === 'date-desc' ? dateB - dateA : dateA - dateB;
        });

        visibleCards.forEach(card => orderList.appendChild(card));
    }

    searchInput.addEventListener('input', () => {
        performSearch();
        sortCards();
    });

    searchButton.addEventListener('click', () => {
        performSearch();
        sortCards();
    });

    sortDate.addEventListener('click', function() {
        currentSort = currentSort === 'date-desc' ? 'date-asc' : 'date-desc';
        sortDate.innerHTML = currentSort === 'date-desc'
            ? '<i class="fas fa-calendar-alt mr-1"></i> Terbaru'
            : '<i class="fas fa-calendar-alt mr-1"></i> Terlama';
        sortCards();
    });

    sortStatus.addEventListener('click', function() {
        const statuses = ['all', 'completed', 'processing', 'cancelled'];
        const currentIndex = statuses.indexOf(currentStatusFilter);
        currentStatusFilter = statuses[(currentIndex + 1) % statuses.length];

        let statusText = '';
        switch (currentStatusFilter) {
            case 'all': statusText = 'Semua Status'; break;
            case 'completed': statusText = 'Selesai'; break;
            case 'processing': statusText = 'Diproses'; break;
            case 'cancelled': statusText = 'Dibatalkan'; break;
        }

        sortStatus.innerHTML = `<i class="fas fa-filter mr-1"></i> ${statusText}`;
        performSearch();
        sortCards();
    });

    // Initial load
    performSearch();
    sortCards();
});
    </script>

</body>
</html>