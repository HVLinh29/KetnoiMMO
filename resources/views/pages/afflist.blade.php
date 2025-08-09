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
        <!-- Affiliate Products Page -->
        <div id="affiliateProductsPage">
            <!-- Festival Banner -->
            <div class="festival-banner text-white py-4 relative overflow-hidden">
                <div class="container mx-auto px-6">
                    <div class="flex items-center justify-center text-center">
                        <div class="bounce-animation mr-4">
                            <span class="text-3xl">🎄</span>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold mb-1">🎉 KHUYẾN MÃI GIÁNG SINH & TẾT 2024 🎉</h2>
                            <p class="text-sm">Bán gì trong mùa lễ hội? Quà tặng, trang sức, mỹ phẩm, đồ gia dụng - Hoa hồng
                                lên đến 30%!</p>
                        </div>
                        <div class="bounce-animation ml-4">
                            <span class="text-3xl">🧧</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero Section -->
            <section class="bg-gradient-to-r from-purple-400 via-pink-400 to-rose-500 text-white py-16">
                <div class="container mx-auto px-6 text-center">
                    <h1 class="text-4xl font-bold mb-4">Sản phẩm Affiliate</h1>
                    <p class="text-xl mb-8">Khám phá hàng nghìn sản phẩm chất lượng cao với hoa hồng hấp dẫn</p>
                    <div class="max-w-3xl mx-auto">
                        <div class="flex bg-white rounded-full p-2 shadow-lg search-glow">
                            <input type="text" placeholder="🔍 Tìm kiếm sản phẩm hot trend, quà tặng lễ hội..."
                                class="flex-1 px-6 py-4 text-gray-700 bg-transparent outline-none text-lg">
                            <button
                                class="bg-gradient-to-r from-purple-500 to-pink-600 text-white px-10 py-4 rounded-full font-semibold hover:shadow-lg transition-all text-lg">
                                <span class="mr-2">🚀</span>Tìm kiếm
                            </button>
                        </div>
                        <div class="flex justify-center space-x-4 mt-4">
                            <span class="bg-white/20 px-4 py-2 rounded-full text-sm">🎁 Quà tặng</span>
                            <span class="bg-white/20 px-4 py-2 rounded-full text-sm">💄 Mỹ phẩm</span>
                            <span class="bg-white/20 px-4 py-2 rounded-full text-sm">👕 Thời trang</span>
                            <span class="bg-white/20 px-4 py-2 rounded-full text-sm">📱 Điện tử</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Festival Products Recommendation -->
            <section class="py-8 bg-gradient-to-r from-red-50 to-green-50">
                <div class="container mx-auto px-6">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-800 mb-4">🎄 Sản phẩm HOT mùa lễ hội 🧧</h2>
                        <p class="text-gray-600 text-lg">Những sản phẩm bán chạy nhất trong dịp Giáng Sinh và Tết Nguyên Đán
                        </p>
                    </div>

                    <div class="grid md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white rounded-2xl shadow-lg p-6 text-center border-2 border-red-200">
                            <div class="text-4xl mb-3">🎁</div>
                            <h3 class="font-bold text-gray-800 mb-2">Quà tặng</h3>
                            <p class="text-gray-600 text-sm mb-3">Hộp quà, túi xách, đồng hồ</p>
                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-sm">Hoa hồng 25-30%</span>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg p-6 text-center border-2 border-pink-200">
                            <div class="text-4xl mb-3">💄</div>
                            <h3 class="font-bold text-gray-800 mb-2">Mỹ phẩm</h3>
                            <p class="text-gray-600 text-sm mb-3">Son, kem dưỡng, nước hoa</p>
                            <span class="bg-pink-100 text-pink-600 px-3 py-1 rounded-full text-sm">Hoa hồng 20-25%</span>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg p-6 text-center border-2 border-yellow-200">
                            <div class="text-4xl mb-3">🏮</div>
                            <h3 class="font-bold text-gray-800 mb-2">Trang trí Tết</h3>
                            <p class="text-gray-600 text-sm mb-3">Đèn lồng, cây mai, lì xì</p>
                            <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">Hoa hồng
                                18-22%</span>
                        </div>

                        <div class="bg-white rounded-2xl shadow-lg p-6 text-center border-2 border-green-200">
                            <div class="text-4xl mb-3">🍫</div>
                            <h3 class="font-bold text-gray-800 mb-2">Bánh kẹo</h3>
                            <p class="text-gray-600 text-sm mb-3">Chocolate, bánh quy, kẹo</p>
                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">Hoa hồng 15-20%</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="py-12 bg-gray-50">
                <div class="container mx-auto px-6">
                    <div class="flex flex-col lg:flex-row gap-8">
                        <!-- Sidebar Filters -->
                        <div class="lg:w-1/4">
                            <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                                <h3 class="text-xl font-bold text-gray-800 mb-6">Bộ lọc sản phẩm</h3>

                                <!-- Category Filter -->
                                <div class="mb-6">
                                    <h4 class="font-semibold text-gray-700 mb-3">Danh mục</h4>
                                    <div class="space-y-2">
                                        <label class="flex items-center">
                                            <input type="checkbox" class="rounded text-purple-500 mr-3" value="cosmetics">
                                            <span class="text-gray-600">💄 Mỹ phẩm</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" class="rounded text-purple-500 mr-3" value="fashion">
                                            <span class="text-gray-600">👕 Thời trang</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" class="rounded text-purple-500 mr-3" value="home">
                                            <span class="text-gray-600">🏠 Gia dụng</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" class="rounded text-purple-500 mr-3" value="electronics">
                                            <span class="text-gray-600">📱 Điện tử</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" class="rounded text-purple-500 mr-3" value="gifts">
                                            <span class="text-gray-600">🎁 Quà tặng</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Price Filter -->
                                <div class="mb-6">
                                    <h4 class="font-semibold text-gray-700 mb-3">Mức giá</h4>
                                    <div class="space-y-2">
                                        <label class="flex items-center">
                                            <input type="radio" name="price" class="text-purple-500 mr-3"
                                                value="0-100000">
                                            <span class="text-gray-600">Dưới 100,000 VNĐ</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" name="price" class="text-purple-500 mr-3"
                                                value="100000-500000">
                                            <span class="text-gray-600">100,000 - 500,000 VNĐ</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" name="price" class="text-purple-500 mr-3"
                                                value="500000-1000000">
                                            <span class="text-gray-600">500,000 - 1,000,000 VNĐ</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" name="price" class="text-purple-500 mr-3"
                                                value="1000000+">
                                            <span class="text-gray-600">Trên 1,000,000 VNĐ</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Commission Filter -->
                                <div class="mb-6">
                                    <h4 class="font-semibold text-gray-700 mb-3">Hoa hồng</h4>
                                    <div class="space-y-2">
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

                                <button
                                    class="w-full bg-gradient-to-r from-purple-400 to-pink-500 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all">Áp
                                    dụng bộ lọc</button>
                            </div>
                        </div>

                        <!-- Products Grid -->
                        <div class="lg:w-3/4">
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-2xl font-bold text-gray-800">Danh sách sản phẩm</h2>
                                <div class="flex items-center space-x-4">
                                    <span class="text-gray-600">Sắp xếp theo:</span>
                                    <select
                                        class="border border-gray-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-400">
                                        <option>Hoa hồng cao nhất</option>
                                        <option>Lượt xem nhiều nhất</option>
                                        <option>Giá thấp đến cao</option>
                                        <option>Giá cao đến thấp</option>
                                        <option>Mới nhất</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                                <!-- Product 1 - Christmas Gift Set -->
                                <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden">
                                    <div
                                        class="h-48 bg-gradient-to-br from-red-200 to-green-200 flex items-center justify-center">
                                        <span class="text-6xl">🎁</span>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex items-center mb-2">
                                            <span
                                                class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs mr-2">HOT</span>
                                            <span
                                                class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs">Giáng
                                                Sinh</span>
                                        </div>
                                        <h3 class="font-bold text-gray-800 mb-2">Bộ quà tặng Giáng Sinh cao cấp</h3>
                                        <p class="text-gray-600 text-sm mb-3">Hộp quà sang trọng với nến thơm, chocolate
                                        </p>
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-2xl font-bold text-purple-600">599,000 VNĐ</span>
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">30%
                                                hoa hồng</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                                            <span>👁️ 28,456 lượt xem</span>
                                            <span>🔗 3,567 lượt lấy link</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="viewProductDetail(1)"
                                                class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all">Xem
                                                chi tiết</button>
                                            <button
                                                class="px-4 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all">Copy
                                                link</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product 2 - Lipstick -->
                                <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden">
                                    <div
                                        class="h-48 bg-gradient-to-br from-purple-200 to-pink-200 flex items-center justify-center">
                                        <span class="text-6xl">💄</span>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex items-center mb-2">
                                            <span class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">Mỹ
                                                phẩm</span>
                                        </div>
                                        <h3 class="font-bold text-gray-800 mb-2">Son môi lâu trôi cao cấp</h3>
                                        <p class="text-gray-600 text-sm mb-3">Son môi màu đỏ cherry, lâu trôi 12h</p>
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-2xl font-bold text-purple-600">299,000 VNĐ</span>
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">25%
                                                hoa hồng</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                                            <span>👁️ 15,234 lượt xem</span>
                                            <span>🔗 1,234 lượt lấy link</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="viewProductDetail(2)"
                                                class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all">Xem
                                                chi tiết</button>
                                            <button
                                                class="px-4 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all">Copy
                                                link</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product 3 - Fashion -->
                                <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden">
                                    <div
                                        class="h-48 bg-gradient-to-br from-blue-200 to-cyan-200 flex items-center justify-center">
                                        <span class="text-6xl">👕</span>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex items-center mb-2">
                                            <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Thời
                                                trang</span>
                                        </div>
                                        <h3 class="font-bold text-gray-800 mb-2">Áo len Giáng Sinh họa tiết</h3>
                                        <p class="text-gray-600 text-sm mb-3">Áo len ấm áp với họa tiết Giáng Sinh</p>
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-2xl font-bold text-purple-600">399,000 VNĐ</span>
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">20%
                                                hoa hồng</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                                            <span>👁️ 12,567 lượt xem</span>
                                            <span>🔗 1,892 lượt lấy link</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="viewProductDetail(3)"
                                                class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all">Xem
                                                chi tiết</button>
                                            <button
                                                class="px-4 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all">Copy
                                                link</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product 4 - Electronics -->
                                <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden">
                                    <div
                                        class="h-48 bg-gradient-to-br from-green-200 to-emerald-200 flex items-center justify-center">
                                        <span class="text-6xl">📱</span>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex items-center mb-2">
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Điện
                                                tử</span>
                                        </div>
                                        <h3 class="font-bold text-gray-800 mb-2">Điện thoại thông minh cao cấp</h3>
                                        <p class="text-gray-600 text-sm mb-3">Camera 108MP, pin 5000mAh, sạc nhanh</p>
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-2xl font-bold text-purple-600">8,999,000 VNĐ</span>
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">25%
                                                hoa hồng</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                                            <span>👁️ 25,678 lượt xem</span>
                                            <span>🔗 2,345 lượt lấy link</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="viewProductDetail(4)"
                                                class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all">Xem
                                                chi tiết</button>
                                            <button
                                                class="px-4 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all">Copy
                                                link</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product 5 - Home -->
                                <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden">
                                    <div
                                        class="h-48 bg-gradient-to-br from-yellow-200 to-orange-200 flex items-center justify-center">
                                        <span class="text-6xl">🏮</span>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex items-center mb-2">
                                            <span
                                                class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs mr-2">Tết</span>
                                            <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs">HOT</span>
                                        </div>
                                        <h3 class="font-bold text-gray-800 mb-2">Đèn lồng đỏ trang trí Tết</h3>
                                        <p class="text-gray-600 text-sm mb-3">Đèn lồng truyền thống, trang trí nhà cửa</p>
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-2xl font-bold text-purple-600">199,000 VNĐ</span>
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">22%
                                                hoa hồng</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                                            <span>👁️ 18,456 lượt xem</span>
                                            <span>🔗 2,567 lượt lấy link</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="viewProductDetail(5)"
                                                class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all">Xem
                                                chi tiết</button>
                                            <button
                                                class="px-4 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all">Copy
                                                link</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product 6 - Health -->
                                <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden">
                                    <div
                                        class="h-48 bg-gradient-to-br from-red-200 to-pink-200 flex items-center justify-center">
                                        <span class="text-6xl">💊</span>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex items-center mb-2">
                                            <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs">Sức
                                                khỏe</span>
                                        </div>
                                        <h3 class="font-bold text-gray-800 mb-2">Vitamin tổng hợp cao cấp</h3>
                                        <p class="text-gray-600 text-sm mb-3">Bổ sung vitamin thiết yếu hàng ngày</p>
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-2xl font-bold text-purple-600">399,000 VNĐ</span>
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">18%
                                                hoa hồng</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                                            <span>👁️ 9,876 lượt xem</span>
                                            <span>🔗 1,234 lượt lấy link</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="viewProductDetail(6)"
                                                class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all">Xem
                                                chi tiết</button>
                                            <button
                                                class="px-4 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all">Copy
                                                link</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <button
                                    class="bg-gradient-to-r from-purple-400 to-pink-500 text-white px-8 py-3 rounded-full font-semibold hover:shadow-lg transition-all">Xem
                                    thêm sản phẩm</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TikTok Services Promotion for Shop -->
            <section class="py-12 bg-gradient-to-br from-pink-50 to-purple-50">
                <div class="container mx-auto px-6">
                    <div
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
                                class="inline-block bg-gradient-to-r from-pink-500 to-purple-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:shadow-lg transition-all transform hover:scale-105">
                                🚀 Truy cập TangViewMXH.com
                            </a>
                            <p class="text-gray-600 text-sm mt-3">Nhận ngay ưu đãi 20% cho khách hàng mới!</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Product Detail Page -->
        @include('pages.affdetail');

        <!-- Shop Profile Page -->
        @include('pages.shopaff');

        <script>
            let currentPage = 'products'; // Track current page for navigation

            // Simple page navigation
            function viewProductDetail(productId) {
                // Hide all pages
                document.getElementById('affiliateProductsPage').style.display = 'none';
                document.getElementById('productDetailPage').style.display = 'block';
                document.getElementById('shopProfilePage').style.display = 'none';

                currentPage = 'productDetail';
                window.scrollTo(0, 0);
            }

            function viewShopProfile(shopId) {
                // Hide all pages
                document.getElementById('affiliateProductsPage').style.display = 'none';
                document.getElementById('productDetailPage').style.display = 'none';
                document.getElementById('shopProfilePage').style.display = 'block';

                currentPage = 'shopProfile';
                window.scrollTo(0, 0);
            }

            function goBackToProducts() {
                // Hide all pages and show products page
                document.getElementById('productDetailPage').style.display = 'none';
                document.getElementById('shopProfilePage').style.display = 'none';
                document.getElementById('affiliateProductsPage').style.display = 'block';

                currentPage = 'products';
                window.scrollTo(0, 0);
            }

            function goBackFromShop() {
                // Go back to products page from shop
                document.getElementById('shopProfilePage').style.display = 'none';
                document.getElementById('productDetailPage').style.display = 'none';
                document.getElementById('affiliateProductsPage').style.display = 'block';

                currentPage = 'products';
                window.scrollTo(0, 0);
            }
        </script>
        <script>
            (function() {
                function c() {
                    var b = a.contentDocument || a.contentWindow.document;
                    if (b) {
                        var d = b.createElement('script');
                        d.innerHTML =
                            "window.__CF$cv$params={r:'96c536d09623fd1a',t:'MTc1NDcyMTEyNC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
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
