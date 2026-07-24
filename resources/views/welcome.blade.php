<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Renc – Ayden Luxury Car Rental in Italy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        .goog-te-banner-frame.skiptranslate { display: none !important; }
        body { top: 0px !important; }
        .goog-te-gadget { display: none !important; }
        .goog-te-menu-frame, .goog-te-balloon-frame { display: none !important; }

        .lang-dropdown {
            position: absolute; top: 100%; right: 0; margin-top: 10px;
            background: #1A1A18; border-radius: 16px; overflow: hidden;
            min-width: 200px; opacity: 0; visibility: hidden;
            transform: translateY(-10px); transition: all 0.25s ease;
            box-shadow: 0 15px 35px -10px rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.08); z-index: 1000;
        }
        .lang-dropdown.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .lang-option {
            padding: 12px 18px; cursor: pointer; font-size: 13px;
            transition: all 0.2s; display: flex; align-items: center;
            gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .lang-option:last-child { border-bottom: none; }
        .lang-option:hover { background: #C8A97E20; color: #C8A97E; }
        .lang-flag { font-size: 20px; width: 28px; }
        .lang-name { flex: 1; font-size: 13px; }
        .lang-arrow { transition: transform 0.2s; }
        .lang-btn.active .lang-arrow { transform: rotate(180deg); }

        .search-dropdown {
            position: absolute; top: 100%; right: 0; margin-top: 10px;
            background: #1A1A18; border-radius: 16px; padding: 16px;
            min-width: 280px; opacity: 0; visibility: hidden;
            transform: translateY(-10px); transition: all 0.25s ease;
            box-shadow: 0 15px 35px -10px rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.08); z-index: 1000;
        }
        .search-dropdown.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .search-input {
            width: 100%; padding: 10px 12px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2); border-radius: 40px;
            color: #F5F2EE; font-size: 14px; outline: none;
        }
        .search-input:focus { border-color: #C8A97E; }
        .search-input::placeholder { color: rgba(245,242,238,0.5); }

        .profile-dropdown {
            position: absolute; top: 100%; right: 0; margin-top: 10px;
            background: #1A1A18; border-radius: 16px; overflow: hidden;
            min-width: 160px; opacity: 0; visibility: hidden;
            transform: translateY(-10px); transition: all 0.25s ease;
            box-shadow: 0 15px 35px -10px rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.08); z-index: 1000;
        }
        .profile-dropdown.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .profile-option {
            padding: 12px 18px; cursor: pointer; font-size: 14px;
            transition: all 0.2s; display: flex; align-items: center;
            gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .profile-option:last-child { border-bottom: none; }
        .profile-option:hover { background: #C8A97E20; color: #C8A97E; }

        .hero-bg {
            background: linear-gradient(to right, rgba(0,0,0,.75) 25%, rgba(0,0,0,.2) 70%),
                        url('{{ asset("images/image1.jpg") }}') center/cover no-repeat;
        }
        .hero-car {
            position: absolute; bottom: 60px; left: 52%;
            transform: translateX(-35%); width: 70%; max-width: 900px;
            animation: floatCar 5s ease-in-out infinite;
        }
        @keyframes floatCar {
            0%, 100% { transform: translateX(-38%) translateY(0); }
            50% { transform: translateX(-38%) translateY(-10px); }
        }
        .carousel-slide { display: none; flex-direction: column; }
        .carousel-slide.active { display: flex; }

        .showcase-thumb {
            cursor: pointer; transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .showcase-thumb.active { border-color: #C8A97E; transform: scale(1.05); }
        .showcase-thumb:hover { transform: scale(1.05); }
        .spec-card {
            background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);
            border-radius: 12px; padding: 12px 16px; text-align: center;
        }
        .location-card {
            background: rgba(255,255,255,0.03); backdrop-filter: blur(10px);
            border-radius: 20px; transition: all 0.3s ease;
        }
        .location-card:hover { background: rgba(255,255,255,0.08); transform: translateY(-5px); }
        .footer-link { transition: color 0.3s ease; }
        .footer-link:hover { color: #C8A97E; }
        .social-icon { transition: all 0.3s ease; }
        .social-icon:hover { transform: translateY(-3px); filter: brightness(1.2); }

        .mobile-menu {
            position: fixed; top: 70px; left: 0; right: 0;
            background: rgba(13,13,13,0.95); backdrop-filter: blur(10px);
            padding: 20px; transform: translateX(-100%);
            transition: transform 0.3s ease; z-index: 40;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .mobile-menu.open { transform: translateX(0); }
        .menu-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5); z-index: 35; display: none;
        }
        .menu-overlay.open { display: block; }

        @media (max-width: 768px) {
            .desktop-nav { display: none; }
            .mobile-nav-btn { display: flex; }
            .hero-car { width: 85%; bottom: 30px; }
            .booking-bar-grid { grid-template-columns: 1fr !important; gap: 12px !important; }
            .booking-bar-grid > div { border: none !important; padding: 8px 12px !important; border-bottom: 1px solid #e5e7eb !important; }
            .booking-bar-grid button { margin-top: 8px; }
        }
        @media (min-width: 769px) {
            .desktop-nav { display: flex; }
            .mobile-nav-btn { display: none; }
            .mobile-menu { display: none; }
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#C8A97E', 'gold-lt': '#E8D5B5',
                        dark: '#0D0D0D', dark2: '#1A1A18', cream: '#F5F2EE',
                    },
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans: ['Jost', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-dark text-cream font-sans overflow-x-hidden">

{{-- ══════════ NAVIGATION ══════════ --}}
<nav class="fixed top-0 left-0 right-0 z-50 h-[70px] flex items-center justify-between px-4 sm:px-10"
     style="background: linear-gradient(to bottom, rgba(0,0,0,.55), transparent)">

    <ul class="desktop-nav gap-8 list-none">
        <li><a href="#" class="text-cream text-xs tracking-widest uppercase opacity-85 hover:opacity-100 transition-opacity no-underline">About</a></li>
        <li><a href="{{ route('client.cars.index') }}" class="text-cream text-xs tracking-widest uppercase opacity-85 hover:opacity-100 transition-opacity no-underline">Vehicles ▾</a></li>
        <li><a href="#booking" class="text-cream text-xs tracking-widest uppercase opacity-85 hover:opacity-100 transition-opacity no-underline">Booking</a></li>
        <li><a href="#locations" class="text-cream text-xs tracking-widest uppercase opacity-85 hover:opacity-100 transition-opacity no-underline">Contacts</a></li>
    </ul>

    <button id="mobileMenuBtn" class="mobile-nav-btn text-cream focus:outline-none z-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <span class="absolute left-1/2 -translate-x-1/2 font-serif font-light text-[1.2rem] sm:text-[1.7rem] tracking-[.25em] uppercase text-cream whitespace-nowrap">renc</span>

    <div class="flex items-center gap-2 sm:gap-4">
        {{-- Search --}}
        <div class="relative">
            <button id="searchBtn" class="w-[30px] h-[30px] sm:w-[34px] sm:h-[34px] border border-white/30 rounded-full flex items-center justify-center cursor-pointer hover:border-gold transition-colors">
                <svg class="w-4 h-4 text-cream" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </button>
            <div id="searchDropdown" class="search-dropdown">
                <input type="text" id="searchInput" class="search-input" placeholder="Search cars… (ex: Ferrari, BMW)">
            </div>
        </div>

        {{-- Language --}}
        <div class="relative">
            <div id="langBtn" class="lang-btn flex items-center gap-1 sm:gap-2 bg-white/10 border border-white/20 rounded-full px-2 sm:px-4 py-1 text-xs sm:text-sm text-cream cursor-pointer hover:bg-white/15 transition-all">
                <span id="selectedLangFlag">🇬🇧</span>
                <span id="selectedLangName" class="hidden sm:inline">English</span>
                <svg class="lang-arrow w-3 h-3 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
            <div id="langDropdown" class="lang-dropdown">
                <div class="lang-option" data-lang="en"    data-flag="🇬🇧" data-name="English">  <span class="lang-flag">🇬🇧</span><span class="lang-name">English</span></div>
                <div class="lang-option" data-lang="fr"    data-flag="🇫🇷" data-name="Français"> <span class="lang-flag">🇫🇷</span><span class="lang-name">Français</span></div>
                <div class="lang-option" data-lang="ar"    data-flag="🇸🇦" data-name="العربية">  <span class="lang-flag">🇸🇦</span><span class="lang-name">العربية</span></div>
                <div class="lang-option" data-lang="it"    data-flag="🇮🇹" data-name="Italiano"> <span class="lang-flag">🇮🇹</span><span class="lang-name">Italiano</span></div>
                <div class="lang-option" data-lang="de"    data-flag="🇩🇪" data-name="Deutsch">  <span class="lang-flag">🇩🇪</span><span class="lang-name">Deutsch</span></div>
                <div class="lang-option" data-lang="es"    data-flag="🇪🇸" data-name="Español">  <span class="lang-flag">🇪🇸</span><span class="lang-name">Español</span></div>
                <div class="lang-option" data-lang="ru"    data-flag="🇷🇺" data-name="Русский">  <span class="lang-flag">🇷🇺</span><span class="lang-name">Русский</span></div>
                <div class="lang-option" data-lang="zh-CN" data-flag="🇨🇳" data-name="中文">     <span class="lang-flag">🇨🇳</span><span class="lang-name">中文</span></div>
                <div class="lang-option" data-lang="ja"    data-flag="🇯🇵" data-name="日本語">   <span class="lang-flag">🇯🇵</span><span class="lang-name">日本語</span></div>
                <div class="lang-option" data-lang="ko"    data-flag="🇰🇷" data-name="한국어">   <span class="lang-flag">🇰🇷</span><span class="lang-name">한국어</span></div>
            </div>
        </div>

        {{-- Profile --}}
        <div class="relative">
            <button id="profileBtn" class="w-[30px] h-[30px] sm:w-[34px] sm:h-[34px] border border-white/30 rounded-full flex items-center justify-center cursor-pointer hover:border-gold transition-colors">
                <svg class="w-4 h-4 text-cream" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                </svg>
            </button>
            <div id="profileDropdown" class="profile-dropdown">
                <div class="profile-option" id="registerBtn">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>Sign Up</span>
                </div>
                <div class="profile-option" id="loginBtn">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    <span>Sign In</span>
                </div>
            </div>
        </div>
    </div>
</nav>

<div id="menuOverlay" class="menu-overlay"></div>
<div id="mobileMenu" class="mobile-menu">
    <ul class="flex flex-col gap-4">
        <li><a href="#" class="text-cream text-sm tracking-widest uppercase block py-2">About</a></li>
        <li><a href="{{ route('client.cars.index') }}" class="text-cream text-sm tracking-widest uppercase block py-2">Vehicles</a></li>
        <li><a href="#booking" class="text-cream text-sm tracking-widest uppercase block py-2">Booking</a></li>
        <li><a href="#locations" class="text-cream text-sm tracking-widest uppercase block py-2">Contacts</a></li>
    </ul>
</div>

{{-- ══════════ HERO ══════════ --}}
<section class="relative w-full h-screen min-h-[620px] overflow-hidden flex flex-col justify-end">
    <div class="hero-bg absolute inset-0"></div>

    <div class="absolute top-1/2 left-5 sm:left-11 -translate-y-1/2 z-10">
        <h1 class="font-serif font-light text-[clamp(1.8rem,6vw,3.8rem)] leading-[1.2] text-cream max-w-[90%] sm:max-w-[420px]">
            Ayden car<br>rental in Italy
        </h1>
        <a href="{{ route('client.cars.index') }}"
           class="mt-5 sm:mt-7 inline-block px-6 sm:px-8 py-2 sm:py-3 rounded-full bg-gold text-dark text-xs font-medium tracking-widest uppercase no-underline hover:bg-gold-lt hover:-translate-y-0.5 transition-all duration-200">
            Rent Now
        </a>
    </div>

    <img class="hero-car w-[85%] sm:w-[70%] drop-shadow-[0_30px_60px_rgba(0,0,0,0.6)] z-10"
         src="{{ asset('images/image.jpg') }}" alt="Luxury Car">

    <p class="absolute right-5 bottom-40 sm:right-10 sm:bottom-52 max-w-[180px] sm:max-w-[230px] text-[10px] sm:text-xs leading-relaxed text-cream/55 z-10 hidden sm:block">
        Experience the finest Italian automotive excellence. Drive the extraordinary.
    </p>

    {{-- ── Carousel Hero (voitures featured depuis DB) ── --}}
    <div class="absolute top-24 right-5 sm:right-10 w-[200px] sm:w-[230px] bg-cream/95 rounded-[14px] overflow-hidden shadow-lg z-20">
        <div class="relative overflow-hidden">

            @forelse($featuredCars as $i => $car)
            <div class="carousel-slide {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}">
                <img src="{{ $car->image }}" alt="{{ $car->full_name }}"
                     class="w-full h-[110px] sm:h-[130px] object-cover">
                <div class="px-3 pt-2 pb-3 bg-cream">
                    <div class="font-serif font-semibold text-lg sm:text-xl text-dark">
                        ${{ number_format($car->price_per_day, 0) }}<span class="text-xs font-normal">/day</span>
                    </div>
                    <div class="text-[0.65rem] sm:text-[.72rem] text-gray-500 mt-0.5 tracking-wide">
                        {{ $car->full_name }}
                    </div>
                </div>
            </div>
            @empty
            <div class="carousel-slide active" data-index="0">
                <div class="w-full h-[110px] sm:h-[130px] bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-400 text-xs">No featured cars</span>
                </div>
            </div>
            @endforelse

            <button id="nextSlide"
                    class="absolute right-2 bottom-2 w-[26px] h-[26px] sm:w-[30px] sm:h-[30px] rounded-full bg-dark text-cream text-sm flex items-center justify-center cursor-pointer hover:bg-gold transition-colors z-10">
                →
            </button>
        </div>
        <div class="flex justify-center gap-1.5 py-2 bg-cream">
            @foreach($featuredCars as $i => $car)
            <span class="dot w-1.5 h-1.5 rounded-full {{ $i === 0 ? 'bg-dark' : 'bg-gray-300' }} cursor-pointer transition-colors"
                  data-slide="{{ $i }}"></span>
            @endforeach
        </div>
    </div>

    {{-- ── Booking Tabs ── --}}
    <div class="absolute gap-x-2 bottom-[100px] sm:bottom-[130px] left-1/2 transform -translate-x-1/2 flex z-30">
        <button class="tab-btn px-4 sm:px-6 rounded-[8px] py-1 border border-gray-300 text-[10px] sm:text-xs tracking-wider cursor-pointer transition-all bg-dark text-cream border-dark active" data-tab="distance">Distance</button>
        <button class="tab-btn px-4 sm:px-6 rounded-[8px] py-1 border border-gray-300 text-[10px] sm:text-xs tracking-wider cursor-pointer transition-all bg-white text-gray-500" data-tab="hourly">Hourly</button>
    </div>

    {{-- ── Booking Bar ── --}}
    <div id="booking" class="absolute bottom-5 left-1/2 transform -translate-x-1/2 w-[95%] sm:w-[90%] lg:w-[80%] bg-white rounded-xl p-4 sm:p-5 shadow-lg z-20">
        <form action="{{ route('client.cars.index') }}" method="GET">
            <div class="booking-bar-grid grid grid-cols-1 md:grid-cols-[1fr_1fr_1fr_1fr_auto] gap-3 md:gap-4 items-center">
                <div class="px-3 py-2 border-b md:border-b-0 md:border-l md:border-r border-gray-200">
                    <label class="block text-[0.6rem] sm:text-[.68rem] tracking-widest uppercase text-gray-400 mb-1">Pick Up Address</label>
                    <input type="text" name="pickup" placeholder="From: address, airport, hotel…"
                           class="border-none outline-none font-sans text-[0.75rem] sm:text-[.82rem] text-dark bg-transparent w-full">
                </div>
                <div class="px-3 py-2 border-b md:border-b-0 md:border-r border-gray-200">
                    <label class="block text-[0.6rem] sm:text-[.68rem] tracking-widest uppercase text-gray-400 mb-1">Drop Off Address</label>
                    <input type="text" name="dropoff" placeholder="Destination…"
                           class="border-none outline-none font-sans text-[0.75rem] sm:text-[.82rem] text-dark bg-transparent w-full">
                </div>
                <div class="px-3 py-2 border-b md:border-b-0 md:border-r border-gray-200">
                    <label class="block text-[0.6rem] sm:text-[.68rem] tracking-widest uppercase text-gray-400 mb-1">Pick Up Date</label>
                    <input type="date" name="date" value="{{ now()->addDays(4)->format('Y-m-d') }}"
                           min="{{ now()->format('Y-m-d') }}"
                           class="border-none outline-none font-sans text-[0.75rem] sm:text-[.82rem] text-dark bg-transparent w-full">
                </div>
                <div class="px-3 py-2 border-b md:border-b-0 md:border-r border-gray-200">
                    <label class="block text-[0.6rem] sm:text-[.68rem] tracking-widest uppercase text-gray-400 mb-1">Pick Up Time</label>
                    <input type="time" name="time" value="00:25"
                           class="border-none outline-none font-sans text-[0.75rem] sm:text-[.82rem] text-dark bg-transparent w-full">
                </div>
                <button type="submit"
                        class="flex flex-row md:flex-col items-center justify-center gap-2 bg-gold border-none rounded-[14px] px-5 py-2 md:px-7 md:h-[62px] cursor-pointer font-sans text-[0.75rem] sm:text-[.8rem] font-medium tracking-wider text-dark hover:bg-gold-lt transition-colors">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    <span>Book Now</span>
                </button>
            </div>
        </form>
    </div>
</section>

{{-- ══════════ SHOWCASE SECTION (depuis DB – voitures sport) ══════════ --}}
@if($showcaseCars->isNotEmpty())
<section class="py-16 sm:py-20 px-5 sm:px-10 md:px-16 lg:px-24 bg-dark2 border-t border-gold/20">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            {{-- Image principale --}}
            <div class="relative">
                <div class="rounded-2xl overflow-hidden bg-gradient-to-br from-gray-800 to-gray-900 p-2">
                    <img id="mainCarImage"
                         src="{{ $showcaseCars->first()->image }}"
                         alt="{{ $showcaseCars->first()->full_name }}"
                         class="w-full h-auto rounded-xl object-cover">
                </div>
                <div class="absolute -bottom-4 -right-4 bg-gold/20 backdrop-blur rounded-full p-3 sm:p-4">
                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
            </div>

            {{-- Détails --}}
            <div>
                <div class="inline-block px-3 py-1 rounded-full bg-gold/20 text-gold text-[10px] sm:text-xs tracking-wider mb-3 sm:mb-4">PERFORMANCE</div>
                <h2 id="carTitle" class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-cream mb-2">
                    {{ $showcaseCars->first()->model }}
                </h2>
                <p class="text-gold text-xs sm:text-sm tracking-wide mb-4 sm:mb-6" id="carHpLabel">
                    {{ $showcaseCars->first()->horsepower }} HP / {{ round($showcaseCars->first()->horsepower * 0.7457) }} kW
                </p>

                <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-6 sm:mb-8">
                    <div class="spec-card p-3 sm:p-4">
                        <div class="text-gold text-xl sm:text-2xl font-bold" id="carPower">{{ $showcaseCars->first()->horsepower }}</div>
                        <div class="text-[10px] sm:text-xs text-cream/60">HP / Power</div>
                    </div>
                    <div class="spec-card p-3 sm:p-4">
                        <div class="text-gold text-xl sm:text-2xl font-bold" id="carAccel">{{ $showcaseCars->first()->acceleration }}</div>
                        <div class="text-[10px] sm:text-xs text-cream/60">seconds / 0-100 km/h</div>
                    </div>
                    <div class="spec-card p-3 sm:p-4">
                        <div class="text-gold text-xl sm:text-2xl font-bold" id="carPrice">${{ number_format($showcaseCars->first()->price_per_day, 0) }}</div>
                        <div class="text-[10px] sm:text-xs text-cream/60">per day</div>
                    </div>
                    <div class="spec-card p-3 sm:p-4">
                        <div class="text-gold text-xl sm:text-2xl font-bold" id="carDrive">{{ $showcaseCars->first()->drive_type ?? 'RWD' }}</div>
                        <div class="text-[10px] sm:text-xs text-cream/60">Drive type</div>
                    </div>
                </div>

                <a href="{{ route('client.cars.index') }}"
                   class="px-5 sm:px-8 py-2 sm:py-3 rounded-full bg-transparent border border-gold text-gold text-xs sm:text-sm tracking-wide hover:bg-gold hover:text-dark transition-all duration-300 flex items-center gap-2 group w-fit">
                    <span>View Full Gallery</span>
                    <svg class="w-3 h-3 sm:w-4 sm:h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>

        {{-- Thumbnails --}}
        <div class="mt-12 sm:mt-16">
            <h3 class="text-center text-cream/50 text-xs sm:text-sm tracking-wider mb-4 sm:mb-6">CHOOSE YOUR MODEL</h3>
            <div class="flex flex-wrap justify-center gap-3 sm:gap-4">
                @foreach($showcaseCars as $i => $car)
                <div class="showcase-thumb w-24 sm:w-32 text-center cursor-pointer {{ $i === 0 ? 'active' : '' }}"
                     data-index="{{ $i }}"
                     data-image="{{ $car->image }}"
                     data-title="{{ $car->model }}"
                     data-power="{{ $car->horsepower }}"
                     data-accel="{{ $car->acceleration }}"
                     data-price="{{ number_format($car->price_per_day, 0) }}"
                     data-drive="{{ $car->drive_type ?? 'RWD' }}"
                     data-kw="{{ round($car->horsepower * 0.7457) }}">
                    <div class="rounded-xl overflow-hidden mb-1 sm:mb-2">
                        <img src="{{ $car->image }}" alt="{{ $car->full_name }}"
                             class="w-full h-16 sm:h-20 object-cover">
                    </div>
                    <p class="text-[10px] sm:text-xs text-cream/80">{{ $car->model }}</p>
                    <p class="text-[10px] sm:text-xs text-gold">{{ $car->horsepower }} HP</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ══════════ TREND VEHICLES (depuis DB, filtrables en JS) ══════════ --}}
<section class="py-16 sm:py-20 px-5 sm:px-10 md:px-16 lg:px-24 bg-dark">
    <div class="max-w-7xl mx-auto">
        <h2 class="font-serif text-3xl sm:text-4xl md:text-5xl font-light text-gold mb-8 sm:mb-12 text-center md:text-left">
            Trend vehicles
        </h2>

        {{-- Filtre catégories --}}
        <div class="flex flex-wrap gap-2 mb-8">
            <button class="filter-btn active px-4 py-1.5 rounded-full text-xs tracking-wider border border-gold bg-gold text-dark" data-filter="all">All</button>
            <button class="filter-btn px-4 py-1.5 rounded-full text-xs tracking-wider border border-gold/40 text-cream/60 hover:border-gold hover:text-gold transition-all" data-filter="sport">Sport</button>
            <button class="filter-btn px-4 py-1.5 rounded-full text-xs tracking-wider border border-gold/40 text-cream/60 hover:border-gold hover:text-gold transition-all" data-filter="luxury">Luxury</button>
            <button class="filter-btn px-4 py-1.5 rounded-full text-xs tracking-wider border border-gold/40 text-cream/60 hover:border-gold hover:text-gold transition-all" data-filter="suv">SUV</button>
            <button class="filter-btn px-4 py-1.5 rounded-full text-xs tracking-wider border border-gold/40 text-cream/60 hover:border-gold hover:text-gold transition-all" data-filter="sedan">Sedan</button>
        </div>

        <div id="vehiclesGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8">
            @forelse($trendCars as $car)
            <div class="vehicle-card bg-cream/5 rounded-2xl overflow-hidden hover:transform hover:-translate-y-2 transition-all duration-300"
                 data-name="{{ strtolower($car->brand . ' ' . $car->model) }}"
                 data-category="{{ $car->category }}">
                <img src="{{ $car->image }}" alt="{{ $car->full_name }}"
                     class="w-full h-40 sm:h-48 object-cover">
                <div class="p-4 sm:p-5">
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="font-serif text-lg sm:text-xl font-semibold text-cream">{{ $car->full_name }}</h3>
                        @if($car->horsepower)
                        <span class="text-[10px] text-gold/70 border border-gold/20 rounded-full px-2 py-0.5">{{ $car->horsepower }} HP</span>
                        @endif
                    </div>
                    <p class="text-cream/40 text-xs mb-2 capitalize">{{ $car->category }} · {{ $car->fuel }}</p>
                    <p class="text-gold text-base sm:text-lg font-medium mb-3 sm:mb-4">
                        ${{ number_format($car->price_per_day, 0) }}<span class="text-xs sm:text-sm text-cream/50">/day</span>
                    </p>
                    <a href="{{ route('client.cars.show', $car) }}"
                       class="block w-full py-2 rounded-full border border-gold text-gold text-xs sm:text-sm font-medium tracking-wide hover:bg-gold hover:text-dark transition-all duration-300 text-center">
                        Book Now
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center text-cream/50 py-10">
                No vehicles available at the moment.
            </div>
            @endforelse
        </div>

        <div id="noResults" class="text-center text-cream/50 py-10 hidden">
            No vehicles found. Try another search.
        </div>
    </div>
</section>

{{-- ══════════ LOCATION ══════════ --}}
<section id="locations" class="py-16 sm:py-20 px-5 sm:px-10 md:px-16 lg:px-24 bg-dark2">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-10 sm:mb-12">
            <span class="text-gold text-xs sm:text-sm tracking-widest uppercase mb-2 block">Our Locations</span>
            <h2 class="font-serif text-3xl sm:text-4xl md:text-5xl font-light text-cream">Where to Find Us</h2>
            <div class="w-16 sm:w-20 h-0.5 bg-gold mx-auto mt-3 sm:mt-4"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
            @foreach([
                ['city'=>'Milan','address'=>'Via Montenapoleone, 12','zip'=>'20121 Milano MI','phone'=>'+39 02 1234 5678'],
                ['city'=>'Rome','address'=>'Via Veneto, 45','zip'=>'00187 Roma RM','phone'=>'+39 06 2345 6789'],
                ['city'=>'Florence','address'=>'Via Tornabuoni, 8','zip'=>'50123 Firenze FI','phone'=>'+39 055 3456 7890'],
                ['city'=>'Venice','address'=>'Calle Larga XXII Marzo, 15','zip'=>'30124 Venezia VE','phone'=>'+39 041 4567 8901'],
            ] as $loc)
            <div class="location-card p-5 sm:p-6 text-center">
                <div class="w-14 h-14 sm:w-16 sm:h-16 mx-auto mb-3 sm:mb-4 rounded-full bg-gold/10 flex items-center justify-center">
                    <svg class="w-7 h-7 sm:w-8 sm:h-8 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg sm:text-xl font-semibold text-cream mb-2">{{ $loc['city'] }}</h3>
                <p class="text-cream/60 text-xs sm:text-sm">{{ $loc['address'] }}<br>{{ $loc['zip'] }}, Italy</p>
                <p class="text-gold text-xs mt-3">{{ $loc['phone'] }}</p>
            </div>
            @endforeach
        </div>

        <div class="mt-10 sm:mt-12 rounded-2xl overflow-hidden border border-gold/20">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1808610.389514753!2d9.622057!3d44.505311!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x12d4fe5f4b8b8b8b%3A0x0!2sItaly!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s"
                    width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

{{-- ══════════ FOOTER ══════════ --}}
<footer class="bg-dark border-t border-gold/20 pt-12 sm:pt-16 pb-6 sm:pb-8 px-5 sm:px-10 md:px-16 lg:px-24">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 mb-10 sm:mb-12">
            <div>
                <span class="font-serif font-light text-xl sm:text-2xl tracking-[.25em] uppercase text-cream">renc</span>
                <p class="text-cream/50 text-xs sm:text-sm mt-3 sm:mt-4 leading-relaxed">Luxury car rental in Italy. Experience the finest Italian automotive excellence with our premium fleet.</p>
                <div class="flex gap-3 sm:gap-4 mt-5 sm:mt-6">
                    @foreach(['facebook','google','linkedin','twitter'] as $social)
                    <a href="#" class="social-icon w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-gold group transition-all">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 text-cream group-hover:text-dark" fill="currentColor" viewBox="0 0 24 24">
                            @if($social === 'facebook')
                            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                            @elseif($social === 'google')
                            <path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"/>
                            @elseif($social === 'linkedin')
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            @else
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 0021.968-11.86c0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            @endif
                        </svg>
                    </a>
                    @endforeach
                </div>
            </div>
            <div>
                <h4 class="font-serif text-base sm:text-lg font-semibold text-cream mb-3 sm:mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="footer-link text-cream/50 text-xs sm:text-sm hover:text-gold">About Us</a></li>
                    <li><a href="{{ route('client.cars.index') }}" class="footer-link text-cream/50 text-xs sm:text-sm hover:text-gold">Our Fleet</a></li>
                    <li><a href="#" class="footer-link text-cream/50 text-xs sm:text-sm hover:text-gold">How It Works</a></li>
                    <li><a href="#" class="footer-link text-cream/50 text-xs sm:text-sm hover:text-gold">Blog</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-serif text-base sm:text-lg font-semibold text-cream mb-3 sm:mb-4">Services</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="footer-link text-cream/50 text-xs sm:text-sm hover:text-gold">Luxury Rentals</a></li>
                    <li><a href="#" class="footer-link text-cream/50 text-xs sm:text-sm hover:text-gold">Corporate Events</a></li>
                    <li><a href="#" class="footer-link text-cream/50 text-xs sm:text-sm hover:text-gold">Wedding Cars</a></li>
                    <li><a href="#" class="footer-link text-cream/50 text-xs sm:text-sm hover:text-gold">Airport Transfer</a></li>
                    <li><a href="#" class="footer-link text-cream/50 text-xs sm:text-sm hover:text-gold">Chauffeur Service</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-serif text-base sm:text-lg font-semibold text-cream mb-3 sm:mb-4">Contact Info</h4>
                <ul class="space-y-3">
                    <li class="flex items-start gap-2 sm:gap-3 text-cream/50 text-xs sm:text-sm">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 text-gold mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Via Montenapoleone, 12 Milan, Italy</span>
                    </li>
                    <li class="flex items-center gap-2 sm:gap-3 text-cream/50 text-xs sm:text-sm">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>+39 02 1234 5678</span>
                    </li>
                    <li class="flex items-center gap-2 sm:gap-3 text-cream/50 text-xs sm:text-sm">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>info@renc.com</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="pt-6 sm:pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-cream/40 text-[10px] sm:text-xs">&copy; {{ date('Y') }} Renc Luxury Car Rental. All rights reserved.</p>
            <div class="flex gap-4 sm:gap-6">
                <a href="#" class="text-cream/40 text-[10px] sm:text-xs hover:text-gold">Privacy Policy</a>
                <a href="#" class="text-cream/40 text-[10px] sm:text-xs hover:text-gold">Terms of Service</a>
                <a href="#" class="text-cream/40 text-[10px] sm:text-xs hover:text-gold">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>

<div id="google_translate_element" style="display: none;"></div>

<script>
// ======================== CAROUSEL HERO ========================
(function() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots   = document.querySelectorAll('.dot');
    if (!slides.length) return;
    let current = 0;

    function goTo(n) {
        slides[current].classList.remove('active');
        if (dots[current]) { dots[current].classList.remove('bg-dark'); dots[current].classList.add('bg-gray-300'); }
        current = (n + slides.length) % slides.length;
        slides[current].classList.add('active');
        if (dots[current]) { dots[current].classList.add('bg-dark'); dots[current].classList.remove('bg-gray-300'); }
    }

    document.getElementById('nextSlide')?.addEventListener('click', () => goTo(current + 1));
    dots.forEach(d => d.addEventListener('click', () => goTo(+d.dataset.slide)));
    setInterval(() => goTo(current + 1), 4000);
})();

// ======================== TABS BOOKING ========================
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('bg-dark', 'text-cream', 'border-dark');
            b.classList.add('bg-white', 'text-gray-500', 'border-gray-300');
        });
        btn.classList.add('bg-dark', 'text-cream', 'border-dark');
        btn.classList.remove('bg-white', 'text-gray-500', 'border-gray-300');
    });
});

