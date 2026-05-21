<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>ShopNow | Future of Shopping</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800;14..32,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #050505;
            color: white;
            overflow-x: hidden;
            transition: background 0.3s ease, color 0.2s ease;
        }

        
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at top left, rgba(255,255,255,0.08), transparent 30%),
                        radial-gradient(circle at bottom right, rgba(255,255,255,0.06), transparent 30%);
            z-index: -2;
            pointer-events: none;
        }
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            backdrop-filter: blur(120px);
            z-index: -1;
            pointer-events: none;
        }

        nav {
            background: rgba(10,10,10,0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }

        .btn-glow {
            background: white;
            color: black;
            font-weight: 800;
            border-radius: 999px;
            box-shadow: 0 10px 35px rgba(255,255,255,0.12);
            transition: all 0.35s ease;
        }
        .btn-glow:hover {
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 15px 45px rgba(255,255,255,0.22);
        }

        .product-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            backdrop-filter: blur(18px);
            border-radius: 32px;
            transition: 0.45s ease;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-12px);
            border-color: rgba(255,255,255,0.2);
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
        }
        .product-card:hover img {
            transform: scale(1.08);
        }
        .product-card img {
            transition: 0.8s ease;
        }

        .likeBtn {
            border: 1px solid rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.03);
            color: white;
            transition: 0.3s ease;
            cursor: pointer;
        }
        .likeBtn:hover {
            background: white;
            color: black;
        }
        .like-btn-active {
            background: white;
            color: black;
            border-color: white;
        }

        .cart-badge {
            background: white;
            color: black;
            font-weight: 800;
            border-radius: 999px;
            padding: 10px 22px;
            transition: 0.35s ease;
            cursor: pointer;
        }
        .cart-badge:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(255,255,255,0.25);
        }
        
        #cartCount {
            background: black;
            color: white;
            transition: background 0.2s, color 0.2s;
        }

        
        .perspective-container {
            perspective: 1400px;
        }
        .cube {
            width: 320px;
            height: 320px;
            position: relative;
            transform-style: preserve-3d;
            animation: rotateCube 18s infinite linear;
        }
        .cube-face {
            position: absolute;
            width: 320px;
            height: 320px;
            overflow: hidden;
            border-radius: 30px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(18px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
        }
        .cube-face img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.9);
        }
        .front  { transform: rotateY(0deg) translateZ(160px); }
        .back   { transform: rotateY(180deg) translateZ(160px); }
        .right  { transform: rotateY(90deg) translateZ(160px); }
        .left   { transform: rotateY(-90deg) translateZ(160px); }
        .top    { transform: rotateX(90deg) translateZ(160px); }
        .bottom { transform: rotateX(-90deg) translateZ(160px); }

        @keyframes rotateCube {
            0% { transform: rotateX(-15deg) rotateY(0deg); }
            100% { transform: rotateX(-15deg) rotateY(360deg); }
        }

        @media (max-width: 768px) {
            .cube { width: 240px; height: 240px; }
            .cube-face { width: 240px; height: 240px; }
            .front  { transform: rotateY(0deg) translateZ(120px); }
            .back   { transform: rotateY(180deg) translateZ(120px); }
            .right  { transform: rotateY(90deg) translateZ(120px); }
            .left   { transform: rotateY(-90deg) translateZ(120px); }
            .top    { transform: rotateX(90deg) translateZ(120px); }
            .bottom { transform: rotateX(-90deg) translateZ(120px); }
        }

        
        .toast-message {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: rgba(20,20,20,0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 14px 24px;
            border-radius: 60px;
            font-weight: 600;
            z-index: 10000;
            transform: translateX(120%);
            transition: transform 0.3s ease;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            font-size: 0.95rem;
        }
        .toast-message.toast-show {
            transform: translateX(0%);
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #050505; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 20px; }

        #cartItems::-webkit-scrollbar { width: 4px; }
        #cartSidebar { transition: right 0.45s cubic-bezier(0.2, 0.9, 0.4, 1.1); }

        
        #paymentModal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(0,0,0,0.75);
            backdrop-filter: blur(14px);
            align-items: center;
            justify-content: center;
            animation: fadeInOverlay 0.3s ease;
        }
        #paymentModal.open {
            display: flex;
        }
        @keyframes fadeInOverlay {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        .payment-card {
            background: linear-gradient(145deg, rgba(18,18,28,0.97), rgba(10,10,20,0.99));
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 32px;
            width: 100%;
            max-width: 520px;
            margin: 16px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.7), 0 0 0 1px rgba(255,255,255,0.04);
            animation: slideUp 0.4s cubic-bezier(0.22,1,0.36,1);
            overflow: hidden;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .payment-header {
            background: linear-gradient(135deg, #1a0533, #0d1a3a);
            padding: 28px 28px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .payment-body {
            padding: 24px 28px;
        }
        .payment-footer {
            padding: 0 28px 28px;
        }
        .order-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 0.9rem;
        }
        .order-item-row:last-child { border-bottom: none; }
        .pay-btn {
            width: 100%;
            background: linear-gradient(135deg, #7c3aed, #6d28d9, #4f46e5);
            color: white;
            border: none;
            border-radius: 18px;
            padding: 16px;
            font-size: 1.05rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(124,58,237,0.4);
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        .pay-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .pay-btn:hover::after { opacity: 1; }
        .pay-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 35px rgba(124,58,237,0.55);
        }
        .pay-btn:active { transform: translateY(0); }
        .pay-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        .close-modal-btn {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            color: white;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .close-modal-btn:hover { background: rgba(255,255,255,0.18); }
        .secure-badges {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin-top: 16px;
            flex-wrap: wrap;
        }
        .secure-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.4);
        }
        .payment-methods {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .pm-chip {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 8px 14px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.7);
            font-weight: 600;
            transition: all 0.2s;
        }
        .pm-chip:hover {
            background: rgba(255,255,255,0.12);
            color: white;
        }
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            vertical-align: middle;
            margin-right: 8px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes popIn {
            0%   { transform: scale(0) rotate(-20deg); opacity:0; }
            70%  { transform: scale(1.15) rotate(5deg); opacity:1; }
            100% { transform: scale(1) rotate(0); opacity:1; }
        }

        
        .light-mode #paymentModal { background: rgba(0,0,0,0.6); }
        .light-mode .payment-card { background: linear-gradient(145deg, #ffffff, #f3f4f6); border: 1px solid rgba(0,0,0,0.1); }
        .light-mode .payment-header { background: linear-gradient(135deg, #1a0533, #0d1a3a); }
        .light-mode .payment-body .order-item-row { color: #111; border-color: rgba(0,0,0,0.08); }
        .light-mode .payment-body { color: #111; }
        .light-mode .pm-chip { background: rgba(0,0,0,0.06); border-color: rgba(0,0,0,0.1); color: #333; }
        .light-mode .secure-badge { color: rgba(0,0,0,0.45); }

        
        .filter-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.12);
            color: rgba(255,255,255,0.65);
            border-radius: 999px;
            padding: 8px 18px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            white-space: nowrap;
        }
        .filter-btn:hover {
            background: rgba(255,255,255,0.12);
            color: white;
            transform: translateY(-1px);
        }
        .active-filter {
            background: linear-gradient(135deg,#7c3aed,#4f46e5) !important;
            color: white !important;
            border-color: transparent !important;
            box-shadow: 0 4px 15px rgba(124,58,237,0.4);
        }
        .light-mode .filter-btn { background: rgba(0,0,0,0.06); border-color: rgba(0,0,0,0.12); color: #333; }
        .light-mode .active-filter { background: linear-gradient(135deg,#7c3aed,#4f46e5) !important; color: white !important; }

        
        .products-marquee-wrapper {
            position: relative;
            overflow: hidden;
            padding: 16px 0 28px;
        }
        
        .products-marquee-wrapper::before,
        .products-marquee-wrapper::after {
            content: '';
            position: absolute;
            top: 0; bottom: 0;
            width: 120px;
            z-index: 2;
            pointer-events: none;
        }
        .products-marquee-wrapper::before {
            left: 0;
            background: linear-gradient(to right, #050505 0%, transparent 100%);
        }
        .products-marquee-wrapper::after {
            right: 0;
            background: linear-gradient(to left, #050505 0%, transparent 100%);
        }
        .products-marquee-track {
            display: flex;
            gap: 24px;
            width: max-content;
            animation: marqueeScroll 45s linear infinite;
        }
        .products-marquee-track:hover {
            animation-play-state: paused;
        }
        @keyframes marqueeScroll {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .scroll-card {
            width: 280px;
            flex-shrink: 0;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 28px;
            overflow: hidden;
            transition: 0.4s ease;
            cursor: pointer;
        }
        .scroll-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(255,255,255,0.22);
            box-shadow: 0 25px 55px rgba(0,0,0,0.55);
        }
        .scroll-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: 0.7s ease;
        }
        .scroll-card:hover img { transform: scale(1.08); }
        .scroll-card-body { padding: 16px 18px 18px; }
        .scroll-card-body h3 {
            font-size: 0.95rem;
            font-weight: 800;
            margin: 0 0 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .scroll-card-body .price {
            font-size: 1.05rem;
            font-weight: 900;
            color: #4ade80;
            margin-bottom: 10px;
        }
        .scroll-card-body .desc {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.45);
            margin-bottom: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .scroll-add-btn {
            width: 100%;
            background: white;
            color: black;
            border: none;
            border-radius: 14px;
            padding: 10px;
            font-weight: 800;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .scroll-add-btn:hover {
            background: #7c3aed;
            color: white;
            transform: scale(1.04);
        }
        
        .light-mode .products-marquee-wrapper::before { background: linear-gradient(to right, #f5f5f5, transparent); }
        .light-mode .products-marquee-wrapper::after  { background: linear-gradient(to left,  #f5f5f5, transparent); }
        .light-mode .scroll-card { background: rgba(255,255,255,0.9); border-color: rgba(0,0,0,0.1); }
        .light-mode .scroll-card-body h3 { color: #111; }
        .light-mode .scroll-card-body .desc { color: rgba(0,0,0,0.5); }
        
        .category-card {
            transition: 0.5s ease;
            border-radius: 30px;
            overflow: hidden;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            cursor: pointer;
        }
        .category-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.45);
        }

        
        .light-mode {
            background: #f5f5f5;
            color: black;
        }

        .light-mode nav {
            background: rgba(255,255,255,0.9);
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        
        .light-mode .bg-clip-text {
            -webkit-text-fill-color: black !important;
            background: none !important;
            color: black !important;
        }

        
        .light-mode h1, .light-mode h2, .light-mode h3, .light-mode h4,
        .light-mode p, .light-mode span, .light-mode a, .light-mode li,
        .light-mode .text-gray-400, .light-mode .text-gray-500 {
            color: #111 !important;
        }

        
        .light-mode .btn-glow,
        .light-mode .addCartBtn,
        .light-mode #checkoutBtn,
        .light-mode #connectBtn {
            background: black !important;
            color: white !important;
            border: none !important;
        }

        
        .light-mode .cart-badge {
            background: black !important;
            color: white !important;
        }
        .light-mode .cart-badge i,
        .light-mode .cart-badge span {
            color: white !important;
        }
        .light-mode #cartCount {
            background: white !important;
            color: black !important;
        }

        
        .light-mode .border-gray-600 {
            border-color: #333 !important;
        }
        .light-mode button.border-gray-600 {
            color: #111 !important;
        }

        
        .light-mode footer p,
        .light-mode footer i,
        .light-mode footer h2 {
            color: #333 !important;
        }
        .light-mode footer {
            border-color: rgba(0,0,0,0.1);
        }

        
        .light-mode #themeToggle {
            background: black !important;
            color: white !important;
        }

        
        .light-mode .product-card,
        .light-mode .category-card,
        .light-mode #cartSidebar {
            background: rgba(255,255,255,0.9);
            border: 1px solid rgba(0,0,0,0.1);
        }
        .light-mode .product-card .bg-black\/60 {
            background: rgba(0,0,0,0.7) !important;
            color: white !important;
        }
        .light-mode .product-card .text-white {
            color: white !important;
        }
        .light-mode .product-card .text-green-400 {
            color: #0f5c2e !important;
        }

        
        .light-mode .likeBtn {
            border-color: #aaa;
            background: rgba(0,0,0,0.05);
        }
        .light-mode .likeBtn.like-btn-active {
            background: black !important;
            color: white !important;
        }

        
        .light-mode #cartItems .bg-white\/5 {
            background: rgba(0,0,0,0.05) !important;
        }
        .light-mode #cartSidebar .bg-black {
            background: #f0f0f0 !important;
        }
        .light-mode #cartSidebar button.bg-white {
            background: black !important;
            color: white !important;
        }
        .light-mode .toast-message {
            background: rgba(0,0,0,0.85);
            color: white;
        }
        .light-mode .toast-message i {
            color: white !important;
        }
    </style>
</head>
<body class="overflow-x-hidden">

    
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[600px] h-[600px] bg-purple-600/20 blur-[130px] rounded-full animate-pulse"></div>
        <div class="absolute bottom-[-5%] right-[-5%] w-[600px] h-[600px] bg-pink-500/20 blur-[140px] rounded-full animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute top-[40%] left-[30%] w-[300px] h-[300px] bg-indigo-500/10 blur-[100px] rounded-full"></div>
    </div>

    
    <button id="themeToggle" class="fixed bottom-6 left-6 z-[9999] bg-white text-black w-14 h-14 rounded-full text-2xl shadow-2xl hover:scale-110 transition-all duration-300">
        🌙
    </button>

    
    <nav class="sticky top-0 z-50 backdrop-blur-2xl bg-black/50 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#home" class="text-3xl md:text-4xl font-black tracking-tighter bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">ShopNow</a>
            <div class="hidden md:flex items-center gap-8 text-base font-semibold">
                <a href="#home" class="hover:text-purple-300 transition relative after:absolute after:bottom-[-6px] after:left-0 after:w-0 after:h-[2px] after:bg-purple-400 after:transition-all hover:after:w-full">Home</a>
                <a href="#products" class="hover:text-purple-300 transition relative after:absolute after:bottom-[-6px] after:left-0 after:w-0 after:h-[2px] after:bg-purple-400 after:transition-all hover:after:w-full">Products</a>
                <a href="#categories" class="hover:text-purple-300 transition relative after:absolute after:bottom-[-6px] after:left-0 after:w-0 after:h-[2px] after:bg-purple-400 after:transition-all hover:after:w-full">Categories</a>
                <a href="#contact" class="hover:text-purple-300 transition relative after:absolute after:bottom-[-6px] after:left-0 after:w-0 after:h-[2px] after:bg-purple-400 after:transition-all hover:after:w-full">Contact</a>
            </div>
            <div class="flex items-center gap-4">
                
                
                <form action="/search" method="GET" class="relative hidden lg:block group" id="searchForm">
                    <input type="text" name="q" id="searchInput" placeholder="Search products..." autocomplete="off"
                        class="bg-white/5 border border-white/10 rounded-full py-2 pl-10 pr-4 text-sm text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:bg-white/10 transition-all w-48 focus:w-72">
                    <button type="submit" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-purple-400 transition-colors">
                        <i class="fas fa-search"></i>
                    </button>
                    
                    <div id="searchSuggestions" class="absolute left-0 top-full mt-3 w-full min-w-[300px] max-h-[400px] overflow-y-auto bg-[#0a0a0a]/95 backdrop-blur-xl border border-white/10 rounded-2xl shadow-2xl hidden flex-col z-[100] p-2 style='scrollbar-width: thin;'"></div>
                </form>

                @auth
                    
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 backdrop-blur-sm mr-2">
                        <div class="w-7 h-7 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center text-xs font-bold shadow-inner">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="text-sm font-semibold truncate max-w-[100px]">{{ auth()->user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block mr-2">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-gray-400 hover:text-white transition-colors">
                            Logout
                        </button>
                    </form>
                @else
                    
                    <div class="hidden sm:flex items-center gap-4 mr-2">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-300 hover:text-white transition-colors">Log in</a>
                        <a href="{{ route('register') }}" class="text-sm font-bold bg-white/10 hover:bg-white/20 border border-white/20 px-4 py-2 rounded-full transition-all">Sign up</a>
                    </div>
                @endauth

                
                <button id="cartIconBtn" class="cart-badge flex items-center gap-2 shadow-lg">
                    <i class="fas fa-shopping-bag text-lg"></i> 
                    <span class="hidden sm:inline">Cart</span>
                    <span id="cartCount" class="bg-black text-white text-xs rounded-full px-2 py-0.5 ml-1">0</span>
                </button>
            </div>
        </div>
    </nav>

    
    <section id="home" class="min-h-screen flex items-center pt-16 md:pt-0">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <p class="uppercase tracking-[8px] text-gray-400 mb-4 text-sm font-semibold">Premium Ecommerce Experience</p>
                <h1 class="text-6xl lg:text-8xl font-black leading-[1.1] mb-6 bg-gradient-to-r from-white via-gray-100 to-gray-300 bg-clip-text text-transparent">FUTURE OF <br>SHOPPING</h1>
                <p class="text-gray-400 text-lg leading-relaxed mb-10 max-w-xl">Discover luxury fashion, sneakers, gadgets and premium accessories. Elevate your lifestyle.</p>
                <div class="flex gap-5 flex-wrap">
                    <a href="#products"><button class="bg-white text-black px-8 py-4 rounded-full font-extrabold btn-glow shadow-2xl">Shop Now <i class="fas fa-arrow-right ml-2"></i></button></a>
                    <a href="#categories"><button class="border border-gray-600 px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-black transition-all duration-300 backdrop-blur-sm">Explore</button></a>
                </div>
            </div>
            
            <div class="hidden lg:flex justify-center items-center perspective-container">
                <div class="cube" id="rotatingCube">
                    <div class="cube-face front"><img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1200" alt="Nike"></div>
                    <div class="cube-face back"><img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=1200" alt="Hoodie"></div>
                    <div class="cube-face right"><img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1200" alt="Watch"></div>
                    <div class="cube-face left"><img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=1200" alt="Headphones"></div>
                    <div class="cube-face top"><img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=1200" alt="iPhone"></div>
                    <div class="cube-face bottom"><img src="https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?q=80&w=1200" alt="MacBook"></div>
                </div>
            </div>
        </div>
    </section>

    
    <section id="categories" class="py-24">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-5xl font-black mb-6 text-center tracking-tight">
                Shop by
                <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                    Category
                </span>
            </h2>
            <p class="text-center text-gray-400 mb-16 max-w-2xl mx-auto">
                Shop by curated collections — handpicked just for you.
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                <div class="category-card group" data-category="sneakers">
                    <div class="overflow-hidden h-52">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-bold">👟 Sneakers</h3>
                        <p class="text-gray-400 text-xs mt-1">6 Styles</p>
                    </div>
                </div>
                <div class="category-card group" data-category="fashion">
                    <div class="overflow-hidden h-52">
                        <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-bold">👕 Fashion</h3>
                        <p class="text-gray-400 text-xs mt-1">6 Outfits</p>
                    </div>
                </div>
                <div class="category-card group" data-category="electronics">
                    <div class="overflow-hidden h-52">
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-bold">🎧 Electronics</h3>
                        <p class="text-gray-400 text-xs mt-1">3 Gadgets</p>
                    </div>
                </div>
                <div class="category-card group" data-category="phones">
                    <div class="overflow-hidden h-52">
                        <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-bold">📱 Phones</h3>
                        <p class="text-gray-400 text-xs mt-1">3 Mobiles</p>
                    </div>
                </div>
                <div class="category-card group" data-category="watches">
                    <div class="overflow-hidden h-52">
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-bold">⌚ Watches</h3>
                        <p class="text-gray-400 text-xs mt-1">3 Watches</p>
                    </div>
                </div>
                <div class="category-card group" data-category="laptops">
                    <div class="overflow-hidden h-52">
                        <img src="https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-bold">💻 Laptops</h3>
                        <p class="text-gray-400 text-xs mt-1">3 Laptops</p>
                    </div>
                </div>
                <div class="category-card group" data-category="bags">
                    <div class="overflow-hidden h-52">
                        <img src="https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-bold">👜 Bags</h3>
                        <p class="text-gray-400 text-xs mt-1">3 Bags</p>
                    </div>
                </div>
                <div class="category-card group" data-category="accessories">
                    <div class="overflow-hidden h-52">
                        <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="text-xl font-bold">🕶️ Accessories</h3>
                        <p class="text-gray-400 text-xs mt-1">3 Items</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section id="products" class="py-24 bg-black/30 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center mb-8 flex-wrap gap-4">
                <h2 class="text-4xl md:text-5xl font-black tracking-tight">🔥 Trending <span class="text-purple-400">Products</span></h2>
                <button id="viewAllBtn" class="border border-gray-600 px-6 py-3 rounded-full font-medium hover:bg-white hover:text-black transition-all duration-300 backdrop-blur-sm"><i class="fas fa-eye mr-2"></i>View All</button>
            </div>
            
            <div class="flex flex-wrap gap-3 mb-10" id="filterBtns">
                <button onclick="setFilter('all')" class="filter-btn active-filter" data-f="all">🛍️ All</button>
                <button onclick="setFilter('sneakers')" class="filter-btn" data-f="sneakers">👟 Sneakers</button>
                <button onclick="setFilter('fashion')" class="filter-btn" data-f="fashion">👕 Fashion</button>
                <button onclick="setFilter('electronics')" class="filter-btn" data-f="electronics">🎧 Electronics</button>
                <button onclick="setFilter('phones')" class="filter-btn" data-f="phones">📱 Phones</button>
                <button onclick="setFilter('watches')" class="filter-btn" data-f="watches">⌚ Watches</button>
                <button onclick="setFilter('laptops')" class="filter-btn" data-f="laptops">💻 Laptops</button>
                <button onclick="setFilter('bags')" class="filter-btn" data-f="bags">👜 Bags</button>
                <button onclick="setFilter('accessories')" class="filter-btn" data-f="accessories">🕶️ Accessories</button>
            </div>
            
            <div class="products-marquee-wrapper">
                <div id="productTrack" class="products-marquee-track"></div>
            </div>
        </div>
    </section>

    
    <section id="contact" class="py-24 relative overflow-hidden">
        
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-full bg-gradient-to-b from-purple-900/20 to-transparent blur-3xl pointer-events-none"></div>

        <div class="max-w-6xl mx-auto px-6 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-5xl md:text-7xl font-black mb-6 tracking-tight">Let's <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#4f46e5] to-[#ec4899]">Connect</span></h2>
                <p class="text-gray-400 max-w-lg mx-auto text-lg font-medium italic">"Great things in business are never done by one person. They're done by a team of people."</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <!-- Aryan's Card -->
                <div class="group bg-white/5 backdrop-blur-2xl border border-white/10 rounded-[3rem] p-8 md:p-12 transition-all duration-500 hover:border-purple-500/50 hover:bg-white/10 hover:shadow-[0_20px_60px_rgba(124,58,237,0.2)] relative overflow-hidden">
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-purple-600/10 blur-3xl rounded-full group-hover:bg-purple-600/20 transition-all duration-500"></div>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-6 mb-8 text-center sm:text-left">
                        <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center text-4xl shadow-2xl shadow-purple-500/40 group-hover:rotate-6 group-hover:scale-110 transition-all duration-500">
                            <span class="font-black text-white">A</span>
                        </div>
                        <div>
                            <h3 class="text-4xl font-black text-white mb-1 uppercase tracking-tighter">Aryan</h3>
                            <p class="text-purple-400 font-bold text-xs uppercase tracking-[0.2em]">Co-Founder & Lead Developer</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <a href="tel:+916266619499" class="flex items-center gap-5 bg-black/40 hover:bg-purple-500/20 p-5 rounded-2xl border border-white/5 hover:border-purple-500/40 transition-all duration-300 group/link">
                            <div class="w-12 h-12 rounded-full bg-purple-500/20 flex items-center justify-center group-hover/link:bg-purple-500 transition-all duration-300">
                                <i class="fas fa-phone-alt text-purple-400 group-hover/link:text-white text-lg"></i>
                            </div>
                            <span class="text-xl font-black text-gray-100 tracking-tight">+91 62666 19499</span>
                        </a>
                        
                        <a href="mailto:aryanpatidar467952@gmail.com" class="flex items-center gap-5 bg-black/40 hover:bg-pink-500/20 p-5 rounded-2xl border border-white/5 hover:border-pink-500/40 transition-all duration-300 group/link">
                            <div class="w-12 h-12 rounded-full bg-pink-500/20 flex items-center justify-center group-hover/link:bg-pink-500 transition-all duration-300">
                                <i class="fas fa-envelope text-pink-400 group-hover/link:text-white text-lg"></i>
                            </div>
                            <span class="text-base font-bold text-gray-200 truncate max-w-[200px] lg:max-w-full">aryanpatidar467952@gmail.com</span>
                        </a>
                    </div>
                </div>

                <!-- Anshuman's Card -->
                <div class="group bg-white/5 backdrop-blur-2xl border border-white/10 rounded-[3rem] p-8 md:p-12 transition-all duration-500 hover:border-blue-500/50 hover:bg-white/10 hover:shadow-[0_20px_60px_rgba(59,130,246,0.2)] relative overflow-hidden">
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-blue-600/10 blur-3xl rounded-full group-hover:bg-blue-600/20 transition-all duration-500"></div>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-6 mb-8 text-center sm:text-left">
                        <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center text-4xl shadow-2xl shadow-blue-500/40 group-hover:-rotate-6 group-hover:scale-110 transition-all duration-500">
                            <span class="font-black text-white">A</span>
                        </div>
                        <div>
                            <h3 class="text-4xl font-black text-white mb-1 uppercase tracking-tighter">Anshuman</h3>
                            <p class="text-blue-400 font-bold text-xs uppercase tracking-[0.2em]">Co-Founder & Creative Designer</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <a href="tel:+916392685216" class="flex items-center gap-5 bg-black/40 hover:bg-blue-500/20 p-5 rounded-2xl border border-white/5 hover:border-blue-500/40 transition-all duration-300 group/link">
                            <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center group-hover/link:bg-blue-500 transition-all duration-300">
                                <i class="fas fa-phone-alt text-blue-400 group-hover/link:text-white text-lg"></i>
                            </div>
                            <span class="text-xl font-black text-gray-100 tracking-tight">+91 63926 85216</span>
                        </a>
                        
                        <a href="mailto:anshuman7570@gmail.com" class="flex items-center gap-5 bg-black/40 hover:bg-cyan-500/20 p-5 rounded-2xl border border-white/5 hover:border-cyan-500/40 transition-all duration-300 group/link">
                            <div class="w-12 h-12 rounded-full bg-cyan-500/20 flex items-center justify-center group-hover/link:bg-cyan-500 transition-all duration-300">
                                <i class="fas fa-envelope text-cyan-400 group-hover/link:text-white text-lg"></i>
                            </div>
                            <span class="text-base font-bold text-gray-200 truncate max-w-[200px] lg:max-w-full">anshuman7570@gmail.com</span>
                        </a>
                    </div>
                </div>

                <!-- Deepak's Card -->
                <div class="group bg-white/5 backdrop-blur-2xl border border-white/10 rounded-[3rem] p-8 md:p-12 transition-all duration-500 hover:border-emerald-500/50 hover:bg-white/10 hover:shadow-[0_20px_60px_rgba(16,185,129,0.2)] relative overflow-hidden">
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-emerald-600/10 blur-3xl rounded-full group-hover:bg-emerald-600/20 transition-all duration-500"></div>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-6 mb-8 text-center sm:text-left">
                        <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center text-4xl shadow-2xl shadow-emerald-500/40 group-hover:rotate-6 group-hover:scale-110 transition-all duration-500">
                            <span class="font-black text-white">D</span>
                        </div>
                        <div>
                            <h3 class="text-4xl font-black text-white mb-1 uppercase tracking-tighter">Deepak</h3>
                            <p class="text-emerald-400 font-bold text-xs uppercase tracking-[0.2em]">Co-Founder & Strategy</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <a href="tel:+917076613114" class="flex items-center gap-5 bg-black/40 hover:bg-emerald-500/20 p-5 rounded-2xl border border-white/5 hover:border-emerald-500/40 transition-all duration-300 group/link">
                            <div class="w-12 h-12 rounded-full bg-emerald-500/20 flex items-center justify-center group-hover/link:bg-emerald-500 transition-all duration-300">
                                <i class="fas fa-phone-alt text-emerald-400 group-hover/link:text-white text-lg"></i>
                            </div>
                            <span class="text-xl font-black text-gray-100 tracking-tight">+91 70766 13114</span>
                        </a>
                        
                        <a href="mailto:deepaksharma@gmail.com" class="flex items-center gap-5 bg-black/40 hover:bg-green-500/20 p-5 rounded-2xl border border-white/5 hover:border-green-500/40 transition-all duration-300 group/link">
                            <div class="w-12 h-12 rounded-full bg-green-500/20 flex items-center justify-center group-hover/link:bg-green-500 transition-all duration-300">
                                <i class="fas fa-envelope text-green-400 group-hover/link:text-white text-lg"></i>
                            </div>
                            <span class="text-base font-bold text-gray-200 truncate max-w-[200px] lg:max-w-full">deepaksharma@gmail.com</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <a href="https://wa.me/916266619499?text=Hi%20ShopNow!%20I%20have%20an%20inquiry." target="_blank" class="inline-flex items-center justify-center bg-gradient-to-r from-[#25D366] to-[#128C7E] text-white px-12 py-5 rounded-full font-black text-lg hover:scale-105 transition-all duration-300 shadow-[0_0_30px_rgba(37,211,102,0.4)]">
                    <i class="fab fa-whatsapp text-2xl mr-3"></i> Chat with Us on WhatsApp
                </a>
            </div>
        </div>
    </section>

    
    <footer class="border-t border-white/5 bg-black/60 backdrop-blur-3xl pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="md:col-span-2">
                    <h2 class="text-4xl font-black tracking-tighter mb-6 bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">ShopNow</h2>
                    <p class="text-gray-400 max-w-sm mb-8 text-lg font-medium">Redefining the digital shopping experience with premium products and seamless technology.</p>
                    <div class="flex gap-4">
                        <a href="https://www.linkedin.com/in/aryan-patidar-03239b295" target="_blank" class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center hover:bg-blue-600 transition-all duration-300 group shadow-lg shadow-blue-600/20"><i class="fab fa-linkedin-in text-xl text-gray-400 group-hover:text-white"></i></a>
                        <a href="https://github.com/Aryanpatidar1" target="_blank" class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center hover:bg-white transition-all duration-300 group shadow-lg shadow-white/10"><i class="fab fa-github text-xl text-gray-400 group-hover:text-black"></i></a>
                        <a href="#" class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center hover:bg-purple-600 transition-all duration-300 group shadow-lg shadow-purple-600/20"><i class="fab fa-instagram text-xl text-gray-400 group-hover:text-white"></i></a>
                        <a href="#" class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center hover:bg-blue-400 transition-all duration-300 group shadow-lg shadow-blue-400/20"><i class="fab fa-twitter text-xl text-gray-400 group-hover:text-white"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-black uppercase tracking-widest text-sm mb-6">Quick Links</h4>
                    <ul class="space-y-4 text-gray-400 font-bold">
                        <li><a href="#home" class="hover:text-purple-400 transition-colors">Home</a></li>
                        <li><a href="#products" class="hover:text-purple-400 transition-colors">Trending</a></li>
                        <li><a href="#categories" class="hover:text-purple-400 transition-colors">Collections</a></li>
                        <li><a href="#contact" class="hover:text-purple-400 transition-colors">Our Team</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-black uppercase tracking-widest text-sm mb-6">Support</h4>
                    <ul class="space-y-4 text-gray-400 font-bold">
                        <li><a href="#" class="hover:text-pink-400 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-pink-400 transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-pink-400 transition-colors">Refund Policy</a></li>
                        <li><a href="#" class="hover:text-pink-400 transition-colors">Shipping Info</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6 text-center md:text-left">
                <p class="text-gray-500 font-medium text-sm italic">© 2026 ShopNow. Handcrafted by Aryan, Anshuman & Deepak.</p>
                <div class="flex gap-8 text-xs font-black uppercase tracking-widest text-gray-600">
                    <span class="hover:text-white transition-colors cursor-pointer">Built with Laravel</span>
                    <span class="hover:text-white transition-colors cursor-pointer">Hosted on AWS</span>
                </div>
            </div>
        </div>
    </footer>

    
    <div id="toastMsg" class="toast-message"></div>

    
    <div id="cartSidebar" class="fixed top-0 right-[-100%] w-full sm:w-[420px] h-screen bg-[#0b0b0b] border-l border-white/10 z-[9999] transition-all duration-500 flex flex-col shadow-2xl">
        <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
            <h2 class="text-2xl font-black">🛒 My Cart</h2>
            <button id="closeCart" class="w-10 h-10 rounded-full bg-white text-black font-bold">✕</button>
        </div>
        <div id="cartItems" class="flex-1 overflow-y-auto px-5 py-5 space-y-5"></div>
        <div class="border-t border-white/10 p-5 bg-black">
            <div class="flex justify-between mb-4 text-lg font-semibold">
                <span>Total</span>
                <span id="cartTotal">₹0</span>
            </div>
            <button id="checkoutBtn" class="w-full py-4 rounded-2xl font-black text-lg hover:scale-[1.02] transition-all duration-300 text-white relative overflow-hidden" style="background: linear-gradient(135deg,#7c3aed,#4f46e5); box-shadow: 0 8px 25px rgba(124,58,237,0.4);">
                <i class="fas fa-lock mr-2"></i> Checkout & Pay
            </button>
        </div>
    </div>

    
    <div id="paymentModal">
        <div class="payment-card" id="paymentCard">

            
            <div id="step1">
                <div class="payment-header">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div style="background:linear-gradient(135deg,#7c3aed,#4f46e5);width:44px;height:44px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">💳</div>
                            <div>
                                <h2 style="font-size:1.25rem;font-weight:800;color:white;margin:0;">Secure Checkout</h2>
                                <p style="font-size:0.75rem;color:rgba(255,255,255,0.5);margin:0;">Powered by Razorpay</p>
                            </div>
                        </div>
                        <button class="close-modal-btn" id="closePaymentModal">✕</button>
                    </div>
                    <div style="background:rgba(255,255,255,0.06);border-radius:14px;padding:14px 16px;border:1px solid rgba(255,255,255,0.08);">
                        <p style="font-size:0.72rem;color:rgba(255,255,255,0.45);margin-bottom:4px;text-transform:uppercase;letter-spacing:1px;">Order Total</p>
                        <p id="modalTotal" style="font-size:2rem;font-weight:900;color:white;margin:0;">₹0</p>
                    </div>
                </div>
                <div class="payment-body">
                    <p style="font-size:0.78rem;color:rgba(255,255,255,0.45);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;">Order Summary</p>
                    <div id="modalOrderItems" style="max-height:180px;overflow-y:auto;margin-bottom:16px;"></div>
                    <p style="font-size:0.78rem;color:rgba(255,255,255,0.45);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px;">Pay With</p>
                    <div class="payment-methods">
                        <span class="pm-chip"><i class="fas fa-qrcode mr-1"></i> UPI / QR</span>
                        <span class="pm-chip"><i class="fas fa-credit-card mr-1"></i> Cards</span>
                        <span class="pm-chip"><i class="fas fa-wallet mr-1"></i> Wallets</span>
                        <span class="pm-chip"><i class="fas fa-university mr-1"></i> NetBanking</span>
                    </div>
                </div>
                <div class="payment-footer">
                    <button class="pay-btn" id="payNowBtn">
                        <i class="fas fa-shield-halved mr-2"></i> Proceed to Pay
                    </button>
                    <div class="secure-badges">
                        <span class="secure-badge"><i class="fas fa-lock"></i> 256-bit SSL</span>
                        <span class="secure-badge"><i class="fas fa-shield-alt"></i> PCI DSS</span>
                        <span class="secure-badge"><i class="fas fa-check-circle"></i> Razorpay</span>
                    </div>
                </div>
            </div>

            
            <div id="step2" style="display:none;">
                <div class="payment-header">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="background:linear-gradient(135deg,#059669,#10b981);width:40px;height:40px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">📲</div>
                            <div>
                                <h2 style="font-size:1.2rem;font-weight:800;color:white;margin:0;">Scan & Pay</h2>
                                <p style="font-size:0.72rem;color:rgba(255,255,255,0.5);margin:0;">UPI QR Code</p>
                            </div>
                        </div>
                        <button class="close-modal-btn" onclick="goToStep(1)">← Back</button>
                    </div>
                </div>
                <div class="payment-body" style="text-align:center;">
                    <div style="background:white;border-radius:20px;padding:16px;display:inline-block;margin:16px auto;box-shadow:0 0 30px rgba(124,58,237,0.4);">
                        <img id="qrCodeImg" src="" alt="UPI QR" style="width:200px;height:200px;display:block;">
                    </div>
                    <p style="color:rgba(255,255,255,0.5);font-size:0.8rem;margin:4px 0 2px;">UPI ID</p>
                    <p style="color:white;font-weight:700;font-size:1rem;margin:0 0 10px;">shopnow@upi</p>
                    <div style="background:rgba(255,255,255,0.06);border-radius:14px;padding:12px;border:1px solid rgba(255,255,255,0.1);margin-bottom:14px;">
                        <p style="color:rgba(255,255,255,0.45);font-size:0.72rem;margin:0 0 4px;">AMOUNT TO PAY</p>
                        <p id="qrAmount" style="color:white;font-size:1.6rem;font-weight:900;margin:0;">₹0</p>
                    </div>
                    <div style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:12px;padding:10px;margin-bottom:4px;">
                        <p style="color:#10b981;font-size:0.8rem;margin:0;"><i class="fas fa-info-circle mr-1"></i>Open any UPI app → Scan QR → Pay ₹<span id="qrAmountSmall">0</span></p>
                    </div>
                    <p style="color:rgba(255,255,255,0.3);font-size:0.72rem;margin:10px 0 0;">Expires in <span id="qrTimer" style="color:#f59e0b;font-weight:700;">10:00</span></p>
                </div>
                <div class="payment-footer">
                    <button class="pay-btn" style="background:linear-gradient(135deg,#059669,#10b981);box-shadow:0 8px 25px rgba(16,185,129,0.4);" onclick="confirmDemoPayment()">
                        <i class="fas fa-check-circle mr-2"></i> I've Paid – Confirm Payment
                    </button>
                </div>
            </div>

            
            <div id="step3" style="display:none;">
                <div style="text-align:center;padding:36px 28px 10px;">
                    <div id="successAnim" style="width:80px;height:80px;background:linear-gradient(135deg,#059669,#10b981);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2.5rem;margin:0 auto 16px;box-shadow:0 0 40px rgba(16,185,129,0.5);animation:popIn 0.5s cubic-bezier(0.22,1,0.36,1);">✓</div>
                    <h2 style="font-size:1.5rem;font-weight:900;color:white;margin:0 0 4px;">Payment Successful!</h2>
                    <p style="color:rgba(255,255,255,0.5);font-size:0.85rem;margin:0;">Your order has been confirmed</p>
                </div>
                <div class="payment-body" style="padding-top:16px;">
                    
                    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);border-radius:20px;overflow:hidden;">
                        <div style="background:linear-gradient(135deg,rgba(124,58,237,0.3),rgba(79,70,229,0.2));padding:14px 18px;border-bottom:1px solid rgba(255,255,255,0.08);display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:0.75rem;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:1px;">Receipt</span>
                            <span id="receiptId" style="font-size:0.75rem;color:#a78bfa;font-weight:700;">TXN#000000</span>
                        </div>
                        <div style="padding:14px 18px;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                                <span style="color:rgba(255,255,255,0.5);font-size:0.82rem;">Date & Time</span>
                                <span id="receiptDate" style="color:white;font-size:0.82rem;font-weight:600;"></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                                <span style="color:rgba(255,255,255,0.5);font-size:0.82rem;">Payment Method</span>
                                <span style="color:white;font-size:0.82rem;font-weight:600;">UPI / QR Code</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
                                <span style="color:rgba(255,255,255,0.5);font-size:0.82rem;">UPI ID</span>
                                <span style="color:white;font-size:0.82rem;font-weight:600;">shopnow@upi</span>
                            </div>
                            <div style="border-top:1px dashed rgba(255,255,255,0.1);margin:10px 0;"></div>
                            <p style="font-size:0.72rem;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Items Ordered</p>
                            <div id="receiptItems"></div>
                            <div style="border-top:1px solid rgba(255,255,255,0.1);margin-top:10px;padding-top:10px;display:flex;justify-content:space-between;align-items:center;">
                                <span style="color:white;font-weight:800;font-size:1rem;">Total Paid</span>
                                <span id="receiptTotal" style="color:#10b981;font-weight:900;font-size:1.3rem;">₹0</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="payment-footer" style="padding-top:16px;">
                    <button class="pay-btn" style="background:linear-gradient(135deg,#7c3aed,#4f46e5);" onclick="closeSummary()">
                        <i class="fas fa-home mr-2"></i> Back to Shopping
                    </button>
                </div>
            </div>

        </div>
    </div>

    <script>
        
        const productsData = @json($products);
        let cart = JSON.parse(localStorage.getItem('shopnow_cart')) || [];
        let likedState = JSON.parse(localStorage.getItem('shopnow_likes')) || [];
        if (likedState.length !== productsData.length) {
            likedState = new Array(productsData.length).fill(false);
        }
        let currentFilter = "all";
        let qrTimerInterval = null;


        
        function setFilter(category) {
            currentFilter = category;
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.classList.toggle('active-filter', b.getAttribute('data-f') === category);
            });
            renderProducts();
            if (category !== 'all') showToast(`Showing ${category.toUpperCase()} 🔥`);
            document.getElementById('products').scrollIntoView({ behavior: 'smooth' });
        }

        function updateCartUI() {
            const cartCountSpan = document.getElementById('cartCount');
            if (cartCountSpan) {
                const totalQty = cart.reduce((sum, item) => sum + item.quantity, 0);
                cartCountSpan.innerText = totalQty;
            }
            localStorage.setItem('shopnow_cart', JSON.stringify(cart));
        }

        function showToast(message, isError = false) {
            const toast = document.getElementById('toastMsg');
            toast.innerHTML = `<i class="fas ${isError ? 'fa-exclamation-circle' : 'fa-check-circle'} mr-2"></i> ${message}`;
            toast.classList.add('toast-show');
            setTimeout(() => toast.classList.remove('toast-show'), 2600);
        }

        function addToCart(productIndex) {
            const product = productsData[productIndex];
            const existing = cart.find(item => item.id === productIndex);
            if (existing) {
                existing.quantity += 1;
                showToast(`🛒 ${product.name} quantity updated!`);
            } else {
                cart.push({ id: productIndex, name: product.name, price: product.price, quantity: 1, image: product.image });
                showToast(`✨ ${product.name} added to cart!`);
            }
            updateCartUI();
            renderCartItems();
        }

        function toggleLike(productIndex, btnElement) {
            likedState[productIndex] = !likedState[productIndex];
            localStorage.setItem('shopnow_likes', JSON.stringify(likedState));
            if (btnElement) {
                if (likedState[productIndex]) {
                    btnElement.classList.add('like-btn-active');
                    btnElement.innerHTML = '❤️';
                } else {
                    btnElement.classList.remove('like-btn-active');
                    btnElement.innerHTML = '❤';
                }
            }
            showToast(likedState[productIndex] ? `❤️ Added to wishlist!` : `💔 Removed from wishlist`);
        }

        let searchTerm = "";

        function renderProducts() {
            const track = document.getElementById('productTrack');
            if (!track) return;
            track.innerHTML = '';
            track.style.animation = 'none';
            track.style.width = '100%'; // Default to 100%

            let filteredProducts = productsData;
            
            
            if (currentFilter !== 'all') {
                filteredProducts = filteredProducts.filter(p => p.category === currentFilter);
            }
            
            
            if (searchTerm.trim() !== '') {
                const term = searchTerm.toLowerCase();
                filteredProducts = filteredProducts.filter(p => {
                    const nameMatch = (p.name || '').toLowerCase().includes(term);
                    const descMatch = (p.description || p.desc || '').toLowerCase().includes(term);
                    const catMatch = (p.category || '').toLowerCase().includes(term);
                    
                    
                    const isShoeQuery = term.includes('shoe') || term.includes('sneaker');
                    const isPhoneQuery = term.includes('phone') || term.includes('mobile');
                    
                    const shoeMatch = isShoeQuery && p.category === 'sneakers';
                    const phoneMatch = isPhoneQuery && p.category === 'phones';

                    return nameMatch || descMatch || catMatch || shoeMatch || phoneMatch;
                });
            }

            if (filteredProducts.length === 0) {
                track.innerHTML = '<div style="padding:60px 40px;color:rgba(255,255,255,0.4);font-size:1rem;white-space:nowrap;">No products found in this category.</div>';
                return;
            }

            function makeCard(product, originalIndex) {
                const isLiked = likedState[originalIndex] || false;
                const numPrice = Number(product.price);
                const priceFormatted = '\u20b9' + numPrice.toLocaleString('en-IN');
                const div = document.createElement('div');
                div.className = 'scroll-card';
                div.innerHTML = `
                    <div style="position:relative;overflow:hidden;">
                        <img src="${product.image}" alt="${product.name}" loading="lazy">
                        <div style="position:absolute;top:10px;right:10px;background:rgba(0,0,0,0.65);backdrop-filter:blur(8px);border-radius:999px;padding:4px 10px;font-size:0.72rem;color:white;">\u2b50 ${product.rating||'4.8'}</div>
                        <div style="position:absolute;top:10px;left:10px;background:linear-gradient(135deg,#7c3aed,#4f46e5);border-radius:999px;padding:3px 10px;font-size:0.68rem;color:white;font-weight:700;text-transform:uppercase;">${product.category}</div>
                    </div>
                    <div class="scroll-card-body">
                        <h3>${product.name}</h3>
                        <p class="desc">${product.description || product.desc || ''}</p>
                        <p class="price">${priceFormatted}</p>
                        <div style="display:flex;gap:8px;">
                            <button class="scroll-add-btn addCartBtn" data-index="${originalIndex}"><i class="fas fa-cart-plus mr-1"></i>Add to Cart</button>
                            <button class="likeBtn border border-gray-600 px-3 rounded-xl text-lg transition-all duration-300 ${isLiked?'like-btn-active':''}" data-likeidx="${originalIndex}" style="flex-shrink:0;">${isLiked?'\u2764\ufe0f':'\u2764'}</button>
                        </div>
                    </div>
                `;
                return div;
            }

            
            filteredProducts.forEach(product => {
                const idx = productsData.findIndex(p => p.id === product.id);
                track.appendChild(makeCard(product, idx !== -1 ? idx : 0));
            });

            
            if (currentFilter === 'all') {
                filteredProducts.forEach(product => {
                    const idx = productsData.findIndex(p => p.id === product.id);
                    track.appendChild(makeCard(product, idx !== -1 ? idx : 0));
                });
                
                track.style.display = 'flex';
                track.style.flexWrap = 'nowrap';
                track.style.width = 'max-content';
                track.style.justifyContent = 'flex-start';
                track.style.gap = '24px';
                
                const duration = Math.max(18, filteredProducts.length * 3.5);
                void track.offsetWidth; 
                track.style.animation = `marqueeScroll ${duration}s linear infinite`;
            } else {
                
                track.style.animation = 'none';
                track.style.display = 'flex';
                track.style.flexWrap = 'wrap';
                track.style.justifyContent = 'center';
                track.style.width = '100%';
                track.style.gap = '2rem';
                track.style.padding = '20px 0';
            }

            
            track.querySelectorAll('.addCartBtn').forEach(btn => {
                btn.addEventListener('click', e => {
                    e.stopPropagation();
                    addToCart(parseInt(btn.getAttribute('data-index')));
                });
            });
            track.querySelectorAll('.likeBtn').forEach(btn => {
                btn.addEventListener('click', e => {
                    e.stopPropagation();
                    toggleLike(parseInt(btn.getAttribute('data-likeidx')), btn);
                });
            });
        }

        function filterCategory(category) {
            currentFilter = category;
            renderProducts();
            showToast(`Showing ${category.toUpperCase()} collection`, false);
            document.getElementById('products').scrollIntoView({ behavior: 'smooth' });
        }

        
        const cartSidebar = document.getElementById('cartSidebar');
        const closeCartBtn = document.getElementById('closeCart');
        const cartItemsContainer = document.getElementById('cartItems');
        const cartTotalSpan = document.getElementById('cartTotal');

        window.increaseQty = function(index) {
            if (cart[index]) {
                cart[index].quantity++;
                updateCartUI();
                renderCartItems();
            }
        };
        window.decreaseQty = function(index) {
            if (!cart[index]) return;
            if (cart[index].quantity > 1) {
                cart[index].quantity--;
                updateCartUI();
                renderCartItems();
            } else {
                cart.splice(index, 1);
                updateCartUI();
                renderCartItems();
                showToast("🗑 Product removed");
            }
        };
        window.removeCartItem = function(index) {
            cart.splice(index, 1);
            updateCartUI();
            renderCartItems();
            showToast("🗑 Product removed");
        };

        function renderCartItems() {
            if (!cartItemsContainer) return;
            cartItemsContainer.innerHTML = '';
            if (cart.length === 0) {
                cartItemsContainer.innerHTML = `<div class="h-full flex flex-col justify-center items-center text-center mt-20"><i class="fas fa-bag-shopping text-5xl text-gray-500 mb-4"></i><h2 class="text-2xl font-bold mb-3">Your cart is empty</h2><p class="text-gray-400">Add some products ✨</p></div>`;
                cartTotalSpan.innerText = '₹0';
                return;
            }
            let total = 0;
            cart.forEach((item, idx) => {
                total += item.price * item.quantity;
                const div = document.createElement('div');
                div.className = 'flex gap-4 bg-white/5 border border-white/10 rounded-3xl p-4';
                div.innerHTML = `
                    <img src="${item.image}" class="w-24 h-24 object-cover rounded-2xl">
                    <div class="flex-1">
                        <div class="flex justify-between"><h3 class="font-bold text-lg">${item.name}</h3><button onclick="removeCartItem(${idx})" class="text-red-400 text-xl">🗑</button></div>
                        <div class="flex justify-between items-center mt-4">
                            <h2 class="font-black text-xl">₹${(item.price * item.quantity).toLocaleString('en-IN')}</h2>
                            <div class="flex items-center gap-3">
                                <button onclick="decreaseQty(${idx})" class="w-8 h-8 rounded-full bg-white text-black font-bold">-</button>
                                <span class="font-bold text-lg">${item.quantity}</span>
                                <button onclick="increaseQty(${idx})" class="w-8 h-8 rounded-full bg-white text-black font-bold">+</button>
                            </div>
                        </div>
                    </div>
                `;
                cartItemsContainer.appendChild(div);
            });
            cartTotalSpan.innerText = '₹' + total.toLocaleString('en-IN');
            localStorage.setItem('shopnow_cart', JSON.stringify(cart));
        }

        
        document.getElementById('cartIconBtn')?.addEventListener('click', () => {
            renderCartItems();
            cartSidebar.style.right = '0';
        });
        closeCartBtn?.addEventListener('click', () => cartSidebar.style.right = '-100%');
        document.getElementById('checkoutBtn')?.addEventListener('click', () => {
            if (cart.length === 0) {
                showToast('🛒 Cart is empty! Add items first.', true);
                return;
            }
            openPaymentModal();
        });

        document.getElementById('closePaymentModal')?.addEventListener('click', closePaymentModal);
        document.getElementById('payNowBtn')?.addEventListener('click', initiateRazorpayPayment);
        document.getElementById('paymentModal')?.addEventListener('click', (e) => {
            if (e.target === document.getElementById('paymentModal')) closePaymentModal();
        });

        function openPaymentModal() {
            const modal = document.getElementById('paymentModal');
            const modalTotal = document.getElementById('modalTotal');
            const modalItems = document.getElementById('modalOrderItems');

            
            goToStep(1);
            clearInterval(qrTimerInterval);
            const btn = document.getElementById('payNowBtn');
            if(btn) { btn.disabled=false; btn.innerHTML='<i class="fas fa-shield-halved mr-2"></i> Proceed to Pay'; }

            
            const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
            modalTotal.innerText = '₹' + total.toLocaleString('en-IN');

            
            modalItems.innerHTML = '';
            cart.forEach(item => {
                const row = document.createElement('div');
                row.className = 'order-item-row';
                row.innerHTML = `
                    <span style="color:rgba(255,255,255,0.8);max-width:62%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        ${item.name} <span style="color:rgba(255,255,255,0.4);font-size:0.78rem;">×${item.quantity}</span>
                    </span>
                    <span style="font-weight:700;color:white;">₹${(item.price * item.quantity).toLocaleString('en-IN')}</span>
                `;
                modalItems.appendChild(row);
            });

            
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closePaymentModal() {
            const modal = document.getElementById('paymentModal');
            modal.classList.remove('open');
            document.body.style.overflow = '';
        }

        async function initiateRazorpayPayment() {
            const btn = document.getElementById('payNowBtn');
            const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span> Processing...';

            try {
                
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                               || document.querySelector('input[name="_token"]')?.value
                               || '';

                const orderResp = await fetch('/payment/create-order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ amount: total, description: 'ShopNow Cart Order' }),
                });

                if (orderResp.status === 401) {
                    console.warn('User not authenticated, showing demo QR.');
                    runDemoPayment(total, btn);
                    return;
                }

                const orderData = await orderResp.json();

                if (!orderData.success) {
                    console.warn('Razorpay order creation failed, falling back to demo mode:', orderData.message);
                    runDemoPayment(total, btn);
                    return;
                }

                
                const options = {
                    key: orderData.key || '',
                    amount: orderData.amount,
                    currency: orderData.currency || 'INR',
                    name: 'ShopNow',
                    description: 'Cart Order',
                    order_id: orderData.order_id,
                    theme: { color: '#7c3aed' },
                    handler: async function(response) {
                        showToast('⏳ Verifying payment...');
                        const verResp = await fetch('/payment/verify', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature,
                            }),
                        });
                        const verData = await verResp.json();
                        if (verData.success) {
                            cart = [];
                            updateCartUI();
                            renderCartItems();
                            closePaymentModal();
                            cartSidebar.style.right = '-100%';
                            showToast('🎉 Payment Successful! Order placed.');
                            setTimeout(() => window.location.href = '/payment/success/' + verData.payment_id, 1500);
                        } else {
                            showToast('❌ Payment verification failed!', true);
                        }
                    },
                    modal: {
                        ondismiss: function() { resetPayBtn(btn); }
                    }
                };

                const rzp = new Razorpay(options);
                rzp.open();

            } catch (err) {
                console.warn('Backend not available, running demo mode:', err);
                runDemoPayment(total, btn);
            }
        }

        


        function goToStep(n) {
            document.getElementById('step1').style.display = n===1?'block':'none';
            document.getElementById('step2').style.display = n===2?'block':'none';
            document.getElementById('step3').style.display = n===3?'block':'none';
        }

        function resetPayBtn(btn) {
            if (!btn) return;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-shield-halved mr-2"></i> Proceed to Pay';
        }

        function runDemoPayment(total, btn) {
            resetPayBtn(btn);
            showQRStep(total);
        }

        function showQRStep(total) {
            
            const upiString = `upi://pay?pa=shopnow@upi&pn=ShopNow&am=${total}&cu=INR&tn=ShopNow+Order`;
            const qrUrl = `https://quickchart.io/qr?text=${encodeURIComponent(upiString)}&size=200`;
            document.getElementById('qrCodeImg').src = qrUrl;
            document.getElementById('qrAmount').innerText = '₹' + total.toLocaleString('en-IN');
            document.getElementById('qrAmountSmall').innerText = total.toLocaleString('en-IN');
            goToStep(2);
            startQRTimer(600); 
        }

        function startQRTimer(seconds) {
            clearInterval(qrTimerInterval);
            let remaining = seconds;
            const timerEl = document.getElementById('qrTimer');
            function tick() {
                const m = String(Math.floor(remaining/60)).padStart(2,'0');
                const s = String(remaining%60).padStart(2,'0');
                if(timerEl) timerEl.innerText = m+':'+s;
                if(remaining <= 0) { clearInterval(qrTimerInterval); }
                remaining--;
            }
            tick();
            qrTimerInterval = setInterval(tick, 1000);
        }

        function confirmDemoPayment() {
            clearInterval(qrTimerInterval);
            const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
            
            
            const txnId = 'TXN#' + Math.random().toString(36).substr(2, 9).toUpperCase();
            document.getElementById('receiptId').innerText = txnId;
            const now = new Date();
            document.getElementById('receiptDate').innerText = now.toLocaleString('en-IN');
            
            const receiptItems = document.getElementById('receiptItems');
            receiptItems.innerHTML = cart.map(item => `
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:0.8rem;">
                    <span style="color:rgba(255,255,255,0.6);">${item.name} x ${item.quantity}</span>
                    <span style="color:white;">₹${(item.price * item.quantity).toLocaleString('en-IN')}</span>
                </div>
            `).join('');

            document.getElementById('receiptTotal').innerText = '₹' + total.toLocaleString('en-IN');

            
            cart = [];
            localStorage.setItem('shopnow_cart', JSON.stringify(cart));
            updateCartUI();
            renderCartItems();

            goToStep(3);
            showToast('🎉 Payment Confirmed!');
        }

        function closeSummary() {
            closePaymentModal();
            cartSidebar.style.right = '-100%';
            showToast('🎉 Thank you for shopping!');
        }

        function resetPayBtn(btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-shield-halved mr-2"></i> Proceed to Pay';
        }
        document.getElementById('connectBtn')?.addEventListener('click', () => showToast("📧 Reach us at aryanpatidar467952@gmail.com | We'll reply soon!", false));
        document.getElementById('viewAllBtn')?.addEventListener('click', () => {
            currentFilter = "all";
            renderProducts();
            showToast("Showing all products", false);
        });

        document.querySelectorAll('.category-card').forEach(card => {
            card.addEventListener('click', () => {
                const category = card.getAttribute('data-category');
                if (category) filterCategory(category);
            });
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const target = document.getElementById(targetId);
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        const cubeElem = document.getElementById('rotatingCube');
        if (cubeElem) {
            cubeElem.addEventListener('mouseenter', () => cubeElem.style.animationPlayState = 'paused');
            cubeElem.addEventListener('mouseleave', () => cubeElem.style.animationPlayState = 'running');
        }

        
        const themeToggle = document.getElementById("themeToggle");
        if (localStorage.getItem("shop_theme") === "light") {
            document.body.classList.add("light-mode");
            themeToggle.innerHTML = "☀";
        } else {
            themeToggle.innerHTML = "🌙";
        }
        themeToggle.addEventListener("click", () => {
            document.body.classList.toggle("light-mode");
            if (document.body.classList.contains("light-mode")) {
                localStorage.setItem("shop_theme", "light");
                themeToggle.innerHTML = "☀";
                showToast("☀ Light Mode Enabled");
            } else {
                localStorage.setItem("shop_theme", "dark");
                themeToggle.innerHTML = "🌙";
                showToast("🌙 Dark Mode Enabled");
            }
        });

        
        const searchInput = document.getElementById("searchInput");
        const suggestionsBox = document.getElementById("searchSuggestions");
        if (searchInput && suggestionsBox) {
            searchInput.addEventListener("input", (e) => {
                const term = e.target.value.toLowerCase();
                if (term.trim() === '') {
                    suggestionsBox.classList.add('hidden');
                    suggestionsBox.classList.remove('flex');
                    return;
                }

                let filtered = productsData.filter(p => {
                    const nameMatch = (p.name || '').toLowerCase().includes(term);
                    const descMatch = (p.description || '').toLowerCase().includes(term);
                    const catMatch = (p.category || '').toLowerCase().includes(term);
                    return nameMatch || descMatch || catMatch;
                });

                suggestionsBox.innerHTML = '';
                const top5 = filtered.slice(0, 5);
                if (top5.length === 0) {
                    suggestionsBox.innerHTML = '<div class="p-4 text-sm text-gray-400">No suggestions found</div>';
                } else {
                    top5.forEach(p => {
                        const numPrice = Number(p.price);
                        suggestionsBox.innerHTML += `
                            <div class="flex items-center gap-3 p-3 hover:bg-white/10 cursor-pointer rounded-lg transition-colors border-b border-white/5 last:border-0" onclick="document.getElementById('searchInput').value='${p.name.replace(/'/g, "\\'")}'; document.getElementById('searchForm').submit();">
                                <img src="${p.image}" class="w-10 h-10 object-cover rounded-md">
                                <div>
                                    <p class="text-sm font-bold text-white">${p.name}</p>
                                    <p class="text-xs text-purple-400">\u20b9${numPrice.toLocaleString('en-IN')} &bull; ${p.category}</p>
                                </div>
                            </div>
                        `;
                    });
                }
                suggestionsBox.classList.remove('hidden');
                suggestionsBox.classList.add('flex');
            });

            
            document.addEventListener('click', (e) => {
                if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                    suggestionsBox.classList.add('hidden');
                    suggestionsBox.classList.remove('flex');
                }
            });
        }

        
        renderProducts();
        updateCartUI();
        renderCartItems();
    </script>
</body>
</html>