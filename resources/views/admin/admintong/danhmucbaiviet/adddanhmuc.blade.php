@extends('admin')

@section('main_admin')

<!-- Background with gradient -->
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Quản lý danh mục</h1>
                        <p class="text-sm text-gray-600">Thêm danh mục bài viết mới</p>
                    </div>
                </div>
                <a href="/admin/category-post" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Quay lại danh sách
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Alert Messages -->
        <div id="alert-success" class="hidden mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800" id="success-message"></p>
                </div>
            </div>
        </div>

        <div id="alert-error" class="hidden mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded-r-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800" id="error-message"></p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Card Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-white">Thêm danh mục mới</h2>
                        <p class="text-blue-100 text-sm mt-1">Điền thông tin chi tiết cho danh mục bài viết</p>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-8">
                <form id="categoryForm" class="space-y-6">
                    @csrf
                    
                    <!-- Form Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Tên danh mục -->
                        <div class="lg:col-span-1">
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Tên danh mục <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-base"
                                       placeholder="Ví dụ: Công nghệ, Du lịch, Ẩm thực..."
                                       required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div id="name-error" class="text-red-500 text-sm mt-2 hidden flex items-center">
                                <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <span></span>
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="lg:col-span-1">
                            <label for="slug" class="block text-sm font-semibold text-gray-700 mb-2">
                                Slug (URL thân thiện) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       id="slug" 
                                       name="slug" 
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-base bg-gray-50"
                                       placeholder="cong-nghe-du-lich-am-thuc"
                                       readonly>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div id="slug-error" class="text-red-500 text-sm mt-2 hidden flex items-center">
                                <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <span></span>
                            </div>
                            <p class="text-xs text-blue-600 mt-1 flex items-center">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                                Tự động tạo từ tên danh mục
                            </p>
                        </div>
                    </div>

                    <!-- Mô tả -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Mô tả danh mục
                        </label>
                        <div class="relative">
                            <textarea id="description" 
                                      name="description" 
                                      rows="4"
                                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-base resize-none"
                                      placeholder="Mô tả ngắn gọn về danh mục này để người đọc hiểu rõ nội dung..."></textarea>
                            <div class="absolute bottom-3 right-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                                </svg>
                            </div>
                        </div>
                        <div id="description-error" class="text-red-500 text-sm mt-2 hidden flex items-center">
                            <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <span></span>
                        </div>
                        <div class="flex justify-between items-center mt-2">
                            <p class="text-xs text-gray-500">Tùy chọn - Giúp người đọc hiểu rõ hơn về danh mục</p>
                            <p class="text-xs text-gray-400">Tối đa 1000 ký tự</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-100">
                        <button type="submit" 
                                id="submitBtn"
                                class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed transform hover:scale-[1.02]">
                            <svg id="submitIcon" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <span id="submitText">Tạo danh mục</span>
                        </button>
                        
                        <button type="button" 
                                id="resetForm"
                                class="sm:w-auto px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 hover:border-gray-400 transition-all duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Làm mới
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>


// Utility function to create slug
function createSlug(text) {
    return text
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '') // Remove accents
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .replace(/[^a-z0-9\s-]/g, '') // Keep only letters, numbers, spaces, hyphens
        .replace(/\s+/g, '-') // Replace spaces with hyphens
        .replace(/-+/g, '-') // Remove multiple consecutive hyphens
        .replace(/^-|-$/g, ''); // Remove leading/trailing hyphens
}

// Auto generate slug from name
document.getElementById('name').addEventListener('input', function() {
    const slug = createSlug(this.value);
    document.getElementById('slug').value = slug;
});

// Clear all error messages
function clearErrors() {
    const errorElements = document.querySelectorAll('[id$="-error"]');
    errorElements.forEach(element => {
        if (element) {
            element.classList.add('hidden');
            const spanElement = element.querySelector('span');
            if (spanElement) {
                spanElement.textContent = '';
            }
        }
    });
}

// Show field-specific error
function showFieldError(fieldName, message) {
    const errorElement = document.getElementById(fieldName + '-error');
    if (errorElement) {
        const spanElement = errorElement.querySelector('span');
        if (spanElement) {
            spanElement.textContent = message;
        }
        errorElement.classList.remove('hidden');
    }
}

