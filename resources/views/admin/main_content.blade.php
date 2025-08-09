@extends('admin_layout')

@section('main_content')
<!-- Festival Banner -->
<div class="festival-banner text-white py-3">
    <div class="container mx-auto px-6">
        <div class="flex items-center justify-center text-center">
            <div class="bounce-animation mr-3">
                <span class="text-2xl">🎄</span>
            </div>
            <div>
                <span class="font-bold">🎉 KHUYẾN MÃI GIÁNG SINH & TẾT 2024 🎉</span>
                <span class="ml-4 text-sm">Hoa hồng tăng thêm 10% cho tất cả sản phẩm!</span>
            </div>
            <div class="bounce-animation ml-3">
                <span class="text-2xl">🧧</span>
            </div>
        </div>
    </div>
</div>

<!-- Header -->
<div class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Tổng quan</h1>
            <p class="text-gray-600">Chào mừng trở lại! Đây là tổng quan hiệu suất của bạn hôm nay.</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="relative">
                <input type="text" placeholder="🔍 Tìm kiếm..."
                    class="bg-gray-100 border-0 rounded-full px-4 py-2 pl-10 focus:ring-2 focus:ring-purple-400 focus:bg-white transition-all">
            </div>
            <button class="relative p-2 text-gray-400 hover:text-gray-600 transition-all">
                <span class="text-2xl">🔔</span>
                <div
                    class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                    3</div>
            </button>
            <div
                class="w-8 h-8 bg-gradient-to-r from-purple-400 to-pink-500 rounded-full flex items-center justify-center cursor-pointer">
                <span class="text-white font-bold text-sm">N</span>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="p-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Earnings -->
        <div class="earnings-card text-white rounded-2xl p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-white/80 text-sm">Tổng thu nhập</p>
                    <p class="text-3xl font-bold">45,678,000 ₫</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-2xl">💰</span>
                </div>
            </div>
            <div class="flex items-center">
                <span class="text-green-300 text-sm">↗️ +12.5%</span>
                <span class="text-white/80 text-sm ml-2">so với tháng trước</span>
            </div>
        </div>

        <!-- Total Clicks -->
        <div class="clicks-card text-white rounded-2xl p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-white/80 text-sm">Tổng lượt click</p>
                    <p class="text-3xl font-bold">128,456</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-2xl">👆</span>
                </div>
            </div>
            <div class="flex items-center">
                <span class="text-green-300 text-sm">↗️ +8.2%</span>
                <span class="text-white/80 text-sm ml-2">so với tuần trước</span>
            </div>
        </div>

        <!-- Conversion Rate -->
        <div class="conversion-card text-white rounded-2xl p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-white/80 text-sm">Tỷ lệ chuyển đổi</p>
                    <p class="text-3xl font-bold">15.8%</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-2xl">📈</span>
                </div>
            </div>
            <div class="flex items-center">
                <span class="text-green-300 text-sm">↗️ +2.1%</span>
                <span class="text-white/80 text-sm ml-2">cải thiện tốt</span>
            </div>
        </div>

        <!-- Active Products -->
        <div class="stats-card text-white rounded-2xl p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-white/80 text-sm">Sản phẩm đang bán</p>
                    <p class="text-3xl font-bold">156</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-2xl">🛍️</span>
                </div>
            </div>
            <div class="flex items-center">
                <span class="text-green-300 text-sm">+24</span>
                <span class="text-white/80 text-sm ml-2">sản phẩm mới</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid lg:grid-cols-3 gap-6 mb-8">
        <!-- Revenue Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">Biểu đồ doanh thu</h3>
                <div class="flex space-x-2">
                    <button class="px-4 py-2 bg-purple-100 text-purple-600 rounded-lg text-sm font-medium">7
                        ngày</button>
                    <button class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg text-sm">30 ngày</button>
                    <button class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg text-sm">3 tháng</button>
                </div>
            </div>
            <div class="h-80">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Sản phẩm bán chạy</h3>
            <div class="space-y-4">
                <div class="flex items-center p-3 bg-gradient-to-r from-red-50 to-green-50 rounded-lg">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-red-200 to-green-200 rounded-lg flex items-center justify-center mr-4">
                        <span class="text-2xl">🎁</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Bộ quà Giáng Sinh</p>
                        <p class="text-gray-600 text-sm">2,456 lượt bán</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">+25%</p>
                    </div>
                </div>

                <div class="flex items-center p-3 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-purple-200 to-pink-200 rounded-lg flex items-center justify-center mr-4">
                        <span class="text-2xl">💄</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Son môi cao cấp</p>
                        <p class="text-gray-600 text-sm">1,892 lượt bán</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">+18%</p>
                    </div>
                </div>

                <div class="flex items-center p-3 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-lg">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-blue-200 to-cyan-200 rounded-lg flex items-center justify-center mr-4">
                        <span class="text-2xl">👕</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Áo len Giáng Sinh</p>
                        <p class="text-gray-600 text-sm">1,567 lượt bán</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">+15%</p>
                    </div>
                </div>

                <div class="flex items-center p-3 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-lg">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-yellow-200 to-orange-200 rounded-lg flex items-center justify-center mr-4">
                        <span class="text-2xl">🏮</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Đèn lồng Tết</p>
                        <p class="text-gray-600 text-sm">1,234 lượt bán</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">+22%</p>
                    </div>
                </div>

                <div class="flex items-center p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-green-200 to-emerald-200 rounded-lg flex items-center justify-center mr-4">
                        <span class="text-2xl">📱</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Điện thoại cao cấp</p>
                        <p class="text-gray-600 text-sm">987 lượt bán</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">+12%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Goals -->
    <div class="grid lg:grid-cols-2 gap-6 mb-8">
        <!-- Recent Activities -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Hoạt động gần đây</h3>
            <div class="space-y-4">
                <div class="flex items-start p-4 bg-green-50 rounded-lg border-l-4 border-green-400">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 mt-1">
                        <span class="text-green-600">💰</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Nhận hoa hồng mới</p>
                        <p class="text-gray-600 text-sm">Bạn vừa nhận 179,700 ₫ từ đơn hàng #12345</p>
                        <p class="text-gray-500 text-xs mt-1">2 phút trước</p>
                    </div>
                </div>

                <div class="flex items-start p-4 bg-blue-50 rounded-lg border-l-4 border-blue-400">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 mt-1">
                        <span class="text-blue-600">🔗</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Link được click</p>
                        <p class="text-gray-600 text-sm">Sản phẩm "Bộ quà Giáng Sinh" được click 25 lần</p>
                        <p class="text-gray-500 text-xs mt-1">15 phút trước</p>
                    </div>
                </div>

                <div class="flex items-start p-4 bg-purple-50 rounded-lg border-l-4 border-purple-400">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3 mt-1">
                        <span class="text-purple-600">🎯</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Mục tiêu đạt được</p>
                        <p class="text-gray-600 text-sm">Bạn đã đạt 85% mục tiêu doanh thu tháng này</p>
                        <p class="text-gray-500 text-xs mt-1">1 giờ trước</p>
                    </div>
                </div>

                <div class="flex items-start p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-400">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mr-3 mt-1">
                        <span class="text-yellow-600">⭐</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Sản phẩm mới</p>
                        <p class="text-gray-600 text-sm">24 sản phẩm mới được thêm vào danh mục</p>
                        <p class="text-gray-500 text-xs mt-1">3 giờ trước</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Goals & Progress -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Mục tiêu & Tiến độ</h3>

            <!-- Monthly Revenue Goal -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-semibold text-gray-800">Doanh thu tháng này</span>
                    <span class="text-sm text-gray-600">85% hoàn thành</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="progress-bar h-3 rounded-full" style="width: 85%"></div>
                </div>
                <div class="flex justify-between text-sm text-gray-600 mt-1">
                    <span>42,500,000 ₫</span>
                    <span>50,000,000 ₫</span>
                </div>
            </div>

            <!-- Click Goal -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-semibold text-gray-800">Lượt click mục tiêu</span>
                    <span class="text-sm text-gray-600">92% hoàn thành</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-gradient-to-r from-blue-400 to-cyan-500 h-3 rounded-full" style="width: 92%"></div>
                </div>
                <div class="flex justify-between text-sm text-gray-600 mt-1">
                    <span>128,456</span>
                    <span>140,000</span>
                </div>
            </div>

            <!-- Conversion Goal -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-semibold text-gray-800">Tỷ lệ chuyển đổi</span>
                    <span class="text-sm text-gray-600">79% hoàn thành</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-gradient-to-r from-green-400 to-emerald-500 h-3 rounded-full" style="width: 79%">
                    </div>
                </div>
                <div class="flex justify-between text-sm text-gray-600 mt-1">
                    <span>15.8%</span>
                    <span>20%</span>
                </div>
            </div>

            <!-- Achievement Badges -->
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-3">Thành tích đạt được</h4>
                <div class="flex space-x-2">
                    <div
                        class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full flex items-center justify-center">
                        <span class="text-white text-xl">🏆</span>
                    </div>
                    <div
                        class="w-12 h-12 bg-gradient-to-r from-purple-400 to-pink-500 rounded-full flex items-center justify-center">
                        <span class="text-white text-xl">⭐</span>
                    </div>
                    <div
                        class="w-12 h-12 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center">
                        <span class="text-white text-xl">💎</span>
                    </div>
                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center">
                        <span class="text-gray-400 text-xl">🔒</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">Thao tác nhanh</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <button
                class="flex flex-col items-center p-4 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl hover:shadow-lg transition-all card-hover">
                <div
                    class="w-12 h-12 bg-gradient-to-r from-purple-400 to-purple-600 rounded-full flex items-center justify-center mb-3">
                    <span class="text-white text-xl">🔗</span>
                </div>
                <span class="text-gray-800 font-medium text-sm">Tạo link</span>
            </button>

            <button
                class="flex flex-col items-center p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl hover:shadow-lg transition-all card-hover">
                <div
                    class="w-12 h-12 bg-gradient-to-r from-blue-400 to-blue-600 rounded-full flex items-center justify-center mb-3">
                    <span class="text-white text-xl">📊</span>
                </div>
                <span class="text-gray-800 font-medium text-sm">Báo cáo</span>
            </button>

            <button
                class="flex flex-col items-center p-4 bg-gradient-to-br from-green-50 to-green-100 rounded-xl hover:shadow-lg transition-all card-hover">
                <div
                    class="w-12 h-12 bg-gradient-to-r from-green-400 to-green-600 rounded-full flex items-center justify-center mb-3">
                    <span class="text-white text-xl">💰</span>
                </div>
                <span class="text-gray-800 font-medium text-sm">Rút tiền</span>
            </button>

            <button
                class="flex flex-col items-center p-4 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl hover:shadow-lg transition-all card-hover">
                <div
                    class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full flex items-center justify-center mb-3">
                    <span class="text-white text-xl">🛍️</span>
                </div>
                <span class="text-gray-800 font-medium text-sm">Sản phẩm</span>
            </button>

            <button
                class="flex flex-col items-center p-4 bg-gradient-to-br from-pink-50 to-pink-100 rounded-xl hover:shadow-lg transition-all card-hover">
                <div
                    class="w-12 h-12 bg-gradient-to-r from-pink-400 to-pink-600 rounded-full flex items-center justify-center mb-3">
                    <span class="text-white text-xl">🎯</span>
                </div>
                <span class="text-gray-800 font-medium text-sm">Chiến dịch</span>
            </button>

            <button
                class="flex flex-col items-center p-4 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl hover:shadow-lg transition-all card-hover">
                <div
                    class="w-12 h-12 bg-gradient-to-r from-indigo-400 to-indigo-600 rounded-full flex items-center justify-center mb-3">
                    <span class="text-white text-xl">📱</span>
                </div>
                <span class="text-gray-800 font-medium text-sm">Ứng dụng</span>
            </button>
        </div>
    </div>
</div>
@endsection