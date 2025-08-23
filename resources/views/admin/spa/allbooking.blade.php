@extends('admin_spa')

@section('main_spa')
<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
            <div class="flex items-center space-x-4">
                <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-3 rounded-xl">
                    <i class="fas fa-calendar-check text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                        Quản lý đặt lịch
                    </h1>
                    <p class="text-gray-500 mt-1">Theo dõi và quản lý các lịch hẹn của khách hàng</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <button class="bg-blue-100 hover:bg-blue-200 text-blue-600 px-4 py-2 rounded-xl font-semibold transition-all duration-300 flex items-center space-x-2">
                    <i class="fas fa-filter"></i>
                    <span>Lọc</span>
                </button>
                <button class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-plus mr-2"></i>
                    Thêm lịch hẹn
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-blue-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Tổng lịch hẹn</p>
                    <p class="text-3xl font-bold text-gray-800">24</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-calendar text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-yellow-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Chờ xác nhận</p>
                    <p class="text-3xl font-bold text-yellow-600">8</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-xl">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-green-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Đã xác nhận</p>
                    <p class="text-3xl font-bold text-green-600">12</p>
                </div>
                <div class="bg-green-100 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-purple-100 hover:shadow-xl transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Doanh thu hôm nay</p>
                    <p class="text-3xl font-bold text-gray-800">8.5M</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-xl">
                    <i class="fas fa-money-bill-wave text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Buttons -->
    <div class="mb-6 flex flex-wrap gap-3">
        <button class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-4 py-2 rounded-xl font-medium">
            Tất cả
        </button>
        <button class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 px-4 py-2 rounded-xl font-medium transition-colors duration-200">
            Chờ xác nhận
        </button>
        <button class="bg-green-100 hover:bg-green-200 text-green-700 px-4 py-2 rounded-xl font-medium transition-colors duration-200">
            Đã xác nhận
        </button>
        <button class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-4 py-2 rounded-xl font-medium transition-colors duration-200">
            Hoàn thành
        </button>
        <button class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-xl font-medium transition-colors duration-200">
            Đã hủy
        </button>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-pink-500 to-purple-600 text-white">
                        <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-hashtag text-xs"></i>
                                <span>ID</span>
                            </div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-user text-xs"></i>
                                <span>Khách hàng</span>
                            </div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-spa text-xs"></i>
                                <span>Dịch vụ</span>
                            </div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-phone text-xs"></i>
                                <span>Số điện thoại</span>
                            </div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-envelope text-xs"></i>
                                <span>Email</span>
                            </div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-calendar text-xs"></i>
                                <span>Ngày & Giờ</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <!-- Booking 1 -->
                    <tr class="hover:bg-gradient-to-r hover:from-pink-50 hover:to-purple-50 transition-all duration-300">
                        <td class="py-5 px-6">
                            <div class="bg-pink-100 text-pink-600 w-10 h-10 rounded-full flex items-center justify-center font-semibold text-sm">
                                #001
                            </div>
                        </td>
                        <td class="py-5 px-6">
                            <div class="flex items-center space-x-3">
                                <div class="bg-pink-100 p-2 rounded-lg">
                                    <i class="fas fa-user-circle text-pink-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Nguyễn Thị Lan</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-5 px-6">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-phone text-pink-500 text-sm"></i>
                                <span class="font-medium text-gray-800">0987654321</span>
                            </div>
                        </td>
                        <td class="py-5 px-6">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-envelope text-pink-500 text-sm"></i>
                                <span class="font-medium text-gray-800">lan.nguyen@email.com</span>
                            </div>
                        </td>
                        <td class="py-5 px-6">
                            <div class="flex items-center space-x-3">
                                <div class="bg-pink-100 p-2 rounded-lg">
                                    <i class="fas fa-hands text-pink-600"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">Massage body thư giãn</p>
                                    <p class="text-sm text-gray-500">350.000 đ - 60 phút</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-5 px-6">
                            <div class="space-y-1">
                                <p class="font-semibold text-gray-800 flex items-center space-x-2">
                                    <i class="fas fa-calendar-day text-blue-500 text-sm"></i>
                                    <span>15/12/2024</span>
                                </p>
                                <p class="text-sm text-gray-500 flex items-center space-x-2">
                                    <i class="fas fa-clock text-xs"></i>
                                    <span>14:30</span>
                                </p>
                            </div>
                        </td>
                    </tr>

                    
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8 flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
        <div class="text-gray-600">
            Hiển thị <span class="font-semibold">1-4</span> trong tổng số <span class="font-semibold">24</span> lịch hẹn
        </div>
        <div class="flex items-center space-x-2">
            <button class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                <i class="fas fa-chevron-left text-sm"></i>
                <span>Trước</span>
            </button>
            <button class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-4 py-2 rounded-lg font-medium">
                1
            </button>
            <button class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                2
            </button>
            <button class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                3
            </button>
            <button class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                <span>Sau</span>
                <i class="fas fa-chevron-right text-sm"></i>
            </button>
        </div>
    </div>
</div>
@endsection
