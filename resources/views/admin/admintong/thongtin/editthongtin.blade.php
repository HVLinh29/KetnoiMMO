
@extends('admin')

@section('main_admin')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Sửa thông tin</h1>
                    <p class="mt-2 text-gray-600">Chỉnh sửa thông tin: <span class="font-semibold text-blue-600">{{ $thongtin->ten_thong_tin }}</span></p>
                </div>
                <a href="{{ route('admin.thongtin') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Quay lại
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-6 bg-gradient-to-r from-green-500 to-blue-600">
                <h2 class="text-xl font-semibold text-white">✏️ Form sửa thông tin</h2>
            </div>

            <form action="{{ route('admin.thongtin.update', $thongtin->id) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')

                <!-- Tên thông tin -->
                <div>
                    <label for="ten_thong_tin" class="block text-sm font-semibold text-gray-700 mb-2">
                        Tên thông tin <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="ten_thong_tin" 
                           name="ten_thong_tin" 
                           value="{{ old('ten_thong_tin', $thongtin->ten_thong_tin) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors @error('ten_thong_tin') border-red-500 @enderror"
                           placeholder="Nhập tên thông tin..."
                           required>
                    @error('ten_thong_tin')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nội dung với CKEditor -->
                <div>
                    <label for="noi_dung" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nội dung <span class="text-red-500">*</span>
                    </label>
                    <div class="border border-gray-300 rounded-lg overflow-hidden @error('noi_dung') border-red-500 @enderror">
                        <textarea id="noi_dung" 
                                  name="noi_dung" 
                                  rows="8"
                                  placeholder="Nhập nội dung chi tiết..."
                                  required>{{ old('noi_dung', $thongtin->noi_dung) }}</textarea>
                    </div>
                    @error('noi_dung')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lưu ý -->
                <div>
                    <label for="luu_y" class="block text-sm font-semibold text-gray-700 mb-2">
                        Lưu ý <span class="text-gray-400">(Tùy chọn)</span>
                    </label>
                    <textarea id="luu_y" 
                              name="luu_y" 
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors resize-none"
                              placeholder="Nhập các lưu ý quan trọng...">{{ old('luu_y', $thongtin->luu_y) }}</textarea>
                </div>

                <!-- Câu hỏi -->
                <div>
                    <label for="cau_hoi" class="block text-sm font-semibold text-gray-700 mb-2">
                        Câu hỏi <span class="text-gray-400">(Tùy chọn)</span>
                    </label>
                    <input type="text" 
                           id="cau_hoi" 
                           name="cau_hoi" 
                           value="{{ old('cau_hoi', $thongtin->cau_hoi) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors"
                           placeholder="Nhập câu hỏi liên quan...">
                </div>

                <!-- Câu trả lời -->
                <div>
                    <label for="cau_tra_loi" class="block text-sm font-semibold text-gray-700 mb-2">
                        Câu trả lời <span class="text-gray-400">(Tùy chọn)</span>
                    </label>
                    <textarea id="cau_tra_loi" 
                              name="cau_tra_loi" 
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-colors resize-none"
                              placeholder="Nhập câu trả lời tương ứng...">{{ old('cau_tra_loi', $thongtin->cau_tra_loi) }}</textarea>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <button type="button" 
                            onclick="window.history.back()"
                            class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition-colors">
                        Hủy bỏ
                    </button>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-green-500 to-blue-600 hover:from-green-600 hover:to-blue-700 text-white font-medium rounded-lg transition-all transform hover:scale-105 shadow-lg">
                        💾 Cập nhật thông tin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- CKEditor 4 Script -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    // Đợi DOM load xong
    document.addEventListener('DOMContentLoaded', function() {
        // Khởi tạo CKEditor với cấu hình đơn giản
        CKEDITOR.replace('noi_dung', {
            height: 300,
            language: 'en',
            toolbar: [
                ['Bold', 'Italic', 'Underline', 'Strike'],
                ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent'],
                ['JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'],
                ['Link', 'Unlink'],
                ['TextColor', 'BGColor'],
                ['Format', 'Font', 'FontSize'],
                ['Source', 'Maximize']
            ],
            format_tags: 'p;h1;h2;h3;h4;h5;h6;pre;address;div',
            removePlugins: 'elementspath',
            resize_enabled: false
        });
    });

    // Đảm bảo CKEditor được cập nhật trước khi submit form
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Cập nhật tất cả CKEditor instances
                for (var instanceName in CKEDITOR.instances) {
                    CKEDITOR.instances[instanceName].updateElement();
                }
            });
        }
    });
</script>
@endsection