// Show success message
function showSuccess(message) {
    const alertSuccess = document.getElementById('alert-success');
    const successMessage = document.getElementById('success-message');
    successMessage.textContent = message;
    alertSuccess.classList.remove('hidden');
    
    // Auto hide after 5 seconds
    setTimeout(() => {
        alertSuccess.classList.add('hidden');
    }, 5000);
    
    // Scroll to top to show message
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Show error message
function showError(message) {
    const alertError = document.getElementById('alert-error');
    const errorMessage = document.getElementById('error-message');
    errorMessage.textContent = message;
    alertError.classList.remove('hidden');
    
    // Auto hide after 5 seconds
    setTimeout(() => {
        alertError.classList.add('hidden');
    }, 5000);
    
    // Scroll to top to show message
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Set loading state for submit button
function setSubmitLoading(loading) {
    const submitBtn = document.getElementById('submitBtn');
    const submitIcon = document.getElementById('submitIcon');
    const submitText = document.getElementById('submitText');
    
    if (loading) {
        submitBtn.disabled = true;
        submitBtn.classList.remove('hover:scale-[1.02]');
        submitIcon.innerHTML = '<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>';
        submitIcon.classList.add('animate-spin');
        submitText.textContent = 'Đang xử lý...';
    } else {
        submitBtn.disabled = false;
        submitBtn.classList.add('hover:scale-[1.02]');
        submitIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>';
        submitIcon.classList.remove('animate-spin');
        submitText.textContent = 'Tạo danh mục';
    }
}

// Handle form submission
document.getElementById('categoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    clearErrors();
    
    const formData = new FormData(this);
    
    // Client-side validation
    const name = formData.get('name').trim();
    const slug = formData.get('slug').trim();
    const description = formData.get('description').trim();
    
    let hasError = false;
    
    // Validate name
    if (!name) {
        showFieldError('name', 'Tên danh mục không được để trống');
        hasError = true;
    } else if (name.length > 255) {
        showFieldError('name', 'Tên danh mục không được vượt quá 255 ký tự');
        hasError = true;
    }
    
    // Validate slug
    if (!slug) {
        showFieldError('slug', 'Slug không được để trống');
        hasError = true;
    } else if (slug.length > 255) {
        showFieldError('slug', 'Slug không được vượt quá 255 ký tự');
        hasError = true;
    } else if (!/^[a-z0-9-]+$/.test(slug)) {
        showFieldError('slug', 'Slug chỉ được chứa chữ cái thường, số và dấu gạch ngang');
        hasError = true;
    }
    
    // Validate description
    if (description && description.length > 1000) {
        showFieldError('description', 'Mô tả không được vượt quá 1000 ký tự');
        hasError = true;
    }
    
    if (hasError) {
        showError('Vui lòng kiểm tra lại thông tin đã nhập');
        return;
    }
    
    setSubmitLoading(true);
    
    // Submit form via AJAX
    fetch('/admin/category-post/store', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        setSubmitLoading(false);
        
        if (data.success) {
            showSuccess(data.message || 'Thêm danh mục thành công!');
            document.getElementById('categoryForm').reset();
            
            // Redirect to index page after 2 seconds
         window.location.href = '/admin/category-post';


        } else {
            // Handle validation errors
            if (data.errors) {
                Object.keys(data.errors).forEach(field => {
                    showFieldError(field, data.errors[field][0]);
                });
            }
            showError(data.message || 'Có lỗi xảy ra khi thêm danh mục');
        }
    })
    .catch(error => {
        setSubmitLoading(false);
        showError('Có lỗi xảy ra khi gửi dữ liệu. Vui lòng thử lại.');
        console.error('Error:', error);
    });
});

// Reset form
document.getElementById('resetForm').addEventListener('click', function() {
    if (confirm('Bạn có chắc chắn muốn xóa tất cả dữ liệu đã nhập?')) {
        document.getElementById('categoryForm').reset();
        clearErrors();
        document.getElementById('name').focus();
    }
});

// Focus on name field when page loads
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('name').focus();
});
</script>
@endsection