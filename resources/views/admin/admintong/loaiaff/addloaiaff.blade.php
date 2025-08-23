
@extends('admin')

@section('main_admin')
<div class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">➕ Thêm loại sản phẩm mới</h1>
                    <p class="text-gray-600">Tạo loại sản phẩm mới cho hệ thống</p>
                </div>
                <a href="{{ route('admin.loaiaff') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Quay lại
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">📝 Thông tin loại sản phẩm</h2>
            </div>
            
            <form action="{{ route('admin.loaiaff.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                
                <!-- Tên loại sản phẩm -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            Tên loại sản phẩm
                            <span class="text-red-500 ml-1">*</span>
                        </span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           placeholder="Nhập tên loại sản phẩm "
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('name') border-red-500 @enderror"
                           required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Mô tả -->
                <div class="space-y-2">
                    <label for="description" class="block text-sm font-medium text-gray-700">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Mô tả
                        </span>
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              placeholder="Nhập mô tả chi tiết về loại sản phẩm này..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Trạng thái -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Trạng thái
                            <span class="text-red-500 ml-1">*</span>
                        </span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Đang hoạt động -->
                        <label class="relative flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-green-300 transition-all duration-200 group">
                            <input type="radio" 
                                   name="status" 
                                   value="1" 
                                   {{ old('status', '1') == '1' ? 'checked' : '' }}
                                   class="sr-only">
                            <div class="flex items-center w-full">
                                <div class="flex-shrink-0">
                                    <div class="w-6 h-6 border-2 border-gray-300 rounded-full flex items-center justify-center group-hover:border-green-500 transition-colors duration-200">
                                        <div class="w-3 h-3 bg-green-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                                    </div>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center">
                                        <span class="text-2xl mr-2">✅</span>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Đang hoạt động</p>
                                            <p class="text-xs text-gray-500">Loại sản phẩm sẽ hiển thị và có thể sử dụng</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Tạm dừng -->
                        <label class="relative flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-red-300 transition-all duration-200 group">
                            <input type="radio" 
                                   name="status" 
                                   value="0" 
                                   {{ old('status') == '0' ? 'checked' : '' }}
                                   class="sr-only">
                            <div class="flex items-center w-full">
                                <div class="flex-shrink-0">
                                    <div class="w-6 h-6 border-2 border-gray-300 rounded-full flex items-center justify-center group-hover:border-red-500 transition-colors duration-200">
                                        <div class="w-3 h-3 bg-red-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                                    </div>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center">
                                        <span class="text-2xl mr-2">⏸️</span>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Tạm dừng</p>
                                            <p class="text-xs text-gray-500">Loại sản phẩm sẽ bị ẩn và không thể sử dụng</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.loaiaff') }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Hủy bỏ
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Tạo loại sản phẩm
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Card -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mt-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">💡 Lưu ý quan trọng</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Tên loại sản phẩm nên ngắn gọn và dễ hiểu</li>
                            <li>Mô tả giúp người dùng hiểu rõ hơn về loại sản phẩm này</li>
                            <li>Số lượng sản phẩm sẽ được tự động cập nhật khi thêm sản phẩm mới</li>
                            <li>Trạng thái "Tạm dừng" sẽ ẩn loại sản phẩm khỏi danh sách công khai</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Radio button selection effect
document.addEventListener('DOMContentLoaded', function() {
    const radioButtons = document.querySelectorAll('input[name="status"]');
    const labels = document.querySelectorAll('label[class*="border-2"]');
    
    function updateSelection() {
        labels.forEach((label, index) => {
            const radio = radioButtons[index];
            const circle = label.querySelector('.w-6.h-6 > div');
            
            if (radio.checked) {
                if (radio.value === '1') {
                    label.classList.add('border-green-500', 'bg-green-50');
                    label.classList.remove('border-gray-200', 'border-red-500', 'bg-red-50');
                    circle.classList.add('opacity-100');
                    circle.classList.remove('opacity-0');
                } else {
                    label.classList.add('border-red-500', 'bg-red-50');
                    label.classList.remove('border-gray-200', 'border-green-500', 'bg-green-50');
                    circle.classList.add('opacity-100');
                    circle.classList.remove('opacity-0');
                }
            } else {
                label.classList.add('border-gray-200');
                label.classList.remove('border-green-500', 'bg-green-50', 'border-red-500', 'bg-red-50');
                circle.classList.add('opacity-0');
                circle.classList.remove('opacity-100');
            }
        });
    }
    
    radioButtons.forEach(radio => {
        radio.addEventListener('change', updateSelection);
    });
    
    // Initial selection
    updateSelection();
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    
    if (!name) {
        e.preventDefault();
        alert('Vui lòng nhập tên loại sản phẩm!');
        document.getElementById('name').focus();
        return false;
    }
    
    if (name.length < 2) {
        e.preventDefault();
        alert('Tên loại sản phẩm phải có ít nhất 2 ký tự!');
        document.getElementById('name').focus();
        return false;
    }
});
</script>
@endsection
