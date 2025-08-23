@foreach ($seos as $index => $seo)
    <tr class="hover:bg-gray-50 transition-colors duration-150">
        <!-- STT -->
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
            {{ $seos->firstItem() + $index }}
        </td>

        <!-- Page -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->page }}
        </td>

        <!-- Meta Title -->
        <td class="px-6 py-4 text-sm text-gray-900">
            {{ $seo->meta_title }}
        </td>

        <!-- Meta Description -->
        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $seo->meta_description }}">
            {{ $seo->meta_description }}
        </td>

        <!-- Meta Keywords -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->meta_keywords }}
        </td>

        <!-- OG Title -->
        <td class="px-6 py-4 text-sm text-gray-900">
            {{ $seo->og_title }}
        </td>

        <!-- OG Description -->
        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $seo->og_description }}">
            {{ $seo->og_description }}
        </td>

        <!-- OG Image -->
        <td class="px-6 py-4">
            @if ($seo->og_image)
                <img src="{{ asset('storage/' . $seo->og_image) }}" 
                     alt="OG Image" 
                     class="h-10 w-10 rounded-full object-cover border shadow-sm">
            @else
                <span class="text-gray-400 text-xs italic">No Image</span>
            @endif
        </td>

        <!-- OG URL -->
        <td class="px-6 py-4 text-sm text-blue-600 truncate max-w-xs" title="{{ $seo->og_url }}">
            <a href="{{ $seo->og_url }}" target="_blank">{{ $seo->og_url }}</a>
        </td>

        <!-- OG Type -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->og_type }}
        </td>

        <!-- Twitter Card -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->twitter_card }}
        </td>

        <!-- Twitter Title -->
        <td class="px-6 py-4 text-sm text-gray-900">
            {{ $seo->twitter_title }}
        </td>

        <!-- Twitter Description -->
        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="{{ $seo->twitter_description }}">
            {{ $seo->twitter_description }}
        </td>

        <!-- Twitter Image -->
        <td class="px-6 py-4">
            @if ($seo->twitter_image)
                <img src="{{ asset('storage/' . $seo->twitter_image) }}" 
                     alt="Twitter Image" 
                     class="h-10 w-10 rounded-full object-cover border shadow-sm">
            @else
                <span class="text-gray-400 text-xs italic">No Image</span>
            @endif
        </td>

        <!-- Author -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->author }}
        </td>

        <!-- Canonical -->
        <td class="px-6 py-4 text-sm text-blue-600 truncate max-w-xs" title="{{ $seo->canonical }}">
            <a href="{{ $seo->canonical }}" target="_blank">{{ $seo->canonical }}</a>
        </td>

        <!-- OG Site Name -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->og_site_name }}
        </td>

        <!-- Theme Color -->
        <td class="px-6 py-4">
            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium border"
                  style="background: {{ $seo->theme_color }}; color: #fff;">
                {{ $seo->theme_color }}
            </span>
        </td>

        <!-- Scheme -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->scheme }}
        </td>

        <!-- Scheme1 -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->scheme1 }}
        </td>

        <!-- Scheme2 -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->scheme2 }}
        </td>

        <!-- Scheme3 -->
        <td class="px-6 py-4 text-sm text-gray-500">
            {{ $seo->scheme3 }}
        </td>

        <!-- Thao tác -->
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
            <div class="flex space-x-2">
                <a href="{{ route('admin.seo.edit', $seo->id) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                   ✏️ Sửa
                </a>

                <form action="{{ route('admin.seo.destroy', $seo->id) }}" method="POST" class="delete-form">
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
