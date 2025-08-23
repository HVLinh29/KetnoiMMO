
@extends('admin')

@section('main_admin')
<section class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen p-6">
    <div class="max-w-6xl mx-auto">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">🚀 Tạo SEO Mới</h1>
                    <p class="text-gray-600">Tối ưu hóa SEO cho trang web của bạn</p>
                </div>
                <div class="text-right">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        SEO Manager
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.seo.store') }}" method="POST" enctype="multipart/form-data" id="seoForm">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Main Form -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Basic Info -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            📄 Thông Tin Cơ Bản
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Page *</label>
                                <input type="text" name="page" value="{{ old('page') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('page') border-red-500 @enderror"
                                       placeholder="Nhập tên page..." required>
                                @error('page')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Author *</label>
                                <input type="text" name="author" value="{{ old('author') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('author') border-red-500 @enderror"
                                       placeholder="Tên tác giả..." required>
                                @error('author')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Meta Tags -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            🏷️ Meta Tags
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Meta Title *</label>
                                <textarea name="meta_title" rows="2" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('meta_title') border-red-500 @enderror"
                                          placeholder="Tiêu đề meta..." required>{{ old('meta_title') }}</textarea>
                                @error('meta_title')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Meta Description *</label>
                                <textarea name="meta_description" rows="2" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('meta_description') border-red-500 @enderror"
                                          placeholder="Mô tả meta..." required>{{ old('meta_description') }}</textarea>
                                @error('meta_description')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Meta Keywords *</label>
                                <textarea name="meta_keywords" rows="2" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('meta_keywords') border-red-500 @enderror"
                                          placeholder="Từ khóa meta (cách nhau bằng dấu phẩy)..." required>{{ old('meta_keywords') }}</textarea>
                                @error('meta_keywords')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Open Graph -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            📱 Open Graph (Facebook)
                        </h2>
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">OG Title *</label>
                                    <textarea name="og_title" rows="2" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('og_title') border-red-500 @enderror"
                                              placeholder="Tiêu đề OG..." required>{{ old('og_title') }}</textarea>
                                    @error('og_title')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">OG Type *</label>
                                    <input type="text" name="og_type" value="{{ old('og_type') }}" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('og_type') border-red-500 @enderror"
                                           placeholder="website, article..." required>
                                    @error('og_type')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">OG Description *</label>
                                <textarea name="og_description" rows="2" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('og_description') border-red-500 @enderror"
                                          placeholder="Mô tả OG..." required>{{ old('og_description') }}</textarea>
                                @error('og_description')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">OG URL *</label>
                                    <input type="url" name="og_url" value="{{ old('og_url') }}" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('og_url') border-red-500 @enderror"
                                           placeholder="https://example.com" required>
                                    @error('og_url')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">OG Site Name *</label>
                                    <input type="text" name="og_site_name" value="{{ old('og_site_name') }}" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('og_site_name') border-red-500 @enderror"
                                           placeholder="Tên website..." required>
                                    @error('og_site_name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Twitter Card -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            🐦 Twitter Card
                        </h2>
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Twitter Card *</label>
                                    <input type="text" name="twitter_card" value="{{ old('twitter_card') }}" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('twitter_card') border-red-500 @enderror"
                                           placeholder="summary, summary_large_image..." required>
                                    @error('twitter_card')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Twitter Title *</label>
                                    <textarea name="twitter_title" rows="2" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('twitter_title') border-red-500 @enderror"
                                              placeholder="Tiêu đề Twitter..." required>{{ old('twitter_title') }}</textarea>
                                    @error('twitter_title')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Twitter Description *</label>
                                <textarea name="twitter_description" rows="2" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none @error('twitter_description') border-red-500 @enderror"
                                          placeholder="Mô tả Twitter..." required>{{ old('twitter_description') }}</textarea>
                                @error('twitter_description')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Additional Settings -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            ⚙️ Cài Đặt Khác
                        </h2>
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Canonical URL *</label>
                                    <input type="url" name="canonical" value="{{ old('canonical') }}" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('canonical') border-red-500 @enderror"
                                           placeholder="https://example.com/canonical" required>
                                    @error('canonical')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Theme Color *</label>
                                    <input type="text" name="theme_color" value="{{ old('theme_color') }}" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('theme_color') border-red-500 @enderror"
                                           placeholder="#ffffff" required>
                                    @error('theme_color')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Schema Markup -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            🔧 Schema Markup
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Schema</label>
                                <textarea name="scheme" rows="5" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 font-mono text-sm @error('scheme') border-red-500 @enderror"
                                          placeholder='Nhập schema markup...'></textarea>
                                @error('scheme')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Schema 1</label>
                                <textarea name="scheme1" rows="5" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 font-mono text-sm @error('scheme1') border-red-500 @enderror"
                                          placeholder='Nhập schema markup 1...'></textarea>
                                @error('scheme1')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Schema 2</label>
                                <textarea name="scheme2" rows="5" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 font-mono text-sm @error('scheme2') border-red-500 @enderror"
                                          placeholder='Nhập schema markup 2...'></textarea>
                                @error('scheme2')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Schema 3</label>
                                <textarea name="scheme3" rows="5" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 font-mono text-sm @error('scheme3') border-red-500 @enderror"
                                          placeholder='Nhập schema markup 3...'></textarea>
                                @error('scheme3')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    
                    <!-- Image Uploads -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            🖼️ Hình Ảnh
                        </h2>
                        
                        <!-- OG Image -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">OG Image</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors duration-200 @error('og_image') border-red-500 @enderror">
                                <input type="file" name="og_image" id="og_image" accept="image/*" class="hidden" onchange="previewImage(this, 'og_preview')">
                                <label for="og_image" class="cursor-pointer">
                                    <div id="og_preview" class="mb-3">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <p class="text-sm text-gray-600">Click để chọn OG Image</p>
                                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF (Max: 2MB)</p>
                                </label>
                            </div>
                            @error('og_image')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Twitter Image -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Twitter Image</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors duration-200 @error('twitter_image') border-red-500 @enderror">
                                <input type="file" name="twitter_image" id="twitter_image" accept="image/*" class="hidden" onchange="previewImage(this, 'twitter_preview')">
                                <label for="twitter_image" class="cursor-pointer">
                                    <div id="twitter_preview" class="mb-3">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <p class="text-sm text-gray-600">Click để chọn Twitter Image</p>
                                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF (Max: 2MB)</p>
                                </label>
                            </div>
                            @error('twitter_image')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                            🎯 Thao Tác
                        </h2>
                        <div class="space-y-3">
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg">
                                ✨ Tạo SEO
                            </button>
                            <button type="button" onclick="resetForm()" 
                                    class="w-full bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg">
                                🔄 Làm Mới
                            </button>
                            <a href="{{ route('admin.seo') }}" 
                               class="w-full bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg text-center block">
                                ❌ Hủy
                            </a>
                        </div>
                    </div>

                    <!-- SEO Tips -->
                    <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl shadow-lg p-6 border border-yellow-200">
                        <h3 class="text-lg font-semibold text-yellow-800 mb-3 flex items-center">
                            💡 SEO Tips
                        </h3>
                        <ul class="text-sm text-yellow-700 space-y-2">
                            <li class="flex items-start">
                                <span class="text-yellow-500 mr-2">•</span>
                                Meta title nên từ 50-60 ký tự
                            </li>
                            <li class="flex items-start">
                                <span class="text-yellow-500 mr-2">•</span>
                                Meta description nên từ 150-160 ký tự
                            </li>
                            <li class="flex items-start">
                                <span class="text-yellow-500 mr-2">•</span>
                                Sử dụng từ khóa chính trong title
                            </li>
                            <li class="flex items-start">
                                <span class="text-yellow-500 mr-2">•</span>
                                Hình ảnh OG kích thước 1200x630px
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Preview image function with remove button
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.innerHTML = `
                        <div class="relative">
                            <img src="${e.target.result}" class="max-w-full h-32 object-cover rounded-lg mx-auto shadow-md">
                            <button type="button" onclick="removeImage('${input.id}', '${previewId}')" 
                                    class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs transition-colors duration-200">
                                ×
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">${input.files[0].name}</p>
                    `;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Remove image function
        function removeImage(inputId, previewId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            
            input.value = '';
            preview.innerHTML = `
                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            `;
        }

        // Reset form function - no confirmation needed
        function resetForm() {
            // Reset all form fields
            document.getElementById('seoForm').reset();
            
            // Reset image previews
            removeImage('og_image', 'og_preview');
            removeImage('twitter_image', 'twitter_preview');
            
            // Remove error classes
            document.querySelectorAll('.border-red-500').forEach(element => {
                element.classList.remove('border-red-500');
            });
            
            // Show success message
            showNotification('Form đã được làm mới!', 'success');
        }

        // Show notification function
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full ${
                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Form validation on submit - only check required fields
        document.getElementById('seoForm').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('input[required], textarea[required]');
            let hasError = false;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('border-red-500');
                    hasError = true;
                } else {
                    field.classList.remove('border-red-500');
                }
            });
            
            if (hasError) {
                e.preventDefault();
                showNotification('Vui lòng điền đầy đủ các trường bắt buộc!', 'error');
                
                // Scroll to first error
                const firstError = this.querySelector('.border-red-500');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        // Auto-resize textareas
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = this.scrollHeight + 'px';
            });
        });

        // Remove error styling on input
        document.querySelectorAll('input, textarea').forEach(field => {
            field.addEventListener('input', function() {
                if (this.classList.contains('border-red-500')) {
                    this.classList.remove('border-red-500');
                }
            });
        });
    </script>
</section>
@endsection
