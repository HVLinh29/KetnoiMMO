@extends('layout')
@section('main')
    <div id="affiliateProductsPage">
        <!-- Hero Section -->
        <section class="bg-gradient-to-r from-purple-400 via-pink-400 to-rose-500 text-white py-8 md:py-16">
            <div class="container mx-auto px-4 md:px-6">
                <div class="flex items-center justify-center mb-6">
                    <button onclick="history.back()"
                        class="bg-white/20 backdrop-blur-sm text-white px-4 py-2 rounded-full font-semibold hover:bg-white/30 transition-all flex items-center gap-2 shadow-lg">
                        <span class="text-xl">←</span>
                        <span>Quay lại</span>
                    </button>
                </div>
                <div class="text-center">
                    <h1 class="text-2xl md:text-4xl font-bold mb-4">Sản phẩm Affiliate TikTok</h1>
                    <p class="text-base md:text-xl mb-6 md:mb-8 px-4">Khám phá hàng nghìn sản phẩm chất lượng cao với hoa
                        hồng hấp dẫn</p>
                </div>
                <div class="max-w-4xl mx-auto">

                    <form id="searchForm" action="/san-pham-tiktok" method="get" class="mb-4">
                        <div class="block md:hidden bg-white rounded-lg p-2 shadow-lg search-glow"
                            style="position:relative;">
                            <input type="text" name="search" id="searchMobile" autocomplete="off"
                                placeholder="🔍 Tìm kiếm sản phẩm..."
                                class="w-full px-4 py-3 text-gray-700 bg-transparent outline-none text-base rounded-lg"
                                value="{{ request('search') }}">
                            <div id="searchSuggestMobile" class="search-suggest-box"
                                style="display:none;position:absolute;top:100%;left:0;width:100%;background:#fff;z-index:1000;border-radius:0 0 12px 12px;box-shadow:0 4px 16px rgba(0,0,0,0.08);">
                            </div>
                            <button type="submit"
                                class="w-full mt-2 bg-gradient-to-r from-purple-500 to-pink-600 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                                🚀 Tìm kiếm
                            </button>
                        </div>
                        <div class="hidden md:flex bg-white rounded-full p-2 shadow-lg search-glow"
                            style="position:relative; align-items: center;">
                            <input type="text" name="search" id="searchDesktop" autocomplete="off"
                                placeholder="🔍 Tìm kiếm sản phẩm hot trend, quà tặng lễ hội..."
                                class="flex-1 min-w-0 px-6 py-4 text-gray-700 bg-transparent outline-none text-lg"
                                value="{{ request('search') }}"
                                style="border:none; background:transparent; width:100%; height:100%; display:block;">
                            <div id="searchSuggestDesktop" class="search-suggest-box"
                                style="display:none;position:absolute;top:100%;left:0;width:100%;background:#fff;z-index:1000;border-radius:0 0 12px 12px;box-shadow:0 4px 16px rgba(0,0,0,0.08);">
                            </div>
                            <button type="submit"
                                class="bg-gradient-to-r from-purple-500 to-pink-600 text-white px-6 lg:px-10 py-4 rounded-full font-semibold hover:shadow-lg transition-all text-lg whitespace-nowrap ml-2"
                                style="position:relative; z-index:2;">
                                <span class="mr-2">🚀</span>Tìm kiếm
                            </button>
                        </div>
                    </form>

                    <!-- Top 10 sản phẩm được lấy link nhiều nhất -->
                    <div class="flex flex-wrap justify-center gap-2 md:gap-4">
                        @foreach ($top10Products as $product)
                            <a href="{{ url('/san-pham-tiktok?search=' . urlencode($product->name)) }}"
                                class="bg-white/20 px-3 py-2 rounded-full text-xs md:text-sm cursor-pointer hover:bg-white/30 top-product-tag"
                                style="text-decoration:none;display:inline-block;">
                                {{ $product->name }}
                            </a>
                        @endforeach
                    </div>

                </div>
            </div>
        </section>

        <!-- Hot Products This Week -->
        <section class="py-8 md:py-12 bg-gradient-to-br from-orange-50 via-red-50 to-pink-50">
            <div class="container mx-auto px-4 md:px-6">
                <div class="text-center mb-8 md:mb-12">
                    <div
                        class="inline-flex items-center bg-gradient-to-r from-red-500 to-orange-500 text-white px-6 py-2 rounded-full mb-4">
                        <span class="text-xl mr-2">🔥</span>
                        <span class="font-semibold">HOT TREND</span>
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Sản phẩm HOT nhất tuần này</h2>
                    <p class="text-gray-600 text-lg px-4 max-w-2xl mx-auto">Top 10 sản phẩm được lấy link nhiều nhất, hoa
                        hồng cao, đang trending mạnh</p>
                </div>

                <!-- Hot Products Carousel -->
                <div class="relative mb-12">
                    <div class="overflow-x-auto pb-4">

                        <div class="flex space-x-4 md:space-x-6" style="width: max-content;">
                            @foreach ($hotProducts as $index => $product)
                                <div onclick="window.location='{{ route('product.detail', $product->slug) }}'"
                                    class="hot-product-card bg-white rounded-2xl shadow-xl overflow-hidden border-2 border-orange-200 hover:border-red-300 transition-all duration-300 transform hover:scale-105 relative cursor-pointer"
                                    style="min-width: 280px; max-width: 300px;">

                                    <!-- Ranking Badge -->
                                    <div class="absolute top-3 left-3 z-10">
                                        <div
                                            class="bg-gradient-to-r from-red-500 to-orange-500 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm">
                                            {{ $index + 1 }}
                                        </div>
                                    </div>

                                    <!-- Hot Badge -->
                                    <div class="absolute top-3 right-3 z-10">
                                        <span
                                            class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold animate-pulse">🔥
                                            HOT</span>
                                    </div>

                                    <!-- Product Image -->
                                    <div class="h-48 bg-gradient-to-br from-orange-200 to-red-200 relative overflow-hidden">
                                        @if ($product->main_image)
                                            <img src="{{ asset('storage/' . $product->main_image) }}"
                                                alt="{{ $product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <span class="text-6xl">🛍️</span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Product Info -->
                                    <div class="p-5">
                                        {{-- <div class="flex flex-wrap items-center gap-1 mb-2"> --}}
                                        <div class="flex flex-wrap items-center gap-1 mb-2 text-[10px]">
                                            <!-- chữ nhỏ hơn -->
                                            @if ($product->click > 100)
                                                <span
                                                    class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs">HOT</span>
                                            @endif
                                            @if ($product->categories && is_array($product->categories))
                                                @foreach ($product->categories as $categoryId)
                                                    @php
                                                        $category = $categories->firstWhere('id', $categoryId);
                                                    @endphp
                                                    @if ($category)
                                                        <span class="bg-blue-100 text-blue-600 px-1 py-[1px] rounded-full">{{ $category->name }}</span>
                                                    @endif
                                                @endforeach
                                            @endif
                                            <span
                                                class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs font-semibold">{{ $product->commission_rate }}%
                                                hoa hồng</span>
                                        </div>

                                        <h3 class="font-bold text-gray-800 mb-2 text-base line-clamp-2">
                                            {{ $product->name }}</h3>
                                        {{-- <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                            {{ $product->short_description }}
                                        </p> --}}
                                        <!-- Mô tả ngắn 1 dòng -->
                                        <p class="text-gray-600 text-sm mb-3 line-clamp-1 overflow-hidden text-ellipsis">
                                            {{ $product->short_description }}
                                        </p>

                                        {{-- <div class="flex justify-between items-center mb-3">
                                            <span
                                                class="text-xl font-bold text-red-600">{{ number_format($product->price) }}
                                                đ</span>
                                            <span class="text-sm text-gray-500">🔗 {{ number_format($product->click) }}
                                                lượt</span>
                                            <span class="text-sm text-gray-500">👁️ {{ number_format($product->view) }}
                                                lượt xem</span>
                                        </div> --}}
                                        <div class="flex justify-between items-center mb-3 text-xs text-gray-500">
                                            <!-- chữ nhỏ hơn -->
                                            <span
                                                class="text-red-600 font-bold text-sm">{{ number_format($product->price) }}
                                                đ</span>
                                            <span>🔗 {{ number_format($product->click) }} lượt</span>
                                            <span>👁️ {{ number_format($product->view) }} lượt xem</span>
                                        </div>

                                        <div class="flex space-x-2">
                                            <a href="{{ route('product.detail', $product->slug) }}"
                                                class="flex-1 bg-gradient-to-r from-red-500 to-orange-500 text-white py-2 px-3 rounded-lg font-semibold hover:shadow-lg transition-all text-sm text-center block"
                                                onclick="event.stopPropagation();">
                                                Xem ngay
                                            </a>

                                            <button
                                                onclick="event.stopPropagation(); copyProductLink('{{ $product->url }}', {{ $product->id }})"
                                                class="px-3 py-2 border-2 border-red-400 text-red-600 rounded-lg font-semibold hover:bg-red-50 transition-all text-sm">
                                                Copy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>

                <!-- Categories Filter Section -->
                <div class="bg-white rounded-2xl shadow-lg p-4 md:p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg md:text-xl font-bold text-gray-800">Danh mục sản phẩm</h3>
                            <p class="text-gray-600 text-sm">Chọn danh mục để lọc sản phẩm</p>
                        </div>
                        <div class="flex space-x-2">
                            <button onclick="scrollCategories('left')"
                                class="p-2 bg-purple-100 hover:bg-purple-200 rounded-full transition-all">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button onclick="scrollCategories('right')"
                                class="p-2 bg-purple-100 hover:bg-purple-200 rounded-full transition-all">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="overflow-x-auto pb-2" id="categoriesContainer">
                            <div class="flex space-x-3" style="width: max-content;">
                                @foreach ($categories as $category)
                                    <div class="category-filter-card bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-3 text-center border-2 border-purple-100 cursor-pointer hover:border-purple-300 hover:shadow-md transition-all duration-300 transform hover:scale-105 category-filter @if (isset($selectedCategory) && $selectedCategory == $category->id) category-filter-active @endif"
                                        data-category="{{ $category->id }}" style="min-width: 140px; max-width: 160px;">

                                        <!-- Category Image -->
                                        <div class="w-12 h-12 mx-auto mb-2 rounded-xl overflow-hidden bg-white shadow-sm">
                                            @if ($category->image)
                                                <img src="{{ asset('storage/' . $category->image) }}"
                                                    alt="{{ $category->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div
                                                    class="w-full h-full flex items-center justify-center bg-gradient-to-br from-purple-200 to-pink-200">
                                                    <span class="text-lg">
                                                        @switch($category->name)
                                                            @case('Quà tặng')
                                                                🎁
                                                            @break

                                                            @case('Mỹ phẩm')
                                                                💄
                                                            @break

                                                            @case('Thời trang')
                                                                👕
                                                            @break

                                                            @case('Điện tử')
                                                                📱
                                                            @break

                                                            @case('Gia dụng')
                                                                🏠
                                                            @break

                                                            @case('Bánh kẹo')
                                                                🍫
                                                            @break

                                                            @case('Sức khỏe')
                                                                💊
                                                            @break

                                                            @case('Thể thao')
                                                                ⚽
                                                            @break

                                                            @case('Làm đẹp')
                                                                ✨
                                                            @break

                                                            @default
                                                                🛍️
                                                        @endswitch
                                                    </span>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Category Info -->
                                        <h4 class="font-bold text-gray-800 mb-1 text-xs">{{ $category->name }}</h4>

                                        <!-- Stats -->
                                        <div class="flex justify-between items-center text-xs">
                                            <span class="bg-purple-100 text-purple-600 px-1 py-0.5 rounded text-xs">
                                                {{ $category->product_count }} sản phẩm
                                            </span>
                                            <span class="bg-green-100 text-green-600 px-1 py-0.5 rounded text-xs">
                                                {{ $category->sale }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-6 md:py-12 bg-gray-50">
            <div class="container mx-auto px-4 md:px-6">
                <div class="flex flex-col lg:flex-row gap-4 md:gap-8">
                    <!-- Sidebar Filters -->
                    <div class="lg:w-1/4">
                        <div class="bg-white rounded-2xl shadow-lg p-4 md:p-6 lg:sticky lg:top-24">
                            <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-4 md:mb-6">Bộ lọc sản phẩm</h3>


                            <div class="mb-4">
                                <div
                                    class="text-xs font-semibold bg-gradient-to-r from-yellow-100 via-pink-100 to-purple-100 border-l-4 border-pink-400 rounded-lg p-3 shadow-sm text-pink-700 flex items-start gap-2 animate-pulse">
                                    <span class="text-lg mr-2">✨</span>
                                    <span>
                                        <span class="font-bold text-pink-700">Lọc nâng cao:</span><br>
                                        <span class="text-pink-700">- Lượt xem/click hôm nay, tuần này, tháng này<br>
                                            - Sản phẩm mới hôm nay, tuần này, tháng này<br></span>
                                        <span class="text-gray-500">(Chọn ở mục "Sắp xếp theo" bên trên danh sách sản
                                            phẩm)</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Price Filter -->
                            <div class="mb-6">
                                <h4 class="font-semibold text-gray-700 mb-3">Mức giá</h4>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="price" class="text-purple-500 mr-3"
                                            value="0-100000">
                                        <span class="text-gray-600">Dưới 100,000 đ</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="price" class="text-purple-500 mr-3"
                                            value="100000-500000">
                                        <span class="text-gray-600">100,000 - 500,000 đ</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="price" class="text-purple-500 mr-3"
                                            value="500000-1000000">
                                        <span class="text-gray-600">500,000 - 1,000,000 đ</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="price" class="text-purple-500 mr-3"
                                            value="1000000+">
                                        <span class="text-gray-600">Trên 1,000,000 đ</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Commission Filter -->
                            <div class="mb-6">
                                <h4 class="font-semibold text-gray-700 mb-3">Hoa hồng</h4>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="1-10">
                                        <span class="text-gray-600">1-10%</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="10-15">
                                        <span class="text-gray-600">10-15%</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="15-20">
                                        <span class="text-gray-600">15-20%</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="20-25">
                                        <span class="text-gray-600">20-25%</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="25+">
                                        <span class="text-gray-600">Trên 25%</span>
                                    </label>
                                </div>
                            </div>


                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="lg:w-3/4">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4 md:mb-6 gap-4">
                            <h2 class="text-xl md:text-2xl font-bold text-gray-800">Danh sách sản phẩm</h2>
                            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                                <span class="text-gray-600 text-sm md:text-base">Sắp xếp theo:</span>
                                <select id="sortSelect" onchange="sortProducts()"
                                    class="border border-gray-200 rounded-lg px-3 py-2 md:px-4 md:py-2 focus:ring-2 focus:ring-purple-400 text-sm md:text-base">
                                    <option value="click_desc">Lượt lấy link nhiều nhất (tổng)</option>
                                    <option value="click_day">Lượt lấy link nhiều nhất hôm nay</option>
                                    <option value="click_week">Lượt lấy link nhiều nhất tuần này</option>
                                    <option value="click_month">Lượt lấy link nhiều nhất tháng này</option>
                                    <option value="view_desc">Lượt xem nhiều nhất (tổng)</option>
                                    <option value="view_day">Lượt xem nhiều nhất hôm nay</option>
                                    <option value="view_week">Lượt xem nhiều nhất tuần này</option>
                                    <option value="view_month">Lượt xem nhiều nhất tháng này</option>
                                    <option value="commission_desc">Hoa hồng cao nhất</option>
                                    <option value="created_desc">Mới nhất (tất cả)</option>
                                    <option value="created_day">Mới nhất hôm nay</option>
                                    <option value="created_week">Mới nhất tuần này</option>
                                    <option value="created_month">Mới nhất tháng này</option>
                                    <option value="price_asc">Giá thấp đến cao</option>
                                    <option value="price_desc">Giá cao đến thấp</option>
                                </select>
                            </div>
                        </div>

                        @if (request('search'))
                            <div class="mb-4 text-lg font-semibold text-gray-700">Kết quả cho từ khóa: <span
                                    class="text-pink-600">"{{ request('search') }}"</span></div>
                        @endif
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8"
                            id="productsGrid">
                            @forelse ($products as $product)
                                @include('partials.product-card', [
                                    'product' => $product,
                                    'categories' => $categories,
                                ])
                            @empty
                                <div class="col-span-4 text-center text-gray-400 py-12 text-lg">Không có sản phẩm phù hợp.
                                </div>
                            @endforelse
                        </div>
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script>
                            function renderSuggestBox(target, data) {
                                let html = '';
                                let hasSuggest = false;
                                // Lịch sử tìm kiếm
                                if (data.history && data.history.length) {
                                    hasSuggest = true;
                                    html += '<div class="p-2 border-b font-semibold text-red-600">Lịch sử tìm kiếm</div>';
                                    html += '<ul class="divide-y">';
                                    data.history.forEach(function(kw) {
                                        html +=
                                            `<li class="p-2 cursor-pointer hover:bg-purple-50 search-suggest-keyword text-purple-600">${kw}</li>`;
                                    });
                                    html += '</ul>';
                                }
                                // Từ khóa gợi ý gần đúng
                                if (data.fuzzy_keywords && data.fuzzy_keywords.length) {
                                    hasSuggest = true;
                                    html += '<div class="p-2 border-b font-semibold text-red-600">Từ khóa gợi ý</div>';
                                    html += '<ul class="divide-y">';
                                    data.fuzzy_keywords.forEach(function(kw) {
                                        html +=
                                            `<li class="p-2 cursor-pointer hover:bg-purple-50 search-suggest-keyword text-purple-600">${kw}</li>`;
                                    });
                                    html += '</ul>';
                                }
                                // Sản phẩm gợi ý
                                if (data.products && data.products.length) {
                                    hasSuggest = true;
                                    html += '<div class="p-2 border-b font-semibold text-gray-700">Sản phẩm gợi ý</div>';
                                    html += '<ul class="divide-y">';
                                    data.products.forEach(function(p) {
                                        html += `<li class="flex items-center gap-3 p-3 cursor-pointer hover:bg-pink-50 search-suggest-product" data-id="${p.id}" data-name="${p.name.replace(/\"/g, '&quot;')}">
                <img src="/storage/${p.main_image || ''}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-base text-gray-900 truncate">${p.name}</div>
                    <div class="flex gap-3 mt-1 text-xs flex-wrap">
                        <span class="text-pink-600 font-bold">${p.price ? (p.price).toLocaleString('vi-VN') + 'đ' : ''}</span>
                        <span class="text-green-600 font-semibold">${p.commission_rate ? p.commission_rate + '% HH' : ''}</span>
                        <span class="text-gray-500">🔗 ${p.click || 0} copy</span>
                        <span class="text-gray-500">👁️ ${p.view || 0} view</span>
                    </div>
                </div>
            </li>`;
                                    });
                                    html += '</ul>';
                                }
                                if (!hasSuggest) {
                                    html = '<div class="p-3 text-gray-400 text-center">Không có gợi ý phù hợp</div>';
                                }
                                $(target).html(html).css({
                                    display: 'block',
                                    width: '100%',
                                    minWidth: '350px',
                                    maxWidth: '600px',
                                    boxShadow: '0 8px 32px rgba(0,0,0,0.12)'
                                });
                            }

                            function hideSuggestBox() {
                                $('#searchSuggestDesktop, #searchSuggestMobile').hide();
                            }

                            // Sự kiện input và focus cho cả desktop và mobile
                            $('#searchDesktop, #searchMobile').on('input focus', function() {
                                var val = $(this).val();
                                var target = $(this).attr('id') === 'searchDesktop' ? '#searchSuggestDesktop' : '#searchSuggestMobile';
                                $.ajax({
                                    url: '/san-pham-tiktok',
                                    data: {
                                        suggest: 1,
                                        q: val
                                    },
                                    success: function(res) {
                                        renderSuggestBox(target, res);
                                    }
                                });
                            });

                            // Ẩn box khi blur khỏi input (delay để bắt sự kiện click suggestion)
                            $('#searchDesktop, #searchMobile').on('blur', function() {
                                setTimeout(hideSuggestBox, 200);
                            });

                            // Chọn từ khóa gợi ý: điền vào input và tìm kiếm luôn
                            $(document).on('click', '.search-suggest-keyword', function() {
                                var kw = $(this).text();
                                $('#searchDesktop, #searchMobile').val(kw);
                                hideSuggestBox();
                                searchProducts();
                            });
                            // Chọn sản phẩm gợi ý
                            $(document).on('click', '.search-suggest-product', function() {
                                var name = $(this).find('.font-semibold').text();
                                $('#searchDesktop, #searchMobile').val(name);
                                hideSuggestBox();
                                searchProducts();
                            });

                            function getFilterData(page) {
                                var categoryId = $('.category-filter-active').data('category') || '';
                                var price = $('input[name="price"]:checked').val() || '';
                                var commissions = [];
                                $('input[type="checkbox"][value][class*="text-purple-500"]:checked').each(function() {
                                    commissions.push($(this).val());
                                });
                                var sort = $('#sortSelect').val() || '';
                                var data = {
                                    category: categoryId,
                                    price: price,
                                    commission: commissions,
                                    sort: sort
                                };
                                if (page) data.page = page;
                                return data;
                            }

                            function applyFiltersAjax(page = 1) {
                                var data = getFilterData(page);
                                $.ajax({
                                    url: '/san-pham-tiktok',
                                    data: data,
                                    success: function(res) {
                                        $('#productsGrid').html(res.html);
                                        // Highlight lại danh mục đang chọn sau khi load ajax
                                        $('.category-filter').removeClass('category-filter-active');
                                        if (data.category) {
                                            $('.category-filter[data-category="' + data.category + '"]').addClass(
                                                'category-filter-active');
                                        }
                                    }
                                });
                            }


                            // Toggle chọn/bỏ chọn danh mục
                            $(document).on('click', '.category-filter', function(e) {
                                e.preventDefault();
                                var wasActive = $(this).hasClass('category-filter-active');
                                $('.category-filter').removeClass('category-filter-active');
                                if (!wasActive) {
                                    $(this).addClass('category-filter-active');
                                }
                                applyFiltersAjax(1);
                            });

                            // Toggle chọn/bỏ chọn mức giá
                            $(document).on('click', 'input[name="price"]', function() {
                                if ($(this).is(':checked')) {
                                    // Nếu đã chọn rồi thì bỏ chọn
                                    if ($(this).data('waschecked')) {
                                        $(this).prop('checked', false);
                                        $(this).data('waschecked', false);
                                    } else {
                                        $('input[name="price"]').data('waschecked', false);
                                        $(this).data('waschecked', true);
                                    }
                                }
                                applyFiltersAjax(1);
                            });

                            // Hàm tìm kiếm sản phẩm
                            function searchProducts() {
                                var search = $('#searchDesktop').val() || $('#searchMobile').val();
                                var data = getFilterData(1);
                                data.search = search;
                                $.ajax({
                                    url: '/san-pham-tiktok',
                                    data: data,
                                    success: function(res) {
                                        $('#productsGrid').html(res.html);
                                        // Highlight lại danh mục đang chọn sau khi load ajax
                                        $('.category-filter').removeClass('category-filter-active');
                                        if (data.category) {
                                            $('.category-filter[data-category="' + data.category + '"]').addClass(
                                                'category-filter-active');
                                        }
                                    }
                                });
                            }

                            $(document).on('change', 'input[type="checkbox"][value][class*="text-purple-500"]', function() {
                                applyFiltersAjax(1);
                            });

                            $(document).on('change', '#sortSelect', function() {
                                applyFiltersAjax(1);
                            });

                            // Phân trang AJAX giữ filter
                            $(document).on('click', '.pagination a', function(e) {
                                e.preventDefault();
                                var page = 1;
                                var href = $(this).attr('href');
                                if (href) {
                                    var match = href.match(/page=(\d+)/);
                                    if (match) page = match[1];
                                }
                                applyFiltersAjax(page);
                            });
                        </script>
                        <style>
                            .category-filter-active {
                                border-color: #a21caf !important;
                                background: linear-gradient(90deg, #f3e8ff 0%, #f9a8d4 100%) !important;
                                color: #a21caf !important;
                                font-weight: bold;
                            }
                        </style>
                        <!-- Pagination -->
                        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mt-4 sm:mt-6">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <!-- Hiển thị số bản ghi -->
                                <div class="text-xs sm:text-sm text-gray-700 text-center sm:text-left">
                                    Hiển thị
                                    <span class="font-medium">{{ $products->firstItem() }}</span>
                                    đến
                                    <span class="font-medium">{{ $products->lastItem() }}</span>
                                    trong tổng số
                                    <span class="font-medium">{{ $products->total() }}</span> kết quả
                                </div>

                                <!-- Nút phân trang -->
                                <div class="flex items-center space-x-1 sm:space-x-2">
                                    {{-- Nút Trước --}}
                                    @if ($products->onFirstPage())
                                        <button
                                            class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md opacity-50 cursor-not-allowed">
                                            Trước
                                        </button>
                                    @else
                                        <a href="{{ $products->previousPageUrl() }}"
                                            class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                            Trước
                                        </a>
                                    @endif

                                    {{-- Số trang --}}
                                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                        @if ($page == $products->currentPage())
                                            <button
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                                                {{ $page }}
                                            </button>
                                        @else
                                            <a href="{{ $url }}"
                                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                                {{ $page }}
                                            </a>
                                        @endif
                                    @endforeach

                                    {{-- Nút Sau --}}
                                    @if ($products->hasMorePages())
                                        <a href="{{ $products->nextPageUrl() }}"
                                            class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                            Sau
                                        </a>
                                    @else
                                        <button
                                            class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md opacity-50 cursor-not-allowed">
                                            Sau
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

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
                            <p class="text-xl text-gray-700 font-semibold mb-4">⚡ Tăng Follow - Like - View SIÊU TỐC trong
                                5 phút!</p>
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
    <script>
        let currentPage = 1;
        let currentSort = 'click_desc';
        let currentSearch = '';
        // Sort products
        function sortProducts() {
            currentSort = document.getElementById('sortSelect').value;
            currentPage = 1;
            loadProducts();
        }

        // Fix search stacking: only one 'search' param in the URL
        $(document).ready(function() {
            $('#searchForm').on('submit', function(e) {
                var searchVal = $('#searchDesktop').val() || $('#searchMobile').val();
                // Build a new URL with only one search param
                var action = $(this).attr('action');
                if (searchVal && action) {
                    // Remove all existing search params from URL
                    window.location.href = action + '?search=' + encodeURIComponent(searchVal);
                    e.preventDefault();
                }
            });
        });
    </script>
    <!-- Thêm SweetAlert2 (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // function copyProductLink(url, productId) {
        //     navigator.clipboard.writeText(url).then(() => {
        //         // Hiển thị SweetAlert
        //         Swal.fire({
        //             icon: 'success',
        //             title: 'Đã copy link sản phẩm!',
        //             html: `<p style="word-break: break-all; color:#d33; font-weight:bold;">${url}</p>`,
        //             confirmButtonText: 'OK',
        //             confirmButtonColor: '#d33'
        //         });

        //         // Gửi request để cập nhật click
        //         fetch(`/product-aff/click/${productId}`, {
        //                 method: "POST",
        //                 headers: {
        //                     "Content-Type": "application/json",
        //                     "X-CSRF-TOKEN": "{{ csrf_token() }}",
        //                 },
        //             })
        //             .then(res => res.json())
        //             .then(data => {
        //                 console.log("Cập nhật click thành công:", data);
        //             })
        //             .catch(err => console.error("Lỗi khi cập nhật click:", err));
        //     });
        // }
        function copyProductLink(url, productId, e) {
            if (e) {
                e.stopPropagation();
                e.stopImmediatePropagation();
            }

            if (navigator.clipboard && window.isSecureContext) {
                // Cách mới
                navigator.clipboard.writeText(url).then(() => {
                    showCopySuccess(url);
                }).catch(err => {
                    console.error("Clipboard API lỗi:", err);
                    fallbackCopy(url);
                });
            } else {
                // Fallback cho mobile http
                fallbackCopy(url);
            }

            // Gửi request tăng click
            fetch(`/product-aff/click/${productId}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
            }).catch(err => console.error("Lỗi khi cập nhật click:", err));
        }

        function fallbackCopy(text) {
            const tempInput = document.createElement("input");
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);
            showCopySuccess(text);
        }

        function showCopySuccess(url) {
            Swal.fire({
                icon: 'success',
                title: 'Đã copy link sản phẩm!',
                html: `<p style="word-break: break-all; color:#d33; font-weight:bold;">${url}</p>`,
                confirmButtonText: 'OK',
                confirmButtonColor: '#d33'
            });
        }
    </script>


    <style>
        .search-glow {
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.4);
        }

        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .category-filter-card {
            transition: all 0.3s ease;
        }

        .category-filter-card:hover {
            transform: translateY(-2px);
        }

        .hot-product-card {
            transition: all 0.3s ease;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Custom scrollbar for horizontal scroll */
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }

        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: linear-gradient(to right, #f59e0b, #ef4444);
            border-radius: 10px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to right, #d97706, #dc2626);
        }
    </style>
@endsection
