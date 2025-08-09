@extends('layout')
@section('main')
    <!-- Home Page -->
    <div id="homePage">
        <!-- Hero Banner -->
        <section class="bg-gradient-to-br from-orange-100 via-pink-50 to-purple-100 py-20">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-5xl md:text-6xl font-bold text-gray-800 mb-6">
                    Kết nối sức khỏe <br>
                    <span class="bg-gradient-to-r from-orange-500 to-pink-500 bg-clip-text text-transparent">& sắc đẹp</span>
                </h1>
                <div class="max-w-4xl mx-auto mb-8">
                    <p class="text-xl text-gray-700 mb-4">
                        🌟 Nền tảng kết nối hàng đầu Việt Nam
                    </p>
                    <p class="text-lg text-gray-600 mb-6">
                        Tìm kiếm spa & nha khoa uy tín gần bạn nhất • Khám phá cơ hội kinh doanh affiliate hấp dẫn • Kết nối
                        với hàng nghìn đối tác chất lượng
                    </p>
                    <div class="grid md:grid-cols-3 gap-6 mt-8">
                        <div class="bg-white/70 backdrop-blur-sm p-4 rounded-xl shadow-sm">
                            <i class="fas fa-spa text-pink-500 text-2xl mb-2"></i>
                            <h3 class="font-semibold text-gray-800">250+ Spa</h3>
                            <p class="text-sm text-gray-600">Uy tín toàn quốc</p>
                        </div>
                        <div class="bg-white/70 backdrop-blur-sm p-4 rounded-xl shadow-sm">
                            <i class="fas fa-tooth text-blue-500 text-2xl mb-2"></i>
                            <h3 class="font-semibold text-gray-800">180+ Nha khoa</h3>
                            <p class="text-sm text-gray-600">Chuyên nghiệp</p>
                        </div>
                        <div class="bg-white/70 backdrop-blur-sm p-4 rounded-xl shadow-sm">
                            <i class="fas fa-handshake text-orange-500 text-2xl mb-2"></i>
                            <h3 class="font-semibold text-gray-800">5000+ Sản phẩm</h3>
                            <p class="text-sm text-gray-600">Affiliate hấp dẫn</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Spa Section -->
        <section id="spa" class="py-20 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Dịch vụ Spa</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Tìm kiếm và kết nối với những spa uy tín nhất gần bạn
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-12 items-center mb-12">
                    <div class="text-center">
                        <div class="w-64 h-64 mx-auto mb-6 rounded-full overflow-hidden shadow-2xl">
                            <div
                                class="w-full h-full bg-gradient-to-br from-pink-200 to-orange-200 flex items-center justify-center">
                                <i class="fas fa-spa text-6xl text-pink-500"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Chuyên gia spa hàng đầu</h3>
                        <p class="text-gray-600">Đội ngũ chuyên viên giàu kinh nghiệm</p>
                    </div>

                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Đối tác spa uy tín</h3>
                        <div class="grid grid-cols-2 gap-4 mb-8">
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-leaf text-green-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Spa Thiên Nhiên</h4>
                                <p class="text-sm text-gray-600">Liệu pháp tự nhiên</p>
                            </div>
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-gem text-purple-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Luxury Spa</h4>
                                <p class="text-sm text-gray-600">Dịch vụ cao cấp</p>
                            </div>
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-hands text-blue-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Massage Therapy</h4>
                                <p class="text-sm text-gray-600">Thư giãn toàn diện</p>
                            </div>
                            <div class="service-card p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-user-friends text-pink-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Couple Spa</h4>
                                <p class="text-sm text-gray-600">Dành cho cặp đôi</p>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6">
                            Chúng tôi kết nối bạn với những spa uy tín nhất, cung cấp dịch vụ chăm sóc sức khỏe và sắc đẹp
                            chuyên nghiệp.
                            Từ massage thư giãn đến các liệu pháp làm đẹp hiện đại.
                        </p>
                        <button onclick="showSpaList()"
                            class="bg-gradient-to-r from-pink-400 to-orange-400 text-white px-8 py-3 rounded-full hover:shadow-lg transition-all">
                            <i class="fas fa-search mr-2"></i>Tìm spa gần bạn
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dental Section -->
        <section id="dental" class="py-20 bg-gradient-to-br from-blue-50 to-cyan-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Dịch vụ Nha Khoa</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Kết nối với các phòng khám nha khoa uy tín và chuyên
                        nghiệp</p>
                </div>

                <div class="grid md:grid-cols-2 gap-12 items-center mb-12">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Phòng khám đối tác</h3>
                        <div class="grid grid-cols-2 gap-4 mb-8">
                            <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-tooth text-blue-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Nha Khoa Smile</h4>
                                <p class="text-sm text-gray-600">Chuyên niềng răng</p>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-user-md text-green-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Dental Care</h4>
                                <p class="text-sm text-gray-600">Tổng quát nha khoa</p>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-star text-yellow-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Premium Dental</h4>
                                <p class="text-sm text-gray-600">Dịch vụ cao cấp</p>
                            </div>
                            <div class="bg-white p-4 rounded-xl shadow-md card-hover">
                                <i class="fas fa-child text-purple-500 text-2xl mb-2"></i>
                                <h4 class="font-semibold text-gray-800">Kids Dental</h4>
                                <p class="text-sm text-gray-600">Nha khoa trẻ em</p>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6">
                            Mạng lưới phòng khám nha khoa uy tín với đội ngũ bác sĩ giàu kinh nghiệm,
                            trang thiết bị hiện đại và dịch vụ chăm sóc răng miệng toàn diện.
                        </p>
                        <button onclick="showDentalList()"
                            class="bg-gradient-to-r from-blue-400 to-cyan-400 text-white px-8 py-3 rounded-full hover:shadow-lg transition-all">
                            <i class="fas fa-search mr-2"></i>Tìm nha khoa gần bạn
                        </button>
                    </div>

                    <div class="text-center">
                        <div class="w-64 h-64 mx-auto mb-6 rounded-full overflow-hidden shadow-2xl">
                            <div
                                class="w-full h-full bg-gradient-to-br from-blue-200 to-cyan-200 flex items-center justify-center">
                                <i class="fas fa-user-md text-6xl text-blue-500"></i>
                            </div>
                        </div>
                        <h3 class="text-2xl font-semibold text-gray-800 mb-2">Bác sĩ chuyên khoa</h3>
                        <p class="text-gray-600">Đội ngũ bác sĩ nha khoa hàng đầu</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Affiliate Section -->
        <section id="affiliate" class="py-20 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Affiliate Marketing</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Khám phá cơ hội kinh doanh với các sản phẩm chất
                        lượng cao</p>
                </div>

                <div class="overflow-hidden mb-12">
                    <div class="flex space-x-6 animate-scroll">
                        <div
                            class="bg-gradient-to-br from-pink-50 to-rose-50 p-6 rounded-xl shadow-md card-hover text-center min-w-[280px]">
                            <i class="fas fa-tshirt text-pink-500 text-3xl mb-4"></i>
                            <h4 class="font-semibold text-gray-800 mb-2">Thời trang</h4>
                            <p class="text-sm text-gray-600 mb-4">Quần áo, phụ kiện</p>
                            <span class="text-pink-500 font-semibold">15-25% hoa hồng</span>
                        </div>

                        <div
                            class="bg-gradient-to-br from-purple-50 to-indigo-50 p-6 rounded-xl shadow-md card-hover text-center min-w-[280px]">
                            <i class="fas fa-lipstick text-purple-500 text-3xl mb-4"></i>
                            <h4 class="font-semibold text-gray-800 mb-2">Mỹ phẩm</h4>
                            <p class="text-sm text-gray-600 mb-4">Son, kem dưỡng</p>
                            <span class="text-purple-500 font-semibold">20-30% hoa hồng</span>
                        </div>

                        <div
                            class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-xl shadow-md card-hover text-center min-w-[280px]">
                            <i class="fas fa-dumbbell text-green-500 text-3xl mb-4"></i>
                            <h4 class="font-semibold text-gray-800 mb-2">Sức khỏe</h4>
                            <p class="text-sm text-gray-600 mb-4">Thực phẩm chức năng</p>
                            <span class="text-green-500 font-semibold">10-20% hoa hồng</span>
                        </div>

                        <div
                            class="bg-gradient-to-br from-orange-50 to-yellow-50 p-6 rounded-xl shadow-md card-hover text-center min-w-[280px]">
                            <i class="fas fa-mobile-alt text-orange-500 text-3xl mb-4"></i>
                            <h4 class="font-semibold text-gray-800 mb-2">Công nghệ</h4>
                            <p class="text-sm text-gray-600 mb-4">Điện thoại, laptop</p>
                            <span class="text-orange-500 font-semibold">5-15% hoa hồng</span>
                        </div>

                        <div
                            class="bg-gradient-to-br from-blue-50 to-cyan-50 p-6 rounded-xl shadow-md card-hover text-center min-w-[280px]">
                            <i class="fas fa-home text-blue-500 text-3xl mb-4"></i>
                            <h4 class="font-semibold text-gray-800 mb-2">Gia dụng</h4>
                            <p class="text-sm text-gray-600 mb-4">Đồ gia dụng, nội thất</p>
                            <span class="text-blue-500 font-semibold">8-18% hoa hồng</span>
                        </div>

                        <div
                            class="bg-gradient-to-br from-red-50 to-pink-50 p-6 rounded-xl shadow-md card-hover text-center min-w-[280px]">
                            <i class="fas fa-utensils text-red-500 text-3xl mb-4"></i>
                            <h4 class="font-semibold text-gray-800 mb-2">Thực phẩm</h4>
                            <p class="text-sm text-gray-600 mb-4">Đồ ăn, thức uống</p>
                            <span class="text-red-500 font-semibold">12-22% hoa hồng</span>
                        </div>

                        <div
                            class="bg-gradient-to-br from-yellow-50 to-orange-50 p-6 rounded-xl shadow-md card-hover text-center min-w-[280px]">
                            <i class="fas fa-book text-yellow-600 text-3xl mb-4"></i>
                            <h4 class="font-semibold text-gray-800 mb-2">Giáo dục</h4>
                            <p class="text-sm text-gray-600 mb-4">Khóa học, sách</p>
                            <span class="text-yellow-600 font-semibold">25-40% hoa hồng</span>
                        </div>

                        <div
                            class="bg-gradient-to-br from-indigo-50 to-purple-50 p-6 rounded-xl shadow-md card-hover text-center min-w-[280px]">
                            <i class="fas fa-gamepad text-indigo-500 text-3xl mb-4"></i>
                            <h4 class="font-semibold text-gray-800 mb-2">Giải trí</h4>
                            <p class="text-sm text-gray-600 mb-4">Game, phim, nhạc</p>
                            <span class="text-indigo-500 font-semibold">10-30% hoa hồng</span>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <p class="text-gray-600 mb-6 max-w-3xl mx-auto">
                        Tham gia mạng lưới affiliate marketing của chúng tôi để kiếm thu nhập thụ động.
                        Chúng tôi cung cấp đa dạng sản phẩm chất lượng với mức hoa hồng hấp dẫn.
                    </p>
                    <button onclick="window.location.href='{{ url('/san-pham') }}'"
                        class="bg-gradient-to-r from-orange-400 to-yellow-400 text-white px-8 py-3 rounded-full hover:shadow-lg transition-all">
                        <i class="fas fa-eye mr-2"></i> Xem tất cả sản phẩm
                    </button>

                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Thống kê ấn tượng</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Những con số chứng minh sự tin tưởng và phát triển
                        vượt bậc của BeautyHealth</p>
                </div>

                <div class="grid md:grid-cols-4 gap-8 text-center">
                    <div class="bg-gradient-to-br from-orange-50 to-pink-50 p-8 rounded-xl shadow-sm card-hover">
                        <div class="counter text-orange-500" id="customers">0</div>
                        <p class="text-lg font-medium text-gray-700">Khách hàng tin tưởng</p>
                        <p class="text-sm text-gray-500 mt-2">Đã sử dụng dịch vụ</p>
                    </div>
                    <div class="bg-gradient-to-br from-pink-50 to-purple-50 p-8 rounded-xl shadow-sm card-hover">
                        <div class="counter text-pink-500" id="spas">0</div>
                        <p class="text-lg font-medium text-gray-700">Spa đối tác</p>
                        <p class="text-sm text-gray-500 mt-2">Trên toàn quốc</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-8 rounded-xl shadow-sm card-hover">
                        <div class="counter text-blue-500" id="dentals">0</div>
                        <p class="text-lg font-medium text-gray-700">Phòng khám nha khoa</p>
                        <p class="text-sm text-gray-500 mt-2">Chuyên nghiệp</p>
                    </div>
                    <div class="bg-gradient-to-br from-yellow-50 to-orange-50 p-8 rounded-xl shadow-sm card-hover">
                        <div class="counter text-yellow-600" id="products">0</div>
                        <p class="text-lg font-medium text-gray-700">Sản phẩm affiliate</p>
                        <p class="text-sm text-gray-500 mt-2">Đa dạng danh mục</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Partner Registration -->
        <section id="partner" class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">Đăng ký đối tác</h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">Tham gia mạng lưới đối tác của chúng tôi và phát
                        triển kinh doanh</p>
                </div>

                <div class="max-w-4xl mx-auto">
                    <div class="grid md:grid-cols-3 gap-8 mb-12">
                        <div class="bg-white p-8 rounded-xl shadow-lg text-center card-hover">
                            <i class="fas fa-spa text-pink-500 text-4xl mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Đối tác Spa</h3>
                            <p class="text-gray-600 mb-6">Đăng ký spa của bạn để tiếp cận thêm khách hàng</p>
                            <button
                                class="bg-pink-500 text-white px-6 py-2 rounded-full hover:bg-pink-600 transition-colors"
                                onclick="openPartnerForm('spa')">
                                Đăng ký ngay
                            </button>
                        </div>

                        <div class="bg-white p-8 rounded-xl shadow-lg text-center card-hover">
                            <i class="fas fa-tooth text-blue-500 text-4xl mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Đối tác Nha khoa</h3>
                            <p class="text-gray-600 mb-6">Kết nối phòng khám với bệnh nhân tiềm năng</p>
                            <button
                                class="bg-blue-500 text-white px-6 py-2 rounded-full hover:bg-blue-600 transition-colors"
                                onclick="openPartnerForm('dental')">
                                Đăng ký ngay
                            </button>
                        </div>

                        <div class="bg-white p-8 rounded-xl shadow-lg text-center card-hover">
                            <i class="fas fa-handshake text-orange-500 text-4xl mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Đối tác Affiliate</h3>
                            <p class="text-gray-600 mb-6">Chia sẻ sản phẩm và nhận hoa hồng hấp dẫn</p>
                            <button
                                class="bg-orange-500 text-white px-6 py-2 rounded-full hover:bg-orange-600 transition-colors"
                                onclick="openPartnerForm('affiliate')">
                                Đăng ký ngay
                            </button>
                        </div>
                    </div>

                    <!-- Partner Registration Form -->
                    <div id="partnerForm" class="bg-white p-8 rounded-xl shadow-lg hidden">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6 text-center">Đăng ký đối tác</h3>
                        <form class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Loại đối tác</label>
                                <select id="partnerType"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                    <option value="">Chọn loại đối tác</option>
                                    <option value="spa">Spa</option>
                                    <option value="dental">Nha khoa</option>
                                    <option value="affiliate">Affiliate</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Email liên hệ</label>
                                <input type="email"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                    placeholder="email@example.com">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Tên doanh nghiệp/Cá nhân</label>
                                <input type="text"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                    placeholder="Tên của bạn">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Số điện thoại</label>
                                <input type="tel"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                    placeholder="0123456789">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Địa chỉ</label>
                                <input type="text"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                    placeholder="Địa chỉ chi tiết">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-gray-700 font-medium mb-2">Mô tả dịch vụ/sản phẩm</label>
                                <textarea rows="4"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                                    placeholder="Mô tả chi tiết về dịch vụ hoặc sản phẩm của bạn"></textarea>
                            </div>

                            <div class="md:col-span-2 text-center">
                                <button type="submit"
                                    class="bg-gradient-to-r from-orange-400 to-pink-400 text-white px-12 py-4 rounded-full font-semibold hover:shadow-lg transition-all">
                                    Gửi đăng ký
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @include('pages.spalist');
    @include('pages.dentalist');

    @include('pages.spadetail');
    @include('pages.dentaldetail');

@endsection
