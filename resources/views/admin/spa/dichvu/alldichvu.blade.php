@extends('admin_spa')

@section('main_spa')
  <script>
    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            toastr.error("{{ $error }}");
        @endforeach
    @endif
</script>


    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-3 rounded-xl">
                        <i class="fas fa-spa text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1
                            class="text-3xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent">
                            Danh sách dịch vụ
                        </h1>
                        <p class="text-gray-500 mt-1">Quản lý các dịch vụ spa và làm đẹp</p>
                    </div>
                </div>
                <a href="{{ route('dichvu.create') }}"
                    class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Thêm dịch vụ
                </a>

            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-white rounded-2xl shadow-lg p-6 border border-pink-100 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Tổng dịch vụ</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $total }}</p>
                    </div>
                    <div class="bg-pink-100 p-3 rounded-xl">
                        <i class="fas fa-list text-pink-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-2xl shadow-lg p-6 border border-purple-100 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Đang hoạt động</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $active }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-xl">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-2xl shadow-lg p-6 border border-orange-100 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Tạm dừng</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $paused }}</p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-xl">
                        <i class="fas fa-pause-circle text-orange-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div
                class="bg-white rounded-2xl shadow-lg p-6 border border-indigo-100 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Giá trung bình</p>
                        <p class="text-3xl font-bold text-gray-800">{{ number_format($avgPrice, 0, ',', '.') }} VNĐ</p>
                    </div>
                    <div class="bg-indigo-100 p-3 rounded-xl">
                        <i class="fas fa-chart-line text-indigo-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- Search and Filter -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-pink-100 mb-8">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="searchInput" placeholder="Tìm kiếm dịch vụ..."
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    </div>
                </div>
                <select id="statusFilter"
                    class="px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active">Đang hoạt động</option>
                    <option value="paused">Tạm dừng</option>
                </select>

            </div>
        </div>

        <!-- Services Table -->
        <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-pink-500 to-purple-600 text-white">
                            <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-hashtag text-xs"></i>
                                    <span>STT</span>
                                </div>
                            </th>
                            <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-spa text-xs"></i>
                                    <span>Tên dịch vụ</span>
                                </div>
                            </th>
                            <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-money-bill-wave text-xs"></i>
                                    <span>Giá</span>
                                </div>
                            </th>
                            <th class="py-4 px-6 text-left font-semibold text-sm uppercase tracking-wider">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-clock text-xs"></i>
                                    <span>Thời gian</span>
                                </div>
                            </th>
                            <th class="py-4 px-6 text-center font-semibold text-sm uppercase tracking-wider">
                                <div class="flex items-center justify-center space-x-2">
                                    <i class="fas fa-eye text-xs"></i>
                                    <span>Hiển thị</span>
                                </div>
                            </th>
                            <th class="py-4 px-6 text-center font-semibold text-sm uppercase tracking-wider">
                                <div class="flex items-center justify-center space-x-2">
                                    <i class="fas fa-cogs text-xs"></i>
                                    <span>Quản lý</span>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody id="dichvuTableBody" class="divide-y divide-gray-100">
                        @include('admin.spa.locspa', ['dichvus' => $dichvus]);
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @php
            $from = ($dichvus->currentPage() - 1) * $dichvus->perPage() + 1;
            $to = $from + $dichvus->count() - 1;
            $total = $dichvus->total();
            $lastPage = $dichvus->lastPage();
            $currentPage = $dichvus->currentPage();

            // Tạo mảng các trang sẽ hiển thị (ví dụ tối đa 5 trang)
            $pages = [];

            $start = max($currentPage - 2, 1);
            $end = min($currentPage + 2, $lastPage);

            for ($i = $start; $i <= $end; $i++) {
                $pages[] = $i;
            }
        @endphp

        <div class="mt-8 flex items-center justify-between bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
            <div class="text-gray-600">
                Hiển thị <span class="font-semibold">{{ $from }}-{{ $to }}</span> trong tổng số <span
                    class="font-semibold">{{ $total }}</span> dịch vụ
            </div>
            <div class="flex items-center space-x-2">
                {{-- Nút Trước --}}
                @if ($dichvus->onFirstPage())
                    <button disabled
                        class="bg-gray-100 text-gray-400 px-4 py-2 rounded-lg font-medium flex items-center space-x-2 cursor-not-allowed">
                        <i class="fas fa-chevron-left text-sm"></i>
                        <span>Trước</span>
                    </button>
                @else
                    <a href="{{ $dichvus->previousPageUrl() }}"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium flex items-center space-x-2">
                        <i class="fas fa-chevron-left text-sm"></i>
                        <span>Trước</span>
                    </a>
                @endif

                {{-- Nếu start > 1, hiện nút trang 1 và dấu ... --}}
                @if ($start > 1)
                    <a href="{{ $dichvus->url(1) }}"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium">
                        1
                    </a>
                    @if ($start > 2)
                        <span class="px-2 text-gray-500">...</span>
                    @endif
                @endif

                {{-- Các số trang chính --}}
                @foreach ($pages as $page)
                    @if ($page == $currentPage)
                        <button
                            class="bg-gradient-to-r from-pink-500 to-purple-600 text-white px-4 py-2 rounded-lg font-medium">
                            {{ $page }}
                        </button>
                    @else
                        <a href="{{ $dichvus->url($page) }}"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                {{-- Nếu end < lastPage, hiện dấu ... và nút trang cuối --}}
                @if ($end < $lastPage)
                    @if ($end < $lastPage - 1)
                        <span class="px-2 text-gray-500">...</span>
                    @endif
                    <a href="{{ $dichvus->url($lastPage) }}"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium">
                        {{ $lastPage }}
                    </a>
                @endif

                {{-- Nút Sau --}}
                @if ($dichvus->hasMorePages())
                    <a href="{{ $dichvus->nextPageUrl() }}"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium flex items-center space-x-2">
                        <span>Sau</span>
                        <i class="fas fa-chevron-right text-sm"></i>
                    </a>
                @else
                    <button disabled
                        class="bg-gray-100 text-gray-400 px-4 py-2 rounded-lg font-medium flex items-center space-x-2 cursor-not-allowed">
                        <span>Sau</span>
                        <i class="fas fa-chevron-right text-sm"></i>
                    </button>
                @endif
            </div>
        </div>

    </div>
    <script>
        function confirmDelete(id, name) {
            Swal.fire({
                title: `Bạn có chắc muốn xóa dịch vụ "${name}" không?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Có, xóa ngay!',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            })
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            function fetchData() {
                var search = $('#searchInput').val().trim();
                var status = $('#statusFilter').val();

                // Nếu không lọc gì (tất cả trạng thái và search rỗng), reload trang để phân trang Laravel xử lý


                // Ngược lại gọi ajax lấy dữ liệu filtered
                $.ajax({
                    url: "{{ route('dichvu.filter') }}",
                    type: "GET",
                    data: {
                        search: search,
                        status: status
                    },
                    success: function(data) {
                        $('#dichvuTableBody').html(data);
                        // Nếu bạn muốn cập nhật số lượng, có thể thêm đoạn xử lý ở đây
                    },
                    error: function() {
                        alert('Lỗi tải dữ liệu, vui lòng thử lại!');
                    }
                });
            }

            $('#searchInput, #statusFilter').on('input change', function() {
                fetchData();
            });

            // Gọi fetchData lần đầu
            fetchData();
        });
    </script>


@endsection
