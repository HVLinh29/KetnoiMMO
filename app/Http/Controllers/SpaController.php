<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Spa;
use App\Models\DichVuSpa;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
class SpaController extends Controller
{
    // Hiển thị form thêm spa
    public function create()
    {
        // Lấy danh sách dịch vụ có sẵn
          $user = Auth::user();
        $dichvus = DichVuSpa::where('status', 1)->get();
        return view('admin.spa.spa.addspa', compact('dichvus', 'user'));
    }

    // Lưu thông tin spa
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name'       => 'required|string|max:255',
    //         'slug'       => 'required|string|max:255|unique:tbl_spa,slug',
    //         'address'    => [
    //             'required',
    //             'string',
    //             'max:255',
    //             Rule::unique('tbl_spa')->where(function ($query) use ($request) {
    //                 return $query->where('name', $request->name);
    //             }),
    //         ],
    //         'price'      => 'required|string|max:255',
    //         'email'      => 'required|email',
    //         'phone'      => 'required|string|max:20',
    //         'open_time'  => 'required',
    //         'close_time' => 'required',
    //         'open_day'   => 'required',
    //         'close_day'  => 'required',
    //         'image'      => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048|required',
    //         'video'      => 'nullable|file|mimes:mp4,mov,avi,wmv|max:51200|required',
    //         'dichvus'    => 'nullable|array|required',
    //     ], [
    //         'address.unique' => 'Tên và địa chỉ spa này đã tồn tại!',
    //     ]);

    //     // Xử lý upload ảnh
    //     $imagePath = null;
    //     if ($request->hasFile('image')) {
    //         $imagePath = $request->file('image')->store('uploads/anhspa', 'public');
    //     }

    //     // Xử lý upload video
    //     $videoPath = null;
    //     if ($request->hasFile('video')) {
    //         $videoPath = $request->file('video')->store('uploads/videospa', 'public');
    //     }


    //     // Lưu spa
    //     $spa = Spa::create([
    //         'name'        => $request->name,
    //         'slug'        => $request->slug,
    //         'address'     => $request->address,
    //         'description' => $request->description,
    //         'price'       => $request->price,
    //         'image'       => $imagePath, // Lưu đường dẫn file ảnh
    //         'email'       => $request->email,
    //         'phone'       => $request->phone,
    //         'open_time'   => $request->open_time,
    //         'close_time'  => $request->close_time,
    //         'open_day'    => $request->open_day,
    //         'close_day'   => $request->close_day,
    //         'video'       => $videoPath, // Lưu đường dẫn file video
    //     ]);

    //     // Gắn dịch vụ
    //     if ($request->has('dichvus')) {
    //         $spa->dichvus()->sync($request->dichvus);
    //     }

    //     return redirect()->route('adminspa.showuspa')->with('success', 'Thêm spa thành công!');
    // }
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'slug'       => 'required|string|max:255|unique:tbl_spa,slug',
            'address'    => 'string|max:255',
            'price'      => 'required|string|max:255',
            'email'      => 'required|email',
            'phone'      => 'required|string|max:20',
            'open_time'  => 'required',
            'close_time' => 'required',
            'open_day'   => 'required',
            'close_day'  => 'required',
            'image'      => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048|required',
            'video'      => 'nullable|file|mimes:mp4,mov,avi,wmv|max:51200|required',
            'dichvus'    => 'nullable|array|required',
        ]);

        // Check cặp name + address trước (nếu bạn muốn ưu tiên)
        if (Spa::where('name', $request->name)->where('address', $request->address)->exists()) {
            return back()->withErrors([
                'name'    => 'Tên này đã tồn tại với địa chỉ này!',
                'address' => 'Địa chỉ này đã tồn tại với tên này!',
            ])->withInput();
        }

        // Kiểm tra riêng từng trường
        if (Spa::where('name', $request->name)->exists()) {
            return back()->withErrors(['name' => 'Tên này đã tồn tại!'])->withInput();
        }

        if (Spa::where('address', $request->address)->exists()) {
            return back()->withErrors(['address' => 'Địa chỉ này đã tồn tại!'])->withInput();
        }

        // Xử lý upload ảnh/video và lưu như bình thường
        $imagePath = $request->hasFile('image') ? $request->file('image')->store('uploads/anhspa', 'public') : null;
        $videoPath = $request->hasFile('video') ? $request->file('video')->store('uploads/videospa', 'public') : null;

        $spa = Spa::create([
            'name'        => $request->name,
            'slug'        => $request->slug,
            'address'     => $request->address,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $imagePath,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'open_time'   => $request->open_time,
            'close_time'  => $request->close_time,
            'open_day'    => $request->open_day,
            'close_day'   => $request->close_day,
            'video'       => $videoPath,
        ]);

        if ($request->has('dichvus')) {
            $spa->dichvus()->sync($request->dichvus);
        }

        return redirect()->route('adminspa.showuspa')->with('success', 'Thêm spa thành công!');
    }
}
