@extends('layout')
@section('main')
    <!-- Home Page -->
    <div id="homePage">
        <!-- Hero Banner -->
        <section class="bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900 py-20 relative overflow-hidden">
            <!-- Background Animation Effects -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20 animate-pulse"></div>
            <div class="absolute top-0 left-0 w-full h-full">
                <div class="absolute top-20 left-20 w-32 h-32 bg-yellow-400/20 rounded-full animate-bounce"></div>
                <div class="absolute top-40 right-32 w-24 h-24 bg-pink-400/20 rounded-full animate-pulse"></div>
                <div class="absolute bottom-32 left-1/4 w-20 h-20 bg-blue-400/20 rounded-full animate-bounce delay-1000">
                </div>
                <div class="absolute bottom-20 right-1/3 w-28 h-28 bg-green-400/20 rounded-full animate-pulse delay-500">
                </div>
            </div>

            <div class="container mx-auto px-4 text-center relative z-10">
                <!-- Badge HOT -->
                <div class="inline-block mb-8">
                    <span
                        class="bg-gradient-to-r from-yellow-400 to-orange-500 text-black px-4 sm:px-8 py-3 rounded-full text-sm sm:text-lg font-black animate-pulse shadow-2xl whitespace-nowrap">
                        🔥 #1 VIỆT NAM - 1 TRIỆU+ NGƯỜI DÙNG
                    </span>
                </div>

                <h1 class="text-4xl sm:text-6xl md:text-8xl font-black text-white mb-8 leading-tight drop-shadow-2xl">
                    🌟 TÌM NGAY<br />
                    <span
                        class="bg-gradient-to-r from-yellow-400 via-pink-500 to-cyan-400 bg-clip-text text-transparent animate-pulse text-3xl sm:text-5xl md:text-7xl">
                        SPA • NHA KHOA<br class="sm:hidden" />• AFFILIATE
                    </span>
                </h1>

                <div class="max-w-6xl mx-auto mb-12">
                    <p class="text-3xl text-yellow-300 mb-6 font-bold drop-shadow-lg animate-bounce">
                        💎 Nền tảng kết nối KHỦNG nhất Việt Nam!
                    </p>
                    <p class="text-xl text-white mb-8 font-semibold max-w-4xl mx-auto">
                        🎯 Tìm spa làm đẹp gần nhà • 🦷 Nha khoa uy tín giá tốt • 💰 Sản phẩm affiliate hoa hồng cao • 🚀 Cơ
                        hội kiếm tiền không giới hạn
                    </p>

                    <!-- Search Bar siêu nổi bật -->
                    <div
                        class="bg-white/95 backdrop-blur-sm rounded-3xl p-8 shadow-2xl max-w-5xl mx-auto mb-12 border-4 border-yellow-400">
                        <h3 class="text-3xl font-black text-gray-800 mb-8">🔍 BẠN ĐANG TÌM GÌ?</h3>
                        <div class="grid md:grid-cols-4 gap-4">
                            <a href="#spa"
                                class="bg-gradient-to-r from-pink-500 to-rose-500 text-white px-8 py-6 rounded-2xl font-bold text-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105 animate-pulse block text-center">
                                🌸 TÌM SPA LÀM ĐẸP
                            </a>
                            <a href="#dental"
                                class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-8 py-6 rounded-2xl font-bold text-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105 animate-pulse block text-center">
                                🦷 TÌM NHA KHOA
                            </a>
                            <a href="#affiliate"
                                class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-8 py-6 rounded-2xl font-bold text-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105 animate-pulse block text-center">
                                💰 TÌM SẢN PHẨM AFFILIATE
                            </a>
                            <a href="#combo"
                                class="bg-gradient-to-r from-purple-500 to-indigo-500 text-white px-8 py-6 rounded-2xl font-bold text-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105 animate-pulse block text-center">
                                👑 COMBO SPA + NHA KHOA
                            </a>
                        </div>
                        <p class="text-sm text-gray-600 mt-6 font-semibold">
                            ⚡ Kết quả ngay lập tức • 🎁 Ưu đãi độc quyền • 🏆 Đánh giá thật từ khách hàng
                        </p>
                    </div>

                    <!-- Stats siêu ấn tượng -->
                    <div class="grid md:grid-cols-4 gap-6 mt-12">
                        <!-- Card Spa -->
                        <div
                            class="relative bg-gradient-to-br from-pink-500 to-rose-600 p-1 rounded-3xl shadow-2xl transform hover:scale-110 transition-all duration-500">
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-pink-400 to-rose-500 rounded-3xl blur opacity-75 animate-pulse">
                            </div>
                            <div class="relative bg-white p-6 rounded-2xl text-center">
                                <div
                                    class="absolute -top-4 -right-4 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold animate-bounce">
                                    🔥 HOT
                                </div>
                                <i class="fas fa-spa text-pink-500 text-5xl mb-4 animate-pulse"></i>
                                <h3
                                    class="text-3xl font-black bg-gradient-to-r from-pink-600 to-rose-600 bg-clip-text text-transparent mb-2">
                                    2,500+</h3>
                                <p class="font-bold text-gray-800 text-lg">SPA LÀM ĐẸP</p>
                                <p class="text-sm text-gray-600 font-semibold">🌟 Uy tín • 💎 Giá tốt • 📍 Gần nhà</p>
                                <div class="mt-4 space-y-2">
                                    <span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-xs font-bold block">✨
                                        Chăm sóc da chuyên nghiệp</span>
                                    <span
                                        class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-bold block">💆‍♀️
                                        Massage thư giãn</span>
                                    <span
                                        class="bg-rose-100 text-rose-700 px-3 py-1 rounded-full text-xs font-bold block">🎁
                                        Ưu đãi đến 50%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Nha Khoa -->
                        <div
                            class="relative bg-gradient-to-br from-blue-500 to-cyan-600 p-1 rounded-3xl shadow-2xl transform hover:scale-110 transition-all duration-500">
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-blue-400 to-cyan-500 rounded-3xl blur opacity-75 animate-pulse">
                            </div>
                            <div class="relative bg-white p-6 rounded-2xl text-center">
                                <div
                                    class="absolute -top-4 -right-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold animate-bounce">
                                    ⭐ TOP
                                </div>
                                <i class="fas fa-tooth text-blue-500 text-5xl mb-4 animate-pulse"></i>
                                <h3
                                    class="text-3xl font-black bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent mb-2">
                                    1,800+</h3>
                                <p class="font-bold text-gray-800 text-lg">NHA KHOA UY TÍN</p>
                                <p class="text-sm text-gray-600 font-semibold">🏥 Chuyên nghiệp • 👨‍⚕️ Bác sĩ giỏi • 💰 Giá
                                    hợp lý</p>
                                <div class="mt-4 space-y-2">
                                    <span
                                        class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold block">🦷
                                        Niềng răng invisalign</span>
                                    <span class="bg-cyan-100 text-cyan-700 px-3 py-1 rounded-full text-xs font-bold block">✨
                                        Tẩy trắng răng</span>
                                    <span
                                        class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold block">🎁
                                        Khám miễn phí</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Affiliate -->
                        <div
                            class="relative bg-gradient-to-br from-orange-500 to-red-600 p-1 rounded-3xl shadow-2xl transform hover:scale-110 transition-all duration-500">
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-orange-400 to-red-500 rounded-3xl blur opacity-75 animate-pulse">
                            </div>
                            <div class="relative bg-white p-6 rounded-2xl text-center">
                                <div
                                    class="absolute -top-4 -right-4 bg-yellow-500 text-black px-3 py-1 rounded-full text-xs font-bold animate-bounce">
                                    💰 KHỦNG
                                </div>
                                <i class="fas fa-money-bill-wave text-orange-500 text-5xl mb-4 animate-pulse"></i>
                                <h3
                                    class="text-3xl font-black bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent mb-2">
                                    50,000+</h3>
                                <p class="font-bold text-gray-800 text-lg">SẢN PHẨM AFFILIATE</p>
                                <p class="text-sm text-gray-600 font-semibold">💎 Hoa hồng cao • 🚀 Bán dễ • 📈 Thu nhập ổn
                                    định</p>
                                <div class="mt-4 space-y-2">
                                    <span
                                        class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold block">🛍️
                                        Shopee, Tiki, Lazada</span>
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold block">💰
                                        Hoa hồng 20-50%</span>
                                    <span
                                        class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold block">🎯
                                        Link riêng cho bạn</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Combo VIP -->
                        <div
                            class="relative bg-gradient-to-br from-purple-500 to-indigo-600 p-1 rounded-3xl shadow-2xl transform hover:scale-110 transition-all duration-500">
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-3xl blur opacity-75 animate-pulse">
                            </div>
                            <div class="relative bg-white p-6 rounded-2xl text-center">
                                <div
                                    class="absolute -top-4 -right-4 bg-purple-500 text-white px-3 py-1 rounded-full text-xs font-bold animate-bounce">
                                    👑 VIP
                                </div>
                                <div class="flex justify-center items-center mb-4">
                                    <i class="fas fa-spa text-pink-500 text-3xl animate-pulse"></i>
                                    <i class="fas fa-plus text-purple-500 text-xl mx-2"></i>
                                    <i class="fas fa-tooth text-blue-500 text-3xl animate-pulse"></i>
                                </div>
                                <h3
                                    class="text-2xl font-black bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent mb-2">
                                    COMBO</h3>
                                <p class="font-bold text-gray-800 text-lg">SPA + NHA KHOA</p>
                                <p class="text-sm text-gray-600 font-semibold">🏆 Ưu đãi VIP • 💎 Tiết kiệm 70% • 🎁 Quà
                                    tặng</p>
                                <div class="mt-4 space-y-2">
                                    <span
                                        class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-bold block">🌟
                                        Gói combo siêu hấp dẫn</span>
                                    <span
                                        class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold block">👑
                                        Ưu tiên tối đa</span>
                                    <span
                                        class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-xs font-bold block">💎
                                        Hỗ trợ đặc biệt</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonials nhanh -->
                    <div class="mt-16 grid md:grid-cols-2 gap-6">
                        <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/20">
                            <p class="text-white font-semibold mb-2">💬 "Tìm được spa gần nhà, giá rẻ, chất lượng tuyệt
                                vời!"</p>
                            <p class="text-yellow-300 text-sm">- Chị Mai, Hà Nội ⭐⭐⭐⭐⭐</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/20">
                            <p class="text-white font-semibold mb-2">💬 "Làm affiliate kiếm được 15 triệu/tháng, quá tuyệt!"
                            </p>
                            <p class="text-yellow-300 text-sm">- Anh Tuấn, TP.HCM ⭐⭐⭐⭐⭐</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Affiliate Section -->

        <section id="affiliate"
            class="py-20 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 relative overflow-hidden">
            <!-- Background decoration -->
            <div class="absolute inset-0 opacity-10">
                <div
                    class="absolute top-10 left-10 w-72 h-72 bg-gradient-to-r from-purple-400 to-pink-400 rounded-full mix-blend-multiply filter blur-xl animate-pulse">
                </div>
                <div
                    class="absolute top-40 right-10 w-72 h-72 bg-gradient-to-r from-yellow-400 to-red-400 rounded-full mix-blend-multiply filter blur-xl animate-pulse animation-delay-2000">
                </div>
                <div
                    class="absolute bottom-10 left-1/2 w-72 h-72 bg-gradient-to-r from-blue-400 to-green-400 rounded-full mix-blend-multiply filter blur-xl animate-pulse animation-delay-4000">
                </div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <!-- Enhanced Header -->
                <div class="text-center mb-16">
                    <div
                        class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-orange-400 to-pink-500 rounded-full mb-6 shadow-2xl">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                            </path>
                        </svg>
                    </div>
                    <h2
                        class="text-3xl md:text-4xl lg:text-5xl font-extrabold bg-gradient-to-r from-purple-600 via-pink-600 to-orange-500 bg-clip-text text-transparent mb-6">
                        💰 Kiếm Tiền Affiliate Dễ Dàng
                    </h2>
                    <p class="text-gray-700 text-lg md:text-xl max-w-4xl mx-auto leading-relaxed mb-8">
                        🚀 <strong>Thu nhập thụ động lên đến 50% hoa hồng</strong> - Hàng nghìn sản phẩm hot trend đang chờ
                        bạn khám phá!
                    </p>

                    <!-- Benefits highlight -->
                    <div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto mb-12">
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-white/20">
                            <div class="text-3xl mb-3">⚡</div>
                            <h3 class="font-bold text-lg text-gray-800 mb-2">Kiếm Tiền Ngay</h3>
                            <p class="text-gray-600 text-sm">Bắt đầu kiếm tiền trong 24h đầu tiên</p>
                        </div>
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-white/20">
                            <div class="text-3xl mb-3">🎯</div>
                            <h3 class="font-bold text-lg text-gray-800 mb-2">Hoa Hồng Cao</h3>
                            <p class="text-gray-600 text-sm">Lên đến 50% cho mỗi đơn hàng thành công</p>
                        </div>
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-white/20">
                            <div class="text-3xl mb-3">🔥</div>
                            <h3 class="font-bold text-lg text-gray-800 mb-2">Sản Phẩm Hot</h3>
                            <p class="text-gray-600 text-sm">Hàng nghìn sản phẩm trending dễ bán</p>
                        </div>
                    </div>
                </div>

                <style>
                    @keyframes scroll {
                        0% {
                            transform: translateX(0);
                        }

                        100% {
                            transform: translateX(-50%);
                        }
                    }

                    .animate-scroll {
                        animation: scroll 25s linear infinite;
                    }

                    .animate-scroll:hover {
                        animation-play-state: paused;
                    }

                    .card-hover {
                        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                        cursor: pointer;
                        position: relative;
                    }

                    .card-hover:hover {
                        transform: translateY(-15px) scale(1.05) rotate(1deg);
                        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.3);
                        z-index: 10;
                    }

                    .card-hover:hover::before {
                        content: '';
                        position: absolute;
                        inset: -2px;
                        background: linear-gradient(45deg, rgba(255, 255, 255, 0.3), transparent, rgba(255, 255, 255, 0.3));
                        border-radius: inherit;
                        z-index: -1;
                        animation: shimmer 2s infinite;
                    }

                    @keyframes shimmer {
                        0% {
                            background-position: -200% 0;
                        }

                        100% {
                            background-position: 200% 0;
                        }
                    }

                    .gradient-0 {
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    }

                    .gradient-1 {
                        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                    }

                    .gradient-2 {
                        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
                    }

                    .gradient-3 {
                        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
                    }

                    .gradient-4 {
                        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
                    }

                    .gradient-5 {
                        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
                    }

                    .gradient-6 {
                        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
                    }

                    .gradient-7 {
                        background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
                    }

                    .gradient-8 {
                        background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
                    }

                    .gradient-9 {
                        background: linear-gradient(135deg, #fad0c4 0%, #ffd1ff 100%);
                    }

                    .arrow-btn {
                        transition: all 0.3s ease;
                        backdrop-filter: blur(10px);
                    }

                    .arrow-btn:hover {
                        transform: scale(1.15);
                        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
                    }

                    .scroll-container {
                        transition: transform 0.3s ease;
                    }

                    .pulse-ring {
                        animation: pulse-ring 2s cubic-bezier(0.455, 0.03, 0.515, 0.955) infinite;
                    }

                    @keyframes pulse-ring {
                        0% {
                            transform: scale(0.8);
                            opacity: 1;
                        }

                        80%,
                        100% {
                            transform: scale(1.2);
                            opacity: 0;
                        }
                    }

                    .scrollbar-hide {
                        -ms-overflow-style: none;
                        scrollbar-width: none;
                    }

                    .scrollbar-hide::-webkit-scrollbar {
                        display: none;
                    }

                    .scroll-container.active {
                        user-select: none;
                    }

                    @keyframes mega-pulse {

                        0%,
                        100% {
                            transform: scale(1);
                        }

                        50% {
                            transform: scale(1.05);
                        }
                    }

                    @keyframes rainbow {
                        0% {
                            filter: hue-rotate(0deg);
                        }

                        100% {
                            filter: hue-rotate(360deg);
                        }
                    }

                    .mega-cta {
                        animation: mega-pulse 2s infinite;
                    }

                    .rainbow-border {
                        animation: rainbow 3s linear infinite;
                    }
                </style>

                <script>
                    // Drag scroll functionality
                    let isDown = false;
                    let startX;
                    let scrollLeft;

                    document.addEventListener('DOMContentLoaded', function() {
                        const slider = document.querySelector('.scroll-container');

                        slider.addEventListener('mousedown', (e) => {
                            isDown = true;
                            slider.classList.add('active');
                            startX = e.pageX - slider.offsetLeft;
                            scrollLeft = slider.scrollLeft;
                            slider.style.cursor = 'grabbing';
                        });

                        slider.addEventListener('mouseleave', () => {
                            isDown = false;
                            slider.classList.remove('active');
                            slider.style.cursor = 'grab';
                        });

                        slider.addEventListener('mouseup', () => {
                            isDown = false;
                            slider.classList.remove('active');
                            slider.style.cursor = 'grab';
                        });

                        slider.addEventListener('mousemove', (e) => {
                            if (!isDown) return;
                            e.preventDefault();
                            const x = e.pageX - slider.offsetLeft;
                            const walk = (x - startX) * 2;
                            slider.scrollLeft = scrollLeft - walk;
                        });

                        // Touch events for mobile
                        slider.addEventListener('touchstart', (e) => {
                            startX = e.touches[0].pageX - slider.offsetLeft;
                            scrollLeft = slider.scrollLeft;
                        });

                        slider.addEventListener('touchmove', (e) => {
                            const x = e.touches[0].pageX - slider.offsetLeft;
                            const walk = (x - startX) * 2;
                            slider.scrollLeft = scrollLeft - walk;
                        });
                    });
                </script>

                <div class="mb-12 relative">
                    <!-- Drag instruction -->
                    <div class="text-center mb-6">
                        <p class="text-gray-600 font-medium flex items-center justify-center gap-2 text-sm md:text-base">
                            <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                            </svg>
                            Kéo trái phải để xem thêm danh mục
                            <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </p>
                    </div>

                    <div class="flex space-x-4 md:space-x-8 scroll-container overflow-x-auto scrollbar-hide pb-4"
                        style="cursor: grab; scroll-behavior: smooth;">
                        @foreach ($categories as $category)
                            @php
                                $gradientClass = 'gradient-' . $loop->index % 10;
                                $isLightGradient = in_array($loop->index % 10, [5, 6, 7, 9]);
                                $textColor = $isLightGradient ? 'text-gray-800' : 'text-white';
                                $descColor = $isLightGradient ? 'text-gray-700' : 'text-white text-opacity-90';
                                $saleColor = $isLightGradient
                                    ? 'text-gray-800 bg-white bg-opacity-80'
                                    : 'text-white bg-white bg-opacity-25';
                            @endphp
                            <div
                                class="{{ $gradientClass }} p-6 md:p-8 rounded-3xl shadow-2xl card-hover text-center min-w-[280px] md:min-w-[320px] {{ $textColor }} relative overflow-hidden border-2 border-white/30 transform hover:rotate-1 transition-all duration-500">
                                <!-- Enhanced decorative elements -->
                                <div
                                    class="absolute top-0 right-0 w-16 h-16 md:w-24 md:h-24 bg-white/15 rounded-full -mr-8 md:-mr-12 -mt-8 md:-mt-12 animate-pulse">
                                </div>
                                <div
                                    class="absolute bottom-0 left-0 w-12 h-12 md:w-20 md:h-20 bg-white/15 rounded-full -ml-6 md:-ml-10 -mb-6 md:-mb-10 animate-pulse animation-delay-1000">
                                </div>
                                <div
                                    class="absolute top-1/2 left-0 w-2 h-12 md:h-16 bg-white/20 rounded-r-full -ml-1 transform -translate-y-1/2">
                                </div>
                                <div
                                    class="absolute top-1/2 right-0 w-2 h-12 md:h-16 bg-white/20 rounded-l-full -mr-1 transform -translate-y-1/2">
                                </div>

                                <!-- Enhanced Icon container -->
                                <div class="relative mb-4 md:mb-6">
                                    <div
                                        class="w-20 h-20 md:w-24 md:h-24 mx-auto bg-white {{ $isLightGradient ? 'bg-opacity-60' : 'bg-opacity-25' }} rounded-full flex items-center justify-center backdrop-blur-sm shadow-xl border border-white/30">
                                        @if ($category->image)
                                            <img src="{{ asset('storage/' . $category->image) }}"
                                                alt="{{ $category->name }}"
                                                class="w-10 h-10 md:w-14 md:h-14 object-contain rounded-full">
                                        @else
                                            <img src="{{ asset('images/default-category.png') }}" alt="No image"
                                                class="w-10 h-10 md:w-14 md:h-14 object-contain rounded-full">
                                        @endif
                                    </div>
                                    <!-- Pulse ring effect -->
                                    <div
                                        class="absolute inset-0 w-20 h-20 md:w-24 md:h-24 mx-auto bg-white/20 rounded-full pulse-ring">
                                    </div>
                                </div>

                                <!-- Enhanced content -->
                                <h4 class="font-bold text-xl md:text-2xl mb-3 md:mb-4 leading-tight">{{ $category->name }}
                                </h4>
                                <p class="text-sm {{ $descColor }} mb-4 md:mb-6 leading-relaxed">
                                    {{ $category->description }}</p>

                                @if ($category->sale)
                                    <div class="mb-3 md:mb-4">
                                        <span
                                            class="inline-block {{ $saleColor }} px-4 md:px-6 py-2 md:py-3 rounded-full text-xs md:text-sm font-bold backdrop-blur-sm shadow-lg border border-white/30">
                                            🔥 {{ $category->sale }}
                                        </span>
                                    </div>
                                @endif

                                {{-- <!-- Call to action -->
                                <div class="mt-4 md:mt-6">
                                    <span class="text-xs {{ $descColor }} font-medium">👆 Click để khám phá
                                        ngay!</span>
                                </div> --}}
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Clean & Attractive Call to Action -->
                <div
                    class="text-center bg-white/90 backdrop-blur-sm rounded-3xl p-6 md:p-12 shadow-2xl border-2 border-orange-200 relative overflow-hidden">
                    <!-- Background decoration -->
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-orange-400/20 via-pink-500/20 to-purple-600/20 animate-pulse">
                    </div>

                    <div class="relative z-10">
                        <!-- Clean header -->
                        <div class="text-center mb-8">
                            <h3 class="text-2xl md:text-4xl font-bold text-gray-800 mb-4 leading-tight">
                                🎯 Sẵn Sàng Kiếm Tiền?
                            </h3>
                            <p class="text-gray-700 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                                Hơn <strong>10,000+ sản phẩm</strong> đang chờ bạn khám phá!
                                Từ làm đẹp, sức khỏe đến công nghệ - tất cả đều có hoa hồng hấp dẫn.
                            </p>
                        </div>

                        <!-- Main CTA Button with MEGA effects - RESPONSIVE -->
                        <div class="relative mb-8">
                            <!-- Multiple pulsing ring effects -->
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-orange-400 to-pink-500 rounded-full animate-ping opacity-30 scale-110">
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-orange-400 to-pink-500 rounded-full animate-pulse opacity-40 scale-105">
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-yellow-400 to-red-500 rounded-full animate-ping opacity-20 scale-125 animation-delay-500">
                            </div>

                            <button onclick="window.location.href='{{ url('/san-pham') }}'"
                                class="mega-cta group relative bg-gradient-to-r from-orange-500 via-pink-500 to-purple-600 text-white px-6 py-4 md:px-16 md:py-6 rounded-full text-base md:text-xl lg:text-2xl font-black shadow-2xl hover:shadow-3xl transition-all duration-300 transform hover:scale-110 overflow-hidden border-4 border-yellow-300 rainbow-border w-full max-w-lg mx-auto block">
                                <!-- Shimmer effect -->
                                <span
                                    class="absolute inset-0 bg-gradient-to-r from-transparent via-white/40 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></span>

                                <!-- Hover background -->
                                <span
                                    class="absolute inset-0 bg-gradient-to-r from-yellow-400 via-orange-400 to-red-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>

                                <span class="relative flex items-center justify-center text-center">
                                    <svg class="w-5 h-5 md:w-8 md:h-8 mr-2 md:mr-3 group-hover:animate-spin"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                    <span class="hidden sm:inline">🚀 KHÁM PHÁ NGAY 10,000+ SẢN PHẨM 🚀</span>
                                    <span class="sm:hidden">🚀 KHÁM PHÁ NGAY 🚀</span>
                                </span>
                            </button>
                        </div>

                        <!-- Clean social proof -->
                        <div class="text-center space-y-4">
                            <div class="flex flex-wrap justify-center gap-2 md:gap-4 text-xs md:text-sm">
                                <span
                                    class="bg-green-500 text-white px-3 py-2 md:px-4 md:py-2 rounded-full font-bold shadow-lg">
                                    ✅ 50,000+ người tham gia
                                </span>
                                <span
                                    class="bg-blue-500 text-white px-3 py-2 md:px-4 md:py-2 rounded-full font-bold shadow-lg">
                                    ⭐ Đánh giá 4.9/5
                                </span>
                                <span
                                    class="bg-purple-500 text-white px-3 py-2 md:px-4 md:py-2 rounded-full font-bold shadow-lg">
                                    💰 Thu nhập cao
                                </span>
                            </div>

                            <div
                                class="flex justify-center items-center gap-2 md:gap-3 text-green-600 font-bold text-sm md:text-lg">
                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                100% Miễn phí - Bảo mật tuyệt đối
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Spa Section -->
        <section id="spa" class="py-20 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Dịch vụ Spa</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Tìm kiếm và kết nối với những spa uy tín nhất gần
                        bạn
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-12 items-center mb-12">
                    <div class="text-center">
                        <div class="w-64 h-64 mx-auto mb-6 rounded-full overflow-hidden shadow-2xl">
                            <div
                                class="w-full h-full bg-gradient-to-br from-pink-200 to-orange-200 flex items-center justify-center">
                                <i class="fas fa-spa text-6xl text-pink-500"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Chuyên gia spa hàng đầu</h3>
                        <p class="text-gray-600">Đội ngũ chuyên viên giàu kinh nghiệm</p>
                    </div>

                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Đối tác spa uy tín</h3>
                        <div class="grid grid-cols-2 gap-4 mb-8">
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-leaf text-green-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Spa Thiên Nhiên</h4>
                                <p class="text-sm text-gray-600">Liệu pháp tự nhiên</p>
                            </div>
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-gem text-purple-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Luxury Spa</h4>
                                <p class="text-sm text-gray-600">Dịch vụ cao cấp</p>
                            </div>
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-hands text-blue-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Massage Therapy</h4>
                                <p class="text-sm text-gray-600">Thư giãn toàn diện</p>
                            </div>
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-user-friends text-pink-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Couple Spa</h4>
                                <p class="text-sm text-gray-600">Dành cho cặp đôi</p>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6">
                            Chúng tôi kết nối bạn với những spa uy tín nhất, cung cấp dịch vụ chăm sóc sức khỏe và sắc đẹp
                            chuyên nghiệp.
                            Từ massage thư giãn đến các liệu pháp làm đẹp hiện đại.
                        </p>
                        <button onclick="showSpaList()"
                            class="bg-gradient-to-r from-pink-400 to-orange-400 text-white px-8 py-3 rounded-full hover:shadow-lg transition-all">
                            <i class="fas fa-search mr-2"></i>Tìm spa gần bạn
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dental Section -->
        <section id="dental" class="py-20 bg-gradient-to-br from-blue-50 to-cyan-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Dịch vụ Nha Khoa</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Kết nối với các phòng khám nha khoa uy tín và chuyên
                        nghiệp</p>
                </div>

                <div class="grid md:grid-cols-2 gap-12 items-center mb-12">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Phòng khám đối tác</h3>
                        <div class="grid grid-cols-2 gap-4 mb-8">
                            <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-tooth text-blue-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Nha Khoa Smile</h4>
                                <p class="text-sm text-gray-600">Chuyên niềng răng</p>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-user-md text-green-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Dental Care</h4>
                                <p class="text-sm text-gray-600">Tổng quát nha khoa</p>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-star text-yellow-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Premium Dental</h4>
                                <p class="text-sm text-gray-600">Dịch vụ cao cấp</p>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-child text-purple-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Kids Dental</h4>
                                <p class="text-sm text-gray-600">Nha khoa trẻ em</p>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6">
                            Mạng lưới phòng khám nha khoa uy tín với đội ngũ bác sĩ giàu kinh nghiệm,
                            trang thiết bị hiện đại và dịch vụ chăm sóc răng miệng toàn diện.
                        </p>
                        <button onclick="showDentalList()"
                            class="bg-gradient-to-r from-blue-400 to-cyan-400 text-white px-8 py-3 rounded-full hover:shadow-lg transition-all">
                            <i class="fas fa-search mr-2"></i>Tìm nha khoa gần bạn
                        </button>
                    </div>

                    <div class="text-center">
                        <div class="w-64 h-64 mx-auto mb-6 rounded-full overflow-hidden shadow-2xl">
                            <div
                                class="w-full h-full bg-gradient-to-br from-blue-200 to-cyan-200 flex items-center justify-center">
                                <i class="fas fa-user-md text-6xl text-blue-500"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Bác sĩ chuyên khoa</h3>
                        <p class="text-gray-600">Đội ngũ bác sĩ nha khoa hàng đầu</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Combo Spa & Nha khoa Section -->
        <section id="combo" class="py-20 bg-gradient-to-br from-purple-50 to-indigo-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Combo Spa & Nha khoa</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Trung tâm chăm sóc toàn diện - Cả sức khỏe răng
                        miệng
                        và sắc đẹp tại một nơi</p>
                </div>

                <div class="grid md:grid-cols-2 gap-12 items-center mb-12">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Trung tâm đa dịch vụ</h3>
                        <div class="grid grid-cols-2 gap-4 mb-8">
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-teeth-open text-indigo-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Nha khoa thẩm mỹ</h4>
                                <p class="text-sm text-gray-600">Răng đẹp tự nhiên</p>
                            </div>
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-magic text-purple-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Spa làm đẹp</h4>
                                <p class="text-sm text-gray-600">Chăm sóc da mặt</p>
                            </div>
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-shield-alt text-green-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Điều trị tổng hợp</h4>
                                <p class="text-sm text-gray-600">Chăm sóc đồng bộ</p>
                            </div>
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-star text-yellow-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Gói VIP</h4>
                                <p class="text-sm text-gray-600">Ưu đãi đặc biệt</p>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6">
                            Tiết kiệm thời gian và chi phí với các trung tâm cung cấp cả dịch vụ spa và nha khoa.
                            Chăm sóc toàn diện từ sức khỏe răng miệng đến sắc đẹp tại một địa điểm.
                        </p>
                        <button onclick="showComboList()"
                            class="bg-gradient-to-r from-purple-400 to-indigo-400 text-white px-8 py-3 rounded-full hover:shadow-lg transition-all">
                            <i class="fas fa-search mr-2"></i>Tìm trung tâm combo
                        </button>
                    </div>

                    <div class="text-center">
                        <div class="w-64 h-64 mx-auto mb-6 rounded-full overflow-hidden shadow-2xl">
                            <div
                                class="w-full h-full bg-gradient-to-br from-purple-200 to-indigo-200 flex items-center justify-center">
                                <div class="flex space-x-4">
                                    <i class="fas fa-spa text-4xl text-purple-500"></i>
                                    <i class="fas fa-plus text-2xl text-gray-400"></i>
                                    <i class="fas fa-tooth text-4xl text-indigo-500"></i>
                                </div>
                            </div>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Giải pháp 2 trong 1</h3>
                        <p class="text-gray-600">Tiện lợi và tiết kiệm</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Thống kê ấn tượng</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Những con số chứng minh sự tin tưởng và phát triển
                        vượt bậc của BeautyHealth</p>
                </div>

                <div class="grid md:grid-cols-4 gap-8 text-center">
                    <div class="bg-gradient-to-br from-orange-50 to-pink-50 p-8 rounded-xl shadow-sm card-hover">
                        <div class="counter text-orange-500" id="customers">0</div>
                        <p class="text-lg font-medium text-gray-700">Khách hàng tin tưởng</p>
                        <p class="text-sm text-gray-500 mt-2">Đã sử dụng dịch vụ</p>
                    </div>
                    <div class="bg-gradient-to-br from-pink-50 to-purple-50 p-8 rounded-xl shadow-sm card-hover">
                        <div class="counter text-pink-500" id="spas">0</div>
                        <p class="text-lg font-medium text-gray-700">Spa đối tác</p>
                        <p class="text-sm text-gray-500 mt-2">Trên toàn quốc</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-8 rounded-xl shadow-sm card-hover">
                        <div class="counter text-blue-500" id="dentals">0</div>
                        <p class="text-lg font-medium text-gray-700">Phòng khám nha khoa</p>
                        <p class="text-sm text-gray-500 mt-2">Chuyên nghiệp</p>
                    </div>
                    <div class="bg-gradient-to-br from-yellow-50 to-orange-50 p-8 rounded-xl shadow-sm card-hover">
                        <div class="counter text-yellow-600" id="products">0</div>
                        <p class="text-lg font-medium text-gray-700">Sản phẩm affiliate</p>
                        <p class="text-sm text-gray-500 mt-2">Đa dạng danh mục</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partner Section -->
        <section id="partner"
            class="py-20 bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900 relative overflow-hidden">
            <!-- Background Animation -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20 animate-pulse"></div>
            <div class="absolute top-0 left-0 w-full h-full">
                <div class="absolute top-10 left-10 w-20 h-20 bg-yellow-400/30 rounded-full animate-bounce"></div>
                <div class="absolute top-32 right-20 w-16 h-16 bg-pink-400/30 rounded-full animate-pulse"></div>
                <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-blue-400/30 rounded-full animate-bounce delay-1000">
                </div>
                <div class="absolute bottom-32 right-1/3 w-14 h-14 bg-green-400/30 rounded-full animate-pulse delay-500">
                </div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <div class="text-center mb-20">
                    <div class="inline-block mb-6">
                        <span
                            class="bg-gradient-to-r from-yellow-400 to-orange-500 text-black px-6 py-2 rounded-full text-sm font-bold animate-pulse">🔥
                            HOT TREND 2024</span>
                    </div>
                    <h2
                        class="text-6xl md:text-7xl font-black bg-gradient-to-r from-yellow-400 via-pink-500 to-cyan-400 bg-clip-text text-transparent mb-8 leading-tight">
                        💰 KIẾM TIỀN<br />
                        <span class="text-5xl md:text-6xl">KHÔNG GIỚI HẠN!</span>
                    </h2>
                    <p class="text-white text-2xl max-w-4xl mx-auto mb-6 font-bold drop-shadow-lg">
                        🎯 Nền tảng kết nối #1 Việt Nam - Hơn 50,000 người đang kiếm tiền!
                    </p>
                    <p class="text-xl text-gray-200 max-w-3xl mx-auto mb-8">
                        Đăng ký ngay để spa, nha khoa, sản phẩm của bạn tiếp cận hàng triệu khách hàng tiềm năng
                    </p>
                    <div class="flex flex-wrap justify-center items-center gap-6 text-lg text-white">
                        <span class="flex items-center bg-green-500/20 px-4 py-2 rounded-full backdrop-blur-sm">
                            <i class="fas fa-check-circle text-green-400 mr-2 text-xl"></i>100% Miễn phí
                        </span>
                        <span class="flex items-center bg-yellow-500/20 px-4 py-2 rounded-full backdrop-blur-sm">
                            <i class="fas fa-fire text-yellow-400 mr-2 text-xl"></i>Hoa hồng khủng
                        </span>
                        <span class="flex items-center bg-blue-500/20 px-4 py-2 rounded-full backdrop-blur-sm">
                            <i class="fas fa-headset text-blue-400 mr-2 text-xl"></i>Hỗ trợ 24/7
                        </span>
                    </div>
                </div>

                <div class="max-w-7xl mx-auto">
                    <div class="grid md:grid-cols-4 gap-8 mb-16">
                        <!-- Card Spa -->
                        <div
                            class="bg-gradient-to-br from-white to-pink-50 p-8 rounded-2xl shadow-2xl text-center card-hover transform hover:scale-105 transition-all duration-300 border-2 border-pink-200 hover:border-pink-400 backdrop-blur-sm">
                            <div class="relative mb-6">
                                <i class="fas fa-spa text-pink-500 text-5xl mb-4 animate-pulse"></i>
                                <div
                                    class="absolute -top-2 -right-2 bg-pink-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold">
                                    ✨
                                </div>
                            </div>
                            <h3
                                class="text-2xl font-bold bg-gradient-to-r from-pink-600 to-rose-600 bg-clip-text text-transparent mb-4">
                                Chủ Spa Làm Đẹp</h3>
                            <div class="mb-4 space-y-2">
                                <span
                                    class="bg-gradient-to-r from-pink-100 to-rose-100 text-pink-700 px-4 py-2 rounded-full text-sm font-bold block">💰
                                    Tăng 300% khách hàng</span>
                                <span
                                    class="bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 px-4 py-2 rounded-full text-sm font-bold block">🎯
                                    Khách đúng target</span>
                            </div>
                            <p class="text-gray-700 mb-4 font-bold">Spa của bạn xuất hiện đầu tiên khi khách tìm dịch vụ
                                làm đẹp!</p>
                            <p class="text-sm text-gray-600 mb-6">✨ Ưu tiên hiển thị TOP<br>📱 Quản lý siêu dễ<br>💎 0đ phí
                                ẩn<br>🔥 Booking tự động</p>
                            <a href="/sign"
                                class="bg-gradient-to-r from-pink-500 to-rose-500 text-white px-8 py-3 rounded-full hover:shadow-2xl transition-all duration-300 font-bold inline-block transform hover:scale-110">
                                🌸 ĐĂNG KÝ SPA
                            </a>
                        </div>

                        <!-- Card Nha Khoa -->
                        <div
                            class="bg-gradient-to-br from-white to-blue-50 p-8 rounded-2xl shadow-2xl text-center card-hover transform hover:scale-105 transition-all duration-300 border-2 border-blue-200 hover:border-blue-400 backdrop-blur-sm">
                            <div class="relative mb-6">
                                <i class="fas fa-tooth text-blue-500 text-5xl mb-4 animate-pulse"></i>
                                <div
                                    class="absolute -top-2 -right-2 bg-blue-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold">
                                    🏥
                                </div>
                            </div>
                            <h3
                                class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent mb-4">
                                Chủ Nha Khoa</h3>
                            <div class="mb-4 space-y-2">
                                <span
                                    class="bg-gradient-to-r from-blue-100 to-cyan-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold block">🎯
                                    Bệnh nhân đúng nhu cầu</span>
                                <span
                                    class="bg-gradient-to-r from-green-100 to-blue-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold block">📈
                                    Tăng lịch hẹn x5</span>
                            </div>
                            <p class="text-gray-700 mb-4 font-bold">Kết nối phòng khám với bệnh nhân đang cần điều trị!</p>
                            <p class="text-sm text-gray-600 mb-6">🏥 Tăng lịch hẹn<br>👨‍⚕️ Uy tín chuyên nghiệp<br>💰
                                Doanh thu ổn định<br>⭐ Đánh giá 5 sao</p>
                            <a href="/sign"
                                class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white px-8 py-3 rounded-full hover:shadow-2xl transition-all duration-300 font-bold inline-block transform hover:scale-110">
                                🦷 ĐĂNG KÝ NHA KHOA
                            </a>
                        </div>

                        <!-- Card Combo -->
                        <div
                            class="bg-gradient-to-br from-white to-purple-50 p-8 rounded-2xl shadow-2xl text-center card-hover transform hover:scale-105 transition-all duration-300 border-2 border-purple-200 hover:border-purple-400 backdrop-blur-sm">
                            <div class="relative mb-6">
                                <div class="flex justify-center items-center mb-4">
                                    <i class="fas fa-spa text-pink-500 text-3xl animate-pulse"></i>
                                    <i class="fas fa-plus text-purple-500 text-xl mx-2"></i>
                                    <i class="fas fa-tooth text-blue-500 text-3xl animate-pulse"></i>
                                </div>
                                <div
                                    class="absolute -top-2 -right-2 bg-purple-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold">
                                    👑
                                </div>
                            </div>
                            <h3
                                class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent mb-4">
                                Trung Tâm Combo</h3>
                            <div class="mb-4 space-y-2">
                                <span
                                    class="bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 px-4 py-2 rounded-full text-sm font-bold block">⭐
                                    Ưu đãi VIP</span>
                                <span
                                    class="bg-gradient-to-r from-yellow-100 to-purple-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-bold block">🏆
                                    Ưu tiên tối đa</span>
                            </div>
                            <p class="text-gray-700 mb-4 font-bold">Cung cấp cả spa & nha khoa - Tối ưu doanh thu!</p>
                            <p class="text-sm text-gray-600 mb-6">🎁 Gói combo siêu hấp dẫn<br>📈 Tăng trưởng kép<br>🏆 Ưu
                                tiên cao nhất<br>💎 Hỗ trợ đặc biệt</p>
                            <a href="/sign"
                                class="bg-gradient-to-r from-purple-500 to-indigo-500 text-white px-8 py-3 rounded-full hover:shadow-2xl transition-all duration-300 font-bold inline-block transform hover:scale-110">
                                👑 ĐĂNG KÝ COMBO VIP
                            </a>
                        </div>

                        <div
                            class="relative bg-gradient-to-br from-yellow-400 via-orange-500 to-red-500 p-1 rounded-2xl shadow-2xl card-hover transform hover:scale-110 transition-all duration-500 animate-pulse">
                            <!-- Hiệu ứng viền sáng -->
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-yellow-400 via-pink-500 to-purple-500 rounded-2xl blur opacity-75 animate-pulse">
                            </div>

                            <div class="relative bg-white p-8 rounded-xl text-center">
                                <!-- Badge HOT -->
                                <div
                                    class="absolute -top-3 -right-3 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold animate-bounce">
                                    🔥 HOT NHẤT
                                </div>

                                <div class="relative">
                                    <i class="fas fa-store text-orange-500 text-5xl mb-4 animate-bounce"></i>
                                    <div class="absolute -top-2 -right-2 text-2xl">💰</div>
                                </div>

                                <h3
                                    class="text-2xl font-bold bg-gradient-to-r from-orange-600 to-red-600 bg-clip-text text-transparent mb-4">
                                    Chủ Shop Đăng Sản Phẩm
                                </h3>

                                <div class="mb-4 space-y-2">
                                    <span
                                        class="bg-gradient-to-r from-yellow-100 to-orange-100 text-orange-700 px-4 py-2 rounded-full text-sm font-bold block">
                                        💎 Hoa hồng 20-50% cho CTV
                                    </span>
                                    <span
                                        class="bg-gradient-to-r from-green-100 to-emerald-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold block">
                                        🚀 Tăng doanh số x10
                                    </span>
                                </div>

                                <p class="text-gray-700 mb-4 font-bold text-lg">
                                    Đăng link sản phẩm từ Shopee, Tiki, Lazada...
                                </p>
                                <p class="text-gray-600 mb-6 font-medium">
                                    Hàng nghìn CTV sẽ nhận link affiliate của bạn để bán hàng và chia hoa hồng!
                                </p>

                                <div
                                    class="bg-gradient-to-r from-yellow-50 to-orange-50 p-4 rounded-lg mb-6 border-2 border-orange-200">
                                    <p class="text-sm text-orange-800 font-semibold">
                                        🎯 Cách thức: Bạn đăng sản phẩm → CTV lấy link → Bán hàng → Chia hoa hồng
                                    </p>
                                </div>

                                <p class="text-sm text-gray-600 mb-6">
                                    🛍️ Shopee, Tiki, Lazada...<br>
                                    👥 Mạng lưới 10,000+ CTV<br>
                                    📈 Tăng doanh thu tự động<br>
                                    💸 Chỉ trả khi có đơn hàng
                                </p>

                                <a href="/sign"
                                    class="bg-gradient-to-r from-yellow-500 via-orange-500 to-red-500 text-white px-10 py-4 rounded-full hover:shadow-2xl transition-all duration-300 font-bold text-lg inline-block transform hover:scale-110 animate-pulse">
                                    🔥 ĐĂNG SẢN PHẨM NGAY
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Thêm phần thống kê thu hút -->
                    <div
                        class="bg-gradient-to-br from-white via-blue-50 to-purple-50 rounded-3xl shadow-2xl p-10 mb-12 border-2 border-blue-200 backdrop-blur-sm">
                        <div class="text-center mb-12">
                            <div class="inline-block mb-4">
                                <span
                                    class="bg-gradient-to-r from-blue-500 to-purple-500 text-white px-6 py-2 rounded-full text-sm font-bold animate-pulse">
                                    📊 THỐNG KÊ THỰC TẾ
                                </span>
                            </div>
                            <h3
                                class="text-4xl font-black bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent mb-6">
                                🚀 Con Số Ấn Tượng Không Thể Chối Từ!
                            </h3>
                            <p class="text-xl text-gray-700 font-semibold">Hàng nghìn đối tác đã thành công - Bạn sẽ là
                                người tiếp theo!</p>
                        </div>
                        <div class="grid md:grid-cols-4 gap-8 text-center">
                            <div
                                class="bg-gradient-to-br from-purple-100 to-purple-200 p-6 rounded-2xl shadow-lg transform hover:scale-105 transition-all duration-300">
                                <div
                                    class="text-5xl font-black bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent mb-3">
                                    50,000+</div>
                                <div class="text-gray-700 font-bold text-lg">👥 Khách hàng tìm kiếm/ngày</div>
                                <div class="text-sm text-purple-600 font-semibold mt-2">📈 Tăng 200% so với năm trước</div>
                            </div>
                            <div
                                class="bg-gradient-to-br from-green-100 to-emerald-200 p-6 rounded-2xl shadow-lg transform hover:scale-105 transition-all duration-300">
                                <div
                                    class="text-5xl font-black bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent mb-3">
                                    99.2%</div>
                                <div class="text-gray-700 font-bold text-lg">⭐ Đối tác hài lòng</div>
                                <div class="text-sm text-green-600 font-semibold mt-2">🏆 Đánh giá 5 sao</div>
                            </div>
                            <div
                                class="bg-gradient-to-br from-blue-100 to-cyan-200 p-6 rounded-2xl shadow-lg transform hover:scale-105 transition-all duration-300">
                                <div
                                    class="text-5xl font-black bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent mb-3">
                                    24/7</div>
                                <div class="text-gray-700 font-bold text-lg">🎧 Hỗ trợ không ngừng</div>
                                <div class="text-sm text-blue-600 font-semibold mt-2">⚡ Phản hồi trong 5 phút</div>
                            </div>
                            <div
                                class="bg-gradient-to-br from-yellow-100 to-orange-200 p-6 rounded-2xl shadow-lg transform hover:scale-105 transition-all duration-300">
                                <div
                                    class="text-5xl font-black bg-gradient-to-r from-yellow-600 to-orange-600 bg-clip-text text-transparent mb-3">
                                    0đ</div>
                                <div class="text-gray-700 font-bold text-lg">💰 Phí đăng ký</div>
                                <div class="text-sm text-orange-600 font-semibold mt-2">🎁 Miễn phí mãi mãi</div>
                            </div>
                        </div>

                        <!-- Thêm testimonial nhanh -->
                        <div class="mt-10 text-center">
                            <div
                                class="bg-gradient-to-r from-yellow-50 to-orange-50 p-6 rounded-2xl border-2 border-yellow-200">
                                <p class="text-lg font-semibold text-gray-800 mb-2">
                                    💬 "Doanh thu spa tăng 400% chỉ sau 2 tháng đăng ký!"
                                </p>
                                <p class="text-sm text-gray-600">- Chị Lan, Chủ Spa Đẹp Plus, TP.HCM</p>
                            </div>
                        </div>
                    </div>

                    <!-- Call to action cuối -->
                    <div class="text-center relative">
                        <div
                            class="bg-gradient-to-br from-red-500 via-pink-500 to-purple-600 rounded-3xl p-12 text-white shadow-2xl relative overflow-hidden">
                            <!-- Background effects -->
                            <div class="absolute inset-0 bg-gradient-to-r from-yellow-400/20 to-red-400/20 animate-pulse">
                            </div>
                            <div class="absolute top-4 left-4 w-16 h-16 bg-yellow-400/30 rounded-full animate-bounce">
                            </div>
                            <div class="absolute bottom-4 right-4 w-12 h-12 bg-white/20 rounded-full animate-pulse"></div>
                            <div
                                class="absolute top-1/2 left-8 w-8 h-8 bg-pink-300/40 rounded-full animate-bounce delay-500">
                            </div>

                            <div class="relative z-10">
                                <div class="inline-block mb-6">
                                    <span
                                        class="bg-yellow-400 text-black px-6 py-2 rounded-full text-sm font-black animate-pulse">
                                        ⚡ KHUYẾN MÃI SỐC - CHỈ CÒN 24H
                                    </span>
                                </div>

                                <h3 class="text-5xl md:text-6xl font-black mb-6 leading-tight">
                                    🔥 ĐĂNG KÝ NGAY<br />
                                    <span class="text-yellow-300">NHẬN QUÀ KHỦNG!</span>
                                </h3>

                                <div class="grid md:grid-cols-3 gap-6 mb-8 text-center">
                                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl">
                                        <div class="text-3xl mb-2">🎁</div>
                                        <div class="font-bold">Miễn phí 3 tháng đầu</div>
                                        <div class="text-sm text-yellow-200">Trị giá 2.000.000đ</div>
                                    </div>
                                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl">
                                        <div class="text-3xl mb-2">🚀</div>
                                        <div class="font-bold">Ưu tiên TOP 3</div>
                                        <div class="text-sm text-yellow-200">Hiển thị đầu tiên</div>
                                    </div>
                                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl">
                                        <div class="text-3xl mb-2">🎯</div>
                                        <div class="font-bold">Đào tạo 1-1 miễn phí</div>
                                        <div class="text-sm text-yellow-200">Từ chuyên gia TOP</div>
                                    </div>
                                </div>

                                <p class="text-2xl mb-8 font-bold">
                                    ⏰ Chỉ còn <span class="text-yellow-300 text-3xl font-black">47 suất</span> cuối cùng!
                                </p>

                                <div class="space-y-4">
                                    <a href="/sign"
                                        class="bg-gradient-to-r from-yellow-400 to-orange-500 text-black px-12 py-5 rounded-full font-black text-2xl hover:shadow-2xl transition-all duration-300 inline-block transform hover:scale-110 animate-pulse">
                                        🎯 ĐĂNG KÝ NGAY - NHẬN QUÀ
                                    </a>
                                    <div class="text-sm text-yellow-200">
                                        ✅ Không cần thẻ tín dụng • ✅ Kích hoạt ngay lập tức • ✅ Hỗ trợ 24/7
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Countdown timer thực -->
                        <div class="mt-8 bg-black/80 backdrop-blur-sm rounded-2xl p-6 text-white inline-block">
                            <div class="text-sm mb-2 text-yellow-400 font-bold">⏰ THỜI GIAN CÒN LẠI:</div>
                            <div class="flex space-x-4 text-center" id="countdown">
                                <div class="bg-red-500 px-4 py-2 rounded-lg">
                                    <div class="text-2xl font-bold" id="hours">23</div>
                                    <div class="text-xs">GIỜ</div>
                                </div>
                                <div class="bg-red-500 px-4 py-2 rounded-lg">
                                    <div class="text-2xl font-bold" id="minutes">59</div>
                                    <div class="text-xs">PHÚT</div>
                                </div>
                                <div class="bg-red-500 px-4 py-2 rounded-lg">
                                    <div class="text-2xl font-bold" id="seconds">59</div>
                                    <div class="text-xs">GIÂY</div>
                                </div>
                            </div>
                        </div>

                        <script>
                            function startCountdown() {
                                // Đặt thời gian kết thúc là 24 giờ từ khi vào trang
                                const endTime = new Date().getTime() + (24 * 60 * 60 * 1000);

                                const timer = setInterval(function() {
                                    const now = new Date().getTime();
                                    const distance = endTime - now;

                                    // Tính toán thời gian
                                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                                    // Hiển thị kết quả
                                    document.getElementById("hours").innerHTML = hours.toString().padStart(2, '0');
                                    document.getElementById("minutes").innerHTML = minutes.toString().padStart(2, '0');
                                    document.getElementById("seconds").innerHTML = seconds.toString().padStart(2, '0');

                                    // Khi hết thời gian, reset lại 24h
                                    if (distance < 0) {
                                        clearInterval(timer);
                                        startCountdown(); // Bắt đầu lại countdown 24h mới
                                    }
                                }, 1000);
                            }

                            // Bắt đầu countdown khi trang load
                            startCountdown();
                        </script>
                    </div>
                </div>
            </div>
        </section>

        <style>
            .card-hover {
                transition: all 0.3s ease;
            }

            .card-hover:hover {
                transform: translateY(-10px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            }
        </style>

        <!-- Section Về Chúng Tôi -->
        <section id="about"
            class="bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 py-20 relative overflow-hidden">
            <!-- Background Effects -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-purple-600/10"></div>
            <div class="absolute top-0 left-0 w-full h-full">
                <div class="absolute top-32 left-16 w-40 h-40 bg-blue-400/20 rounded-full animate-pulse"></div>
                <div class="absolute bottom-32 right-20 w-32 h-32 bg-purple-400/20 rounded-full animate-bounce"></div>
                <div class="absolute top-1/2 left-1/3 w-24 h-24 bg-cyan-400/20 rounded-full animate-pulse delay-1000">
                </div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <!-- Header -->
                <div class="text-center mb-16">
                    <div class="inline-block mb-6">
                        <span
                            class="bg-gradient-to-r from-blue-400 to-cyan-400 text-black px-6 py-2 rounded-full text-sm font-bold animate-pulse">
                            🏆 VỀ CHÚNG TÔI
                        </span>
                    </div>
                    <h2 class="text-5xl md:text-7xl font-black text-white mb-6 drop-shadow-2xl">
                        <span
                            class="bg-gradient-to-r from-blue-400 via-cyan-400 to-purple-400 bg-clip-text text-transparent">
                            TIMNHANH.VN
                        </span>
                    </h2>
                    <p class="text-2xl text-cyan-300 font-bold mb-4 animate-bounce">
                        🚀 Nền tảng kết nối #1 Việt Nam
                    </p>
                    <p class="text-lg text-white max-w-4xl mx-auto leading-relaxed">
                        Chúng tôi tự hào là cầu nối tin cậy giữa khách hàng và các dịch vụ chất lượng cao.
                        Với hơn 1 triệu người dùng tin tưởng, TIMNHANH.VN cam kết mang đến trải nghiệm tuyệt vời nhất!
                    </p>
                </div>

                <div class="space-y-8">
                    <!-- Thông tin công ty -->
                    <div class="space-y-6">
                        <div
                            class="bg-white/10 backdrop-blur-sm rounded-xl lg:rounded-3xl p-4 sm:p-6 lg:p-8 border border-white/20 shadow-2xl">
                            <h3 class="text-lg sm:text-xl lg:text-3xl font-black text-white mb-4 lg:mb-6 text-center">
                                <span
                                    class="bg-gradient-to-r from-yellow-400 to-orange-500 w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-full inline-flex items-center justify-center text-lg sm:text-xl lg:text-2xl mb-2">
                                    🎯
                                </span>
                                <br class="sm:hidden">
                                <span class="block sm:inline">Sứ Mệnh Của Chúng Tôi</span>
                            </h3>
                            <div class="space-y-3 lg:space-y-4 text-white">
                                <div class="flex items-start space-x-2 sm:space-x-3">
                                    <span class="text-base sm:text-xl lg:text-2xl flex-shrink-0 mt-0.5">🌟</span>
                                    <p class="text-xs sm:text-sm lg:text-lg leading-relaxed">Kết nối khách hàng với các
                                        spa, nha khoa uy tín nhất trên toàn quốc</p>
                                </div>
                                <div class="flex items-start space-x-2 sm:space-x-3">
                                    <span class="text-base sm:text-xl lg:text-2xl flex-shrink-0 mt-0.5">💰</span>
                                    <p class="text-xs sm:text-sm lg:text-lg leading-relaxed">Tạo cơ hội kiếm tiền từ
                                        affiliate marketing với hoa hồng hấp dẫn</p>
                                </div>
                                <div class="flex items-start space-x-2 sm:space-x-3">
                                    <span class="text-base sm:text-xl lg:text-2xl flex-shrink-0 mt-0.5">🏆</span>
                                    <p class="text-xs sm:text-sm lg:text-lg leading-relaxed">Đảm bảo chất lượng dịch vụ và
                                        sự hài lòng 100% từ khách hàng</p>
                                </div>
                                <div class="flex items-start space-x-2 sm:space-x-3">
                                    <span class="text-base sm:text-xl lg:text-2xl flex-shrink-0 mt-0.5">🚀</span>
                                    <p class="text-xs sm:text-sm lg:text-lg leading-relaxed">Phát triển hệ sinh thái số
                                        hoàn chỉnh cho ngành làm đẹp Việt Nam</p>
                                </div>
                                <div class="flex items-start space-x-2 sm:space-x-3">
                                    <span class="text-base sm:text-xl lg:text-2xl flex-shrink-0 mt-0.5">🎯</span>
                                    <p class="text-xs sm:text-sm lg:text-lg leading-relaxed">Mang đến trải nghiệm tìm kiếm
                                        và đặt lịch nhanh chóng, tiện lợi</p>
                                </div>
                                <div class="flex items-start space-x-2 sm:space-x-3">
                                    <span class="text-base sm:text-xl lg:text-2xl flex-shrink-0 mt-0.5">🌐</span>
                                    <p class="text-xs sm:text-sm lg:text-lg leading-relaxed">Xây dựng cộng đồng làm đẹp lớn
                                        nhất Việt Nam với hàng triệu thành viên</p>
                                </div>
                            </div>
                        </div>

                        <!-- Thành tích -->
                        <div class="grid grid-cols-2 gap-2 sm:gap-3 lg:gap-4">
                            <div
                                class="bg-gradient-to-br from-pink-500 to-rose-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl text-center transform hover:scale-105 transition-all duration-300">
                                <div class="text-xl sm:text-2xl lg:text-4xl font-black text-white mb-1">1M+</div>
                                <div class="text-white font-semibold text-xs lg:text-base leading-tight">Người dùng<br
                                        class="sm:hidden"> tin tưởng</div>
                            </div>
                            <div
                                class="bg-gradient-to-br from-blue-500 to-cyan-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl text-center transform hover:scale-105 transition-all duration-300">
                                <div class="text-xl sm:text-2xl lg:text-4xl font-black text-white mb-1">4,300+</div>
                                <div class="text-white font-semibold text-xs lg:text-base leading-tight">Đối tác<br
                                        class="sm:hidden"> uy tín</div>
                            </div>
                            <div
                                class="bg-gradient-to-br from-orange-500 to-red-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl text-center transform hover:scale-105 transition-all duration-300">
                                <div class="text-xl sm:text-2xl lg:text-4xl font-black text-white mb-1">50K+</div>
                                <div class="text-white font-semibold text-xs lg:text-base leading-tight">Sản phẩm<br
                                        class="sm:hidden"> affiliate</div>
                            </div>
                            <div
                                class="bg-gradient-to-br from-purple-500 to-indigo-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl text-center transform hover:scale-105 transition-all duration-300">
                                <div class="text-xl sm:text-2xl lg:text-4xl font-black text-white mb-1">24/7</div>
                                <div class="text-white font-semibold text-xs lg:text-base leading-tight">Hỗ trợ<br
                                        class="sm:hidden"> khách hàng</div>
                            </div>
                        </div>
                    </div>

                    <!-- Thông tin liên hệ -->
                    <div class="space-y-4 lg:space-y-6">
                        <div
                            class="bg-gradient-to-br from-white/15 to-white/5 backdrop-blur-sm rounded-xl lg:rounded-3xl p-4 sm:p-6 lg:p-8 border border-white/20 shadow-2xl">
                            <h3
                                class="text-lg sm:text-xl lg:text-3xl font-black text-white mb-4 sm:mb-6 lg:mb-8 text-center">
                                📞 LIÊN HỆ NGAY
                            </h3>

                            <div class="space-y-3 sm:space-y-4 lg:space-y-6">
                                <!-- Hotline -->
                                <div
                                    class="bg-gradient-to-r from-green-500 to-emerald-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl transform hover:scale-105 transition-all duration-300 cursor-pointer">
                                    <div class="flex items-center space-x-2 sm:space-x-3 lg:space-x-4">
                                        <div
                                            class="bg-white/20 w-10 h-10 sm:w-12 sm:h-12 lg:w-16 lg:h-16 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="text-lg sm:text-2xl lg:text-3xl">📞</span>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="text-sm sm:text-lg lg:text-xl font-bold text-white mb-0.5 sm:mb-1">
                                                HOTLINE 24/7</h4>
                                            <p class="text-lg sm:text-xl lg:text-2xl font-black text-yellow-300">1900 1234
                                            </p>
                                            <p class="text-xs lg:text-sm text-white/80">Miễn phí cuộc gọi</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div
                                    class="bg-gradient-to-r from-blue-500 to-cyan-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl transform hover:scale-105 transition-all duration-300 cursor-pointer">
                                    <div class="flex items-center space-x-2 sm:space-x-3 lg:space-x-4">
                                        <div
                                            class="bg-white/20 w-10 h-10 sm:w-12 sm:h-12 lg:w-16 lg:h-16 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="text-lg sm:text-2xl lg:text-3xl">📧</span>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="text-sm sm:text-lg lg:text-xl font-bold text-white mb-0.5 sm:mb-1">
                                                EMAIL HỖ TRỢ</h4>
                                            <p class="text-xs sm:text-sm lg:text-lg font-bold text-yellow-300 break-all">
                                                support@timnhanh.vn</p>
                                            <p class="text-xs lg:text-sm text-white/80">Phản hồi trong 30 phút</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Địa chỉ -->
                                <div
                                    class="bg-gradient-to-r from-purple-500 to-indigo-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl transform hover:scale-105 transition-all duration-300">
                                    <div class="flex items-center space-x-2 sm:space-x-3 lg:space-x-4">
                                        <div
                                            class="bg-white/20 w-10 h-10 sm:w-12 sm:h-12 lg:w-16 lg:h-16 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="text-lg sm:text-2xl lg:text-3xl">📍</span>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h4 class="text-sm sm:text-lg lg:text-xl font-bold text-white mb-0.5 sm:mb-1">
                                                TRỤ SỞ CHÍNH</h4>
                                            <p class="text-xs sm:text-sm lg:text-lg font-semibold text-yellow-300">Tầng 15,
                                                Tòa nhà ABC</p>
                                            <p class="text-xs lg:text-sm text-white/80">123 Nguyễn Huệ, Q.1, TP.HCM</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Social Media -->
                                <div
                                    class="bg-gradient-to-r from-pink-500 to-rose-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl">
                                    <h4
                                        class="text-sm sm:text-lg lg:text-xl font-bold text-white mb-3 lg:mb-4 text-center">
                                        🌐 KẾT NỐI VỚI CHÚNG TÔI</h4>
                                    <div class="flex justify-center space-x-2 sm:space-x-3 lg:space-x-4">
                                        <!-- Facebook -->
                                        <a href=""
                                            class="bg-blue-600 w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-700 transition-all transform hover:scale-110 shadow-lg">
                                            <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-8 lg:h-8 text-white"
                                                fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                            </svg>
                                        </a>
                                        <!-- Zalo -->
                                        <a href=""
                                            class="bg-blue-500 w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-600 transition-all transform hover:scale-110 shadow-lg">
                                            <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-8 lg:h-8 text-white"
                                                fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.568 8.16c-.169-.224-.487-.277-.686-.277-.2 0-.518.053-.686.277-.169.225-.169.59 0 .815l1.371 1.815-1.371 1.815c-.169.225-.169.59 0 .815.168.224.486.277.686.277.199 0 .517-.053.686-.277L18.5 11.2c.169-.225.169-.59 0-.815L16.568 8.16zM8.432 8.16L6.5 10.385c-.169.225-.169.59 0 .815L8.432 13.415c.168.224.486.277.686.277.199 0 .517-.053.686-.277.169-.225.169-.59 0-.815L8.433 11.2l1.371-1.815c.169-.225.169-.59 0-.815-.169-.224-.487-.277-.686-.277-.2 0-.518.053-.686.277z" />
                                            </svg>
                                        </a>
                                        <!-- TikTok -->
                                        <a href=""
                                            class="bg-black w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 rounded-full flex items-center justify-center cursor-pointer hover:bg-gray-800 transition-all transform hover:scale-110 shadow-lg">
                                            <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-8 lg:h-8 text-white"
                                                fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
                                            </svg>
                                        </a>
                                        <!-- YouTube -->
                                        <a href=""
                                            class="bg-red-600 w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 rounded-full flex items-center justify-center cursor-pointer hover:bg-red-700 transition-all transform hover:scale-110 shadow-lg">
                                            <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-8 lg:h-8 text-white"
                                                fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ưu đãi cho đối tác và khách hàng -->
                        <div class="space-y-3 sm:space-y-4 lg:space-y-0 lg:grid lg:grid-cols-2 lg:gap-6">
                            <!-- Ưu đãi đối tác -->
                            <div
                                class="bg-gradient-to-r from-green-500 to-emerald-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl shadow-2xl transform hover:scale-105 transition-all duration-300">
                                <h4 class="text-sm sm:text-lg lg:text-2xl font-black text-white mb-2 lg:mb-3 text-center">
                                    🤝 ĐỐI TÁC</h4>
                                <div class="text-center mb-2 sm:mb-3 lg:mb-4">
                                    <span
                                        class="bg-white/20 text-white px-2 sm:px-3 lg:px-4 py-1 lg:py-2 rounded-full text-xs sm:text-sm lg:text-lg font-bold">
                                        💯 MIỄN PHÍ HOÀN TOÀN
                                    </span>
                                </div>
                                <ul class="text-white space-y-1 lg:space-y-2 text-xs lg:text-sm">
                                    <li class="flex items-start"><span class="mr-1 sm:mr-2 flex-shrink-0 mt-0.5">✅</span>
                                        <span>Đăng ký spa/nha khoa miễn phí</span></li>
                                    <li class="flex items-start"><span class="mr-1 sm:mr-2 flex-shrink-0 mt-0.5">✅</span>
                                        <span>Quản lý đặt lịch không tốn phí</span></li>
                                    <li class="flex items-start"><span class="mr-1 sm:mr-2 flex-shrink-0 mt-0.5">✅</span>
                                        <span>Hỗ trợ marketing 24/7</span></li>
                                </ul>
                                <a href="/sign"
                                    class="w-full bg-white text-green-600 py-2 lg:py-3 rounded-full font-bold mt-2 sm:mt-3 lg:mt-4 hover:bg-gray-100 transition-all block text-center text-xs sm:text-sm lg:text-base">
                                    🚀 ĐĂNG KÝ ĐỐI TÁC
                                </a>
                            </div>

                            <!-- Ưu đãi khách hàng -->
                            <div
                                class="bg-gradient-to-r from-purple-500 to-pink-600 p-3 sm:p-4 lg:p-6 rounded-lg sm:rounded-xl lg:rounded-2xl shadow-2xl transform hover:scale-105 transition-all duration-300">
                                <h4 class="text-sm sm:text-lg lg:text-2xl font-black text-white mb-2 lg:mb-3 text-center">
                                    👑 KHÁCH HÀNG</h4>
                                <div class="text-center mb-2 sm:mb-3 lg:mb-4">
                                    <span
                                        class="bg-white/20 text-white px-2 sm:px-3 lg:px-4 py-1 lg:py-2 rounded-full text-xs sm:text-sm lg:text-lg font-bold">
                                        🎁 ƯU ĐÃI KHỦNG
                                    </span>
                                </div>
                                <ul class="text-white space-y-1 lg:space-y-2 text-xs lg:text-sm">
                                    <li class="flex items-start"><span class="mr-1 sm:mr-2 flex-shrink-0 mt-0.5">🎯</span>
                                        <span>Tìm spa/nha khoa uy tín nhanh chóng</span></li>
                                    <li class="flex items-start"><span class="mr-1 sm:mr-2 flex-shrink-0 mt-0.5">💰</span>
                                        <span>Kiếm tiền từ affiliate dễ dàng</span></li>
                                    <li class="flex items-start"><span class="mr-1 sm:mr-2 flex-shrink-0 mt-0.5">🏆</span>
                                        <span>Sản phẩm chất lượng giá tốt</span></li>
                                </ul>
                                <a href="#" onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
                                    class="w-full bg-white text-purple-600 py-2 lg:py-3 rounded-full font-bold mt-2 sm:mt-3 lg:mt-4 hover:bg-gray-100 transition-all block text-center text-xs sm:text-sm lg:text-base">
                                    🔍 TÌM NGAY
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Stats -->
                <div class="mt-8 sm:mt-12 lg:mt-16 text-center">
                    <div
                        class="bg-white/10 backdrop-blur-sm rounded-xl lg:rounded-3xl p-4 sm:p-6 lg:p-8 border border-white/20">
                        <h3 class="text-base sm:text-xl lg:text-2xl font-bold text-white mb-3 sm:mb-4 lg:mb-6">🏆 TẠI SAO
                            CHỌN TIMNHANH.VN?</h3>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4 lg:gap-6">
                            <div class="text-center">
                                <div class="text-2xl sm:text-3xl lg:text-4xl mb-1 lg:mb-2">⚡</div>
                                <h4
                                    class="font-bold text-white mb-0.5 sm:mb-1 text-xs sm:text-sm lg:text-base leading-tight">
                                    Nhanh Chóng</h4>
                                <p class="text-xs lg:text-sm text-white/80 leading-tight">Kết quả trong 5 giây</p>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl sm:text-3xl lg:text-4xl mb-1 lg:mb-2">🛡️</div>
                                <h4
                                    class="font-bold text-white mb-0.5 sm:mb-1 text-xs sm:text-sm lg:text-base leading-tight">
                                    Uy Tín</h4>
                                <p class="text-xs lg:text-sm text-white/80 leading-tight">Đối tác được kiểm duyệt</p>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl sm:text-3xl lg:text-4xl mb-1 lg:mb-2">💎</div>
                                <h4
                                    class="font-bold text-white mb-0.5 sm:mb-1 text-xs sm:text-sm lg:text-base leading-tight">
                                    Chất Lượng</h4>
                                <p class="text-xs lg:text-sm text-white/80 leading-tight">Dịch vụ 5 sao</p>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl sm:text-3xl lg:text-4xl mb-1 lg:mb-2">🎯</div>
                                <h4
                                    class="font-bold text-white mb-0.5 sm:mb-1 text-xs sm:text-sm lg:text-base leading-tight">
                                    Chính Xác</h4>
                                <p class="text-xs lg:text-sm text-white/80 leading-tight">Đúng nhu cầu của bạn</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



    </div>

    @include('pages.spalist');
    @include('pages.dentalist');

    @include('pages.spadetail');
    @include('pages.dentaldetail');
@endsection
