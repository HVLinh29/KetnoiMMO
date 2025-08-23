{{-- @extends('layout')
@section('main')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #fce7f3 0%, #fdf2f8 50%, #ffffff 100%);
        }

        .card-shadow {
            box-shadow: 0 25px 50px -12px rgba(236, 72, 153, 0.15);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
            border-color: #ec4899;
        }

        .select-focus:focus {
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
            border-color: #ec4899;
        }

        .checkbox-custom {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #ec4899;
            border-radius: 4px;
            background-color: white;
            position: relative;
            cursor: pointer;
        }

        .checkbox-custom:checked {
            background-color: #ec4899;
        }

        .checkbox-custom:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>

<body class="gradient-bg min-h-screen py-8 px-4">
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Đăng ký thành công',
                html: 'Bạn đã đăng ký thành công.<br>Chúng tôi sẽ kiểm tra thông tin và xét duyệt tài khoản của bạn.<br>Nếu thành công, chúng tôi sẽ gửi thông báo về email của bạn.<br>Cảm ơn bạn!',
                confirmButtonText: 'Đóng'
            });
        </script>
    @endif

    <div class="max-w-md mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-pink-500 to-rose-400 rounded-full shadow-lg mb-4">
                <i class="fas fa-user-plus text-2xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Tạo tài khoản mới</h1>
            <p class="text-gray-600">Tham gia cộng đồng Spa, Nha khoa và Affiliate</p>
        </div>

        <!-- Form đăng ký -->
        <div class="bg-white rounded-2xl p-8 card-shadow">
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf
                <!-- Tên -->
                <div>
                    <label for="fullname" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-pink-500"></i>Họ và tên
                    </label>
                    <input type="text" id="fullname" name="fullname" placeholder="Nhập họ và tên của bạn"
                        class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200"
                        title="Đây là giao diện demo - không thể nhập dữ liệu" value="{{ old('fullname') }}" required>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2 text-pink-500"></i>Email
                    </label>
                    <input type="email" id="email" name="email" placeholder="Nhập địa chỉ email"
                        class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200"
                        title="Đây là giao diện demo - không thể nhập dữ liệu" value="{{ old('email') }}" required>
                </div>

                <!-- Số điện thoại -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-phone mr-2 text-pink-500"></i>Số điện thoại
                    </label>
                    <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại"
                        class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200"
                        title="Đây là giao diện demo - không thể nhập dữ liệu" value="{{ old('phone') }}" required>
                </div>

                <!-- Loại đối tác -->
                <div>
                    <label for="partner-type" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-handshake mr-2 text-pink-500"></i>Loại đối tác
                    </label>
                    <select id="partner-type" name="partner-type"
                        class="select-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200 bg-white"
                        title="Đây là giao diện demo - không thể chọn">
                        <option value="">Chọn loại đối tác</option>
                        <option value="spa" {{ old('partner-type') == 'spa' ? 'selected' : '' }}>Spa</option>
                        <option value="dental" {{ old('partner-type') == 'dental' ? 'selected' : '' }}>Nha khoa</option>
                        <option value="affiliate" {{ old('partner-type') == 'affiliate' ? 'selected' : '' }}>Affiliate
                            Marketing</option>
                        <option value="spavanhakhoa" {{ old('partner-type') == 'spavanhakhoa' ? 'selected' : '' }}>Spa
                            và
                            Nha khoa</option>
                    </select>
                </div>

                <!-- Mật khẩu -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-pink-500"></i>Mật khẩu
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" placeholder="Nhập mật khẩu"
                            class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200 pr-12"
                            title="Đây là giao diện demo - không thể nhập dữ liệu" required>
                        <button type="button"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-pink-500 transition-colors">
                            <i class="fas fa-eye" id="togglePassword1"></i>
                        </button>
                    </div>
                </div>

                <!-- Nhập lại mật khẩu -->
                <div>
                    <label for="confirm-password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-pink-500"></i>Nhập lại mật khẩu
                    </label>
                    <div class="relative">
                        <input type="password" id="confirm-password" name="password_confirmation" required
                            placeholder="Nhập lại mật khẩu"
                            class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200 pr-12"
                            title="Đây là giao diện demo - không thể nhập dữ liệu">
                        <button type="button"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-pink-500 transition-colors">
                            <i class="fas fa-eye" id="togglePassword2"></i>
                        </button>
                    </div>
                </div>

                <!-- Điều khoản sử dụng -->
                <div class="flex items-start space-x-3">
                    <input type="checkbox" id="terms" name="terms" value="1" required
                        class="checkbox-custom mt-1" title="Đây là giao diện demo - không thể tích">
                    <label for="terms" class="text-sm text-gray-600 leading-relaxed">
                        Tôi đồng ý với
                        <a href="#" class="text-pink-500 hover:text-pink-600 font-medium underline"
                            onclick="showDemoMessage()">
                            Điều khoản sử dụng
                        </a>
                        và
                        <a href="#" class="text-pink-500 hover:text-pink-600 font-medium underline"
                            onclick="showDemoMessage()">
                            Chính sách bảo mật
                        </a>
                    </label>
                </div>

                <!-- Nút đăng ký -->
                <button type="submit"
                    class="w-full bg-gradient-to-r from-pink-500 to-rose-400 text-white font-semibold py-3 px-4 rounded-lg hover:from-pink-600 hover:to-rose-500 transition-all duration-200 transform hover:scale-105 shadow-lg"
                    onclick="showDemoMessage()">
                    <i class="fas fa-user-plus mr-2"></i>Tạo tài khoản
                </button>
            </form>

            <!-- Đăng nhập -->
            <div class="mt-8 text-center">
                <p class="text-gray-600">
                    Đã có tài khoản?
                    <a href="{{ url('/login') }}"
                        class="text-pink-500 font-semibold hover:text-pink-600 hover:underline ml-1">
                        Đăng nhập ngay
                    </a>
                </p>
            </div>
        </div>

      
    </div>

    <!-- Demo notification -->
    <div id="demoNotification"
        class="fixed top-4 right-4 bg-white rounded-lg shadow-lg p-4 transform translate-x-full transition-transform duration-300 z-50 border-l-4 border-pink-500">
        <div class="flex items-center space-x-3">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-pink-500"></i>
            </div>
            <div>
                <p id="demoNotificationTitle" class="text-sm font-medium text-gray-900"></p>
                <p id="demoNotificationMessage" class="text-sm text-gray-600"></p>
            </div>
            <button onclick="hideDemoMessage()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>


    <script>
        function showDemoMessage(title, message) {
            if (!title && !message) return; // 🚀 không làm gì nếu không có nội dung

            const notification = document.getElementById('demoNotification');
            const titleEl = document.getElementById('demoNotificationTitle');
            const messageEl = document.getElementById('demoNotificationMessage');

            titleEl.textContent = title;
            messageEl.innerHTML = message;

            notification.classList.remove('translate-x-full');

            setTimeout(() => {
                hideDemoMessage();
            }, 5000);
        }

        function hideDemoMessage() {
            const notification = document.getElementById('demoNotification');
            notification.classList.add('translate-x-full');
        }

        // Nếu có lỗi validation Laravel (truyền lỗi từ Blade sang js)
        @if ($errors->any())
            let errorsHtml = "<ul class='list-disc list-inside'>";
            @foreach ($errors->all() as $error)
                errorsHtml += "<li>{{ addslashes($error) }}</li>";
            @endforeach
            errorsHtml += "</ul>";

            // Gọi hàm hiển thị popup lỗi
            showDemoMessage('Có lỗi xảy ra', errorsHtml);
        @endif




        // Toggle password visibility for first password field
        document.getElementById('togglePassword1').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Toggle password visibility for confirm password field
        document.getElementById('togglePassword2').addEventListener('click', function() {
            const passwordInput = document.getElementById('confirm-password');
            const icon = this;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // Custom checkbox animation
        document.getElementById('terms').addEventListener('change', function() {
            if (this.checked) {
                this.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            }
        });
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML =
                        "window.__CF$cv$params={r:'96c7bfd9629c8bd0',t:'MTc1NDc0NzcwOC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
                    b.getElementsByTagName('head')[0].appendChild(d)
                }
            }
            if (document.body) {
                var a = document.createElement('iframe');
                a.height = 1;
                a.width = 1;
                a.style.position = 'absolute';
                a.style.top = 0;
                a.style.left = 0;
                a.style.border = 'none';
                a.style.visibility = 'hidden';
                document.body.appendChild(a);
                if ('loading' !== document.readyState) c();
                else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
                else {
                    var e = document.onreadystatechange || function() {};
                    document.onreadystatechange = function(b) {
                        e(b);
                        'loading' !== document.readyState && (document.onreadystatechange = e, c())
                    }
                }
            }
        })();
    </script>
