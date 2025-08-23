@extends('layout')
@section('main')
    <div class="min-h-screen bg-gradient-to-br from-orange-50 via-amber-50 to-yellow-50">
        <!-- Header Section -->
        {{-- <div class="bg-gradient-to-r from-orange-500 via-red-500 to-pink-500 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">🌟 timnhanh.vn</h1>
                    <p class="text-xl md:text-2xl mb-6">Nền tảng kết nối Spa • Nha Khoa • Sản Phẩm Affiliate</p>

                    <!-- Search Bar -->
                    <div class="max-w-2xl mx-auto relative">
                        <input type="text" placeholder="🔍 Tìm kiếm spa, nha khoa, sản phẩm..."
                            class="w-full px-6 py-4 pl-12 text-gray-800 rounded-2xl shadow-lg focus:ring-4 focus:ring-white/30 focus:outline-none text-lg">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <button
                            class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-2 rounded-xl hover:from-orange-600 hover:to-red-600 transition-all duration-300">
                            Tìm kiếm
                        </button>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="w-full px-2 sm:px-4 lg:px-8 py-4 sm:py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-8 max-w-full">

                <!-- Left Sidebar - Advertisement -->
                <div class="lg:col-span-3 order-3 lg:order-1">
                    <div class="sticky top-8 space-y-6">
                        <!-- Ad Banner 1 - Tìm Spa Nha Khoa -->
                        <div
                            class="bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600 rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 text-white shadow-xl sm:shadow-2xl transform hover:scale-105 transition-all duration-500 animate-pulse-glow relative overflow-hidden">
                            <!-- Floating particles effect -->
                            <div class="absolute inset-0 overflow-hidden">
                                <div class="absolute w-4 h-4 bg-white/20 rounded-full animate-float-1"
                                    style="top: 20%; left: 10%;"></div>
                                <div class="absolute w-3 h-3 bg-white/30 rounded-full animate-float-2"
                                    style="top: 60%; right: 15%;"></div>
                                <div class="absolute w-2 h-2 bg-white/25 rounded-full animate-float-3"
                                    style="top: 80%; left: 20%;"></div>
                                <div class="absolute w-5 h-5 bg-white/15 rounded-full animate-float-4"
                                    style="top: 40%; right: 25%;"></div>
                            </div>

                            <div class="text-center relative z-10">
                                <div
                                    class="w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 mx-auto mb-3 sm:mb-4 lg:mb-6 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm animate-bounce-slow">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 lg:w-10 lg:h-10 animate-pulse" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-lg sm:text-xl lg:text-2xl mb-2 sm:mb-3 lg:mb-4 animate-fade-in">🔍
                                    Tìm Spa & Nha Khoa</h3>
                                <p class="text-sm sm:text-base lg:text-lg opacity-95 mb-3 sm:mb-4 lg:mb-6 leading-relaxed">
                                    Bạn muốn tìm spa, nha khoa uy tín gần nhà? Chúng tôi kết nối bạn với hàng ngàn cơ sở
                                    chất lượng cao!</p>
                                <div class="space-y-2 sm:space-y-3 mb-3 sm:mb-4 lg:mb-6">
                                    <div class="flex items-center justify-center text-xs sm:text-sm gap-2">
                                        <span class="bg-white/20 px-2 sm:px-3 py-1 rounded-full animate-shimmer">✨ Uy
                                            tín</span>
                                        <span class="bg-white/20 px-2 sm:px-3 py-1 rounded-full animate-shimmer-delay">🏆
                                            Chất lượng</span>
                                    </div>
                                </div>
                                <div class="space-y-2 sm:space-y-3">
                                    <button
                                        class="w-full bg-white text-pink-600 px-4 sm:px-6 lg:px-8 py-3 sm:py-4 rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base lg:text-lg hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                        💆‍♀️ Tìm Spa Ngay
                                    </button>
                                    <button
                                        class="w-full bg-white text-blue-600 px-4 sm:px-6 lg:px-8 py-3 sm:py-4 rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base lg:text-lg hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                        🦷 Tìm Nha Khoa Ngay
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Ad Banner 2 - Affiliate -->
                        <div
                            class="bg-gradient-to-br from-green-500 via-emerald-500 to-teal-600 rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 text-white shadow-xl sm:shadow-2xl transform hover:scale-105 transition-all duration-500 animate-pulse-glow-green relative overflow-hidden">
                            <!-- Money floating effect -->
                            <div class="absolute inset-0 overflow-hidden">
                                <div class="absolute text-2xl animate-money-float-1" style="top: 15%; left: 15%;">💰</div>
                                <div class="absolute text-xl animate-money-float-2" style="top: 70%; right: 20%;">💎</div>
                                <div class="absolute text-lg animate-money-float-3" style="top: 85%; left: 25%;">🎯</div>
                                <div class="absolute text-2xl animate-money-float-4" style="top: 45%; right: 10%;">🚀</div>
                            </div>

                            <div class="text-center relative z-10">
                                <div
                                    class="w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 mx-auto mb-3 sm:mb-4 lg:mb-6 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm animate-spin-slow">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 lg:w-10 lg:h-10 animate-pulse" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-lg sm:text-xl lg:text-2xl mb-2 sm:mb-3 lg:mb-4 animate-fade-in">
                                    🛍️ Sản Phẩm Affiliate</h3>
                                <p class="text-sm sm:text-base lg:text-lg opacity-95 mb-3 sm:mb-4 lg:mb-6 leading-relaxed">
                                    Tìm sản phẩm làm affiliate trên TikTok & Shopee dễ dàng! Vô vàn sản phẩm hot trend, hoa
                                    hồng hấp dẫn.</p>
                                <div class="space-y-2 sm:space-y-3 mb-3 sm:mb-4 lg:mb-6">
                                    <div class="flex items-center justify-center text-xs sm:text-sm gap-2">
                                        <span class="bg-white/20 px-2 sm:px-3 py-1 rounded-full animate-wiggle">📱
                                            TikTok</span>
                                        <span class="bg-white/20 px-2 sm:px-3 py-1 rounded-full animate-wiggle-delay">🛒
                                            Shopee</span>
                                    </div>
                                </div>
                                <button
                                    class="w-full bg-white text-green-600 px-4 sm:px-6 lg:px-8 py-3 sm:py-4 rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base lg:text-lg hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 animate-bounce-subtle">
                                    💸 Khám Phá Ngay
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-6 order-1 lg:order-2">
                    <!-- Category Filter -->
                    <div class="bg-white rounded-xl sm:rounded-2xl shadow-lg p-4 sm:p-6 mb-4 sm:mb-6 lg:mb-8">
                        <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-800 mb-3 sm:mb-4 flex items-center">
                            <div
                                class="w-2 h-2 sm:w-3 sm:h-3 bg-gradient-to-r from-orange-400 to-red-500 rounded-full mr-2 sm:mr-3">
                            </div>
                            Danh Mục
                        </h2>
                        <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-2 sm:gap-3 lg:gap-4">

                            {{-- Tất cả --}}
                            <a href="{{ route('post.home', ['category' => 'all']) }}"
                                class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 rounded-lg sm:rounded-xl font-semibold text-xs sm:text-sm lg:text-base shadow-lg transition-all duration-300 transform hover:scale-105
           {{ $category == 'all' || !$category ? 'bg-gradient-to-r from-orange-500 to-red-500 text-white' : 'bg-white border-2 border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300' }}">
                                🏥 Tất Cả
                            </a>

                            {{-- Nha Khoa --}}
                            <a href="{{ route('post.home', ['category' => 'nha-khoa']) }}"
                                class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 rounded-lg sm:rounded-xl font-semibold text-xs sm:text-sm lg:text-base transition-all duration-300
           {{ $category == 'nha-khoa' ? 'bg-gradient-to-r from-orange-500 to-red-500 text-white' : 'bg-white border-2 border-blue-200 text-blue-600 hover:bg-blue-50 hover:border-blue-300' }}">
                                🦷 Nha Khoa
                            </a>

                            {{-- Spa --}}
                            <a href="{{ route('post.home', ['category' => 'spa']) }}"
                                class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 rounded-lg sm:rounded-xl font-semibold text-xs sm:text-sm lg:text-base transition-all duration-300
           {{ $category == 'spa' ? 'bg-gradient-to-r from-orange-500 to-red-500 text-white' : 'bg-white border-2 border-pink-200 text-pink-600 hover:bg-pink-50 hover:border-pink-300' }}">
                                💆‍♀️ Spa
                            </a>

                            {{-- Affiliate --}}
                            <a href="{{ route('post.home', ['category' => 'affiliate']) }}"
                                class="px-3 sm:px-4 lg:px-6 py-2 sm:py-3 rounded-lg sm:rounded-xl font-semibold text-xs sm:text-sm lg:text-base transition-all duration-300
           {{ $category == 'affiliate' ? 'bg-gradient-to-r from-orange-500 to-red-500 text-white' : 'bg-white border-2 border-green-200 text-green-600 hover:bg-green-50 hover:border-green-300' }}">
                                🛒 Affiliate
                            </a>
                        </div>
                    </div>


                    <!-- Posts Grid -->
                 <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
                        {{-- @foreach ($posts as $post)
                            <article
                                class="bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">

                                <!-- Ảnh bài viết -->
                                <div class="relative">
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}"
                                        class="w-full h-64 object-cover"> <!-- ảnh dài hơn -->

                                    <!-- Danh mục -->
                                    <div class="absolute top-2 sm:top-4 left-2 sm:left-4">
                                        @php
                                            $icon = '';
                                            if (Str::contains(strtolower($post->category->name), 'nha khoa')) {
                                                $icon = '🦷';
                                            } elseif (Str::contains(strtolower($post->category->name), 'spa')) {
                                                $icon = '💆‍♀️';
                                            } elseif (Str::contains(strtolower($post->category->name), 'aff')) {
                                                $icon = '🛒';
                                            }
                                        @endphp

                                        <span
                                            class="bg-blue-500 text-white px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">
                                            {{ $icon }} {{ $post->category->name }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Nội dung bài viết -->
                                <div class="p-3 sm:p-4 lg:p-6">
                                    <h3
                                        class="text-sm sm:text-base lg:text-xl font-bold text-gray-800 mb-2 sm:mb-3 line-clamp-2">
                                        {{ $post->name }}
                                    </h3>

                                    <p class="text-xs sm:text-sm lg:text-base text-gray-600 mb-3 sm:mb-4 line-clamp-3">
                                        {{ $post->short_description }}
                                    </p>

                                    <div class="flex items-center justify-between">
                                        <!-- Thời gian đăng -->
                                        <div class="flex items-center text-xs sm:text-sm text-gray-500">
                                            <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $post->created_at->diffForHumans() }}
                                        </div>

                                        <!-- Nút xem chi tiết -->
                                        <button type="button"
                                            onclick="window.location='{{ route('post.detail', ['slug' => $post->slug]) }}'"
                                            class="text-pink-600 font-semibold hover:text-pink-800 transition-colors">
                                            Xem chi tiết →
                                        </button>

                                    </div>
                                </div>
                            </article>
                        @endforeach --}}
                        @foreach ($posts as $post)
                            <a href="{{ route('post.detail', ['slug' => $post->slug]) }}" class="block">
                                <article
                                    class="bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 cursor-pointer">

                                    <!-- Ảnh bài viết -->
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}"
                                            class="w-full h-64 object-cover">

                                        <!-- Danh mục -->
                                        <div class="absolute top-2 sm:top-4 left-2 sm:left-4">
                                            @php
                                                $icon = '';
                                                if (Str::contains(strtolower($post->category->name), 'nha khoa')) {
                                                    $icon = '🦷';
                                                } elseif (Str::contains(strtolower($post->category->name), 'spa')) {
                                                    $icon = '💆‍♀️';
                                                } elseif (Str::contains(strtolower($post->category->name), 'aff')) {
                                                    $icon = '🛒';
                                                }
                                            @endphp
                                            <span
                                                class="bg-blue-500 text-white px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">
                                                {{ $icon }} {{ $post->category->name }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Nội dung -->
                                    <div class="p-3 sm:p-4 lg:p-6">
                                        <h3
                                            class="text-sm sm:text-base lg:text-xl font-bold text-gray-800 mb-2 sm:mb-3 line-clamp-2">
                                            {{ $post->name }}
                                        </h3>

                                        <p class="text-xs sm:text-sm lg:text-base text-gray-600 mb-3 sm:mb-4 line-clamp-3">
                                            {{ $post->short_description }}
                                        </p>

                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center text-xs sm:text-sm text-gray-500">
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ $post->created_at->diffForHumans() }}
                                            </div>
                                            <span class="text-pink-600 font-semibold">Xem chi tiết →</span>
                                        </div>
                                    </div>
                                </article>
                            </a>
                        @endforeach

                    </div>


                    <!-- Pagination -->
                    <div class="mt-12 flex justify-center">
                        <div class="flex items-center space-x-2">

                            {{-- Nút Trước --}}
                            @if ($posts->onFirstPage())
                                <button class="px-4 py-2 text-gray-400 bg-white rounded-lg border cursor-not-allowed">
                                    ← Trước
                                </button>
                            @else
                                <a href="{{ $posts->previousPageUrl() }}"
                                    class="px-4 py-2 text-gray-500 bg-white rounded-lg border hover:bg-gray-50 transition-colors">
                                    ← Trước
                                </a>
                            @endif

                            {{-- Các số trang --}}
                            @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                                @if ($page == $posts->currentPage())
                                    <span
                                        class="px-4 py-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-lg font-semibold">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="px-4 py-2 text-gray-700 bg-white rounded-lg border hover:bg-gray-50 transition-colors">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Nút Sau --}}
                            @if ($posts->hasMorePages())
                                <a href="{{ $posts->nextPageUrl() }}"
                                    class="px-4 py-2 text-gray-700 bg-white rounded-lg border hover:bg-gray-50 transition-colors">
                                    Sau →
                                </a>
                            @else
                                <button class="px-4 py-2 text-gray-400 bg-white rounded-lg border cursor-not-allowed">
                                    Sau →
                                </button>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- Right Sidebar - Advertisement -->
                <div class="lg:col-span-3 order-2 lg:order-3">
                    <div class="sticky top-8 space-y-4 sm:space-y-6">
                        <!-- Ad Banner 3 - Dành cho chủ spa/nha khoa -->
                        <div
                            class="bg-gradient-to-br from-orange-500 via-red-500 to-pink-600 rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 text-white shadow-xl sm:shadow-2xl transform hover:scale-105 transition-all duration-500 animate-pulse-glow-orange relative overflow-hidden">
                            <!-- Business icons floating -->
                            <div class="absolute inset-0 overflow-hidden">
                                <div class="absolute text-2xl animate-business-float-1" style="top: 10%; left: 10%;">🏪
                                </div>
                                <div class="absolute text-xl animate-business-float-2" style="top: 65%; right: 15%;">📈
                                </div>
                                <div class="absolute text-lg animate-business-float-3" style="top: 85%; left: 20%;">💼
                                </div>
                                <div class="absolute text-2xl animate-business-float-4" style="top: 35%; right: 25%;">🤝
                                </div>
                            </div>

                            <div class="text-center relative z-10">
                                <div
                                    class="w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 mx-auto mb-3 sm:mb-4 lg:mb-6 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm animate-pulse-ring">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 lg:w-10 lg:h-10 animate-pulse" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-lg sm:text-xl lg:text-2xl mb-2 sm:mb-3 lg:mb-4 animate-fade-in">
                                    🏪 Chủ Spa, Nha Khoa & Shop</h3>
                                <p class="text-sm sm:text-base lg:text-lg opacity-95 mb-3 sm:mb-4 lg:mb-6 leading-relaxed">
                                    Bạn là chủ spa, chủ nha khoa, chủ shop muốn tăng khách hàng? Hoặc tìm cộng tác viên làm
                                    affiliate? Liên hệ ngay!</p>
                                <div class="space-y-2 sm:space-y-3 mb-3 sm:mb-4 lg:mb-6">
                                    <div
                                        class="flex items-center justify-center text-xs sm:text-sm gap-1 sm:gap-2 flex-wrap">
                                        <span class="bg-white/20 px-2 sm:px-3 py-1 rounded-full animate-tada">💆‍♀️
                                            Spa</span>
                                        <span class="bg-white/20 px-2 sm:px-3 py-1 rounded-full animate-tada-delay">🦷 Nha
                                            Khoa</span>
                                        <span class="bg-white/20 px-2 sm:px-3 py-1 rounded-full animate-tada-delay-2">🛍️
                                            Shop</span>
                                    </div>
                                </div>
                                <button
                                    class="w-full bg-white text-orange-600 px-4 sm:px-6 lg:px-8 py-3 sm:py-4 rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base lg:text-lg hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 animate-glow">
                                    📞 Liên Hệ Ngay
                                </button>
                            </div>
                        </div>

                        <!-- Ad Banner 4 - Platform Features -->
                        <div
                            class="bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-600 rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 text-white shadow-xl sm:shadow-2xl transform hover:scale-105 transition-all duration-500 animate-pulse-glow-purple relative overflow-hidden">
                            <!-- Premium stars floating -->
                            <div class="absolute inset-0 overflow-hidden">
                                <div class="absolute text-2xl animate-star-twinkle-1" style="top: 15%; left: 15%;">⭐</div>
                                <div class="absolute text-xl animate-star-twinkle-2" style="top: 70%; right: 20%;">🌟
                                </div>
                                <div class="absolute text-lg animate-star-twinkle-3" style="top: 85%; left: 25%;">✨</div>
                                <div class="absolute text-2xl animate-star-twinkle-4" style="top: 45%; right: 10%;">💫
                                </div>
                            </div>

                            <div class="text-center relative z-10">
                                <div
                                    class="w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 mx-auto mb-3 sm:mb-4 lg:mb-6 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm animate-rotate-slow">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 lg:w-10 lg:h-10 animate-pulse" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-lg sm:text-xl lg:text-2xl mb-2 sm:mb-3 lg:mb-4 animate-fade-in">
                                    🌟 Tanger Premium</h3>
                                <p class="text-sm sm:text-base lg:text-lg opacity-95 mb-3 sm:mb-4 lg:mb-6 leading-relaxed">
                                    Nền tảng kết nối hàng đầu Việt Nam. Uy tín - Chất lượng - Hiệu quả. Hàng nghìn đối tác
                                    tin tưởng!</p>
                                <div class="space-y-2 sm:space-y-3 mb-3 sm:mb-4 lg:mb-6">
                                    <div class="flex items-center justify-center text-xs sm:text-sm gap-2">
                                        <span class="bg-white/20 px-2 sm:px-3 py-1 rounded-full animate-rainbow">⭐ 5
                                            sao</span>
                                        <span class="bg-white/20 px-2 sm:px-3 py-1 rounded-full animate-rainbow-delay">🏆
                                            #1</span>
                                    </div>
                                </div>
                                <button
                                    class="w-full bg-white text-purple-600 px-4 sm:px-6 lg:px-8 py-3 sm:py-4 rounded-xl sm:rounded-2xl font-bold text-sm sm:text-base lg:text-lg hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 animate-heartbeat">
                                    🚀 Tham Gia Ngay
                                </button>
                            </div>
                        </div>

                        <!-- Trending Topics -->
                        <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl sm:shadow-2xl p-4 sm:p-6 lg:p-8">
                            <h3
                                class="font-bold text-lg sm:text-xl lg:text-2xl text-gray-800 mb-4 sm:mb-6 flex items-center">
                                <div
                                    class="w-3 h-3 sm:w-4 sm:h-4 bg-gradient-to-r from-orange-400 to-red-500 rounded-full mr-2 sm:mr-3">
                                </div>
                                🔥 Xu Hướng Hot
                            </h3>
                            <div class="space-y-3 sm:space-y-4">
                                <div
                                    class="flex items-center justify-between p-3 sm:p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl sm:rounded-2xl hover:from-blue-100 hover:to-purple-100 transition-all duration-300 cursor-pointer transform hover:scale-105">
                                    <span
                                        class="text-sm sm:text-base lg:text-lg font-semibold text-gray-700">#NiềngRăngInvisalign</span>
                                    <span class="text-xs sm:text-sm text-red-500 font-bold">🔥 Hot</span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-3 sm:p-4 bg-gradient-to-r from-pink-50 to-rose-50 rounded-xl sm:rounded-2xl hover:from-pink-100 hover:to-rose-100 transition-all duration-300 cursor-pointer transform hover:scale-105">
                                    <span
                                        class="text-sm sm:text-base lg:text-lg font-semibold text-gray-700">#SpaThưGiãn</span>
                                    <span class="text-xs sm:text-sm text-green-500 font-bold">📈 Trending</span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-3 sm:p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl sm:rounded-2xl hover:from-green-100 hover:to-emerald-100 transition-all duration-300 cursor-pointer transform hover:scale-105">
                                    <span
                                        class="text-sm sm:text-base lg:text-lg font-semibold text-gray-700">#SkincareKorea</span>
                                    <span class="text-xs sm:text-sm text-blue-500 font-bold">⭐ New</span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-3 sm:p-4 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl sm:rounded-2xl hover:from-yellow-100 hover:to-orange-100 transition-all duration-300 cursor-pointer transform hover:scale-105">
                                    <span
                                        class="text-sm sm:text-base lg:text-lg font-semibold text-gray-700">#TikTokAffiliate</span>
                                    <span class="text-xs sm:text-sm text-purple-500 font-bold">💎 VIP</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        /* Floating particles animations */
        @keyframes float-1 {

            0%,
            100% {
                transform: translateY(0px) translateX(0px);
            }

            25% {
                transform: translateY(-10px) translateX(5px);
            }

            50% {
                transform: translateY(-5px) translateX(-3px);
            }

            75% {
                transform: translateY(-15px) translateX(2px);
            }
        }

        @keyframes float-2 {

            0%,
            100% {
                transform: translateY(0px) translateX(0px);
            }

            33% {
                transform: translateY(-8px) translateX(-4px);
            }

            66% {
                transform: translateY(-12px) translateX(6px);
            }
        }

        @keyframes float-3 {

            0%,
            100% {
                transform: translateY(0px) translateX(0px);
            }

            50% {
                transform: translateY(-6px) translateX(-2px);
            }
        }

        @keyframes float-4 {

            0%,
            100% {
                transform: translateY(0px) translateX(0px);
            }

            25% {
                transform: translateY(-12px) translateX(-5px);
            }

            75% {
                transform: translateY(-8px) translateX(4px);
            }
        }

        .animate-float-1 {
            animation: float-1 4s ease-in-out infinite;
        }

        .animate-float-2 {
            animation: float-2 3s ease-in-out infinite;
        }

        .animate-float-3 {
            animation: float-3 5s ease-in-out infinite;
        }

        .animate-float-4 {
            animation: float-4 3.5s ease-in-out infinite;
        }

        /* Money floating animations */
        @keyframes money-float-1 {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.7;
            }

            50% {
                transform: translateY(-20px) rotate(10deg);
                opacity: 1;
            }
        }

        @keyframes money-float-2 {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.8;
            }

            50% {
                transform: translateY(-15px) rotate(-8deg);
                opacity: 1;
            }
        }

        @keyframes money-float-3 {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.6;
            }

            50% {
                transform: translateY(-10px) rotate(5deg);
                opacity: 1;
            }
        }

        @keyframes money-float-4 {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
                opacity: 0.9;
            }

            50% {
                transform: translateY(-25px) rotate(-12deg);
                opacity: 1;
            }
        }

        .animate-money-float-1 {
            animation: money-float-1 3s ease-in-out infinite;
        }

        .animate-money-float-2 {
            animation: money-float-2 4s ease-in-out infinite;
        }

        .animate-money-float-3 {
            animation: money-float-3 3.5s ease-in-out infinite;
        }

        .animate-money-float-4 {
            animation: money-float-4 2.5s ease-in-out infinite;
        }

        /* Business floating animations */
        @keyframes business-float-1 {

            0%,
            100% {
                transform: translateY(0px) scale(1);
                opacity: 0.8;
            }

            50% {
                transform: translateY(-15px) scale(1.1);
                opacity: 1;
            }
        }

        @keyframes business-float-2 {

            0%,
            100% {
                transform: translateY(0px) scale(1);
                opacity: 0.7;
            }

            50% {
                transform: translateY(-12px) scale(1.05);
                opacity: 1;
            }
        }

        @keyframes business-float-3 {

            0%,
            100% {
                transform: translateY(0px) scale(1);
                opacity: 0.9;
            }

            50% {
                transform: translateY(-8px) scale(1.08);
                opacity: 1;
            }
        }

        @keyframes business-float-4 {

            0%,
            100% {
                transform: translateY(0px) scale(1);
                opacity: 0.6;
            }

            50% {
                transform: translateY(-18px) scale(1.12);
                opacity: 1;
            }
        }

        .animate-business-float-1 {
            animation: business-float-1 3.2s ease-in-out infinite;
        }

        .animate-business-float-2 {
            animation: business-float-2 2.8s ease-in-out infinite;
        }

        .animate-business-float-3 {
            animation: business-float-3 4.1s ease-in-out infinite;
        }

        .animate-business-float-4 {
            animation: business-float-4 3.7s ease-in-out infinite;
        }

        /* Star twinkling animations */
        @keyframes star-twinkle-1 {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 0.8;
            }

            25% {
                transform: scale(1.2) rotate(90deg);
                opacity: 1;
            }

            50% {
                transform: scale(0.8) rotate(180deg);
                opacity: 0.6;
            }

            75% {
                transform: scale(1.1) rotate(270deg);
                opacity: 1;
            }
        }

        @keyframes star-twinkle-2 {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.3) rotate(180deg);
                opacity: 1;
            }
        }

        @keyframes star-twinkle-3 {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 0.9;
            }

            33% {
                transform: scale(0.7) rotate(120deg);
                opacity: 0.5;
            }

            66% {
                transform: scale(1.2) rotate(240deg);
                opacity: 1;
            }
        }

        @keyframes star-twinkle-4 {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 0.6;
            }

            50% {
                transform: scale(1.4) rotate(360deg);
                opacity: 1;
            }
        }

        .animate-star-twinkle-1 {
            animation: star-twinkle-1 2s ease-in-out infinite;
        }

        .animate-star-twinkle-2 {
            animation: star-twinkle-2 3s ease-in-out infinite;
        }

        .animate-star-twinkle-3 {
            animation: star-twinkle-3 2.5s ease-in-out infinite;
        }

        .animate-star-twinkle-4 {
            animation: star-twinkle-4 1.8s ease-in-out infinite;
        }

        /* Glow effects */
        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(59, 130, 246, 0.4);
            }

            50% {
                box-shadow: 0 0 40px rgba(59, 130, 246, 0.8);
            }
        }

        @keyframes pulse-glow-green {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(34, 197, 94, 0.4);
            }

            50% {
                box-shadow: 0 0 40px rgba(34, 197, 94, 0.8);
            }
        }

        @keyframes pulse-glow-orange {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(249, 115, 22, 0.4);
            }

            50% {
                box-shadow: 0 0 40px rgba(249, 115, 22, 0.8);
            }
        }

        @keyframes pulse-glow-purple {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(147, 51, 234, 0.4);
            }

            50% {
                box-shadow: 0 0 40px rgba(147, 51, 234, 0.8);
            }
        }

        .animate-pulse-glow {
            animation: pulse-glow 3s ease-in-out infinite;
        }

        .animate-pulse-glow-green {
            animation: pulse-glow-green 3s ease-in-out infinite;
        }

        .animate-pulse-glow-orange {
            animation: pulse-glow-orange 3s ease-in-out infinite;
        }

        .animate-pulse-glow-purple {
            animation: pulse-glow-purple 3s ease-in-out infinite;
        }

        /* Additional animations */
        @keyframes bounce-slow {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes bounce-subtle {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-3px);
            }
        }

        @keyframes spin-slow {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes rotate-slow {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        @keyframes wiggle {

            0%,
            100% {
                transform: rotate(0deg);
            }

            25% {
                transform: rotate(-3deg);
            }

            75% {
                transform: rotate(3deg);
            }
        }

        @keyframes tada {
            0% {
                transform: scale(1);
            }

            10%,
            20% {
                transform: scale(0.9) rotate(-3deg);
            }

            30%,
            50%,
            70%,
            90% {
                transform: scale(1.1) rotate(3deg);
            }

            40%,
            60%,
            80% {
                transform: scale(1.1) rotate(-3deg);
            }

            100% {
                transform: scale(1) rotate(0);
            }
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
            }

            70% {
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(255, 255, 255, 0);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
            }
        }

        @keyframes glow {

            0%,
            100% {
                box-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
            }

            50% {
                box-shadow: 0 0 20px rgba(255, 255, 255, 0.8);
            }
        }

        @keyframes heartbeat {

            0%,
            100% {
                transform: scale(1);
            }

            14% {
                transform: scale(1.05);
            }

            28% {
                transform: scale(1);
            }

            42% {
                transform: scale(1.05);
            }

            70% {
                transform: scale(1);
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

        .animate-bounce-slow {
            animation: bounce-slow 2s ease-in-out infinite;
        }

        .animate-bounce-subtle {
            animation: bounce-subtle 2s ease-in-out infinite;
        }

        .animate-spin-slow {
            animation: spin-slow 8s linear infinite;
        }

        .animate-rotate-slow {
            animation: rotate-slow 10s linear infinite;
        }

        .animate-fade-in {
            animation: fade-in 1s ease-out;
        }

        .animate-shimmer {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        .animate-shimmer-delay {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s infinite 0.5s;
        }

        .animate-wiggle {
            animation: wiggle 1s ease-in-out infinite;
        }

        .animate-wiggle-delay {
            animation: wiggle 1s ease-in-out infinite 0.3s;
        }

        .animate-tada {
            animation: tada 2s ease-in-out infinite;
        }

        .animate-tada-delay {
            animation: tada 2s ease-in-out infinite 0.5s;
        }

        .animate-tada-delay-2 {
            animation: tada 2s ease-in-out infinite 1s;
        }

        .animate-pulse-ring {
            animation: pulse-ring 2s ease-out infinite;
        }

        .animate-glow {
            animation: glow 2s ease-in-out infinite;
        }

        .animate-heartbeat {
            animation: heartbeat 1.5s ease-in-out infinite;
        }

        .animate-rainbow {
            animation: rainbow 3s linear infinite;
        }

        .animate-rainbow-delay {
            animation: rainbow 3s linear infinite 1s;
        }

        /* Responsive improvements */
        @media (max-width: 1024px) {
            .lg\:col-span-3 {
                grid-column: span 12 / span 12;
            }

            .lg\:col-span-6 {
                grid-column: span 12 / span 12;
            }
        }

        @media (max-width: 768px) {
            .sticky {
                position: relative;
            }

            /* Reduce animation intensity on mobile */
            .animate-pulse-glow,
            .animate-pulse-glow-green,
            .animate-pulse-glow-orange,
            .animate-pulse-glow-purple {
                animation-duration: 4s;
            }

            .animate-float-1,
            .animate-float-2,
            .animate-float-3,
            .animate-float-4 {
                animation-duration: 6s;
            }

            /* Disable hover effects on mobile */
            .transform:hover {
                transform: none !important;
            }

            /* Reduce floating particles on mobile */
            .animate-money-float-1,
            .animate-money-float-2,
            .animate-money-float-3,
            .animate-money-float-4,
            .animate-business-float-1,
            .animate-business-float-2,
            .animate-business-float-3,
            .animate-business-float-4,
            .animate-star-twinkle-1,
            .animate-star-twinkle-2,
            .animate-star-twinkle-3,
            .animate-star-twinkle-4 {
                opacity: 0.3;
                animation-duration: 8s;
            }
        }

        /* iPhone 4/5 specific optimizations */
        @media (max-width: 320px) {
            .text-4xl {
                font-size: 1.875rem !important;
            }

            .text-3xl {
                font-size: 1.5rem !important;
            }

            .px-6 {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            .py-4 {
                padding-top: 0.75rem !important;
                padding-bottom: 0.75rem !important;
            }

            .mb-6 {
                margin-bottom: 1rem !important;
            }

            .space-y-6>*+* {
                margin-top: 1rem !important;
            }

            .gap-8 {
                gap: 1rem !important;
            }

            /* Smaller floating elements on very small screens */
            .animate-money-float-1,
            .animate-money-float-2,
            .animate-money-float-3,
            .animate-money-float-4,
            .animate-business-float-1,
            .animate-business-float-2,
            .animate-business-float-3,
            .animate-business-float-4,
            .animate-star-twinkle-1,
            .animate-star-twinkle-2,
            .animate-star-twinkle-3,
            .animate-star-twinkle-4 {
                font-size: 1rem !important;
                opacity: 0.2;
            }
        }
    </style>

    <script>
        // Category filter functionality
        document.querySelectorAll('button').forEach(button => {
            if (button.textContent.includes('Tất Cả') || button.textContent.includes('Nha Khoa') ||
                button.textContent.includes('Spa') || button.textContent.includes('Affiliate')) {
                button.addEventListener('click', function() {
                    // Remove active class from all category buttons
                    document.querySelectorAll('button').forEach(btn => {
                        if (btn.textContent.includes('🏥') || btn.textContent.includes('🦷') ||
                            btn.textContent.includes('💆‍♀️') || btn.textContent.includes('🛍️')) {
                            btn.className = btn.className.replace(
                                /bg-gradient-to-r from-orange-500 to-red-500 text-white/,
                                'bg-white border-2 border-gray-200 text-gray-700');
                        }
                    });

                    // Add active class to clicked button
                    this.className = this.className.replace(/bg-white border-2 border-\w+-200 text-\w+-600/,
                        'bg-gradient-to-r from-orange-500 to-red-500 text-white');
                });
            }
        });

        // Search functionality
        document.querySelector('input[type="text"]').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value;
                console.log('Searching for:', searchTerm);
                // Add search logic here
            }
        });

        // Heart icon toggle
        document.querySelectorAll('article').forEach(article => {
            const heartIcon = article.querySelector('svg[viewBox="0 0 24 24"]');
            if (heartIcon && heartIcon.parentElement.classList.contains('bg-white/90')) {
                heartIcon.parentElement.addEventListener('click', function(e) {
                    e.preventDefault();
                    const svg = this.querySelector('svg');
                    if (svg.classList.contains('text-red-500')) {
                        svg.classList.remove('text-red-500');
                        svg.classList.add('text-gray-400');
                        svg.setAttribute('fill', 'none');
                    } else {
                        svg.classList.remove('text-gray-400');
                        svg.classList.add('text-red-500');
                        svg.setAttribute('fill', 'currentColor');
                    }
                });
            }
        });

        // Smooth scroll for pagination
        document.querySelectorAll('button').forEach(button => {
            if (button.textContent.includes('Trước') || button.textContent.includes('Sau') ||
                /^\d+$/.test(button.textContent.trim())) {
                button.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }
        });
    </script>
@endsection
