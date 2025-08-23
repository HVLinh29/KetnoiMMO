
    @foreach ($categories as $index => $category)
        <tr class="hover:bg-gray-50 transition-colors duration-150">
            <!-- STT -->
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                {{ $index + 1 }}
            </td>

            <!-- Tên danh mục -->
            <td class="px-6 py-4 text-sm text-gray-900">
                {{ $category->name }}
            </td>

            <!-- Slug -->
            <td class="px-6 py-4 text-sm text-gray-500">
                {{ $category->slug }}
            </td>

            <!-- Mô tả -->
            <td class="px-6 py-4 text-sm text-gray-500">
                {{ $category->description }}
            </td>

            <!-- Số bài viết -->
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ $category->post_count }} bài viết
                </span>
            </td>

            <!-- Thao tác -->
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <div class="flex space-x-2">
                    <!-- Sửa -->
                    <a href="{{ route('admin.category-post.edit', $category->id) }}"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        Sửa
                    </a>

                    <!-- Xóa -->
                    <form action="{{ route('admin.category-post.destroy', $category->id) }}" method="POST"
                        class="delete-form">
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

