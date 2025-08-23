
@extends('layout')

@section('main')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $thongtin->ten_thong_tin ?? 'Về chúng tôi' }}</h1>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-600 mx-auto rounded-full mb-6"></div>
            
            <!-- Giới thiệu tổng quan -->
            <div class="max-w-4xl mx-auto">
                <p class="text-lg text-gray-600 leading-relaxed mb-4">
                    <span class="font-semibold text-blue-600">timngay.vn</span> - Nền tảng kết nối spa, nha khoa và tìm kiếm sản phẩm làm Affiliate uy tín, dễ dàng.
                </p>
                
               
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Nội dung đang được cập nhật</h3>
                        <p class="text-gray-600">Thông tin về chúng tôi sẽ được bổ sung trong thời gian sớm nhất.</p>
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
