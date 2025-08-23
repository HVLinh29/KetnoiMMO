@extends('admin_spa')

@section('main_spa')
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAboGB1Q4zVdmB2Bk3-7UNCGU96ehJO3jg-7UNCGU96ehJO3jg&libraries=places&language=vi">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .image-preview {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>');
            background-size: 48px 48px;
            background-repeat: no-repeat;
            background-position: center;
        }

        .video-preview {
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>');
            background-size: 48px 48px;
            background-repeat: no-repeat;
            background-position: center;
        }

        .service-card {
            transition: all 0.3s ease;
            transform: translateY(0);
        }

        .service-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .service-card.selected {
            background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 100%);
            border-color: #ec4899;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(236, 72, 153, 0.2);
        }

        #map {
            height: 300px;
            border-radius: 12px;
        }
    </style>

    <div class="bg-gradient-to-br from-pink-50 via-purple-50 to-indigo-100 min-h-screen">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center mb-8">
                <h1
                    class="text-4xl font-bold bg-gradient-to-r from-pink-600 to-purple-600 bg-clip-text text-transparent mb-2">
                    <i class="fas fa-spa mr-3"></i>Tạo Spa Mới
                </h1>
                <p class="text-gray-600">Điền thông tin để tạo spa mới trong hệ thống</p>
            </div>

            <form action="{{ route('adminspa.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <!-- Basic Information Card -->
                <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-pink-500 to-purple-600 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center space-x-2">
                            <i class="fas fa-info-circle"></i>
                            <span>Thông tin cơ bản</span>
                        </h2>
                    </div>
                    <div class="p-6 space-y-6">
                        <!-- Spa Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-spa text-pink-500 mr-2"></i>
                                Tên Spa <span class="text-red-500">*</span>
                            </label>
                            <input name="name" type="text" value="{{ old('name') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white"
                                placeholder="Nhập tên spa của bạn...">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-link text-pink-500 mr-2"></i>
                                Slug <span class="text-red-500">*</span>
                            </label>
                            <input name="slug" type="text" value="{{ old('slug') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white"
                                placeholder="vd: spa-dep-nhat-ha-noi">
                            @error('slug')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-toggle-on text-pink-500 mr-2"></i>
                                Trạng thái <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="status" value="1" class="sr-only peer"
                                        {{ old('status', '1') == '1' ? 'checked' : '' }}>
                                    <div
                                        class="flex items-center p-4 border-2 border-gray-200 rounded-xl peer-checked:border-green-500 peer-checked:bg-green-50 transition-all duration-300">
                                        <div class="bg-green-100 p-2 rounded-lg mr-3 peer-checked:bg-green-200">
                                            <i class="fas fa-play text-green-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800">Hoạt động</p>
                                            <p class="text-sm text-gray-500">Spa đang hoạt động bình thường</p>
                                        </div>
                                    </div>
                                </label>
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="status" value="0" class="sr-only peer"
                                        {{ old('status') == '0' ? 'checked' : '' }}>
                                    <div
                                        class="flex items-center p-4 border-2 border-gray-200 rounded-xl peer-checked:border-orange-500 peer-checked:bg-orange-50 transition-all duration-300">
                                        <div class="bg-orange-100 p-2 rounded-lg mr-3 peer-checked:bg-orange-200">
                                            <i class="fas fa-pause text-orange-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800">Tạm dừng</p>
                                            <p class="text-sm text-gray-500">Spa tạm thời ngừng hoạt động</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            @error('status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address with Google Maps -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt text-pink-500 mr-2"></i>
                                Địa chỉ <span class="text-red-500">*</span>
                            </label>
                            <div class="space-y-4">
                                <div class="relative">
                                    <input name="address" type="text" id="addressInput" readonly
                                        value="{{ old('address') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 cursor-pointer"
                                        placeholder="Nhấn để chọn địa chỉ trên bản đồ...">
                                    <button type="button" id="selectAddressBtn"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 bg-pink-500 text-white px-3 py-1 rounded-lg hover:bg-pink-600 transition-colors">
                                        <i class="fas fa-map-marked-alt mr-1"></i>Chọn
                                    </button>
                                </div>
                                <div id="mapContainer" class="hidden">
                                    <div id="map"></div>
                                    <div class="mt-3 flex space-x-2">
                                        <button type="button" id="confirmAddress"
                                            class="flex-1 bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors">
                                            <i class="fas fa-check mr-2"></i>Xác nhận địa chỉ
                                        </button>
                                        <button type="button" id="cancelAddress"
                                            class="flex-1 bg-gray-500 text-white py-2 px-4 rounded-lg hover:bg-gray-600 transition-colors">
                                            <i class="fas fa-times mr-2"></i>Hủy
                                        </button>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Latitude</label>
                                        <input name="latitude" type="text" id="latitudeInput" readonly
                                            value="{{ old('latitude') }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Longitude</label>
                                        <input name="longitude" type="text" id="longitudeInput" readonly
                                            value="{{ old('longitude') }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                                    </div>
                                </div>
                            </div>
                            @error('address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-align-left text-pink-500 mr-2"></i>
                                Mô tả
                            </label>
                            <textarea name="description" rows="4"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white resize-none"
                                placeholder="Mô tả về spa, không gian, đặc điểm nổi bật...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-money-bill-wave text-pink-500 mr-2"></i>
                                Giá tiền <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input name="price" type="text" value="{{ old('price') }}"
                                    class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white font-bold"
                                    placeholder="500000">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                                    <span class="text-gray-500 font-medium">VNĐ</span>
                                </div>
                            </div>
                            @error('price')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-envelope text-pink-500 mr-2"></i>
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input name="email" type="email" value="{{ old('email') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white"
                                placeholder="spa@example.com">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-phone text-pink-500 mr-2"></i>
                                Số điện thoại <span class="text-red-500">*</span>
                            </label>
                            <input name="phone" type="tel" value="{{ old('phone') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white"
                                placeholder="0123 456 789">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Opening Hours -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-clock text-pink-500 mr-2"></i>
                                Giờ mở cửa <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Từ</label>
                                    <select name="open_time"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white">
                                        <option value="">Chọn giờ</option>
                                        <option value="06:00" {{ old('open_time') == '06:00' ? 'selected' : '' }}>06:00
                                        </option>
                                        <option value="07:00" {{ old('open_time') == '07:00' ? 'selected' : '' }}>07:00
                                        </option>
                                        <option value="08:00" {{ old('open_time') == '08:00' ? 'selected' : '' }}>08:00
                                        </option>
                                        <option value="09:00" {{ old('open_time') == '09:00' ? 'selected' : '' }}>09:00
                                        </option>
                                        <option value="10:00" {{ old('open_time') == '10:00' ? 'selected' : '' }}>10:00
                                        </option>
                                        <option value="11:00" {{ old('open_time') == '11:00' ? 'selected' : '' }}>11:00
                                        </option>
                                        <option value="12:00" {{ old('open_time') == '12:00' ? 'selected' : '' }}>12:00
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Đến</label>
                                    <select name="close_time"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white">
                                        <option value="">Chọn giờ</option>
                                        <option value="18:00" {{ old('close_time') == '18:00' ? 'selected' : '' }}>18:00
                                        </option>
                                        <option value="19:00" {{ old('close_time') == '19:00' ? 'selected' : '' }}>19:00
                                        </option>
                                        <option value="20:00" {{ old('close_time') == '20:00' ? 'selected' : '' }}>20:00
                                        </option>
                                        <option value="21:00" {{ old('close_time') == '21:00' ? 'selected' : '' }}>21:00
                                        </option>
                                        <option value="22:00" {{ old('close_time') == '22:00' ? 'selected' : '' }}>22:00
                                        </option>
                                        <option value="23:00" {{ old('close_time') == '23:00' ? 'selected' : '' }}>23:00
                                        </option>
                                        <option value="24:00" {{ old('close_time') == '24:00' ? 'selected' : '' }}>24:00
                                        </option>
                                    </select>
                                </div>
                            </div>
                            @error('open_time')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            @error('close_time')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Opening Days -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-calendar text-pink-500 mr-2"></i>
                                Ngày mở cửa <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Từ</label>
                                    <select name="open_day"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white">
                                        <option value="">Chọn ngày</option>
                                        <option value="monday" {{ old('open_day') == 'monday' ? 'selected' : '' }}>Thứ 2
                                        </option>
                                        <option value="tuesday" {{ old('open_day') == 'tuesday' ? 'selected' : '' }}>Thứ 3
                                        </option>
                                        <option value="wednesday" {{ old('open_day') == 'wednesday' ? 'selected' : '' }}>
                                            Thứ 4</option>
                                        <option value="thursday" {{ old('open_day') == 'thursday' ? 'selected' : '' }}>Thứ
                                            5</option>
                                        <option value="friday" {{ old('open_day') == 'friday' ? 'selected' : '' }}>Thứ 6
                                        </option>
                                        <option value="saturday" {{ old('open_day') == 'saturday' ? 'selected' : '' }}>Thứ
                                            7</option>
                                        <option value="sunday" {{ old('open_day') == 'sunday' ? 'selected' : '' }}>Chủ
                                            nhật</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Đến</label>
                                    <select name="close_day"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all duration-300 bg-gray-50 hover:bg-white">
                                        <option value="">Chọn ngày</option>
                                        <option value="monday" {{ old('close_day') == 'monday' ? 'selected' : '' }}>Thứ 2
                                        </option>
                                        <option value="tuesday" {{ old('close_day') == 'tuesday' ? 'selected' : '' }}>Thứ
                                            3</option>
                                        <option value="wednesday" {{ old('close_day') == 'wednesday' ? 'selected' : '' }}>
                                            Thứ 4</option>
                                        <option value="thursday" {{ old('close_day') == 'thursday' ? 'selected' : '' }}>
                                            Thứ 5</option>
                                        <option value="friday" {{ old('close_day') == 'friday' ? 'selected' : '' }}>Thứ 6
                                        </option>
                                        <option value="saturday" {{ old('close_day') == 'saturday' ? 'selected' : '' }}>
                                            Thứ 7</option>
                                        <option value="sunday" {{ old('close_day') == 'sunday' ? 'selected' : '' }}>Chủ
                                            nhật</option>
                                    </select>
                                </div>
                            </div>
                            @error('open_day')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            @error('close_day')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Media Upload Card -->
                <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center space-x-2">
                            <i class="fas fa-photo-video"></i>
                            <span>Hình ảnh & Video</span>
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Image Upload -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-image text-pink-500 mr-2"></i>
                                    Hình ảnh đại diện <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input name="image" type="file" accept="image/*" id="imageInput"
                                        class="hidden">
                                    <div id="imagePreview"
                                        class="w-full h-56 border-2 border-dashed border-gray-300 rounded-xl bg-gradient-to-br from-pink-50 to-purple-50 image-preview flex flex-col items-center justify-center cursor-pointer hover:border-pink-400 hover:from-pink-100 hover:to-purple-100 transition-all duration-300 group">
                                        <div class="text-center">
                                            <div
                                                class="bg-gradient-to-r from-pink-500 to-purple-600 p-4 rounded-full mb-4 group-hover:scale-110 transition-transform duration-300">
                                                <i class="fas fa-cloud-upload-alt text-2xl text-white"></i>
                                            </div>
                                            <p class="text-gray-700 font-semibold mb-1">Nhấn để chọn hình ảnh</p>
                                            <p class="text-sm text-gray-500">PNG, JPG, GIF tối đa 10MB</p>
                                        </div>
                                    </div>
                                </div>
                                @error('image')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Video Upload -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-video text-purple-500 mr-2"></i>
                                    Video giới thiệu
                                </label>
                                <div class="relative">
                                    <input name="video" type="file" accept="video/*" id="videoInput"
                                        class="hidden">
                                    <div id="videoPreview"
                                        class="w-full h-56 border-2 border-dashed border-gray-300 rounded-xl bg-gradient-to-br from-purple-50 to-indigo-50 video-preview flex flex-col items-center justify-center cursor-pointer hover:border-purple-400 hover:from-purple-100 hover:to-indigo-100 transition-all duration-300 group">
                                        <div class="text-center">
                                            <div
                                                class="bg-gradient-to-r from-purple-500 to-indigo-600 p-4 rounded-full mb-4 group-hover:scale-110 transition-transform duration-300">
                                                <i class="fas fa-video text-2xl text-white"></i>
                                            </div>
                                            <p class="text-gray-700 font-semibold mb-1">Nhấn để chọn video</p>
                                            <p class="text-sm text-gray-500">MP4, AVI, MOV tối đa 50MB</p>
                                        </div>
                                    </div>
                                </div>
                                @error('video')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Services Selection Card -->
                <div class="bg-white rounded-2xl shadow-xl border border-pink-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center space-x-2">
                            <i class="fas fa-list-check"></i>
                            <span>Chọn dịch vụ</span>
                        </h2>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-6 flex items-center space-x-2">
                            <i class="fas fa-info-circle text-blue-500"></i>
                            <span>Chọn các dịch vụ có sẵn tại spa này</span>
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="servicesGrid">
                            @foreach ($dichvus as $dichvu)
                                <div class="service-card bg-white border-2 border-gray-200 rounded-xl p-4 cursor-pointer transition-all duration-300"
                                    data-service-id="{{ $dichvu->id }}" data-service-name="{{ $dichvu->name }}"
                                    data-service-price="{{ $dichvu->price }}">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-pink-100 p-3 rounded-lg">
                                            <i class="fas fa-spa text-pink-600 text-xl"></i>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-800">{{ $dichvu->name }}</h3>
                                            <p class="text-pink-600 font-bold">{{ number_format($dichvu->price) }} đ</p>
                                            <p class="text-sm text-gray-500">
                                                {{ $dichvu->description ?? 'Dịch vụ chất lượng cao' }}</p>
                                        </div>
                                        <div
                                            class="service-check w-6 h-6 border-2 border-gray-300 rounded-full flex items-center justify-center">
                                            <i class="fas fa-check text-white text-sm opacity-0"></i>
                                        </div>
                                    </div>
                                    <input type="checkbox" name="dichvus[]" value="{{ $dichvu->id }}"
                                        class="hidden service-checkbox" data-name="{{ $dichvu->name }}"
                                        data-price="{{ $dichvu->price }}"
                                        {{ in_array($dichvu->id, old('dichvus', [])) ? 'checked' : '' }}>
                                </div>
                            @endforeach
                        </div>

                        <!-- Selected Services Summary -->
                        <div class="mt-8 bg-white rounded-2xl border-2 border-blue-200 shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                                <h3 class="font-bold text-white flex items-center space-x-3">
                                    <div class="bg-white/20 p-2 rounded-lg">
                                        <i class="fas fa-clipboard-list text-white"></i>
                                    </div>
                                    <span>Dịch vụ đã chọn</span>
                                    <span id="serviceCount"
                                        class="bg-white/20 text-white px-3 py-1 rounded-full text-sm font-semibold border border-white/30">0</span>
                                </h3>
                            </div>
                            <div class="p-6">
                                <div id="selectedList" class="space-y-3">
                                    <div class="text-gray-500 text-center py-12" id="noServiceText">
                                        <div
                                            class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-8 border-2 border-dashed border-blue-200">
                                            <div
                                                class="bg-gradient-to-r from-blue-500 to-indigo-600 p-4 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                                                <i class="fas fa-spa text-white text-2xl"></i>
                                            </div>
                                            <p class="text-gray-600 font-medium">Chưa có dịch vụ nào được chọn</p>
                                            <p class="text-sm text-gray-500 mt-1">Hãy chọn các dịch vụ phía trên</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div
                    class="flex items-center justify-end space-x-4 bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
                    <button type="button" onclick="window.location='{{ route('adminspa.showuspa') }}'"
                        class="px-8 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-300 flex items-center space-x-2">
                        <i class="fas fa-times"></i>
                        <span>Hủy bỏ</span>
                    </button>

                    <button type="button"
                        class="px-8 py-3 bg-yellow-100 hover:bg-yellow-200 text-yellow-700 font-semibold rounded-xl transition-all duration-300 flex items-center space-x-2">
                        <i class="fas fa-save"></i>
                        <span>Lưu nháp</span>
                    </button>
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 flex items-center space-x-2">
                        <i class="fas fa-plus-circle"></i>
                        <span>Tạo Spa</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.service-checkbox');
            const selectedList = document.getElementById('selectedList');

            // Google Maps Integration
            let map, marker, geocoder;
            let selectedLocation = null;
            let isAddressSelected = false;

            function initMap() {
                console.log('Khởi tạo Google Maps...');

                // Default location (Ho Chi Minh City)
                const defaultLocation = {
                    lat: 10.8231,
                    lng: 106.6297
                };

                map = new google.maps.Map(document.getElementById('map'), {
                    zoom: 15,
                    center: defaultLocation,
                    mapTypeControl: true,
                    streetViewControl: true,
                    fullscreenControl: true
                });

                marker = new google.maps.Marker({
                    position: defaultLocation,
                    map: map,
                    draggable: true,
                    title: 'Kéo thả để chọn vị trí spa',
                    animation: google.maps.Animation.DROP
                });

                geocoder = new google.maps.Geocoder();

                // Map click event - Quan trọng nhất
                map.addListener('click', function(event) {
                    console.log('Đã click vào bản đồ:', event.latLng.toString());

                    const clickedLocation = event.latLng;
                    marker.setPosition(clickedLocation);
                    selectedLocation = clickedLocation;

                    // Gọi geocoding ngay lập tức
                    geocodeLatLng(clickedLocation);
                });

                // Marker drag event
                marker.addListener('dragend', function(event) {
                    console.log('Đã kéo marker:', event.latLng.toString());

                    selectedLocation = event.latLng;
                    geocodeLatLng(event.latLng);
                });

                console.log('Google Maps đã khởi tạo xong!');
            }

            function geocodeLatLng(latLng) {
                console.log('Đang lấy địa chỉ cho:', latLng.toString());

                geocoder.geocode({
                    location: latLng,
                    language: 'vi',
                    region: 'VN'
                }, function(results, status) {
                    console.log('Geocoding status:', status);
                    console.log('Geocoding results:', results);

                    if (status === 'OK' && results && results.length > 0) {
                        // Tìm địa chỉ tốt nhất
                        let bestAddress = results[0].formatted_address;

                        // Ưu tiên địa chỉ có "Việt Nam"
                        for (let i = 0; i < results.length; i++) {
                            if (results[i].formatted_address.includes('Việt Nam')) {
                                bestAddress = results[i].formatted_address;
                                break;
                            }
                        }

                        console.log('Địa chỉ tìm được:', bestAddress);

                        // Cập nhật các trường input
                        document.getElementById('addressInput').value = bestAddress;
                        document.getElementById('latitudeInput').value = latLng.lat().toFixed(6);
                        document.getElementById('longitudeInput').value = latLng.lng().toFixed(6);

                        // Đánh dấu đã chọn địa chỉ
                        isAddressSelected = true;

                        // Cập nhật nút chọn
                        const addressBtn = document.getElementById('selectAddressBtn');
                        addressBtn.innerHTML = '<i class="fas fa-check mr-1"></i>Đã chọn';
                        addressBtn.classList.remove('bg-pink-500', 'hover:bg-pink-600');
                        addressBtn.classList.add('bg-green-500', 'hover:bg-green-600');

                        // Hiển thị thông báo nhỏ
                        console.log('Đã cập nhật địa chỉ thành công!');
                    } else {
                        console.error('Không thể lấy địa chỉ:', status);
                        alert('Không thể lấy địa chỉ cho vị trí này. Vui lòng thử lại!');
                    }
                });
            }

            // Xử lý nút "Chọn" địa chỉ
            document.getElementById('selectAddressBtn').addEventListener('click', function() {
                console.log('Đã click nút chọn địa chỉ');

                const mapContainer = document.getElementById('mapContainer');
                mapContainer.classList.remove('hidden');

                // Khởi tạo map nếu chưa có
                if (!map) {
                    console.log('Map chưa tồn tại, đang khởi tạo...');
                    // Đợi một chút để container hiển thị
                    setTimeout(function() {
                        initMap();
                    }, 100);
                } else {
                    console.log('Map đã tồn tại, đang resize...');
                    // Resize map để hiển thị đúng
                    setTimeout(function() {
                        google.maps.event.trigger(map, 'resize');
                        map.setCenter(marker.getPosition());
                    }, 100);
                }
            });

            // Xử lý nút "Xác nhận địa chỉ"
            document.getElementById('confirmAddress').addEventListener('click', function() {
                console.log('Đã click nút xác nhận');
                console.log('isAddressSelected:', isAddressSelected);

                const address = document.getElementById('addressInput').value;
                const lat = document.getElementById('latitudeInput').value;
                const lng = document.getElementById('longitudeInput').value;

                console.log('Thông tin địa chỉ:', {
                    address,
                    lat,
                    lng
                });

                if (isAddressSelected && address && lat && lng) {
                    // Ẩn map
                    document.getElementById('mapContainer').classList.add('hidden');

                    // Hiển thị thông báo thành công
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: `Đã chọn địa chỉ: ${address}`,
                        timer: 3000,
                        showConfirmButton: true,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#10b981'
                    });

                    console.log('Xác nhận địa chỉ thành công!');
                } else {
                    // Hiển thị cảnh báo
                    Swal.fire({
                        icon: 'warning',
                        title: 'Chưa chọn địa chỉ!',
                        html: `
                        <p>Vui lòng thực hiện các bước sau:</p>
                        <ol style="text-align: left; margin: 10px 0;">
                            <li>1. Click vào bản đồ để chọn vị trí</li>
                            <li>2. Hoặc kéo thả marker đến vị trí mong muốn</li>
                            <li>3. Đợi hệ thống lấy địa chỉ</li>
                            <li>4. Sau đó nhấn "Xác nhận địa chỉ"</li>
                        </ol>
                    `,
                        confirmButtonText: 'Đã hiểu',
                        confirmButtonColor: '#ec4899'
                    });

                    console.log('Chưa chọn địa chỉ!');
                }
            });

            // Xử lý nút "Hủy"
            document.getElementById('cancelAddress').addEventListener('click', function() {
                console.log('Đã click nút hủy');

                // Ẩn map
                document.getElementById('mapContainer').classList.add('hidden');

                // Reset trạng thái
                isAddressSelected = false;
                selectedLocation = null;

                // Reset button về trạng thái ban đầu
                const addressBtn = document.getElementById('selectAddressBtn');
                addressBtn.innerHTML = '<i class="fas fa-map-marked-alt mr-1"></i>Chọn';
                addressBtn.classList.remove('bg-green-500', 'hover:bg-green-600');
                addressBtn.classList.add('bg-pink-500', 'hover:bg-pink-600');

                // Xóa dữ liệu địa chỉ
                document.getElementById('addressInput').value = '';
                document.getElementById('latitudeInput').value = '';
                document.getElementById('longitudeInput').value = '';

                console.log('Đã reset địa chỉ');
            });

            // File upload handlers with error persistence
            function setupFileUpload(inputId, previewId) {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);

                // Check if there's stored file data from previous submission
                const storedData = sessionStorage.getItem(inputId + '_preview');
                if (storedData) {
                    preview.innerHTML = storedData;
                }

                preview.addEventListener('click', () => input.click());

                input.addEventListener('change', (e) => {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            let previewHTML = '';
                            if (file.type.startsWith('image/')) {
                                previewHTML = `
                                <div class="relative w-full h-full group">
                                    <img src="${e.target.result}" class="w-full h-full object-cover rounded-xl">
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-xl flex items-center justify-center">
                                        <button type="button" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors" onclick="clearPreview('${inputId}', '${previewId}')">
                                            <i class="fas fa-trash mr-2"></i>Xóa ảnh
                                        </button>
                                    </div>
                                </div>`;
                            } else if (file.type.startsWith('video/')) {
                                previewHTML = `
                                <div class="relative w-full h-full group">
                                    <video src="${e.target.result}" class="w-full h-full object-cover rounded-xl" controls></video>
                                    <div class="absolute top-2 right-2">
                                        <button type="button" class="bg-red-500 text-white p-2 rounded-lg hover:bg-red-600 transition-colors" onclick="clearPreview('${inputId}', '${previewId}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>`;
                            }
                            preview.innerHTML = previewHTML;
                            // Store preview data in session storage
                            sessionStorage.setItem(inputId + '_preview', previewHTML);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Clear preview function
            window.clearPreview = function(inputId, previewId) {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);

                input.value = '';
                sessionStorage.removeItem(inputId + '_preview');

                // Reset to original state
                if (inputId === 'imageInput') {
                    preview.innerHTML = `
                    <div class="text-center">
                        <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-4 rounded-full mb-4 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-cloud-upload-alt text-2xl text-white"></i>
                        </div>
                        <p class="text-gray-700 font-semibold mb-1">Nhấn để chọn hình ảnh</p>
                        <p class="text-sm text-gray-500">PNG, JPG, GIF tối đa 10MB</p>
                    </div>`;
                } else {
                    preview.innerHTML = `
                    <div class="text-center">
                        <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-4 rounded-full mb-4 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-video text-2xl text-white"></i>
                        </div>
                        <p class="text-gray-700 font-semibold mb-1">Nhấn để chọn video</p>
                        <p class="text-sm text-gray-500">MP4, AVI, MOV tối đa 50MB</p>
                    </div>`;
                }
            }

            setupFileUpload('imageInput', 'imagePreview');
            setupFileUpload('videoInput', 'videoPreview');

            // Day validation functions
            const dayOrder = {
                'monday': 1,
                'tuesday': 2,
                'wednesday': 3,
                'thursday': 4,
                'friday': 5,
                'saturday': 6,
                'sunday': 7
            };

            const dayNames = {
                'monday': 'Thứ 2',
                'tuesday': 'Thứ 3',
                'wednesday': 'Thứ 4',
                'thursday': 'Thứ 5',
                'friday': 'Thứ 6',
                'saturday': 'Thứ 7',
                'sunday': 'Chủ nhật'
            };

            function validateDays() {
                const openDay = document.querySelector('select[name="open_day"]').value;
                const closeDay = document.querySelector('select[name="close_day"]').value;

                if (openDay && closeDay) {
                    const openOrder = dayOrder[openDay];
                    const closeOrder = dayOrder[closeDay];

                    if (openOrder > closeOrder) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi chọn ngày!',
                            text: `Không thể chọn ngày mở cửa từ ${dayNames[openDay]} đến ${dayNames[closeDay]}. Vui lòng chọn lại!`,
                            confirmButtonText: 'Đã hiểu',
                            confirmButtonColor: '#ec4899'
                        });

                        // Reset close day
                        document.querySelector('select[name="close_day"]').value = '';
                        return false;
                    }
                }
                return true;
            }

            // Service selection functions
            function formatCurrency(num) {
                return Number(num).toLocaleString('vi-VN');
            }

            function updateSelectedList() {
                selectedList.innerHTML = '';
                let checkedServices = [];
                checkboxes.forEach(cb => {
                    if (cb.checked) {
                        checkedServices.push({
                            id: cb.value,
                            name: cb.dataset.name,
                            price: cb.dataset.price
                        });
                    }
                });

                // Cập nhật số lượng vào badge
                document.getElementById('serviceCount').textContent = checkedServices.length;

                if (checkedServices.length === 0) {
                    selectedList.innerHTML = `
                    <div class="text-gray-500 text-center py-12" id="noServiceText">
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-8 border-2 border-dashed border-blue-200">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-4 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                                <i class="fas fa-spa text-white text-2xl"></i>
                            </div>
                            <p class="text-gray-600 font-medium">Chưa có dịch vụ nào được chọn</p>
                            <p class="text-sm text-gray-500 mt-1">Hãy chọn các dịch vụ phía trên</p>
                        </div>
                    </div>`;
                    return;
                }

                // Tạo container grid cho 4 cột
                const gridContainer = document.createElement('div');
                gridContainer.className = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4';

                checkedServices.forEach((s, index) => {
                    let serviceCard = document.createElement('div');
                    serviceCard.className =
                        'bg-gradient-to-br from-white to-gray-50 border-2 border-gray-200 rounded-xl p-3 shadow-sm hover:shadow-lg transition-all duration-300 transform hover:scale-105 hover:border-pink-300';
                    serviceCard.innerHTML = `
                    <div class="text-center">
                        <div class="flex items-center justify-center mb-2">
                            <div class="bg-gradient-to-r from-pink-500 to-purple-600 p-2 rounded-lg mr-2 w-8 h-8 flex items-center justify-center">
                                <i class="fas fa-spa text-white text-sm"></i>
                            </div>
                            <div class="flex-1 text-left">
                                <h4 class="font-semibold text-gray-800 text-xs mb-0.5 line-clamp-1">${s.name}</h4>
                                <p class="text-pink-600 font-bold text-xs">${formatCurrency(s.price)} đ</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-semibold">#${index + 1}</span>
                            <button type="button" class="bg-red-100 hover:bg-red-200 text-red-600 hover:text-red-700 p-1 rounded-lg transition-colors remove-service-btn" data-id="${s.id}" aria-label="Bỏ chọn ${s.name}">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                    </div>
                `;
                    gridContainer.appendChild(serviceCard);
                });

                selectedList.appendChild(gridContainer);
            }

            // Service card click handlers
            const serviceCards = document.querySelectorAll('.service-card');

            serviceCards.forEach(card => {
                card.addEventListener('click', () => {
                    const checkbox = card.querySelector('.service-checkbox');
                    const checkIcon = card.querySelector('.service-check i');
                    const checkCircle = card.querySelector('.service-check');

                    checkbox.checked = !checkbox.checked;

                    if (checkbox.checked) {
                        card.classList.add('selected');
                        checkCircle.style.backgroundColor = '#ec4899';
                        checkCircle.style.borderColor = '#ec4899';
                        checkIcon.style.opacity = '1';
                    } else {
                        card.classList.remove('selected');
                        checkCircle.style.backgroundColor = 'transparent';
                        checkCircle.style.borderColor = '#d1d5db';
                        checkIcon.style.opacity = '0';
                    }

                    updateSelectedList();
                });
            });

            // Khi tick/untick
            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateSelectedList);
            });

            // Xử lý click nút xóa trong danh sách
            selectedList.addEventListener('click', function(e) {
                const btn = e.target.closest('.remove-service-btn');
                if (!btn) return;
                const id = btn.dataset.id;
                const checkbox = document.querySelector(`.service-checkbox[value="${id}"]`);
                const card = document.querySelector(`[data-service-id="${id}"]`);
                if (checkbox && card) {
                    checkbox.checked = false;
                    card.classList.remove('selected');
                    const checkCircle = card.querySelector('.service-check');
                    const checkIcon = card.querySelector('.service-check i');
                    checkCircle.style.backgroundColor = 'transparent';
                    checkCircle.style.borderColor = '#d1d5db';
                    checkIcon.style.opacity = '0';
                    updateSelectedList();
                }
            });

            // khởi tạo danh sách nếu có old input (ví dụ submit lỗi)
            updateSelectedList();

            // Clear session storage on successful form submission
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                // Only clear if form validation passes
                if (form.checkValidity()) {
                    setTimeout(() => {
                        sessionStorage.removeItem('imageInput_preview');
                        sessionStorage.removeItem('videoInput_preview');
                    }, 100);
                }
            });

            // Add day validation event listeners
            document.querySelector('select[name="open_day"]').addEventListener('change', validateDays);
            document.querySelector('select[name="close_day"]').addEventListener('change', validateDays);

            // Initialize Google Maps when page loads
            if (typeof google !== 'undefined') {
                initMap();
            }
        });
    </script>
@endsection
