    <!-- Dental List Page -->
    <div id="dentalListPage" class="hidden">
        <div class="bg-gradient-to-br from-blue-50 to-cyan-50 py-12">
            <div class="container mx-auto px-4">
                <h1 class="text-4xl font-bold text-gray-800 text-center mb-8">Tìm kiếm Nha Khoa</h1>

                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto mb-8">
                    <div class="relative">
                        <input type="text" placeholder="Nhập địa chỉ hoặc tên phòng khám..."
                            class="w-full px-6 py-4 pr-12 text-lg border border-gray-300 rounded-full focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-lg">
                        <button
                            class="absolute right-2 top-2 bg-gradient-to-r from-blue-400 to-cyan-400 text-white p-3 rounded-full hover:shadow-lg transition-all">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mx-auto px-4 py-8">
            <div class="grid lg:grid-cols-4 gap-8">
                <!-- Filter Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-xl shadow-lg sticky top-24">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">Bộ lọc</h3>

                        <!-- Location Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Địa điểm</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">Hà Nội</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">TP.HCM</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">Đà Nẵng</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">Hải Phòng</span>
                                </label>
                            </div>
                        </div>

                        <!-- Price Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Khoảng giá</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="dental-price" class="text-blue-500">
                                    <span class="ml-2 text-gray-600">Dưới 200k</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="dental-price" class="text-blue-500">
                                    <span class="ml-2 text-gray-600">200k - 500k</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="dental-price" class="text-blue-500">
                                    <span class="ml-2 text-gray-600">500k - 1tr</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="dental-price" class="text-blue-500">
                                    <span class="ml-2 text-gray-600">Trên 1tr</span>
                                </label>
                            </div>
                        </div>

                        <!-- Rating Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Đánh giá</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">5 sao</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">4 sao trở lên</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">3 sao trở lên</span>
                                </label>
                            </div>
                        </div>

                        <!-- Service Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Dịch vụ</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">Niềng răng</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">Tẩy trắng</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">Cấy ghép</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-blue-500 rounded">
                                    <span class="ml-2 text-gray-600">Nhổ răng</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dental List -->
                <div class="lg:col-span-3">
                    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                        <!-- Dental Card 1 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div class="h-48 bg-gradient-to-br from-blue-200 to-cyan-200 flex items-center justify-center">
                                <i class="fas fa-tooth text-4xl text-blue-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Nha Khoa Smile Care</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.9</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">123 Trần Hưng Đạo, Hoàn Kiếm, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Phòng khám nha khoa hiện đại với đội ngũ bác sĩ giàu
                                    kinh nghiệm và trang thiết bị tiên tiến.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Niềng
                                            răng</span>
                                        <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Tẩy
                                            trắng</span>
                                        <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Cấy
                                            ghép</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-blue-500">200.000đ - 15.000.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showDentalDetail(1)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Nha Khoa Smile Care')"
                                        class="flex-1 bg-gradient-to-r from-blue-400 to-cyan-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Dental Card 2 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div
                                class="h-48 bg-gradient-to-br from-green-200 to-teal-200 flex items-center justify-center">
                                <i class="fas fa-user-md text-4xl text-green-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Dental Excellence</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.7</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">456 Nguyễn Chí Thanh, Ba Đình, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Chuyên khoa nha tổng quát với dịch vụ toàn diện từ
                                    điều trị đến thẩm mỹ răng miệng.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Tổng
                                            quát</span>
                                        <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Thẩm
                                            mỹ</span>
                                        <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Điều
                                            trị</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-green-500">150.000đ - 8.000.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showDentalDetail(2)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Dental Excellence')"
                                        class="flex-1 bg-gradient-to-r from-green-400 to-teal-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Dental Card 3 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div
                                class="h-48 bg-gradient-to-br from-purple-200 to-indigo-200 flex items-center justify-center">
                                <i class="fas fa-star text-4xl text-purple-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Premium Dental Clinic</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.8</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">789 Lê Duẩn, Hai Bà Trưng, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Phòng khám nha khoa cao cấp với dịch vụ VIP và công
                                    nghệ nha khoa tiên tiến nhất.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-xs">VIP
                                            Care</span>
                                        <span
                                            class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-xs">Implant</span>
                                        <span
                                            class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-xs">Veneer</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-purple-500">500.000đ - 25.000.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showDentalDetail(3)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Premium Dental Clinic')"
                                        class="flex-1 bg-gradient-to-r from-purple-400 to-indigo-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Dental Card 4 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div
                                class="h-48 bg-gradient-to-br from-orange-200 to-red-200 flex items-center justify-center">
                                <i class="fas fa-child text-4xl text-orange-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Kids Dental Center</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.6</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">321 Phạm Hùng, Nam Từ Liêm, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Chuyên khoa nha khoa trẻ em với không gian thân thiện
                                    và đội ngũ bác sĩ chuyên về nhi khoa.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-orange-100 text-orange-600 px-2 py-1 rounded-full text-xs">Nhi
                                            khoa</span>
                                        <span class="bg-orange-100 text-orange-600 px-2 py-1 rounded-full text-xs">Phòng
                                            ngừa</span>
                                        <span class="bg-orange-100 text-orange-600 px-2 py-1 rounded-full text-xs">Điều
                                            trị</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-orange-500">100.000đ - 3.000.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showDentalDetail(4)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Kids Dental Center')"
                                        class="flex-1 bg-gradient-to-r from-orange-400 to-red-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Dental Card 5 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div class="h-48 bg-gradient-to-br from-teal-200 to-blue-200 flex items-center justify-center">
                                <i class="fas fa-microscope text-4xl text-teal-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Advanced Dental Tech</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.9</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">654 Cầu Giấy, Cầu Giấy, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Nha khoa công nghệ cao với máy móc hiện đại nhất và
                                    kỹ thuật điều trị tiên tiến.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-teal-100 text-teal-600 px-2 py-1 rounded-full text-xs">Laser</span>
                                        <span class="bg-teal-100 text-teal-600 px-2 py-1 rounded-full text-xs">3D
                                            Scan</span>
                                        <span
                                            class="bg-teal-100 text-teal-600 px-2 py-1 rounded-full text-xs">CAD/CAM</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-teal-500">300.000đ - 20.000.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showDentalDetail(5)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Advanced Dental Tech')"
                                        class="flex-1 bg-gradient-to-r from-teal-400 to-blue-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Dental Card 6 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div class="h-48 bg-gradient-to-br from-pink-200 to-rose-200 flex items-center justify-center">
                                <i class="fas fa-heart text-4xl text-pink-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Family Dental Care</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.5</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">987 Tây Sơn, Đống Đa, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Nha khoa gia đình với dịch vụ chăm sóc toàn diện cho
                                    mọi lứa tuổi trong không gian ấm cúng.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">Gia
                                            đình</span>
                                        <span class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">Tư
                                            vấn</span>
                                        <span class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">Chăm
                                            sóc</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-pink-500">120.000đ - 5.000.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showDentalDetail(6)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Family Dental Care')"
                                        class="flex-1 bg-gradient-to-r from-pink-400 to-rose-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Load More Button -->
                    <div class="text-center">
                        <button
                            class="bg-gradient-to-r from-blue-400 to-cyan-400 text-white px-8 py-3 rounded-full hover:shadow-lg transition-all">
                            <i class="fas fa-plus mr-2"></i>Xem thêm nha khoa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>