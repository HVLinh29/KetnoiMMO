  <!-- Spa Detail Page -->
    <div id="spaDetailPage" class="hidden">
        <div class="container mx-auto px-4 py-8">
            <button onclick="showSpaList()"
                class="mb-6 flex items-center text-gray-600 hover:text-gray-800 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Quay lại danh sách
            </button>

            <div class="grid lg:grid-cols-4 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <!-- Image Gallery -->
                    <div class="mb-8">
                        <div class="grid grid-cols-4 gap-4">
                            <div class="col-span-3">
                                <div
                                    class="h-96 bg-gradient-to-br from-pink-200 to-orange-200 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-spa text-6xl text-pink-500"></i>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div
                                    class="h-28 bg-gradient-to-br from-pink-100 to-orange-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-leaf text-2xl text-green-500"></i>
                                </div>
                                <div
                                    class="h-28 bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-hands text-2xl text-purple-500"></i>
                                </div>
                                <div
                                    class="h-28 bg-gradient-to-br from-blue-100 to-cyan-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-water text-2xl text-blue-500"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="bg-white p-8 rounded-xl shadow-lg mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Mô tả chi tiết</h2>
                        <p class="text-gray-600 mb-6">
                            Luxury Spa & Wellness là một trong những spa hàng đầu tại Hà Nội, mang đến cho khách hàng những
                            trải nghiệm thư giãn và chăm sóc sức khỏe tuyệt vời nhất.
                            Với không gian sang trọng, hiện đại và đội ngũ chuyên viên giàu kinh nghiệm, chúng tôi cam kết
                            mang đến dịch vụ chất lượng cao nhất.
                        </p>
                        <p class="text-gray-600 mb-6">
                            Spa được trang bị đầy đủ các thiết bị hiện đại, sử dụng các sản phẩm chăm sóc da cao cấp từ các
                            thương hiệu nổi tiếng thế giới.
                            Không gian được thiết kế theo phong cách tối giản, tạo cảm giác thư thái và yên bình cho khách
                            hàng.
                        </p>

                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Tiện nghi nổi bật</h3>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <i class="fas fa-wifi text-green-500 mr-3"></i>
                                <span class="text-gray-600">WiFi miễn phí</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-car text-blue-500 mr-3"></i>
                                <span class="text-gray-600">Bãi đỗ xe miễn phí</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-coffee text-orange-500 mr-3"></i>
                                <span class="text-gray-600">Đồ uống miễn phí</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-snowflake text-cyan-500 mr-3"></i>
                                <span class="text-gray-600">Điều hòa không khí</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-music text-purple-500 mr-3"></i>
                                <span class="text-gray-600">Nhạc thư giãn</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-shield-alt text-red-500 mr-3"></i>
                                <span class="text-gray-600">An toàn & vệ sinh</span>
                            </div>
                        </div>
                    </div>

                    <!-- Service Price List -->
                    <div class="bg-white p-8 rounded-xl shadow-lg">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Bảng giá dịch vụ</h2>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Dịch vụ</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Thời gian</th>
                                        <th class="text-right py-3 px-4 font-semibold text-gray-700">Giá</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Massage toàn thân</td>
                                        <td class="py-3 px-4 text-gray-600">90 phút</td>
                                        <td class="py-3 px-4 text-right font-semibold text-pink-500">800.000đ</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Chăm sóc da mặt cơ bản</td>
                                        <td class="py-3 px-4 text-gray-600">60 phút</td>
                                        <td class="py-3 px-4 text-right font-semibold text-pink-500">500.000đ</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Chăm sóc da mặt cao cấp</td>
                                        <td class="py-3 px-4 text-gray-600">90 phút</td>
                                        <td class="py-3 px-4 text-right font-semibold text-pink-500">1.200.000đ</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Tắm trắng toàn thân</td>
                                        <td class="py-3 px-4 text-gray-600">120 phút</td>
                                        <td class="py-3 px-4 text-right font-semibold text-pink-500">1.500.000đ</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Gói couple massage</td>
                                        <td class="py-3 px-4 text-gray-600">90 phút</td>
                                        <td class="py-3 px-4 text-right font-semibold text-pink-500">1.400.000đ</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 text-gray-600">Liệu trình detox</td>
                                        <td class="py-3 px-4 text-gray-600">150 phút</td>
                                        <td class="py-3 px-4 text-right font-semibold text-pink-500">2.000.000đ</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Booking Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-xl shadow-lg sticky top-24">
                        <div class="mb-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Luxury Spa & Wellness</h3>
                            <div class="flex items-center text-yellow-500 mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="ml-2 text-gray-600">4.8 (124 đánh giá)</span>
                            </div>
                            <p class="text-gray-600 text-sm">123 Nguyễn Trãi, Thanh Xuân, Hà Nội</p>
                        </div>

                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Đặt lịch hẹn</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Chọn dịch vụ</label>
                                    <select
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                        <option>Massage toàn thân</option>
                                        <option>Chăm sóc da mặt</option>
                                        <option>Tắm trắng</option>
                                        <option>Gói couple</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Chọn ngày</label>
                                    <input type="date"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Chọn giờ</label>
                                    <select
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                        <option>09:00</option>
                                        <option>10:30</option>
                                        <option>14:00</option>
                                        <option>15:30</option>
                                        <option>17:00</option>
                                    </select>
                                </div>
                            </div>
                            <button onclick="openBookingModal('Luxury Spa & Wellness')"
                                class="w-full mt-4 bg-gradient-to-r from-pink-400 to-orange-400 text-white py-3 rounded-lg hover:shadow-lg transition-all">
                                Đặt lịch ngay
                            </button>
                        </div>

                        <div class="border-t pt-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Thông tin liên hệ</h4>
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <i class="fas fa-phone text-green-500 mr-3"></i>
                                    <span class="text-gray-600">0123 456 789</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-envelope text-blue-500 mr-3"></i>
                                    <span class="text-gray-600">info@luxuryspa.vn</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-orange-500 mr-3"></i>
                                    <span class="text-gray-600">8:00 - 22:00 hàng ngày</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt text-red-500 mr-3"></i>
                                    <span class="text-gray-600">123 Nguyễn Trãi, Thanh Xuân, Hà Nội</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>