// ======================== SHOWCASE SELECTOR ========================
const mainImage  = document.getElementById('mainCarImage');
const carTitle   = document.getElementById('carTitle');
const carPower   = document.getElementById('carPower');
const carAccel   = document.getElementById('carAccel');
const carPrice   = document.getElementById('carPrice');
const carDrive   = document.getElementById('carDrive');
const carHpLabel = document.getElementById('carHpLabel');
const thumbs     = document.querySelectorAll('.showcase-thumb');

function updateCar(index) {
    const thumb = document.querySelector(`.showcase-thumb[data-index="${index}"]`);
    if (!thumb) return;
    if (mainImage) mainImage.src = thumb.dataset.image;
    if (carTitle)   carTitle.textContent  = thumb.dataset.title;
    if (carPower)   carPower.textContent  = thumb.dataset.power;
    if (carAccel)   carAccel.textContent  = thumb.dataset.accel;
    if (carPrice)   carPrice.textContent  = '$' + thumb.dataset.price;
    if (carDrive)   carDrive.textContent  = thumb.dataset.drive;
    if (carHpLabel) carHpLabel.textContent = thumb.dataset.power + ' HP / ' + thumb.dataset.kw + ' kW';
    thumbs.forEach((t, i) => i === index ? t.classList.add('active') : t.classList.remove('active'));
}
thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => updateCar(i)));

