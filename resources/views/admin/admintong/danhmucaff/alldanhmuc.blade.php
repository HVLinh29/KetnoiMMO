@extends('admin')

@section('main_admin')
    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif
    </script>
    <div class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen p-3 sm:p-6">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mb-4 sm:mb-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-xl sm:text-3xl font-bold text-gray-800 mb-2">📦 Quản lý danh mục sản phẩm</h1>
                        <p class="text-sm sm:text-base text-gray-600">Danh sách các danh mục sản phẩm trong hệ thống</p>
                    </div>
                    <a href="{{ route('admin.categoryaff.create') }}">
                        <button
                            class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl text-sm sm:text-base">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 inline-block mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                </path>
                            </svg>
                            Thêm danh mục
                        </button>
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 mb-4 sm:mb-6">
                <div class="bg-white rounded-xl shadow-lg p-3 sm:p-6">
                    <div class="flex items-center">
                        <div class="p-2 sm:p-3 bg-blue-100 rounded-full">
                            <svg class="w-4 h-4 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-2 sm:ml-4">
                            <p class="text-xs sm:text-sm font-medium text-gray-600">Tổng số danh mục</p>
                            <p class="text-lg sm:text-2xl font-bold text-gray-900 stat-total">{{ $totalCategories }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-3 sm:p-6">
                    <div class="flex items-center">
                        <div class="p-2 sm:p-3 bg-green-100 rounded-full">
                            <svg class="w-4 h-4 sm:w-6 sm:h-6 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-2 sm:ml-4">
                            <p class="text-xs sm:text-sm font-medium text-gray-600">Đang hoạt động</p>
                            <p class="text-lg sm:text-2xl font-bold text-gray-900 stat-active">{{ $activeCategories }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-3 sm:p-6">
                    <div class="flex items-center">
                        <div class="p-2 sm:p-3 bg-yellow-100 rounded-full">
                            <svg class="w-4 h-4 sm:w-6 sm:h-6 text-yellow-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-2 sm:ml-4">
                            <p class="text-xs sm:text-sm font-medium text-gray-600">Tạm dừng</p>
                            <p class="text-lg sm:text-2xl font-bold text-gray-900 stat-inactive">{{ $inactiveCategories }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-3 sm:p-6">
                    <div class="flex items-center">
                        <div class="p-2 sm:p-3 bg-purple-100 rounded-full">
                            <svg class="w-4 h-4 sm:w-6 sm:h-6 text-purple-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <div class="ml-2 sm:ml-4">
                            <p class="text-xs sm:text-sm font-medium text-gray-600">Phổ biến nhất</p>
                            <p class="text-sm sm:text-2xl font-bold text-gray-900">{{ $mostPopularTypeName }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mb-4 sm:mb-6">
                <!-- Dùng flex-row cho desktop -->
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">

                    <!-- Search -->
                    <div class="flex-1">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 sm:w-5 sm:h-5 text-gray-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" id="searchKeyword" placeholder="Tìm kiếm danh mục sản phẩm..."
                                class="w-full pl-8 sm:pl-10 pr-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                        </div>
                    </div>

                    <!-- Status filter -->
                    <select id="statusFilter"
                        class="px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                        <option value="">Tất cả trạng thái</option>
                        <option value="hoạt động">Hoạt động</option>
                        <option value="tạm dừng">Tạm dừng</option>
                    </select>

                    <!-- Type filter -->
                    <select id="typeFilter"
                        class="px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm sm:text-base">
                        <option value="">Tất cả loại sản phẩm</option>
                        @foreach ($productTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>

                </div>
            </div>


            <!-- Table -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    STT</th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Thuộc loại</th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Danh mục sản phẩm</th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Mô tả</th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Hoa hồng</th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">
                                    Số sản phẩm</th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Trạng thái</th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @include('admin.admintong.danhmucaff.locdanhmuc')
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mt-4 sm:mt-6">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <!-- Hiển thị số bản ghi -->
                    <div class="text-xs sm:text-sm text-gray-700 text-center sm:text-left">
                        Hiển thị
                        <span class="font-medium">{{ $categories->firstItem() }}</span>
                        đến
                        <span class="font-medium">{{ $categories->lastItem() }}</span>
                        trong tổng số
                        <span class="font-medium">{{ $categories->total() }}</span> kết quả
                    </div>

                    <!-- Nút phân trang -->
                    <div class="flex items-center space-x-1 sm:space-x-2">
                        {{-- Nút Trước --}}
                        @if ($categories->onFirstPage())
                            <button
                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md opacity-50 cursor-not-allowed">
                                Trước
                            </button>
                        @else
                            <a href="{{ $categories->previousPageUrl() }}"
                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                Trước
                            </a>
                        @endif

                        {{-- Số trang --}}
                        @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                            @if ($page == $categories->currentPage())
                                <button
                                    class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                                    {{ $page }}
                                </button>
                            @else
                                <a href="{{ $url }}"
                                    class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Nút Sau --}}
                        @if ($categories->hasMorePages())
                            <a href="{{ $categories->nextPageUrl() }}"
                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                Sau
                            </a>
                        @else
                            <button
                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md opacity-50 cursor-not-allowed">
                                Sau
                            </button>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>
    <script>
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                let form = this.closest('form');
                Swal.fire({
                    title: 'Bạn có chắc chắn muốn xóa?',
                    text: "Hành động này sẽ không thể hoàn tác!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Vâng, xóa nó!',
                    cancelButtonText: 'Hủy bỏ'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let searchInput = document.getElementById('searchKeyword');
            let statusFilter = document.getElementById('statusFilter');
            let typeFilter = document.getElementById('typeFilter');

            function fetchCategories() {
                let keyword = searchInput.value;
                let status = statusFilter.value;
                let type = typeFilter.value;

                fetch(
                        `{{ route('admin.categoryaff.search') }}?keyword=${encodeURIComponent(keyword)}&status=${encodeURIComponent(status)}&type=${encodeURIComponent(type)}`
                        )
                    .then(response => response.json())
                    .then(data => {
                        // Cập nhật table
                        document.querySelector('tbody').innerHTML = data.html;

                        // Cập nhật thống kê
                        document.querySelectorAll('.stat-total').forEach(el => el.textContent = data.total);
                        document.querySelectorAll('.stat-active').forEach(el => el.textContent = data.active);
                        document.querySelectorAll('.stat-inactive').forEach(el => el.textContent = data
                            .inactive);
                    });
            }

            searchInput.addEventListener('input', fetchCategories);
            statusFilter.addEventListener('change', fetchCategories);
            typeFilter.addEventListener('change', fetchCategories);
        });
    </script>
@endsection
