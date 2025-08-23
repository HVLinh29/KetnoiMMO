@extends('layout')
@section('main')
    <div id="shopProfilePage">


        <section class="bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 text-white py-8 md:py-16">
            <div class="container mx-auto px-4 md:px-6">
                <div class="flex items-center mb-4 md:mb-6">
                    <button onclick="history.back()"
                        class="bg-white/20 hover:bg-white/30 text-white px-3 py-2 md:px-4 md:py-2 rounded-lg mr-4 transition-all text-sm md:text-base">
                        ← Quay lại
                    </button>
                </div>

                <div class="flex flex-col md:flex-row md:items-center space-y-4 md:space-y-0">
                    <div
                        class="w-20 h-20 md:w-24 md:h-24 bg-white/20 rounded-full flex items-center justify-center text-white text-2xl md:text-3xl font-bold md:mr-6 mx-auto md:mx-0 flex-shrink-0">
                        @if ($shop->avatar)
                            <img src="{{ asset('storage/avatars/' . $shop->avatar) }}" alt="avatar"
                                class="w-full h-full object-cover rounded-full">
                        @else
                            <span>{{ mb_substr($shop->ten_shop ?? $shop->fullname, 0, 2) }}</span>
                        @endif
                    </div>
                    <div class="flex-1 text-center md:text-left">

                        <h1 class="text-2xl md:text-4xl font-bold mb-2">{{ $shop->ten_shop ?? $shop->fullname }}</h1>
                        <p class="text-base md:text-xl mb-4">{{ $shop->mo_ta ?? '' }}</p>
                        <div
                            class="flex flex-col sm:flex-row items-center justify-center md:justify-start space-y-2 sm:space-y-0 sm:space-x-6">
                            <div class="flex items-center bg-white/10 rounded-lg px-3 py-1">
                                <span class="mr-2">👁️</span>
                                <span class="text-sm md:text-base">{{ number_format($totalViews) }} lượt xem</span>
                            </div>
                            <div class="flex items-center bg-white/10 rounded-lg px-3 py-1">
                                <span class="mr-2">📦</span>
                                <span class="text-sm md:text-base">{{ number_format($totalProducts) }} sản phẩm</span>
                            </div>
                            <div class="flex items-center bg-white/10 rounded-lg px-3 py-1">
                                <span class="mr-2">🔗</span>
                                <span class="text-sm md:text-base">{{ number_format($totalClicks) }} lượt lấy link</span>
                            </div>
                            <button id="contactBtn" type="button"
                                class="bg-white border border-gray-300 text-gray-600 px-4 py-2 md:px-6 md:py-3 rounded-lg font-semibold hover:bg-gray-50 transition-all text-sm md:text-base flex items-center gap-2">
                                <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none' viewBox='0 0 24 24'
                                    stroke='currentColor'>
                                    <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2'
                                        d='M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2zm10-10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z' />
                                </svg>
                                Liên hệ
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Shop Stats -->
        <section class="py-8 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="grid md:grid-cols-4 gap-6">
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="text-3xl font-bold text-purple-600 mb-2">{{ number_format($totalProducts) }}</div>
                        <p class="text-gray-600">Sản phẩm</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2">{{ number_format($totalViews) }}</div>
                        <p class="text-gray-600">Lượt xem</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2">{{ number_format($totalClicks) }}</div>
                        <p class="text-gray-600">Lượt lấy link</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="text-3xl font-bold text-red-600 mb-2">{{ $ctr }}%</div>
                        <p class="text-gray-600">Tỷ lệ chuyển đổi</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Shop Products -->
        @include('pages.affpage.dailyaff_product', [
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'hotProducts' => $hotProducts,
            'top10Products' => $top10Products,
            'totalProducts' => $totalProducts,
            'totalViews' => $totalViews,
            'totalClicks' => $totalClicks,
            'ctr' => $ctr,
            'history' => $history,
            'fuzzy_keywords' => $fuzzy_keywords,
        ])
        </section>

        <!-- TikTok Services Promotion for Shop -->


        <section class="py-12 bg-gradient-to-br from-pink-50 via-purple-50 to-indigo-50 relative overflow-hidden">
            <!-- Animated background elements -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
                <div class="absolute top-10 left-10 w-20 h-20 bg-pink-300 rounded-full opacity-20 animate-bounce"></div>
                <div class="absolute top-32 right-20 w-16 h-16 bg-purple-300 rounded-full opacity-30 animate-pulse"></div>
                <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-blue-300 rounded-full opacity-25 animate-ping"></div>
                <div class="absolute bottom-32 right-1/3 w-24 h-24 bg-indigo-300 rounded-full opacity-20 animate-bounce"
                    style="animation-delay: 1s;"></div>
            </div>

            <div class="container mx-auto px-6 relative z-10">
                <!-- Top Promotion Banner -->
                <div
                    class="bg-gradient-to-r from-red-500 via-orange-500 to-yellow-500 text-white rounded-2xl p-4 mb-6 text-center shadow-2xl animate-pulse border-4 border-yellow-300">
                    <div class="flex flex-col md:flex-row items-center justify-center gap-2 md:gap-4">
                        <span class="text-lg md:text-xl font-black">🎉 ƯU ĐÃI KHỦNG 10% (1/8 - 31/12)</span>
                        <span class="text-sm md:text-base font-bold bg-white text-red-600 px-3 py-1 rounded-full">VD: Nạp
                            100 triệu → Khuyến mãi 10 triệu!</span>
                    </div>
                </div>

                <div
                    class="bg-gradient-to-br from-white via-pink-50 to-purple-100 rounded-3xl shadow-2xl p-4 md:p-8 border-4 border-gradient-to-r from-pink-400 to-purple-500 relative overflow-hidden">
                    <!-- Glowing effect -->
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-pink-400/10 via-purple-400/10 to-blue-400/10 rounded-3xl blur-xl">
                    </div>
                    <div class="relative z-10">
                        <div class="text-center mb-6 md:mb-8">


                            <div
                                class="w-20 h-20 bg-gradient-to-br from-pink-400 via-purple-500 to-blue-500 rounded-full mx-auto mb-6 flex items-center justify-center shadow-2xl animate-bounce">
                                <span class="text-3xl">🚀</span>
                            </div>
                            <h2
                                class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-pink-600 via-purple-600 to-blue-600 mb-4 animate-pulse">
                                DỊCH VỤ TĂNG TƯƠNG TÁC MXH #1 VIỆT NAM
                            </h2>
                            <p class="text-xl text-gray-700 font-semibold mb-4">⚡ Tăng Follow - Like - View SIÊU TỐC trong 5
                                phút!</p>
                            <div class="flex justify-center items-center gap-4 flex-wrap">
                                <span
                                    class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-bold text-lg border-2 border-green-300 animate-pulse">✅
                                    99.9% Thành Công</span>
                                <span
                                    class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full font-bold text-lg border-2 border-blue-300 animate-pulse">🏆
                                    50,000+ Khách Hàng</span>
                                <span
                                    class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full font-bold text-lg border-2 border-yellow-300 animate-pulse">⭐
                                    5 Sao Đánh Giá</span>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-3 gap-6 mb-8">
                            <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                                <div
                                    class="w-12 h-12 bg-pink-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                                    <span class="text-xl">👥</span>
                                </div>
                                <h3 class="font-semibold text-gray-800 mb-2">Tăng Follow</h3>
                                <p class="text-gray-600 text-sm">Tăng nhanh số lượng follow để đủ điều kiện mở shop</p>
                            </div>

                            <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                                <div
                                    class="w-12 h-12 bg-purple-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                                    <span class="text-xl">❤️</span>
                                </div>
                                <h3 class="font-semibold text-gray-800 mb-2">Tăng Like & View</h3>
                                <p class="text-gray-600 text-sm">Tăng tương tác để video được đẩy mạnh hơn</p>
                            </div>

                            <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                                <div
                                    class="w-12 h-12 bg-blue-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                                    <span class="text-xl">📺</span>
                                </div>
                                <h3 class="font-semibold text-gray-800 mb-2">Hỗ trợ Live</h3>
                                <p class="text-gray-600 text-sm">Tăng viewer cho livestream bán hàng</p>
                            </div>
                        </div>

                        <!-- Services Grid -->
                        <div class="grid lg:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                            <!-- Facebook Services -->
                            <div
                                class="bg-gradient-to-br from-white to-blue-50 rounded-2xl p-6 shadow-2xl border-2 border-blue-300 hover:shadow-3xl hover:scale-105 transition-all duration-300 relative overflow-hidden">
                                <!-- Glowing border effect -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-blue-400/20 to-blue-600/20 rounded-2xl blur-sm">
                                </div>
                                <div class="relative z-10">
                                    <div class="flex items-center mb-4">
                                        <div
                                            class="w-14 h-14 bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 rounded-xl flex items-center justify-center mr-3 shadow-xl animate-pulse">
                                            <span class="text-white text-2xl font-bold">f</span>
                                        </div>
                                        <div>
                                            <h3 class="text-2xl font-black text-blue-800">Facebook</h3>
                                            <span
                                                class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold animate-bounce">HOT
                                                🔥</span>
                                        </div>
                                    </div>
                                    <div class="space-y-3">
                                        <div
                                            class="flex justify-between items-center py-3 px-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border-l-4 border-blue-500 hover:shadow-lg transition-all">
                                            <span class="text-gray-800 font-semibold">👍 Tăng Like Bài Viết</span>
                                            <div class="text-right">
                                                <span class="line-through text-gray-400 text-sm">30đ</span>
                                                <span class="font-black text-blue-600 text-lg ml-2">15đ/like</span>
                                            </div>
                                        </div>
                                        <div
                                            class="flex justify-between items-center py-3 px-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border-l-4 border-blue-500 hover:shadow-lg transition-all">
                                            <span class="text-gray-800 font-semibold">💬 Tăng Like Comment</span>
                                            <div class="text-right">
                                                <span class="line-through text-gray-400 text-sm">54đ</span>
                                                <span class="font-black text-blue-600 text-lg ml-2">27đ/like</span>
                                            </div>
                                        </div>
                                        <div
                                            class="flex justify-between items-center py-3 px-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border-l-4 border-blue-500 hover:shadow-lg transition-all">
                                            <span class="text-gray-800 font-semibold">📤 Share Bài Viết</span>
                                            <div class="text-right">
                                                <span class="line-through text-gray-400 text-sm">240đ</span>
                                                <span class="font-black text-blue-600 text-lg ml-2">120đ/share</span>
                                            </div>
                                        </div>
                                        <div
                                            class="flex justify-between items-center py-3 px-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border-l-4 border-blue-500 hover:shadow-lg transition-all">
                                            <span class="text-gray-800 font-semibold">👀 Tăng View Story</span>
                                            <div class="text-right">
                                                <span class="line-through text-gray-400 text-sm">14đ</span>
                                                <span class="font-black text-blue-600 text-lg ml-2">7đ/view</span>
                                            </div>
                                        </div>
                                        <div
                                            class="flex justify-between items-center py-3 px-4 bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-lg border-l-4 border-yellow-500 hover:shadow-lg transition-all">
                                            <span class="text-gray-800 font-semibold">⭐ Like Bài Viết VIP</span>
                                            <div class="text-right">
                                                <span
                                                    class="bg-yellow-500 text-white px-2 py-1 rounded text-xs font-bold">BEST
                                                    SELLER</span>
                                                <span class="font-black text-yellow-600 text-lg ml-2">9đ/like</span>
                                            </div>
                                        </div>
                                        <div
                                            class="flex justify-between items-center py-3 px-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border-l-4 border-blue-500 hover:shadow-lg transition-all">
                                            <span class="text-gray-800 font-semibold">📺 Mắt LiveStream</span>
                                            <div class="text-right">
                                                <span class="line-through text-gray-400 text-sm">8đ</span>
                                                <span class="font-black text-blue-600 text-lg ml-2">4đ/mắt</span>
                                            </div>
                                        </div>
                                        <div
                                            class="flex justify-between items-center py-3 px-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border-l-4 border-blue-500 hover:shadow-lg transition-all">
                                            <span class="text-gray-800 font-semibold">👥 Tăng Follow</span>
                                            <div class="text-right">
                                                <span class="line-through text-gray-400 text-sm">66đ</span>
                                                <span class="font-black text-blue-600 text-lg ml-2">33đ/follow</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TikTok Services -->
                            <div
                                class="bg-gradient-to-br from-white to-pink-50 rounded-2xl p-6 shadow-2xl border-2 border-pink-300 hover:shadow-3xl hover:scale-105 transition-all duration-300 relative overflow-hidden">
                                <!-- Glowing border effect -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-pink-400/20 to-red-600/20 rounded-2xl blur-sm">
                                </div>
                                <div class="relative z-10">
                                    <div class="flex items-center mb-4">
                                        <div
                                            class="w-14 h-14 bg-gradient-to-br from-pink-500 via-red-500 to-purple-600 rounded-xl flex items-center justify-center mr-3 shadow-xl animate-pulse">
                                            <span class="text-white text-2xl">🎵</span>
                                        </div>
                                        <div>
                                            <h3 class="text-2xl font-black text-pink-800">TikTok</h3>
                                            <span
                                                class="bg-gradient-to-r from-pink-500 to-red-500 text-white px-2 py-1 rounded-full text-xs font-bold animate-bounce">TRENDING
                                                🚀</span>
                                        </div>
                                    </div>
                                    <div class="space-y-3">
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-700 text-sm">👥 Tăng Follow</span>
                                            <span class="font-bold text-pink-600">30đ/follow</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-700 text-sm">❤️ Thả Tim Video</span>
                                            <span class="font-bold text-pink-600">18đ/tim</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-700 text-sm">💾 Lượt Lưu Video</span>
                                            <span class="font-bold text-pink-600">5đ/lượt</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-700 text-sm">👀 Tăng View Video</span>
                                            <span class="font-bold text-pink-600">1đ/view</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-700 text-sm">📤 Share Video</span>
                                            <span class="font-bold text-pink-600">9đ/share</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-700 text-sm">📺 View Livestream</span>
                                            <span class="font-bold text-pink-600">5đ/view</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2">
                                            <span class="text-gray-700 text-sm">⭐ Thả Tim VIP</span>
                                            <span class="font-bold text-pink-600">25đ/tim</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Instagram & Others -->
                            <div
                                class="bg-white rounded-2xl p-6 shadow-lg border border-purple-100 hover:shadow-xl transition-all duration-300">
                                <div class="space-y-6">
                                    <!-- Instagram -->
                                    <div>
                                        <div class="flex items-center mb-3">
                                            <div
                                                class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                                                <span class="text-white text-lg">📷</span>
                                            </div>
                                            <h4 class="text-lg font-bold text-gray-800">Instagram</h4>
                                        </div>
                                        <div class="space-y-2">
                                            <div class="flex justify-between items-center py-1">
                                                <span class="text-gray-700 text-sm">❤️ Tăng Like</span>
                                                <span class="font-bold text-purple-600">21đ/like</span>
                                            </div>
                                            <div class="flex justify-between items-center py-1">
                                                <span class="text-gray-700 text-sm">👥 Tăng Follow</span>
                                                <span class="font-bold text-purple-600">9đ/follow</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- YouTube -->
                                    <div>
                                        <div class="flex items-center mb-3">
                                            <div
                                                class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-lg flex items-center justify-center mr-3">
                                                <span class="text-white text-lg">▶️</span>
                                            </div>
                                            <h4 class="text-lg font-bold text-gray-800">YouTube</h4>
                                        </div>
                                        <div class="flex justify-between items-center py-1">
                                            <span class="text-gray-700 text-sm">📺 Subscribe</span>
                                            <span class="font-bold text-red-600">132đ/sub</span>
                                        </div>
                                    </div>

                                    <!-- Facebook Page -->
                                    <div>
                                        <div class="flex items-center mb-3">
                                            <div
                                                class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                                                <span class="text-white text-lg">📄</span>
                                            </div>
                                            <h4 class="text-lg font-bold text-gray-800">FB Page</h4>
                                        </div>
                                        <div class="space-y-2">
                                            <div class="flex justify-between items-center py-1">
                                                <span class="text-gray-700 text-sm">👍 Like Fanpage</span>
                                                <span class="font-bold text-indigo-600">30đ/like</span>
                                            </div>
                                            <div class="flex justify-between items-center py-1">
                                                <span class="text-gray-700 text-sm">👥 Thành viên Group</span>
                                                <span class="font-bold text-indigo-600">45đ/like</span>
                                            </div>
                                            <div class="flex justify-between items-center py-1">
                                                <span class="text-gray-700 text-sm">⭐ Đánh giá Fanpage</span>
                                                <span class="font-bold text-indigo-600">60đ/vote</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Free Services Banner -->
                        <div
                            class="bg-gradient-to-r from-green-400 via-emerald-500 to-teal-500 rounded-3xl p-8 mb-8 text-white text-center relative overflow-hidden shadow-2xl">
                            <!-- Animated background -->
                            <div class="absolute inset-0 bg-gradient-to-r from-green-300/30 to-teal-300/30 animate-pulse">
                            </div>
                            <div class="relative z-10">
                                <div class="text-6xl mb-4 animate-bounce">🎁</div>
                                <h3 class="text-4xl font-black mb-4 animate-pulse">MIỄN PHÍ 100% - KHÔNG MẤT TIỀN!</h3>
                                <p class="text-xl mb-6 font-semibold">⚡ Nhận ngay dịch vụ miễn phí để trải nghiệm chất
                                    lượng!</p>
                                <div class="grid md:grid-cols-2 gap-6">
                                    <div
                                        class="bg-white/30 backdrop-blur-sm rounded-2xl p-6 border-2 border-white/50 hover:scale-105 transition-all">
                                        <div class="text-3xl mb-2">📘</div>
                                        <span class="font-black text-2xl block">Facebook Miễn Phí</span>
                                        <div
                                            class="text-xl font-bold bg-white text-green-600 px-3 py-1 rounded-full inline-block mt-2">
                                            0đ/like & follow</div>
                                        <p class="text-sm mt-2 opacity-90">Tặng 100 like hoặc 50 follow</p>
                                    </div>
                                    <div
                                        class="bg-white/30 backdrop-blur-sm rounded-2xl p-6 border-2 border-white/50 hover:scale-105 transition-all">
                                        <div class="text-3xl mb-2">🎵</div>
                                        <span class="font-black text-2xl block">TikTok Miễn Phí</span>
                                        <div
                                            class="text-xl font-bold bg-white text-green-600 px-3 py-1 rounded-full inline-block mt-2">
                                            0đ/view</div>
                                        <p class="text-sm mt-2 opacity-90">Tặng 1000 view cho video mới</p>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="bg-white rounded-xl p-6 mb-6">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800">Cam kết chất lượng</h3>
                                    <p class="text-gray-600">Hơn 50,000 khách hàng tin tưởng</p>
                                </div>
                                <div class="text-right">
                                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-medium">Uy
                                        tín #1</span>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-4 mb-4">
                                <div class="flex items-center text-gray-600">
                                    <span class="text-green-500 mr-2">✓</span>
                                    <span>Tăng follow TikTok từ 1K-100K</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <span class="text-green-500 mr-2">✓</span>
                                    <span>Tăng like, view, comment</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <span class="text-green-500 mr-2">✓</span>
                                    <span>Hỗ trợ livestream viewer</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <span class="text-green-500 mr-2">✓</span>
                                    <span>Giá cả cạnh tranh nhất</span>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">


                            <a href="https://tangviewmxh.com/" target="_blank"
                                class="inline-block bg-gradient-to-r from-red-500 via-pink-500 via-purple-500 to-blue-500 text-white px-4 md:px-12 py-4 md:py-6 rounded-2xl font-black text-lg md:text-2xl hover:shadow-2xl transition-all transform hover:scale-110 hover:rotate-2 shadow-2xl animate-pulse border-4 border-yellow-400 w-full md:w-auto text-center">
                                🚀 TRUY CẬP NGAY TANGVIEWMXH.COM 🚀
                            </a>

                            <div class="mt-6 space-y-3">
                                <div
                                    class="flex justify-center items-center gap-3 md:gap-6 text-gray-600 text-sm md:text-lg flex-wrap">
                                    <span class="flex items-center gap-1 md:gap-2 font-semibold">🛡️ Bảo hành trọn
                                        đời</span>
                                    <span class="flex items-center gap-1 md:gap-2 font-semibold">💬 Hỗ trợ 24/7</span>
                                    <span class="flex items-center gap-1 md:gap-2 font-semibold">🏆 Uy tín #1 VN</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>


    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const contactBtn = document.getElementById('contactBtn');
            if (contactBtn) {
                contactBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    Swal.fire({
                        title: 'Liên hệ shop',
                        html: `<div style='font-size:1.2em'><b>Thông tin liên hệ:</b> <a href='tel:{{ $shopPhone }}' class='text-blue-600 underline'>{{ $shopPhone }}</a></div>`,
                        icon: 'info',
                        confirmButtonText: 'Đóng',
                    });
                });
            }
        });
    </script>
@endsection
