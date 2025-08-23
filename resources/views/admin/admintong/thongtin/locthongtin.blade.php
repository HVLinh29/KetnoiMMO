<tbody class="divide-y divide-gray-200">
    @foreach ($thongtin as $index => $item)
        <tr class="hover:bg-gray-50 transition-colors duration-150">
            <!-- STT -->
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                {{ $thongtin->firstItem() + $index }}
            </td>

            <!-- Tên thông tin -->
            <td class="px-6 py-4 text-sm text-gray-900">
                {{ $item->ten_thong_tin }}
            </td>

   

            <!-- Nội dung -->
            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs" title="{{ $item->noi_dung }}">
                {!! Str::limit(strip_tags($item->noi_dung), 40, '...') !!}
            </td>

            <!-- Lưu ý -->
            <td class="px-6 py-4 text-sm text-gray-500" title="{{ $item->luu_y }}">
                {{ Str::limit($item->luu_y, 40, '...') }}
            </td>

            <!-- Câu hỏi -->
            <td class="px-6 py-4 text-sm text-gray-900" title="{{ $item->cau_hoi }}">
                {{ Str::limit($item->cau_hoi, 40, '...') }}
            </td>

            <!-- Câu trả lời -->
            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs" title="{{ $item->cau_tra_loi }}">
                {{ Str::limit($item->cau_tra_loi, 40, '...') }}
            </td>


            <!-- Thao tác -->
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <div class="flex space-x-2">
                    <a href="{{ route('admin.thongtin.edit', $item->id) }}"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                        ✏️ Sửa
                    </a>

                    <form action="{{ route('admin.thongtin.destroy', $item->id) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button"
                            class="delete-btn bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                            🗑 Xóa
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @endforeach
</tbody>
