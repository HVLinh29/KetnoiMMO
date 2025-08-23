
@extends('admin')

@section('main_admin')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Thêm Bài Viết Mới</h1>
            <p class="mt-3 text-lg text-gray-600">Tạo một bài viết mới cho website của bạn</p>
        </div>

        <!-- Form -->
        <div class="bg-white/90 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-white/30">
            <div class="bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 h-2"></div>
            <form action="{{ route('admin.post.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                @csrf
                
                <!-- Category Selection -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="group">
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                            <div class="w-2 h-2 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full mr-2"></div>
                            Danh Mục <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <select id="category_id" name="category_id" 
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-300 bg-gradient-to-r from-blue-50/50 to-purple-50/50 hover:from-blue-50 hover:to-purple-50 @error('category_id') border-red-400 @enderror">
                                <option value="">🏷️ Chọn danh mục</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        @error('category_id')
                            <div class="text-red-500 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="group">
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                            <div class="w-2 h-2 bg-gradient-to-r from-green-400 to-blue-500 rounded-full mr-2"></div>
                            Trạng Thái <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <select id="status" name="status" 
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 bg-gradient-to-r from-green-50/50 to-blue-50/50 hover:from-green-50 hover:to-blue-50 @error('status') border-red-400 @enderror">
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>✅ Hoạt động</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>🔒 Ẩn</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        @error('status')
                            <div class="text-red-500 text-sm mt-1 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Post Name -->
                <div class="group">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <div class="w-2 h-2 bg-gradient-to-r from-pink-400 to-red-500 rounded-full mr-2"></div>
                        Tên Bài Viết <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="w-full px-4 py-3 pl-12 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 transition-all duration-300 bg-gradient-to-r from-pink-50/50 to-red-50/50 hover:from-pink-50 hover:to-red-50 @error('name') border-red-400 @enderror"
                               placeholder="Nhập tên bài viết...">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                    </div>
                    @error('name')
                        <div class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Slug (Auto-generated) -->
                <div class="group">
                    <label for="slug" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <div class="w-2 h-2 bg-gradient-to-r from-indigo-400 to-purple-500 rounded-full mr-2"></div>
                        Slug (Tự động tạo)
                    </label>
                    <div class="relative">
                        <input type="text" id="slug" name="slug" value="{{ old('slug') }}" readonly
                               class="w-full px-4 py-3 pl-12 border-2 border-gray-200 rounded-xl bg-gradient-to-r from-indigo-50/50 to-purple-50/50 text-gray-600"
                               placeholder="Slug sẽ được tạo tự động...">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                            </svg>
                        </div>
                    </div>
                    @error('slug')
                        <div class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Short Description -->
                <div class="group">
                    <label for="short_description" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <div class="w-2 h-2 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full mr-2"></div>
                        Mô Tả Ngắn <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <textarea id="short_description" name="short_description" rows="3"
                                  class="w-full px-4 py-3 pl-12 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-all duration-300 resize-none bg-gradient-to-r from-yellow-50/50 to-orange-50/50 hover:from-yellow-50 hover:to-orange-50 @error('short_description') border-red-400 @enderror"
                                  placeholder="Nhập mô tả ngắn cho bài viết...">{{ old('short_description') }}</textarea>
                        <div class="absolute top-3 left-0 flex items-center pl-3">
                            <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                            </svg>
                        </div>
                    </div>
                    @error('short_description')
                        <div class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                    <p class="text-sm text-gray-500 mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Tối đa 200 ký tự
                    </p>
                </div>

                <!-- Image Upload -->
                <div class="group">
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <div class="w-2 h-2 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full mr-2"></div>
                        Hình Ảnh <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="border-2 border-dashed border-emerald-300 rounded-2xl p-8 text-center hover:border-emerald-400 transition-all duration-300 bg-gradient-to-br from-emerald-50/50 via-teal-50/30 to-cyan-50/50 hover:from-emerald-50 hover:via-teal-50 hover:to-cyan-50 @error('image') border-red-400 @enderror">
                        <input type="file" id="image" name="image" accept="image/*" class="hidden">
                        <div id="imagePreview" class="hidden mb-6">
                            <div class="relative inline-block">
                                <img id="previewImg" src="" alt="Preview" class="max-w-xs mx-auto rounded-2xl shadow-lg border-4 border-white">
                                <div class="absolute -top-2 -right-2 bg-gradient-to-r from-emerald-400 to-teal-500 text-white rounded-full p-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div id="uploadArea" class="cursor-pointer group">
                            <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-10 h-10 text-white" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <p class="text-gray-700 font-semibold text-lg mb-2">📸 Nhấp để chọn ảnh</p>
                            <p class="text-gray-500">PNG, JPG, GIF tối đa 10MB</p>
                        </div>
                    </div>
                    @error('image')
                        <div class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Description (CKEditor) -->
                <div class="group">
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <div class="w-2 h-2 bg-gradient-to-r from-violet-400 to-purple-500 rounded-full mr-2"></div>
                        Nội Dung Bài Viết <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="border-2 border-gray-200 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-violet-400 focus-within:border-violet-400 transition-all duration-300 bg-gradient-to-r from-violet-50/50 to-purple-50/50">
                        <textarea id="description" name="description" rows="10"
                                  class="w-full px-4 py-3 border-0 focus:ring-0 @error('description') border-red-400 @enderror"
                                  placeholder="Nhập nội dung bài viết...">{{ old('description') }}</textarea>
                    </div>
                    @error('description')
                        <div class="text-red-500 text-sm mt-1 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-gradient-to-r from-blue-200 to-purple-200">
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        <span class="flex items-center justify-center">
                            <div class="w-6 h-6 mr-3 bg-white/20 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            💾 Lưu Bài Viết
                        </span>
                    </button>
                    <a href="{{ route('admin.post') }}" 
                       class="flex-1 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl text-center">
                        <span class="flex items-center justify-center">
                            <div class="w-6 h-6 mr-3 bg-white/20 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                            </div>
                            🔙 Quay Lại
                        </span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
