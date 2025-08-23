
@extends('admin')

@section('main_admin')
    <!-- Form Sửa SEO -->
    <section class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen p-6">
        <div class="max-w-6xl mx-auto">
            <!-- Success/Error Messages -->
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            <!-- Header -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">✏️ Sửa SEO</h1>
                        <p class="text-gray-600">Cập nhật thông tin SEO cho trang: <strong>{{ $seo->page }}</strong></p>
                    </div>
                    <div class="text-right">
                        <div class="bg-gradient-to-r from-orange-500 to-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                            Edit Mode - ID: {{ $seo->id }}
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.seo.update', $seo->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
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
                                    <input type="text" name="page" id="page" value="{{ old('page', $seo->page) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('page') border-red-500 @enderror"
                                           placeholder="Nhập tên page..." required>
                                    @error('page')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Author *</label>
                                    <input type="text" name="author" id="author" value="{{ old('author', $seo->author) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('author') border-red-500 @enderror"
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
                                    <textarea name="meta_title" id="meta_title" rows="2" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none @error('meta_title') border-red-500 @enderror"
                                              placeholder="Tiêu đề meta..." required>{{ old('meta_title', $seo->meta_title) }}</textarea>
                                    @error('meta_title')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Meta Description *</label>
                                    <textarea name="meta_description" id="meta_description" rows="2" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none @error('meta_description') border-red-500 @enderror"
                                              placeholder="Mô tả meta..." required>{{ old('meta_description', $seo->meta_description) }}</textarea>
                                    @error('meta_description')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Meta Keywords *</label>
                                    <textarea name="meta_keywords" id="meta_keywords" rows="2" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none @error('meta_keywords') border-red-500 @enderror"
                                              placeholder="Từ khóa meta (cách nhau bằng dấu phẩy)..." required>{{ old('meta_keywords', $seo->meta_keywords) }}</textarea>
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
                                        <textarea name="og_title" id="og_title" rows="2" 
                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none @error('og_title') border-red-500 @enderror"
                                                  placeholder="Tiêu đề OG..." required>{{ old('og_title', $seo->og_title) }}</textarea>
                                        @error('og_title')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">OG Type *</label>
                                        <input type="text" name="og_type" id="og_type" value="{{ old('og_type', $seo->og_type) }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('og_type') border-red-500 @enderror"
                                               placeholder="website, article..." required>
                                        @error('og_type')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">OG Description *</label>
                                    <textarea name="og_description" id="og_description" rows="2" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none @error('og_description') border-red-500 @enderror"
                                              placeholder="Mô tả OG..." required>{{ old('og_description', $seo->og_description) }}</textarea>
                                    @error('og_description')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">OG URL *</label>
                                        <input type="url" name="og_url" id="og_url" value="{{ old('og_url', $seo->og_url) }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('og_url') border-red-500 @enderror"
                                               placeholder="https://example.com" required>
                                        @error('og_url')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">OG Site Name *</label>
                                        <input type="text" name="og_site_name" id="og_site_name" value="{{ old('og_site_name', $seo->og_site_name) }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('og_site_name') border-red-500 @enderror"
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
                                        <input type="text" name="twitter_card" id="twitter_card" value="{{ old('twitter_card', $seo->twitter_card) }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('twitter_card') border-red-500 @enderror"
                                               placeholder="summary, summary_large_image..." required>
                                        @error('twitter_card')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Twitter Title *</label>
                                        <textarea name="twitter_title" id="twitter_title" rows="2" 
                                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none @error('twitter_title') border-red-500 @enderror"
                                                  placeholder="Tiêu đề Twitter..." required>{{ old('twitter_title', $seo->twitter_title) }}</textarea>
                                        @error('twitter_title')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Twitter Description *</label>
                                    <textarea name="twitter_description" id="twitter_description" rows="2" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none @error('twitter_description') border-red-500 @enderror"
                                              placeholder="Mô tả Twitter..." required>{{ old('twitter_description', $seo->twitter_description) }}</textarea>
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
                                        <input type="url" name="canonical" id="canonical" value="{{ old('canonical', $seo->canonical) }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('canonical') border-red-500 @enderror"
                                               placeholder="https://example.com/canonical" required>
                                        @error('canonical')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Theme Color *</label>
                                        <input type="text" name="theme_color" id="theme_color" value="{{ old('theme_color', $seo->theme_color) }}"
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('theme_color') border-red-500 @enderror"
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
                                    <textarea name="scheme" id="scheme" rows="5" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 font-mono text-sm @error('scheme') border-red-500 @enderror"
                                              placeholder='Nhập schema markup...'>{{ old('scheme', $seo->scheme) }}</textarea>
                                    @error('scheme')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Schema 1</label>
                                    <textarea name="scheme1" id="scheme1" rows="5" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 font-mono text-sm @error('scheme1') border-red-500 @enderror"
                                              placeholder='Nhập schema markup 1...'>{{ old('scheme1', $seo->scheme1) }}</textarea>
                                    @error('scheme1')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Schema 2</label>
                                    <textarea name="scheme2" id="scheme2" rows="5" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 font-mono text-sm @error('scheme2') border-red-500 @enderror"
                                              placeholder='Nhập schema markup 2...'>{{ old('scheme2', $seo->scheme2) }}</textarea>
                                    @error('scheme2')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Schema 3</label>
                                    <textarea name="scheme3" id="scheme3" rows="5" 
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 font-mono text-sm @error('scheme3') border-red-500 @enderror"
                                              placeholder='Nhập schema markup 3...'>{{ old('scheme3', $seo->scheme3) }}</textarea>
                                    @error('scheme3')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        
                        <!-- Current Images Display -->
                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                                🖼️ Hình Ảnh Hiện Tại
                            </h2>
                            
                            <!-- Current OG Image -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">OG Image Hiện Tại</label>
                                <div class="border rounded-lg p-4 bg-gray-50">
                                    @if($seo->og_image)
                                        <div class="text-center">
                                            <img src="{{ Storage::url($seo->og_image) }}" alt="OG Image" class="max-w-full h-32 object-cover rounded-lg mx-auto shadow-md mb-2">
                                           
                                        </div>
                                    @else
                                        <div class="text-center">
                                            <div class="bg-gradient-to-br from-blue-100 to-purple-100 rounded-lg p-8 mb-2">
                                                <svg class="mx-auto h-16 w-16 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-sm text-gray-600">Chưa có OG Image</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Current Twitter Image -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Twitter Image Hiện Tại</label>
                                <div class="border rounded-lg p-4 bg-gray-50">
                                    @if($seo->twitter_image)
                                        <div class="text-center">
                                            <img src="{{ Storage::url($seo->twitter_image) }}" alt="Twitter Image" class="max-w-full h-32 object-cover rounded-lg mx-auto shadow-md mb-2">
                                           
                                        </div>
                                    @else
                                        <div class="text-center">
                                            <div class="bg-gradient-to-br from-green-100 to-teal-100 rounded-lg p-8 mb-2">
                                                <svg class="mx-auto h-16 w-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-sm text-gray-600">Chưa có Twitter Image</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- New Image Uploads -->
                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                                📤 Cập Nhật Hình Ảnh
                            </h2>
                            
                            <!-- New OG Image -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">OG Image Mới</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-orange-400 transition-colors duration-200">
                                    <input type="file" name="og_image" id="og_image" accept="image/*" class="hidden" onchange="previewImage(this, 'og_preview')">
                                    <label for="og_image" class="cursor-pointer">
                                        <div id="og_preview" class="mb-3">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-600">Click để chọn OG Image mới</p>
                                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, GIF (Max: 2MB)</p>
                                    </label>
                                </div>
                                @error('og_image')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Twitter Image -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Twitter Image Mới</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-orange-400 transition-colors duration-200">
                                    <input type="file" name="twitter_image" id="twitter_image" accept="image/*" class="hidden" onchange="previewImage(this, 'twitter_preview')">
                                    <label for="twitter_image" class="cursor-pointer">
                                        <div id="twitter_preview" class="mb-3">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-600">Click để chọn Twitter Image mới</p>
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
                                        class="w-full bg-gradient-to-r from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg">
                                    💾 Cập Nhật SEO
                                </button>
                                <button type="button" onclick="resetForm()" 
                                        class="w-full bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg">
                                    🔄 Khôi Phục
                                </button>
                                <a href="{{ route('admin.seo') }}" 
                                   class="w-full bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg text-center block">
                                    ❌ Hủy
                                </a>
                            </div>
                        </div>

                        <!-- SEO Info -->
                        <div class="bg-gradient-to-br from-orange-50 to-red-50 rounded-xl shadow-lg p-6 border border-orange-200">
                            <h3 class="text-lg font-semibold text-orange-800 mb-3 flex items-center">
                                📊 Thông Tin SEO
                            </h3>
                            <div class="text-sm text-orange-700 space-y-2">
                                <div class="flex justify-between">
                                    <span>ID:</span>
                                    <span class="font-medium">{{ $seo->id }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Tạo lúc:</span>
                                    <span class="font-medium">{{ $seo->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Cập nhật:</span>
                                    <span class="font-medium">{{ $seo->updated_at->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <script>
            // Store original data for reset functionality
            const originalData = {
                page: "{{ $seo->page }}",
                author: "{{ $seo->author }}",
                meta_title: "{{ $seo->meta_title }}",
                meta_description: "{{ $seo->meta_description }}",
                meta_keywords: "{{ $seo->meta_keywords }}",
                og_title: "{{ $seo->og_title }}",
                og_type: "{{ $seo->og_type }}",
                og_description: "{{ $seo->og_description }}",
                og_url: "{{ $seo->og_url }}",
                og_site_name: "{{ $seo->og_site_name }}",
                twitter_card: "{{ $seo->twitter_card }}",
                twitter_title: "{{ $seo->twitter_title }}",
                twitter_description: "{{ $seo->twitter_description }}",
                canonical: "{{ $seo->canonical }}",
                theme_color: "{{ $seo->theme_color }}",
                scheme: `{{ $seo->scheme }}`,
                scheme1: `{{ $seo->scheme1 }}`,
                scheme2: `{{ $seo->scheme2 }}`,
                scheme3: `{{ $seo->scheme3 }}`
            };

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

            // Reset form to original data
            function resetForm() {
                if (confirm('Bạn có chắc muốn khôi phục về dữ liệu gốc?')) {
                    Object.keys(originalData).forEach(key => {
                        const element = document.getElementById(key);
                        if (element) {
                            element.value = originalData[key];
                        }
                    });
                    
                    // Reset image previews
                    removeImage('og_image', 'og_preview');
                    removeImage('twitter_image', 'twitter_preview');
                    
                    // Remove error classes
                    document.querySelectorAll('.border-red-500').forEach(element => {
                        element.classList.remove('border-red-500');
                    });
                    
                    showNotification('Form đã được khôi phục về dữ liệu gốc!', 'success');
                }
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

            // Auto-resize textareas
            document.querySelectorAll('textarea').forEach(textarea => {
                textarea.addEventListener('input', function() {
                    this.style.height = 'auto';
                    this.style.height = this.scrollHeight + 'px';
                });
            });

            // Initialize form
            document.addEventListener('DOMContentLoaded', function() {
                // Auto-resize existing textareas
                document.querySelectorAll('textarea').forEach(textarea => {
                    textarea.style.height = 'auto';
                    textarea.style.height = textarea.scrollHeight + 'px';
                });
            });
        </script>
    <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'971f9099b686a8cf',t:'MTc1NTY2ODUyMC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
@endsection
