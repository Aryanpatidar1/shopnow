<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ShopNow') }} - Authentication</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #050505; color: white; margin: 0; overflow-x: hidden; }
        .glass-panel { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.08); box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.6); }
        .input-glass { background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(255, 255, 255, 0.1); color: white; transition: all 0.3s ease; }
        .input-glass:focus { border-color: #ec4899; box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.15); outline: none; background: rgba(0, 0, 0, 0.6); }
        .btn-gradient { background: linear-gradient(135deg, #7c3aed, #ec4899); transition: all 0.3s ease; }
        .btn-gradient:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 15px 25px -10px rgba(236, 72, 153, 0.5); }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center relative selection:bg-pink-500 selection:text-white">
    <!-- background image and animated floating glow -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564" class="absolute inset-0 w-full h-full object-cover opacity-[0.15]" alt="background">
        <div class="absolute inset-0 bg-gradient-to-b from-[#050505]/40 via-[#050505]/80 to-[#050505]"></div>
        <div class="absolute top-[-15%] left-[-10%] w-[700px] h-[700px] bg-purple-600/30 blur-[150px] rounded-full animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-5%] w-[600px] h-[600px] bg-pink-600/20 blur-[140px] rounded-full animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <div class="w-full max-w-[440px] px-8 py-10 glass-panel rounded-[2rem] relative z-10 mx-4 my-8">
        <div class="text-center mb-10">
            <a href="/" class="text-4xl font-black tracking-tighter inline-block mb-2 text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400 hover:scale-105 transition-transform duration-300">ShopNow</a>
            <p class="text-gray-400 text-sm font-medium">Welcome back! Please enter your details.</p>
        </div>
        
        {{ $slot }}
    </div>
</body>
</html>