// ======================== SEARCH + FILTRE CATÉGORIES ========================
const searchInput   = document.getElementById('searchInput');
const filterBtns    = document.querySelectorAll('.filter-btn');
const vehicleCards  = document.querySelectorAll('.vehicle-card');
const noResultsDiv  = document.getElementById('noResults');
let activeFilter = 'all';
let searchText   = '';

function applyFilters() {
    let visible = 0;
    vehicleCards.forEach(card => {
        const matchSearch   = card.dataset.name.includes(searchText.toLowerCase());
        const matchCategory = activeFilter === 'all' || card.dataset.category === activeFilter;
        const show = matchSearch && matchCategory;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    noResultsDiv.classList.toggle('hidden', visible > 0);
}

searchInput?.addEventListener('input', e => { searchText = e.target.value; applyFilters(); });

filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        filterBtns.forEach(b => {
            b.classList.remove('active', 'bg-gold', 'text-dark');
            b.classList.add('text-cream/60', 'border-gold/40');
        });
        btn.classList.add('active', 'bg-gold', 'text-dark');
        btn.classList.remove('text-cream/60', 'border-gold/40');
        activeFilter = btn.dataset.filter;
        applyFilters();
    });
});

// ======================== LANGUAGE SELECTOR ========================
const langBtn          = document.getElementById('langBtn');
const langDropdown     = document.getElementById('langDropdown');
const selectedLangFlag = document.getElementById('selectedLangFlag');
const selectedLangName = document.getElementById('selectedLangName');

