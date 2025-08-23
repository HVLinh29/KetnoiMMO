<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoaiAff;
use Illuminate\Support\Facades\Auth;

class LoaiAffcontroller extends Controller
{
    public function loaiaff()
    {
        // Lấy toàn bộ loại sản phẩm
        $loaiaffs = LoaiAff::orderBy('created_at', 'desc')->get();
        // Đếm và cập nhật số sản phẩm cho từng loại
        foreach ($loaiaffs as $loaiaff) {
            $count = \App\Models\ProductAff::where('product_type_id', $loaiaff->id)->count();
            if ($loaiaff->so_san_pham != $count) {
                $loaiaff->so_san_pham = $count;
                $loaiaff->save();
            }
        }
        $user = Auth::user();
        // Thống kê
        $total = $loaiaffs->count();
        $active = $loaiaffs->where('status', 1)->count();
        $inactive = $loaiaffs->where('status', 0)->count();

        // Trả dữ liệu sang view
        return view('admin.admintong.loaiaff.allloaiaff', compact(
            'loaiaffs',
            'total',
            'active',
            'inactive',
            'user'
        ));
    }

    public function create()
    {
           $user = Auth::user();
        // Trả về view tạo loại sản phẩm aff
        return view('admin.admintong.loaiaff.addloaiaff', compact('user'));
    }
    public function store(Request $request)
    {
        // Validate dữ liệu
        $validated = $request->validate([
            'name'        => 'required|string|min:2|max:255',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:0,1',
        ], [
            'name.required' => 'Vui lòng nhập tên loại sản phẩm.',
            'name.min'      => 'Tên loại sản phẩm phải có ít nhất 2 ký tự.',
            'name.max'      => 'Tên loại sản phẩm không được vượt quá 255 ký tự.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in'       => 'Trạng thái không hợp lệ.',
        ]);

        // Tạo mới LoaiAff
        LoaiAff::create($validated);

        // Chuyển hướng với thông báo thành công
        return redirect()
            ->route('admin.loaiaff')
            ->with('success', 'Thêm loại sản phẩm thành công!');
    }
    public function destroy($id)
    {
        $service = LoaiAff::findOrFail($id);
        $service->delete();

        return redirect()->back()->with('success', 'Xóa loại sản phẩm thành công!');
    }
    public function edit($id)
    {
           $user = Auth::user();
        $category = LoaiAff::findOrFail($id);
        return view('admin.admintong.loaiaff.editloaiaff', compact('category', 'user'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'        => 'required|string|min:2|max:255',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:0,1',
        ], [
            'name.required' => 'Vui lòng nhập tên loại sản phẩm.',
            'name.min'      => 'Tên loại sản phẩm phải có ít nhất 2 ký tự.',
            'name.max'      => 'Tên loại sản phẩm không được vượt quá 255 ký tự.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in'       => 'Trạng thái không hợp lệ.',
        ]);

        $category = LoaiAff::findOrFail($id);
        $category->update($validated);

        return redirect()
            ->route('admin.loaiaff')
            ->with('success', 'Cập nhật loại sản phẩm thành công!');
    }
}
