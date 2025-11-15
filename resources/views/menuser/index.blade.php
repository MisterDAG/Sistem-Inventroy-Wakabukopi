<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SKD Coffee - Artisan Coffee & Café</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .menu-item {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
        }
        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent 60%, rgba(0,0,0,0.7));
            opacity: 0;
            transition: opacity 0.3s ease;
             pointer-events: none;
        }
        .menu-item:hover::before {
            opacity: 1;
        }
        .hero-text {
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
        }
        .mobile-menu {
            transition: all 0.3s ease;
            max-height: 0;
            overflow: hidden;
        }
        .mobile-menu.open {
            max-height: 500px;
        }
        .image-hover {
            transition: transform 0.5s ease, filter 0.3s ease;
        }
        .image-hover:hover {
            transform: scale(1.05);
            filter: brightness(1.05);
        }
        .gradient-overlay {
            background: linear-gradient(to bottom, rgba(58,38,27,0.8) 0%, rgba(58,38,27,0.6) 100%);
        }
        .scroll-smooth {
            scroll-behavior: smooth;
        }
        .btn-glow:hover {
            box-shadow: 0 0 15px rgba(234, 221, 215, 0.5);
        }
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-left: 8px;
            vertical-align: middle;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .toast {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            padding: 12px 24px;
            border-radius: 4px;
            color: white;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .toast.success {
            background-color: #4CAF50;
        }
        .toast.error {
            background-color: #F44336;
        }
    </style>
</head>
<body class="bg-coffee-600 font-poppins scroll-smooth">
    
    <!-- Header -->
    <header class="h-24 bg-primary text-white p-4 flex justify-between items-center sticky top-0 z-50 shadow-lg backdrop-blur-sm bg-opacity-90">
        <h1 class="text-3xl text-secondary font-bold font-playfair tracking-wider">SKD <span class="text-latte">COFFEE</span></h1>
        <nav class="flex text-secondary items-center space-x-4 md:space-x-6">
            <ul class="hidden md:flex space-x-6 text-lg">
                <li><a href="#" class="hover:text-latte transition duration-300 relative group">
                    Beranda
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-latte transition-all duration-300 group-hover:w-full"></span>
                </a></li>
                <li><a href="#" class="hover:text-latte transition duration-300 relative group">
                    About
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-latte transition-all duration-300 group-hover:w-full"></span>
                </a></li>
                <li><a href="#" class="text-latte font-semibold relative">
                    Menu
                    <span class="absolute bottom-0 left-0 w-full h-0.5 bg-latte"></span>
                </a></li>
                <li><a href="#" class="hover:text-latte transition duration-300 relative group">
                    Reservasi
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-latte transition-all duration-300 group-hover:w-full"></span>
                </a></li>
                <li><a href="#" class="hover:text-latte transition duration-300 relative group">
                    Contact
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-latte transition-all duration-300 group-hover:w-full"></span>
                </a></li>
            </ul>
            <button id="mobileMenuButton" class="md:hidden text-xl focus:outline-none hover:text-latte transition duration-300">
                <i class="fas fa-bars"></i>
            </button>
            <div class="w-8 h-8 md:w-10 md:h-10 rounded-full overflow-hidden border-2 border-latte ml-2 hover:border-coffee-200 transition duration-300 cursor-pointer">
                <img src="https://storage.googleapis.com/a1aa/image/8z1HZHcdS0zJxcsSq9A6GmCUNoOYdpq0GLxTV7MKKNU.jpg" 
                     alt="User profile picture" class="w-full h-full object-cover">
            </div>
        </nav>
    </header>
    
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="mobile-menu bg-espresso text-white md:hidden gradient-overlay">
        <ul class="text-secondary px-4 py-2 space-y-3">
            <li><a href="#" class="block py-2 hover:text-latte transition duration-300 pl-2 border-l-2 border-transparent hover:border-latte">Beranda</a></li>
            <li><a href="#" class="block py-2 hover:text-latte transition duration-300 pl-2 border-l-2 border-transparent hover:border-latte">About</a></li>
            <li><a href="#" class="block py-2 text-latte font-semibold pl-2 border-l-2 border-latte">Menu</a></li>
            <li><a href="#" class="block py-2 hover:text-latte transition duration-300 pl-2 border-l-2 border-transparent hover:border-latte">Reservasi</a></li>
            <li><a href="#" class="block py-2 hover:text-latte transition duration-300 pl-2 border-l-2 border-transparent hover:border-latte">Contact</a></li>
        </ul>
    </div>
    
    <main>
        <!-- Hero Section -->
        <section class="relative w-full h-64 md:h-96 lg:h-screen/2 overflow-hidden flex items-center justify-center">
            <div class="absolute inset-0 bg-black opacity-40"></div>
            <img id="randomImage" 
                 alt="Coffee shop interior" 
                 class="w-full h-full object-cover transition-opacity duration-1000">
            
            <div class="absolute text-center px-4 animate-fade-in">
                <h1 class="hero-text text-3xl md:text-4xl lg:text-6xl font-bold text-secondary font-playfair mb-4 tracking-wide">Our Artisan Menu</h1>
                <p class="hero-text text-secondary text-base md:text-lg lg:text-xl text-latte max-w-2xl mx-auto">Discover our carefully crafted selection of coffees, pastries, and meals made with locally sourced ingredients.</p>
                <a href="#menu" class="inline-block mt-6 md:mt-8 bg-coffee-900 hover:bg-coffee-800 text-secondary px-6 py-2 md:px-8 md:py-3 rounded-full font-semibold transition duration-300 shadow-lg btn-glow">
                    Explore Menu
                </a>
            </div>
        </section>

        <!-- Menu Section -->
        <div id="menu" class="w-full bg-coffee-900 px-4 py-8 md:py-12 animate-slide-up">
            <div class="flex flex-col lg:flex-row">
                <!-- Menu Categories - Hidden on mobile, shown on desktop -->
                <div class="hidden lg:block lg:w-1/4 xl:w-1/5 bg-coffee-800 rounded-lg p-6 shadow-lg mb-8 lg:mb-0 lg:mr-8 backdrop-blur-sm bg-opacity-80">
                    <h2 class="text-xl md:text-2xl font-bold text-white font-playfair mb-4 md:mb-6 border-b border-coffee-500 pb-2">Categories</h2>
                    <ul class="space-y-3 md:space-y-4">
                        <li>
                            <a href="?kategori=all" class="text-coffee-100 font-semibold flex items-center group">
                                <i class="fas fa-list mr-3 group-hover:text-white transition duration-300"></i>
                                Semua Menu
                                <i class="fas fa-chevron-right ml-auto text-xs opacity-0 group-hover:opacity-100 transition duration-300"></i>
                            </a>
                        </li>
                        @foreach($kategori as $category)
                        <li>
                            <a href="?kategori={{ $category->id }}" class="text-coffee-100 hover:text-latte transition duration-300 flex items-center group {{ $kategoriId == $category->id ? 'text-latte font-semibold' : '' }}">
                                <i class="fas {{ $category->icon ?? 'fa-utensils' }} mr-3 group-hover:text-white transition duration-300"></i>
                                {{ $category->nama }}
                                <i class="fas fa-chevron-right ml-auto text-xs opacity-0 group-hover:opacity-100 transition duration-300"></i>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    
                    <div class="mt-6 md:mt-8 pt-4 md:pt-6 border-t border-coffee-500">
                        <h3 class="text-base md:text-lg font-semibold text-white mb-2 md:mb-3">Filter By</h3>
                        <div class="space-y-1 md:space-y-2">
                            <label class="flex items-center text-coffee-100 hover:text-latte transition duration-300 cursor-pointer">
                                <input type="checkbox" class="mr-2 rounded text-coffee-600 focus:ring-latte">
                                Tersedia
                            </label>
                            <label class="flex items-center text-coffee-100 hover:text-latte transition duration-300 cursor-pointer">
                                <input type="checkbox" class="mr-2 rounded text-coffee-600 focus:ring-latte">
                                Paling Populer
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- Menu Items -->
                <div class="w-full lg:w-3/4 xl:w-4/5">
                    <!-- Menu Header with Search and All Items -->
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                        <h2 class="text-2xl md:text-3xl font-bold text-white font-playfair">Our Menu</h2>
                        
                        <div class="flex items-center gap-3 w-full md:w-auto">
                            <!-- All Items Button -->
                            <a href="?kategori=all" class="bg-coffee-700 hover:bg-coffee-600 text-white px-4 py-2 rounded-lg transition duration-300 whitespace-nowrap">
                                Semua Menu
                            </a>
                            
                            <!-- Search Bar -->
                            <form method="GET" action="" class="relative flex-grow md:w-64">
                                <input type="text" name="search" placeholder="Search menu..." 
                                       value="{{ $search ?? '' }}"
                                       class="w-full bg-coffee-700 text-white placeholder-coffee-300 rounded-lg px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-latte transition duration-300">
                                <i class="fas fa-search absolute left-3 top-3 text-coffee-300"></i>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Mobile Filter Button -->
                    <div class="lg:hidden mb-6">
                        <button id="filterButton" class="w-full bg-coffee-700 hover:bg-coffee-600 text-white px-4 py-3 rounded-lg flex justify-between items-center transition duration-300">
                            <span>Filter & Categories</span>
                            <i class="fas fa-chevron-down transition-transform duration-300"></i>
                        </button>
                        <div id="mobileFilterPanel" class="hidden bg-coffee-700 rounded-lg p-4 mt-2 backdrop-blur-sm bg-opacity-90">
                            <h3 class="text-lg font-semibold text-white mb-3">Categories</h3>
                            <ul class="space-y-2 mb-4">
                                <li><a href="?kategori=all" class="text-coffee-100 hover:text-latte flex items-center py-1 transition duration-300"><i class="fas fa-list mr-2 w-5 text-center"></i> Semua Menu</a></li>
                                @foreach($kategori as $category)
                                <li><a href="?kategori={{ $category->id }}" class="text-coffee-100 hover:text-latte flex items-center py-1 transition duration-300 {{ $kategoriId == $category->id ? 'text-latte font-semibold' : '' }}"><i class="fas {{ $category->icon ?? 'fa-utensils' }} mr-2 w-5 text-center"></i> {{ $category->nama }}</a></li>
                                @endforeach
                            </ul>
                            <h3 class="text-lg font-semibold text-white mb-3">Filter By</h3>
                            <div class="space-y-2">
                                <label class="flex items-center text-coffee-100 hover:text-latte transition duration-300 cursor-pointer py-1">
                                    <input type="checkbox" class="mr-2 rounded text-coffee-600 focus:ring-latte">
                                    Tersedia
                                </label>
                                <label class="flex items-center text-coffee-100 hover:text-latte transition duration-300 cursor-pointer py-1">
                                    <input type="checkbox" class="mr-2 rounded text-coffee-600 focus:ring-latte">
                                    Paling Populer
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    @if($menu->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 lg:gap-8">
                        @foreach($menu as $item)
                        <div class="bg-coffee-700 rounded-lg overflow-hidden shadow-lg menu-item backdrop-blur-sm bg-opacity-90">
                            <div class="relative h-40 sm:h-48 overflow-hidden">
                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                     alt="{{ $item->name }}"
                                     class="w-full h-full object-cover image-hover">
                                <span class="absolute top-3 right-3 bg-coffee-800 text-latte text-xs font-semibold px-2 py-1 rounded-full shadow-md">
                                    {{ $item->kategori->nama }}
                                </span>
                            </div>
                            <div class="p-4 sm:p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg sm:text-xl font-bold text-white font-playfair">{{ $item->name }}</h3>
                                    <span class="text-latte font-bold text-lg">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                </div>
                                <p class="text-sm sm:text-base text-coffee-100 mb-3 sm:mb-4">{{ $item->deskripsi }}</p>
                                <div class="flex justify-between items-center">
                                    <div class="text-sm text-coffee-200">
                                        Tersedia: {{ $item->tersedia }}
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button onclick="kurangiPesanan({{ $item->id }})" class="bg-coffee-600 text-white px-2 py-1 rounded-full hover:bg-coffee-500 transition">-</button>
                                        <span id="jumlah-{{ $item->id }}" class="text-white">0</span>
                                        <button 
    onclick="addToOrder({{ $item->id }}, '{{ $item->name }}', {{ $item->harga }}, {{ $item->tersedia }}, {{ $item->batasan_pemesanan ?? $item->tersedia }})"
    class="bg-coffee-500 text-white px-2 py-1 rounded-full hover:bg-coffee-400 transition">+</button>

                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="bg-coffee-700 rounded-lg p-8 text-center">
                        <p class="text-coffee-200 text-lg">Tidak ada menu yang ditemukan.</p>
                        <a href="?kategori=all" class="inline-block mt-4 bg-coffee-600 hover:bg-coffee-500 text-white px-4 py-2 rounded-lg transition duration-300">
                            Lihat Semua Menu
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Checkout Bar -->
        <div id="checkoutBar" class="fixed bottom-0 left-0 w-full bg-coffee-800 text-white px-4 py-3 flex justify-between items-center z-50 shadow-lg hidden">
            <div class="flex items-center space-x-4">
                <span class="font-semibold">Pesanan Anda:</span>
                <span id="checkoutItemCount" class="text-latte font-bold">0 item</span>
                <span>| Total: <span id="checkoutTotal" class="text-latte font-bold">Rp 0</span></span>
            </div>
            <div class="space-x-2">
                <button onclick="showOrderDetails()" class="bg-coffee-600 hover:bg-coffee-500 text-white font-semibold px-3 py-2 rounded-lg transition duration-300">
                    Lihat Pesanan
                </button>
                <button onclick="checkout()" class="bg-latte text-coffee-800 font-semibold px-4 py-2 rounded-lg hover:bg-coffee-100 transition duration-300">
                    Pesan Sekarang
                </button>
            </div>
        </div>

        <!-- Order Modal -->
        <div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
            <div class="bg-white text-coffee-800 rounded-lg p-6 w-11/12 max-w-md shadow-xl">
                <h2 class="text-xl font-bold mb-4">Detail Pesanan</h2>
                <ul id="orderList" class="space-y-2 text-sm mb-4 max-h-60 overflow-y-auto"></ul>
                <div class="flex justify-end space-x-2">
                    <button onclick="closeModal()" class="bg-coffee-600 text-white px-4 py-2 rounded hover:bg-coffee-700">Tutup</button>
                </div>
            </div>
        </div>

        <!-- Checkout Modal -->
        <div id="checkoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
            <div class="bg-white text-coffee-800 rounded-lg p-6 w-11/12 max-w-md shadow-xl">
                <h2 class="text-xl font-bold mb-4">Form Pemesanan</h2>
                <form method="POST" action="{{ route('pemesanan.store') }}" id="checkoutForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block mb-1">Nama Pemesan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pemesan" required class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1">No HP <span class="text-red-500">*</span></label>
                        <input type="text" name="no_hp" required class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1">Waktu Ambil <span class="text-red-500">*</span></label>
                        <input type="time" name="waktu_ambil" required class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1">Metode Pembayaran <span class="text-red-500">*</span></label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="metode_pembayaran" value="qris" class="mr-2" required>
                                QRIS
                            </label>
                            <div class="ml-6 hidden" id="qris-image">
    <img src="/path/to/qris-image.png" alt="QRIS Code" class="w-40 h-auto mt-2">
</div>
                            <label class="flex items-center">
                                <input type="radio" name="metode_pembayaran" value="transfer" class="mr-2">
                                Transfer
                            </label>
                            <div class="ml-6 hidden" id="transfer-options">
    <label class="block mt-2">Pilih Bank:</label>
    <select name="nama_bank" class="border rounded p-2 mt-1 w-full">
        <option value="">-- Pilih Rekening --</option>
        <option value="bca">BCA - 1234567890 (a.n. PT Contoh)</option>
        <option value="bni">BNI - 0987654321 (a.n. PT Contoh)</option>
        <option value="mandiri">Mandiri - 1122334455 (a.n. PT Contoh)</option>
    </select>
</div>
                        </div>
                    </div>
                    <div class="mb-4" id="buktiPembayaranContainer">
                        <label class="block mb-1">Upload Bukti Pembayaran <span class="text-red-500">*</span></label>
                        <input type="file" name="gambar" id="gambar" class="w-full" accept="image/*" required>
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Maks. 2MB)</p>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="closeCheckoutModal()" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Batal</button>
                        <button type="submit" id="submitButton" class="bg-coffee-600 text-white px-4 py-2 rounded hover:bg-coffee-700 flex items-center">
                            <span id="submitText">Kirim</span>
                            <span id="loadingSpinner" class="loading-spinner ml-2 hidden"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="bg-espresso text-white pt-12 md:pt-16 pb-6 md:pb-8">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 md:gap-8 mb-8 md:mb-12">
                    <div>
                        <h4 class="text-lg md:text-xl font-bold font-playfair mb-3 md:mb-4">SKD <span class="text-latte">Coffee</span></h4>
                        <p class="text-xs md:text-sm text-coffee-300 mb-3 md:mb-4">Artisan coffee and wholesome food in a welcoming space.</p>
                        <div class="flex space-x-3 md:space-x-4">
                            <a href="#" class="text-coffee-300 hover:text-latte text-lg md:text-xl transition duration-300 hover:scale-110">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="text-coffee-300 hover:text-latte text-lg md:text-xl transition duration-300 hover:scale-110">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="text-coffee-300 hover:text-latte text-lg md:text-xl transition duration-300 hover:scale-110">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-base md:text-lg font-semibold mb-3 md:mb-4">Hours</h4>
                        <ul class="space-y-1 md:space-y-2 text-xs md:text-sm text-coffee-300">
                            <li class="flex items-center">
                                <i class="far fa-clock mr-2 w-4 text-center"></i>
                                Monday - Friday: 7am - 7pm
                            </li>
                            <li class="flex items-center">
                                <i class="far fa-clock mr-2 w-4 text-center"></i>
                                Saturday: 8am - 8pm
                            </li>
                            <li class="flex items-center">
                                <i class="far fa-clock mr-2 w-4 text-center"></i>
                                Sunday: 8am - 6pm
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-base md:text-lg font-semibold mb-3 md:mb-4">Location</h4>
                        <address class="not-italic text-xs md:text-sm text-coffee-300">
                            <div class="flex items-start mb-2">
                                <i class="fas fa-map-marker-alt mr-2 mt-1 w-4 text-center"></i>
                                <span>123 Coffee Bean Street<br>Jakarta, Indonesia</span>
                            </div>
                            <a href="tel:+62123456789" class="hover:text-latte transition duration-300 flex items-center">
                                <i class="fas fa-phone-alt mr-2 w-4 text-center"></i>
                                +62 123 456 789
                            </a>
                        </address>
                    </div>
                    <div>
                        <h4 class="text-base md:text-lg font-semibold mb-3 md:mb-4">Quick Links</h4>
                        <ul class="space-y-1 md:space-y-2 text-xs md:text-sm">
                            <li><a href="#" class="text-coffee-300 hover:text-latte transition duration-300 flex items-center">
                                <i class="fas fa-chevron-right mr-2 text-xs w-4 text-center"></i>
                                About Us
                            </a></li>
                            <li><a href="#" class="text-coffee-300 hover:text-latte transition duration-300 flex items-center">
                                <i class="fas fa-chevron-right mr-2 text-xs w-4 text-center"></i>
                                Menu
                            </a></li>
                            <li><a href="#" class="text-coffee-300 hover:text-latte transition duration-300 flex items-center">
                                <i class="fas fa-chevron-right mr-2 text-xs w-4 text-center"></i>
                                Reservations
                            </a></li>
                            <li><a href="#" class="text-coffee-300 hover:text-latte transition duration-300 flex items-center">
                                <i class="fas fa-chevron-right mr-2 text-xs w-4 text-center"></i>
                                Contact
                            </a></li>
                            <li><a href="#" class="text-coffee-300 hover:text-latte transition duration-300 flex items-center">
                                <i class="fas fa-chevron-right mr-2 text-xs w-4 text-center"></i>
                                Careers
                            </a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-coffee-800 pt-6 md:pt-8 text-center text-xs md:text-sm text-coffee-400">
                    <p>&copy; 2025 SKD Coffee. All rights reserved. | <a href="#" class="hover:text-latte transition duration-300">Privacy Policy</a> | <a href="#" class="hover:text-latte transition duration-300">Terms of Service</a></p>
                </div>
            </div>
        </footer>
    </main>

<script>
  // === MENU & SLIDER ===
  const mobileMenuButton = document.getElementById('mobileMenuButton');
  const mobileMenu = document.getElementById('mobileMenu');
  if (mobileMenuButton && mobileMenu) {
    mobileMenuButton.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
    });
  }

  const filterButton = document.getElementById('filterButton');
  const filterPanel = document.getElementById('mobileFilterPanel');
  if (filterButton && filterPanel) {
    const filterIcon = filterButton.querySelector('i');
    filterButton.addEventListener('click', () => {
      filterPanel.classList.toggle('hidden');
      filterIcon.classList.toggle('rotate-180');
    });
  }

  const images = [
    "https://images.unsplash.com/photo-1498804103079-a6351b050096?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
    "https://images.unsplash.com/photo-1463797221720-6b07e6426c24?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
    "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80",
    "https://images.unsplash.com/photo-1445116572660-236099ec97a0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
  ];
  const heroImage = document.getElementById('randomImage');
  if (heroImage) {
    heroImage.src = images[Math.floor(Math.random() * images.length)];
    let currentIndex = 0;
    setInterval(() => {
      currentIndex = (currentIndex + 1) % images.length;
      heroImage.style.opacity = 0;
      setTimeout(() => {
        heroImage.src = images[currentIndex];
        heroImage.style.opacity = 1;
      }, 500);
    }, 5000);
  }

  // === SCROLL SMOOTH ===
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' });
    });
  });

  // === ORDERING ===
  let order = [];

  function addToOrder(id, name, price, tersedia, batasan) {
    const existingItem = order.find(item => item.id === id);
    if (existingItem) {
      if (existingItem.jumlah >= tersedia) return showToast('Jumlah melebihi stok.', 'error');
      if (existingItem.jumlah >= batasan) return showToast(`Maksimal ${batasan} item.`, 'error');

      existingItem.jumlah++;
      existingItem.subtotal = existingItem.jumlah * price;
    } else {
      order.push({ id, name, price, jumlah: 1, subtotal: price, tersedia, batasan });
    }
    updateCheckout();
    updateItemJumlahUI(id);
    showToast(`${name} ditambahkan ke pesanan`);
  }

  function kurangiPesanan(id) {
    const itemIndex = order.findIndex(i => i.id === id);
    if (itemIndex !== -1) {
        order[itemIndex].jumlah--;
        order[itemIndex].subtotal = order[itemIndex].jumlah * order[itemIndex].price;
        
        if (order[itemIndex].jumlah === 0) {
            order.splice(itemIndex, 1); // Hapus item jika jumlah 0
        }
        
        updateCheckout();
        updateItemJumlahUI(id);
    }
}

  function updateItemJumlahUI(id) {
    const jumlahSpan = document.getElementById('jumlah-' + id);
    if (jumlahSpan) {
      const item = order.find(i => i.id === id);
      jumlahSpan.textContent = item ? item.jumlah : 0;
    }
  }

  function updateCheckout() {
    const totalItems = order.reduce((sum, i) => sum + i.jumlah, 0);
    const totalPrice = order.reduce((sum, i) => sum + i.subtotal, 0);

    const checkoutItemCount = document.getElementById('checkoutItemCount');
    const checkoutTotal = document.getElementById('checkoutTotal');
    const checkoutBar = document.getElementById('checkoutBar');

    if (checkoutItemCount) checkoutItemCount.textContent = `${totalItems} item`;
    if (checkoutTotal) checkoutTotal.textContent = `Rp ${totalPrice.toLocaleString('id-ID')}`;
    if (checkoutBar) checkoutBar.classList.toggle('hidden', totalItems === 0);
  }

  function showOrderDetails() {
    const list = document.getElementById('orderList');
    list.innerHTML = '';
    if (order.length === 0) {
      list.innerHTML = '<li class="text-gray-500">Belum ada pesanan.</li>';
    } else {
      order.forEach((item, i) => {
        const li = document.createElement('li');
        li.className = 'flex justify-between items-center border-b pb-2';
        li.innerHTML = `
          <div><strong>${i + 1}. ${item.name}</strong>
            <div class="text-xs text-gray-500">Rp ${item.price.toLocaleString('id-ID')} x ${item.jumlah}</div>
          </div>
          <div class="font-semibold">Rp ${item.subtotal.toLocaleString('id-ID')}</div>`;
        list.appendChild(li);
      });

      const total = order.reduce((sum, i) => sum + i.subtotal, 0);
      const totalLi = document.createElement('li');
      totalLi.className = 'flex justify-between pt-2 font-bold border-t';
      totalLi.innerHTML = `<div>Total:</div><div>Rp ${total.toLocaleString('id-ID')}</div>`;
      list.appendChild(totalLi);
    }

    document.getElementById('orderModal')?.classList.replace('hidden', 'flex');
  }

  function closeModal() {
    document.getElementById('orderModal')?.classList.replace('flex', 'hidden');
  }

  function checkout() {
    if (order.length === 0) return showToast("Pesanan kosong.", 'error');
    document.getElementById('checkoutModal')?.classList.replace('hidden', 'flex');
  }

  function closeCheckoutModal() {
    document.getElementById('checkoutModal')?.classList.replace('flex', 'hidden');
  }

  // === METODE PEMBAYARAN DINAMIS ===
  const metodeInputs = document.querySelectorAll('input[name="metode_pembayaran"]');
  metodeInputs.forEach(input => {
    input.addEventListener('change', () => {
      const qris = document.getElementById('qris-image');
      const transfer = document.getElementById('transfer-options');
      const bankSelect = transfer.querySelector('select[name="nama_bank"]');

      const isQris = input.value === 'qris';

      qris?.classList.toggle('hidden', !isQris);
      transfer?.classList.toggle('hidden', isQris);

      if (bankSelect) {
        if (isQris) {
          bankSelect.removeAttribute('required');
        } else {
          bankSelect.setAttribute('required', 'required');
        }
      }
    });
  });

  // === FORM CHECKOUT ===
  const checkoutForm = document.getElementById('checkoutForm');
  if (checkoutForm) {
    checkoutForm.addEventListener('submit', function (e) {
      e.preventDefault();

      const nama = this.querySelector('input[name="nama_pemesan"]').value.trim();
      const noHp = this.querySelector('input[name="no_hp"]').value.trim();
      const waktuAmbil = this.querySelector('input[name="waktu_ambil"]').value.trim();
      const metode = this.querySelector('input[name="metode_pembayaran"]:checked')?.value;
      const gambar = this.querySelector('input[name="gambar"]').files[0];
      const bank = this.querySelector('select[name="nama_bank"]')?.value;

      if (!nama || !noHp || !waktuAmbil || !metode) {
        return showToast('Harap isi semua field wajib.', 'error');
      }

      if (metode === 'transfer' && !bank) {
        return showToast('Pilih nama bank untuk transfer.', 'error');
      }

      if (gambar) {
        const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
        if (!validTypes.includes(gambar.type)) {
          return showToast('Format gambar harus PNG atau JPEG.', 'error');
        }
        if (gambar.size > 2 * 1024 * 1024) {
          return showToast('Ukuran gambar melebihi 2MB.', 'error');
        }
      }

      const btn = document.getElementById('submitButton');
      const text = document.getElementById('submitText');
      const spinner = document.getElementById('loadingSpinner');

      btn.disabled = true;
      text.textContent = 'Memproses...';
      spinner.classList.remove('hidden');

      const formData = new FormData(this);
      if (metode === 'transfer') formData.append('nama_bank', bank);
      order.forEach((item, index) => {
        formData.append(`menu[${index}][id]`, item.id);
        formData.append(`menu[${index}][jumlah]`, item.jumlah);
      });

      fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json'
        }
      })
        .then(res => res.ok ? res.json() : Promise.reject('Gagal'))
        .then(data => {
          if (data.success) {
            showToast('Pesanan berhasil dibuat!', 'success');
            order = [];
            updateCheckout();
            closeCheckoutModal();
            closeModal();
            window.location.href = data.redirect || "{{ route('menuser.index') }}?success=true";
          } else {
            showToast(data.message || 'Gagal memproses', 'error');
          }
        })
        .catch(() => showToast('Terjadi kesalahan saat mengirim data', 'error'))
        .finally(() => {
          btn.disabled = false;
          text.textContent = 'Kirim';
          spinner.classList.add('hidden');
        });
    });
  }

  // === TOAST ===
  function showToast(message, type = 'success') {
    const existing = document.querySelector('.toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => toast.style.opacity = '1', 10);
    setTimeout(() => {
      toast.style.opacity = '0';
      setTimeout(() => toast.remove(), 300);
    }, 3000);
  }

  if (window.location.search.includes('success=true')) {
    showToast('Pesanan berhasil dibuat!', 'success');
    window.history.replaceState({}, document.title, window.location.pathname);
  }
</script>


    <script>
        // Configure Tailwind colors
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
                            DEFAULT: '#6F4E37',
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
</body>
</html>