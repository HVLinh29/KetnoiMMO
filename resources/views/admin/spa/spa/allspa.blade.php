
@extends('admin_spa')

@section('main_spa')
  <script>
    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            toastr.error("{{ $error }}");
        @endforeach
    @endif
</script>
<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
            <div class="flex items-center space-x-4">
                <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-3 rounded-xl">
                    <i class="fas fa-spa text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                        Danh sách Spa
                    </h1>
                    <p class="text-gray-500 mt-1">Quản lý thông tin các cơ sở spa</p>
                </div>
            </div>
            <a href="{{ route('adminspa.addspa') }}" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i>
                Thêm Spa
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-pink-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Tổng số Spa</p>
                    <p class="text-3xl font-bold text-gray-800">3</p>
                </div>
                <div class="bg-pink-100 p-3 rounded-xl">
                    <i class="fas fa-building text-pink-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-green-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Đang hoạt động</p>
                    <p class="text-3xl font-bold text-green-600">2</p>
                </div>
                <div class="bg-green-100 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-orange-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Tạm đóng</p>
                    <p class="text-3xl font-bold text-orange-600">1</p>
                </div>
                <div class="bg-orange-100 p-3 rounded-xl">
                    <i class="fas fa-pause-circle text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-indigo-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Tổng dịch vụ</p>
                    <p class="text-3xl font-bold text-gray-800">24</p>
                </div>
                <div class="bg-indigo-100 p-3 rounded-xl">
                    <i class="fas fa-concierge-bell text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-pink-100 mb-8">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Tìm kiếm spa..." class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                </div>
            </div>
            <select class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                <option value="">Tất cả trạng thái</option>
                <option value="active">Đang hoạt động</option>
                <option value="closed">Tạm đóng</option>
            </select>
        </div>
    </div>

    <!-- Spa Cards -->
    <div class="space-y-8">
        <!-- First Row - 2 Spas -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Spa Card 1 -->
            <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <!-- Spa Image -->
                <div class="relative h-64 bg-gradient-to-r from-pink-400 to-purple-500">
                    <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Luxury Spa" class="w-full h-full object-cover">
                    <div class="absolute top-4 right-4">
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-1"></i>
                            Đang mở
                        </span>
                    </div>
                </div>

                <!-- Spa Info -->
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-1">Luxury Beauty Spa</h3>
                            <p class="text-pink-600 font-medium">luxury-beauty-spa</p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="#" class="bg-blue-100 hover:bg-blue-200 text-blue-600 p-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="bg-red-100 hover:bg-red-200 text-red-600 p-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Description -->
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Spa cao cấp chuyên về massage thư giãn và chăm sóc sắc đẹp. Không gian sang trọng với đội ngũ chuyên viên giàu kinh nghiệm.
                    </p>

                    <!-- Price -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-tag text-yellow-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Giá dịch vụ:</span>
                        </div>
                        <p class="text-gray-700">Từ 300.000đ - 2.500.000đ tùy theo loại dịch vụ. Giá đã bao gồm VAT và phí phục vụ.</p>
                    </div>

                    <!-- Contact Info Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Opening Hours -->
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-clock text-blue-600 mr-2"></i>
                                <span class="font-semibold text-gray-800">Giờ mở cửa</span>
                            </div>
                            <p class="text-gray-700 text-sm">08:00 - 22:00</p>
                        </div>

                        <!-- Phone -->
                        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-phone text-green-600 mr-2"></i>
                                <span class="font-semibold text-gray-800">Điện thoại</span>
                            </div>
                            <p class="text-gray-700 text-sm">0901 234 567</p>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-map-marker-alt text-purple-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Địa chỉ</span>
                        </div>
                        <p class="text-gray-700 text-sm">123 Nguyễn Huệ, Quận 1, TP.HCM</p>
                    </div>

                    <!-- Email -->
                    <div class="bg-pink-50 border border-pink-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-envelope text-pink-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Email</span>
                        </div>
                        <p class="text-gray-700 text-sm">luxury@spa.com</p>
                    </div>

                    <!-- Services -->
                    <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-concierge-bell text-indigo-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Dịch vụ nổi bật</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-hands mr-1"></i>
                                Massage thư giãn
                            </span>
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-user-circle mr-1"></i>
                                Chăm sóc da mặt
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Spa Card 2 -->
            <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <!-- Spa Image -->
                <div class="relative h-64 bg-gradient-to-r from-green-400 to-blue-500">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Natural Wellness Spa" class="w-full h-full object-cover">
                    <div class="absolute top-4 right-4">
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-1"></i>
                            Đang mở
                        </span>
                    </div>
                </div>

                <!-- Spa Info -->
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-1">Natural Wellness Spa</h3>
                            <p class="text-pink-600 font-medium">natural-wellness-spa</p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="#" class="bg-blue-100 hover:bg-blue-200 text-blue-600 p-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="bg-red-100 hover:bg-red-200 text-red-600 p-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Description -->
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Spa thiên nhiên với các liệu pháp từ thảo dược và tinh dầu tự nhiên. Mang đến trải nghiệm thư giãn hoàn hảo cho cơ thể và tâm hồn.
                    </p>

                    <!-- Price -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-tag text-yellow-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Giá dịch vụ:</span>
                        </div>
                        <p class="text-gray-700">Từ 250.000đ - 1.800.000đ. Ưu đãi 20% cho khách hàng lần đầu và gói combo.</p>
                    </div>

                    <!-- Contact Info Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Opening Hours -->
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-clock text-blue-600 mr-2"></i>
                                <span class="font-semibold text-gray-800">Giờ mở cửa</span>
                            </div>
                            <p class="text-gray-700 text-sm">09:00 - 21:00</p>
                        </div>

                        <!-- Phone -->
                        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-phone text-green-600 mr-2"></i>
                                <span class="font-semibold text-gray-800">Điện thoại</span>
                            </div>
                            <p class="text-gray-700 text-sm">0902 345 678</p>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-map-marker-alt text-purple-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Địa chỉ</span>
                        </div>
                        <p class="text-gray-700 text-sm">456 Lê Lợi, Quận 3, TP.HCM</p>
                    </div>

                    <!-- Email -->
                    <div class="bg-pink-50 border border-pink-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-envelope text-pink-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Email</span>
                        </div>
                        <p class="text-gray-700 text-sm">natural@wellness.com</p>
                    </div>

                    <!-- Services -->
                    <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-concierge-bell text-indigo-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Dịch vụ nổi bật</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-leaf mr-1"></i>
                                Liệu pháp thảo dược
                            </span>
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-shower mr-1"></i>
                                Tắm trắng tự nhiên
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <!-- Spa Image -->
                <div class="relative h-64 bg-gradient-to-r from-pink-400 to-purple-500">
                    <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Luxury Spa" class="w-full h-full object-cover">
                    <div class="absolute top-4 right-4">
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-1"></i>
                            Đang mở
                        </span>
                    </div>
                </div>

                <!-- Spa Info -->
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-1">Luxury Beauty Spa</h3>
                            <p class="text-pink-600 font-medium">luxury-beauty-spa</p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="#" class="bg-blue-100 hover:bg-blue-200 text-blue-600 p-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="bg-red-100 hover:bg-red-200 text-red-600 p-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Description -->
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Spa cao cấp chuyên về massage thư giãn và chăm sóc sắc đẹp. Không gian sang trọng với đội ngũ chuyên viên giàu kinh nghiệm.
                    </p>

                    <!-- Price -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-tag text-yellow-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Giá dịch vụ:</span>
                        </div>
                        <p class="text-gray-700">Từ 300.000đ - 2.500.000đ tùy theo loại dịch vụ. Giá đã bao gồm VAT và phí phục vụ.</p>
                    </div>

                    <!-- Contact Info Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Opening Hours -->
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-clock text-blue-600 mr-2"></i>
                                <span class="font-semibold text-gray-800">Giờ mở cửa</span>
                            </div>
                            <p class="text-gray-700 text-sm">08:00 - 22:00</p>
                        </div>

                        <!-- Phone -->
                        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-phone text-green-600 mr-2"></i>
                                <span class="font-semibold text-gray-800">Điện thoại</span>
                            </div>
                            <p class="text-gray-700 text-sm">0901 234 567</p>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-map-marker-alt text-purple-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Địa chỉ</span>
                        </div>
                        <p class="text-gray-700 text-sm">123 Nguyễn Huệ, Quận 1, TP.HCM</p>
                    </div>

                    <!-- Email -->
                    <div class="bg-pink-50 border border-pink-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-envelope text-pink-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Email</span>
                        </div>
                        <p class="text-gray-700 text-sm">luxury@spa.com</p>
                    </div>

                    <!-- Services -->
                    <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-concierge-bell text-indigo-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Dịch vụ nổi bật</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-hands mr-1"></i>
                                Massage thư giãn
                            </span>
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-user-circle mr-1"></i>
                                Chăm sóc da mặt
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <!-- Spa Image -->
                <div class="relative h-64 bg-gradient-to-r from-pink-400 to-purple-500">
                    <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Luxury Spa" class="w-full h-full object-cover">
                    <div class="absolute top-4 right-4">
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-1"></i>
                            Đang mở
                        </span>
                    </div>
                </div>

                <!-- Spa Info -->
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-1">Luxury Beauty Spa</h3>
                            <p class="text-pink-600 font-medium">luxury-beauty-spa</p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="#" class="bg-blue-100 hover:bg-blue-200 text-blue-600 p-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="bg-red-100 hover:bg-red-200 text-red-600 p-2 rounded-lg transition-colors duration-200">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Description -->
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Spa cao cấp chuyên về massage thư giãn và chăm sóc sắc đẹp. Không gian sang trọng với đội ngũ chuyên viên giàu kinh nghiệm.
                    </p>

                    <!-- Price -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-tag text-yellow-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Giá dịch vụ:</span>
                        </div>
                        <p class="text-gray-700">Từ 300.000đ - 2.500.000đ tùy theo loại dịch vụ. Giá đã bao gồm VAT và phí phục vụ.</p>
                    </div>

                    <!-- Contact Info Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Opening Hours -->
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-clock text-blue-600 mr-2"></i>
                                <span class="font-semibold text-gray-800">Giờ mở cửa</span>
                            </div>
                            <p class="text-gray-700 text-sm">08:00 - 22:00</p>
                        </div>

                        <!-- Phone -->
                        <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-phone text-green-600 mr-2"></i>
                                <span class="font-semibold text-gray-800">Điện thoại</span>
                            </div>
                            <p class="text-gray-700 text-sm">0901 234 567</p>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-map-marker-alt text-purple-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Địa chỉ</span>
                        </div>
                        <p class="text-gray-700 text-sm">123 Nguyễn Huệ, Quận 1, TP.HCM</p>
                    </div>

                    <!-- Email -->
                    <div class="bg-pink-50 border border-pink-200 rounded-xl p-4 mb-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-envelope text-pink-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Email</span>
                        </div>
                        <p class="text-gray-700 text-sm">luxury@spa.com</p>
                    </div>

                    <!-- Services -->
                    <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-concierge-bell text-indigo-600 mr-2"></i>
                            <span class="font-semibold text-gray-800">Dịch vụ nổi bật</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-hands mr-1"></i>
                                Massage thư giãn
                            </span>
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-user-circle mr-1"></i>
                                Chăm sóc da mặt
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

      
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
        <div class="text-gray-600">
            Hiển thị <span class="font-semibold">1-3</span> trong tổng số <span class="font-semibold">3</span> spa
        </div>
        <div class="flex items-center space-x-2">
            <button class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                <i class="fas fa-chevron-left text-sm"></i>
                <span>Trước</span>
            </button>
            <button class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-4 py-2 rounded-lg font-medium">
                1
            </button>
            <button class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                <span>Sau</span>
                <i class="fas fa-chevron-right text-sm"></i>
            </button>
        </div>
    </div>
</div>
@endsection
