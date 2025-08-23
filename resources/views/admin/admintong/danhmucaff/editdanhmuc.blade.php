
@extends('admin')

@section('main_admin')
<div class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">✏️ Chỉnh sửa danh mục sản phẩm</h1>
                    <p class="text-gray-600">Cập nhật thông tin danh mục: <span class="font-semibold text-blue-600">{{ $category->name }}</span></p>
                </div>
                <a href="{{ route('admin.categoryaff') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Quay lại
                </a>
            </div>
        </div>

        <!-- Current Info Card -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-lg p-6 mb-6 text-white">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-white bg-opacity-20 rounded-full p-3 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold">Thông tin hiện tại</h3>
                        <p class="text-indigo-100">ID: #{{ $category->id }} | Tạo lúc: {{ $category->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="flex items-center">
                        @if($category->status == 1)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-2"></span>
                                Đang hoạt động
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <span class="w-2 h-2 bg-red-400 rounded-full mr-2"></span>
                                Tạm dừng
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">📝 Cập nhật thông tin</h2>
            </div>
            
            <form action="{{ route('admin.categoryaff.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Tên danh mục -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            Tên danh mục
                            <span class="text-red-500 ml-1">*</span>
                        </span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $category->name) }}"
                           placeholder="Nhập tên danh mục (VD: Điện thoại Samsung, Laptop Gaming...)"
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

                <!-- Loại sản phẩm -->
                <div class="space-y-2">
                    <label for="product_type_id" class="block text-sm font-medium text-gray-700">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            Loại sản phẩm
                            <span class="text-red-500 ml-1">*</span>
                        </span>
                    </label>
                    <select id="product_type_id" 
                            name="product_type_id" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('product_type_id') border-red-500 @enderror"
                            required>
                        <option value="">-- Chọn loại sản phẩm --</option>
                        @foreach($loaiAffs as $type)
                            <option value="{{ $type->id }}" {{ old('product_type_id', $category->product_type_id) == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_type_id')
                        <p class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Từ khóa SEO -->
                <div class="space-y-2">
                    <label for="keywords" class="block text-sm font-medium text-gray-700">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                            </svg>
                            Từ khóa SEO
                        </span>
                    </label>
                    <input type="text" 
                           id="keywords" 
                           name="keywords" 
                           value="{{ old('keywords', $category->keywords) }}"
                           placeholder="Nhập từ khóa SEO, cách nhau bằng dấu phẩy (VD: điện thoại, smartphone, mobile...)"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('keywords') border-red-500 @enderror">
                    @error('keywords')
                        <p class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                 <!-- Từ khóa SEO -->
                <div class="space-y-2">
                    <label for="sale" class="block text-sm font-medium text-gray-700">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                            </svg>
                           Hoa hồng
                        </span>
                    </label>
                    <input type="text" 
                           id="sale" 
                           name="sale" 
                           value="{{ old('sale', $category->sale) }}"
                           placeholder="Nhập hoa hồng (VD: 10%, 20%...)"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('sale') border-red-500 @enderror">
                    @error('sale')
                        <p class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Hình ảnh danh mục -->
                <div class="space-y-2">
                    <label for="image" class="block text-sm font-medium text-gray-700">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Hình ảnh danh mục
                        </span>
                    </label>
                    
                    <!-- Hiển thị ảnh hiện tại -->
                    @if($category->image)
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Hình ảnh hiện tại:</p>
                            <div class="relative inline-block">
                                <img src="{{ asset('storage/' . $category->image) }}" 
                                     alt="{{ $category->name }}" 
                                     class="w-32 h-32 object-cover rounded-lg border-2 border-gray-200 shadow-sm">
                                <div class="absolute -top-2 -right-2">
                                    <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">Hiện tại</span>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Upload ảnh mới -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors duration-200">
                        <input type="file" 
                               id="image" 
                               name="image" 
                               accept="image/*"
                               class="hidden"
                               onchange="previewImage(this)">
                        <label for="image" class="cursor-pointer">
                            <div class="space-y-2">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="text-sm text-gray-600">
                                    <span class="font-medium text-blue-600 hover:text-blue-500">Chọn ảnh mới</span>
                                    <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF tối đa 2MB</p>
                                </div>
                            </div>
                        </label>
                    </div>
                    
                    <!-- Preview ảnh mới -->
                    <div id="imagePreview" class="hidden mt-4">
                        <p class="text-sm text-gray-600 mb-2">Ảnh mới sẽ thay thế:</p>
                        <div class="relative inline-block">
                            <img id="previewImg" 
                                 src="" 
                                 alt="Preview" 
                                 class="w-32 h-32 object-cover rounded-lg border-2 border-blue-300 shadow-sm">
                            <div class="absolute -top-2 -right-2">
                                <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full">Mới</span>
                            </div>
                            <button type="button" 
                                    onclick="removePreview()" 
                                    class="absolute -top-2 -left-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition-colors">
                                ×
                            </button>
                        </div>
                    </div>
                    
                    @error('image')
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
                              placeholder="Nhập mô tả chi tiết về danh mục này..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('description') border-red-500 @enderror">{{ old('description', $category->description) }}</textarea>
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
                                   {{ old('status', $category->status) == '1' ? 'checked' : '' }}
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
                                            <p class="text-xs text-gray-500">Danh mục sẽ hiển thị và có thể sử dụng</p>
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
                                   {{ old('status', $category->status) == '0' ? 'checked' : '' }}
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
                                            <p class="text-xs text-gray-500">Danh mục sẽ bị ẩn và không thể sử dụng</p>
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
                    <a href="{{ route('admin.categoryaff') }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Hủy bỏ
                    </a>
                    <button type="button" 
                            onclick="resetForm()"
                            class="px-6 py-3 border border-yellow-300 bg-yellow-50 hover:bg-yellow-100 text-yellow-700 font-medium rounded-lg transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Khôi phục
                    </button>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Cập nhật danh mục
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Card -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-6 mt-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-amber-800">⚠️ Lưu ý khi chỉnh sửa</h3>
                    <div class="mt-2 text-sm text-amber-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Thay đổi tên danh mục sẽ ảnh hưởng đến tất cả sản phẩm thuộc danh mục này</li>
                            <li>Chuyển trạng thái sang "Tạm dừng" sẽ ẩn danh mục khỏi danh sách công khai</li>
                            <li>Các sản phẩm thuộc danh mục "Tạm dừng" vẫn tồn tại nhưng không hiển thị</li>
                            <li>Từ khóa SEO giúp tối ưu hóa tìm kiếm cho danh mục</li>
                            <li>Hình ảnh nên có kích thước 400x400px để hiển thị tốt nhất</li>
                            <li>Sử dụng nút "Khôi phục" để trở về dữ liệu ban đầu</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Store original values for reset functionality
const originalValues = {
    name: "{{ $category->name }}",
    product_type_id: "{{ $category->product_type_id }}",
    keywords: "{{ $category->keywords }}",
    description: "{{ $category->description }}",
    status: "{{ $category->status }}"
};

// Image preview functionality
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Remove image preview
function removePreview() {
    document.getElementById('image').value = '';
    document.getElementById('imagePreview').classList.add('hidden');
    document.getElementById('previewImg').src = '';
}

// Reset form to original values
function resetForm() {
    document.getElementById('name').value = originalValues.name;
    document.getElementById('product_type_id').value = originalValues.product_type_id;
    document.getElementById('keywords').value = originalValues.keywords;
    document.getElementById('description').value = originalValues.description;
    
    // Reset image
    document.getElementById('image').value = '';
    document.getElementById('imagePreview').classList.add('hidden');
    
    // Reset radio buttons
    const statusRadios = document.querySelectorAll('input[name="status"]');
    statusRadios.forEach(radio => {
        radio.checked = radio.value === originalValues.status;
    });
    
    updateSelection();
    
    // Show confirmation
    const toast = document.createElement('div');
    toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
    toast.textContent = '✅ Đã khôi phục dữ liệu ban đầu!';
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        toast.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 2000);
}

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
    
    // Make updateSelection globally available
    window.updateSelection = updateSelection;
    
    radioButtons.forEach(radio => {
        radio.addEventListener('change', updateSelection);
    });
    
    // Initial selection
    updateSelection();
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const productTypeId = document.getElementById('product_type_id').value;
    const imageFile = document.getElementById('image').files[0];
    
    if (!name) {
        e.preventDefault();
        alert('Vui lòng nhập tên danh mục!');
        document.getElementById('name').focus();
        return false;
    }
    
    if (name.length < 2) {
        e.preventDefault();
        alert('Tên danh mục phải có ít nhất 2 ký tự!');
        document.getElementById('name').focus();
        return false;
    }
    
    if (!productTypeId) {
        e.preventDefault();
        alert('Vui lòng chọn loại sản phẩm!');
        document.getElementById('product_type_id').focus();
        return false;
    }
    
    // Validate image file if selected
    if (imageFile) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        const maxSize = 2 * 1024 * 1024; // 2MB
        
        if (!allowedTypes.includes(imageFile.type)) {
            e.preventDefault();
            alert('Chỉ chấp nhận file ảnh định dạng JPG, PNG, GIF!');
            return false;
        }
        
        if (imageFile.size > maxSize) {
            e.preventDefault();
            alert('Kích thước file ảnh không được vượt quá 2MB!');
            return false;
        }
    }
});

// Success/Error messages
@if(session('success'))
    const successToast = document.createElement('div');
    successToast.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
    successToast.textContent = '✅ {{ session('success') }}';
    document.body.appendChild(successToast);
    
    setTimeout(() => {
        successToast.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        successToast.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(successToast);
        }, 300);
    }, 3000);
@endif

@if(session('error'))
    const errorToast = document.createElement('div');
    errorToast.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
    errorToast.textContent = '❌ {{ session('error') }}';
    document.body.appendChild(errorToast);
    
    setTimeout(() => {
        errorToast.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        errorToast.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(errorToast);
        }, 300);
    }, 3000);
@endif
</script>
@endsection
