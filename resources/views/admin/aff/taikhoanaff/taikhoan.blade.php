@extends('admin_aff')

@section('main_aff')
    <!-- Thêm đoạn này trong Blade view sau khi load toastr -->
    <script>
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif

        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif
    </script>

    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-3 rounded-xl">
                        <i class="fas fa-user-cog text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1
                            class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                            Thông tin tài khoản
                        </h1>
                        <p class="text-gray-500 mt-1">Quản lý thông tin cá nhân của bạn</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('profile.edit') }}"
                        class="bg-blue-100 hover:bg-blue-200 text-blue-600 px-4 py-2 rounded-xl font-semibold transition-all duration-300 flex items-center space-x-2">
                        <i class="fas fa-edit"></i>
                        <span>Chỉnh sửa</span>
                    </a>
                </div>

            </div>
        </div>

        <!-- Account Information Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Personal Information Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
                <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-6">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white">Thông tin cá nhân</h2>
                            <p class="text-pink-100 text-sm">Thông tin tài khoản của bạn</p>
                        </div>
                    </div>
                </div>

                <div class="p-8 space-y-6">
                    <div class="flex justify-center">
                        <div
                            class="w-24 h-24 rounded-full border-4 border-pink-500 flex items-center justify-center bg-pink-100 text-pink-600 text-5xl font-bold uppercase select-none">
                            @if ($user->avatar)
                                <img src="{{ Storage::url('avatars/' . $user->avatar) }}"
                                    alt="Avatar của {{ $user->fullname }}" class="w-full h-full object-cover rounded-full">
                            @else
                                {{ mb_substr($user->fullname, 0, 1) }}
                            @endif

                        </div>
                    </div>

                    <!-- Name -->
                    <div
                        class="flex items-center space-x-4 p-4 bg-gradient-to-r from-pink-50 to-purple-50 rounded-xl border border-pink-100">
                        <div class="bg-pink-100 p-3 rounded-lg">
                            <i class="fas fa-user-circle text-pink-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Họ và tên</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1">{{ $user->fullname }}</p>
                        </div>

                    </div>

                    <!-- Email -->
                    <div
                        class="flex items-center space-x-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-envelope text-blue-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Email</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1">{{ $user->email }}</p>
                        </div>

                    </div>

                    <!-- Phone -->
                    <div
                        class="flex items-center space-x-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-phone text-green-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Số điện thoại</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1">{{ $user->phone }}</p>
                        </div>

                    </div>

                    <!-- Account Status -->
                    <div
                        class="flex items-center space-x-4 p-4 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl border border-yellow-100">
                        <div class="bg-yellow-100 p-3 rounded-lg">
                            <i class="fas fa-shield-alt text-yellow-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Trạng thái tài
                                khoản</label>
                            <div class="flex items-center space-x-2 mt-1">
                                @if ($user->status === 'đã duyệt')
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-2 text-xs"></i>
                                        Đã duyệt
                                    </span>
                                @elseif ($user->status === 'khóa')
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-2 text-xs"></i>
                                        Khóa
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-exclamation-circle mr-2 text-xs"></i>
                                        Chưa duyệt
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shop Information Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-purple-100 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-6">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                            <i class="fas fa-store text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white">Thông tin gian hàng</h2>
                            <p class="text-purple-100 text-sm">Chi tiết về gian hàng của bạn</p>
                        </div>
                    </div>
                </div>

                <div class="p-8 space-y-6">
                    <!-- Shop Name -->
                    <div
                        class="flex items-center space-x-4 p-4 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl border border-purple-100">
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-store text-purple-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Tên Shop</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1">{{ $user->ten_shop ?? 'Chưa cập nhật' }}</p>
                        </div>

                    </div>

                    <!-- Description -->
                    <div
                        class="flex items-start space-x-4 p-4 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-100">
                        <div class="bg-indigo-100 p-3 rounded-lg">
                            <i class="fas fa-align-left text-indigo-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Mô tả</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1 leading-relaxed">
                                {{ $user->mo_ta ?? 'Chưa có mô tả' }}
                            </p>
                        </div>

                    </div>
                    
                    <!-- liên hệ -->
                    <div
                        class="flex items-start space-x-4 p-4 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-100">
                        <div class="bg-indigo-100 p-3 rounded-lg">
                            <i class="fas fa-align-left text-indigo-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Liên hệ Tiktok</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1 leading-relaxed">
                                {{ $user->lien_he_tiktok ?? 'Chưa có liên hệ' }}
                            </p>
                        </div>

                    </div>
                     <!-- liên hệ -->
                    <div
                        class="flex items-start space-x-4 p-4 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-100">
                        <div class="bg-indigo-100 p-3 rounded-lg">
                            <i class="fas fa-align-left text-indigo-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Liên hệ Shoppe</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1 leading-relaxed">
                                {{ $user->lien_he_shoppe ?? 'Chưa có liên hệ' }}
                            </p>
                        </div>

                    </div>
                     <!-- liên hệ -->
                    <div
                        class="flex items-start space-x-4 p-4 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-100">
                        <div class="bg-indigo-100 p-3 rounded-lg">
                            <i class="fas fa-align-left text-indigo-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Liên hệ Đại lý</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1 leading-relaxed">
                                {{ $user->lien_he_daily ?? 'Chưa có liên hệ' }}
                            </p>
                        </div>

                    </div>

                    <!-- Total Views -->
                    <div
                        class="flex items-center space-x-4 p-4 bg-gradient-to-r from-teal-50 to-cyan-50 rounded-xl border border-teal-100">
                        <div class="bg-teal-100 p-3 rounded-lg">
                            <i class="fas fa-eye text-teal-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Số lượt xem</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1">{{ number_format($totalViews) }} lượt</p>
                        </div>
                    </div>

                    <!-- Total Clicks -->
                    <div
                        class="flex items-center space-x-4 p-4 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl border border-orange-100">
                        <div class="bg-orange-100 p-3 rounded-lg">
                            <i class="fas fa-mouse-pointer text-orange-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Số lượt click</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1">{{ number_format($totalClicks) }} lượt</p>
                        </div>
                    </div>

                    <!-- Registration Date -->
                    <div
                        class="flex items-center space-x-4 p-4 bg-gradient-to-r from-rose-50 to-pink-50 rounded-xl border border-rose-100">
                        <div class="bg-rose-100 p-3 rounded-lg">
                            <i class="fas fa-calendar-plus text-rose-600 text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <label class="text-sm font-medium text-gray-500 uppercase tracking-wider">Ngày đăng ký</label>
                            <p class="text-lg font-semibold text-gray-800 mt-1">{{ $user->created_at->format('d/m/Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Change Password Modal -->
        <div id="changePasswordModal"
            class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
                <div class="bg-gradient-to-r from-yellow-500 to-orange-600 p-6 rounded-t-2xl">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                                <i class="fas fa-key text-white text-lg"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white">Đổi mật khẩu</h3>
                        </div>
                        <button onclick="closePasswordModal()"
                            class="text-white hover:text-yellow-200 transition-colors duration-200">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <form id="changePasswordForm" action="{{ route('admin.change-password') }}" method="POST"
                    class="p-8 space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu hiện tại</label>
                        <div class="relative">
                            <input type="password" id="currentPassword" name="current_password" required
                                class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200"
                                placeholder="Nhập mật khẩu hiện tại">
                            <button type="button" onclick="togglePassword('currentPassword')"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i id="currentPasswordIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu mới</label>
                        <div class="relative">
                            <input type="password" id="newPassword" name="new_password" required minlength="8"
                                class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200"
                                placeholder="Nhập mật khẩu mới">
                            <button type="button" onclick="togglePassword('newPassword')"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i id="newPasswordIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="mt-2 text-xs text-gray-500">
                            Mật khẩu phải có ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường và số
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Xác nhận mật khẩu mới</label>
                        <div class="relative">
                            <input type="password" id="confirmPassword" name="new_password_confirmation" required
                                minlength="8"
                                class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200"
                                placeholder="Nhập lại mật khẩu mới">
                            <button type="button" onclick="togglePassword('confirmPassword')"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i id="confirmPasswordIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Password Strength Indicator -->
                    <div class="space-y-2">
                        <div class="text-sm font-medium text-gray-700">Độ mạnh mật khẩu:</div>
                        <div class="flex space-x-1">
                            <div class="h-2 bg-gray-200 rounded-full flex-1"></div>
                            <div class="h-2 bg-gray-200 rounded-full flex-1"></div>
                            <div class="h-2 bg-gray-200 rounded-full flex-1"></div>
                            <div class="h-2 bg-gray-200 rounded-full flex-1"></div>
                        </div>
                        <div class="text-xs text-gray-500">Yếu</div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t">
                        <button type="button" onclick="closePasswordModal()"
                            class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition-colors duration-200">
                            Hủy
                        </button>
                        <button type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 text-white rounded-xl font-medium shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-key mr-2"></i>
                            Đổi mật khẩu
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Additional Actions -->
        <div class="mt-8 bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Cài đặt bảo mật</h3>
                    <p class="text-gray-500 text-sm mt-1">Quản lý mật khẩu và bảo mật tài khoản</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button onclick="openPasswordModal()"
                        class="bg-yellow-100 hover:bg-yellow-200 text-yellow-700 px-4 py-2 rounded-xl font-medium transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-key text-sm"></i>
                        <span>Đổi mật khẩu</span>
                    </button>
                    <form action="{{ route('logoutaff') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-xl font-medium transition-colors duration-200 flex items-center space-x-2">
                            <i class="fas fa-sign-out-alt text-sm"></i>
                            <span>Đăng xuất</span>
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        function openPasswordModal() {
            document.getElementById('changePasswordModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closePasswordModal() {
            document.getElementById('changePasswordModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Password Toggle Function
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            console.log('Input:', input); // Kiểm tra input có tồn tại không

            const button = input.nextElementSibling;
            console.log('Button:', button); // Kiểm tra button

            const icon = button.querySelector('i');
            console.log('Icon:', icon); // Kiểm tra icon

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Password Strength Checker
        document.addEventListener('DOMContentLoaded', function() {
            const newPasswordInput = document.getElementById('newPassword');
            const strengthBars = document.querySelectorAll('#changePasswordModal .h-2');
            const strengthText = document.querySelector('#changePasswordModal .text-xs.text-gray-500');

            if (newPasswordInput) {
                newPasswordInput.addEventListener('input', function() {
                    const password = this.value;
                    const strength = calculatePasswordStrength(password);
                    updatePasswordStrength(strength, strengthBars, strengthText);
                });
            }
        });

        function calculatePasswordStrength(password) {
            let strength = 0;

            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            return Math.min(strength, 4);
        }

        function updatePasswordStrength(strength, bars, textElement) {
            const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];
            const texts = ['Rất yếu', 'Yếu', 'Trung bình', 'Mạnh'];

            bars.forEach((bar, index) => {
                bar.className = 'h-2 rounded-full flex-1';
                if (index < strength) {
                    bar.classList.add(colors[Math.min(strength - 1, 3)]);
                } else {
                    bar.classList.add('bg-gray-200');
                }
            });

            if (textElement && strength > 0) {
                textElement.textContent = texts[Math.min(strength - 1, 3)];
                textElement.className =
                    `text-xs ${strength >= 3 ? 'text-green-600' : strength >= 2 ? 'text-yellow-600' : 'text-red-600'}`;
            }
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const editModal = document.getElementById('editProfileModal');
            const passwordModal = document.getElementById('changePasswordModal');

            if (event.target === editModal) {
                closeEditModal();
            }
            if (event.target === passwordModal) {
                closePasswordModal();
            }
        });
    </script>
@endsection
