
@extends('layout')

@section('main')
<div class="min-h-screen bg-gradient-to-br from-red-50 to-orange-50 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-red-500 to-orange-600 rounded-full mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $thongtin->ten_thong_tin ?? 'Điều khoản sử dụng' }}</h1>
            <div class="w-24 h-1 bg-gradient-to-r from-red-500 to-orange-600 mx-auto rounded-full mb-6"></div>
            
            <!-- Giới thiệu tổng quan -->
            <div class="max-w-4xl mx-auto">
                <p class="text-lg text-gray-600 leading-relaxed mb-4">
                    Điều khoản sử dụng của <span class="font-semibold text-red-600">timngay.vn</span> quy định các quyền và nghĩa vụ 
                    của người dùng khi sử dụng dịch vụ. Vui lòng đọc kỹ trước khi sử dụng website.
                </p>
                
                <!-- Các điểm quan trọng -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">📋</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Quyền sử dụng</h3>
                        <p class="text-sm text-gray-600">Miễn phí và hợp pháp</p>
                    </div>
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">🔒</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Bảo mật</h3>
                        <p class="text-sm text-gray-600">Thông tin được bảo vệ</p>
                    </div>
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">⚖️</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Trách nhiệm</h3>
                        <p class="text-sm text-gray-600">Tuân thủ quy định</p>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Điều khoản đang được cập nhật</h3>
                        <p class="text-gray-600">Điều khoản sử dụng sẽ được bổ sung trong thời gian sớm nhất.</p>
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
