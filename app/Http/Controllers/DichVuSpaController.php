<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DichVuSpa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class DichVuSpaController extends Controller
{
    public function indexspa(){
        $user = Auth::user();
          return view('admin.main_spa', compact('user'));
    }
    public function index()
    {
        $perPage = 1;
        $dichvus = DichVuSpa::orderBy('id', 'desc')->paginate($perPage);
        // Lấy toàn bộ dịch vụ để tính thống kê chính xác
        $allDichvus = DichVuSpa::all();
        $user = Auth::user();

        // Nếu chưa đăng nhập thì redirect hoặc abort
        if (!$user) {
            return redirect()->route('login');
        }

        $total = $allDichvus->count();
        $active = $allDichvus->where('status', 1)->count();
        $paused = $allDichvus->where('status', 0)->count();
        $avgPrice = $allDichvus->avg('price');

        return view('admin.spa.dichvu.alldichvu', compact('dichvus', 'total', 'active', 'paused', 'avgPrice', 'user'));
    }

    // Hiển thị form tạo dịch vụ mới
    public function create()
    {
        $user = Auth::user();
        return view('admin.spa.dichvu.adddichvu', compact('user'));
    }

    // Xử lý lưu dịch vụ mới
    public function store(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:15',
            'status' => 'required|in:active,paused',
            'short_description' => 'required|string',
            'price_description' => 'nullable|string',
        ]);

        // Map status từ text sang số
        $status = $request->status === 'active' ? 1 : 0;

        // Tạo dịch vụ mới
        DichVuSpa::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration' => $request->duration,
            'status' => $status,
            'short_description' => $request->short_description,
            'price_description' => $request->price_description,
        ]);

        return redirect('/spa/alldichvu')->with('success', 'Tạo dịch vụ thành công!');
    }
    public function destroy($id)
    {
        $dichvu = DichVuSpa::findOrFail($id);
        $dichvu->delete();

        return redirect()->route('dichvu.index')->with('success', "Đã xóa dịch vụ '{$dichvu->name}' thành công!");
    }
    public function unactive_dichvu($id)
    {
        $dv = DichVuSpa::find($id);
        if ($dv) {
            $dv->status = 0; // Tạm dừng
            $dv->save();
            return redirect()->route('dichvu.index')->with('success', 'Đã tạm dừng dịch vụ thành công');
        }
        return redirect()->route('dichvu.index')->with('error', 'Không tìm thấy dịch vụ');
    }

    public function active_dichvu($id)
    {
        $dv = DichVuSpa::find($id);
        if ($dv) {
            $dv->status = 1; // Đang hoạt động
            $dv->save();
            return redirect()->route('dichvu.index')->with('success', 'Đã kích hoạt dịch vụ thành công');
        }
        return redirect()->route('dichvu.index')->with('error', 'Không tìm thấy dịch vụ');
    }
    public function update(Request $request, $id)
    {
        // Validate dữ liệu tương tự store
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:15',
            'status' => 'required|in:active,paused',
            'short_description' => 'required|string',
            'price_description' => 'nullable|string',
        ]);

        // Tìm dịch vụ cần cập nhật
        $dichvu = DichVuSpa::findOrFail($id);

        // Map trạng thái từ text sang số
        $status = $request->status === 'active' ? 1 : 0;

        // Cập nhật dịch vụ
        $dichvu->update([
            'name' => $request->name,
            'price' => $request->price,
            'duration' => $request->duration,
            'status' => $status,
            'short_description' => $request->short_description,
            'price_description' => $request->price_description,
        ]);

        return redirect('/spa/alldichvu')->with('success', 'Cập nhật dịch vụ thành công!');
    }
    public function edit($id)
    {
          $user = Auth::user();
        $dichvu = DichVuSpa::findOrFail($id);
        return view('admin.spa.dichvu.editdichvu', compact('dichvu', 'user'));
    }
    public function filter(Request $request)
    {
        $perPage = 1; // hoặc lấy từ config
        $query = DichVuSpa::query();

        // Lọc trạng thái nếu có
        if ($request->status === 'active') {
            $query->where('status', 1);
        } elseif ($request->status === 'paused') {
            $query->where('status', 0);
        }

        // Lọc search nếu có
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Phân trang
        $dichvus = $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString();

        // Nếu là ajax request trả partial (tbody + phân trang)
        if ($request->ajax()) {
            return view('admin.spa.locspa', compact('dichvus'))->render();
        }

        // Nếu là request thường trả view chính
        return view('admin.spa.alldichvu', compact('dichvus'));
    }
    public function show()
    {
        // Lấy user hiện tại
        $user = Auth::user();

        // Nếu chưa đăng nhập thì redirect hoặc abort
        if (!$user) {
            return redirect()->route('login');
        }

        // Truyền dữ liệu user ra view
        return view('admin.spa.taikhoan.taikhoan', compact('user'));
    }
    public function showuser()
    {
        // Lấy user hiện tại
        $user = Auth::user();

        // Nếu chưa đăng nhập thì redirect hoặc abort
        if (!$user) {
            return redirect()->route('login');
        }

        // Truyền dữ liệu user ra view
        return view('admin_spa', compact('user'));
    }
    public function showspa()
    {
        // Lấy user hiện tại
        $user = Auth::user();

        // Nếu chưa đăng nhập thì redirect hoặc abort
        if (!$user) {
            return redirect()->route('login');
        }

        // Truyền dữ liệu user ra view
        return view('admin.spa.spa.allspa', compact('user'));
    }
    public function addspa()
    {
        // Lấy user hiện tại
        $user = Auth::user();

        // Nếu chưa đăng nhập thì redirect hoặc abort
        if (!$user) {
            return redirect()->route('login');
        }

        // Truyền dữ liệu user ra view
        return view('admin.spa.spa.addspa', compact('user'));
    }
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|string|min:8',
            'new_password_confirmation' => 'required|string|min:8',
        ]);

        // Kiểm tra cơ bản
        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        // Kiểm tra mật khẩu mới và xác nhận có trùng không
        if ($request->new_password !== $request->new_password_confirmation) {
            $errorMessage = ['new_password_confirmation' => ['Mật khẩu mới và xác nhận không khớp']];
            if ($request->expectsJson()) {
                return response()->json(['errors' => $errorMessage], 422);
            }
            return back()->withErrors($errorMessage)->withInput();
        }

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => ['current_password' => ['Mật khẩu hiện tại không đúng']]], 422);
            }
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Đổi mật khẩu thành công!']);
        }

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }
    public function editProfile()
    {
        $user = Auth::user(); // Lấy user hiện tại
        return view('admin.spa.taikhoan.editprofile', compact('user'));
    }
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'fullname' => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->fullname = $request->fullname;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->hasFile('avatar')) {
            // Xóa avatar cũ nếu có
            if ($user->avatar && Storage::disk('public')->exists('avatars/' . $user->avatar)) {
                Storage::disk('public')->delete('avatars/' . $user->avatar);
            }

            // Lưu file mới vào storage/app/public/avatars
            $avatarName = time() . '_' . $request->file('avatar')->getClientOriginalName();
            $request->file('avatar')->storeAs('avatars', $avatarName, 'public');

            // Lưu tên file vào DB
            $user->avatar = $avatarName;
        }

        $user->save();

        return redirect()->route('spa.taikhoan.taikhoan')->with('success', 'Cập nhật thông tin thành công!');
    }
}
