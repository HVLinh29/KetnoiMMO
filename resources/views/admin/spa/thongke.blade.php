@extends('admin_spa')

@section('main_spa')
<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
            <div class="flex items-center space-x-4">
                <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-3 rounded-xl">
                    <i class="fas fa-chart-line text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                        Thống kê & Báo cáo
                    </h1>
                    <p class="text-gray-500 mt-1">Theo dõi hiệu suất và phân tích dữ liệu spa của bạn</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <select class="bg-gray-100 border border-gray-300 rounded-xl px-4 py-2 text-gray-700 focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <option>7 ngày qua</option>
                    <option>30 ngày qua</option>
                    <option>3 tháng qua</option>
                    <option>1 năm qua</option>
                </select>
                <button class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-download mr-2"></i>
                    Xuất báo cáo
                </button>
            </div>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Bookings -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-blue-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-calendar-check text-blue-600 text-2xl"></i>
                </div>
                <div class="text-right">
                    <div class="flex items-center space-x-1 text-green-600">
                        <i class="fas fa-arrow-up text-xs"></i>
                        <span class="text-sm font-medium">+12%</span>
                    </div>
                </div>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium mb-1">Tổng số booking</p>
                <p class="text-3xl font-bold text-gray-800 counter" data-target="247">0</p>
                <p class="text-xs text-gray-400 mt-1">So với tháng trước</p>
            </div>
        </div>

        <!-- Spa Views -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-purple-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-purple-100 p-3 rounded-xl">
                    <i class="fas fa-eye text-purple-600 text-2xl"></i>
                </div>
                <div class="text-right">
                    <div class="flex items-center space-x-1 text-green-600">
                        <i class="fas fa-arrow-up text-xs"></i>
                        <span class="text-sm font-medium">+8%</span>
                    </div>
                </div>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium mb-1">Lượt xem spa</p>
                <p class="text-3xl font-bold text-gray-800 counter" data-target="1543">0</p>
                <p class="text-xs text-gray-400 mt-1">Trong 7 ngày qua</p>
            </div>
        </div>

        <!-- Revenue -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-green-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-green-100 p-3 rounded-xl">
                    <i class="fas fa-money-bill-wave text-green-600 text-2xl"></i>
                </div>
                <div class="text-right">
                    <div class="flex items-center space-x-1 text-green-600">
                        <i class="fas fa-arrow-up text-xs"></i>
                        <span class="text-sm font-medium">+15%</span>
                    </div>
                </div>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium mb-1">Doanh thu tháng</p>
                <p class="text-3xl font-bold text-gray-800">45.2M</p>
                <p class="text-xs text-gray-400 mt-1">VNĐ</p>
            </div>
        </div>

        <!-- Customer Retention -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border border-orange-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-orange-100 p-3 rounded-xl">
                    <i class="fas fa-users text-orange-600 text-2xl"></i>
                </div>
                <div class="text-right">
                    <div class="flex items-center space-x-1 text-red-600">
                        <i class="fas fa-arrow-down text-xs"></i>
                        <span class="text-sm font-medium">-2%</span>
                    </div>
                </div>
            </div>
            <div>
                <p class="text-gray-500 text-sm font-medium mb-1">Khách hàng quay lại</p>
                <p class="text-3xl font-bold text-gray-800 counter" data-target="78">0</p>
                <p class="text-xs text-gray-400 mt-1">%</p>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Booking Trends Chart -->
        <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
            <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-6">
                <div class="flex items-center space-x-3">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-line text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Xu hướng đặt lịch</h3>
                        <p class="text-pink-100 text-sm">7 ngày qua</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <canvas id="bookingTrendsChart" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="bg-white rounded-2xl shadow-xl border border-green-100 overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-teal-600 p-6">
                <div class="flex items-center space-x-3">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Doanh thu theo tháng</h3>
                        <p class="text-green-100 text-sm">6 tháng qua</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <canvas id="revenueChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Service Analytics and Peak Hours -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        <!-- Popular Services -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-xl border border-purple-100 overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-6">
                <div class="flex items-center space-x-3">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-spa text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Dịch vụ phổ biến</h3>
                        <p class="text-purple-100 text-sm">Theo số lượng đặt lịch</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-pink-50 to-purple-50 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <div class="bg-pink-100 p-2 rounded-lg">
                                <i class="fas fa-hands text-pink-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Massage body thư giãn</p>
                                <p class="text-sm text-gray-500">89 lượt đặt</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="bg-pink-500 h-2 rounded-full" style="width: 85%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">85%</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-100 p-2 rounded-lg">
                                <i class="fas fa-user-circle text-purple-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Chăm sóc da mặt</p>
                                <p class="text-sm text-gray-500">67 lượt đặt</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="bg-purple-500 h-2 rounded-full" style="width: 65%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">65%</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <div class="bg-indigo-100 p-2 rounded-lg">
                                <i class="fas fa-shower text-indigo-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Tắm trắng toàn thân</p>
                                <p class="text-sm text-gray-500">45 lượt đặt</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-500 h-2 rounded-full" style="width: 45%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">45%</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <div class="bg-green-100 p-2 rounded-lg">
                                <i class="fas fa-leaf text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">Liệu pháp thảo dược</p>
                                <p class="text-sm text-gray-500">32 lượt đặt</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 32%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">32%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peak Hours -->
        <div class="bg-white rounded-2xl shadow-xl border border-orange-100 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500 to-red-600 p-6">
                <div class="flex items-center space-x-3">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-clock text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Giờ cao điểm</h3>
                        <p class="text-orange-100 text-sm">Hôm nay</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-red-100 p-2 rounded-lg">
                                <i class="fas fa-sun text-red-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">14:00 - 16:00</p>
                                <p class="text-xs text-gray-500">Chiều</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-red-600">23</p>
                            <p class="text-xs text-gray-500">booking</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-orange-100 p-2 rounded-lg">
                                <i class="fas fa-sun text-orange-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">10:00 - 12:00</p>
                                <p class="text-xs text-gray-500">Sáng</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-orange-600">18</p>
                            <p class="text-xs text-gray-500">booking</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-yellow-100 p-2 rounded-lg">
                                <i class="fas fa-moon text-yellow-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">18:00 - 20:00</p>
                                <p class="text-xs text-gray-500">Tối</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-yellow-600">15</p>
                            <p class="text-xs text-gray-500">booking</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-100 p-2 rounded-lg">
                                <i class="fas fa-cloud text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">08:00 - 10:00</p>
                                <p class="text-xs text-gray-500">Sáng sớm</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-blue-600">12</p>
                            <p class="text-xs text-gray-500">booking</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Analytics Table -->
    <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
        <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-table text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">Phân tích chi tiết</h3>
                        <p class="text-pink-100 text-sm">Dữ liệu theo ngày</p>
                    </div>
                </div>
                <button class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200">
                    <i class="fas fa-filter mr-2"></i>
                    Lọc
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lượt xem</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doanh thu</th>
                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tỷ lệ chuyển đổi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50">
                        <td class="py-4 px-6 text-sm font-medium text-gray-900">Hôm nay</td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <div class="flex items-center space-x-2">
                                <span class="font-semibold">42</span>
                                <span class="text-green-600 text-xs">+8%</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <div class="flex items-center space-x-2">
                                <span class="font-semibold">287</span>
                                <span class="text-green-600 text-xs">+12%</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <span class="font-semibold">8.5M</span>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                14.6%
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-4 px-6 text-sm font-medium text-gray-900">Hôm qua</td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <div class="flex items-center space-x-2">
                                <span class="font-semibold">38</span>
                                <span class="text-red-600 text-xs">-3%</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <div class="flex items-center space-x-2">
                                <span class="font-semibold">256</span>
                                <span class="text-green-600 text-xs">+5%</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <span class="font-semibold">7.2M</span>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                12.8%
                            </span>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-4 px-6 text-sm font-medium text-gray-900">2 ngày trước</td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <div class="flex items-center space-x-2">
                                <span class="font-semibold">45</span>
                                <span class="text-green-600 text-xs">+15%</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <div class="flex items-center space-x-2">
                                <span class="font-semibold">298</span>
                                <span class="text-green-600 text-xs">+18%</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <span class="font-semibold">9.1M</span>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                15.1%
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Counter Animation
function animateCounters() {
    const counters = document.querySelectorAll('.counter');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const increment = target / 100;
        let current = 0;
        
        const updateCounter = () => {
            if (current < target) {
                current += increment;
                counter.textContent = Math.ceil(current);
                setTimeout(updateCounter, 20);
            } else {
                counter.textContent = target;
            }
        };
        
        updateCounter();
    });
}

// Initialize charts when page loads
document.addEventListener('DOMContentLoaded', function() {
    animateCounters();
    initializeCharts();
});

function initializeCharts() {
    // Booking Trends Chart
    const bookingCtx = document.getElementById('bookingTrendsChart').getContext('2d');
    new Chart(bookingCtx, {
        type: 'line',
        data: {
            labels: ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'],
            datasets: [{
                label: 'Số booking',
                data: [32, 45, 38, 52, 48, 42, 35],
                borderColor: 'rgb(236, 72, 153)',
                backgroundColor: 'rgba(236, 72, 153, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgb(236, 72, 153)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: ['T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
            datasets: [{
                label: 'Doanh thu (triệu VNĐ)',
                data: [35, 42, 38, 45, 41, 45.2],
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(20, 184, 166, 0.8)'
                ],
                borderColor: [
                    'rgb(34, 197, 94)',
                    'rgb(34, 197, 94)',
                    'rgb(34, 197, 94)',
                    'rgb(34, 197, 94)',
                    'rgb(34, 197, 94)',
                    'rgb(20, 184, 166)'
                ],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}
</script>
@endsection
