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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- CSS Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- JS Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #553476 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .earnings-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .clicks-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .conversion-card {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .sidebar-active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .notification-dot {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.7;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .progress-bar {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .festival-banner {
            background: linear-gradient(45deg, #ff6b6b, #feca57, #48dbfb, #ff9ff3);
            background-size: 400% 400%;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .bounce-animation {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-10px);
            }

            60% {
                transform: translateY(-5px);
            }
        }

        .slide-in-left {
            animation: slideInLeft 0.3s ease-out;
        }

        @keyframes slideInLeft {
            from {
                transform: translateX(-100%);
            }

            to {
                transform: translateX(0);
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Mobile Header -->
        <div
            class="lg:hidden fixed top-0 left-0 right-0 bg-white shadow-lg z-50 px-4 py-3 flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center">
                <div
                    class="w-8 h-8 bg-gradient-to-r from-purple-400 to-pink-500 rounded-lg flex items-center justify-center mr-2">
                    <span class="text-white font-bold">S</span>
                </div>
                <span class="font-bold text-gray-800">Aff Pro</span>
            </div>

            <!-- Right Side: Menu Button + Avatar -->
            <div class="flex items-center space-x-3">
                <!-- Menu Button -->
                <button id="mobileMenuBtn" class="p-2 rounded-lg hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- User Avatar with Dropdown -->
                <div class="relative">
                    <button id="userMenuBtn"
                        class="w-8 h-8 rounded-full overflow-hidden focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar))
                            <img src="{{ Storage::url('avatars/' . $user->avatar) }}"
                                alt="Avatar của {{ $user->fullname }}" class="w-full h-full object-cover">
                        @else
                            <div
                                class="w-8 h-8 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-bold text-sm">
                                    {{ mb_substr($user->fullname, 0, 1) }}
                                </span>
                            </div>
                        @endif
                    </button>

                    <!-- User Dropdown Menu -->
                    <div id="userDropdown"
                        class="hidden absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                        <div class="px-4 py-3 border-b border-gray-200">
                            <div class="mb-2">

                                <p class="font-semibold text-gray-800 text-sm break-words">Tên: {{ $user->fullname }}
                                </p>
                            </div>
                            <div>

                                <p class="text-sm text-gray-600 break-all">Email:
                                    {{ $user->email ?? 'affiliate@example.com' }}</p>
                            </div>
                        </div>
                        <div class="py-2">
                            <a href="{{ url('/adminaff/account_aff') }}"
                                class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <span class="mr-3">👤</span>
                                Hồ sơ cá nhân
                            </a>
                            <hr class="my-2">
                            <a href="#" class="flex items-center px-4 py-2 text-red-600 hover:bg-red-50"
                                onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                                <span class="mr-3">🚪</span>
                                Đăng xuất
                            </a>

                            <form id="logout-form-mobile" action="{{ route('logoutaff') }}" method="POST"
                                class="hidden">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Overlay -->
        <div id="mobileOverlay" class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden"></div>

        <!-- Sidebar -->
        <div id="sidebar"
            class="w-64 bg-white shadow-xl lg:relative fixed inset-y-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
            <!-- Close Button for Mobile -->
            <div class="lg:hidden flex justify-end p-4">
                <button id="closeSidebarBtn" class="p-2 rounded-lg hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="p-6 lg:pt-6 pt-0">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-purple-400 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-white font-bold text-lg">S</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Aff Pro</h2>
                        <p class="text-gray-600 text-sm">Dashboard</p>
                    </div>
                </div>
            </div>


            <nav class="mt-6">
                <a href="{{ url('/adminaff') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 {{ request()->is('adminaff') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">🏠</span>
                    <span class="font-semibold">Tổng quan</span>
                </a>
                <a href="{{ url('/adminaff/allproducts') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 {{ request()->is('adminaff/allproducts') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">📦</span>
                    <span class="font-semibold">Danh sách sản phẩm</span>
                </a>

                <a href="{{ url('adminaff/allproductstiktok') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 {{ request()->is('adminaff/allproductstiktok') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">📱</span>
                    <span class="font-semibold">Sản phẩm Tiktok</span>
                </a>
                <a href="{{ url('/adminaff/allproductsshopee') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 {{ request()->is('adminaff/allproductsshopee') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">🛒</span>
                    <span class="font-semibold">Sản phẩm Shopee</span>
                </a>
                <a href="{{ url('/adminaff/allproductsdaily') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 {{ request()->is('adminaff/allproductsdaily') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">🏬</span>
                    <span class="font-semibold">Sản phẩm đại lý</span>
                </a>
                <a href="{{ url('/adminaff/account_aff') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 mt-2 hover:bg-gray-200 cursor-pointer select-none {{ request()->is('adminaff/account_aff') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">👤</span>
                   <span class="font-semibold">Tài khoản</span>
                </a>
                @if (session()->has('impersonate'))
                    <div class="bg-yellow-100 text-yellow-800 p-2 text-center">
                        Bạn đang đăng nhập với tư cách <b>{{ Auth::user()->fullname }}</b>
                        <a href="{{ route('admin.stopImpersonate') }}" class="ml-2 underline font-semibold">
                            Quay lại Admin tổng
                        </a>
                    </div>
                @endif


            </nav>

            <!-- User Profile -->
            <div class="absolute bottom-0 w-64 p-6 border-t border-gray-200 hidden lg:block">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full overflow-hidden mr-3">
                        @if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar))
                            <img src="{{ Storage::url('avatars/' . $user->avatar) }}"
                                alt="Avatar của {{ $user->fullname }}" class="w-full h-full object-cover">
                        @else
                            <div
                                class="w-10 h-10 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-bold">
                                    {{ mb_substr($user->fullname, 0, 1) }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">{{ $user->fullname }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto lg:pt-0 pt-16">
            @yield('main_aff')
        </div>
    </div>

    <script>
        // Mobile menu functionality
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');

        // Toggle mobile menu with slide animation
        mobileMenuBtn.addEventListener('click', function() {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('slide-in-left');
            mobileOverlay.classList.remove('hidden');
        });

        // Close mobile menu with X button
        closeSidebarBtn.addEventListener('click', function() {
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('slide-in-left');
            mobileOverlay.classList.add('hidden');
        });

        // Close mobile menu when clicking overlay
        mobileOverlay.addEventListener('click', function() {
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('slide-in-left');
            mobileOverlay.classList.add('hidden');
        });

        // Toggle user dropdown
        userMenuBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                userDropdown.classList.add('hidden');
            }
        });

        // Close mobile menu when clicking on menu items
        const menuItems = sidebar.querySelectorAll('a');
        menuItems.forEach(item => {
            item.addEventListener('click', function() {
                if (window.innerWidth < 1024) {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('slide-in-left');
                    mobileOverlay.classList.add('hidden');
                }
            });
        });
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML =
                        "window.__CF$cv$params={r:'97099f7a44436bdf',t:'MTc1NTQzODQ0My4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
                    b.getElementsByTagName('head')[0].appendChild(d)
                }
            }
            if (document.body) {
                var a = document.createElement('iframe');
                a.height = 1;
                a.width = 1;
                a.style.position = 'absolute';
                a.style.top = 0;
                a.style.left = 0;
                a.style.border = 'none';
                a.style.visibility = 'hidden';
                document.body.appendChild(a);
                if ('loading' !== document.readyState) c();
                else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
                else {
                    var e = document.onreadystatechange || function() {};
                    document.onreadystatechange = function(b) {
                        e(b);
                        'loading' !== document.readyState && (document.onreadystatechange = e, c())
                    }
                }
            }
        })();
    </script>
</body>

</html>
