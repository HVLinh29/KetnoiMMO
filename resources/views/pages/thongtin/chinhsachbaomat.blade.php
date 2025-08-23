
@extends('layout')

@section('main')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-teal-50 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-green-500 to-teal-600 rounded-full mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $thongtin->ten_thong_tin ?? 'Chính sách bảo mật' }}</h1>
            <div class="w-24 h-1 bg-gradient-to-r from-green-500 to-teal-600 mx-auto rounded-full mb-6"></div>
            
            <!-- Giới thiệu tổng quan -->
            <div class="max-w-4xl mx-auto">
                <p class="text-lg text-gray-600 leading-relaxed mb-4">
                    <span class="font-semibold text-green-600">timngay.vn</span> cam kết bảo vệ thông tin cá nhân của người dùng. 
                    Chính sách bảo mật này giải thích cách chúng tôi thu thập, sử dụng và bảo vệ thông tin của bạn.
                </p>
                
                <!-- Các điểm quan trọng -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">🔐</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Mã hóa dữ liệu</h3>
                        <p class="text-sm text-gray-600">Bảo mật tối đa</p>
                    </div>
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">🛡️</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Không chia sẻ</h3>
                        <p class="text-sm text-gray-600">Thông tin riêng tư</p>
                    </div>
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">✅</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Tuân thủ pháp luật</h3>
                        <p class="text-sm text-gray-600">Theo quy định Việt Nam</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Content Body -->
            <div class="p-10">
                @if($thongtin && $thongtin->noi_dung)
                    <div class="prose prose-xl max-w-none">
                        <div class="text-gray-700 leading-relaxed">
                            {!! $thongtin->noi_dung !!}
                        </div>
                    </div>
                @else
                    <!-- Placeholder Content -->
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Chính sách đang được cập nhật</h3>
                        <p class="text-gray-600">Chính sách bảo mật sẽ được bổ sung trong thời gian sớm nhất.</p>
                    </div>
                @endif
            </div>

            <!-- Footer -->
            <div class="px-10 py-6 bg-gray-50 border-t border-gray-200">
                <div class="flex items-center justify-center">
                    <div class="text-sm text-gray-500">
                        @if($thongtin && $thongtin->updated_at)
                            <span>📅 Cập nhật lần cuối: {{ $thongtin->updated_at->format('d/m/Y H:i') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
