@extends('admin_spa')

@section('main_spa')
    <div class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <div class="flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-3 rounded-xl">
                        <i class="fas fa-user-edit text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1
                            class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                            Chỉnh sửa thông tin cá nhân
                        </h1>
                        <p class="text-gray-500 mt-1">Cập nhật thông tin tài khoản của bạn</p>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf

                <!-- Fullname -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-user text-pink-500 mr-2"></i>
                        Họ và tên <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="fullname" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        placeholder="Nhập họ và tên..." value="{{ old('fullname', $user->fullname) }}">
                    @error('fullname')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope text-green-500 mr-2"></i>
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        placeholder="Nhập email..." value="{{ old('email', $user->email) }}">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-phone text-blue-500 mr-2"></i>
                        Số điện thoại
                    </label>
                    <input type="text" name="phone"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        placeholder="Nhập số điện thoại..." value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-store text-pink-500 mr-2"></i>
                        Tên shop <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="ten_shop" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        placeholder="Nhập tên shop..." value="{{ old('ten_shop', $user->ten_shop) }}">
                    @error('ten_shop')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left text-pink-500 mr-2"></i>
                        Mô tả <span class="text-red-500">*</span>
                    </label>
                    <textarea name="mo_ta" required rows="10"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200 resize-vertical"
                        placeholder="Nhập mô tả shop của bạn...">{{ old('mo_ta', $user->mo_ta) }}</textarea>
                    @error('mo_ta')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-store text-pink-500 mr-2"></i>
                        Liên hệ Tiktok <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="lien_he_tiktok" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        placeholder="Nhập liên hệ để người dùng liên hệ(VD: SĐT, Link Fb, Link TikTok)..."
                        value="{{ old('lien_he_tiktok', $user->lien_he_tiktok) }}">
                    @error('lien_he_tiktok')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                 <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-store text-pink-500 mr-2"></i>
                        Liên hệ Shopee <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="lien_he_shoppe" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        placeholder="Nhập liên hệ để người dùng liên hệ(VD: SĐT, Link Fb, Link TikTok)..."
                        value="{{ old('lien_he_shoppe', $user->lien_he_shoppe) }}">
                    @error('lien_he_shoppe')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                 <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-store text-pink-500 mr-2"></i>
                        Liên hệ Đại lý <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="lien_he_daily" required
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                        placeholder="Nhập liên hệ để người dùng liên hệ(VD: SĐT, Link Fb, Link TikTok)..."
                        value="{{ old('lien_he_daily', $user->lien_he_daily) }}">
                    @error('lien_he_daily')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Avatar -->
                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-image text-orange-500 mr-2"></i>
                        Ảnh đại diện
                    </label>
                    <div class="flex items-center space-x-4">
                        <div
                            class="w-20 h-20 rounded-full overflow-hidden border border-gray-200 flex items-center justify-center bg-pink-100 text-pink-600 text-xl font-bold uppercase select-none">
                            @if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar))
                                <img id="avatarPreview" src="{{ Storage::url('avatars/' . $user->avatar) }}" alt="avatar"
                                    class="object-cover w-full h-full">
                            @else
                                <span id="avatarInitial">{{ mb_substr($user->fullname, 0, 1) }}</span>
                                <img id="avatarPreview" src="" alt=""
                                    class="object-cover w-full h-full hidden">
                            @endif
                        </div>
                        <input type="file" name="avatar" accept="image/*" id="avatarInput" class="block">
                    </div>
                    @error('avatar')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ url()->previous() }}"
                        class="px-8 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-all duration-200 flex items-center space-x-2">
                        <i class="fas fa-times"></i>
                        <span>Hủy</span>
                    </a>
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 text-white rounded-xl hover:from-pink-600 hover:to-purple-700 font-medium transition-all duration-200 flex items-center space-x-2 shadow-lg hover:shadow-xl">
                        <i class="fas fa-save"></i>
                        <span>Lưu thông tin</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('avatarInput');
            const preview = document.getElementById('avatarPreview');
            const initial = document.getElementById('avatarInitial');

            if (input) {
                input.addEventListener('change', function(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            preview.classList.remove('hidden');
                            if (initial) initial.classList.add('hidden');
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
@endsection
