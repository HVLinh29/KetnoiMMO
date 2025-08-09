<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Affiliate - Quản lý thu nhập và hiệu suất</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .earnings-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .clicks-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .conversion-card {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .sidebar-active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .notification-dot {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.7; }
            100% { transform: scale(1); opacity: 1; }
        }

        .progress-bar {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .festival-banner {
            background: linear-gradient(45deg, #ff6b6b, #feca57, #48dbfb, #ff9ff3);
            background-size: 400% 400%;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .bounce-animation {
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-xl">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-white font-bold text-lg">A</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Affiliate Pro</h2>
                        <p class="text-gray-600 text-sm">Dashboard</p>
                    </div>
                </div>
            </div>

            <nav class="mt-6">
                <div class="px-6 py-3 sidebar-active rounded-r-full mr-4">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">📊</span>
                        <span class="font-semibold">Tổng quan</span>
                    </div>
                </div>
                
                <a href="{{ url('/admin/products') }}" class="block px-6 py-3 text-gray-600 hover:bg-gray-50 transition-all">
    <div class="flex items-center">
        <span class="text-xl mr-3">🛍️</span>
        <span>Sản phẩm</span>
        <span class="ml-auto bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs">156</span>
    </div>
</a>

                
                <div class="px-6 py-3 text-gray-600 hover:bg-gray-50 cursor-pointer transition-all">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">🔗</span>
                        <span>Link tiếp thị</span>
                    </div>
                </div>
                
                <div class="px-6 py-3 text-gray-600 hover:bg-gray-50 cursor-pointer transition-all">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">💰</span>
                        <span>Thu nhập</span>
                        <div class="ml-auto notification-dot w-2 h-2 bg-green-400 rounded-full"></div>
                    </div>
                </div>
                
                <div class="px-6 py-3 text-gray-600 hover:bg-gray-50 cursor-pointer transition-all">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">📈</span>
                        <span>Thống kê</span>
                    </div>
                </div>
                
                <div class="px-6 py-3 text-gray-600 hover:bg-gray-50 cursor-pointer transition-all">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">🎯</span>
                        <span>Chiến dịch</span>
                        <span class="ml-auto bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs">3</span>
                    </div>
                </div>
                
                <div class="px-6 py-3 text-gray-600 hover:bg-gray-50 cursor-pointer transition-all">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">🔔</span>
                        <span>Thông báo</span>
                        <div class="ml-auto notification-dot w-2 h-2 bg-red-400 rounded-full"></div>
                    </div>
                </div>
                
                <div class="px-6 py-3 text-gray-600 hover:bg-gray-50 cursor-pointer transition-all">
                    <div class="flex items-center">
                        <span class="text-xl mr-3">⚙️</span>
                        <span>Cài đặt</span>
                    </div>
                </div>
            </nav>

            <!-- User Profile -->
            <div class="absolute bottom-0 w-64 p-6 border-t border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-r from-green-400 to-blue-500 rounded-full flex items-center justify-center mr-3">
                        <span class="text-white font-bold">N</span>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Nguyễn Văn A</p>
                        <p class="text-gray-600 text-sm">Partner Pro</p>
                    </div>
                    <button class="text-gray-400 hover:text-gray-600">
                        <span class="text-xl">⋯</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
               @yield('main_content')
        </div>
    </div>

    <script>
        // Revenue Chart
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'],
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: [2500000, 3200000, 2800000, 4100000, 3800000, 4500000, 5200000],
                    borderColor: 'rgb(147, 51, 234)',
                    backgroundColor: 'rgba(147, 51, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgb(147, 51, 234)',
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
                        ticks: {
                            callback: function(value) {
                                return (value / 1000000).toFixed(1) + 'M ₫';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                elements: {
                    point: {
                        hoverRadius: 8
                    }
                }
            }
        });
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'96c4cd5843f2fdbc',t:'MTc1NDcxNjgwNC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