langBtn?.addEventListener('click', e => { e.stopPropagation(); langDropdown.classList.toggle('show'); langBtn.classList.toggle('active'); });
document.addEventListener('click', e => {
    if (!langBtn?.contains(e.target) && !langDropdown?.contains(e.target)) {
        langDropdown?.classList.remove('show');
        langBtn?.classList.remove('active');
    }
});

// ======================== SEARCH DROPDOWN ========================
const searchBtn      = document.getElementById('searchBtn');
const searchDropdown = document.getElementById('searchDropdown');
searchBtn?.addEventListener('click', e => { e.stopPropagation(); searchDropdown.classList.toggle('show'); });
searchDropdown?.addEventListener('click', e => e.stopPropagation());
document.addEventListener('click', e => {
    if (!searchBtn?.contains(e.target) && !searchDropdown?.contains(e.target))
        searchDropdown?.classList.remove('show');
});

// ======================== PROFILE DROPDOWN ========================
const profileBtn      = document.getElementById('profileBtn');
const profileDropdown = document.getElementById('profileDropdown');
profileBtn?.addEventListener('click', e => { e.stopPropagation(); profileDropdown.classList.toggle('show'); });
document.addEventListener('click', e => {
    if (!profileBtn?.contains(e.target) && !profileDropdown?.contains(e.target))
        profileDropdown?.classList.remove('show');
});