</body>

@endsection

 --}}

@extends('layout')
@section('main')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #fce7f3 0%, #fdf2f8 50%, #ffffff 100%);
        }

        .card-shadow {
            box-shadow: 0 25px 50px -12px rgba(236, 72, 153, 0.15);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
            border-color: #ec4899;
        }

        .select-focus:focus {
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
            border-color: #ec4899;
        }

        .checkbox-custom {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #ec4899;
            border-radius: 4px;
            background-color: white;
            position: relative;
            cursor: pointer;
        }

        .checkbox-custom:checked {
            background-color: #ec4899;
        }

        .checkbox-custom:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .benefit-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(236, 72, 153, 0.1);
        }

        .benefit-icon {
            background: linear-gradient(135deg, #ec4899, #f472b6);
        }

        .btn-disabled {
            background: #d1d5db !important;
            cursor: not-allowed !important;
            opacity: 0.6;
        }

        .btn-disabled:hover {
            transform: none !important;
            background: #d1d5db !important;
        }

        .modal-overlay {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            max-height: 80vh;
            overflow-y: auto;
        }

        .policy-content {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            background: #f9fafb;
        }

        @media (max-width: 1024px) {
            .benefits-sidebar {
                display: none;
            }
        }
    </style>

    <section class="gradient-bg py-4 px-4" style="min-height: calc(100vh - 140px);">
        @if (session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Đăng ký thành công',
                    html: 'Bạn đã đăng ký thành công.<br>Chúng tôi sẽ kiểm tra thông tin và xét duyệt tài khoản của bạn.<br>Nếu thành công, chúng tôi sẽ gửi thông báo về email của bạn.<br>Cảm ơn bạn!',
                    confirmButtonText: 'Đóng'
                });
            </script>
        @endif

        <div class="max-w-7xl mx-auto">
            <!-- Logo Header -->
            <div class="text-center mb-6 mt-8">
                <div class="flex items-center justify-center space-x-2 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-green-500 rounded-lg flex items-center justify-center shadow-md">
                        <i class="fas fa-search text-white text-lg"></i>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent cursor-pointer" onclick="window.location.href='{{ route('home') }}'">timngay.vn</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- Left Benefits -->
                <div class="benefits-sidebar lg:col-span-3 space-y-3">
                    <div class="benefit-card rounded-xl p-4 card-shadow">
                        <div class="benefit-icon w-10 h-10 rounded-full flex items-center justify-center mb-3">
                            <i class="fas fa-spa text-white text-lg"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2 text-sm">🏪 Đăng Spa/Nha Khoa</h3>
                        <p class="text-xs text-gray-600">Đăng thông tin spa, nha khoa để khách hàng tìm và đặt lịch tự động</p>
                    </div>

                    <div class="benefit-card rounded-xl p-4 card-shadow">
                        <div class="benefit-icon w-10 h-10 rounded-full flex items-center justify-center mb-3">
                            <i class="fas fa-calendar-check text-white text-lg"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2 text-sm">Đặt Lịch Tự Động</h3>
                        <p class="text-xs text-gray-600">Hệ thống tự động nhận đặt lịch từ khách hàng 24/7</p>
                    </div>

                    <div class="benefit-card rounded-xl p-4 card-shadow">
                        <div class="benefit-icon w-10 h-10 rounded-full flex items-center justify-center mb-3">
                            <i class="fas fa-users text-white text-lg"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2 text-sm">Tuyển Affiliate</h3>
                        <p class="text-xs text-gray-600">Tìm người làm affiliate marketing cho sản phẩm/dịch vụ của bạn</p>
                    </div>
                </div>

                <!-- Main Form -->
                <div class="lg:col-span-6">
                    <!-- Header -->
                    <div class="text-center mb-6">
                        <div class="inline-flex items-center justify-center w-14 h-14 bg-gradient-to-r from-pink-500 to-rose-400 rounded-full shadow-lg mb-3">
                            <i class="fas fa-user-plus text-xl text-white"></i>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">Tạo tài khoản mới</h1>
                        <p class="text-gray-600 text-sm">Tham gia cộng đồng Spa, Nha khoa và Affiliate</p>
                    </div>

                    <!-- Form đăng ký -->
                    <div class="bg-white rounded-2xl p-6 card-shadow">
                        <form method="POST" action="{{ route('register') }}" class="space-y-4">
                            @csrf
                            <!-- Row 1: Tên và Email -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="fullname" class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-user mr-2 text-pink-500"></i>Họ và tên
                                    </label>
                                    <input type="text" id="fullname" name="fullname" placeholder="Nhập họ và tên"
                                        class="input-focus w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200"
                                        value="{{ old('fullname') }}" required>
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-envelope mr-2 text-pink-500"></i>Email
                                    </label>
                                    <input type="email" id="email" name="email" placeholder="Nhập địa chỉ email"
                                        class="input-focus w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200"
                                        value="{{ old('email') }}" required>
                                </div>
                            </div>

                            <!-- Row 2: Phone và Partner Type -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-phone mr-2 text-pink-500"></i>Số điện thoại
                                    </label>
                                    <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại"
                                        class="input-focus w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200"
                                        value="{{ old('phone') }}" required>
                                </div>
                                <div>
                                    <label for="partner-type" class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-handshake mr-2 text-pink-500"></i>Loại đối tác
                                    </label>
                                    <select id="partner-type" name="partner-type"
                                        class="select-focus w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200 bg-white">
                                        <option value="">Chọn loại đối tác</option>
                                        <option value="spa" {{ old('partner-type') == 'spa' ? 'selected' : '' }}>Spa</option>
                                        <option value="dental" {{ old('partner-type') == 'dental' ? 'selected' : '' }}>Nha khoa</option>
                                        <option value="affiliate" {{ old('partner-type') == 'affiliate' ? 'selected' : '' }}>Affiliate Marketing</option>
                                        <option value="spavanhakhoa" {{ old('partner-type') == 'spavanhakhoa' ? 'selected' : '' }}>Spa và Nha khoa</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Row 3: Passwords -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-lock mr-2 text-pink-500"></i>Mật khẩu
                                    </label>
                                    <div class="relative">
                                        <input type="password" id="password" name="password" placeholder="Nhập mật khẩu"
                                            class="input-focus w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200 pr-10"
                                            required>
                                        <button type="button"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-pink-500 transition-colors">
                                            <i class="fas fa-eye text-sm" id="togglePassword1"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label for="confirm-password" class="block text-sm font-medium text-gray-700 mb-1">
                                        <i class="fas fa-lock mr-2 text-pink-500"></i>Nhập lại mật khẩu
                                    </label>
                                    <div class="relative">
                                        <input type="password" id="confirm-password" name="password_confirmation" required
                                            placeholder="Nhập lại mật khẩu"
                                            class="input-focus w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200 pr-10">
                                        <button type="button"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-pink-500 transition-colors">
                                            <i class="fas fa-eye text-sm" id="togglePassword2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Chính sách đối tác -->
                            <div class="flex items-start space-x-3">
                                <input type="checkbox" id="terms" name="terms" value="1" required
                                    class="checkbox-custom mt-1" title="Bạn phải đồng ý với chính sách đối tác">
                                <label for="terms" class="text-sm text-gray-600 leading-relaxed">
                                    Tôi đồng ý với
                                    <a href="#" class="text-pink-500 hover:text-pink-600 font-medium underline"
                                        onclick="openPolicyModal()">
                                        Chính sách đối tác
                                    </a>
                                </label>
                            </div>

                            <!-- Nút đăng ký -->
                            <button type="submit" id="registerBtn"
                                class="w-full btn-disabled font-semibold py-3 px-4 rounded-lg transition-all duration-200 shadow-lg"
                                disabled>
                                <i class="fas fa-user-plus mr-2"></i>Tạo tài khoản MIỄN PHÍ
                            </button>
                        </form>

                        <!-- Đăng nhập -->
                        <div class="mt-6 text-center">
                            <p class="text-gray-600 text-sm">
                                Đã có tài khoản?
                                <a href="{{ url('/login') }}"
                                    class="text-pink-500 font-semibold hover:text-pink-600 hover:underline ml-1">
                                    Đăng nhập ngay
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Benefits -->
                <div class="benefits-sidebar lg:col-span-3 space-y-3">
                    <div class="benefit-card rounded-xl p-4 card-shadow">
                        <div class="benefit-icon w-10 h-10 rounded-full flex items-center justify-center mb-3">
                            <i class="fas fa-link text-white text-lg"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2 text-sm">💰 Link Affiliate</h3>
                        <p class="text-xs text-gray-600">Nhận link affiliate ngay khi đăng sản phẩm/dịch vụ</p>
                    </div>

                    <div class="benefit-card rounded-xl p-4 card-shadow">
                        <div class="benefit-icon w-10 h-10 rounded-full flex items-center justify-center mb-3">
                            <i class="fas fa-chart-line text-white text-lg"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2 text-sm">Hoa Hồng Cao</h3>
                        <p class="text-xs text-gray-600">Thu nhập hấp dẫn từ mỗi khách hàng và affiliate</p>
                    </div>

                    <div class="benefit-card rounded-xl p-4 card-shadow">
                        <div class="benefit-icon w-10 h-10 rounded-full flex items-center justify-center mb-3">
                            <i class="fas fa-gift text-white text-lg"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800 mb-2 text-sm">🎉 MIỄN PHÍ 100%</h3>
                        <p class="text-xs text-gray-600">Đăng ký và sử dụng hoàn toàn miễn phí</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Modal Chính sách đối tác -->
        <div id="policyModal" class="fixed inset-0 modal-overlay z-50 hidden">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-2xl shadow-2xl modal-content w-full max-w-4xl">
                    <!-- Header -->
                    <div class="flex items-center justify-between p-6 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-800">
                            <i class="fas fa-file-contract mr-2 text-pink-500"></i>
                            <span id="policyTitle">Chính sách đối tác</span>
                        </h2>
                        <button onclick="closePolicyModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <!-- Loading -->
                        <div id="policyLoading" class="text-center py-8">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-pink-500"></div>
                            <p class="mt-2 text-gray-600">Đang tải nội dung...</p>
                        </div>

                        <!-- Policy Content -->
                        <div class="policy-content mb-6 hidden" id="policyContent">
                            <!-- Nội dung sẽ được load từ AJAX -->
                        </div>

                        <!-- Error State -->
                        <div id="policyError" class="text-center py-8 hidden">
                            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Không thể tải nội dung</h3>
                            <p class="text-gray-600 mb-4">Vui lòng thử lại sau hoặc liên hệ hỗ trợ.</p>
                            <button onclick="loadPolicyContent()" class="px-4 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600">
                                Thử lại
                            </button>
                        </div>

                        <!-- Footer với ngày cập nhật -->
                        <div id="policyFooter" class="px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-lg mb-6 hidden">
                            <div class="text-center">
                                <div class="text-sm text-gray-500">
                                    <span id="updateDate"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Checkbox đồng ý trong modal -->
                        <div class="flex items-start space-x-3 mb-6">
                            <input type="checkbox" id="modalAgree" class="checkbox-custom mt-1" disabled>
                            <label for="modalAgree" class="text-sm text-gray-600">
                                Tôi đã đọc và hiểu rõ toàn bộ nội dung chính sách đối tác
                            </label>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end space-x-4">
                            <button onclick="closePolicyModal()" 
                                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                Đóng
                            </button>
                            <button id="agreeBtn" onclick="agreePolicy()" disabled
                                class="px-6 py-2 btn-disabled rounded-lg text-white font-semibold transition-colors">
                                Tôi đồng ý
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            let hasReadPolicy = false;
            let readTimer = null;
            let hasAgreedInModal = false;

            function openPolicyModal() {
                document.getElementById('policyModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                
                // Load nội dung chính sách
                loadPolicyContent();
            }

            function closePolicyModal() {
                document.getElementById('policyModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
                
                // Dừng timer nếu đang chạy
                if (readTimer) {
                    clearTimeout(readTimer);
                    readTimer = null;
                }
            }

            function loadPolicyContent() {
                // Hiển thị loading
                document.getElementById('policyLoading').classList.remove('hidden');
                document.getElementById('policyContent').classList.add('hidden');
                document.getElementById('policyError').classList.add('hidden');
                document.getElementById('policyFooter').classList.add('hidden');

                // Gọi AJAX để lấy nội dung từ database
                fetch('{{ route("home.chinhSachDoiTac") }}', {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success && data.thongtin) {
                        // Cập nhật title
                        if (data.thongtin.tieu_de) {
                            document.getElementById('policyTitle').textContent = data.thongtin.tieu_de;
                        }
                        
                        // Cập nhật nội dung (parse HTML từ CKEditor)
                        if (data.thongtin.noi_dung) {
                            document.getElementById('policyContent').innerHTML = data.thongtin.noi_dung;
                        } else {
                            document.getElementById('policyContent').innerHTML = '<p class="text-gray-600">Nội dung đang được cập nhật...</p>';
                        }
                        
                        // Cập nhật ngày cập nhật
                        if (data.thongtin.updated_at) {
                            const updateDate = new Date(data.thongtin.updated_at);
                            const formattedDate = updateDate.toLocaleDateString('vi-VN', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                            document.getElementById('updateDate').innerHTML = '📅 Cập nhật lần cuối: ' + formattedDate;
                            document.getElementById('policyFooter').classList.remove('hidden');
                        }
                        
                        // Hiển thị nội dung
                        document.getElementById('policyLoading').classList.add('hidden');
                        document.getElementById('policyContent').classList.remove('hidden');
                        
                        // Bắt đầu đếm thời gian đọc
                        startReadTimer();
                    } else {
                        throw new Error(data.message || 'Không tìm thấy nội dung');
                    }
                })
                .catch(error => {
                    console.error('Error loading policy:', error);
                    
                    // Fallback: Hiển thị nội dung mặc định
                    document.getElementById('policyContent').innerHTML = `
                        <div class="space-y-4">
                            <h3 class="text-lg font-semibold text-gray-900">Chính sách đối tác timngay.vn</h3>
                            <p class="text-gray-700">Nội dung chính sách đang được cập nhật. Vui lòng liên hệ với chúng tôi để biết thêm chi tiết.</p>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <p class="text-yellow-800 text-sm">⚠️ Không thể tải nội dung từ server. Hiển thị nội dung mặc định.</p>
                            </div>
                        </div>
                    `;
                    
                    document.getElementById('policyLoading').classList.add('hidden');
                    document.getElementById('policyContent').classList.remove('hidden');
                    
                    // Vẫn cho phép đọc và đồng ý
                    startReadTimer();
                });
            }

            function startReadTimer() {
                // Sau 3 giây mới cho phép đồng ý
                readTimer = setTimeout(() => {
                    hasReadPolicy = true;
                    const modalAgree = document.getElementById('modalAgree');
                    const agreeBtn = document.getElementById('agreeBtn');
                    
                    modalAgree.disabled = false;
                    modalAgree.addEventListener('change', function() {
                        if (this.checked) {
                            agreeBtn.disabled = false;
                            agreeBtn.classList.remove('btn-disabled');
                            agreeBtn.classList.add('bg-gradient-to-r', 'from-pink-500', 'to-rose-400', 'hover:from-pink-600', 'hover:to-rose-500');
                        } else {
                            agreeBtn.disabled = true;
                            agreeBtn.classList.add('btn-disabled');
                            agreeBtn.classList.remove('bg-gradient-to-r', 'from-pink-500', 'to-rose-400', 'hover:from-pink-600', 'hover:to-rose-500');
                        }
                    });
                }, 3000);
            }

            function agreePolicy() {
                const modalAgree = document.getElementById('modalAgree');
                if (!modalAgree.checked) return;

                // Đánh dấu đã đồng ý trong modal
                hasAgreedInModal = true;

                // Tích checkbox ngoài
                const termsCheckbox = document.getElementById('terms');
                termsCheckbox.checked = true;
                
                // Kích hoạt nút đăng ký
                enableRegisterButton();
                
                // Đóng modal
                closePolicyModal();
            }

            function enableRegisterButton() {
                const registerBtn = document.getElementById('registerBtn');
                registerBtn.disabled = false;
                registerBtn.classList.remove('btn-disabled');
                registerBtn.classList.add('bg-gradient-to-r', 'from-pink-500', 'to-rose-400', 'hover:from-pink-600', 'hover:to-rose-500', 'transform', 'hover:scale-105');
            }

            function disableRegisterButton() {
                const registerBtn = document.getElementById('registerBtn');
                registerBtn.disabled = true;
                registerBtn.classList.add('btn-disabled');
                registerBtn.classList.remove('bg-gradient-to-r', 'from-pink-500', 'to-rose-400', 'hover:from-pink-600', 'hover:to-rose-500', 'transform', 'hover:scale-105');
            }

            // Xử lý khi checkbox ngoài thay đổi
            document.getElementById('terms').addEventListener('change', function() {
                if (this.checked) {
                    // Nếu tích mà chưa đồng ý trong modal, mở modal
                    if (!hasAgreedInModal) {
                        this.checked = false; // Bỏ tích tạm thời
                        openPolicyModal();
                        return;
                    }
                    enableRegisterButton();
                } else {
                    // Nếu bỏ tích, reset trạng thái modal
                    hasAgreedInModal = false;
                    const modalAgree = document.getElementById('modalAgree');
                    if (modalAgree) {
                        modalAgree.checked = false;
                    }
                    disableRegisterButton();
                }
            });

            // Toggle password visibility for first password field
            document.getElementById('togglePassword1').addEventListener('click', function() {
                const passwordInput = document.getElementById('password');
                const icon = this;

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });

            // Toggle password visibility for confirm password field
            document.getElementById('togglePassword2').addEventListener('click', function() {
                const passwordInput = document.getElementById('confirm-password');
                const icon = this;

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });

            // Custom checkbox animation
            document.getElementById('terms').addEventListener('change', function() {
                if (this.checked) {
                    this.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 150);
                }
            });

            // Đóng modal khi click outside
            document.getElementById('policyModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closePolicyModal();
                }
            });
        </script>
        
        <script>
            (function() {
                function c() {
                    var b = a.contentDocument || a.contentWindow.document;
                    if (b) {
                        var d = b.createElement('script');
                        d.innerHTML =
                            "window.__CF$cv$params={r:'96c7bfd9629c8bd0',t:'MTc1NDc0NzcwOC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
                        b.getElementsByTagName('head')[0].appendChild(d)
                    }
                }
                if (document.body) {
                    var a = document.createElement('iframe');
                    a.height = 1;
                    a.width = 1;
                    a.style.position = 'absolute';
                    a.style.top = 0;
                    a.style.left = 0;
                    a.style.border = 'none';
                    a.style.visibility = 'hidden';
                    document.body.appendChild(a);
                    if ('loading' !== document.readyState) c();
                    else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
                    else {
                        var e = document.onreadystatechange || function() {};
                        document.onreadystatechange = function(b) {
                            e(b);
                            'loading' !== document.readyState && (document.onreadystatechange = e, c())
                        }
                    }
                }
            })();
        </script>
    </section>

@endsection

