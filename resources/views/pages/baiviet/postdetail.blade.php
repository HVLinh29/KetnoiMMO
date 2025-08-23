@extends('layout')
@section('main')
    <div class="min-h-screen bg-gradient-to-br from-orange-50 via-amber-50 to-yellow-50">
        <!-- Breadcrumb -->
        <div class="bg-white shadow-sm border-b border-gray-100 pt-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <nav class="flex items-center space-x-2 text-sm">
                    <!-- Trang chủ -->
                    <a href="{{ route('home') }}"
                        class="text-gray-500 hover:text-orange-600 transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        Trang chủ
                    </a>

                    <!-- mũi tên -->
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>

                    <!-- Danh mục -->
                    <a href="{{ url('bai-viet?category=' . $post->category->slug) }}"
                        class="text-gray-500 hover:text-orange-600 transition-colors duration-200">
                        @if ($post->category->slug === 'nha-khoa')
                            🦷 {{ $post->category->name }}
                        @elseif($post->category->slug === 'spa')
                            💆‍♀️ {{ $post->category->name }}
                        @else
                            📂 {{ $post->category->name }}
                        @endif
                    </a>

                    <!-- mũi tên -->
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>

                    <!-- Tên bài viết -->
                    <span
                        class="text-orange-600 font-medium truncate max-w-[150px] sm:max-w-[250px] md:max-w-[400px] block">
                        {{ $post->name }}
                    </span>
                </nav>
            </div>
        </div>


        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <div class="lg:col-span-8">
                    <!-- Article Header -->
                    <div class="bg-white rounded-3xl shadow-xl overflow-hidden mb-8">
                        <!-- Featured Image -->
                        <div class="relative h-64 sm:h-80 lg:h-96 bg-gray-100 flex items-center justify-center">
                            @if ($post->image)
                                <img src="{{ Storage::url($post->image) }}" alt="{{ $post->name }}"
                                    class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/20"></div>
                            @else
                                <!-- fallback nếu chưa có ảnh -->
                                <svg class="w-24 h-24 sm:w-32 sm:h-32 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                    </path>
                                </svg>
                            @endif
                        </div>

                        <!-- Article Info -->
                        <div class="p-6 sm:p-8 lg:p-10">
                            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 mb-6 leading-tight">
                                {{ $post->name }}
                            </h1>

                            <!-- Meta Info -->
                            <div class="flex flex-wrap items-center gap-6 mb-8 text-sm text-gray-600">
                                <!-- Thời gian đăng -->
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $post->created_at->diffForHumans() }}
                                </div>

                                <!-- Danh mục -->
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                        </path>
                                    </svg>
                                    {{ $post->category->name ?? 'Chưa phân loại' }}
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Article Content -->
                    <div class="bg-white rounded-3xl shadow-xl p-6 sm:p-8 lg:p-10 mb-8">
                        <div class="prose prose-lg max-w-none">
                            {!! $post->description !!}
                        </div>
                    </div>
                </div>


                <!-- Sidebar -->
                <div class="lg:col-span-4">
                    <div class="sticky top-8 space-y-6">
                        <!-- Business Owner Card -->
                        <div
                            class="bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600 rounded-3xl p-6 text-white shadow-2xl">
                            <h3 class="text-xl font-bold mb-3 text-center">🏢 Chủ Spa, Nha Khoa</h3>
                            <p class="text-center text-sm mb-4 opacity-90">✨ Tìm kiếm được nhiều khách hàng tiềm năng - Miễn
                                phí hoàn toàn!</p>
                            <div class="space-y-3">
                                <button onclick="window.location.href='{{ route('home') }}'"
                                    class="w-full bg-white text-blue-600 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition-all duration-300 shadow-lg text-sm">
                                    🏥 Đăng Ký Đối Tác Miễn Phí
                                </button>
                                <button onclick="window.location.href='{{ route('home') }}'"
                                    class="w-full bg-green-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-600 transition-all duration-300 shadow-lg text-sm">
                                    🛍️ Đăng Sản Phẩm Affiliate
                                </button>
                            </div>
                        </div>

                        <!-- User Services Card -->
                        <div class="bg-white rounded-3xl shadow-xl p-6 border-2 border-orange-200">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">👥 Người Dùng</h3>
                            <p class="text-center text-sm text-gray-600 mb-4">🚀 Tìm spa, nha khoa nhanh chóng - Sản phẩm
                                affiliate dễ dàng!</p>
                            <div class="space-y-3">
                                <button onclick="window.location.href='{{ route('home') }}'"
                                    class="w-full bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300 shadow-lg text-sm">
                                    🔍 Tìm Spa/Nha Khoa Gần Nhất
                                </button>
                                <button onclick="window.location.href='{{ route('home') }}'"
                                    class="w-full bg-gradient-to-r from-purple-500 to-pink-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300 shadow-lg text-sm">
                                    💰 Kho Sản Phẩm Affiliate Khổng Lồ
                                </button>
                            </div>
                        </div>

                        <!-- TimNhanh.vn Stats -->
                        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl shadow-xl p-6 text-white">
                            <h3 class="text-xl font-bold mb-4 text-center">📊 Tại Sao Chọn TimNhanh.vn?</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-emerald-100">Đối tác:</span>
                                    <span class="font-semibold text-white">10,000+</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-emerald-100">Người dùng:</span>
                                    <span class="font-semibold text-white">500,000+</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-emerald-100">Sản phẩm Aff:</span>
                                    <span class="font-semibold text-yellow-300">50,000+</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-emerald-100">Đánh giá:</span>
                                    <span class="font-semibold text-yellow-300">4.9/5 ⭐</span>
                                </div>
                            </div>
                        </div>

                        <!-- Special Offer -->
                        <div
                            class="bg-gradient-to-br from-orange-500 to-red-600 rounded-3xl p-6 text-white shadow-2xl border-4 border-yellow-400">
                            <h3 class="text-xl font-bold mb-3 text-center">🔥 Ưu Đãi Cho Đối Tác</h3>
                            <div class="text-center mb-4">
                                <p class="text-lg font-bold text-yellow-200">🎁 FREE HOÀN TOÀN</p>
                                <p class="text-sm opacity-90">Đăng ký đối tác - Đăng tin - Quản lý khách hàng</p>
                            </div>
                            <button onclick="window.location.href='{{ route('home') }}'"
                                class="w-full bg-white text-orange-600 px-6 py-3 rounded-xl font-bold hover:bg-yellow-100 transition-all duration-300 shadow-lg">
                                🚀 Đăng Ký Ngay - Miễn Phí
                            </button>
                        </div>

                        <!-- Benefits Highlight -->
                        <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-3xl p-6 text-white shadow-2xl">
                            <h3 class="text-lg font-bold mb-4 text-center">💎 Lợi Ích Vượt Trội</h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center space-x-3">
                                    <span class="text-yellow-300">✓</span>
                                    <span>Tìm kiếm nhanh chóng theo vị trí</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="text-yellow-300">✓</span>
                                    <span>Kho sản phẩm affiliate theo ngành hàng</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="text-yellow-300">✓</span>
                                    <span>Đánh giá uy tín từ khách hàng thật</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="text-yellow-300">✓</span>
                                    <span>Hỗ trợ 24/7 - Hoàn toàn miễn phí</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

            <!-- Related Articles Section -->
            <div class="mt-16">
                <div class="bg-white rounded-3xl shadow-xl p-6 sm:p-8 lg:p-10">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 flex items-center">
                            <div class="w-1 h-8 bg-gradient-to-b from-orange-500 to-red-600 rounded-full mr-4"></div>
                            🔗 Bài Viết Liên Quan
                        </h2>
                        <div class="flex space-x-2">
                            <button id="prevBtn"
                                class="w-10 h-10 bg-gray-100 hover:bg-orange-500 hover:text-white rounded-full flex items-center justify-center transition-all duration-300 shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button id="nextBtn"
                                class="w-10 h-10 bg-gray-100 hover:bg-orange-500 hover:text-white rounded-full flex items-center justify-center transition-all duration-300 shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Related Articles Slider -->
                    <div class="relative overflow-hidden">
                        <div id="relatedSlider" class="flex transition-transform duration-500 ease-in-out">
                            @foreach ($relatedPosts as $related)
                                <div class="flex-none w-full sm:w-1/2 lg:w-1/3 px-3">
                                    <article
                                        class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                                        <div class="relative">
                                            <div
                                                class="h-48 bg-gradient-to-br from-pink-400 to-rose-600 flex items-center justify-center">
                                                @if ($related->category->slug === 'nha-khoa')
                                                    <span class="text-5xl">🦷</span>
                                                @elseif($related->category->slug === 'spa')
                                                    <span class="text-5xl">💆‍♀️</span>
                                                @else
                                                    <span class="text-5xl">📝</span>
                                                @endif
                                            </div>
                                            <div class="absolute top-4 left-4">
                                                <span
                                                    class="bg-pink-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                                    {{ $related->category->slug === 'nha-khoa' ? '🦷 Nha Khoa' : ($related->category->slug === 'spa' ? '💆‍♀️ Spa' : $related->category->name) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="p-6">
                                            <h3 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2">
                                                <a href="{{ route('post.detail', $related->slug) }}"
                                                    class="hover:text-pink-600">
                                                    {{ $related->name }}
                                                </a>
                                            </h3>
                                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                                {{ $related->short_description ?? 'Xem chi tiết bài viết...' }}
                                            </p>
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs text-gray-500">
                                                    {{ $related->created_at->diffForHumans() }}
                                                </span>
                                                <a href="{{ route('post.detail', $related->slug) }}"
                                                    class="text-pink-600 font-semibold hover:text-pink-800 transition-colors text-sm">
                                                    Xem chi tiết →
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>


                    <!-- Slider Indicators -->
                    <div class="flex justify-center mt-6 space-x-2">
                        <div id="indicator-0"
                            class="w-3 h-3 bg-orange-500 rounded-full cursor-pointer transition-all duration-300"></div>
                        <div id="indicator-1"
                            class="w-3 h-3 bg-gray-300 rounded-full cursor-pointer transition-all duration-300"></div>
                        <div id="indicator-2"
                            class="w-3 h-3 bg-gray-300 rounded-full cursor-pointer transition-all duration-300"></div>
                        <div id="indicator-3"
                            class="w-3 h-3 bg-gray-300 rounded-full cursor-pointer transition-all duration-300"></div>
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

        .prose {
            max-width: none;
        }

        .prose h2 {
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        .prose p {
            margin-bottom: 1rem;
        }

        .prose ul {
            margin-bottom: 1rem;
        }

        /* Smooth scrolling for slider */
        #relatedSlider {
            scroll-behavior: smooth;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .prose {
                font-size: 0.875rem;
            }

            .prose h2 {
                font-size: 1.5rem;
            }

            .prose h3 {
                font-size: 1.25rem;
            }
        }

        /* Animation for smooth transitions */
        .transition-transform {
            transition: transform 0.5s ease-in-out;
        }

        /* Hover effects */
        .transform:hover {
            transform: translateY(-8px);
        }

        /* Custom scrollbar for mobile */
        @media (max-width: 1024px) {
            .overflow-x-auto::-webkit-scrollbar {
                height: 4px;
            }

            .overflow-x-auto::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 10px;
            }

            .overflow-x-auto::-webkit-scrollbar-thumb {
                background: #f97316;
                border-radius: 10px;
            }

            .overflow-x-auto::-webkit-scrollbar-thumb:hover {
                background: #ea580c;
            }
        }
    </style>

    <script>
        // Related Articles Slider
        let currentSlide = 0;
        const slider = document.getElementById('relatedSlider');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const indicators = document.querySelectorAll('[id^="indicator-"]');

        // Calculate slides based on screen size
        function getSlidesPerView() {
            if (window.innerWidth >= 1024) return 3; // lg and up
            if (window.innerWidth >= 640) return 2; // sm and up
            return 1; // mobile
        }

        function getTotalSlides() {
            const slidesPerView = getSlidesPerView();
            const totalItems = 6; // Total number of articles
            return Math.ceil(totalItems / slidesPerView);
        }

        function updateSlider() {
            const slidesPerView = getSlidesPerView();
            const slideWidth = 100 / slidesPerView;
            const translateX = -(currentSlide * slideWidth);
            slider.style.transform = `translateX(${translateX}%)`;

            // Update indicators
            indicators.forEach((indicator, index) => {
                if (index < getTotalSlides()) {
                    indicator.style.display = 'block';
                    if (index === currentSlide) {
                        indicator.classList.remove('bg-gray-300');
                        indicator.classList.add('bg-orange-500');
                    } else {
                        indicator.classList.remove('bg-orange-500');
                        indicator.classList.add('bg-gray-300');
                    }
                } else {
                    indicator.style.display = 'none';
                }
            });
        }

        function nextSlide() {
            const totalSlides = getTotalSlides();
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }

        function prevSlide() {
            const totalSlides = getTotalSlides();
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlider();
        }

        // Event listeners
        nextBtn.addEventListener('click', nextSlide);
        prevBtn.addEventListener('click', prevSlide);

        // Indicator clicks
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                if (index < getTotalSlides()) {
                    currentSlide = index;
                    updateSlider();
                }
            });
        });

        // Auto-slide functionality
        let autoSlideInterval = setInterval(nextSlide, 5000);

        // Pause auto-slide on hover
        slider.addEventListener('mouseenter', () => {
            clearInterval(autoSlideInterval);
        });

        slider.addEventListener('mouseleave', () => {
            autoSlideInterval = setInterval(nextSlide, 5000);
        });

        // Touch/swipe support for mobile
        let startX = 0;
        let endX = 0;

        slider.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
        });

        slider.addEventListener('touchend', (e) => {
            endX = e.changedTouches[0].clientX;
            handleSwipe();
        });

        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = startX - endX;

            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    nextSlide();
                } else {
                    prevSlide();
                }
            }
        }

        // Handle window resize
        window.addEventListener('resize', () => {
            currentSlide = 0; // Reset to first slide on resize
            updateSlider();
        });

        // Initialize slider
        updateSlider();

        // Heart icon toggle functionality
        document.querySelectorAll('.bg-white\\/90').forEach(button => {
            if (button.querySelector('svg[viewBox="0 0 20 20"]')) {
                button.addEventListener('click', function(e) {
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

        // Smooth scroll to top when clicking breadcrumb
        // document.querySelectorAll('nav a').forEach(link => {
        //     link.addEventListener('click', function(e) {
        //         e.preventDefault();
        //         window.scrollTo({
        //             top: 0,
        //             behavior: 'smooth'
        //         });
        //     });
        // });
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // CTA button interactions
        document.querySelectorAll('button').forEach(button => {
            if (button.textContent.includes('Đặt Lịch') ||
                button.textContent.includes('Chat Zalo') ||
                button.textContent.includes('Gọi Ngay') ||
                button.textContent.includes('Xem Bản Đồ')) {

                button.addEventListener('click', function() {
                    // Add ripple effect
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple');
                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);

                    // Simulate action
                    console.log('Action:', this.textContent);
                });
            }
        });

        // Add ripple effect CSS
        const style = document.createElement('style');
        style.textContent = `
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    button {
        position: relative;
        overflow: hidden;
    }
`;
        document.head.appendChild(style);
    </script>
@endsection
