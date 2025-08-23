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
                        <h1 class="text-xl sm:text-3xl font-bold text-gray-800 mb-2">📦 Quản lý seo</h1>
                        <p class="text-sm sm:text-base text-gray-600">Danh sách các danh mục seo trong hệ thống</p>
                    </div>
                    <a href="{{ route('admin.seo.create') }}">
                        <button
                            class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl text-sm sm:text-base">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 inline-block mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                </path>
                            </svg>
                            Thêm Seo
                        </button>
                    </a>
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
                                    STT
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Page
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Meta Title
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Meta Description
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Meta Keywords
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    OG Title
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    OG Description
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    OG Image
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    OG URL
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    OG Type
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Twitter Card
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Twitter Title
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Twitter Description
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Twitter Image
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Author
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Canonical
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    OG Site Name
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Theme Color
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Scheme
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Scheme 1
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Scheme 2
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Scheme 3
                                </th>
                                <th
                                    class="px-3 sm:px-6 py-3 sm:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @include('admin.admintong.seo.locseo')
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
                        <span class="font-medium">{{ $seos->firstItem() }}</span>
                        đến
                        <span class="font-medium">{{ $seos->lastItem() }}</span>
                        trong tổng số
                        <span class="font-medium">{{ $seos->total() }}</span> kết quả
                    </div>

                    <!-- Nút phân trang -->
                    <div class="flex items-center space-x-1 sm:space-x-2">
                        {{-- Nút Trước --}}
                        @if ($seos->onFirstPage())
                            <button
                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md opacity-50 cursor-not-allowed">
                                Trước
                            </button>
                        @else
                            <a href="{{ $seos->previousPageUrl() }}"
                                class="px-2 sm:px-3 py-1 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                Trước
                            </a>
                        @endif

                        {{-- Số trang --}}
                        @foreach ($seos->getUrlRange(1, $seos->lastPage()) as $page => $url)
                            @if ($page == $seos->currentPage())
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
                        @if ($seos->hasMorePages())
                            <a href="{{ $seos->nextPageUrl() }}"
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


            function fetchCategories() {
                let keyword = searchInput.value;


                fetch(
                        `{{ route('admin.seo.search') }}?keyword=${encodeURIComponent(keyword)}`
                    )
                    .then(response => response.json())
                    .then(data => {
                        document.querySelector('tbody').innerHTML = data.html;
                        // Nếu bạn muốn cập nhật lại phân trang AJAX
                        if (data.pagination) {
                            document.querySelector('.pagination-container').innerHTML = data.pagination;
                        }
                    });
            }

            searchInput.addEventListener('input', fetchCategories);

        });
    </script>
@endsection
