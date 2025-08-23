@extends('admin_spa')

@section('main_spa')
<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
            <div class="flex items-center space-x-4">
                <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-3 rounded-xl">
                    <i class="fas fa-edit text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                        Sửa dịch vụ
                    </h1>
                    <p class="text-gray-500 mt-1">Cập nhật thông tin dịch vụ spa và làm đẹp</p>
                </div>
            </div>
            <a href="{{ route('dichvu.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300">
                <i class="fas fa-arrow-left mr-2"></i>
                Quay lại
            </a>
        </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
        <div class="bg-gradient-to-r from-pink-500 to-purple-600 text-white p-6">
            <h2 class="text-2xl font-bold">Thông tin dịch vụ</h2>
            <p class="text-pink-100 mt-1">Điền đầy đủ thông tin để cập nhật dịch vụ</p>
        </div>

        <form action="{{ route('dichvu.update', $dichvu->id) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')
            
            <!-- Service Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-spa text-pink-500 mr-2"></i>
                    Tên dịch vụ <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" required 
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                       placeholder="Nhập tên dịch vụ..."
                       value="{{ old('name', $dichvu->name) }}">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Price and Duration Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-money-bill-wave text-green-500 mr-2"></i>
                        Giá dịch vụ (VNĐ) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="price" required min="0" 
                               class="w-full px-4 py-3 pr-12 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                               placeholder="500000"
                               value="{{ old('price', $dichvu->price) }}">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="text-gray-500 text-sm">VNĐ</span>
                        </div>
                    </div>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Duration -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-clock text-blue-500 mr-2"></i>
                        Thời gian thực hiện (phút) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="duration" required min="15" step="15"
                               class="w-full px-4 py-3 pr-16 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                               placeholder="60"
                               value="{{ old('duration', $dichvu->duration) }}">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="text-gray-500 text-sm">phút</span>
                        </div>
                    </div>
                    @error('duration')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-toggle-on text-purple-500 mr-2"></i>
                    Trạng thái
                </label>
                <select name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200">
                    <option value="active" {{ old('status', $dichvu->status ? 'active' : 'paused') == 'active' ? 'selected' : '' }}>Đang hoạt động</option>
                    <option value="paused" {{ old('status', $dichvu->status ? 'active' : 'paused') == 'paused' ? 'selected' : '' }}>Tạm dừng</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Short Description -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-align-left text-indigo-500 mr-2"></i>
                    Mô tả ngắn
                </label>
                <textarea name="short_description" rows="3" 
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                          placeholder="Mô tả ngắn gọn về dịch vụ...">{{ old('short_description', $dichvu->short_description) }}</textarea>
                @error('short_description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Price Description -->
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-info-circle text-orange-500 mr-2"></i>
                    Mô tả giá tiền
                </label>
                <textarea name="price_description" rows="4" 
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-200"
                          placeholder="Mô tả chi tiết về giá cả, bao gồm những gì trong dịch vụ...">{{ old('price_description', $dichvu->price_description) }}</textarea>
              
                @error('price_description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('dichvu.index') }}" class="px-8 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-medium transition-all duration-200 flex items-center space-x-2">
                    <i class="fas fa-times"></i>
                    <span>Hủy</span>
                </a>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 text-white rounded-xl hover:from-pink-600 hover:to-purple-700 font-medium transition-all duration-200 flex items-center space-x-2 shadow-lg hover:shadow-xl">
                    <i class="fas fa-save"></i>
                    <span>Lưu dịch vụ</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
