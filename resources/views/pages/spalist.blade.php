   <!-- Spa List Page -->
    <div id="spaListPage" class="hidden">
        <div class="bg-gradient-to-br from-pink-50 to-orange-50 py-12">
            <div class="container mx-auto px-4">
                <h1 class="text-4xl font-bold text-gray-800 text-center mb-8">Tìm kiếm Spa</h1>

                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto mb-8">
                    <div class="relative">
                        <input type="text" placeholder="Nhập địa chỉ hoặc tên spa..."
                            class="w-full px-6 py-4 pr-12 text-lg border border-gray-300 rounded-full focus:ring-2 focus:ring-pink-500 focus:border-transparent shadow-lg">
                        <button
                            class="absolute right-2 top-2 bg-gradient-to-r from-pink-400 to-orange-400 text-white p-3 rounded-full hover:shadow-lg transition-all">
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
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">Hà Nội</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">TP.HCM</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">Đà Nẵng</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">Hải Phòng</span>
                                </label>
                            </div>
                        </div>

                        <!-- Price Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Khoảng giá</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="text-pink-500">
                                    <span class="ml-2 text-gray-600">Dưới 500k</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="text-pink-500">
                                    <span class="ml-2 text-gray-600">500k - 1tr</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="text-pink-500">
                                    <span class="ml-2 text-gray-600">1tr - 2tr</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="text-pink-500">
                                    <span class="ml-2 text-gray-600">Trên 2tr</span>
                                </label>
                            </div>
                        </div>

                        <!-- Rating Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Đánh giá</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">5 sao</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">4 sao trở lên</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">3 sao trở lên</span>
                                </label>
                            </div>
                        </div>

                        <!-- Service Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Dịch vụ</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">Massage</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">Chăm sóc da</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">Tắm trắng</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="text-pink-500 rounded">
                                    <span class="ml-2 text-gray-600">Triệt lông</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Spa List -->
                <div class="lg:col-span-3">
                    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                        <!-- Spa Card 1 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div
                                class="h-48 bg-gradient-to-br from-pink-200 to-orange-200 flex items-center justify-center">
                                <i class="fas fa-spa text-4xl text-pink-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Luxury Spa & Wellness</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.8</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">123 Nguyễn Trãi, Thanh Xuân, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Spa cao cấp với dịch vụ massage thư giãn, chăm sóc da
                                    chuyên nghiệp và không gian sang trọng.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">Massage</span>
                                        <span class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">Chăm sóc
                                            da</span>
                                        <span class="bg-pink-100 text-pink-600 px-2 py-1 rounded-full text-xs">Tắm
                                            trắng</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-pink-500">500.000đ - 2.000.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showSpaDetail(1)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Luxury Spa & Wellness')"
                                        class="flex-1 bg-gradient-to-r from-pink-400 to-orange-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Spa Card 2 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div
                                class="h-48 bg-gradient-to-br from-green-200 to-blue-200 flex items-center justify-center">
                                <i class="fas fa-leaf text-4xl text-green-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Natural Spa Garden</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.6</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">456 Lê Văn Lương, Cầu Giấy, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Spa thiên nhiên với liệu pháp từ thảo dược, không
                                    gian xanh mát và dịch vụ thân thiện.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Thảo
                                            dược</span>
                                        <span
                                            class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Massage</span>
                                        <span
                                            class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">Detox</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-green-500">300.000đ - 1.500.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showSpaDetail(2)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Natural Spa Garden')"
                                        class="flex-1 bg-gradient-to-r from-green-400 to-blue-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Spa Card 3 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div
                                class="h-48 bg-gradient-to-br from-purple-200 to-pink-200 flex items-center justify-center">
                                <i class="fas fa-gem text-4xl text-purple-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Royal Beauty Spa</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.9</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">789 Hoàng Cầu, Đống Đa, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Spa hoàng gia với dịch vụ VIP, công nghệ hiện đại và
                                    đội ngũ chuyên gia hàng đầu.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-xs">VIP
                                            Treatment</span>
                                        <span
                                            class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-xs">Anti-aging</span>
                                        <span class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-xs">Luxury
                                            Care</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-purple-500">1.000.000đ - 5.000.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showSpaDetail(3)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Royal Beauty Spa')"
                                        class="flex-1 bg-gradient-to-r from-purple-400 to-pink-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Spa Card 4 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div class="h-48 bg-gradient-to-br from-blue-200 to-cyan-200 flex items-center justify-center">
                                <i class="fas fa-water text-4xl text-blue-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Aqua Wellness Spa</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.7</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">321 Trần Duy Hưng, Cầu Giấy, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Spa chuyên về liệu pháp nước, hydrotherapy và các
                                    dịch vụ thư giãn bằng nước khoáng.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Hydrotherapy</span>
                                        <span
                                            class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Jacuzzi</span>
                                        <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">Sauna</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-blue-500">400.000đ - 1.800.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showSpaDetail(4)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Aqua Wellness Spa')"
                                        class="flex-1 bg-gradient-to-r from-blue-400 to-cyan-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Spa Card 5 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div
                                class="h-48 bg-gradient-to-br from-yellow-200 to-orange-200 flex items-center justify-center">
                                <i class="fas fa-sun text-4xl text-yellow-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Golden Touch Spa</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.5</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">654 Giải Phóng, Hai Bà Trưng, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Spa chuyên về liệu pháp vàng 24k, chăm sóc da cao cấp
                                    và các dịch vụ làm đẹp hiện đại.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs">Vàng
                                            24k</span>
                                        <span
                                            class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs">Collagen</span>
                                        <span
                                            class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs">Botox</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-yellow-600">800.000đ - 3.000.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showSpaDetail(5)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Golden Touch Spa')"
                                        class="flex-1 bg-gradient-to-r from-yellow-400 to-orange-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Spa Card 6 -->
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                            <div
                                class="h-48 bg-gradient-to-br from-indigo-200 to-purple-200 flex items-center justify-center">
                                <i class="fas fa-hands text-4xl text-indigo-500"></i>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-bold text-gray-800">Zen Harmony Spa</h3>
                                    <div class="flex items-center text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <span class="ml-1 text-gray-600">4.8</span>
                                    </div>
                                </div>
                                <p class="text-gray-600 text-sm mb-3">987 Láng Hạ, Ba Đình, Hà Nội</p>
                                <p class="text-gray-600 text-sm mb-4">Spa phong cách Zen với không gian yên tĩnh, liệu pháp
                                    thiền định và massage thư giãn sâu.</p>

                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-700 mb-2">Dịch vụ:</h4>
                                    <div class="flex flex-wrap gap-1">
                                        <span class="bg-indigo-100 text-indigo-600 px-2 py-1 rounded-full text-xs">Thiền
                                            định</span>
                                        <span class="bg-indigo-100 text-indigo-600 px-2 py-1 rounded-full text-xs">Hot
                                            stone</span>
                                        <span
                                            class="bg-indigo-100 text-indigo-600 px-2 py-1 rounded-full text-xs">Aromatherapy</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <span class="text-lg font-bold text-indigo-500">350.000đ - 1.200.000đ</span>
                                </div>

                                <div class="flex gap-2">
                                    <button onclick="showSpaDetail(6)"
                                        class="flex-1 bg-gray-100 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-200 transition-colors">
                                        Chi tiết
                                    </button>
                                    <button onclick="openBookingModal('Zen Harmony Spa')"
                                        class="flex-1 bg-gradient-to-r from-indigo-400 to-purple-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all">
                                        Đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Load More Button -->
                    <div class="text-center">
                        <button
                            class="bg-gradient-to-r from-pink-400 to-orange-400 text-white px-8 py-3 rounded-full hover:shadow-lg transition-all">
                            <i class="fas fa-plus mr-2"></i>Xem thêm spa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>