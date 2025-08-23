@foreach ($posts as $index => $post)
    <tr class="hover:bg-gray-50 transition-colors duration-150">
        <!-- STT -->
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
            {{ $posts->firstItem() + $index }}
        </td>

        <!-- Danh mục -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $post->category->name ?? 'Chưa có danh mục' }}
        </td>

        <!-- Tên bài viết -->
        <td class="px-6 py-4 text-sm text-gray-900">
            {{ $post->name }}
        </td>

        <!-- Slug -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $post->slug }}
        </td>

        <!-- Mô tả ngắn -->
        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $post->short_description }}">
            {{ $post->short_description }}
        </td>

        <!-- Ảnh -->
        <td class="px-6 py-4">
            @if ($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" 
                     alt="Ảnh bài viết" 
                     class="h-10 w-10 rounded-full object-cover border shadow-sm">
            @else
                <span class="text-gray-400 text-xs italic">No Image</span>
            @endif
        </td>

        <!-- Trạng thái -->
        <td class="px-6 py-4 text-sm font-medium">
            @if ($post->status == 1)
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Hoạt động</span>
            @else
                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Ẩn</span>
            @endif
        </td>

        <!-- Thao tác -->
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
            <div class="flex space-x-2">
                <a href="{{ route('admin.post.edit', $post->id) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                   ✏️ Sửa
                </a>

                <form action="{{ route('admin.post.destroy', $post->id) }}" method="POST" class="delete-form">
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
