 <!-- Product Detail Page -->
    <div id="productDetailPage" style="display: none;">
        <section class="bg-gradient-to-r from-purple-400 via-pink-400 to-rose-500 text-white py-16">
            <div class="container mx-auto px-6">
                <div class="flex items-center mb-6">
                    <button onclick="goBackToProducts()" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg mr-4 transition-all">
                        ← Quay lại
                    </button>
                    <h1 class="text-4xl font-bold">Bộ quà tặng Giáng Sinh cao cấp</h1>
                </div>
            </div>
        </section>

        <section class="py-12 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="grid lg:grid-cols-4 gap-8">
                    <!-- Left Column - Product Info -->
                    <div class="lg:col-span-3 space-y-8">
                        <!-- Product Images -->
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                            <!-- Main Image -->
                            <div class="h-96 bg-gradient-to-br from-red-200 to-green-200 flex items-center justify-center cursor-pointer">
                                <span class="text-8xl">🎁</span>
                            </div>
                            
                            <!-- Thumbnail Images -->
                            <div class="p-6">
                                <div class="grid grid-cols-5 gap-4 mb-4">
                                    <div class="h-20 bg-gradient-to-br from-red-200 to-green-200 rounded-lg flex items-center justify-center cursor-pointer hover:shadow-md transition-all border-2 border-purple-400">
                                        <span class="text-2xl">🎁</span>
                                    </div>
                                    <div class="h-20 bg-gradient-to-br from-purple-200 to-pink-200 rounded-lg flex items-center justify-center cursor-pointer hover:shadow-md transition-all">
                                        <span class="text-2xl">🕯️</span>
                                    </div>
                                    <div class="h-20 bg-gradient-to-br from-yellow-200 to-orange-200 rounded-lg flex items-center justify-center cursor-pointer hover:shadow-md transition-all">
                                        <span class="text-2xl">🍫</span>
                                    </div>
                                    <div class="h-20 bg-gradient-to-br from-blue-200 to-cyan-200 rounded-lg flex items-center justify-center cursor-pointer hover:shadow-md transition-all">
                                        <span class="text-2xl">🎀</span>
                                    </div>
                                    <div class="h-20 bg-gradient-to-br from-green-200 to-emerald-200 rounded-lg flex items-center justify-center cursor-pointer hover:shadow-md transition-all">
                                        <span class="text-2xl">📦</span>
                                    </div>
                                </div>
                                <p class="text-center text-gray-600 text-sm">Click vào hình ảnh để xem chi tiết • 5 hình ảnh sản phẩm</p>
                            </div>
                        </div>

                        <!-- Product Description -->
                        <div class="bg-white rounded-2xl shadow-lg p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-4">Mô tả sản phẩm</h2>
                            <div class="text-gray-600 leading-relaxed mb-6">
                                <p class="mb-4">Bộ quà tặng Giáng Sinh cao cấp được thiết kế đặc biệt cho mùa lễ hội. Bao gồm hộp quà sang trọng với nến thơm, chocolate premium và các phụ kiện trang trí.</p>
                                <p class="mb-4">Sản phẩm hoàn hảo để tặng người thân, bạn bè hoặc đối tác kinh doanh trong dịp Giáng Sinh và năm mới. Thiết kế tinh tế, chất lượng cao cấp.</p>
                                <p>Với mức giá hợp lý và chính sách đổi trả linh hoạt, đây là lựa chọn tuyệt vời cho những ai muốn gửi gắm tình cảm trong mùa lễ hội.</p>
                            </div>
                            
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-3">Thông tin chi tiết</h3>
                                    <ul class="space-y-2 text-gray-600">
                                        <li>• Kích thước hộp: 30x25x15cm</li>
                                        <li>• Chất liệu: Giấy cao cấp, nơ lụa</li>
                                        <li>• Nến thơm: 3 cây, hương vanilla</li>
                                        <li>• Chocolate: 200g chocolate Bỉ</li>
                                        <li>• Phụ kiện: Thiệp chúc mừng, sticker</li>
                                        <li>• Bảo quản: Nơi khô ráo, thoáng mát</li>
                                    </ul>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-3">Ưu điểm nổi bật</h3>
                                    <ul class="space-y-2 text-gray-600">
                                        <li>• Thiết kế sang trọng, ấn tượng</li>
                                        <li>• Sản phẩm chất lượng cao</li>
                                        <li>• Phù hợp làm quà tặng</li>
                                        <li>• Đóng gói cẩn thận, giao hàng nhanh</li>
                                        <li>• Giá cả hợp lý, cạnh tranh</li>
                                        <li>• Hỗ trợ tư vấn 24/7</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Product Videos -->
                        <div class="bg-white rounded-2xl shadow-lg p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Video sản phẩm</h2>
                            
                            <!-- Main Video -->
                            <div class="mb-8">
                                <div class="relative">
                                    <div class="h-80 bg-gradient-to-br from-red-200 to-green-200 rounded-lg flex items-center justify-center cursor-pointer hover:shadow-lg transition-all video-thumbnail">
                                        <div class="text-center">
                                            <div class="w-20 h-20 bg-white/90 rounded-full flex items-center justify-center mb-4 mx-auto shadow-lg">
                                                <span class="text-3xl">▶️</span>
                                            </div>
                                            <p class="text-gray-700 font-bold text-xl">Video giới thiệu chi tiết</p>
                                            <p class="text-gray-600">Thời lượng: 3:45 • 45K lượt xem</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Video Grid -->
                            <div class="grid md:grid-cols-3 gap-6">
                                <div class="relative">
                                    <div class="h-48 bg-gradient-to-br from-purple-200 to-pink-200 rounded-lg flex items-center justify-center cursor-pointer hover:shadow-lg transition-all video-thumbnail">
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-white/90 rounded-full flex items-center justify-center mb-2 mx-auto">
                                                <span class="text-lg">▶️</span>
                                            </div>
                                            <p class="text-gray-700 font-medium text-sm">Unboxing sản phẩm</p>
                                            <p class="text-gray-600 text-xs">1:30 • 12K view</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="relative">
                                    <div class="h-48 bg-gradient-to-br from-yellow-200 to-orange-200 rounded-lg flex items-center justify-center cursor-pointer hover:shadow-lg transition-all video-thumbnail">
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-white/90 rounded-full flex items-center justify-center mb-2 mx-auto">
                                                <span class="text-lg">▶️</span>
                                            </div>
                                            <p class="text-gray-700 font-medium text-sm">Hướng dẫn sử dụng</p>
                                            <p class="text-gray-600 text-xs">2:15 • 8K view</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="relative">
                                    <div class="h-48 bg-gradient-to-br from-blue-200 to-cyan-200 rounded-lg flex items-center justify-center cursor-pointer hover:shadow-lg transition-all video-thumbnail">
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-white/90 rounded-full flex items-center justify-center mb-2 mx-auto">
                                                <span class="text-lg">▶️</span>
                                            </div>
                                            <p class="text-gray-700 font-medium text-sm">Review khách hàng</p>
                                            <p class="text-gray-600 text-xs">4:20 • 25K view</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <p class="text-center text-gray-600 text-sm mt-4">Click vào video để xem • Tổng cộng 4 video sản phẩm</p>
                        </div>

                        <!-- Related Products -->
                        <div class="bg-white rounded-2xl shadow-lg p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Sản phẩm liên quan</h2>
                            
                            <div class="grid md:grid-cols-3 gap-6">
                                <!-- Related Product 1 -->
                                <div class="border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer">
                                    <div class="h-48 bg-gradient-to-br from-pink-200 to-red-200 flex items-center justify-center">
                                        <span class="text-5xl">🎀</span>
                                    </div>
                                    <div class="p-4">
                                        <div class="flex items-center mb-2">
                                            <span class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">Trang trí</span>
                                        </div>
                                        <h3 class="font-bold text-gray-800 mb-2">Nơ trang trí Giáng Sinh</h3>
                                        <p class="text-gray-600 text-sm mb-3">Nơ lụa cao cấp màu đỏ, hoàn hảo trang trí</p>
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-xl font-bold text-purple-600">199,000 VNĐ</span>
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">25% hoa hồng</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                                            <span>👁️ 15,234 lượt xem</span>
                                            <span>🔗 1,234 lượt lấy link</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="viewProductDetail(7)" class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all text-sm">Xem chi tiết</button>
                                            <button class="px-3 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all text-sm">Copy</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Related Product 2 -->
                                <div class="border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer">
                                    <div class="h-48 bg-gradient-to-br from-yellow-200 to-orange-200 flex items-center justify-center">
                                        <span class="text-5xl">🕯️</span>
                                    </div>
                                    <div class="p-4">
                                        <div class="flex items-center mb-2">
                                            <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs">Nến thơm</span>
                                        </div>
                                        <h3 class="font-bold text-gray-800 mb-2">Nến thơm cao cấp</h3>
                                        <p class="text-gray-600 text-sm mb-3">Nến sáp đậu nành hương vanilla, cháy đều 40h</p>
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-xl font-bold text-purple-600">299,000 VNĐ</span>
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">22% hoa hồng</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                                            <span>👁️ 12,567 lượt xem</span>
                                            <span>🔗 892 lượt lấy link</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="viewProductDetail(8)" class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all text-sm">Xem chi tiết</button>
                                            <button class="px-3 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all text-sm">Copy</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Related Product 3 -->
                                <div class="border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg transition-all cursor-pointer">
                                    <div class="h-48 bg-gradient-to-br from-green-200 to-emerald-200 flex items-center justify-center">
                                        <span class="text-5xl">🍫</span>
                                    </div>
                                    <div class="p-4">
                                        <div class="flex items-center mb-2">
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Chocolate</span>
                                        </div>
                                        <h3 class="font-bold text-gray-800 mb-2">Chocolate Bỉ premium</h3>
                                        <p class="text-gray-600 text-sm mb-3">Chocolate đen 70% cacao nhập khẩu từ Bỉ</p>
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-xl font-bold text-purple-600">399,000 VNĐ</span>
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-sm">20% hoa hồng</span>
                                        </div>
                                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                                            <span>👁️ 18,456 lượt xem</span>
                                            <span>🔗 2,567 lượt lấy link</span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button onclick="viewProductDetail(9)" class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all text-sm">Xem chi tiết</button>
                                            <button class="px-3 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all text-sm">Copy</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Shop Owner Info -->
                        <div class="bg-white rounded-2xl shadow-lg p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Thông tin chủ shop</h2>
                            
                            <div class="flex items-start mb-6">
                                <div class="w-20 h-20 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full flex items-center justify-center text-white text-2xl font-bold mr-6 flex-shrink-0">
                                    GH
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-800 mb-2">Gift House Store</h3>
                                    <p class="text-gray-600 mb-3">Chuyên cung cấp quà tặng cao cấp và độc đáo cho mọi dịp đặc biệt. Với hơn 5 năm kinh nghiệm trong lĩnh vực quà tặng, chúng tôi cam kết mang đến những sản phẩm chất lượng nhất với giá cả hợp lý. Mỗi món quà đều được chọn lọc kỹ càng và đóng gói tỉ mỉ để tạo nên những khoảnh khắc đáng nhớ.</p>
                                    
                                    <div class="flex items-center mb-4">
                                        <span class="text-yellow-400 text-lg mr-2">⭐⭐⭐⭐⭐</span>
                                        <span class="text-gray-600">4.8 (2.3k đánh giá)</span>
                                        <span class="mx-3 text-gray-400">•</span>
                                        <span class="text-gray-600">👥 15.2k người theo dõi</span>
                                    </div>
                                    
                                    <div class="grid grid-cols-3 gap-4 mb-6">
                                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                                            <p class="text-2xl font-bold text-purple-600">156</p>
                                            <p class="text-gray-600 text-sm">Sản phẩm</p>
                                        </div>
                                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                                            <p class="text-2xl font-bold text-green-600">12.5k</p>
                                            <p class="text-gray-600 text-sm">Đã bán</p>
                                        </div>
                                        <div class="text-center p-3 bg-gray-50 rounded-lg">
                                            <p class="text-2xl font-bold text-blue-600">98%</p>
                                            <p class="text-gray-600 text-sm">Phản hồi</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-3">
                                        <button onclick="viewShopProfile(1)" class="bg-gradient-to-r from-blue-400 to-purple-500 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                                            🏪 Xem gian hàng
                                        </button>
                                        <button class="border border-gray-300 text-gray-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50 transition-all">
                                            💬 Chat ngay
                                        </button>
                                        <button class="border border-gray-300 text-gray-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50 transition-all">
                                            ➕ Theo dõi
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="border-t border-gray-200 pt-6">
                                <h4 class="font-semibold text-gray-800 mb-3">Chính sách shop</h4>
                                <div class="grid md:grid-cols-2 gap-4 text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <span class="text-green-500 mr-2">✓</span>
                                        <span>Đổi trả trong 7 ngày</span>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="text-green-500 mr-2">✓</span>
                                        <span>Miễn phí vận chuyển từ 500k</span>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="text-green-500 mr-2">✓</span>
                                        <span>Hỗ trợ 24/7</span>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="text-green-500 mr-2">✓</span>
                                        <span>Đóng gói quà miễn phí</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TikTok Services Promotion -->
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

                    <!-- Right Column - Product Actions -->
                    <div class="lg:col-span-1">

                        <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-24">
                            <div class="mb-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-2">Bộ quà tặng Giáng Sinh cao cấp</h3>
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-3xl font-bold text-purple-600">599,000 VNĐ</span>
                                </div>
                                <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-green-700 font-semibold">Hoa hồng của bạn:</span>
                                        <span class="text-green-600 font-bold text-lg">179,700 VNĐ</span>
                                    </div>
                                    <p class="text-green-600 text-sm mt-1">30% trên mỗi đơn hàng</p>
                                </div>
                            </div>
                            
                            <div class="space-y-4">
                                <button class="w-full bg-gradient-to-r from-purple-400 to-pink-500 text-white py-4 rounded-lg font-semibold text-lg hover:shadow-lg transition-all">
                                    Lấy link tiếp thị
                                </button>
                                <button class="w-full border-2 border-purple-400 text-purple-600 py-4 rounded-lg font-semibold hover:bg-purple-50 transition-all">
                                    Copy link
                                </button>
                            </div>
                            
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <h4 class="font-semibold text-gray-800 mb-3">Thống kê</h4>
                                <div class="space-y-2 text-gray-600">
                                    <p class="flex justify-between"><span>Lượt xem sản phẩm:</span> <span>28,456</span></p>
                                    <p class="flex justify-between"><span>Lượt lấy link:</span> <span>3,567</span></p>
                                    <p class="flex justify-between"><span>Tỷ lệ chuyển đổi:</span> <span class="text-green-600">12.5%</span></p>
                                </div>
                            </div>
                            
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <h4 class="font-semibold text-gray-800 mb-3">Hỗ trợ marketing</h4>
                                <div class="space-y-2">
                                    <button class="w-full text-left px-4 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">📱 Banner quảng cáo</button>
                                    <button class="w-full text-left px-4 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">📝 Nội dung mẫu</button>
                                    <button class="w-full text-left px-4 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">📊 Báo cáo chi tiết</button>
                                    <button class="w-full text-left px-4 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">🎥 Video marketing</button>
                                </div>
                            </div>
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