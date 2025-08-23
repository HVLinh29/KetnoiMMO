@extends('admin_aff')

@section('main_aff')
    <!-- Thêm CSRF token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif
    </script>
    <div class="bg-gradient-to-br from-purple-50 via-blue-50 to-indigo-100 min-h-screen p-6">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-xl shadow-lg p-6 mb-6 text-white">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold">🛍️ Danh Sách Sản Phẩm</h1>
                        <p class="text-purple-100 mt-2">Quản lý tất cả sản phẩm của bạn một cách dễ dàng</p>
                    </div>
                    <a href="{{ route('admin.addproducts') }}"
                        class="bg-white text-purple-600 hover:bg-purple-50 px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 inline-flex items-center">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Thêm Sản Phẩm
                    </a>

                </div>
            </div>
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div
                    class="bg-white rounded-2xl shadow-lg p-6 border border-pink-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Tổng sản phẩm</p>
                            <p class="text-3xl font-bold text-gray-800">{{ $total }}</p>
                        </div>
                        <div class="bg-pink-100 p-3 rounded-xl">
                            <i class="fas fa-list text-pink-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white rounded-2xl shadow-lg p-6 border border-purple-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Đang hoạt động</p>
                            <p class="text-3xl font-bold text-gray-800">{{ $active }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-xl">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white rounded-2xl shadow-lg p-6 border border-orange-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Tạm dừng</p>
                            <p class="text-3xl font-bold text-gray-800">{{ $paused }}</p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-xl">
                            <i class="fas fa-pause-circle text-orange-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white rounded-2xl shadow-lg p-6 border border-indigo-100 hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Giá trung bình</p>
                            <p class="text-3xl font-bold text-gray-800">{{ number_format($avgPrice, 0, ',', '.') }} VNĐ</p>
                        </div>
                        <div class="bg-indigo-100 p-3 rounded-xl">
                            <i class="fas fa-chart-line text-indigo-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6 border border-purple-100">
                <div class="flex flex-wrap gap-4 items-center">

                    {{-- Filter Loại sản phẩm --}}
                    <div class="relative">
                        <select id="productType"
                            class="appearance-none bg-gradient-to-r from-purple-50 to-blue-50 border-2 border-purple-200 rounded-xl px-4 py-3 pr-8 text-sm focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all">
                            <option value="">🏷️ Tất cả loại sản phẩm</option>
                            @foreach ($productTypes as $type)
                                <option value="{{ $type->id }}"> {{ $type->icon ?? '📦' }} {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2 top-1/2 transform -translate-y-1/2 w-4 h-4 text-purple-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                    {{-- Filter Danh mục --}}
                    <div class="relative">
                        <select id="category"
                            class="appearance-none bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl px-4 py-3 pr-8 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                            <option value="">📂 Tất cả danh mục</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"> {{ $cat->icon ?? '📂' }} {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2 top-1/2 transform -translate-y-1/2 w-4 h-4 text-blue-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                    {{-- Input tìm kiếm --}}
                    <div class="relative flex-1 min-w-64">
                        <input id="keyword" type="text" placeholder="🔍 Tìm kiếm sản phẩm..."
                            class="w-full bg-gradient-to-r from-green-50 to-teal-50 border-2 border-green-200 rounded-xl px-4 py-3 pl-10 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-green-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>


            <!-- Products Table -->
            <div class="bg-white rounded-xl shadow-xl overflow-hidden border border-purple-100">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-purple-600 to-blue-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">🔢 STT</th>
                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">🛍️ Sản Phẩm</th>
                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">🏷️ Loại & Danh
                                    Mục</th>
                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">💰 Giá & Hoa Hồng
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">👁️ Lượt Xem</th>
                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">🔗 Lượt Lấy Link
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">🔄 Trạng Thái
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-bold uppercase tracking-wider">⚙️ Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-purple-100" id="productTable">
                            @include('admin.aff.sanphamaff.locsanpham', ['products' => $products])
                        </tbody>

                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="bg-white rounded-lg shadow-sm p-4 mt-6" id="paginationLinks">
                @include('admin.aff.sanphamaff.linksanpham', ['products' => $products])
            </div>


            <!-- Product Detail Modal -->
            <div id="productModal"
                class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                    <div class="sticky top-0 bg-gradient-to-r from-purple-600 to-blue-600 text-white p-6 rounded-t-2xl">
                        <div class="flex justify-between items-center">
                            <h2 class="text-2xl font-bold">📱 Chi Tiết Sản Phẩm</h2>
                            <button onclick="closeProductDetail()"
                                class="text-white hover:text-gray-200 transition-colors">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Product Images -->
                            <div class="space-y-4">
                                <!-- Main Image Display -->
                                <div class="relative">
                                    <img id="mainProductImage"
                                        src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='320' viewBox='0 0 400 320'%3E%3Crect width='400' height='320' fill='%23ddd6fe' rx='12'/%3E%3Cpath d='M100 140h200v60H100z' fill='%237c3aed'/%3E%3Ccircle cx='200' cy='100' r='16' fill='%235b21b6'/%3E%3C/svg%3E"
                                        alt="Product"
                                        class="w-full h-80 object-cover rounded-xl shadow-lg border-2 border-purple-200 cursor-pointer hover:opacity-90 transition-opacity"
                                        onclick="openImageModal(this.src)">
                                    <div
                                        class="absolute top-4 right-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm font-medium">
                                        <span id="imageCounter">1</span> / <span id="totalImages">0</span>
                                    </div>
                                    <div class="absolute bottom-4 right-4">
                                        <button onclick="openImageModal(document.getElementById('mainProductImage').src)"
                                            class="bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm hover:bg-opacity-70 transition-colors">
                                            🔍 Phóng to
                                        </button>
                                    </div>
                                </div>

                                <!-- Image Thumbnails Slider -->
                                <div class="relative">
                                    <div class="flex items-center">
                                        <button onclick="scrollImageGallery('left')"
                                            class="absolute left-0 z-10 bg-white shadow-lg rounded-full p-2 hover:bg-gray-50 transition-colors border border-gray-200">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 19l-7-7 7-7" />
                                            </svg>
                                        </button>
                                        <div id="imageGallery"
                                            class="flex space-x-2 overflow-x-hidden scroll-smooth mx-8">
                                            <img onclick="changeMainImage(this, 1)"
                                                src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Crect width='80' height='80' fill='%23ddd6fe' rx='8'/%3E%3Cpath d='M25 35h30v15H25z' fill='%237c3aed'/%3E%3C/svg%3E"
                                                class="w-20 h-20 object-cover rounded-lg border-2 border-purple-400 cursor-pointer hover:border-purple-600 transition-colors flex-shrink-0">


                                        </div>
                                        <button onclick="scrollImageGallery('right')"
                                            class="absolute right-0 z-10 bg-white shadow-lg rounded-full p-2 hover:bg-gray-50 transition-colors border border-gray-200">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Video Gallery -->
                                <div class="mt-6">
                                    <h5 class="text-md font-bold text-gray-900 mb-3">🎥 Video sản phẩm</h5>

                                    <!-- Main Video Display -->
                                    <div class="relative mb-3">
                                        <video id="mainVideo" controls
                                            class="w-full h-48 object-cover rounded-xl shadow-lg border-2 border-red-200 cursor-pointer hover:border-red-400 transition-colors"
                                            poster="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='240' viewBox='0 0 400 240'%3E%3Crect width='400' height='240' fill='%23fef2f2' rx='12'/%3E%3Cpath d='M120 80h160v80H120z' fill='%23ef4444'/%3E%3Cpath d='M160 100l60 30-60 30z' fill='white'/%3E%3C/svg%3E"
                                            onclick="openVideoModal(this.src)">
                                            <source src="" type="video/mp4">
                                            Trình duyệt không hỗ trợ video.
                                        </video>
                                        <div
                                            class="absolute top-4 right-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm font-medium">
                                            <span id="videoCounter">1</span> / <span id="totalVideos">0</span>
                                        </div>
                                        <div class="absolute bottom-4 right-4">
                                            <button onclick="openVideoModal(document.getElementById('mainVideo').src)"
                                                class="bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm hover:bg-opacity-70 transition-colors">
                                                🔍 Phóng to
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Video Thumbnails Slider -->
                                    <div class="relative">
                                        <div class="flex items-center">
                                            <button onclick="scrollVideoGallery('left')"
                                                class="absolute left-0 z-10 bg-white shadow-lg rounded-full p-2 hover:bg-gray-50 transition-colors border border-gray-200">
                                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </button>
                                            <div id="videoGallery"
                                                class="flex space-x-2 overflow-x-hidden scroll-smooth mx-8">
                                                <!-- Video thumbnails sẽ được load từ JavaScript -->
                                            </div>
                                            <button onclick="scrollVideoGallery('right')"
                                                class="absolute right-0 z-10 bg-white shadow-lg rounded-full p-2 hover:bg-gray-50 transition-colors border border-gray-200">
                                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="space-y-6">
                                <div>
                                    <h3 id="modalProductName" class="text-3xl font-bold text-gray-900 mb-2">iPhone 15 Pro
                                        Max 256GB</h3>
                                    <div id="modalProductSlug"
                                        class="text-sm text-gray-500 mb-3 font-mono bg-gray-100 px-3 py-1 rounded-lg inline-block">
                                        📝 iphone-15-pro-max-256gb
                                    </div>
                                    <div class="flex items-center space-x-4 mb-4">
                                        <div
                                            class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-pink-600">
                                            29.990.000₫</div>
                                        <div
                                            class="inline-flex items-center px-4 py-2 rounded-full bg-gradient-to-r from-green-400 to-emerald-500 text-white font-bold">
                                            🎯 15% hoa hồng
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-4">
                                    <div
                                        class="bg-gradient-to-r from-indigo-50 to-purple-50 p-4 rounded-xl border border-indigo-200">
                                        <div class="text-sm text-indigo-600 font-medium">Lượt xem</div>
                                        <div class="text-2xl font-bold text-indigo-700">👁️ 1,234</div>
                                    </div>
                                    <div
                                        class="bg-gradient-to-r from-blue-50 to-cyan-50 p-4 rounded-xl border border-blue-200">
                                        <div class="text-sm text-blue-600 font-medium">Lượt lấy link</div>
                                        <div class="text-2xl font-bold text-blue-700">🔗 89</div>
                                    </div>
                                    <div id="productStatus"
                                        class="bg-gradient-to-r from-green-50 to-emerald-50 p-4 rounded-xl border border-green-200">
                                        <div class="text-sm text-green-600 font-medium">Trạng thái</div>
                                        <div class="text-lg font-bold text-green-700">✅ Hoạt động</div>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="text-lg font-bold text-gray-900 mb-3">🏷️ Loại & Danh mục sản phẩm</h4>
                                    <div class="space-y-3">
                                        <div
                                            class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg">
                                            📱 Điện tử
                                        </div>
                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                class="inline-flex items-center px-3 py-2 rounded-full text-sm font-semibold bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 border border-blue-300">Smartphone</span>

                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="text-lg font-bold text-gray-900 mb-3">🔗 Link sản phẩm</h4>
                                    <div
                                        class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-xl border border-blue-200">
                                        <a href="https://example.com/iphone-15-pro-max" target="_blank"
                                            class="text-blue-600 hover:text-blue-800 font-medium break-all">
                                            https://example.com/iphone-15-pro-max-256gb-chinh-hang
                                        </a>
                                        <button onclick="copyLink()"
                                            class="ml-2 inline-flex items-center px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                            Copy
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="text-lg font-bold text-gray-900 mb-3">📸 Media</h4>
                                    <div class="flex space-x-4">
                                        <div
                                            class="bg-gradient-to-r from-purple-100 to-pink-100 px-4 py-3 rounded-xl border border-purple-200 text-center">
                                            <div class="text-2xl font-bold text-purple-700">📷 5</div>
                                            <div class="text-sm text-purple-600">Hình ảnh</div>
                                        </div>
                                        <div
                                            class="bg-gradient-to-r from-red-100 to-orange-100 px-4 py-3 rounded-xl border border-red-200 text-center">
                                            <div class="text-2xl font-bold text-red-700">🎥 2</div>
                                            <div class="text-sm text-red-600">Video</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h4 class="text-lg font-bold text-gray-900 mb-3">📝 Mô tả chi tiết</h4>
                            <div class="bg-gradient-to-r from-gray-50 to-blue-50 p-6 rounded-xl border border-gray-200">
                                <p class="text-gray-700 leading-relaxed">
                                    Điện thoại thông minh cao cấp với chip A17 Pro mạnh mẽ, camera 48MP chụp ảnh siêu nét,

                                </p>
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end space-x-4">

                            <button onclick="closeProductDetail()"
                                class="inline-flex items-center bg-gradient-to-r from-gray-400 to-gray-500 hover:from-gray-500 hover:to-gray-600 text-white px-6 py-3 rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl">
                                Đóng
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image Modal -->
            <div id="imageModal"
                class="fixed inset-0 bg-black bg-opacity-90 hidden z-[60] flex items-center justify-center p-4">
                <div class="relative max-w-7xl max-h-full">
                    <img id="modalImage" src="" alt="Full size image"
                        class="max-w-full max-h-full object-contain rounded-lg">
                    <button onclick="closeImageModal()"
                        class="absolute top-4 right-4 bg-black bg-opacity-50 text-white rounded-full p-2 hover:bg-opacity-70 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Video Modal -->
            <div id="videoModal"
                class="fixed inset-0 bg-black bg-opacity-90 hidden z-[60] flex items-center justify-center p-4">
                <div class="relative max-w-6xl max-h-full w-full">
                    <video id="modalVideo" controls class="w-full max-h-full rounded-lg">
                        <source src="" type="video/mp4">
                        Trình duyệt không hỗ trợ video.
                    </video>
                    <button onclick="closeVideoModal()"
                        class="absolute top-4 right-4 bg-black bg-opacity-50 text-white rounded-full p-2 hover:bg-opacity-70 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

        </div>

        <script>
            async function showProductDetail(productId) {
                const modal = document.getElementById('productModal');
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';

                const res = await fetch(`/product-detail/${productId}`);
                const product = await res.json();

                // ✅ Tên sản phẩm
                document.getElementById('modalProductName').innerText = product.name;

                // ✅ Slug sản phẩm
                document.getElementById('modalProductSlug').innerHTML = `📝 ${product.slug || 'chua-co-slug'}`;

                // ✅ Giá + hoa hồng - Xóa cũ trước khi thêm mới
                const existingPriceDiv = document.querySelector('#modalProductSlug').nextElementSibling;
                if (existingPriceDiv && existingPriceDiv.classList.contains('flex')) {
                    existingPriceDiv.remove();
                }
                document.getElementById('modalProductSlug').insertAdjacentHTML('afterend', `
        <div class="flex items-center space-x-4 mb-4">
            <div class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-pink-600">
                ${product.price ? product.price.toLocaleString() : '0'}₫
            </div>
            <div class="inline-flex items-center px-4 py-2 rounded-full bg-gradient-to-r from-green-400 to-emerald-500 text-white font-bold">
                🎯 ${product.commission_rate || 0}% hoa hồng
            </div>
        </div>
    `);

                // ✅ Trạng thái
                const statusElement = document.getElementById('productStatus');
                if (product.status == 0) {
                    statusElement.innerHTML = `
            <div class="text-sm text-yellow-600 font-medium">Trạng thái</div>
            <div class="text-lg font-bold text-yellow-700">⏸️ Tạm dừng</div>
        `;
                    statusElement.className =
                        "bg-gradient-to-r from-yellow-50 to-orange-50 p-4 rounded-xl border border-yellow-200";
                } else {
                    statusElement.innerHTML = `
            <div class="text-sm text-green-600 font-medium">Trạng thái</div>
            <div class="text-lg font-bold text-green-700">✅ Hoạt động</div>
        `;
                    statusElement.className =
                        "bg-gradient-to-r from-green-50 to-emerald-50 p-4 rounded-xl border border-green-200";
                }

                /// Loại sản phẩm
                const typeEl = document.querySelector(
                    '#productModal .inline-flex.items-center.px-4.py-2.rounded-xl.text-sm.font-bold.bg-gradient-to-r.from-blue-500.to-purple-600.text-white.shadow-lg'
                );
                typeEl.innerText = product.productTypeName ? `📱 ${product.productTypeName}` : '📱 Chưa xác định';

                // Danh mục
                const categoryContainer = document.querySelector('#productModal .flex.flex-wrap');
                categoryContainer.innerHTML = '';
                if (product.categoryNames && product.categoryNames.length > 0) {
                    product.categoryNames.forEach(cat => {
                        const span = document.createElement('span');
                        span.className =
                            "inline-flex items-center px-3 py-2 rounded-full text-sm font-semibold bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 border border-blue-300";
                        span.innerText = cat;
                        categoryContainer.appendChild(span);
                    });
                }

                // ✅ Link sản phẩm
                const linkElement = document.querySelector('#productModal a[href]');
                linkElement.href = product.url || '#';
                linkElement.innerText = product.url || 'Chưa có link';
                window.currentProductUrl = product.url;
// ✅ Mô tả
document.querySelector('.bg-gradient-to-r.from-gray-50 p').innerHTML = 
    product.full_description || product.short_description || 'Chưa có mô tả';

                // ✅ Lượt xem / lượt lấy link
                document.querySelector('#productModal .text-indigo-700').innerText = `👁️ ${product.view || 0}`;
                document.querySelector('#productModal .text-blue-700').innerText = `🔗 ${product.click || 0}`;

                // ✅ Main image
                const mainImg = document.getElementById('mainProductImage');
                mainImg.src = product.main_image ? `/storage/${product.main_image}` :
                    'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="400" height="320" viewBox="0 0 400 320"%3E%3Crect width="400" height="320" fill="%23ddd6fe" rx="12"/%3E%3Ctext x="200" y="170" text-anchor="middle" fill="%237c3aed" font-size="16"%3EKhông có ảnh%3C/text%3E%3C/svg%3E';

                // ✅ Image gallery
                const gallery = document.getElementById('imageGallery');
                let imageHtml = '';
                if (product.gallery_images && product.gallery_images.length > 0) {
                    imageHtml = product.gallery_images.map((img, idx) => `
                        <img onclick="changeMainImage(this, ${idx+2})" 
                             src="/storage/${img}" 
                             class="w-20 h-20 object-cover rounded-lg border-2 border-gray-200 cursor-pointer hover:border-purple-400 transition-colors flex-shrink-0">
                    `).join('');
                }
                gallery.innerHTML = imageHtml;

                // ✅ Cập nhật số lượng ảnh
                const totalImages = 1 + (product.gallery_images?.length || 0);
                document.getElementById('totalImages').innerText = totalImages;
                document.getElementById('imageCounter').innerText = '1';
                document.querySelector('.text-purple-700').innerText = `📷 ${totalImages}`;

                // ✅ Main video
                const mainVideo = document.getElementById('mainVideo');
                if (product.main_video) {
                    mainVideo.src = `/storage/${product.main_video}`;
                    mainVideo.style.display = 'block';
                } else {
                    mainVideo.style.display = 'none';
                }

                // ✅ Video gallery
                const videoGallery = document.getElementById('videoGallery');
                let videoHtml = '';
                if (product.main_video) {
                    videoHtml += `
                        <div onclick="changeMainVideo(this, 1)" data-video="/storage/${product.main_video}" class="relative cursor-pointer flex-shrink-0">
                            <video class="w-20 h-15 object-cover rounded-lg border-2 border-red-400 hover:border-red-600 transition-colors" muted>
                                <source src="/storage/${product.main_video}" type="video/mp4">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                        </div>
                    `;
                }
                if (product.gallery_videos && product.gallery_videos.length > 0) {
                    videoHtml += product.gallery_videos.map((vid, idx) => `
                        <div onclick="changeMainVideo(this, ${idx + (product.main_video ? 2 : 1)})" data-video="/storage/${vid}" class="relative cursor-pointer flex-shrink-0">
                            <video class="w-20 h-15 object-cover rounded-lg border-2 border-gray-200 hover:border-red-400 transition-colors" muted>
                                <source src="/storage/${vid}" type="video/mp4">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                        </div>
                    `).join('');
                }
                videoGallery.innerHTML = videoHtml;

                // ✅ Cập nhật số lượng video
                const totalVideos = (product.main_video ? 1 : 0) + (product.gallery_videos?.length || 0);
                document.getElementById('totalVideos').innerText = totalVideos;
                document.getElementById('videoCounter').innerText = product.main_video ? '1' : '0';
                document.querySelector('.text-red-700').innerText = `🎥 ${totalVideos}`;
            }


            function scrollImageGallery(direction) {
                const gallery = document.getElementById('imageGallery');
                const scrollAmount = 200;
                if (direction === 'left') {
                    gallery.scrollLeft -= scrollAmount;
                } else {
                    gallery.scrollLeft += scrollAmount;
                }
            }

            function scrollVideoGallery(direction) {
                const gallery = document.getElementById('videoGallery');
                const scrollAmount = 200;
                if (direction === 'left') {
                    gallery.scrollLeft -= scrollAmount;
                } else {
                    gallery.scrollLeft += scrollAmount;
                }
            }



            function closeProductDetail() {
                document.getElementById('productModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            function copyProductLink(link) {
                navigator.clipboard.writeText(link).then(() => {
                    alert('✅ Đã copy link sản phẩm!');
                }).catch(() => {
                    // Fallback for older browsers
                    const textArea = document.createElement('textarea');
                    textArea.value = link;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);
                    alert('✅ Đã copy link sản phẩm!');
                });
            }

            function copyLink() {
                const link = window.currentProductUrl || "https://example.com/iphone-15-pro-max-256gb-chinh-hang";
                copyProductLink(link);
            }

            // Function để thay đổi ảnh chính
            function changeMainImage(imgElement, index) {
                document.getElementById('mainProductImage').src = imgElement.src;
                document.getElementById('imageCounter').textContent = index;

                // Cập nhật border cho thumbnail
                document.querySelectorAll('#imageGallery img').forEach(img => {
                    img.className = img.className.replace('border-purple-400', 'border-gray-200');
                });
                imgElement.className = imgElement.className.replace('border-gray-200', 'border-purple-400');
            }

            // Function để thay đổi video chính
            function changeMainVideo(element, index) {
                const videoSrc = element.getAttribute('data-video');
                const mainVideo = document.getElementById('mainVideo');
                mainVideo.src = videoSrc;
                document.getElementById('videoCounter').textContent = index;

                // Cập nhật border cho thumbnail
                document.querySelectorAll('#videoGallery > div').forEach(div => {
                    const video = div.querySelector('video');
                    video.className = video.className.replace('border-red-400', 'border-gray-200');
                });
                const currentVideo = element.querySelector('video');
                currentVideo.className = currentVideo.className.replace('border-gray-200', 'border-red-400');
            }

            // Mở modal ảnh phóng to
            function openImageModal(imageSrc) {
                document.getElementById('modalImage').src = imageSrc;
                document.getElementById('imageModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            // Đóng modal ảnh
            function closeImageModal() {
                document.getElementById('imageModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            // Mở modal video phóng to
            function openVideoModal(videoSrc) {
                document.getElementById('modalVideo').src = videoSrc;
                document.getElementById('videoModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            // Đóng modal video
            function closeVideoModal() {
                const modalVideo = document.getElementById('modalVideo');
                modalVideo.pause();
                modalVideo.src = '';
                document.getElementById('videoModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            // Close modal when clicking outside
            document.getElementById('productModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeProductDetail();
                }
            });

            // Close image modal when clicking outside
            document.getElementById('imageModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeImageModal();
                }
            });

            // Close video modal when clicking outside
            document.getElementById('videoModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeVideoModal();
                }
            });
        </script>
    </div>


    <!-- Thêm jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Thêm CSRF token cho tất cả Ajax requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Lọc khi thay đổi select hoặc nhập keyword
            $(document).on('change keyup', '#productType, #category, #keyword', function() {
                filterProducts(1);
            });

            // Xử lý pagination
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let href = $(this).attr('href');
                if (href) {
                    let page = href.split('page=')[1] || 1;
                    filterProducts(page);
                }
            });
        });

        function filterProducts(page = 1) {
            let product_type = $('#productType').val();
            let category = $('#category').val();
            let keyword = $('#keyword').val();

            console.log('Filtering with:', {
                product_type,
                category,
                keyword,
                page
            }); // Debug

            $.ajax({
                url: "{{ route('admin.products.filter') }}",
                type: "GET",
                data: {
                    product_type: product_type,
                    category: category,
                    keyword: keyword,
                    page: page
                },
                beforeSend: function() {
                    $('#productTable').html(
                        '<tr><td colspan="8" class="text-center py-4">Đang tải...</td></tr>');
                },
                success: function(res) {
                    console.log('Response:', res); // Debug
                    $('#productTable').html(res.html);
                    $('#paginationLinks').html(res.pagination);
                },
                error: function(xhr, status, error) {
                    console.error('Ajax Error:', error);
                    console.error('Response:', xhr.responseText);
                    $('#productTable').html(
                        '<tr><td colspan="8" class="text-center py-4 text-red-500">Có lỗi xảy ra khi tải dữ liệu</td></tr>'
                    );
                }
            });
        }
    </script>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Bạn có chắc muốn xóa?',
                text: "Hành động này không thể hoàn tác!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Xóa ngay',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#productType').on('change', function() {
        var typeId = $(this).val();

        // Nếu ko chọn loại nào, reset danh mục
        if (!typeId) {
            $('#category').html('<option value="">📂 Tất cả danh mục</option>');
            return;
        }

        // Gọi AJAX
        $.ajax({
            url: '/get-categories/' + typeId,
            type: 'GET',
            success: function(data) {
                var html = '<option value="">📂 Chọn danh mục</option>';
                $.each(data, function(key, cat) {
                    html += '<option value="' + cat.id + '">' + (cat.icon ?? '📂') + ' ' + cat.name + '</option>';
                });
                $('#category').html(html);
            },
            error: function() {
                alert('Có lỗi xảy ra khi lấy danh mục');
            }
        });
    });
});
</script>


@endsection
