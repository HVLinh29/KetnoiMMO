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
    </style>
</head>

<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-xl">
            <div class="p-6">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-purple-400 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-white font-bold text-lg">S</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Spa Pro</h2>
                        <p class="text-gray-600 text-sm">Dashboard</p>
                    </div>
                </div>
            </div>


            <nav class="mt-6">
                <a href="{{ url('/adminspa') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 {{ request()->is('adminspa') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">📊</span>
                    <span class="font-semibold">Tổng quan</span>
                </a>

                <a href="{{ url('/spa/alldichvu') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 mt-2 hover:bg-gray-200 cursor-pointer select-none {{ request()->is('spa/alldichvu') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">🛎️</span>
                    <span>Dịch vụ</span>
                </a>
                <a href="{{ url('/spa/allspa') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 mt-2 hover:bg-gray-200 cursor-pointer select-none {{ request()->is('spa/addspa') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">➕</span>
                    <span>Danh sách spa</span>
                </a>
                <a href="{{ url('/spa/allbooking') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 mt-2 hover:bg-gray-200 cursor-pointer select-none {{ request()->is('spa/allbooking') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">📅</span>
                    <span>Booking</span>
                </a>
                <a href="{{ url('/spa/taikhoan') }}"
                    class="flex items-center px-6 py-3 rounded-r-full mr-4 mt-2 hover:bg-gray-200 cursor-pointer select-none {{ request()->is('spa/taikhoan') ? 'sidebar-active' : '' }}">
                    <span class="text-xl mr-3">👤</span>
                    <span>Tài khoản</span>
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
            <div class="absolute bottom-0 w-64 p-6 border-t border-gray-200">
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
        <div class="flex-1 overflow-auto">
            @yield('main_spa')
        </div>
    </div>

</body>

</html>
