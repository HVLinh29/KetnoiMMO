 <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Hiển thị
                        <span class="font-medium">{{ $products->firstItem() }}</span>
                        đến
                        <span class="font-medium">{{ $products->lastItem() }}</span>
                        trong tổng số
                        <span class="font-medium">{{ $products->total() }}</span> sản phẩm
                    </div>

                    <div class="flex items-center space-x-2">
                        {{-- Nút Previous --}}
                        @if ($products->onFirstPage())
                            <button
                                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg disabled:opacity-50"
                                disabled>Trước</button>
                        @else
                            <a href="{{ $products->previousPageUrl() }}"
                                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Trước</a>
                        @endif

                        {{-- Các trang --}}
                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if ($page == $products->currentPage())
                                <span
                                    class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-lg">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">{{ $page }}</a>
                            @endif
                        @endforeach

                        {{-- Nút Next --}}
                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}"
                                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Sau</a>
                        @else
                            <button
                                class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg disabled:opacity-50"
                                disabled>Sau</button>
                        @endif
                    </div>
                </div>