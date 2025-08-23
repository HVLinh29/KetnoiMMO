
@extends('layout')

@section('main')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 to-cyan-50 py-12">
    <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
        
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-indigo-500 to-cyan-600 rounded-full mb-6">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Hỏi đáp - FAQ</h1>
            <div class="w-24 h-1 bg-gradient-to-r from-indigo-500 to-cyan-600 mx-auto rounded-full mb-6"></div>
            
            <!-- Giới thiệu tổng quan -->
            <div class="max-w-4xl mx-auto">
                <p class="text-lg text-gray-600 leading-relaxed mb-4">
                    Tìm câu trả lời cho những thắc mắc thường gặp về <span class="font-semibold text-indigo-600">timngay.vn</span>. 
                    Click vào câu hỏi để xem câu trả lời chi tiết.
                </p>
                
                <!-- Thống kê -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">❓</div>
                        <h3 class="font-semibold text-gray-800 mb-1">{{ $thongtin->count() }} câu hỏi</h3>
                        <p class="text-sm text-gray-600">Thường gặp nhất</p>
                    </div>
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">💡</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Giải đáp nhanh</h3>
                        <p class="text-sm text-gray-600">Thông tin hữu ích</p>
                    </div>
                    <div class="bg-white bg-opacity-70 rounded-lg p-4 shadow-sm">
                        <div class="text-2xl mb-2">🔄</div>
                        <h3 class="font-semibold text-gray-800 mb-1">Cập nhật liên tục</h3>
                        <p class="text-sm text-gray-600">Nội dung mới nhất</p>
                    </div>
                </div>
            </div>
        </div>

        @if($thongtin->count() > 0)
            <!-- FAQ Content - Single Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header -->
                <div class="px-4 sm:px-6 py-4 bg-gradient-to-r from-indigo-500 to-cyan-600">
                    <h2 class="text-xl sm:text-2xl font-semibold text-white">📋 Danh sách câu hỏi thường gặp</h2>
                </div>

                <!-- FAQ List -->
                <div class="p-4 sm:p-6">
                    <div class="space-y-4">
                        @php $questionNumber = 1; @endphp
                        @foreach($thongtin as $index => $item)
                            @if($item->cau_hoi && $item->cau_tra_loi)
                                <div class="faq-item border-b border-gray-100 pb-4 last:border-b-0">
                                    <!-- Câu hỏi - Click để toggle -->
                                    <button class="faq-question w-full text-left hover:bg-gray-50 rounded-lg p-3 sm:p-4 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" 
                                            onclick="toggleFaq({{ $index }})">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-start space-x-3">
                                                <div class="flex-shrink-0 w-7 h-7 sm:w-8 sm:h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                                    <span class="text-indigo-600 font-bold text-xs sm:text-sm">{{ $questionNumber }}</span>
                                                </div>
                                                <h3 class="text-sm sm:text-base font-medium text-gray-900 pr-2 sm:pr-4">{{ $item->cau_hoi }}</h3>
                                            </div>
                                            <div class="flex-shrink-0">
                                                <svg class="faq-icon-{{ $index }} w-6 h-6 text-gray-400 transform transition-transform duration-300" 
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </button>

                                    <!-- Câu trả lời - Ẩn/hiện -->
                                    <div class="faq-answer-{{ $index }} hidden mt-3">
                                        <div class="bg-blue-50 border-l-4 border-blue-400 rounded-r-lg p-4 sm:p-5">
                                            <div class="flex items-start space-x-3">
                                                <div class="flex-shrink-0 w-7 h-7 sm:w-8 sm:h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <span class="text-blue-600 font-bold text-xs sm:text-sm">💡</span>
                                                </div>
                                                <div class="text-sm text-gray-700 leading-relaxed">
                                                    {!! nl2br(e($item->cau_tra_loi)) !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @php $questionNumber++; @endphp
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-4 sm:px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <div class="text-sm text-gray-500 text-center">
                        📅 Tổng cộng {{ $questionNumber - 1 }} câu hỏi được cập nhật thường xuyên
                    </div>
                </div>
            </div>
        @else
            <!-- No Data -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Chưa có câu hỏi nào</h3>
                    <p class="text-gray-600">Nội dung FAQ sẽ được bổ sung trong thời gian sớm nhất.</p>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- JavaScript cho Accordion -->
<script>
    function toggleFaq(index) {
        const answer = document.querySelector(`.faq-answer-${index}`);
        const icon = document.querySelector(`.faq-icon-${index}`);
        
        if (answer.classList.contains('hidden')) {
            // Hiện câu trả lời
            answer.classList.remove('hidden');
            answer.style.maxHeight = answer.scrollHeight + 'px';
            icon.style.transform = 'rotate(180deg)';
            
            // Thêm animation
            setTimeout(() => {
                answer.style.opacity = '1';
            }, 10);
        } else {
            // Ẩn câu trả lời
            answer.style.maxHeight = '0px';
            answer.style.opacity = '0';
            icon.style.transform = 'rotate(0deg)';
            
            setTimeout(() => {
                answer.classList.add('hidden');
            }, 300);
        }
    }

    // Khởi tạo styles cho animation
    document.addEventListener('DOMContentLoaded', function() {
        const answers = document.querySelectorAll('[class*="faq-answer-"]');
        answers.forEach(answer => {
            answer.style.transition = 'all 0.3s ease-in-out';
            answer.style.overflow = 'hidden';
            answer.style.opacity = '0';
            answer.style.maxHeight = '0px';
        });
    });
</script>
@endsection
