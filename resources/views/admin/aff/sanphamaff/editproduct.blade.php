
@extends('admin_aff')

@section('main_aff')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-8 bg-gradient-to-br from-orange-50 via-red-50 to-pink-50 rounded-2xl p-8 border-2 border-orange-200 shadow-lg">
        <div class="bg-gradient-to-r from-orange-600 to-red-600 rounded-xl p-6 mb-4 shadow-md">
            <h1 class="text-4xl font-bold text-white mb-2">
                ✏️ Chỉnh Sửa Sản Phẩm Affiliate
            </h1>
            <p class="text-orange-100 text-lg">Cập nhật thông tin sản phẩm affiliate của bạn</p>
        </div>
        <div class="flex justify-center space-x-4 text-sm text-gray-600">
            <span class="bg-white px-3 py-1 rounded-full border border-orange-200">📝 Chỉnh sửa thông tin</span>
            <span class="bg-white px-3 py-1 rounded-full border border-orange-200">🖼️ Quản lý media</span>
            <span class="bg-white px-3 py-1 rounded-full border border-orange-200">💰 Cập nhật giá</span>
        </div>
    </div>

    <form id="productForm" action="{{ route('admin.updateproduct', $product->id) }}" method="POST" enctype="multipart/form-data" class="max-w-7xl mx-auto">
        @csrf
        @method('PUT')
        
        <!-- Hidden inputs for deleted files -->
        <input type="hidden" name="deletedGalleryImages" id="deletedGalleryImages" value="">
        <input type="hidden" name="deletedGalleryVideos" id="deletedGalleryVideos" value="">
        <input type="hidden" name="deleteMainImage" id="deleteMainImage" value="0">
        <input type="hidden" name="deleteMainVideo" id="deleteMainVideo" value="0">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Product Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-purple-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <span class="bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-3">1</span>
                        📝 Thông tin cơ bản
                    </h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">📦 Tên sản phẩm *</label>
                            <input type="text" name="productName" id="productName" value="{{ old('productName', $product->name) }}" class="w-full border-2 border-purple-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all @error('productName') border-red-500 @enderror" placeholder="Nhập tên sản phẩm..." required>
                            @error('productName')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">🔗 Slug URL</label>
                            <input type="text" name="productSlug" id="productSlug" value="{{ old('productSlug', $product->slug) }}" class="w-full border-2 border-indigo-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all bg-gray-50" placeholder="tu-dong-tao-slug" readonly>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">🏷️ Loại sản phẩm *</label>
                            <select name="productType" id="productType" class="w-full border-2 border-orange-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all @error('productType') border-red-500 @enderror" required>
                                <option value="">Chọn loại sản phẩm</option>
                                @foreach($productTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('productType', $product->product_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('productType')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">📂 Danh mục *</label>
                            <div id="categoriesContainer" class="grid grid-cols-2 gap-2 p-4 border-2 border-blue-200 rounded-xl bg-blue-50 min-h-[60px] @error('categories') border-red-500 @enderror">
                                @if($categories->count() > 0)
                                    @foreach($categories as $category)
                                        <label class="flex items-center space-x-2 cursor-pointer text-sm">
                                            <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                                                {{ in_array($category->id, old('categories', $product->categories ?? [])) ? 'checked' : '' }}
                                                class="w-4 h-4 text-blue-600 border-2 border-blue-300 rounded focus:ring-blue-500">
                                            <span>{{ $category->name }}</span>
                                        </label>
                                    @endforeach
                                @else
                                    <p class="text-gray-500 text-sm col-span-2 text-center">Vui lòng chọn loại sản phẩm trước</p>
                                @endif
                            </div>
                            @error('categories')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-sm text-gray-500 mt-1">💡 Chọn một hoặc nhiều danh mục phù hợp</p>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">📝 Mô tả ngắn</label>
                        <textarea name="shortDescription" id="shortDescription" rows="3" class="w-full border-2 border-green-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all" placeholder="Mô tả ngắn gọn về sản phẩm..." required>{{ old('shortDescription', $product->short_description) }}</textarea>
                    </div>
                    
                    <div class="mt-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">📄 Mô tả chi tiết</label>
                        <textarea name="fullDescription" id="fullDescription" class="w-full border-2 border-indigo-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" rows="15" placeholder="Mô tả chi tiết đầy đủ về sản phẩm, tính năng, ưu điểm..." required>{{ old('fullDescription', $product->full_description) }}</textarea>
                    </div>
                </div>

                <!-- Pricing & Commission -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-purple-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <span class="bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-3">2</span>
                        💰 Giá & Hoa hồng
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">💵 Giá sản phẩm (VNĐ) *</label>
                            <input type="number" name="productPrice" id="productPrice" value="{{ old('productPrice', $product->price) }}" class="w-full border-2 border-red-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all @error('productPrice') border-red-500 @enderror" placeholder="0" min="0" step="0.001" required>
                            @error('productPrice')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">🎯 Tỷ lệ hoa hồng (%) *</label>
                            <input type="number" name="commissionRate" id="commissionRate" value="{{ old('commissionRate', $product->commission_rate) }}" class="w-full border-2 border-green-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all @error('commissionRate') border-red-500 @enderror" placeholder="0" min="0" max="100" step="0.001" required>
                            @error('commissionRate')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mt-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-green-700">💰 Hoa hồng dự kiến:</span>
                            <span id="estimatedCommission" class="text-lg font-bold text-green-800">{{ number_format(($product->price * $product->commission_rate) / 100) }}₫</span>
                        </div>
                    </div>
                </div>

                <!-- Product Link -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-purple-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <span class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-3">3</span>
                        🔗 Link sản phẩm
                    </h3>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">🌐 URL sản phẩm *</label>
                        <input type="url" name="productUrl" id="productUrl" value="{{ old('productUrl', $product->url) }}" class="w-full border-2 border-blue-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('productUrl') border-red-500 @enderror" placeholder="https://example.com/san-pham" required>
                        @error('productUrl')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-sm text-gray-500 mt-2">💡 Nhập link gốc của sản phẩm từ website bán hàng</p>
                    </div>
                </div>
            </div>

            <!-- Right Column - Media & Settings -->
            <div class="space-y-6">
                <!-- Image Gallery -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-purple-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <span class="bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-3">📷</span>
                        Hình ảnh sản phẩm
                    </h3>
                    
                    <!-- Main Image -->
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">🖼️ Ảnh chính</label>
                        <div class="relative">
                            <div id="mainImagePreview" class="w-full h-48 border-2 border-dashed border-purple-300 rounded-xl flex items-center justify-center bg-purple-50 cursor-pointer hover:border-purple-400 transition-colors">
                                @if($product->main_image)
                                    <div class="relative w-full h-full">
                                        <img src="{{ asset('storage/' . $product->main_image) }}" class="w-full h-full object-cover rounded-xl">
                                        <button type="button" onclick="removeMainImage()" class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                @else
                                    <div class="text-center">
                                        <svg class="w-12 h-12 text-purple-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        <p class="text-purple-600 font-medium">Click để chọn ảnh chính</p>
                                        <p class="text-sm text-purple-400">JPG, PNG tối đa 5MB</p>
                                    </div>
                                @endif
                            </div>
                            <input type="file" name="mainImage" id="mainImageInput" class="hidden" accept="image/*" onchange="handleMainImageUpload(this)">
                        </div>
                        @error('mainImage')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gallery Images -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">🖼️ Gallery ảnh (Tối đa 15 ảnh)</label>
                        <div class="grid grid-cols-3 gap-2 mb-3" id="galleryPreview">
                            <!-- Existing images will be rendered here by JavaScript -->
                        </div>
                        <button type="button" onclick="addGalleryImage()" class="w-full border-2 border-dashed border-blue-300 rounded-xl py-4 text-blue-600 hover:border-blue-400 hover:bg-blue-50 transition-all font-medium">
                            ➕ Thêm ảnh gallery
                        </button>
                        <input type="file" name="galleryImages[]" id="galleryImageInput" class="hidden" accept="image/*" multiple onchange="handleGalleryImageUpload(this)">
                        <p class="text-sm text-gray-500 mt-2">📊 <span id="galleryCount">0</span>/15 ảnh</p>
                    </div>
                </div>

                <!-- Video Gallery -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-purple-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <span class="bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-3">🎥</span>
                        Video sản phẩm
                    </h3>
                    
                    <!-- Main Video -->
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">🎬 Video chính</label>
                        <div class="relative">
                            <div id="mainVideoPreview" class="w-full h-32 border-2 border-dashed border-red-300 rounded-xl flex items-center justify-center bg-red-50 cursor-pointer hover:border-red-400 transition-colors">
                                @if($product->main_video)
                                    <div class="relative w-full h-full">
                                        <video class="w-full h-full object-cover rounded-xl" controls>
                                            <source src="{{ asset('storage/' . $product->main_video) }}" type="video/mp4">
                                            Trình duyệt không hỗ trợ video
                                        </video>
                                        <button type="button" onclick="removeMainVideo()" class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                @else
                                    <div class="text-center">
                                        <svg class="w-10 h-10 text-red-400 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                        <p class="text-red-600 font-medium">Click để chọn video chính</p>
                                        <p class="text-sm text-red-400">MP4, MOV tối đa 50MB</p>
                                    </div>
                                @endif
                            </div>
                            <input type="file" name="mainVideo" id="mainVideoInput" class="hidden" accept="video/*" onchange="handleMainVideoUpload(this)">
                        </div>
                    </div>
                    
                    <!-- Gallery Videos -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">🎥 Gallery video (Tối đa 2 video)</label>
                        <div class="grid grid-cols-2 gap-2 mb-3" id="videoGalleryPreview">
                            <!-- Existing videos will be rendered here by JavaScript -->
                        </div>
                        <button type="button" onclick="addGalleryVideo()" class="w-full border-2 border-dashed border-orange-300 rounded-xl py-3 text-orange-600 hover:border-orange-400 hover:bg-orange-50 transition-all font-medium">
                            ➕ Thêm video gallery
                        </button>
                        <input type="file" name="galleryVideos[]" id="galleryVideoInput" class="hidden" accept="video/*" multiple onchange="handleGalleryVideoUpload(this)">
                        <p class="text-sm text-gray-500 mt-2">📊 <span id="videoCount">0</span>/2 video</p>
                    </div>
                </div>

                <!-- Status & Settings -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-purple-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <span class="bg-gradient-to-r from-green-500 to-teal-500 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm font-bold mr-3">⚙️</span>
                        Cài đặt
                    </h3>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">🔄 Trạng thái</label>
                        <select name="productStatus" id="productStatus" class="w-full border-2 border-green-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                            <option value="1" {{ old('productStatus', $product->status) == 1 ? 'selected' : '' }}>✅ Hoạt động</option>
                            <option value="0" {{ old('productStatus', $product->status) == 0 ? 'selected' : '' }}>⏸️ Tạm dừng</option>
                        </select>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-purple-100">
                    <div class="space-y-3">
                        <button type="submit" class="w-full bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            ✅ Cập nhật sản phẩm
                        </button>
                        
                        <a href="{{ route('admin.allproducts') }}" class="block w-full bg-gradient-to-r from-gray-400 to-gray-500 hover:from-gray-500 hover:to-gray-600 text-white py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl text-center">
                            🔙 Quay lại
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    let galleryImages = [];
    let galleryVideos = [];
    let mainImageFile = null;
    let mainVideoFile = null;
    let existingGalleryImages = @json($product->gallery_images ?? []);
    let existingGalleryVideos = @json($product->gallery_videos ?? []);
    let deletedGalleryImages = [];
    let deletedGalleryVideos = [];

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        renderExistingGalleryImages();
        renderExistingGalleryVideos();
        updateGalleryCount();
        updateVideoCount();
    });

    // Initialize CKEditor 4
    CKEDITOR.replace('fullDescription', {
        height: 400,
        toolbar: [
            { name: 'document', items: ['Source', '-', 'Save', 'NewPage', 'Preview', 'Print', '-', 'Templates'] },
            { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
            { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt'] },
            '/',
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'CopyFormatting', 'RemoveFormat'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'] },
            { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
            { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak', 'Iframe'] },
            '/',
            { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
            { name: 'colors', items: ['TextColor', 'BGColor'] },
            { name: 'tools', items: ['Maximize', 'ShowBlocks'] }
        ]
    });

    // Render existing gallery images
    function renderExistingGalleryImages() {
        const galleryPreview = document.getElementById('galleryPreview');
        
        // Clear existing content first
        galleryPreview.innerHTML = '';
        
        existingGalleryImages.forEach((image, index) => {
            const imageDiv = document.createElement('div');
            imageDiv.className = 'relative group existing-image';
            imageDiv.setAttribute('data-image', image);
            imageDiv.innerHTML = `
                <img src="/storage/${image}" class="w-full h-20 object-cover rounded-lg border-2 border-gray-200">
                <button type="button" onclick="removeExistingGalleryImage('${image}', ${index})" class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            `;
            galleryPreview.appendChild(imageDiv);
        });
    }

    // Render existing gallery videos
    function renderExistingGalleryVideos() {
        const videoGalleryPreview = document.getElementById('videoGalleryPreview');
        
        // Clear existing content first
        videoGalleryPreview.innerHTML = '';
        
        existingGalleryVideos.forEach((video, index) => {
            const videoDiv = document.createElement('div');
            videoDiv.className = 'relative group existing-video';
            videoDiv.setAttribute('data-video', video);
            videoDiv.innerHTML = `
                <video class="w-full h-16 object-cover rounded-lg border-2 border-gray-200" controls>
                    <source src="/storage/${video}" type="video/mp4">
                </video>
                <button type="button" onclick="removeExistingGalleryVideo('${video}', ${index})" class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            `;
            videoGalleryPreview.appendChild(videoDiv);
        });
    }

    // Generate slug from product name
    function generateSlug(text) {
        return text
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '') // Remove diacritics
            .replace(/đ/g, 'd')
            .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
            .replace(/\s+/g, '-') // Replace spaces with hyphens
            .replace(/-+/g, '-') // Replace multiple hyphens with single
            .trim('-'); // Remove leading/trailing hyphens
    }

    // Auto-generate slug when product name changes
    document.getElementById('productName').addEventListener('input', function() {
        const productName = this.value;
        const slug = generateSlug(productName);
        document.getElementById('productSlug').value = slug;
    });

    // Load categories when product type changes
    document.getElementById('productType').addEventListener('change', function() {
        const productTypeId = this.value;
        const categoriesContainer = document.getElementById('categoriesContainer');
        
        if (!productTypeId) {
            categoriesContainer.innerHTML = '<p class="text-gray-500 text-sm col-span-2 text-center">Vui lòng chọn loại sản phẩm trước</p>';
            return;
        }
        
        // Show loading
        categoriesContainer.innerHTML = '<p class="text-blue-500 text-sm col-span-2 text-center">⏳ Đang tải danh mục...</p>';
        
        // Fetch categories via AJAX
        fetch(`/admin/get-categories/${productTypeId}`)
            .then(response => response.json())
            .then(data => {
                if (data.categories && data.categories.length > 0) {
                    let html = '';
                    const selectedCategories = @json(old('categories', $product->categories ?? []));
                    
                    data.categories.forEach(category => {
                        const isChecked = selectedCategories.includes(category.id) ? 'checked' : '';
                        html += `
                            <label class="flex items-center space-x-2 cursor-pointer text-sm">
                                <input type="checkbox" name="categories[]" value="${category.id}" ${isChecked} class="w-4 h-4 text-blue-600 border-2 border-blue-300 rounded focus:ring-blue-500">
                                <span>${category.name}</span>
                            </label>
                        `;
                    });
                    categoriesContainer.innerHTML = html;
                } else {
                    categoriesContainer.innerHTML = '<p class="text-gray-500 text-sm col-span-2 text-center">Không có danh mục nào</p>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                categoriesContainer.innerHTML = '<p class="text-red-500 text-sm col-span-2 text-center">Lỗi khi tải danh mục</p>';
            });
    });

    // Calculate commission
    function calculateCommission() {
        const price = parseFloat(document.getElementById('productPrice').value) || 0;
        const rate = parseFloat(document.getElementById('commissionRate').value) || 0;
        const commission = (price * rate) / 100;
        document.getElementById('estimatedCommission').textContent = commission.toLocaleString('vi-VN') + '₫';
    }

    // Event listeners for price calculation
    document.getElementById('productPrice').addEventListener('input', calculateCommission);
    document.getElementById('commissionRate').addEventListener('input', calculateCommission);

    // Main image upload
    document.getElementById('mainImagePreview').addEventListener('click', () => {
        document.getElementById('mainImageInput').click();
    });

    function handleMainImageUpload(input) {
        const file = input.files[0];
        if (file) {
            mainImageFile = file;
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('mainImagePreview').innerHTML = `
                    <div class="relative w-full h-full">
                        <img src="${e.target.result}" class="w-full h-full object-cover rounded-xl">
                        <button type="button" onclick="removeMainImage()" class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    }

    function removeMainImage() {
        mainImageFile = null;
        document.getElementById('deleteMainImage').value = '1';
        document.getElementById('mainImagePreview').innerHTML = `
            <div class="text-center">
                <svg class="w-12 h-12 text-purple-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <p class="text-purple-600 font-medium">Click để chọn ảnh chính</p>
                <p class="text-sm text-purple-400">JPG, PNG tối đa 5MB</p>
            </div>
        `;
        document.getElementById('mainImageInput').value = '';
    }

    // Remove existing gallery image
    function removeExistingGalleryImage(imagePath, index) {
        // Add to deleted list
        deletedGalleryImages.push(imagePath);
        document.getElementById('deletedGalleryImages').value = JSON.stringify(deletedGalleryImages);
        
        // Remove from existing list
        existingGalleryImages = existingGalleryImages.filter(img => img !== imagePath);
        
        // Re-render gallery
        renderExistingGalleryImages();
        renderNewGalleryImages();
        updateGalleryCount();
    }

    // Remove existing gallery video
    function removeExistingGalleryVideo(videoPath, index) {
        // Add to deleted list
        deletedGalleryVideos.push(videoPath);
        document.getElementById('deletedGalleryVideos').value = JSON.stringify(deletedGalleryVideos);
        
        // Remove from existing list
        existingGalleryVideos = existingGalleryVideos.filter(vid => vid !== videoPath);
        
        // Re-render gallery
        renderExistingGalleryVideos();
        renderNewGalleryVideos();
        updateVideoCount();
    }

    // Gallery images
    function addGalleryImage() {
        const totalImages = existingGalleryImages.length + galleryImages.length;
        if (totalImages >= 15) {
            alert('⚠️ Chỉ được thêm tối đa 15 ảnh gallery!');
            return;
        }
        document.getElementById('galleryImageInput').click();
    }

    function handleGalleryImageUpload(input) {
        if (!input.files || input.files.length === 0) {
            console.log('No files selected');
            return;
        }
        
        const files = Array.from(input.files);
        console.log('Files selected:', files.length);
        
        files.forEach(file => {
            const totalImages = existingGalleryImages.length + galleryImages.length;
            if (totalImages >= 15) {
                alert('⚠️ Đã đạt giới hạn 15 ảnh gallery!');
                return;
            }
            
            console.log('Adding file:', file.name);
            galleryImages.push(file);
        });
        
        console.log('Total gallery images:', galleryImages.length);
        renderNewGalleryImages();
        updateGalleryCount();
        
        
    }

    function removeGalleryImage(index) {
        galleryImages.splice(index, 1);
        renderNewGalleryImages();
        updateGalleryCount();
    }

    function renderNewGalleryImages() {
        const galleryPreview = document.getElementById('galleryPreview');
        
        // Remove existing new images from DOM
        const newImages = galleryPreview.querySelectorAll('.new-image');
        newImages.forEach(img => img.remove());
        
        // Add new images after existing ones
        galleryImages.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imageDiv = document.createElement('div');
                imageDiv.className = 'relative group new-image';
                imageDiv.setAttribute('data-index', index);
                imageDiv.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-20 object-cover rounded-lg border-2 border-blue-300">
                    <button type="button" class="remove-new-image absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity" data-index="${index}">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                `;
                galleryPreview.appendChild(imageDiv);
            };
            reader.readAsDataURL(file);
        });
        
        // Add event listeners for remove buttons
        setTimeout(() => {
            document.querySelectorAll('.remove-new-image').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    removeGalleryImage(index);
                });
            });
        }, 100);
    }

    function updateGalleryCount() {
        const totalImages = existingGalleryImages.length + galleryImages.length;
        document.getElementById('galleryCount').textContent = totalImages;
    }

    // Main video upload
    document.getElementById('mainVideoPreview').addEventListener('click', () => {
        document.getElementById('mainVideoInput').click();
    });

    function handleMainVideoUpload(input) {
        const file = input.files[0];
        if (file) {
            mainVideoFile = file;
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('mainVideoPreview').innerHTML = `
                    <div class="relative w-full h-full">
                        <video class="w-full h-full object-cover rounded-xl" controls>
                            <source src="${e.target.result}" type="video/mp4">
                            Trình duyệt không hỗ trợ video
                        </video>
                        <button type="button" onclick="removeMainVideo()" class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    }

    function removeMainVideo() {
        mainVideoFile = null;
        document.getElementById('deleteMainVideo').value = '1';
        document.getElementById('mainVideoPreview').innerHTML = `
            <div class="text-center">
                <svg class="w-10 h-10 text-red-400 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z"/>
                </svg>
                <p class="text-red-600 font-medium">Click để chọn video chính</p>
                <p class="text-sm text-red-400">MP4, MOV tối đa 50MB</p>
            </div>
        `;
        document.getElementById('mainVideoInput').value = '';
    }

    // Gallery videos
    function addGalleryVideo() {
        const totalVideos = existingGalleryVideos.length + galleryVideos.length;
        if (totalVideos >= 2) {
            alert('⚠️ Chỉ được thêm tối đa 2 video gallery!');
            return;
        }
        document.getElementById('galleryVideoInput').click();
    }

   function handleGalleryVideoUpload(input) {
    if (!input.files || input.files.length === 0) return;

    const files = Array.from(input.files);
    const totalExisting = existingGalleryVideos.length + galleryVideos.length;
    const remainingSlots = 2 - totalExisting;

    if (remainingSlots <= 0) {
        alert('⚠️ Chỉ được thêm tối đa 2 video gallery!');
        return;
    }

    // Chỉ lấy số file vừa đủ
    const filesToAdd = files.slice(0, remainingSlots);
    filesToAdd.forEach(file => galleryVideos.push(file));

    if (files.length > remainingSlots) {
        alert(`⚠️ Chỉ thêm được ${remainingSlots} video nữa. Những video còn lại bị bỏ qua!`);
    }

    renderNewGalleryVideos();
    updateVideoCount();
}


    function removeGalleryVideo(index) {
        galleryVideos.splice(index, 1);
        renderNewGalleryVideos();
        updateVideoCount();
    }

    function renderNewGalleryVideos() {
        const videoGalleryPreview = document.getElementById('videoGalleryPreview');
        
        // Remove existing new videos from DOM
        const newVideos = videoGalleryPreview.querySelectorAll('.new-video');
        newVideos.forEach(vid => vid.remove());
        
        // Add new videos after existing ones
        galleryVideos.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const videoDiv = document.createElement('div');
                videoDiv.className = 'relative group new-video';
                videoDiv.setAttribute('data-index', index);
                videoDiv.innerHTML = `
                    <video class="w-full h-16 object-cover rounded-lg border-2 border-orange-300" controls>
                        <source src="${e.target.result}" type="video/mp4">
                    </video>
                    <button type="button" class="remove-new-video absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity" data-index="${index}">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                `;
                videoGalleryPreview.appendChild(videoDiv);
            };
            reader.readAsDataURL(file);
        });
        
        // Add event listeners for remove buttons
        setTimeout(() => {
            document.querySelectorAll('.remove-new-video').forEach(btn => {
                btn.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    removeGalleryVideo(index);
                });
            });
        }, 100);
    }

    function updateVideoCount() {
        const totalVideos = existingGalleryVideos.length + galleryVideos.length;
        document.getElementById('videoCount').textContent = totalVideos;
    }

    // Form submission
    document.getElementById('productForm').addEventListener('submit', function(e) {
        // Create hidden inputs for remaining existing images
        const form = this;
        
        // Remove old hidden inputs
        const oldInputs = form.querySelectorAll('input[name="existingGalleryImages[]"], input[name="existingGalleryVideos[]"]');
        oldInputs.forEach(input => input.remove());
        
        // Add current existing images
        existingGalleryImages.forEach(image => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'existingGalleryImages[]';
            input.value = image;
            form.appendChild(input);
        });
        
        // Add current existing videos
        existingGalleryVideos.forEach(video => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'existingGalleryVideos[]';
            input.value = video;
            form.appendChild(input);
        });
        
        // Validate required fields
        const requiredFields = ['productName', 'productType', 'productPrice', 'commissionRate', 'productUrl'];
        let isValid = true;
        
        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field.value.trim()) {
                field.classList.add('border-red-500');
                isValid = false;
            } else {
                field.classList.remove('border-red-500');
            }
        });

        // Validate categories
        const categoryCheckboxes = document.querySelectorAll('input[name="categories[]"]:checked');
        if (categoryCheckboxes.length === 0) {
            alert('⚠️ Vui lòng chọn ít nhất một danh mục!');
            e.preventDefault();
            return false;
        }
        
        if (!isValid) {
            alert('⚠️ Vui lòng điền đầy đủ thông tin bắt buộc!');
            e.preventDefault();
            return false;
        }
        
        // Get CKEditor content and set to form
        const fullDescription = CKEDITOR.instances.fullDescription.getData();
        document.querySelector('textarea[name="fullDescription"]').value = fullDescription;
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '⏳ Đang cập nhật sản phẩm...';
        submitBtn.disabled = true;
        
        // Allow form to submit normally
        return true;
    });
</script>
@endsection
