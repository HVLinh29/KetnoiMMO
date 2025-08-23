<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Thongtin;
use Illuminate\Support\Facades\Auth;

class ThongtinController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // Lấy danh sách thông tin với phân trang
        $thongtin = Thongtin::orderBy('id', 'desc')->paginate(20);

        // Trả dữ liệu sang view
        return view('admin.admintong.thongtin.allthongtin', compact('thongtin', 'user'));
    }
    public function create()
    {
        $user = Auth::user();
        return view('admin.admintong.thongtin.addthongtin', compact('user'));
    }

    /**
     * Lưu thông tin mới vào database
     */
    public function store(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'ten_thong_tin' => 'required|string|max:255',
            'noi_dung' => 'required|string',
            'luu_y' => 'nullable|string',
            'cau_hoi' => 'nullable|string|max:500',
            'cau_tra_loi' => 'nullable|string',
        ], [
            'ten_thong_tin.required' => 'Tên thông tin là bắt buộc',
            'ten_thong_tin.max' => 'Tên thông tin không được vượt quá 255 ký tự',
            'noi_dung.required' => 'Nội dung là bắt buộc',
            'cau_hoi.max' => 'Câu hỏi không được vượt quá 500 ký tự',
        ]);

        try {
            // Tạo thông tin mới
            Thongtin::create([
                'ten_thong_tin' => $request->ten_thong_tin,
                'noi_dung' => $request->noi_dung,
                'luu_y' => $request->luu_y,
                'cau_hoi' => $request->cau_hoi,
                'cau_tra_loi' => $request->cau_tra_loi,
            ]);

            return redirect()->route('admin.thongtin')
                ->with('success', '✅ Thêm thông tin thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
    public function edit($id)
    {
        try {
            $user = Auth::user();
            $thongtin = Thongtin::findOrFail($id);
            return view('admin.admintong.thongtin.editthongtin', compact('thongtin', 'user'));
        } catch (\Exception $e) {
            return redirect()->route('admin.thongtin')
                ->with('error', '❌ Không tìm thấy thông tin!');
        }
    }

    /**
     * Cập nhật thông tin
     */
    public function update(Request $request, $id)
    {
        // Validate dữ liệu
        $request->validate([
            'ten_thong_tin' => 'required|string|max:255',
            'noi_dung' => 'required|string',
            'luu_y' => 'nullable|string',
            'cau_hoi' => 'nullable|string|max:500',
            'cau_tra_loi' => 'nullable|string',
        ], [
            'ten_thong_tin.required' => 'Tên thông tin là bắt buộc',
            'ten_thong_tin.max' => 'Tên thông tin không được vượt quá 255 ký tự',
            'noi_dung.required' => 'Nội dung là bắt buộc',
            'cau_hoi.max' => 'Câu hỏi không được vượt quá 500 ký tự',
        ]);

        try {
            $thongtin = Thongtin::findOrFail($id);

            // Cập nhật thông tin
            $thongtin->update([
                'ten_thong_tin' => $request->ten_thong_tin,
                'noi_dung' => $request->noi_dung,
                'luu_y' => $request->luu_y,
                'cau_hoi' => $request->cau_hoi,
                'cau_tra_loi' => $request->cau_tra_loi,
            ]);

            return redirect()->route('admin.thongtin')
                ->with('success', '✅ Cập nhật thông tin thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', '❌ Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Xóa thông tin
     */
    public function destroy($id)
    {
        try {
            $thongtin = Thongtin::findOrFail($id);
            $tenThongTin = $thongtin->ten_thong_tin;

            $thongtin->delete();

            return redirect()->route('admin.thongtin')
                ->with('success', "✅ Đã xóa thông tin '{$tenThongTin}' thành công!");
        } catch (\Exception $e) {
            return redirect()->route('admin.thongtin')
                ->with('error', '❌ Có lỗi xảy ra khi xóa: ' . $e->getMessage());
        }
    }

    public function about()
    {
        // Lấy bản ghi có id = 22
        $thongtin = Thongtin::find(22);

        // Trả về view và truyền dữ liệu
        return view('pages.thongtin.vechungtoi', compact('thongtin'));
    }
    public function dieukhoansudung()
    {
        // Lấy bản ghi có id = 22
        $thongtin = Thongtin::find(23);

        // Trả về view và truyền dữ liệu
        return view('pages.thongtin.dieukhoansudung', compact('thongtin'));
    }
    public function chinhSachBaoMat()
    {
        // Lấy bản ghi có id = 22
        $thongtin = Thongtin::find(24);

        // Trả về view và truyền dữ liệu
        return view('pages.thongtin.chinhsachbaomat', compact('thongtin'));
    }
    public function chinhSachDoiTac(Request $request)
{
    // Lấy bản ghi có id = 25
    $thongtin = Thongtin::find(25);

    // Nếu là AJAX request, trả về JSON
    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'thongtin' => $thongtin
        ]);
    }

    // Nếu không phải AJAX, trả về view bình thường
    return view('pages.thongtin.chinhsachdoitac', compact('thongtin'));
}
    public function hoiDapFaq()
    {
        // Lấy nhiều bản ghi theo id
        $thongtin = Thongtin::whereIn('id', [26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40])->get();

        // Trả về view và truyền dữ liệu
        return view('pages.thongtin.hoidapfaq', compact('thongtin'));
    }
}
