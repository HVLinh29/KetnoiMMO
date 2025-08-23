{{-- <div class="product-card bg-white rounded-2xl shadow-lg overflow-hidden">
    <div class="h-48 bg-gradient-to-br from-purple-200 to-pink-200 flex items-center justify-center">
        @if ($product->main_image)
            <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}"
                class="w-full h-full object-cover">
        @else
            <span class="text-6xl">🛍️</span>
        @endif
    </div>
    <div class="p-4">
        <div class="flex flex-wrap items-center gap-1 mb-2">
            @if ($product->click > 100)
                <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded-full text-xs">HOT</span>
            @endif
            @if ($product->categories && is_array($product->categories))
                @foreach ($product->categories as $categoryId)
                    @php $category = $categories->firstWhere('id', $categoryId); @endphp
                    @if ($category)
                        <span
                            class="bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full text-xs">{{ $category->name }}</span>
                    @endif
                @endforeach
            @endif
        </div>
        <h3 class="font-bold text-gray-800 mb-1">{{ $product->name }}</h3>
        <p class="text-gray-600 text-sm mb-2 line-clamp-1">{{ $product->short_description }}</p>
        <div class="flex justify-between items-center mb-2">
            <span class="text-lg font-bold text-purple-600">{{ number_format($product->price) }}đ</span>
            <span class="bg-green-100 text-green-600 px-2 py-0.5 rounded-full text-xs">{{ $product->commission_rate }}%
                hoa hồng</span>
        </div>
        <div class="flex justify-between text-xs text-gray-500 mb-3">
            <span>👁️ {{ number_format($product->view) }}</span>
            <span>🔗 {{ number_format($product->click) }}</span>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('product.detail', $product->slug) }}"
                class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all text-center block">
                Xem chi tiết
            </a>

            <button onclick="copyProductLink('{{ $product->url }}', {{ $product->id }})"
                class="px-3 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all">Copy
                link</button>
        </div>
    </div>
</div> --}}
<div onclick="window.location='{{ route('product.detail', $product->slug) }}'"
    class="product-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer transition-transform hover:scale-105">

    <div class="h-48 bg-gradient-to-br from-purple-200 to-pink-200 flex items-center justify-center">
        @if ($product->main_image)
            <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}"
                class="w-full h-full object-cover">
        @else
            <span class="text-6xl">🛍️</span>
        @endif
    </div>

    <div class="p-4">
        <div class="flex flex-wrap items-center gap-1 mb-2">
            @if ($product->click > 100)
                <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded-full text-xs">HOT</span>
            @endif
            @if ($product->categories && is_array($product->categories))
                @foreach ($product->categories as $categoryId)
                    @php $category = $categories->firstWhere('id', $categoryId); @endphp
                    @if ($category)
                        <span
                            class="bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full text-xs">{{ $category->name }}</span>
                    @endif
                @endforeach
            @endif
        </div>

        <h3 class="font-bold text-gray-800 mb-1">{{ $product->name }}</h3>
        <p class="text-gray-600 text-sm mb-2 line-clamp-1">{{ $product->short_description }}</p>

        <div class="flex justify-between items-center mb-2">
            <span class="text-lg font-bold text-purple-600">{{ number_format($product->price) }} đ</span>
            <span
                class="bg-green-100 text-green-600 px-2 py-0.5 rounded-full text-xs">{{ $product->commission_rate }}% hoa hồng</span>
        </div>

        <div class="flex justify-between text-xs text-gray-500 mb-3">
            <span>👁️ {{ number_format($product->view) }} lượt xem</span>
            <span>🔗 {{ number_format($product->click) }} lượt click</span>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('product.detail', $product->slug) }}"
                class="flex-1 bg-gradient-to-r from-purple-400 to-pink-500 text-white py-2 rounded-lg font-semibold hover:shadow-lg transition-all text-center block"
                onclick="event.stopPropagation();">
                Xem chi tiết
            </a>

            <button onclick="event.stopPropagation(); copyProductLink('{{ $product->url }}', {{ $product->id }})"
                class="px-3 py-2 border-2 border-purple-400 text-purple-600 rounded-lg font-semibold hover:bg-purple-50 transition-all">
                Copy link
            </button>
        </div>
    </div>
</div>

