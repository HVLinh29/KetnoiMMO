 @foreach ($dichvus as $index => $dv)
                            <tr
                                class="hover:bg-gradient-to-r hover:from-pink-50 hover:to-purple-50 transition-all duration-300 group">
                                <td class="py-5 px-6">
                                    <div class="flex items-center">
                                        <div
                                            class="bg-indigo-100 text-indigo-600 w-8 h-8 rounded-full flex items-center justify-center font-semibold text-sm">
                                            {{ $index + 1 }}
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-indigo-100 p-2 rounded-lg">
                                            <i class="fas fa-spa text-indigo-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800">{{ $dv->name }}</p>
                                            <p class="text-sm text-gray-500">
                                                {{ \Illuminate\Support\Str::limit($dv->short_description, 40, '...') }}</p>

                                        </div>
                                    </div>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="flex items-center space-x-2">
                                        <span
                                            class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            {{ number_format($dv->price, 0, ',', '.') }} VNĐ
                                        </span>
                                        @if ($dv->price_description)
                                            <span
                                                class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs font-medium">
                                                {{ $dv->price_description }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-clock text-gray-400 text-sm"></i>
                                        <span class="text-gray-700 font-medium">{{ $dv->duration }} phút</span>
                                    </div>
                                </td>
                                <td class="py-5 px-6 text-center">
                                    @if ($dv->status == 1)
                                        <a href="{{ route('dichvu.unactive', $dv->id) }}"
                                            class="inline-flex cursor-pointer items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 hover:bg-green-200 transition">
                                            <i class="fas fa-check-circle mr-2 text-xs"></i>
                                            Đang hoạt động
                                        </a>
                                    @else
                                        <a href="{{ route('dichvu.active', $dv->id) }}"
                                            class="inline-flex cursor-pointer items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-800 hover:bg-orange-200 transition">
                                            <i class="fas fa-pause-circle mr-2 text-xs"></i>
                                            Tạm dừng
                                        </a>
                                    @endif
                                </td>

                                <td class="py-5 px-6">
                                    <div class="flex items-center justify-center space-x-3">
                                        <a href="{{ route('dichvu.edit', $dv->id) }}"
                                            class="bg-blue-100 hover:bg-blue-200 text-blue-600 px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                                            <i class="fas fa-edit text-sm"></i>
                                            <span>Sửa</span>
                                        </a>
                                        <form id="delete-form-{{ $dv->id }}"
                                            action="{{ route('dichvu.destroy', $dv->id) }}" method="POST"
                                            style="display:none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <button
                                            onclick="confirmDelete('{{ $dv->id }}', '{{ addslashes($dv->name) }}')"
                                            class="bg-red-100 hover:bg-red-200 text-red-600 px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center space-x-2">
                                            <i class="fas fa-trash text-sm"></i>
                                            <span>Xóa</span>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @endforeach