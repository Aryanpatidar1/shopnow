<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - ShopNow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0a0a0a;
            color: #ffffff;
        }
        
        .product-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 2.5rem;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .product-card:hover {
            border-color: rgba(124, 58, 237, 0.3);
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.04);
            box-shadow: 0 30px 60px -12px rgba(0,0,0,0.5), 0 18px 36px -18px rgba(124, 58, 237, 0.3);
        }

        
        #paymentModal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(0,0,0,0.75);
            backdrop-filter: blur(14px);
            align-items: center;
            justify-content: center;
        }
        #paymentModal.open {
            display: flex;
        }
        .payment-card {
            background: linear-gradient(145deg, rgba(18,18,28,0.97), rgba(10,10,20,0.99));
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 32px;
            width: 100%;
            max-width: 520px;
            margin: 16px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.7);
            overflow: hidden;
        }
        .payment-header {
            background: linear-gradient(135deg, #1a0533, #0d1a3a);
            padding: 28px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .payment-body {
            padding: 24px 28px;
        }
        .payment-footer {
            padding: 0 28px 28px;
        }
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
        }
        .close-modal-btn {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            color: white;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .pm-chip {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 8px 14px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.7);
            font-weight: 600;
        }
        .payment-methods {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .secure-badges {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin-top: 16px;
        }
        .secure-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.4);
        }
        .order-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 0.9rem;
        }
        .toast-show { opacity: 1 !important; transform: translate(-50%, 0) !important; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #050505; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 20px; }

        /* Light Mode Styles */
        .light-mode { background: #f5f5f5; color: black; }
        .light-mode nav { background: rgba(255,255,255,0.9); border-bottom: 1px solid rgba(0,0,0,0.1); }
        .light-mode h1, .light-mode h2, .light-mode h3, .light-mode h4, .light-mode p, .light-mode span, .light-mode a { color: #111 !important; }
        .light-mode .product-card { background: rgba(255,255,255,0.9); border: 1px solid rgba(0,0,0,0.1); }
        .light-mode .bg-white\/5 { background: rgba(0,0,0,0.05) !important; }
        .light-mode .text-purple-400 { color: #6d28d9 !important; }
        .light-mode #themeToggle { background: black !important; color: white !important; }
        .light-mode #cartSidebar { background: rgba(255,255,255,0.9); border-left: 1px solid rgba(0,0,0,0.1); }
        .light-mode #cartSidebar .bg-black\/80 { background: #f0f0f0 !important; }
        .light-mode #closeCart { background: black !important; color: white !important; }
        .light-mode .payment-card { background: white; color: black; }
        .light-mode .payment-header { background: #f3f4f6; }
    </style>
</head>
<body class="overflow-x-hidden min-h-screen flex flex-col">

    
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[600px] h-[600px] bg-purple-600/20 blur-[130px] rounded-full animate-pulse"></div>
        <div class="absolute bottom-[-5%] right-[-5%] w-[600px] h-[600px] bg-pink-500/20 blur-[140px] rounded-full animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <button id="themeToggle" class="fixed bottom-6 left-6 z-[9999] bg-white text-black w-14 h-14 rounded-full text-2xl shadow-2xl hover:scale-110 transition-all duration-300">
        🌙
    </button>

    
    <nav class="sticky top-0 z-50 backdrop-blur-2xl bg-black/50 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-3xl md:text-4xl font-black tracking-tighter bg-gradient-to-r from-white to-gray-300 bg-clip-text text-transparent">ShopNow</a>
            <div class="hidden md:flex items-center gap-8 text-base font-semibold">
                <a href="/" class="hover:text-purple-300 transition relative">Home</a>
                <a href="/#products" class="hover:text-purple-300 transition relative">Products</a>
                <a href="/#categories" class="hover:text-purple-300 transition relative">Categories</a>
                <a href="/#contact" class="hover:text-purple-300 transition relative">Contact</a>
            </div>
            <div class="flex items-center gap-4">
                
                
                <form action="/search" method="GET" class="relative hidden lg:block group" id="searchForm">
                    <input type="text" name="q" id="searchInput" value="{{ request('q') }}" placeholder="Search products..." autocomplete="off"
                        class="bg-white/5 border border-white/10 rounded-full py-2 pl-10 pr-4 text-sm text-white placeholder-gray-400 focus:outline-none focus:border-purple-500 focus:bg-white/10 transition-all w-48 focus:w-72">
                    <button type="submit" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-purple-400 transition-colors">
                        <i class="fas fa-search"></i>
                    </button>
                    
                    <div id="searchSuggestions" class="absolute left-0 top-full mt-3 w-full min-w-[300px] max-h-[400px] overflow-y-auto bg-[#0a0a0a]/95 backdrop-blur-xl border border-white/10 rounded-2xl shadow-2xl hidden flex-col z-[100] p-2" style="scrollbar-width: thin;"></div>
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

                <button id="openCartBtn" class="bg-white text-black font-extrabold flex items-center gap-2 px-5 py-2.5 rounded-full shadow-lg hover:scale-105 transition-all">
                    <i class="fas fa-shopping-bag text-lg"></i> 
                    <span class="hidden sm:inline">Cart</span>
                    <span id="cartCount" class="bg-black text-white text-xs rounded-full px-2 py-0.5 ml-1">0</span>
                </button>
            </div>
        </div>
    </nav>

    
    <main class="flex-grow max-w-7xl mx-auto px-6 py-12 w-full">
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold mb-2 uppercase tracking-tighter">Search <span class="text-purple-400">Results</span></h1>
                <p class="text-gray-400 text-lg font-medium">
                    Found {{ $products->count() }} items for <span class="text-white font-bold italic">"{{ $query }}"</span>
                </p>
            </div>
            <div>
                <a href="/" class="group flex items-center gap-2 text-gray-400 hover:text-white font-bold transition-all">
                    <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i> BACK TO HOME
                </a>
            </div>
        </div>

        @if($products->isEmpty())
            <div class="flex flex-col items-center justify-center py-32 text-center bg-white/5 rounded-[3rem] border border-white/5 backdrop-blur-xl">
                <div class="w-24 h-24 bg-white/5 rounded-full flex items-center justify-center mb-6 border border-white/10">
                    <i class="fas fa-search text-4xl text-gray-600"></i>
                </div>
                <h2 class="text-3xl font-black mb-3">Empty Search!</h2>
                <p class="text-gray-400 mb-8 max-w-md font-medium">We couldn't find anything matching "{{ $query }}". Try "shoes", "watches" or "bags".</p>
                <a href="/" class="bg-white text-black px-10 py-4 rounded-full font-black hover:scale-105 transition-all shadow-[0_0_30px_rgba(255,255,255,0.2)]">CONTINUE SHOPPING</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($products as $product)
                    <div class="product-card flex flex-col group">
                        <div class="relative h-64 overflow-hidden bg-gray-900">
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-xl text-[10px] font-black px-3 py-1.5 rounded-full border border-white/10 uppercase tracking-widest text-white">
                                {{ $product->category }}
                            </div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="font-black text-xl leading-tight mb-2 uppercase tracking-tight">{{ $product->name }}</h3>
                            <p class="text-gray-400 text-sm mb-6 line-clamp-2 font-medium">{{ $product->description }}</p>
                            
                            <div class="mt-auto pt-4 flex items-center justify-between border-t border-white/5">
                                <span class="font-black text-2xl text-white tracking-tighter">₹{{ number_format($product->price) }}</span>
                                <button class="bg-white/10 hover:bg-white hover:text-black w-12 h-12 rounded-2xl flex items-center justify-center transition-all shadow-lg active:scale-95" onclick="addToCartFromSearch({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->image }}')">
                                    <i class="fas fa-cart-plus text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    
    <div id="cartSidebar" class="fixed top-0 right-[-100%] w-full sm:w-[420px] h-screen bg-[#0b0b0b] border-l border-white/10 z-[9999] transition-all duration-500 flex flex-col shadow-2xl">
        <div class="flex items-center justify-between px-6 py-5 border-b border-white/10 bg-white/5 backdrop-blur-xl">
            <h2 class="text-2xl font-black tracking-tighter uppercase">🛒 My Cart</h2>
            <button id="closeCart" class="w-10 h-10 rounded-full bg-white text-black font-black flex items-center justify-center hover:rotate-90 transition-transform">✕</button>
        </div>
        <div id="cartItems" class="flex-1 overflow-y-auto px-5 py-5 space-y-5"></div>
        <div class="border-t border-white/10 p-5 bg-black/80 backdrop-blur-xl">
            <div class="flex justify-between mb-4 text-xl font-black tracking-tighter uppercase">
                <span>Total</span>
                <span id="cartTotal">₹0</span>
            </div>
            <button id="checkoutBtn" class="w-full py-4 rounded-2xl font-black text-lg hover:scale-[1.02] transition-all duration-300 text-white shadow-[0_10px_30px_rgba(124,58,237,0.3)]" style="background: linear-gradient(135deg,#7c3aed,#4f46e5);">
                <i class="fas fa-lock mr-2"></i> CHECKOUT & PAY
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
                        <button class="close-modal-btn" id="backToStep1">← Back</button>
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
                    <button class="pay-btn" style="background:linear-gradient(135deg,#059669,#10b981);box-shadow:0 8px 25px rgba(16,185,129,0.4);" id="confirmPayBtn">
                        <i class="fas fa-check-circle mr-2"></i> I've Paid – Confirm Payment
                    </button>
                </div>
            </div>

            
            <div id="step3" style="display:none; text-align:center; padding: 40px 28px;">
                <div style="background:rgba(16,185,129,0.1);width:80px;height:80px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;border:2px solid #10b981;">
                    <i class="fas fa-check text-4xl text-[#10b981]"></i>
                </div>
                <h2 style="font-size:1.8rem;font-weight:900;color:white;margin-bottom:12px;">Payment Successful!</h2>
                <p style="color:rgba(255,255,255,0.5);margin-bottom:32px;">Your order has been placed successfully.</p>
                <button class="pay-btn" onclick="window.location.href='/'">Return to Home</button>
            </div>

        </div>
    </div>

    
    <footer class="border-t border-white/5 bg-black/60 backdrop-blur-3xl pt-20 pb-10 mt-auto">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16 text-left">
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
                        <li><a href="/#home" class="hover:text-purple-400 transition-colors">Home</a></li>
                        <li><a href="/#products" class="hover:text-purple-400 transition-colors">Trending</a></li>
                        <li><a href="/#categories" class="hover:text-purple-400 transition-colors">Collections</a></li>
                        <li><a href="/#contact" class="hover:text-purple-400 transition-colors">Our Team</a></li>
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

    
    <div id="toastMsg" class="fixed bottom-10 left-1/2 -translate-x-1/2 bg-white text-black px-8 py-4 rounded-full font-black shadow-2xl z-[9999] opacity-0 pointer-events-none transition-all duration-500 translate-y-20 flex items-center gap-3"></div>

    <script>
        const productsData = @json(\App\Models\Product::where('is_active', true)->get());
        let cart = JSON.parse(localStorage.getItem('shopnow_cart')) || [];

        const cartSidebar = document.getElementById('cartSidebar');
        const openCartBtn = document.getElementById('openCartBtn');
        const closeCart = document.getElementById('closeCart');
        const checkoutBtn = document.getElementById('checkoutBtn');
        const paymentModal = document.getElementById('paymentModal');
        const closePaymentModal = document.getElementById('closePaymentModal');
        const payNowBtn = document.getElementById('payNowBtn');
        const confirmPayBtn = document.getElementById('confirmPayBtn');
        const backToStep1 = document.getElementById('backToStep1');

        if(openCartBtn) openCartBtn.onclick = () => { cartSidebar.style.right = '0'; renderCartItems(); };
        if(closeCart) closeCart.onclick = () => { cartSidebar.style.right = '-100%'; };
        
        if(checkoutBtn) {
            checkoutBtn.onclick = () => {
                if (cart.length === 0) {
                    showToast("🛒 Your cart is empty!");
                    return;
                }
                openPaymentModal();
            };
        }

        if(closePaymentModal) closePaymentModal.onclick = () => { paymentModal.classList.remove('open'); };
        if(backToStep1) backToStep1.onclick = () => { goToStep(1); };

        function updateCartUI() {
            const cartCountSpan = document.getElementById('cartCount');
            if (cartCountSpan) {
                const totalQty = cart.reduce((sum, item) => sum + item.quantity, 0);
                cartCountSpan.innerText = totalQty;
            }
            localStorage.setItem('shopnow_cart', JSON.stringify(cart));
        }

        function showToast(message) {
            const toast = document.getElementById('toastMsg');
            toast.innerHTML = `<i class="fas fa-check-circle text-purple-600 text-xl"></i> ${message}`;
            toast.classList.add('toast-show');
            setTimeout(() => toast.classList.remove('toast-show'), 3000);
        }

        function renderCartItems() {
            const container = document.getElementById('cartItems');
            const totalElem = document.getElementById('cartTotal');
            if (!container) return;

            if (cart.length === 0) {
                container.innerHTML = '<div class="h-full flex flex-col items-center justify-center text-gray-500"><i class="fas fa-shopping-basket text-4xl mb-4 opacity-20"></i><p class="font-bold">Cart is empty</p></div>';
                if(totalElem) totalElem.innerText = '₹0';
                return;
            }

            let total = 0;
            container.innerHTML = cart.map((item, index) => {
                total += item.price * item.quantity;
                return `
                    <div class="flex gap-4 bg-white/5 p-4 rounded-2xl border border-white/5">
                        <img src="${item.image}" class="w-20 h-20 object-cover rounded-xl shadow-lg">
                        <div class="flex-1">
                            <h4 class="font-black text-sm uppercase tracking-tight leading-tight">${item.name}</h4>
                            <p class="text-purple-400 font-bold text-sm">₹${item.price.toLocaleString()}</p>
                            <div class="flex items-center gap-3 mt-2">
                                <button onclick="changeQty(${index}, -1)" class="w-6 h-6 rounded-md bg-white/10 flex items-center justify-center">-</button>
                                <span class="font-bold">${item.quantity}</span>
                                <button onclick="changeQty(${index}, 1)" class="w-6 h-6 rounded-md bg-white/10 flex items-center justify-center">+</button>
                                <button onclick="removeFromCart(${index})" class="ml-auto text-gray-500 hover:text-red-500"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
            if(totalElem) totalElem.innerText = '₹' + total.toLocaleString('en-IN');
        }

        function addToCartFromSearch(id, name, price, image) {
            const existing = cart.find(item => item.id === id);
            if (existing) {
                existing.quantity += 1;
                showToast(`${name.toUpperCase()} UPDATED!`);
            } else {
                cart.push({ id: id, name: name, price: price, quantity: 1, image: image });
                showToast(`${name.toUpperCase()} ADDED!`);
            }
            updateCartUI();
            cartSidebar.style.right = '0';
            renderCartItems();
        }

        function changeQty(index, delta) {
            cart[index].quantity += delta;
            if (cart[index].quantity <= 0) cart.splice(index, 1);
            updateCartUI();
            renderCartItems();
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCartUI();
            renderCartItems();
        }

        function openPaymentModal() {
            const modalTotal = document.getElementById('modalTotal');
            const modalOrderItems = document.getElementById('modalOrderItems');
            let total = 0;
            
            modalOrderItems.innerHTML = cart.map(item => {
                total += item.price * item.quantity;
                return `
                    <div class="order-item-row">
                        <span style="color:rgba(255,255,255,0.8);">${item.name} x ${item.quantity}</span>
                        <span style="font-weight:700;">₹${(item.price * item.quantity).toLocaleString()}</span>
                    </div>
                `;
            }).join('');
            
            modalTotal.innerText = '₹' + total.toLocaleString('en-IN');
            paymentModal.classList.add('open');
            goToStep(1);
        }

        function goToStep(n) {
            document.getElementById('step1').style.display = n===1?'block':'none';
            document.getElementById('step2').style.display = n===2?'block':'none';
            document.getElementById('step3').style.display = n===3?'block':'none';
        }

        if(payNowBtn) {
            payNowBtn.onclick = () => {
                let total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                showQRStep(total);
            };
        }

        let qrTimerInterval = null;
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

        if(confirmPayBtn) {
            confirmPayBtn.onclick = () => {
                cart = [];
                updateCartUI();
                renderCartItems();
                goToStep(3);
                showToast("✅ Payment Confirmed!");
            };
        }

        
        const searchInput = document.getElementById("searchInput");
        const suggestionsBox = document.getElementById("searchSuggestions");
        const searchForm = document.getElementById("searchForm");

        if (searchInput && suggestionsBox) {
            searchInput.addEventListener("input", (e) => {
                const term = e.target.value.toLowerCase();
                if (term.trim() === '') {
                    suggestionsBox.classList.add('hidden');
                    return;
                }

                let filtered = productsData.filter(p => {
                    return (p.name || '').toLowerCase().includes(term) || (p.category || '').toLowerCase().includes(term);
                });

                suggestionsBox.innerHTML = '';
                const top5 = filtered.slice(0, 5);
                if (top5.length > 0) {
                    top5.forEach(p => {
                        suggestionsBox.innerHTML += `
                            <div class="flex items-center gap-3 p-3 hover:bg-white/10 cursor-pointer rounded-xl transition-colors" onclick="document.getElementById('searchInput').value='${p.name.replace(/'/g, "\\'")}'; document.getElementById('searchForm').submit();">
                                <img src="${p.image}" class="w-10 h-10 object-cover rounded-lg">
                                <div>
                                    <p class="text-sm font-bold text-white">${p.name}</p>
                                    <p class="text-[10px] text-purple-400 font-bold uppercase tracking-widest">${p.category}</p>
                                </div>
                            </div>
                        `;
                    });
                    suggestionsBox.classList.remove('hidden');
                } else {
                    suggestionsBox.classList.add('hidden');
                }
            });
            document.addEventListener('click', (e) => { if (!searchInput.contains(e.target)) suggestionsBox.classList.add('hidden'); });
        }

        updateCartUI();

        // Theme Toggle Script (Consistent with Home page)
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        
        if (localStorage.getItem('shop_theme') === 'light') {
            body.classList.add('light-mode');
            themeToggle.innerText = '🌞';
        }

        themeToggle.addEventListener('click', () => {
            body.classList.toggle('light-mode');
            const isLight = body.classList.contains('light-mode');
            localStorage.setItem('shop_theme', isLight ? 'light' : 'dark');
            themeToggle.innerText = isLight ? '🌞' : '🌙';
            if (typeof showToast === 'function') {
                showToast(isLight ? "☀ Light Mode Enabled" : "🌙 Dark Mode Enabled");
            }
        });
    </script>
</body>
</html>
