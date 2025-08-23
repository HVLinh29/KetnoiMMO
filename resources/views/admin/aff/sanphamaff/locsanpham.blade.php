  @foreach ($products as $key => $product)
      <tr
          class="hover:bg-gradient-to-r hover:from-purple-50 hover:to-blue-50 transition-all duration-300 border-l-4 border-transparent hover:border-purple-400">
          <!-- STT -->
          <td class="px-6 py-6 whitespace-nowrap">
              <div
                  class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-purple-500 to-blue-500 text-white rounded-full font-bold">
                  {{ $key + 1 }}
              </div>
          </td>

          <!-- Sản phẩm -->
          <td class="px-6 py-6">
              <div class="flex items-start space-x-4">
                  <div class="relative">
                      @if ($product->main_image)
                          <img src="{{ asset('storage/' . $product->main_image) }}" width="80" height="80"
                              alt="{{ $product->name }}"
                              class="w-20 h-20 rounded-xl object-cover shadow-lg border-2 border-purple-200">
                      @else
                          <img src="https://via.placeholder.com/80x80?text=No+Image"
                              class="w-20 h-20 rounded-xl object-cover shadow-lg border-2 border-purple-200">
                      @endif
                  </div>
                  <div class="flex-1 min-w-0">
                      <h3 class="text-lg font-bold text-gray-900 mb-2"> {{ $product->name }}
                      </h3>
                      <p class="text-sm text-gray-600 mb-3 leading-relaxed">
                          {{ $product->short_description }}</p>
                      <div class="flex items-center space-x-2">
                          <a href="{{ $product->url }}" target="_blank"
                              class="text-sm text-blue-600 hover:text-blue-800 font-medium bg-blue-50 px-3 py-1 rounded-lg transition-all hover:bg-blue-100 truncate max-w-48">
                              {{ $product->url }}
                          </a>
                          <button onclick="copyProductLink('{{ $product->url }}')"
                              class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs font-medium transition-colors">
                              Copy
                          </button>
                      </div>
                  </div>
              </div>
          </td>

          <!-- Loại & Danh mục -->
          <td class="px-6 py-6">
              <div class="space-y-3">
                  <!-- Loại -->
                  <div
                      class="inline-flex items-center px-3 py-2 rounded-xl text-sm font-bold bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg">
                      {{ $product->productType->name ?? 'Chưa có loại' }}
                  </div>

                  <!-- Danh mục -->
                  <div class="flex flex-wrap gap-2">
                      @if (is_array($product->categories))
                          @php
                              $totalCategories = count($product->categories);
                              $displayedCategories = array_slice($product->categories, 0, 2); // lấy 2 cái đầu
                          @endphp

                          @foreach ($displayedCategories as $cateId)
                              @php
                                  $cate = \App\Models\Category::find($cateId);
                              @endphp
                              @if ($cate)
                                  <span
                                      class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 border border-blue-300">
                                      {{ $cate->name }}
                                  </span>
                              @endif
                          @endforeach

                          {{-- Nếu còn dư danh mục thì in ra +n... --}}
                          @if ($totalCategories > 2)
                              <span
                                  class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-700 border border-gray-300">
                                  +{{ $totalCategories - 2 }}...
                              </span>
                          @endif
                      @endif
                  </div>
              </div>
          </td>


          <!-- Giá & Hoa hồng -->
          <td class="px-6 py-6">
              <div class="space-y-2">
                  <div
                      class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-pink-600">
                      {{ number_format($product->price, 3, ',', '.') }}₫
                  </div>
                  <div
                      class="inline-flex items-center px-3 py-1 rounded-full bg-gradient-to-r from-green-400 to-emerald-500 text-white font-bold text-sm shadow-lg">
                      🎯 {{ $product->commission_rate }}% hoa hồng
                  </div>
              </div>
          </td>

          <!-- Lượt xem -->
          <td class="px-6 py-6">
              <div class="flex items-center justify-center">
                  <div
                      class="bg-gradient-to-r from-indigo-100 to-purple-100 px-4 py-3 rounded-xl border border-indigo-200">
                      <div class="flex items-center text-lg font-bold text-indigo-700">
                          {{ number_format($product->view) }}
                      </div>
                      <div class="text-xs text-indigo-500 mt-1">lượt xem</div>
                  </div>
              </div>
          </td>

          <!-- Lượt lấy link -->
          <td class="px-6 py-6">
              <div class="flex items-center justify-center">
                  <div class="bg-gradient-to-r from-blue-100 to-cyan-100 px-4 py-3 rounded-xl border border-blue-200">
                      <div class="flex items-center text-lg font-bold text-blue-700">
                          {{ number_format($product->click) }}
                      </div>
                      <div class="text-xs text-blue-500 mt-1">lượt lấy</div>
                  </div>
              </div>
          </td>

          <!-- Trạng thái -->
          <td class="px-6 py-6 text-center">
              @if ($product->status == 1)
                  <a href="{{ URL::to('/unactive-product/' . $product->id) }}"
                      class="text-sm font-semibold text-green-600 hover:underline">
                      Hoạt động
                  </a>
              @else
                  <a href="{{ URL::to('/active-product/' . $product->id) }}"
                      class="text-sm font-semibold text-red-500 hover:underline">
                      Tạm dừng
                  </a>
              @endif
          </td>


          <!-- Thao tác -->
          <td class="px-6 py-6">
              <div class="flex flex-col space-y-2">
                  <button onclick="showProductDetail({{ $product->id }})"
                      class="inline-flex items-center justify-center bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                      <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                      Chi tiết
                  </button>
                  <a href="{{ route('admin.editproduct', $product->id) }}"
                      class="inline-flex items-center justify-center bg-gradient-to-r from-yellow-400 to-orange-500 
          hover:from-yellow-500 hover:to-orange-600 text-white px-4 py-2 rounded-xl text-sm font-bold 
          transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                      <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828
              2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                      Sửa
                  </a>
                  <form id="delete-form-{{ $product->id }}" action="{{ route('admin.deleteproduct', $product->id) }}"
                      method="POST" style="display: inline;">
                      @csrf
                      @method('DELETE')
                      <button type="button" onclick="confirmDelete({{ $product->id }})"
                          class="inline-flex items-center justify-center bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                          Xóa
                      </button>
                  </form>

              </div>
          </td>
      </tr>
  @endforeach
