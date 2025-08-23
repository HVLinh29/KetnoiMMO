
@extends('layout')

@section('main')
<div class="min-h-screen bg-gradient-to-br from-purple-50 to-pink-50 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $thongtin->ten_thong_tin ?? 'Chính sách đối tác' }}</h1>
            <div class="w-24 h-1 bg-gradient-to-r from-purple-500 to-pink-600 mx-auto rounded-full mb-6"></div>
            
            <!-- Giới thiệu tổng quan -->
            <div class="max-w-4xl mx-auto">
                <p class="text-lg text-gray-600 leading-relaxed mb-4">
                    <span class="font-semibold text-purple-600">TimNgay.vn</span> luôn chào đón các đối tác chiến lược. 
                    Chính sách đối tác của chúng tôi được thiết kế để tạo ra giá trị bền vững cho tất cả các bên tham gia.
                </p>
                
                <!-- Các điểm quan trọng -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">🤝</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Hợp tác chiến lược</h3>
                        <p class="text-sm text-gray-600">Quan hệ dài hạn</p>
                    </div>
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">💰</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Chia sẻ lợi ích</h3>
                        <p class="text-sm text-gray-600">Cùng phát triển</p>
                    </div>
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">🎯</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Hỗ trợ toàn diện</h3>
                        <p class="text-sm text-gray-600">Đồng hành cùng bạn</p>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Chính sách đang được cập nhật</h3>
                        <p class="text-gray-600">Chính sách đối tác sẽ được bổ sung trong thời gian sớm nhất.</p>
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
