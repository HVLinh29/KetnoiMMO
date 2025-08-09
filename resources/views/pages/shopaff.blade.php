 <!-- Shop Profile Page -->
    <div id="shopProfilePage" style="display: none;">
        <!-- Shop Header -->
        <section class="bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 text-white py-16">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-6">
                    <button onclick="goBackFromShop()" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg mr-4 transition-all">
                        ← Quay lại
                    </button>
                </div>
                
                <div class="flex items-center">
                    <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center text-white text-3xl font-bold mr-6">
                        GH
                    </div>
                    <div class="flex-1">
                        <h1 class="text-4xl font-bold mb-2">Gift House Store</h1>
                        <p class="text-xl mb-4">Chuyên cung cấp quà tặng cao cấp và độc đáo</p>
                        <div class="flex items-center space-x-6">
                            <div class="flex items-center">
                                <span class="text-yellow-300 text-lg mr-2">⭐⭐⭐⭐⭐</span>
                                <span>4.8/5 (2,345 đánh giá)</span>
                            </div>
                            <div class="flex items-center">
                                <span class="mr-2">👥</span>
                                <span>15.2k người theo dõi</span>
                            </div>
                            <div class="flex items-center">
                                <span class="mr-2">📦</span>
                                <span>12.5k đã bán</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Shop Stats -->
        <section class="py-8 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="grid md:grid-cols-5 gap-6">
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="text-3xl font-bold text-purple-600 mb-2">156</div>
                        <p class="text-gray-600">Sản phẩm</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="text-3xl font-bold text-orange-600 mb-2">2h</div>
                        <p class="text-gray-600">Thời gian phản hồi</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2">2.5M</div>
                        <p class="text-gray-600">Lượt xem</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2">45.2k</div>
                        <p class="text-gray-600">Lượt lấy link</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="text-3xl font-bold text-red-600 mb-2">18.5%</div>
                        <p class="text-gray-600">Tỷ lệ chuyển đổi</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Shop Products -->
        <section class="py-12 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Shop Filters Sidebar -->
                    <div class="lg:w-1/4">
                        <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                            <h3 class="text-xl font-bold text-gray-800 mb-6">Bộ lọc sản phẩm</h3>
                            
                            <!-- Category Filter -->
                            <div class="mb-6">
                                <h4 class="font-semibold text-gray-700 mb-3">Danh mục</h4>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="gifts">
                                        <span class="text-gray-600">🎁 Quà tặng</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="decoration">
                                        <span class="text-gray-600">🎀 Trang trí</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="candles">
                                        <span class="text-gray-600">🕯️ Nến thơm</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="chocolate">
                                        <span class="text-gray-600">🍫 Chocolate</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="flowers">
                                        <span class="text-gray-600">🌹 Hoa</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Price Filter -->
                            <div class="mb-6">
                                <h4 class="font-semibold text-gray-700 mb-3">Mức giá</h4>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="shopPrice" class="text-purple-500 mr-3" value="0-200000">
                                        <span class="text-gray-600">Dưới 200,000 VNĐ</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="shopPrice" class="text-purple-500 mr-3" value="200000-500000">
                                        <span class="text-gray-600">200,000 - 500,000 VNĐ</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="shopPrice" class="text-purple-500 mr-3" value="500000-1000000">
                                        <span class="text-gray-600">500,000 - 1,000,000 VNĐ</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="shopPrice" class="text-purple-500 mr-3" value="1000000+">
                                        <span class="text-gray-600">Trên 1,000,000 VNĐ</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Commission Filter -->
                            <div class="mb-6">
                                <h4 class="font-semibold text-gray-700 mb-3">Hoa hồng</h4>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="15-20">
                                        <span class="text-gray-600">15-20%</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="20-25">
                                        <span class="text-gray-600">20-25%</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="25-30">
                                        <span class="text-gray-600">25-30%</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" class="rounded text-purple-500 mr-3" value="30+">
                                        <span class="text-gray-600">Trên 30%</span>
                                    </label>
                                </div>
                            </div>

                            <button class="w-full bg-gradient-to-r from-purple-400 to-pink-500 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition-all">Áp dụng bộ lọc</button>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="lg:w-3/4">
                        <div class="flex justify-between items-center mb-8">
                            <h2 class="text-3xl font-bold text-gray-800">Sản phẩm của shop</h2>
                            <div class="flex items-center space-x-4">
                                <span class="text-gray-600">Sắp xếp:</span>
                                <select class="border border-gray-200 rounded-lg px-4 py-2">
                                    <option>Bán chạy nhất</option>
                                    <option>Mới nhất</option>
                                    <option>Giá thấp đến cao</option>
                                    <option>Giá cao đến thấp</option>
                                    <option>Hoa hồng cao nhất</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <!-- Shop Product 1 -->
                    <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer" onclick="viewProductDetail(1)">
                        <div class="h-48 bg-gradient-to-br from-red-200 to-green-200 flex items-center justify-center">
                            <span class="text-6xl">🎁</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs mr-2">HOT</span>
                                <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs">Giáng Sinh</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2">Bộ quà tặng Giáng Sinh cao cấp</h3>
                            <p class="text-gray-600 text-sm mb-3">Hộp quà sang trọng với nến thơm, chocolate premium và phụ kiện trang trí đặc biệt</p>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xl font-bold text-purple-600">599,000 VNĐ</span>
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">30% hoa hồng</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>👁️ 28,456 lượt xem</span>
                                <span>🛒 3,567 đã bán</span>
                            </div>
                        </div>
                    </div>

                    <!-- Shop Product 2 -->
                    <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer" onclick="viewProductDetail(7)">
                        <div class="h-48 bg-gradient-to-br from-pink-200 to-red-200 flex items-center justify-center">
                            <span class="text-6xl">🎀</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <span class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">Trang trí</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2">Nơ trang trí Giáng Sinh</h3>
                            <p class="text-gray-600 text-sm mb-3">Nơ lụa cao cấp màu đỏ, hoàn hảo để trang trí quà tặng và cây thông</p>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xl font-bold text-purple-600">199,000 VNĐ</span>
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">25% hoa hồng</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>👁️ 15,234 lượt xem</span>
                                <span>🛒 1,234 đã bán</span>
                            </div>
                        </div>
                    </div>

                    <!-- Shop Product 3 -->
                    <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer" onclick="viewProductDetail(8)">
                        <div class="h-48 bg-gradient-to-br from-yellow-200 to-orange-200 flex items-center justify-center">
                            <span class="text-6xl">🕯️</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs">Nến thơm</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2">Nến thơm cao cấp</h3>
                            <p class="text-gray-600 text-sm mb-3">Nến sáp đậu nành hương vanilla, cháy đều 40 giờ, tạo không gian ấm cúng</p>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xl font-bold text-purple-600">299,000 VNĐ</span>
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">22% hoa hồng</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>👁️ 12,567 lượt xem</span>
                                <span>🛒 892 đã bán</span>
                            </div>
                        </div>
                    </div>

                    <!-- Shop Product 4 -->
                    <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer" onclick="viewProductDetail(9)">
                        <div class="h-48 bg-gradient-to-br from-green-200 to-emerald-200 flex items-center justify-center">
                            <span class="text-6xl">🍫</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Chocolate</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2">Chocolate Bỉ premium</h3>
                            <p class="text-gray-600 text-sm mb-3">Chocolate đen 70% cacao nhập khẩu từ Bỉ, vị đậm đà tinh tế</p>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xl font-bold text-purple-600">399,000 VNĐ</span>
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">20% hoa hồng</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>👁️ 18,456 lượt xem</span>
                                <span>🛒 2,567 đã bán</span>
                            </div>
                        </div>
                    </div>

                    <!-- Shop Product 5 -->
                    <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer" onclick="viewProductDetail(10)">
                        <div class="h-48 bg-gradient-to-br from-blue-200 to-cyan-200 flex items-center justify-center">
                            <span class="text-6xl">📦</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Hộp quà</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2">Hộp quà sang trọng</h3>
                            <p class="text-gray-600 text-sm mb-3">Hộp giấy kraft cao cấp với nơ lụa, kích thước đa dạng</p>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xl font-bold text-purple-600">149,000 VNĐ</span>
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">18% hoa hồng</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>👁️ 9,876 lượt xem</span>
                                <span>🛒 1,234 đã bán</span>
                            </div>
                        </div>
                    </div>

                    <!-- Shop Product 6 -->
                    <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer" onclick="viewProductDetail(11)">
                        <div class="h-48 bg-gradient-to-br from-purple-200 to-pink-200 flex items-center justify-center">
                            <span class="text-6xl">💝</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <span class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-xs">Quà tặng</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2">Túi quà tặng đặc biệt</h3>
                            <p class="text-gray-600 text-sm mb-3">Túi giấy cao cấp với thiết kế độc đáo, phù hợp mọi dịp</p>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xl font-bold text-purple-600">249,000 VNĐ</span>
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">24% hoa hồng</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>👁️ 7,654 lượt xem</span>
                                <span>🛒 567 đã bán</span>
                            </div>
                        </div>
                    </div>

                    <!-- Shop Product 7 -->
                    <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer" onclick="viewProductDetail(12)">
                        <div class="h-48 bg-gradient-to-br from-orange-200 to-red-200 flex items-center justify-center">
                            <span class="text-6xl">🌹</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs">Hoa</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2">Hoa hồng vĩnh cửu</h3>
                            <p class="text-gray-600 text-sm mb-3">Hoa hồng bảo quản đặc biệt, giữ nguyên vẻ đẹp nhiều năm</p>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xl font-bold text-purple-600">799,000 VNĐ</span>
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">28% hoa hồng</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>👁️ 25,678 lượt xem</span>
                                <span>🛒 1,890 đã bán</span>
                            </div>
                        </div>
                    </div>

                    <!-- Shop Product 8 -->
                    <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer" onclick="viewProductDetail(13)">
                        <div class="h-48 bg-gradient-to-br from-teal-200 to-blue-200 flex items-center justify-center">
                            <span class="text-6xl">🎊</span>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <span class="bg-teal-100 text-teal-600 px-2 py-1 rounded-full text-xs">Party</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2">Bộ trang trí tiệc</h3>
                            <p class="text-gray-600 text-sm mb-3">Set trang trí sinh nhật gồm bóng bay, banner và phụ kiện</p>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xl font-bold text-purple-600">349,000 VNĐ</span>
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">21% hoa hồng</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>👁️ 11,234 lượt xem</span>
                                <span>🛒 678 đã bán</span>
                            </div>
                        </div>
                    </div>
                </div>

                        <div class="text-center mt-12">
                            <button class="bg-gradient-to-r from-purple-400 to-pink-500 text-white px-8 py-3 rounded-full font-semibold hover:shadow-lg transition-all">
                                Xem thêm sản phẩm
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TikTok Services Promotion for Shop -->
        <section class="py-12 bg-gradient-to-br from-pink-50 to-purple-50">
            <div class="container mx-auto px-6">
                <div class="bg-gradient-to-br from-pink-50 to-purple-50 rounded-2xl shadow-lg p-8 border-2 border-pink-200">
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-400 to-purple-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl">🚀</span>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Tăng hiệu quả bán hàng TikTok</h2>
                        <p class="text-gray-600">Kênh TikTok chưa đủ follow để mở giỏ hàng hoặc live bán hàng?</p>
                    </div>
                    
                    <div class="grid md:grid-cols-3 gap-6 mb-8">
                        <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                            <div class="w-12 h-12 bg-pink-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                                <span class="text-xl">👥</span>
                            </div>
                            <h3 class="font-semibold text-gray-800 mb-2">Tăng Follow</h3>
                            <p class="text-gray-600 text-sm">Tăng nhanh số lượng follow để đủ điều kiện mở shop</p>
                        </div>
                        
                        <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                            <div class="w-12 h-12 bg-purple-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                                <span class="text-xl">❤️</span>
                            </div>
                            <h3 class="font-semibold text-gray-800 mb-2">Tăng Like & View</h3>
                            <p class="text-gray-600 text-sm">Tăng tương tác để video được đẩy mạnh hơn</p>
                        </div>
                        
                        <div class="text-center p-4 bg-white rounded-xl shadow-sm">
                            <div class="w-12 h-12 bg-blue-100 rounded-full mx-auto mb-3 flex items-center justify-center">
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
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-medium">Uy tín #1</span>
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
                        <a href="https://tangviewmxh.com/" target="_blank" class="inline-block bg-gradient-to-r from-pink-500 to-purple-600 text-white px-8 py-4 rounded-full font-semibold text-lg hover:shadow-lg transition-all transform hover:scale-105">
                            🚀 Truy cập TangViewMXH.com
                        </a>
                        <p class="text-gray-600 text-sm mt-3">Nhận ngay ưu đãi 20% cho khách hàng mới!</p>
                    </div>
                </div>
            </div>
        </section>
    </div>