// ======================== GOOGLE TRANSLATE ========================
function loadGoogleTranslate() {
    var script = document.createElement('script');
    script.src = 'https://translate.google.com/translate_a/element.js?cb=initGoogleTranslate';
    script.async = true;
    document.head.appendChild(script);
}
window.initGoogleTranslate = function() {
    new google.translate.TranslateElement({ pageLanguage: 'en', includedLanguages: 'en,fr,ar,it,de,es,pt,ru,zh-CN,ja,ko', layout: google.translate.TranslateElement.InlineLayout.SIMPLE }, 'google_translate_element');
};
function changeLanguage(langCode) {
    var select = document.querySelector('.goog-te-combo');
    if (select) { select.value = langCode; select.dispatchEvent(new Event('change')); }
    else {
        var check = setInterval(() => {
            var el = document.querySelector('.goog-te-combo');
            if (el) { el.value = langCode; el.dispatchEvent(new Event('change')); clearInterval(check); }
        }, 100);
    }
}
document.querySelectorAll('.lang-option').forEach(opt => {
    opt.addEventListener('click', e => {
        e.stopPropagation();
        selectedLangFlag.textContent = opt.dataset.flag;
        selectedLangName.textContent = opt.dataset.name;
        changeLanguage(opt.dataset.lang);
        langDropdown.classList.remove('show');
        langBtn.classList.remove('active');
    });
});
loadGoogleTranslate();

// ======================== MOBILE MENU ========================
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
const mobileMenu    = document.getElementById('mobileMenu');
const menuOverlay   = document.getElementById('menuOverlay');
mobileMenuBtn?.addEventListener('click', () => {
    mobileMenu.classList.toggle('open');
    menuOverlay.classList.toggle('open');
    document.body.style.overflow = mobileMenu.classList.contains('open') ? 'hidden' : '';
});
menuOverlay?.addEventListener('click', () => {
    mobileMenu.classList.remove('open');
    menuOverlay.classList.remove('open');
    document.body.style.overflow = '';
});

// ======================== AUTH REDIRECTS ========================
document.getElementById('registerBtn')?.addEventListener('click', () => window.location.href = '{{ route("register") }}');
document.getElementById('loginBtn')?.addEventListener('click',    () => window.location.href = '{{ route("login") }}');
</script>
</body>
</html>
