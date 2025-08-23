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
                        🛒 {{ $post->category->name }}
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

                <!-- Main Content -->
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
                        @foreach ($randomProducts as $index => $product)
                            <div
                                class="bg-gradient-to-br 
                @if ($index % 4 === 0) from-pink-500 to-rose-600 
                @elseif($index % 4 === 1) from-blue-500 to-indigo-600 
                @elseif($index % 4 === 2) from-green-500 to-emerald-600 
                @else from-purple-500 to-pink-600 @endif
                rounded-3xl p-6 text-white shadow-2xl">

                                <h3 class="text-xl font-bold mb-4 text-center">
                                    🔥 {{ $product->productType->name ?? 'Sản phẩm' }}
                                </h3>

                                <div class="text-center mb-4">
                                    <div
                                        class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                        <img src="{{ asset('storage/' . $product->main_image) }}"
                                            alt="{{ $product->name }}" class="w-12 h-12 object-contain">
                                    </div>
                                    <p class="mb-2">{{ $product->name }}</p>
                                    <div class="text-2xl font-bold mb-1">
                                        {{ number_format($product->price, 0, ',', '.') }}đ
                                    </div>
                                </div>

                                <div class="text-center mb-3">
                                    @if ($product->commission_rate)
                                        <div class="text-sm text-white/80">
                                            Hoa hồng:
                                            {{ number_format(($product->price * $product->commission_rate) / 100, 0, ',', '.') }}đ
                                        </div>
                                    @endif
                                </div>

                                

                                <a href="{{ route('home.sanpham')}}"
                                    class="w-full block text-center bg-white text-pink-600 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition-all duration-300">
                                    👀 Xem chi tiết
                                </a>
                            </div>
                        @endforeach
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

                    </div>

                    <!-- Related Articles Slider -->
                    {{-- <div class="relative">
                        <!-- Slider Container -->
                        <div id="relatedSlider"
                            class="flex gap-4 overflow-x-auto scrollbar-hide snap-x snap-mandatory pb-4"
                            style="scroll-behavior: smooth;">

                            @foreach ($relatedPosts as $related)
                                <article
                                    class="flex-none w-64 bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 snap-start border border-gray-100">
                                    <div class="relative">
                                        <div
                                            class="h-32 bg-gradient-to-br from-pink-400 to-rose-600 flex items-center justify-center">
                                            <svg class="w-10 h-10 text-white/80" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                                </path>
                                            </svg>
                                        </div>

                                    </div>
                                    <div class="p-4">
                                        <h3 class="text-sm font-bold text-gray-800 mb-2 line-clamp-2 leading-tight"></h3>
                                        <p class="text-gray-600 text-xs mb-3 line-clamp-2 leading-relaxed">Review chi tiết
                                            5
                                            serum vitamin C được yêu thích nhất hiện nay với giá cả phải chăng...</p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-gray-500">4 giờ trước</span>
                                            <button
                                                class="text-pink-600 font-medium hover:text-pink-800 transition-colors text-xs">
                                                Xem →
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach

                        </div>

                        <!-- Navigation Buttons -->
                        <button id="prevBtn"
                            class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all duration-300 z-20 hover:scale-110 hover:from-orange-600 hover:to-red-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>

                        <button id="nextBtn"
                            class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all duration-300 z-20 hover:scale-110 hover:from-orange-600 hover:to-red-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div> --}}
                    <div class="relative">
                        <!-- Slider Container -->
                        <div id="relatedSlider" class="flex gap-4 overflow-x-auto scrollbar-hide snap-x snap-mandatory pb-4"
                            style="scroll-behavior: smooth;">

                            @foreach ($relatedPosts as $related)
                                <article
                                    class="flex-none w-64 bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 snap-start border border-gray-100">

                                    <!-- Hình ảnh -->
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}"
                                            class="h-32 w-full object-cover">
                                    </div>

                                    <!-- Nội dung -->
                                    <div class="p-4">
                                        <h3 class="text-sm font-bold text-gray-800 mb-2 line-clamp-2 leading-tight">
                                            <a href="{{ route('post.detail', $related->slug) }}">
                                                {{ $related->name }}
                                            </a>
                                        </h3>

                                        <p class="text-gray-600 text-xs mb-3 line-clamp-2 leading-relaxed">
                                            {{ $related->short_description }}
                                        </p>

                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-gray-500">
                                                {{ $related->created_at->diffForHumans() }}
                                            </span>
                                            <a href="{{ route('post.detail', $related->slug) }}"
                                                class="text-pink-600 font-medium hover:text-pink-800 transition-colors text-xs">
                                                Xem →
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach

                        </div>

                        <!-- Navigation Buttons -->
                        <button id="prevBtn"
                            class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all duration-300 z-20 hover:scale-110 hover:from-orange-600 hover:to-red-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>

                        <button id="nextBtn"
                            class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-2 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-full p-3 shadow-xl hover:shadow-2xl transition-all duration-300 z-20 hover:scale-110 hover:from-orange-600 hover:to-red-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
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
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
        }

        #relatedSlider::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari and Opera */
        }

        .scrollbar-hide {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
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

        // Related Articles Slider Navigation
        const slider = document.getElementById('relatedSlider');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');

        if (slider && prevBtn && nextBtn) {
            const scrollAmount = 272; // Width of one card + gap (256 + 16)

            nextBtn.addEventListener('click', () => {
                slider.scrollBy({
                    left: scrollAmount,
                    behavior: 'smooth'
                });
            });

            prevBtn.addEventListener('click', () => {
                slider.scrollBy({
                    left: -scrollAmount,
                    behavior: 'smooth'
                });
            });

            // Update button visibility based on scroll position
            function updateButtonVisibility() {
                const isAtStart = slider.scrollLeft <= 0;
                const isAtEnd = slider.scrollLeft >= slider.scrollWidth - slider.clientWidth - 10;

                prevBtn.style.opacity = isAtStart ? '0.3' : '0.8';
                nextBtn.style.opacity = isAtEnd ? '0.3' : '0.8';

                prevBtn.style.pointerEvents = isAtStart ? 'none' : 'auto';
                nextBtn.style.pointerEvents = isAtEnd ? 'none' : 'auto';
            }

            slider.addEventListener('scroll', updateButtonVisibility);
            updateButtonVisibility(); // Initial check
        }

        // Touch/swipe support for mobile
        let isDown = false;
        let startX;
        let scrollLeft;

        if (slider) {
            slider.addEventListener('mousedown', (e) => {
                isDown = true;
                slider.classList.add('active');
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            });

            slider.addEventListener('mouseleave', () => {
                isDown = false;
                slider.classList.remove('active');
            });

            slider.addEventListener('mouseup', () => {
                isDown = false;
                slider.classList.remove('active');
            });

            slider.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - slider.offsetLeft;
                const walk = (x - startX) * 2;
                slider.scrollLeft = scrollLeft - walk;
            });
        }

        // Affiliate link button interactions
        document.querySelectorAll('button').forEach(button => {
            if (button.textContent.includes('Lấy Link')) {
                button.addEventListener('click', function() {
                    // Add ripple effect
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple');
                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);

                    // Simulate getting affiliate link
                    console.log('Getting affiliate link for:', this.closest(
                        '.bg-gradient-to-r, .rounded-2xl'));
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
