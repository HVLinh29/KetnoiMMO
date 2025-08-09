    <!-- Dental Detail Page -->
    <div id="dentalDetailPage" class="hidden">
        <div class="container mx-auto px-4 py-8">
            <button onclick="showDentalList()"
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
                                    class="h-96 bg-gradient-to-br from-blue-200 to-cyan-200 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-tooth text-6xl text-blue-500"></i>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div
                                    class="h-28 bg-gradient-to-br from-blue-100 to-cyan-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-user-md text-2xl text-green-500"></i>
                                </div>
                                <div
                                    class="h-28 bg-gradient-to-br from-green-100 to-teal-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-microscope text-2xl text-purple-500"></i>
                                </div>
                                <div
                                    class="h-28 bg-gradient-to-br from-purple-100 to-indigo-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-star text-2xl text-yellow-500"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="bg-white p-8 rounded-xl shadow-lg mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-4">Mô tả chi tiết</h2>
                        <p class="text-gray-600 mb-6">
                            Nha Khoa Smile Care là phòng khám nha khoa hàng đầu tại Hà Nội với hơn 15 năm kinh nghiệm trong
                            lĩnh vực chăm sóc răng miệng.
                            Chúng tôi tự hào mang đến cho khách hàng những dịch vụ nha khoa chất lượng cao với đội ngũ bác
                            sĩ giàu kinh nghiệm và trang thiết bị hiện đại.
                        </p>
                        <p class="text-gray-600 mb-6">
                            Phòng khám được trang bị đầy đủ các thiết bị nha khoa tiên tiến nhất, tuân thủ nghiêm ngặt các
                            quy trình vệ sinh và an toàn y tế.
                            Không gian phòng khám được thiết kế hiện đại, thoáng mát và thân thiện, tạo cảm giác thoải mái
                            cho bệnh nhân.
                        </p>

                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Tiện nghi nổi bật</h3>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="flex items-center">
                                <i class="fas fa-microscope text-blue-500 mr-3"></i>
                                <span class="text-gray-600">Thiết bị hiện đại</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-shield-alt text-green-500 mr-3"></i>
                                <span class="text-gray-600">Vệ sinh an toàn</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-user-md text-purple-500 mr-3"></i>
                                <span class="text-gray-600">Bác sĩ chuyên khoa</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-car text-orange-500 mr-3"></i>
                                <span class="text-gray-600">Bãi đỗ xe rộng rãi</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-wifi text-cyan-500 mr-3"></i>
                                <span class="text-gray-600">WiFi miễn phí</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-coffee text-yellow-500 mr-3"></i>
                                <span class="text-gray-600">Khu vực chờ thoải mái</span>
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
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Mô tả</th>
                                        <th class="text-right py-3 px-4 font-semibold text-gray-700">Giá</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Khám tổng quát</td>
                                        <td class="py-3 px-4 text-gray-600">Kiểm tra răng miệng toàn diện</td>
                                        <td class="py-3 px-4 text-right font-semibold text-blue-500">200.000đ</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Lấy cao răng</td>
                                        <td class="py-3 px-4 text-gray-600">Vệ sinh răng miệng cơ bản</td>
                                        <td class="py-3 px-4 text-right font-semibold text-blue-500">300.000đ</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Tẩy trắng răng</td>
                                        <td class="py-3 px-4 text-gray-600">Làm trắng răng công nghệ Laser</td>
                                        <td class="py-3 px-4 text-right font-semibold text-blue-500">2.500.000đ</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Trám răng</td>
                                        <td class="py-3 px-4 text-gray-600">Trám răng composite</td>
                                        <td class="py-3 px-4 text-right font-semibold text-blue-500">500.000đ</td>
                                    </tr>
                                    <tr class="border-b border-gray-100">
                                        <td class="py-3 px-4 text-gray-600">Niềng răng</td>
                                        <td class="py-3 px-4 text-gray-600">Niềng răng kim loại/trong suốt</td>
                                        <td class="py-3 px-4 text-right font-semibold text-blue-500">15.000.000đ</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 text-gray-600">Cấy ghép Implant</td>
                                        <td class="py-3 px-4 text-gray-600">Cấy ghép răng titan cao cấp</td>
                                        <td class="py-3 px-4 text-right font-semibold text-blue-500">25.000.000đ</td>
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
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Nha Khoa Smile Care</h3>
                            <div class="flex items-center text-yellow-500 mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="ml-2 text-gray-600">4.9 (89 đánh giá)</span>
                            </div>
                            <p class="text-gray-600 text-sm">123 Trần Hưng Đạo, Hoàn Kiếm, Hà Nội</p>
                        </div>

                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Đặt lịch khám</h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Chọn dịch vụ</label>
                                    <select
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option>Khám tổng quát</option>
                                        <option>Lấy cao răng</option>
                                        <option>Tẩy trắng răng</option>
                                        <option>Niềng răng</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Chọn ngày</label>
                                    <input type="date"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Chọn giờ</label>
                                    <select
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option>08:00</option>
                                        <option>09:30</option>
                                        <option>14:00</option>
                                        <option>15:30</option>
                                        <option>17:00</option>
                                    </select>
                                </div>
                            </div>
                            <button onclick="openBookingModal('Nha Khoa Smile Care')"
                                class="w-full mt-4 bg-gradient-to-r from-blue-400 to-cyan-400 text-white py-3 rounded-lg hover:shadow-lg transition-all">
                                Đặt lịch ngay
                            </button>
                        </div>

                        <div class="border-t pt-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Thông tin liên hệ</h4>
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <i class="fas fa-phone text-green-500 mr-3"></i>
                                    <span class="text-gray-600">0987 654 321</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-envelope text-blue-500 mr-3"></i>
                                    <span class="text-gray-600">info@smilecare.vn</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-orange-500 mr-3"></i>
                                    <span class="text-gray-600">8:00 - 20:00 (T2-T7)</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt text-red-500 mr-3"></i>
                                    <span class="text-gray-600">123 Trần Hưng Đạo, Hoàn Kiếm, Hà Nội</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>