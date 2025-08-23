
@extends('admin_aff')

@section('main_aff')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between bg-white rounded-2xl shadow-lg p-6 border border-blue-100">
            <div class="flex items-center space-x-4 mb-4 lg:mb-0">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-3 rounded-xl">
                    <i class="fas fa-chart-line text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                        Thống kê báo cáo
                    </h1>
                    <p class="text-gray-500 mt-1">Tổng quan hiệu suất affiliate của bạn</p>
                </div>
            </div>
            
            <!-- Time Filter -->
            <div class="flex flex-wrap gap-2">
                <a href="?period=7d" class="time-filter-btn {{ $period == '7d' ? 'active' : '' }} px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200">
                    7 ngày
                </a>
                <a href="?period=14d" class="time-filter-btn {{ $period == '14d' ? 'active' : '' }} px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200">
                    14 ngày
                </a>
                <a href="?period=30d" class="time-filter-btn {{ $period == '30d' ? 'active' : '' }} px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200">
                    30 ngày
                </a>
                <a href="?period=3m" class="time-filter-btn {{ $period == '3m' ? 'active' : '' }} px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200">
                    3 tháng
                </a>
                <a href="?period=6m" class="time-filter-btn {{ $period == '6m' ? 'active' : '' }} px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200">
                    6 tháng
                </a>
                <a href="?period=1y" class="time-filter-btn {{ $period == '1y' ? 'active' : '' }} px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200">
                    1 năm
                </a>
            </div>
        </div>
    </div>

    <!-- Overview Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Products -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-blue-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Tổng sản phẩm</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalProducts) }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-blue-500 text-sm font-medium">{{ $periodProducts }} sản phẩm</span>
                        <span class="text-gray-500 text-sm ml-2">trong kỳ này</span>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-blue-500 to-blue-700 p-4 rounded-2xl shadow-xl">
                    <i class="fas fa-box text-white text-3xl drop-shadow-lg"></i>
                </div>
            </div>
        </div>

        <!-- Total Views -->
        <div class="bg-gradient-to-br from-green-50 to-emerald-100 rounded-3xl shadow-2xl p-8 border-2 border-green-200 hover:shadow-3xl hover:scale-105 transition-all duration-500 backdrop-blur-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Tổng lượt xem</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalViews) }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-green-500 text-sm font-medium">{{ number_format($periodViews) }}</span>
                        <span class="text-gray-500 text-sm ml-2">trong kỳ này</span>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-4 rounded-2xl shadow-xl">
                    <i class="fas fa-eye text-white text-3xl drop-shadow-lg"></i>
                </div>
            </div>
        </div>

        <!-- Total Clicks -->
        <div class="bg-gradient-to-br from-purple-50 to-violet-100 rounded-3xl shadow-2xl p-8 border-2 border-purple-200 hover:shadow-3xl hover:scale-105 transition-all duration-500 backdrop-blur-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Tổng lượt click</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalClicks) }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-purple-500 text-sm font-medium">{{ number_format($periodClicks) }}</span>
                        <span class="text-gray-500 text-sm ml-2">trong kỳ này</span>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-purple-500 to-violet-600 p-4 rounded-2xl shadow-xl">
                    <i class="fas fa-mouse-pointer text-white text-3xl drop-shadow-lg"></i>
                </div>
            </div>
        </div>

        <!-- CTR Rate -->
        <div class="bg-gradient-to-br from-orange-50 to-amber-100 rounded-3xl shadow-2xl p-8 border-2 border-orange-200 hover:shadow-3xl hover:scale-105 transition-all duration-500 backdrop-blur-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Tỷ lệ CTR</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $ctrRate }}%</p>
                    <div class="flex items-center mt-2">
                        @php
                            $periodCtr = $periodViews > 0 ? round(($periodClicks / $periodViews) * 100, 2) : 0;
                        @endphp
                        <span class="text-orange-500 text-sm font-medium">{{ $periodCtr }}%</span>
                        <span class="text-gray-500 text-sm ml-2">trong kỳ này</span>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-orange-500 to-amber-600 p-4 rounded-2xl shadow-xl">
                    <i class="fas fa-percentage text-white text-3xl drop-shadow-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-10">
        <!-- Performance Chart -->
        <div class="bg-gradient-to-br from-white to-blue-50 rounded-3xl shadow-2xl p-8 border-2 border-blue-200 backdrop-blur-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-800">Hiệu suất 7 ngày gần nhất</h3>
                <div class="flex space-x-2">
                    <button onclick="toggleChartData('views')" class="chart-toggle-btn active px-3 py-1 rounded-lg text-sm" data-type="views">
                        Lượt xem
                    </button>
                    <button onclick="toggleChartData('clicks')" class="chart-toggle-btn px-3 py-1 rounded-lg text-sm" data-type="clicks">
                        Lượt click
                    </button>
                </div>
            </div>
            <div class="relative h-80">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>

        <!-- Product Distribution -->
        <div class="bg-gradient-to-br from-white to-purple-50 rounded-3xl shadow-2xl p-8 border-2 border-purple-200 backdrop-blur-sm">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Phân bố theo loại sản phẩm</h3>
            <div class="relative h-80">
                <canvas id="distributionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Products Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-10">
        <!-- Top Products by Views -->
        <div class="bg-gradient-to-br from-white to-green-50 rounded-3xl shadow-2xl border-2 border-green-200 backdrop-blur-sm">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="bg-green-100 p-2 rounded-lg">
                        <i class="fas fa-trophy text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Top sản phẩm theo lượt xem</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($topViewProducts as $index => $product)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center justify-center w-8 h-8 bg-green-100 text-green-600 rounded-full font-bold text-sm">
                                {{ $index + 1 }}
                            </div>
                            @if($product->main_image)
                                <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover">
                            @else
                                <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-800 truncate max-w-48">{{ $product->name }}</p>
                                <p class="text-sm text-gray-500">{{ $product->productType->name ?? 'Chưa phân loại' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-800">{{ number_format($product->view) }}</p>
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-eye mr-1"></i>
                                lượt xem
                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-4"></i>
                        <p>Chưa có sản phẩm nào</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Products by Clicks -->
        <div class="bg-white rounded-2xl shadow-lg border border-purple-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div class="bg-purple-100 p-2 rounded-lg">
                        <i class="fas fa-mouse-pointer text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">Top sản phẩm theo lượt click</h3>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($topClickProducts as $index => $product)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200">
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center justify-center w-8 h-8 bg-purple-100 text-purple-600 rounded-full font-bold text-sm">
                                {{ $index + 1 }}
                            </div>
                            @if($product->main_image)
                                <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover">
                            @else
                                <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-800 truncate max-w-48">{{ $product->name }}</p>
                                <p class="text-sm text-gray-500">CTR: {{ $product->view > 0 ? round(($product->click / $product->view) * 100, 1) : 0 }}%</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-800">{{ number_format($product->click) }}</p>
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-mouse-pointer mr-1"></i>
                                lượt click
                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-4"></i>
                        <p>Chưa có sản phẩm nào</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Statistics Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-xl font-bold text-gray-800 mb-4 sm:mb-0">Thống kê chi tiết theo ngày</h3>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" placeholder="Tìm kiếm..." 
                            class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sản phẩm mới</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lượt xem</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lượt click</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CTR</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($chartData as $data)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $data['date'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data['products'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($data['views']) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($data['clicks']) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $data['views'] > 0 ? round(($data['clicks'] / $data['views']) * 100, 1) : 0 }}%
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.time-filter-btn {
    background-color: #f3f4f6;
    color: #6b7280;
    text-decoration: none;
}
.time-filter-btn.active {
    background-color: #3b82f6;
    color: white;
}
.chart-toggle-btn {
    background-color: #f3f4f6;
    color: #6b7280;
}
.chart-toggle-btn.active {
    background-color: #8b5cf6;
    color: white;
}
</style>

<script>
// Dữ liệu từ Laravel
const chartData = @json($chartData);
const productsByType = @json($productsByType);

let currentChartType = 'views';
let performanceChart, distributionChart;

// Initialize charts
function initCharts() {
    // Performance Chart
    const ctx1 = document.getElementById('performanceChart').getContext('2d');
    performanceChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: chartData.map(item => item.date),
            datasets: [{
                label: 'Lượt xem',
                data: chartData.map(item => item.views),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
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
                        color: 'rgba(0, 0, 0, 0.1)'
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

    // Distribution Chart
    const ctx2 = document.getElementById('distributionChart').getContext('2d');
    distributionChart = new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: productsByType.map(item => item.name),
            datasets: [{
                data: productsByType.map(item => item.total),
                backgroundColor: [
                    'rgb(59, 130, 246)',
                    'rgb(16, 185, 129)',
                    'rgb(245, 158, 11)',
                    'rgb(239, 68, 68)',
                    'rgb(139, 92, 246)',
                    'rgb(236, 72, 153)',
                    'rgb(34, 197, 94)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
}

// Toggle chart data type
function toggleChartData(type) {
    currentChartType = type;
    
    // Update active button
    document.querySelectorAll('.chart-toggle-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`[data-type="${type}"]`).classList.add('active');
    
    // Update chart data
    const data = type === 'views' ? chartData.map(item => item.views) : chartData.map(item => item.clicks);
    const label = type === 'views' ? 'Lượt xem' : 'Lượt click';
    const color = type === 'views' ? 'rgb(59, 130, 246)' : 'rgb(139, 92, 246)';
    
    performanceChart.data.datasets[0].data = data;
    performanceChart.data.datasets[0].label = label;
    performanceChart.data.datasets[0].borderColor = color;
    performanceChart.data.datasets[0].backgroundColor = color.replace('rgb', 'rgba').replace(')', ', 0.1)');
    performanceChart.update();
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    initCharts();
});
</script>
@endsection
