 @foreach ($categories as $index => $category)
     <tr class="hover:bg-gray-50 transition-colors duration-150">
         <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
             {{ $index + 1 }}
         </td>
         <td class="px-6 py-4 text-sm text-gray-500">
             {{ $category->productType->name ?? 'Không xác định' }}
         </td>
         <td class="px-6 py-4 whitespace-nowrap">
             <div class="flex items-center">

                 <div class="flex-shrink-0 h-10 w-10">
                     @if ($category->image && Storage::disk('public')->exists($category->image))
                         <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                             class="h-10 w-10 rounded-full object-cover border-2 border-blue-200 shadow-sm">
                     @else
                         <div
                             class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center border-2 border-blue-200 shadow-sm">
                             <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                     d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                 </path>
                             </svg>
                         </div>
                     @endif
                 </div>
                 <div class="ml-4">
                     <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                     <div class="text-sm text-gray-500">{{ $category->keywords }}</div>
                 </div>
             </div>
         </td>
         <td class="px-6 py-4 text-sm text-gray-500">
             {{ $category->description }}
         </td>
         <td class="px-6 py-4 text-sm">
             <span
                 class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gradient-to-r from-green-400 to-blue-500 text-white shadow-lg">
                 {{ $category->sale }}
             </span>
         </td>
         <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
             <span
                 class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                 {{ $category->product_count }} sản phẩm
             </span>
         </td>
         <td class="px-6 py-4 whitespace-nowrap">
             @if ($category->status)
                 <span
                     class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                     <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5"></span>
                     Hoạt động
                 </span>
             @else
                 <span
                     class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                     <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full mr-1.5"></span>
                     Tạm dừng
                 </span>
             @endif
         </td>
         <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
             <div class="flex space-x-2">
                 <a href="{{ route('admin.categoryaff.edit', $category->id) }}"
                     class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                     <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                             d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                         </path>
                     </svg>
                     Sửa
                 </a>

                 <form action="{{ route('admin.categoryaff.destroy', $category->id) }}" method="POST"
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
