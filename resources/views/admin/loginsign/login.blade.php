{{-- <!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Kết nối Spa & Nha khoa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass-effect {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: '{{ session('success') }}',
            });
        </script>
    @endif
    <div class="w-full max-w-md">
        <!-- Logo và tiêu đề -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-full shadow-lg mb-4">
                <i class="fas fa-spa text-2xl text-indigo-600"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Chào mừng bạn!</h1>
            <p class="text-indigo-100">Đến với trang web kết nối Spa, Nha khoa và tìm kiếm sản phẩm</p>
        </div>

        <!-- Form đăng nhập -->
        <div class="glass-effect rounded-2xl p-8 shadow-2xl">
            <form class="space-y-6" method="POST" action="{{ route('login.process') }}">
                @csrf
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-white mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email
                    </label>
                    <input type="email" id="email" name="email" placeholder="Nhập email của bạn"
                        class="input-focus w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/70 focus:outline-none focus:border-white/50 transition-all duration-200"
                        required>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-white mb-2">
                        <i class="fas fa-lock mr-2"></i>Mật khẩu
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" placeholder="Nhập mật khẩu"
                            class="input-focus w-full px-4 py-3 bg-white/20 border border-white/30 rounded-lg text-white placeholder-white/70 focus:outline-none focus:border-white/50 transition-all duration-200 pr-12"
                            required>
                        <button type="button"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-white/70 hover:text-white transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Quên mật khẩu -->
                <div class="text-right">
                    <a href="#" class="text-sm text-white/80 hover:text-white transition-colors">
                        Quên mật khẩu?
                    </a>
                </div>

                <!-- Nút đăng nhập -->
                <button type="submit"
                    class="w-full bg-white text-indigo-600 font-semibold py-3 px-4 rounded-lg hover:bg-indigo-50 transition-all duration-200 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Đăng nhập
                </button>
            </form>


            <!-- Đăng ký -->
            <div class="mt-8 text-center">
                <p class="text-white/80">
                    Bạn chưa có tài khoản?
                    <a href="{{route('register.form')}}" class="text-white font-semibold hover:underline ml-1">
                        Đăng ký ngay
                    </a>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-white/60 text-sm">
                © 2024 Spa & Nha khoa Connect. Tất cả quyền được bảo lưu.
            </p>
        </div>
    </div>



    <script>
        // Toggle password visibility
        document.querySelector('.fa-eye').addEventListener('click', function() {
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
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML =
                        "window.__CF$cv$params={r:'96c7b85cb7148bd0',t:'MTc1NDc0NzQwMi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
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

</html> --}}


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

        .glass-effect {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(236, 72, 153, 0.1);
        }
    </style>

<section class="gradient-bg min-h-[70vh] flex items-center justify-center p-4">
        @if (session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                });
            </script>
        @endif

        @if (session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    text: '{{ session('success') }}',
                });
            </script>
        @endif

        <div class="w-full max-w-md">
            <!-- Logo và tiêu đề -->
            <div class="text-center mb-8 mt-16">
                <div class="flex items-center justify-center space-x-2 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-green-500 rounded-lg flex items-center justify-center shadow-md">
                        <i class="fas fa-search text-white text-xl"></i>
                    </div>
                    <span class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent cursor-pointer" onclick="window.location.href='{{ route('home') }}'">timngay.vn</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Chào mừng trở lại!</h1>
                <p class="text-gray-600">Đăng nhập để tiếp tục sử dụng dịch vụ</p>
            </div>

            <!-- Form đăng nhập -->
            <div class="glass-effect rounded-2xl p-8 card-shadow">
                <form class="space-y-6" method="POST" action="{{ route('login.process') }}">
                    @csrf
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2 text-pink-500"></i>Email
                        </label>
                        <input type="email" id="email" name="email" placeholder="Nhập email của bạn"
                            class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200"
                            required>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2 text-pink-500"></i>Mật khẩu
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="Nhập mật khẩu"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none transition-all duration-200 pr-12"
                                required>
                            <button type="button" id="togglePassword"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-pink-500 transition-colors">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Quên mật khẩu -->
                    <div class="text-right">
                        <a href="#" id="forgotPassword" class="text-sm text-pink-500 hover:text-pink-600 transition-colors hover:underline">
                            Quên mật khẩu?
                        </a>
                    </div>

                    <!-- Nút đăng nhập -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-500 to-rose-400 hover:from-pink-600 hover:to-rose-500 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Đăng nhập
                    </button>
                </form>

                <!-- Đăng ký -->
                <div class="mt-8 text-center">
                    <p class="text-gray-600">
                        Bạn chưa có tài khoản?
                        <a href="{{route('register.form')}}" class="text-pink-500 font-semibold hover:text-pink-600 hover:underline ml-1">
                            Đăng ký ngay
                        </a>
                    </p>
                </div>
            </div>

        </div>

        <script>
            // Toggle password visibility
            document.getElementById('togglePassword').addEventListener('click', function() {
                const passwordInput = document.getElementById('password');
                const icon = this.querySelector('i');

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

            // Forgot password alert
            document.getElementById('forgotPassword').addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    icon: 'info',
                    title: 'Quên mật khẩu?',
                    html: 'Nếu bạn muốn lấy lại mật khẩu, hãy liên lạc với chúng tôi qua:<br><br><a href="https://chatgpt.com/c/68a454ad-4e10-8324-ac7f-21d81ac710ea" target="_blank" class="text-blue-500 hover:underline">https://chatgpt.com/c/68a454ad-4e10-8324-ac7f-21d81ac710ea</a>',
                    confirmButtonText: 'Đã hiểu',
                    confirmButtonColor: '#ec4899'
                });
            });
        </script>

        <script>
            (function() {
                function c() {
                    var b = a.contentDocument || a.contentWindow.document;
                    if (b) {
                        var d = b.createElement('script');
                        d.innerHTML =
                            "window.__CF$cv$params={r:'96c7b85cb7148bd0',t:'MTc1NDc0NzQwMi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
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


