@extends('admin_layout')

@section('main_content')
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Danh sách sản phẩm</h1>
        
        <table class="min-w-full border border-gray-200 bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border-b">#</th>
                    <th class="px-4 py-2 border-b">Tên sản phẩm</th>
                    <th class="px-4 py-2 border-b">Giá</th>
                    <th class="px-4 py-2 border-b">Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-4 py-2 border-b">1</td>
                    <td class="px-4 py-2 border-b">Sản phẩm A</td>
                    <td class="px-4 py-2 border-b">100.000₫</td>
                    <td class="px-4 py-2 border-b text-green-500">Còn hàng</td>
                </tr>
                <tr>
                    <td class="px-4 py-2 border-b">2</td>
                    <td class="px-4 py-2 border-b">Sản phẩm B</td>
                    <td class="px-4 py-2 border-b">250.000₫</td>
                    <td class="px-4 py-2 border-b text-red-500">Hết hàng</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