<div id="messageContainer" class="fixed top-4 right-4 z-50">
    <div class="bg-gradient-to-r from-green-400 to-emerald-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center border border-white/20 backdrop-blur-sm">
        <div class="w-8 h-8 mr-3 bg-white/20 rounded-full flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
</div>
@endif

@if(session('error'))
<div id="messageContainer" class="fixed top-4 right-4 z-50">
    <div class="bg-gradient-to-r from-red-400 to-pink-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center border border-white/20 backdrop-blur-sm">
        <div class="w-8 h-8 mr-3 bg-white/20 rounded-full flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        <span class="font-semibold">{{ session('error') }}</span>
    </div>
</div>
@endif

<!-- CKEditor 4 -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<script>
// Initialize CKEditor
CKEDITOR.replace('description', {
    height: 300,
    toolbar: [
        { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates'] },
        { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
        { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'SpellChecker', 'Scayt'] },
        '/',
        { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
        { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
        { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
        { name: 'insert', items: ['Image', 'Flash', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
        '/',
        { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
        { name: 'colors', items: ['TextColor', 'BGColor'] },
        { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
    ]
});

// Auto-generate slug from name
document.getElementById('name').addEventListener('input', function() {
    const name = this.value;
    const slug = generateSlug(name);
    document.getElementById('slug').value = slug;
});

function generateSlug(text) {
    return text
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[đĐ]/g, 'd')
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
}

// Image upload preview
document.getElementById('uploadArea').addEventListener('click', function() {
    document.getElementById('image').click();
});

document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
            document.getElementById('uploadArea').innerHTML = `
                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-green-400 to-emerald-500 rounded-2xl flex items-center justify-center">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <p class="text-green-600 font-bold text-lg mb-2">✅ Đã chọn: ${file.name}</p>
                <p class="text-gray-500">Nhấp để thay đổi ảnh khác</p>
            `;
        };
        reader.readAsDataURL(file);
    }
});

// Character counter for short description
document.getElementById('short_description').addEventListener('input', function() {
    const current = this.value.length;
    const max = 200;
    const remaining = max - current;
    
    let counterEl = document.getElementById('char_counter');
    if (!counterEl) {
        counterEl = document.createElement('p');
        counterEl.id = 'char_counter';
        counterEl.className = 'text-sm text-gray-500 mt-1 flex items-center';
        this.parentNode.appendChild(counterEl);
    }
    
    counterEl.innerHTML = `
        <svg class="w-4 h-4 mr-1 ${remaining < 0 ? 'text-red-400' : 'text-gray-400'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        ${current}/${max} ký tự
    `;
    counterEl.className = remaining < 0 ? 'text-sm text-red-500 mt-1 flex items-center' : 'text-sm text-gray-500 mt-1 flex items-center';
});

// Auto hide messages
setTimeout(function() {
    const messageContainer = document.getElementById('messageContainer');
    if (messageContainer) {
        messageContainer.style.opacity = '0';
        messageContainer.style.transform = 'translateX(100%)';
        setTimeout(() => {
            messageContainer.style.display = 'none';
        }, 300);
    }
}, 5000);

// Add floating animation to form elements
document.querySelectorAll('.group').forEach((group, index) => {
    group.style.animationDelay = `${index * 0.1}s`;
    group.classList.add('animate-fade-in-up');
});

// Add CSS animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fade-in-up {
        animation: fade-in-up 0.6s ease-out forwards;
    }
`;
document.head.appendChild(style);
</script>
@endsection
