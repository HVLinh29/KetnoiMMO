<!DOCTYPE html>
<html lang="vi">
<head>
   
   <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $seoData->meta_title ?? 'Tên mặc định' }}</title>

    <meta name="description" content="{{ $seoData->meta_description ?? '' }}">
    <meta name="keywords" content="{{ $seoData->meta_keywords ?? '' }}">
    <!-- Meta Robots -->
    <meta name="robots" content="noindex, nofollow">


    <meta name="author" content="{{ $seoData->author ?? '' }}">

    <!-- Canonical -->
    <link rel="canonical" href="{{ $seoData->canonical ?? request()->fullUrl() }}">
    <!-- Open Graph -->
    <meta property="og:title" content="{{ $seoData->og_title ?? '' }}">
    <meta property="og:description" content="{{ $seoData->og_description ?? '' }}">
    <meta property="og:image" content="{{ asset('storage/' . ($seoData->og_image ?? 'avatars/logo.png')) }}">
    <meta property="og:url" content="{{ $seoData->og_url ?? request()->fullUrl() }}">
    <meta property="og:type" content="{{ $seoData->og_type ?? 'website' }}">
    <meta property="og:site_name" content="{{ $seoData->og_site_name ?? '' }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="{{ $seoData->twitter_card ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $seoData->twitter_title ?? '' }}">
    <meta name="twitter:description" content="{{ $seoData->twitter_description ?? '' }}">
    <meta name="twitter:image" content="{{ asset('storage/' . ($seoData->twitter_image ?? 'avatars/logo.png')) }}">
    <!-- Theme Color (Mobile Browsers) -->
    <meta name="theme-color" content="{{ $seoData->theme_color ?? '' }}">
    <!-- Favicon -->
<link rel="icon" href="{{ asset('storage/avatars/logo.png') }}" type="image/x-icon">

  

    <!-- SCHEMA JSON -->
    @if (!empty($seoData->scheme))
        <script type="application/ld+json">{!! $seoData->scheme !!}</script>
    @endif
    @if (!empty($seoData->scheme1))
        <script type="application/ld+json">{!! $seoData->scheme1 !!}</script>
    @endif
    @if (!empty($seoData->scheme2))
        <script type="application/ld+json">{!! $seoData->scheme2 !!}</script>
    @endif
    @if (!empty($seoData->scheme3))
        <script type="application/ld+json">{!! $seoData->scheme3 !!}</script>
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
       
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .counter { font-size: 2.5rem; font-weight: 700; }
        .service-card { background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%); }
        .animate-scroll {
            animation: scroll 30s linear infinite;
        }
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-scroll:hover {
            animation-play-state: paused;
        }
        .hidden { display: none; }
        .modal-overlay {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-orange-50 to-pink-50">
    <!-- Header -->
    @include('nav')

    <!-- Main Content -->
<main id="mainContent" style="padding-top: 50px;">
    @yield('main')
</main>

   <!-- Book modal -->
      @include('bookmodal')
   <!-- Footer -->
      @include('footer')
    <script>
        // Page navigation functions
        function showHome() {
            hideAllPages();
            document.getElementById('homePage').classList.remove('hidden');
        }

        function showSpaList() {
            hideAllPages();
            document.getElementById('spaListPage').classList.remove('hidden');
        }

        function showDentalList() {
            hideAllPages();
            document.getElementById('dentalListPage').classList.remove('hidden');
        }

        function showSpaDetail(id) {
            hideAllPages();
            document.getElementById('spaDetailPage').classList.remove('hidden');
        }

        function showDentalDetail(id) {
            hideAllPages();
            document.getElementById('dentalDetailPage').classList.remove('hidden');
        }

        
        function showPartner() {
            showHome();
            document.getElementById('partner').scrollIntoView({ behavior: 'smooth' });
        }

        function hideAllPages() {
            document.getElementById('homePage').classList.add('hidden');
            document.getElementById('spaListPage').classList.add('hidden');
            document.getElementById('dentalListPage').classList.add('hidden');
            document.getElementById('spaDetailPage').classList.add('hidden');
            document.getElementById('dentalDetailPage').classList.add('hidden');
        }

        // Modal functions
        function openBookingModal(serviceName) {
            document.getElementById('bookingModal').classList.remove('hidden');
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').classList.add('hidden');
        }

        function openPartnerForm(type) {
            document.getElementById('partnerForm').classList.remove('hidden');
            document.getElementById('partnerType').value = type;
        }

        // Counter animation
        function animateCounter(id, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                document.getElementById(id).textContent = Math.floor(current).toLocaleString();
            }, 20);
        }

        // Initialize counters when page loads
        window.addEventListener('load', () => {
            animateCounter('customers', 50000);
            animateCounter('spas', 250);
            animateCounter('dentals', 180);
            animateCounter('products', 5000);
        });
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'96c153a0c38540fc',t:'MTc1NDY4MDM2MS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
