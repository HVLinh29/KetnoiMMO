 <!-- Product Detail Modal -->
 <div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
     <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
         <div class="sticky top-0 bg-gradient-to-r from-purple-600 to-blue-600 text-white p-6 rounded-t-2xl">
             <div class="flex justify-between items-center">
                 <h2 class="text-2xl font-bold">📱 Chi Tiết Sản Phẩm</h2>
                 <button onclick="closeProductDetail()" class="text-white hover:text-gray-200 transition-colors">
                     <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                             d="M6 18L18 6M6 6l12 12" />
                     </svg>
                 </button>
             </div>
         </div>

         <div class="p-8">
             <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                 <!-- Product Images -->
                 <div class="space-y-4">
                     <!-- Main Image Display -->
                     <div class="relative">
                         <img id="mainProductImage"
                             src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='320' viewBox='0 0 400 320'%3E%3Crect width='400' height='320' fill='%23ddd6fe' rx='12'/%3E%3Cpath d='M100 140h200v60H100z' fill='%237c3aed'/%3E%3Ccircle cx='200' cy='100' r='16' fill='%235b21b6'/%3E%3C/svg%3E"
                             alt="Product"
                             class="w-full h-80 object-cover rounded-xl shadow-lg border-2 border-purple-200">
                         <div
                             class="absolute top-4 right-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm font-medium">
                             <span id="imageCounter">1</span> / <span id="totalImages">8</span>
                         </div>
                     </div>

                     <!-- Image Thumbnails Slider -->
                     <div class="relative">
                         <div class="flex items-center">
                             <button onclick="scrollImageGallery('left')"
                                 class="absolute left-0 z-10 bg-white shadow-lg rounded-full p-2 hover:bg-gray-50 transition-colors border border-gray-200">
                                 <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                         d="M15 19l-7-7 7-7" />
                                 </svg>
                             </button>
                             <div id="imageGallery" class="flex space-x-2 overflow-x-hidden scroll-smooth mx-8">
                                 <img onclick="changeMainImage(this, 1)"
                                     src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Crect width='80' height='80' fill='%23ddd6fe' rx='8'/%3E%3Cpath d='M25 35h30v15H25z' fill='%237c3aed'/%3E%3C/svg%3E"
                                     class="w-20 h-20 object-cover rounded-lg border-2 border-purple-400 cursor-pointer hover:border-purple-600 transition-colors flex-shrink-0">
                                 <img onclick="changeMainImage(this, 2)"
                                     src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Crect width='80' height='80' fill='%23e0e7ff' rx='8'/%3E%3Cpath d='M20 30h40v20H20z' fill='%236366f1'/%3E%3C/svg%3E"
                                     class="w-20 h-20 object-cover rounded-lg border-2 border-gray-200 cursor-pointer hover:border-purple-400 transition-colors flex-shrink-0">
                                 <img onclick="changeMainImage(this, 3)"
                                     src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Crect width='80' height='80' fill='%23f3e8ff' rx='8'/%3E%3Cpath d='M25 25h30v30H25z' fill='%23a855f7'/%3E%3C/svg%3E"
                                     class="w-20 h-20 object-cover rounded-lg border-2 border-gray-200 cursor-pointer hover:border-purple-400 transition-colors flex-shrink-0">
                                 
                             </div>
                             <button onclick="scrollImageGallery('right')"
                                 class="absolute right-0 z-10 bg-white shadow-lg rounded-full p-2 hover:bg-gray-50 transition-colors border border-gray-200">
                                 <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                         d="M9 5l7 7-7 7" />
                                 </svg>
                             </button>
                         </div>
                     </div>

                     <!-- Video Gallery -->
                     <div class="mt-6">
                         <h5 class="text-md font-bold text-gray-900 mb-3">🎥 Video sản phẩm</h5>

                         <!-- Main Video Display -->
                         <div class="relative mb-3">
                             <img id="mainVideoThumbnail"
                                 src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='240' viewBox='0 0 400 240'%3E%3Crect width='400' height='240' fill='%23fef2f2' rx='12'/%3E%3Cpath d='M120 80h160v80H120z' fill='%23ef4444'/%3E%3Cpath d='M160 100l60 30-60 30z' fill='white'/%3E%3C/svg%3E"
                                 class="w-full h-48 object-cover rounded-xl shadow-lg border-2 border-red-200 cursor-pointer hover:border-red-400 transition-colors">
                             <div class="absolute inset-0 flex items-center justify-center">
                                 <div class="bg-black bg-opacity-50 rounded-full p-4">
                                     <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                                         <path d="M8 5v14l11-7z" />
                                     </svg>
                                 </div>
                             </div>
                             <div
                                 class="absolute top-4 right-4 bg-black bg-opacity-50 text-white px-3 py-1 rounded-full text-sm font-medium">
                                 <span id="videoCounter">1</span> / <span id="totalVideos">5</span>
                             </div>
                         </div>

                         <!-- Video Thumbnails Slider -->
                         <div class="relative">
                             <div class="flex items-center">
                                 <button onclick="scrollVideoGallery('left')"
                                     class="absolute left-0 z-10 bg-white shadow-lg rounded-full p-2 hover:bg-gray-50 transition-colors border border-gray-200">
                                     <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                             d="M15 19l-7-7 7-7" />
                                     </svg>
                                 </button>
                                 <div id="videoGallery" class="flex space-x-2 overflow-x-hidden scroll-smooth mx-8">
                                     <div onclick="changeMainVideo(this, 1)"
                                         class="relative cursor-pointer flex-shrink-0">
                                         <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='60' viewBox='0 0 80 60'%3E%3Crect width='80' height='60' fill='%23fef2f2' rx='6'/%3E%3Cpath d='M25 20h30v20H25z' fill='%23ef4444'/%3E%3Cpath d='M32 25l16 8-16 8z' fill='white'/%3E%3C/svg%3E"
                                             class="w-20 h-15 object-cover rounded-lg border-2 border-red-400 hover:border-red-600 transition-colors">
                                         <div class="absolute inset-0 flex items-center justify-center">
                                             <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                 <path d="M8 5v14l11-7z" />
                                             </svg>
                                         </div>
                                     </div>
                                     <div onclick="changeMainVideo(this, 2)"
                                         class="relative cursor-pointer flex-shrink-0">
                                         <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='60' viewBox='0 0 80 60'%3E%3Crect width='80' height='60' fill='%23f0f9ff' rx='6'/%3E%3Cpath d='M25 20h30v20H25z' fill='%230ea5e9'/%3E%3Cpath d='M32 25l16 8-16 8z' fill='white'/%3E%3C/svg%3E"
                                             class="w-20 h-15 object-cover rounded-lg border-2 border-gray-200 hover:border-red-400 transition-colors">
                                         <div class="absolute inset-0 flex items-center justify-center">
                                             <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                 <path d="M8 5v14l11-7z" />
                                             </svg>
                                         </div>
                                     </div>
                                    
                                 </div>
                                 <button onclick="scrollVideoGallery('right')"
                                     class="absolute right-0 z-10 bg-white shadow-lg rounded-full p-2 hover:bg-gray-50 transition-colors border border-gray-200">
                                     <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                             d="M9 5l7 7-7 7" />
                                     </svg>
                                 </button>
                             </div>
                         </div>
                     </div>
                 </div>

                 <!-- Product Info -->
                 <div class="space-y-6">
                     <div>
                         <h3 id="modalProductName" class="text-3xl font-bold text-gray-900 mb-2">iPhone 15 Pro
                             Max 256GB</h3>
                         <div class="flex items-center space-x-4 mb-4">
                             <div
                                 class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-pink-600">
                                 29.990.000₫</div>
                             <div
                                 class="inline-flex items-center px-4 py-2 rounded-full bg-gradient-to-r from-green-400 to-emerald-500 text-white font-bold">
                                 🎯 15% hoa hồng
                             </div>
                         </div>
                     </div>

                     <div class="grid grid-cols-3 gap-4">
                         <div
                             class="bg-gradient-to-r from-indigo-50 to-purple-50 p-4 rounded-xl border border-indigo-200">
                             <div class="text-sm text-indigo-600 font-medium">Lượt xem</div>
                             <div class="text-2xl font-bold text-indigo-700">👁️ 1,234</div>
                         </div>
                         <div class="bg-gradient-to-r from-blue-50 to-cyan-50 p-4 rounded-xl border border-blue-200">
                             <div class="text-sm text-blue-600 font-medium">Lượt lấy link</div>
                             <div class="text-2xl font-bold text-blue-700">🔗 89</div>
                         </div>
                         <div id="productStatus"
                             class="bg-gradient-to-r from-green-50 to-emerald-50 p-4 rounded-xl border border-green-200">
                             <div class="text-sm text-green-600 font-medium">Trạng thái</div>
                             <div class="text-lg font-bold text-green-700">✅ Hoạt động</div>
                         </div>
                     </div>

                     <div>
                         <h4 class="text-lg font-bold text-gray-900 mb-3">🏷️ Loại & Danh mục sản phẩm</h4>
                         <div class="space-y-3">
                             <div
                                 class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold bg-gradient-to-r from-blue-500 to-purple-600 text-white shadow-lg">
                                 📱 Điện tử
                             </div>
                             <div class="flex flex-wrap gap-2">
                                 <span
                                     class="inline-flex items-center px-3 py-2 rounded-full text-sm font-semibold bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 border border-blue-300">Smartphone</span>
                          
                             </div>
                         </div>
                     </div>

                     <div>
                         <h4 class="text-lg font-bold text-gray-900 mb-3">🔗 Link sản phẩm</h4>
                         <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-xl border border-blue-200">
                             <a href="https://example.com/iphone-15-pro-max" target="_blank"
                                 class="text-blue-600 hover:text-blue-800 font-medium break-all">
                                 https://example.com/iphone-15-pro-max-256gb-chinh-hang
                             </a>
                             <button onclick="copyLink()"
                                 class="ml-2 inline-flex items-center px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors">
                                 <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                         d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                 </svg>
                                 Copy
                             </button>
                         </div>
                     </div>

                     <div>
                         <h4 class="text-lg font-bold text-gray-900 mb-3">📸 Media</h4>
                         <div class="flex space-x-4">
                             <div
                                 class="bg-gradient-to-r from-purple-100 to-pink-100 px-4 py-3 rounded-xl border border-purple-200 text-center">
                                 <div class="text-2xl font-bold text-purple-700">📷 5</div>
                                 <div class="text-sm text-purple-600">Hình ảnh</div>
                             </div>
                             <div
                                 class="bg-gradient-to-r from-red-100 to-orange-100 px-4 py-3 rounded-xl border border-red-200 text-center">
                                 <div class="text-2xl font-bold text-red-700">🎥 2</div>
                                 <div class="text-sm text-red-600">Video</div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>

             <div class="mt-8">
                 <h4 class="text-lg font-bold text-gray-900 mb-3">📝 Mô tả chi tiết</h4>
                 <div class="bg-gradient-to-r from-gray-50 to-blue-50 p-6 rounded-xl border border-gray-200">
                     <p class="text-gray-700 leading-relaxed">
                         Điện thoại thông minh cao cấp với chip A17 Pro mạnh mẽ, camera 48MP chụp ảnh siêu nét,
                       
                     </p>
                 </div>
             </div>

             <div class="mt-8 flex justify-end space-x-4">
               
                 <button onclick="closeProductDetail()"
                     class="inline-flex items-center bg-gradient-to-r from-gray-400 to-gray-500 hover:from-gray-500 hover:to-gray-600 text-white px-6 py-3 rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl">
                     Đóng
                 </button>
             </div>
         </div>
     </div>
 </div>
