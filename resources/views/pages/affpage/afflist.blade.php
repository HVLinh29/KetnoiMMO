@extends('layout')
@section('main')
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .product-card {
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }



        @media (max-width: 1024px) {
            .sticky {
                position: static;
            }
        }

        .search-glow {
            box-shadow: 0 0 30px rgba(147, 51, 234, 0.3);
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

        .video-thumbnail {
            transition: all 0.3s ease;
        }

        .video-thumbnail:hover {
            transform: scale(1.05);
        }
    </style>

    <body class="bg-gray-50">
        <!-- Homepage -->
        <div id="homePage">
            <!-- Hero Section -->
            <section
                class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 relative overflow-hidden">
                <!-- Animated Background -->
                <div class="absolute inset-0">
                    <div class="absolute top-10 left-10 w-72 h-72 bg-pink-500/20 rounded-full blur-3xl animate-pulse"></div>
                    <div
                        class="absolute top-1/2 right-20 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl animate-pulse delay-1000">
                    </div>
                    <div
                        class="absolute bottom-20 left-1/3 w-80 h-80 bg-purple-500/20 rounded-full blur-3xl animate-pulse delay-2000">
                    </div>
                </div>

                <div class="relative z-10 container mx-auto px-6 py-20">
                    <div class="text-center text-white">
                        <!-- Main Title -->
                        <div class="mb-8">
                            <h1
                                class="text-6xl md:text-8xl font-bold mb-6 bg-gradient-to-r from-pink-400 via-purple-400 to-blue-400 bg-clip-text text-transparent">
                                AFFILIATE
                            </h1>
                            <h2 class="text-4xl md:text-6xl font-bold mb-4">
                                MARKETING
                            </h2>
                            <p class="text-xl md:text-2xl text-gray-300 max-w-4xl mx-auto leading-relaxed">
                                Khám phá cơ hội kiếm tiền không giới hạn với 2 nền tảng bán hàng HOT nhất Việt Nam
                            </p>
                        </div>

                        <!-- Stats -->
                        <div class="grid md:grid-cols-3 gap-8 mb-16 max-w-4xl mx-auto">
                            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                                <div class="text-3xl font-bold text-pink-400 mb-2">10M+</div>
                                <p class="text-gray-300">Người dùng hoạt động</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                                <div class="text-3xl font-bold text-blue-400 mb-2">50K+</div>
                                <p class="text-gray-300">Sản phẩm đa dạng</p>
                            </div>
                            <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                                <div class="text-3xl font-bold text-purple-400 mb-2">30%</div>
                                <p class="text-gray-300">Hoa hồng tối đa</p>
                            </div>
                        </div>

                        <!-- CTA Button -->
                        <div class="mb-16">
                            <button onclick="scrollToPlatforms()"
                                class="bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 text-white px-12 py-6 rounded-full text-xl font-bold hover:shadow-2xl hover:shadow-purple-500/50 transition-all duration-300 transform hover:scale-105">
                                🚀 Khám phá ngay
                            </button>
                        </div>

                        <!-- Scroll Indicator -->
                        <div class="animate-bounce">
                            <div class="w-6 h-10 border-2 border-white/50 rounded-full mx-auto">
                                <div class="w-1 h-3 bg-white rounded-full mx-auto mt-2 animate-pulse"></div>
                            </div>
                            <p class="text-sm text-gray-400 mt-2">Cuộn xuống để khám phá</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Platforms Section -->
            <section id="platformsSection" class="py-20 bg-gradient-to-br from-gray-50 to-white">
                <div class="container mx-auto px-6">
                    <!-- Section Header -->
                    <div class="text-center mb-16">
                        <h2 class="text-5xl font-bold text-gray-800 mb-6">
                            Chọn nền tảng của bạn
                        </h2>
                        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                            Ba nền tảng bán hàng hàng đầu Việt Nam với hàng triệu sản phẩm và cơ hội kiếm tiền không giới
                            hạn
                        </p>
                    </div>


                    <!-- Platforms Grid -->
                    <div class="grid lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
                        <!-- TikTok Platform -->
                        <div class="group relative">
                            <div
                                class="bg-gradient-to-br from-pink-50 to-red-50 rounded-3xl p-8 shadow-2xl border-2 border-pink-200 hover:border-pink-400 transition-all duration-500 transform hover:scale-105 hover:shadow-pink-200/50">
                                <!-- TikTok Header -->
                                <div class="text-center mb-8">
                                    <div
                                        class="w-24 h-24 bg-gradient-to-br from-pink-500 to-red-500 rounded-3xl mx-auto mb-6 flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform duration-500">
                                        <span class="text-4xl text-white font-bold">📱</span>
                                    </div>
                                    <h3 class="text-4xl font-bold text-gray-800 mb-4">TikTok Shop</h3>
                                    <p class="text-lg text-gray-600">Nền tảng bán hàng trẻ trung, năng động</p>
                                </div>

                                <!-- TikTok Features -->
                                <div class="space-y-4 mb-8">
                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">🎥</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Video Marketing</h4>
                                            <p class="text-gray-600 text-sm">Bán hàng qua video ngắn, livestream</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">🔥</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Xu hướng Hot</h4>
                                            <p class="text-gray-600 text-sm">Sản phẩm trending, viral nhanh</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">💰</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Hoa hồng cao</h4>
                                            <p class="text-gray-600 text-sm">Lên đến 30% mỗi đơn hàng</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">👥</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Cộng đồng trẻ</h4>
                                            <p class="text-gray-600 text-sm">Gen Z, Millennials năng động</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- TikTok Stats -->
                                <div class="grid grid-cols-2 gap-4 mb-8">
                                    <div
                                        class="text-center bg-gradient-to-br from-pink-500 to-red-500 text-white rounded-xl p-4">
                                        <div class="text-2xl font-bold">8M+</div>
                                        <p class="text-sm opacity-90">Người dùng VN</p>
                                    </div>
                                    <div
                                        class="text-center bg-gradient-to-br from-red-500 to-pink-500 text-white rounded-xl p-4">
                                        <div class="text-2xl font-bold">25K+</div>
                                        <p class="text-sm opacity-90">Sản phẩm hot</p>
                                    </div>
                                </div>

                                <!-- TikTok CTA -->
                                <button onclick="window.location.href='{{ route('home.sanpham.tiktok') }}'"
                                    class="w-full bg-gradient-to-r from-pink-500 to-red-500 text-white py-4 rounded-2xl font-bold text-lg hover:shadow-xl hover:shadow-pink-300/50 transition-all duration-300 transform hover:scale-105">
                                    🎯 Khám phá sản phẩm TikTok
                                </button>
                            </div>
                        </div>

                        <!-- Shopee Platform -->
                        <div class="group relative">
                            <div
                                class="bg-gradient-to-br from-orange-50 to-red-50 rounded-3xl p-8 shadow-2xl border-2 border-orange-200 hover:border-orange-400 transition-all duration-500 transform hover:scale-105 hover:shadow-orange-200/50">
                                <!-- Shopee Header -->
                                <div class="text-center mb-8">
                                    <div
                                        class="w-24 h-24 bg-gradient-to-br from-orange-500 to-red-600 rounded-3xl mx-auto mb-6 flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform duration-500">
                                        <span class="text-4xl text-white font-bold">🛒</span>
                                    </div>
                                    <h3 class="text-4xl font-bold text-gray-800 mb-4">Shopee</h3>
                                    <p class="text-lg text-gray-600">Nền tảng thương mại điện tử #1 SEA</p>
                                </div>

                                <!-- Shopee Features -->
                                <div class="space-y-4 mb-8">
                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">🏪</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Đa dạng sản phẩm</h4>
                                            <p class="text-gray-600 text-sm">Hàng triệu sản phẩm mọi danh mục</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">⚡</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Flash Sale</h4>
                                            <p class="text-gray-600 text-sm">Khuyến mãi sốc mỗi ngày</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">🎁</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Ưu đãi khủng</h4>
                                            <p class="text-gray-600 text-sm">Voucher, freeship, cashback</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">🛡️</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Uy tín cao</h4>
                                            <p class="text-gray-600 text-sm">Bảo vệ người mua, đổi trả dễ dàng</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Shopee Stats -->
                                <div class="grid grid-cols-2 gap-4 mb-8">
                                    <div
                                        class="text-center bg-gradient-to-br from-orange-500 to-red-600 text-white rounded-xl p-4">
                                        <div class="text-2xl font-bold">15M+</div>
                                        <p class="text-sm opacity-90">Người dùng VN</p>
                                    </div>
                                    <div
                                        class="text-center bg-gradient-to-br from-red-600 to-orange-500 text-white rounded-xl p-4">
                                        <div class="text-2xl font-bold">50K+</div>
                                        <p class="text-sm opacity-90">Sản phẩm đa dạng</p>
                                    </div>
                                </div>

                                <!-- Shopee CTA -->
                                <button onclick="window.location.href='{{ route('home.sanpham.shoppe') }}'"
                                    class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white py-4 rounded-2xl font-bold text-lg hover:shadow-xl hover:shadow-orange-300/50 transition-all duration-300 transform hover:scale-105">
                                    🛍️ Khám phá sản phẩm Shopee
                                </button>
                            </div>
                        </div>

                        <!-- Offline Platform -->
                        <div class="group relative">
                            <div
                                class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-3xl p-8 shadow-2xl border-2 border-green-200 hover:border-green-400 transition-all duration-500 transform hover:scale-105 hover:shadow-green-200/50">
                                <!-- Offline Header -->
                                <div class="text-center mb-8">
                                    <div
                                        class="w-24 h-24 bg-gradient-to-br from-green-500 to-emerald-600 rounded-3xl mx-auto mb-6 flex items-center justify-center shadow-lg transform group-hover:rotate-12 transition-transform duration-500">
                                        <span class="text-4xl text-white font-bold">🏬</span>
                                    </div>
                                    <h3 class="text-4xl font-bold text-gray-800 mb-4">Đại lý Offline</h3>
                                    <p class="text-lg text-gray-600">Kênh bán hàng trực tiếp, giá tốt nhất</p>
                                </div>

                                <!-- Offline Features -->
                                <div class="space-y-4 mb-8">
                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">💵</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Giá tốt nhất</h4>
                                            <p class="text-gray-600 text-sm">Lấy trực tiếp từ nguồn hàng</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">🏭</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Nguồn gốc rõ ràng</h4>
                                            <p class="text-gray-600 text-sm">Kết nối trực tiếp nhà sản xuất</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">🤝</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Tư vấn trực tiếp</h4>
                                            <p class="text-gray-600 text-sm">Hỗ trợ cá nhân hóa, tận tình</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center bg-white/70 rounded-xl p-4 shadow-sm">
                                        <div
                                            class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                            <span class="text-xl">📦</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800">Số lượng lớn</h4>
                                            <p class="text-gray-600 text-sm">Phù hợp bán buôn, đại lý</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Offline Stats -->
                                <div class="grid grid-cols-2 gap-4 mb-8">
                                    <div
                                        class="text-center bg-gradient-to-br from-green-500 to-emerald-600 text-white rounded-xl p-4">
                                        <div class="text-2xl font-bold">500+</div>
                                        <p class="text-sm opacity-90">Đại lý uy tín</p>
                                    </div>
                                    <div
                                        class="text-center bg-gradient-to-br from-emerald-600 to-green-500 text-white rounded-xl p-4">
                                        <div class="text-2xl font-bold">30%</div>
                                        <p class="text-sm opacity-90">Tiết kiệm chi phí</p>
                                    </div>
                                </div>

                                <!-- Offline CTA -->
                                <button onclick="window.location.href='{{route('home.sanpham.dai_ly')}}'"
                                    class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white py-4 rounded-2xl font-bold text-lg hover:shadow-xl hover:shadow-green-300/50 transition-all duration-300 transform hover:scale-105">
                                    🏪 Khám phá sản phẩm Offline
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Comparison Section -->
                    <div class="mt-20">
                        <div class="bg-gradient-to-r from-purple-100 to-blue-100 rounded-3xl p-8 shadow-xl">
                            <h3 class="text-3xl font-bold text-center text-gray-800 mb-8">So sánh nhanh</h3>

                            <div class="grid md:grid-cols-3 gap-8">
                                <div class="bg-white rounded-2xl p-6 shadow-lg">
                                    <h4 class="text-xl font-bold text-pink-600 mb-4 flex items-center">
                                        <span class="mr-2">📱</span> TikTok Shop
                                    </h4>
                                    <ul class="space-y-3 text-gray-700">
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Phù hợp
                                            Gen Z, nội dung viral</li>
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Bán hàng
                                            qua video, livestream</li>
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Hoa hồng
                                            cao, thanh toán nhanh</li>
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Xu hướng
                                            thời trang, làm đẹp</li>
                                    </ul>
                                </div>

                                <div class="bg-white rounded-2xl p-6 shadow-lg">
                                    <h4 class="text-xl font-bold text-orange-600 mb-4 flex items-center">
                                        <span class="mr-2">🛒</span> Shopee
                                    </h4>
                                    <ul class="space-y-3 text-gray-700">
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Đa dạng
                                            sản phẩm, mọi lứa tuổi</li>
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Uy tín
                                            cao, bảo vệ người mua</li>
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Flash
                                            sale, ưu đãi thường xuyên</li>
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Điện tử,
                                            gia dụng, sách vở</li>
                                    </ul>
                                </div>

                                <div class="bg-white rounded-2xl p-6 shadow-lg">
                                    <h4 class="text-xl font-bold text-green-600 mb-4 flex items-center">
                                        <span class="mr-2">🏬</span> Đại lý Offline
                                    </h4>
                                    <ul class="space-y-3 text-gray-700">
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Giá tốt
                                            nhất thị trường</li>
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Lấy trực
                                            tiếp từ nguồn</li>
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Tư vấn cá
                                            nhân hóa</li>
                                        <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Phù hợp
                                            bán buôn, số lượng lớn</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Success Stories -->
                    <div class="mt-20">
                        <h3 class="text-4xl font-bold text-center text-gray-800 mb-12">Câu chuyện thành công</h3>

                        <div class="grid md:grid-cols-3 gap-8">
                            <div class="bg-white rounded-2xl p-6 shadow-xl border-l-4 border-pink-500">
                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center mr-4">
                                        <span class="text-xl">👩</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">Minh Anh</h4>
                                        <p class="text-gray-600 text-sm">TikToker 500K follow</p>
                                    </div>
                                </div>
                                <p class="text-gray-700 mb-4">"Từ khi bán hàng trên TikTok, mình kiếm được 50 triệu/tháng
                                    chỉ từ hoa hồng affiliate!"</p>
                                <div class="text-pink-600 font-bold">💰 50,000,000 VNĐ/tháng</div>
                            </div>

                            <div class="bg-white rounded-2xl p-6 shadow-xl border-l-4 border-orange-500">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mr-4">
                                        <span class="text-xl">👨</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">Văn Đức</h4>
                                        <p class="text-gray-600 text-sm">Blogger công nghệ</p>
                                    </div>
                                </div>
                                <p class="text-gray-700 mb-4">"Shopee affiliate giúp mình có thu nhập ổn định từ review sản
                                    phẩm điện tử."</p>
                                <div class="text-orange-600 font-bold">💰 35,000,000 VNĐ/tháng</div>
                            </div>

                            <div class="bg-white rounded-2xl p-6 shadow-xl border-l-4 border-purple-500">
                                <div class="flex items-center mb-4">
                                    <div
                                        class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                        <span class="text-xl">👩‍💼</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">Thu Hà</h4>
                                        <p class="text-gray-600 text-sm">Mẹ bỉm sữa</p>
                                    </div>
                                </div>
                                <p class="text-gray-700 mb-4">"Làm affiliate part-time, mình vẫn có thu nhập khá để lo cho
                                    gia đình."</p>
                                <div class="text-purple-600 font-bold">💰 20,000,000 VNĐ/tháng</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Call to Action -->
            <section class="py-20 bg-gradient-to-r from-purple-600 via-pink-600 to-red-600 mt-20 rounded-3xl">
                <div class="container mx-auto px-6 text-center text-white">
                    <h2 class="text-5xl font-bold mb-6">Bắt đầu hành trình kiếm tiền ngay hôm nay!</h2>
                    <p class="text-xl mb-12 max-w-3xl mx-auto">
                        Không cần vốn, không cần kho hàng. Chỉ cần một chiếc điện thoại và sự nhiệt huyết, bạn đã có thể bắt
                        đầu kiếm tiền từ affiliate marketing.
                    </p>

                    <div class="flex flex-col lg:flex-row gap-6 justify-center items-center">
                        <button onclick="window.location.href='{{ route('home.sanpham.tiktok') }}'"
                            class="bg-white text-pink-600 px-8 py-4 rounded-full font-bold text-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                            🎯 Bắt đầu với TikTok
                        </button>
                        <span class="text-white/70 text-lg hidden lg:block">hoặc</span>
                        <button onclick="window.location.href='{{ route('home.sanpham.shoppe') }}'"
                            class="bg-white text-orange-600 px-8 py-4 rounded-full font-bold text-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                            🛍️ Bắt đầu với Shopee
                        </button>
                        <span class="text-white/70 text-lg hidden lg:block">hoặc</span>
                        <button onclick="window.location.href='{{ route('home.sanpham.dai_ly') }}'"
                            class="bg-white text-green-600 px-8 py-4 rounded-full font-bold text-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                            🏪 Bắt đầu với Offline
                        </button>
                    </div>
                </div>
            </section>
        </div>
        <script>
            let currentPage = 'home'; // Track current page for navigation

            // Homepage navigation functions
            function scrollToPlatforms() {
                document.getElementById('platformsSection').scrollIntoView({
                    behavior: 'smooth'
                });
            }
        </script>
        <script>
            (function() {
                function c() {
                    var b = a.contentDocument || a.contentWindow.document;
                    if (b) {
                        var d = b.createElement('script');
                        d.innerHTML =
                            "window.__CF$cv$params={r:'96cc2b3ac2b49ce4',t:'MTc1NDc5NDA1MC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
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
    @endsection
