@extends('layout')
@section('main')
    <div id="productDetailPage">

        <section
            class="relative bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white py-6 md:py-16 overflow-hidden">
            <!-- Background Effects -->
            <div class="absolute inset-0 opacity-20">
                <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-r from-white/10 to-transparent"></div>
                <div class="absolute top-5 left-5 w-20 h-20 bg-white/20 rounded-full blur-xl animate-pulse"></div>
                <div class="absolute bottom-5 right-5 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
            </div>

            <div class="container mx-auto px-4 md:px-6 relative z-10">
                <div class="flex flex-col gap-4">
                    <!-- Breadcrumb Navigation -->
                    <nav class="flex items-center flex-wrap gap-1 text-xs">
                        <a href="{{ route('home') }}"
                            class="flex items-center gap-1 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white/90 px-2 py-1 rounded-md transition-all duration-200 hover:text-white">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            <span class="hidden sm:inline font-medium">Trang chủ</span>
                            <span class="sm:hidden">🏠</span>
                        </a>

                        <svg class="w-3 h-3 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>

                        @php
                            $currentUrl = request()->url();
                            $categoryName = '';
                            $categoryRoute = '';

                            if (str_contains($currentUrl, '/san-pham-tiktok')) {
                                $categoryName = 'Sản phẩm TikTok';
                                $categoryRoute = url('/san-pham-tiktok');
                            } elseif (str_contains($currentUrl, '/san-pham-shoppe')) {
                                $categoryName = 'Sản phẩm Shoppe';
                                $categoryRoute = url('/san-pham-shoppe');
                            } elseif (str_contains($currentUrl, '/san-pham-dai-ly')) {
                                $categoryName = 'Sản phẩm Đại Lý';
                                $categoryRoute = url('/san-pham-dai-ly');
                            } elseif (str_contains($currentUrl, '/san-pham-sendo')) {
                                $categoryName = 'Sản phẩm Sendo';
                                $categoryRoute = url('/san-pham-sendo');
                            } else {
                                $categoryName = 'Sản phẩm';
                                $categoryRoute = url('/products');
                            }
                        @endphp

                        <a href="{{ $categoryRoute }}"
                            class="flex items-center gap-1 bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white/90 px-2 py-1 rounded-md transition-all duration-200 hover:text-white max-w-[120px] sm:max-w-none">
                            <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                            <span class="font-medium truncate">{{ $categoryName }}</span>
                        </a>

                        <svg class="w-3 h-3 text-white/50 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>

                        <span
                            class="bg-white/20 backdrop-blur-sm text-white px-2 py-1 rounded-md font-medium truncate max-w-[100px] sm:max-w-[200px]"
                            title="{{ $product->name }}">
                            {{ Str::limit($product->name, 20) }}
                        </span>
                    </nav>

                    <!-- Back Button -->
                    <div class="flex items-center">
                        <button onclick="history.back()"
                            class="flex items-center gap-2 bg-white/15 hover:bg-white/25 backdrop-blur-sm text-white px-3 py-2 md:px-4 md:py-3 rounded-xl transition-all duration-300 hover:scale-105 shadow-lg border border-white/20 text-sm md:text-base">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                                </path>
                            </svg>
                            <span class="font-semibold">Quay lại</span>
                        </button>
                    </div>

                    <!-- Product Title -->
                    <div class="mt-2">
                        <div class="mb-3">
                            <span
                                class="inline-flex items-center bg-gradient-to-r from-emerald-400 to-cyan-400 text-white px-3 py-1 md:px-4 md:py-2 rounded-full text-xs md:text-sm font-semibold shadow-lg">
                                <span class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></span>
                                Chi tiết sản phẩm
                            </span>
                        </div>
                        <h1
                            class="text-xl sm:text-2xl md:text-4xl lg:text-5xl font-bold leading-tight drop-shadow-lg bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent break-words">
                            {{ $product->name }}
                        </h1>
                    </div>
                </div>
            </div>
        </section>


        <section class="py-6 md:py-12 bg-gray-50">
            <div class="container mx-auto px-4 md:px-6">
                <div class="flex flex-col lg:flex-row gap-4 md:gap-8">
                    <!-- Left Column - Product Info -->
                    <div class="lg:w-3/4 space-y-6 md:space-y-8">
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden p-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Gallery Column -->
                                <div>
                                    <div id="custom-gallery" class="flex flex-col items-center">
                                        @php
                                            $allImages = [];
                                            if ($product->main_image) {
                                                $allImages[] = $product->main_image;
                                            }
                                            if (
                                                !empty($product->gallery_images) &&
                                                is_array($product->gallery_images)
                                            ) {
                                                foreach ($product->gallery_images as $img) {
                                                    $allImages[] = $img;
                                                }
                                            }
                                        @endphp
                                        <div class="w-full flex justify-center mb-4">
                                            <img id="mainGalleryImg" src="{{ asset('storage/' . ($allImages[0] ?? '')) }}"
                                                alt="Ảnh sản phẩm"
                                                class="h-64 md:h-96 object-contain rounded-xl shadow border border-gray-200"
                                                style="max-width:320px;max-height:384px;">
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button id="thumbLeft"
                                                class="p-1 rounded-full border border-gray-300 bg-white shadow hover:bg-gray-100"
                                                style="min-width:32px"><svg xmlns='http://www.w3.org/2000/svg'
                                                    class='h-5 w-5' fill='none' viewBox='0 0 24 24'
                                                    stroke='currentColor'>
                                                    <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2'
                                                        d='M15 19l-7-7 7-7' />
                                                </svg></button>
                                            <div id="thumbsWrapper" class="flex gap-2">
                                                @foreach (array_slice($allImages, 0, 3) as $idx => $img)
                                                    <img data-idx="{{ $idx }}" src="{{ asset('storage/' . $img) }}"
                                                        alt="Thumb"
                                                        class="thumb-img h-16 md:h-20 object-contain rounded-lg border-2 border-purple-500 cursor-pointer {{ $idx == 0 ? 'ring-2 ring-purple-500' : 'border-gray-200' }}"
                                                        style="max-width:64px;max-height:80px;">
                                                @endforeach
                                            </div>
                                            <button id="thumbRight"
                                                class="p-1 rounded-full border border-gray-300 bg-white shadow hover:bg-gray-100"
                                                style="min-width:32px"><svg xmlns='http://www.w3.org/2000/svg'
                                                    class='h-5 w-5' fill='none' viewBox='0 0 24 24'
                                                    stroke='currentColor'>
                                                    <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2'
                                                        d='M9 5l7 7-7 7' />
                                                </svg></button>
                                        </div>
                                    </div>
                                </div>
                                <!-- Info Column -->

                                <div
                                    class="bg-gradient-to-br from-gray-50 to-white rounded-2xl p-4 md:p-6 border border-gray-100 shadow-lg">
                                    <div class="flex items-center gap-2 mb-4">
                                        <div
                                            class="w-8 h-8 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <h3 class="font-bold text-gray-800 text-base md:text-lg">Thông tin chi tiết</h3>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 md:gap-4">
                                        <!-- Price -->
                                        <div
                                            class="bg-white rounded-xl p-3 md:p-4 border border-purple-100 hover:shadow-md transition-all">
                                            <div class="flex items-center gap-2 mb-1">
                                                <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                                    </path>
                                                </svg>
                                                <span class="text-gray-600 text-sm">Giá bán</span>
                                            </div>
                                            <span
                                                class="font-bold text-purple-600 text-lg">{{ number_format($product->price) }}
                                                đ</span>
                                        </div>

                                        <!-- Commission -->
                                        <div
                                            class="bg-white rounded-xl p-3 md:p-4 border border-green-100 hover:shadow-md transition-all">
                                            <div class="flex items-center gap-2 mb-1">
                                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                                    </path>
                                                </svg>
                                                <span class="text-gray-600 text-sm">Hoa hồng</span>
                                            </div>
                                            <span
                                                class="font-bold text-green-600 text-lg">{{ $product->commission_rate }}%</span>
                                        </div>

                                        <!-- Views -->
                                        <div
                                            class="bg-white rounded-xl p-3 md:p-4 border border-blue-100 hover:shadow-md transition-all">
                                            <div class="flex items-center gap-2 mb-1">
                                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                                <span class="text-gray-600 text-sm">Lượt xem</span>
                                            </div>
                                            <span
                                                class="font-bold text-blue-600 text-lg">{{ number_format($product->view) }}</span>
                                        </div>

                                        <!-- Clicks -->
                                        <div
                                            class="bg-white rounded-xl p-3 md:p-4 border border-pink-100 hover:shadow-md transition-all">
                                            <div class="flex items-center gap-2 mb-1">
                                                <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                                    </path>
                                                </svg>
                                                <span class="text-gray-600 text-sm">Lượt lấy link</span>
                                            </div>
                                            <span
                                                class="font-bold text-pink-600 text-lg">{{ number_format($product->click) }}</span>
                                        </div>
                                    </div>

                                    <!-- Categories -->
                                    @if (is_array($product->categories) && count($product->categories) > 0)
                                        <div class="mt-4 pt-4 border-t border-gray-100">
                                            <div class="flex items-center gap-2 mb-2">
                                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                                    </path>
                                                </svg>
                                                <span class="text-gray-600 text-sm font-medium">Danh mục:</span>
                                            </div>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($product->categories as $catId)
                                                    <span
                                                        class="inline-flex items-center bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 px-3 py-1 rounded-full text-xs font-medium border border-purple-200 hover:shadow-sm transition-all">
                                                        {{ optional($categories->firstWhere('id', $catId))->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>

                            </div>
                        </div>
                        <!-- Product Description -->
                        <div class="bg-white rounded-2xl shadow-lg p-4 md:p-8">
                            <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-4">Mô tả sản phẩm</h2>
                            <div class="text-gray-600 leading-relaxed mb-6 text-sm md:text-base">
                                {!! $product->full_description ?? ($product->short_description ?? '') !!}

                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                let allImages = @json($allImages);
                                let currentIdx = 0;
                                let thumbStart = 0;
                                const mainImg = document.getElementById('mainGalleryImg');
                                const thumbsWrapper = document.getElementById('thumbsWrapper');

                                function renderThumbs() {
                                    thumbsWrapper.innerHTML = '';
                                    for (let i = thumbStart; i < Math.min(thumbStart + 3, allImages.length); i++) {
                                        const img = document.createElement('img');
                                        img.src = '/storage/' + allImages[i];
                                        img.setAttribute('data-idx', i);
                                        img.className = 'thumb-img h-16 md:h-20 object-contain rounded-lg border-2 cursor-pointer ' + (
                                            i === currentIdx ? 'ring-2 ring-purple-500' : 'border-gray-200');
                                        img.style.maxWidth = '64px';
                                        img.style.maxHeight = '80px';
                                        img.onclick = function() {
                                            currentIdx = i;
                                            mainImg.src = '/storage/' + allImages[currentIdx];
                                            renderThumbs();
                                        };
                                        thumbsWrapper.appendChild(img);
                                    }
                                }
                                document.getElementById('thumbLeft').onclick = function() {
                                    if (thumbStart > 0) {
                                        thumbStart--;
                                        renderThumbs();
                                    }
                                };
                                document.getElementById('thumbRight').onclick = function() {
                                    if (thumbStart + 3 < allImages.length) {
                                        thumbStart++;
                                        renderThumbs();
                                    }
                                };
                                // Clicking a thumb sets main image and highlights
                                renderThumbs();
                            });
                        </script>

                        <!-- Product Videos -->
                        <div class="bg-white rounded-2xl shadow-lg p-4 md:p-8">
                            <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-4 md:mb-6">Video sản phẩm</h2>
                            <!-- Main Video -->
                            @if (!empty($product->main_video))
                                <div class="mb-6 md:mb-8">
                                    <div class="relative">
                                        <video controls class="w-full max-h-96 rounded-lg mx-auto bg-black">
                                            <source src="{{ asset('storage/' . $product->main_video) }}"
                                                type="video/mp4">
                                            Trình duyệt của bạn không hỗ trợ video.
                                        </video>
                                    </div>
                                </div>
                            @endif
                            <!-- Gallery Videos -->
                            @if (!empty($product->gallery_videos) && is_array($product->gallery_videos))
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
                                    @foreach ($product->gallery_videos as $video)
                                        <div class="relative">
                                            <video controls class="w-full h-32 md:h-48 rounded-lg mx-auto bg-black">
                                                <source src="{{ asset('storage/' . $video) }}" type="video/mp4">
                                                Trình duyệt của bạn không hỗ trợ video.
                                            </video>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Related Products -->
                        {{-- <div class="bg-white rounded-2xl shadow-lg p-4 md:p-8">
                            <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-4 md:mb-6">Sản phẩm liên quan</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                                @foreach ($relatedProducts as $rel)
                                    <div
                                        class="border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer bg-white flex flex-col">
                                        <a href="{{ route('product.detail', $rel->slug) }}" class="block">
                                            <div
                                                class="h-40 md:h-48 bg-gradient-to-br from-pink-200 to-red-200 flex items-center justify-center">
                                                @if ($rel->main_image)
                                                    <img src="{{ asset('storage/' . $rel->main_image) }}"
                                                        alt="{{ $rel->name }}" class="h-full object-contain mx-auto">
                                                @else
                                                    <span class="text-5xl">�️</span>
                                                @endif
                                            </div>
                                            <div class="p-4">
                                                <div class="flex items-center mb-2 flex-wrap gap-1">
                                                    @if (is_array($rel->categories))
                                                        @foreach ($rel->categories as $catId)
                                                            <span
                                                                class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">{{ optional($categories->firstWhere('id', $catId))->name }}</span>
                                                        @endforeach
                                                    @endif
                                                </div>
                                                <h3 class="font-bold text-gray-800 mb-2 line-clamp-2">{{ $rel->name }}
                                                </h3>
                                                <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                                    {{ $rel->short_description }}</p>
                                                <div class="flex justify-between items-center mb-3">
                                                    <span
                                                        class="text-xl font-bold text-purple-600">{{ number_format($rel->price) }}
                                                        VNĐ</span>
                                                    <span
                                                        class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">{{ $rel->commission_rate }}%
                                                        hoa hồng</span>
                                                </div>
                                                <div class="flex justify-between text-sm text-gray-500 mb-4">
                                                    <span>👁️ {{ number_format($rel->view) }} lượt xem</span>
                                                    <span>🔗 {{ number_format($rel->click) }} lượt lấy link</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mt-4 sm:mt-6">
                                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                    <div class="text-xs sm:text-sm text-gray-700 text-center sm:text-left">
                                        Hiển thị
                                        <span class="font-medium">{{ $relatedProducts->firstItem() }}</span>
                                        đến
                                        <span class="font-medium">{{ $relatedProducts->lastItem() }}</span>
                                        trong tổng số
                                        <span class="font-medium">{{ $relatedProducts->total() }}</span> kết quả
                                    </div>
                                    <div class="flex items-center space-x-1 sm:space-x-2">
                                        @if ($relatedProducts->onFirstPage())
                                            <button
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md opacity-50 cursor-not-allowed">Trước</button>
                                        @else
                                            <a href="{{ $relatedProducts->previousPageUrl() }}"
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Trước</a>
                                        @endif
                                        @foreach ($relatedProducts->getUrlRange(1, $relatedProducts->lastPage()) as $page => $url)
                                            @if ($page == $relatedProducts->currentPage())
                                                <button
                                                    class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">{{ $page }}</button>
                                            @else
                                                <a href="{{ $url }}"
                                                    class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">{{ $page }}</a>
                                            @endif
                                        @endforeach
                                        @if ($relatedProducts->hasMorePages())
                                            <a href="{{ $relatedProducts->nextPageUrl() }}"
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Sau</a>
                                        @else
                                            <button
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md opacity-50 cursor-not-allowed">Sau</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <div class="bg-white rounded-2xl shadow-lg p-4 md:p-8">
                            <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-4 md:mb-6">Sản phẩm liên quan</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                                @foreach ($relatedProducts as $rel)
                                    <div
                                        class="border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer bg-white flex flex-col">
                                        <a href="{{ route('product.detail', $rel->slug) }}" class="block h-full">
                                            <div
                                                class="h-40 md:h-48 bg-gradient-to-br from-pink-200 to-red-200 flex items-center justify-center overflow-hidden">
                                                @if ($rel->main_image)
                                                    <img src="{{ asset('storage/' . $rel->main_image) }}"
                                                        alt="{{ $rel->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="text-5xl">🛍️</span>
                                                @endif
                                            </div>
                                            <div class="p-4 flex-1 flex flex-col">
                                                <div class="flex items-center mb-2 flex-wrap gap-1">
                                                    @if (is_array($rel->categories))
                                                        @foreach ($rel->categories as $catId)
                                                            <span
                                                                class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">{{ optional($categories->firstWhere('id', $catId))->name }}</span>
                                                        @endforeach
                                                    @endif
                                                </div>
                                                <h3 class="font-bold text-gray-800 mb-2 line-clamp-2 flex-shrink-0">
                                                    {{ $rel->name }}
                                                </h3>
                                                <p class="text-gray-600 text-sm mb-3 truncate">
                                                    {{ $rel->short_description }}</p>

                                                <!-- Price and Commission Row -->
                                                <div class="flex justify-between items-center mb-2">
                                                    <span
                                                        class="text-base font-bold text-purple-600">{{ number_format($rel->price) }}
                                                        đ</span>
                                                    <span
                                                        class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs font-medium">{{ $rel->commission_rate }}%
                                                        hoa hồng</span>
                                                </div>

                                                <!-- Stats Row -->
                                                <div class="flex justify-between text-xs text-gray-500 mt-auto">
                                                    <span>👁️ {{ number_format($rel->view) }} lượt xem</span>
                                                    <span>🔗 {{ number_format($rel->click) }} lượt click</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>

                            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mt-4 sm:mt-6">
                                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                    <div class="text-xs sm:text-sm text-gray-700 text-center sm:text-left">
                                        Hiển thị
                                        <span class="font-medium">{{ $relatedProducts->firstItem() }}</span>
                                        đến
                                        <span class="font-medium">{{ $relatedProducts->lastItem() }}</span>
                                        trong tổng số
                                        <span class="font-medium">{{ $relatedProducts->total() }}</span> kết quả
                                    </div>
                                    <div class="flex items-center space-x-1 sm:space-x-2">
                                        @if ($relatedProducts->onFirstPage())
                                            <button
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md opacity-50 cursor-not-allowed">Trước</button>
                                        @else
                                            <a href="{{ $relatedProducts->previousPageUrl() }}"
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Trước</a>
                                        @endif
                                        @foreach ($relatedProducts->getUrlRange(1, $relatedProducts->lastPage()) as $page => $url)
                                            @if ($page == $relatedProducts->currentPage())
                                                <button
                                                    class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">{{ $page }}</button>
                                            @else
                                                <a href="{{ $url }}"
                                                    class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">{{ $page }}</a>
                                            @endif
                                        @endforeach
                                        @if ($relatedProducts->hasMorePages())
                                            <a href="{{ $relatedProducts->nextPageUrl() }}"
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Sau</a>
                                        @else
                                            <button
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md opacity-50 cursor-not-allowed">Sau</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Shop Owner Info -->
                        <div class="bg-white rounded-2xl shadow-lg p-4 md:p-8">
                            <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-4 md:mb-6">Thông tin chủ shop</h2>
                            @php $shop = $product->user; @endphp
                            <div class="flex flex-col md:flex-row md:items-start mb-6 gap-4">
                                <div
                                    class="w-16 h-16 md:w-20 md:h-20 rounded-full overflow-hidden flex items-center justify-center bg-gray-100 mx-auto md:mx-0 flex-shrink-0">
                                    <img src="{{ $shop && $shop->avatar ? asset('storage/avatars/' . $shop->avatar) : asset('images/default-avatar.png') }}"
                                        alt="avatar" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 text-center md:text-left">
                                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-2">
                                        {{ $shop->ten_shop ?? 'Chưa cập nhật' }}</h3>
                                    <p class="text-gray-600 mb-3 text-sm md:text-base">{{ $shop->mo_ta ?? '' }}</p>
                                    <div class="grid grid-cols-3 gap-2 md:gap-4 mb-4 md:mb-6">
                                        @php
                                            $typeId = $product->product_type_id ?? 1;
                                            $shopProductQuery = \App\Models\ProductAff::where(
                                                'user_id',
                                                $shop->id,
                                            )->where('product_type_id', $typeId);
                                            $shopProductCount = $shopProductQuery->count();
                                            $shopProductClick = $shopProductQuery->sum('click');
                                            $shopProductView = $shopProductQuery->sum('view');
                                            $ctr =
                                                $shopProductView > 0
                                                    ? round(($shopProductClick / $shopProductView) * 100, 2)
                                                    : 0;
                                        @endphp
                                        <div class="text-center p-2 md:p-3 bg-gray-50 rounded-lg">
                                            <p class="text-lg md:text-2xl font-bold text-purple-600">
                                                {{ $shopProductCount }}</p>
                                            <p class="text-gray-600 text-xs md:text-sm">Sản phẩm</p>
                                        </div>
                                        <div class="text-center p-2 md:p-3 bg-gray-50 rounded-lg">
                                            <p class="text-lg md:text-2xl font-bold text-green-600">
                                                {{ number_format($shopProductClick) }}
                                            </p>
                                            <p class="text-gray-600 text-xs md:text-sm">Lượt copy link</p>
                                        </div>
                                        <div class="text-center p-2 md:p-3 bg-gray-50 rounded-lg">
                                            <p class="text-lg md:text-2xl font-bold text-blue-600">
                                                {{ $ctr }}%</p>
                                            <p class="text-gray-600 text-xs md:text-sm">Tỉ lệ chuyển đổi</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col md:flex-row gap-2 md:gap-3">
                                        @php
                                            $shopRoute = '';
                                            if (isset($product->product_type_id) && $product->product_type_id == 1) {
                                                $shopRoute = route('shop.detail', $shop->id);
                                            } elseif (
                                                isset($product->product_type_id) &&
                                                $product->product_type_id == 3
                                            ) {
                                                $shopRoute = route('shop.detail.shoppe', $shop->id);
                                            } elseif (
                                                isset($product->product_type_id) &&
                                                $product->product_type_id == 4
                                            ) {
                                                $shopRoute = route('shop.detail.dai_ly', $shop->id);
                                            } else {
                                                $shopRoute = route('shop.detail', $shop->id); // fallback
                                            }
                                        @endphp
                                        <a href="{{ $shopRoute }}"
                                            class="bg-gradient-to-r from-blue-400 to-purple-500 text-white px-4 py-2 md:px-6 md:py-3 rounded-lg font-semibold hover:shadow-lg transition-all text-sm md:text-base">
                                            🏪 Xem gian hàng
                                        </a>
                                        <button id="contactBtn" type="button"
                                            class="border border-gray-300 text-gray-600 px-4 py-2 md:px-6 md:py-3 rounded-lg font-semibold hover:bg-gray-50 transition-all text-sm md:text-base flex items-center gap-2">
                                            <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none'
                                                viewBox='0 0 24 24' stroke='currentColor'>
                                                <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2'
                                                    d='M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2zm10-10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zm0 10a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z' />
                                            </svg>
                                            Liên hệ
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TikTok Services Promotion -->
                        {{-- <div
                            class="bg-gradient-to-br from-pink-50 to-purple-50 rounded-2xl shadow-lg p-8 border-2 border-pink-200">
                            <div class="text-center mb-6">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-pink-400 to-purple-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                    <span class="text-2xl">🚀</span>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-800 mb-2">Tăng hiệu quả bán hàng TikTok</h2>
                                <p class="text-gray-600">Kênh TikTok chưa đủ follow để mở giỏ hàng hoặc live bán hàng?</p>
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

                            <div class="bg-white rounded-xl p-6 mb-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-800">Dịch vụ tăng tương tác MXH</h3>
                                        <p class="text-gray-600">Giải pháp toàn diện cho TikTok, Instagram, Facebook</p>
                                    </div>
                                    <div class="text-right">
                                        <span
                                            class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-medium">Uy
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
                                    class="inline-block bg-gradient-to-r from-pink-500 to-purple-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:shadow-lg transition-all transform hover:scale-105">
                                    🚀 Truy cập TangViewMXH.com
                                </a>
                                <p class="text-gray-600 text-sm mt-3">Nhận ngay ưu đãi 20% cho khách hàng mới!</p>
                            </div>
                        </div> --}}

                        <div
                            class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 rounded-3xl shadow-2xl p-6 md:p-10 border border-purple-200 relative overflow-hidden">
                            <!-- Background decorations -->
                            <div
                                class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-200 to-pink-200 rounded-full blur-3xl opacity-30">
                            </div>
                            <div
                                class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-tr from-blue-200 to-purple-200 rounded-full blur-2xl opacity-40">
                            </div>

                            <div class="relative z-10">
                                <!-- Header Section -->
                                <div class="text-center mb-8">
                                    <div
                                        class="w-20 h-20 bg-gradient-to-br from-purple-500 via-pink-500 to-red-500 rounded-full mx-auto mb-6 flex items-center justify-center shadow-lg">
                                        <span class="text-3xl">🚀</span>
                                    </div>
                                    <h2
                                        class="text-3xl md:text-4xl font-black text-gray-800 mb-4 bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                                        Dịch Vụ Tăng Tương Tác MXH
                                    </h2>
                                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Giải pháp toàn diện cho TikTok,
                                        Facebook, Instagram, YouTube với giá cả cạnh tranh nhất thị trường</p>
                                    <div
                                        class="inline-flex items-center bg-gradient-to-r from-emerald-100 to-green-100 text-emerald-700 px-4 py-2 rounded-full text-sm font-bold mt-4 border border-emerald-200">
                                        <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2 animate-pulse"></span>
                                        Uy tín #1 Việt Nam
                                    </div>
                                </div>

                                <!-- Services Grid -->
                                <div class="grid lg:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                                    <!-- TikTok Services -->
                                    <div
                                        class="bg-white rounded-2xl p-6 shadow-lg border border-pink-100 hover:shadow-xl transition-all duration-300">
                                        <div class="flex items-center mb-4">
                                            <div
                                                class="w-12 h-12 bg-gradient-to-br from-pink-500 to-red-500 rounded-xl flex items-center justify-center mr-3">
                                                <span class="text-white text-xl">🎵</span>
                                            </div>
                                            <h3 class="text-xl font-bold text-gray-800">TikTok</h3>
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
                                    <!-- Facebook Services -->
                                    <div
                                        class="bg-white rounded-2xl p-6 shadow-lg border border-blue-100 hover:shadow-xl transition-all duration-300">
                                        <div class="flex items-center mb-4">
                                            <div
                                                class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-3">
                                                <span class="text-white text-xl font-bold">f</span>
                                            </div>
                                            <h3 class="text-xl font-bold text-gray-800">Facebook</h3>
                                        </div>
                                        <div class="space-y-3">
                                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                                <span class="text-gray-700 text-sm">👍 Tăng Like Bài Viết</span>
                                                <span class="font-bold text-blue-600">15đ/like</span>
                                            </div>
                                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                                <span class="text-gray-700 text-sm">💬 Tăng Like Comment</span>
                                                <span class="font-bold text-blue-600">27đ/like</span>
                                            </div>
                                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                                <span class="text-gray-700 text-sm">📤 Share Bài Viết</span>
                                                <span class="font-bold text-blue-600">120đ/share</span>
                                            </div>
                                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                                <span class="text-gray-700 text-sm">👀 Tăng View Story</span>
                                                <span class="font-bold text-blue-600">7đ/view</span>
                                            </div>
                                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                                <span class="text-gray-700 text-sm">⭐ Like Bài Viết VIP</span>
                                                <span class="font-bold text-blue-600">9đ/like</span>
                                            </div>
                                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                                <span class="text-gray-700 text-sm">📺 Mắt LiveStream</span>
                                                <span class="font-bold text-blue-600">4đ/mắt</span>
                                            </div>
                                            <div class="flex justify-between items-center py-2">
                                                <span class="text-gray-700 text-sm">👥 Tăng Follow</span>
                                                <span class="font-bold text-blue-600">33đ/follow</span>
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
                                    class="bg-gradient-to-r from-emerald-400 to-green-500 rounded-2xl p-6 mb-8 text-white text-center">
                                    <h3 class="text-2xl font-bold mb-2">🎁 Dịch Vụ Miễn Phí</h3>
                                    <div class="grid md:grid-cols-2 gap-4 mt-4">
                                        <div class="bg-white/20 rounded-lg p-3">
                                            <span class="font-semibold">Facebook Miễn Phí</span>
                                            <div class="text-sm opacity-90">0đ/like & follow</div>
                                        </div>
                                        <div class="bg-white/20 rounded-lg p-3">
                                            <span class="font-semibold">TikTok Miễn Phí</span>
                                            <div class="text-sm opacity-90">0đ/view</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- CTA Section -->
                                <div class="text-center">
                                    <a href="https://tangviewmxh.com/" target="_blank"
                                        class="inline-block bg-gradient-to-r from-purple-600 via-pink-600 to-red-500 text-white px-10 py-5 rounded-2xl font-bold text-xl hover:shadow-2xl transition-all transform hover:scale-105 hover:rotate-1">
                                        🚀 Truy Cập TangViewMXH.com
                                    </a>
                                    <div class="mt-4 flex items-center justify-center gap-2">
                                        <span
                                            class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-bold">🎉
                                            Ưu đãi 10%</span>
                                        <span class="text-gray-600">cho khách hàng mới!</span>
                                    </div>
                                    <p class="text-gray-500 text-sm mt-2">⚡ Giao hàng nhanh - Hỗ trợ 24/7 - Cam kết chất
                                        lượng</p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column - Product Actions -->
                    {{-- <div class="lg:w-1/4 order-first lg:order-last">
                        <div class="bg-white rounded-2xl shadow-lg p-4 md:p-6 lg:sticky lg:top-24">
                            <div class="mb-4 md:mb-6">
                                <h3 class="text-base md:text-lg lg:text-xl font-bold text-gray-800 mb-2 leading-tight">
                                    {{ $product->name }}</h3>
                                <div class="flex items-center justify-between mb-4">
                                    <span
                                        class="text-xl md:text-2xl lg:text-3xl font-bold text-purple-600">{{ number_format($product->price, 0, ',', '.') }}
                                        đ</span>
                                </div>
                                <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-green-700 font-semibold text-xs md:text-sm lg:text-base">Hoa hồng
                                            của bạn:</span>
                                        <span
                                            class="text-green-600 font-bold text-sm md:text-base lg:text-lg">{{ number_format(($product->price * $product->commission_rate) / 100, 0, ',', '.') }}
                                            đ</span>
                                    </div>
                                    <p class="text-green-600 text-xs md:text-sm mt-1">{{ $product->commission_rate }}%
                                        trên mỗi đơn hàng</p>
                                </div>
                            </div>
                            <div class="space-y-3 md:space-y-4">
                                <button id="copyLinkBtn"
                                    class="w-full border-2 border-purple-400 text-purple-600 py-3 md:py-4 rounded-lg font-semibold hover:bg-purple-50 transition-all text-sm md:text-base flex items-center justify-center gap-2">
                                    <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none'
                                        viewBox='0 0 24 24' stroke='currentColor'>
                                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2'
                                            d='M8 17l4 4 4-4m0-5V3a1 1 0 00-1-1h-4a1 1 0 00-1 1v9m-4 4h16' />
                                    </svg>
                                    Copy link
                                </button>
                            </div>
                            <div class="mt-4 md:mt-6 pt-4 md:pt-6 border-t border-gray-200">
                                <h4 class="font-semibold text-gray-800 mb-3 text-sm md:text-base">Thống kê</h4>
                                <div class="space-y-2 text-gray-600 text-xs md:text-sm">
                                    <p class="flex justify-between"><span>Lượt xem sản phẩm:</span>
                                        <span>{{ number_format($product->view) }}</span>
                                    </p>
                                    <p class="flex justify-between"><span>Lượt copy link:</span>
                                        <span>{{ number_format($product->click) }}</span>
                                    </p>
                                    <p class="flex justify-between"><span>Tỷ lệ chuyển đổi:</span> <span
                                            class="text-green-600">{{ $product->view > 0 ? round(($product->click / $product->view) * 100, 2) : 0 }}%</span>
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div> --}}

                    <div class="lg:w-1/4 order-first lg:order-last">
                        <div
                            class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-xl border border-gray-100 p-4 md:p-6 lg:sticky lg:top-24 overflow-hidden relative">
                            <!-- Background decoration -->
                            <div
                                class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-purple-100 to-pink-100 rounded-full blur-2xl opacity-50">
                            </div>
                            <div
                                class="absolute bottom-0 left-0 w-16 h-16 bg-gradient-to-tr from-blue-100 to-purple-100 rounded-full blur-xl opacity-40">
                            </div>

                            <div class="relative z-10">
                                <!-- Product Name -->
                                <div class="mb-6">
                                    <div
                                        class="bg-gradient-to-r from-purple-500 to-pink-500 text-white px-3 py-1 rounded-full text-xs font-semibold mb-3 inline-block">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                                                </path>
                                            </svg>
                                            Sản phẩm HOT
                                        </span>
                                    </div>
                                    <h3
                                        class="text-lg md:text-xl lg:text-2xl font-bold text-gray-800 leading-tight bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text">
                                        {{ $product->name }}
                                    </h3>
                                </div>

                                <!-- Price Section -->
                                <div
                                    class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-4 mb-4 border border-purple-100">
                                    <div class="text-center">
                                        <p class="text-gray-600 text-sm mb-1">Giá bán</p>
                                        <div
                                            class="bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                                            <span
                                                class="text-2xl md:text-3xl lg:text-4xl font-black">{{ number_format($product->price, 0, ',', '.') }}</span>
                                            <span class="text-xl md:text-2xl font-bold ml-1">đ</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Commission Section -->
                                <div
                                    class="bg-gradient-to-r from-emerald-50 to-green-50 border-2 border-emerald-200 rounded-2xl p-4 mb-6 relative overflow-hidden">
                                    <div
                                        class="absolute top-0 right-0 w-12 h-12 bg-emerald-200 rounded-full blur-xl opacity-50">
                                    </div>
                                    <div class="relative">
                                        <div class="flex items-center gap-2 mb-2">
                                            <div
                                                class="w-6 h-6 bg-gradient-to-r from-emerald-500 to-green-500 rounded-full flex items-center justify-center">
                                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                                    </path>
                                                </svg>
                                            </div>
                                            <span class="text-emerald-700 font-bold text-sm md:text-base">Hoa hồng của
                                                bạn</span>
                                        </div>
                                        <div class="text-center">
                                            <div
                                                class="bg-gradient-to-r from-emerald-600 to-green-600 bg-clip-text text-transparent">
                                                <span
                                                    class="text-xl md:text-2xl lg:text-3xl font-black">{{ number_format(($product->price * $product->commission_rate) / 100, 0, ',', '.') }}</span>
                                                <span class="text-lg md:text-xl font-bold ml-1">đ</span>
                                            </div>
                                            <div class="flex items-center justify-center gap-2 mt-1">
                                                <span
                                                    class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full text-xs font-semibold">{{ $product->commission_rate }}%</span>
                                                <span class="text-emerald-600 text-xs">trên mỗi đơn hàng</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Copy Button -->
                                <div class="space-y-3 md:space-y-4">
                                    <button id="copyLinkBtn"
                                        class="w-full bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white py-3 md:py-4 rounded-xl font-bold transition-all duration-300 text-sm md:text-base flex items-center justify-center gap-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                                        <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5' fill='none'
                                            viewBox='0 0 24 24' stroke='currentColor'>
                                            <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2'
                                                d='M8 17l4 4 4-4m0-5V3a1 1 0 00-1-1h-4a1 1 0 00-1 1v9m-4 4h16' />
                                        </svg>
                                        Copy Link Ngay
                                    </button>
                                </div>

                                <!-- Statistics -->
                                <div class="mt-6 pt-6 border-t border-gray-200">
                                    <div class="flex items-center gap-2 mb-4">
                                        <div
                                            class="w-6 h-6 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <h4 class="font-bold text-gray-800 text-sm md:text-base">Thống kê hiệu suất</h4>
                                    </div>
                                    <div class="grid grid-cols-1 gap-3">
                                        <div class="bg-blue-50 rounded-lg p-3 border border-blue-100">
                                            <div class="flex justify-between items-center">
                                                <span class="text-blue-700 text-xs md:text-sm font-medium">Lượt xem</span>
                                                <span
                                                    class="text-blue-600 font-bold text-sm md:text-base">{{ number_format($product->view) }}</span>
                                            </div>
                                        </div>
                                        <div class="bg-purple-50 rounded-lg p-3 border border-purple-100">
                                            <div class="flex justify-between items-center">
                                                <span class="text-purple-700 text-xs md:text-sm font-medium">Lượt
                                                    copy</span>
                                                <span
                                                    class="text-purple-600 font-bold text-sm md:text-base">{{ number_format($product->click) }}</span>
                                            </div>
                                        </div>
                                        <div class="bg-green-50 rounded-lg p-3 border border-green-100">
                                            <div class="flex justify-between items-center">
                                                <span class="text-green-700 text-xs md:text-sm font-medium">Tỷ lệ chuyển
                                                    đổi</span>
                                                <span
                                                    class="text-green-600 font-bold text-sm md:text-base">{{ $product->view > 0 ? round(($product->click / $product->view) * 100, 2) : 0 }}%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const copyBtn = document.getElementById('copyLinkBtn');
            if (copyBtn) {
                copyBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    navigator.clipboard.writeText("{{ $product->url }}").then(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Đã copy link sản phẩm!',
                            html: `<a href="{{ $product->url }}" 
              target="_blank" 
              style="word-break: break-all; color:#d33; font-weight:bold; text-decoration:none;">
              {{ $product->url }}
           </a>`,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#d33'
                        });

                        fetch(`/product-aff/click/{{ $product->id }}`, {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                },
                            })
                            .then(res => res.json())
                            .then(data => {
                                console.log("Cập nhật click thành công:", data);
                            })
                            .catch(err => console.error("Lỗi khi cập nhật click:", err));
                    });
                });
            }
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
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const copyBtn = document.getElementById('copyLinkBtn');
            if (copyBtn) {
                copyBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    e.stopImmediatePropagation();

                    const url = "{{ $product->url }}";

                    // Ưu tiên dùng Clipboard API nếu có
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(url).then(() => {
                            showCopySuccess(url);
                            updateClick();
                        }).catch(err => {
                            console.error("Clipboard API lỗi:", err);
                            fallbackCopy(url);
                            updateClick();
                        });
                    } else {
                        // Fallback cho mobile http
                        fallbackCopy(url);
                        updateClick();
                    }
                });
            }

            const contactBtn = document.getElementById('contactBtn');
            if (contactBtn) {
                contactBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    Swal.fire({
                        title: 'Liên hệ shop',
                        html: `<div style='font-size:1.2em'><b>Thông tin liên hệ:</b> 
                           <a href='tel:{{ $shopPhone }}' 
                              class='text-blue-600 underline'>{{ $shopPhone }}</a></div>`,
                        icon: 'info',
                        confirmButtonText: 'Đóng',
                    });
                });
            }

            // --- Hàm hiển thị thông báo copy ---
            function showCopySuccess(url) {
                Swal.fire({
                    icon: 'success',
                    title: 'Đã copy link sản phẩm!',
                    html: `<a href="${url}" 
                         target="_blank" 
                         style="word-break: break-all; color:#d33; font-weight:bold; text-decoration:none;">
                            ${url}
                       </a>`,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#d33'
                });
            }

            // --- Hàm fallback copy ---
            function fallbackCopy(text) {
                const tempInput = document.createElement("input");
                tempInput.value = text;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand("copy");
                document.body.removeChild(tempInput);
                showCopySuccess(text);
            }

            // --- Hàm cập nhật click ---
            function updateClick() {
                fetch(`/product-aff/click/{{ $product->id }}`, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log("Cập nhật click thành công:", data);
                    })
                    .catch(err => console.error("Lỗi khi cập nhật click:", err));
            }
        });
    </script>

@endsection
