<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // Hiển thị form đăng ký (view bạn gửi)
    public function showRegistrationForm()
    {
        return view('admin.loginsign.sign'); // Đặt tên file view bạn lưu ở resources/views/auth/register.blade.php
    }

    // Xử lý đăng ký
    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'partner-type' => [
                'required',
                Rule::in(['spa', 'dental', 'affiliate', 'spavanhakhoa']),
            ],
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'accepted',
        ], [
            'fullname.required' => 'Bạn chưa nhập họ và tên',
            'fullname.max' => 'Họ và tên không được dài quá 255 ký tự',
            'email.required' => 'Bạn chưa nhập email',
            'email.email' => 'Email không đúng định dạng',
            'email.unique' => 'Email đã được sử dụng',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự',
            'partner-type.required' => 'Bạn chưa chọn loại đối tác',
            'partner-type.in' => 'Loại đối tác không hợp lệ',
            'password.required' => 'Bạn chưa nhập mật khẩu',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp',
            'terms.accepted' => 'Bạn phải đồng ý với điều khoản sử dụng',
        ]);

        $role = Role::where('name', $request->input('partner-type'))->first();

        if (!$role) {
            return back()->withErrors(['partner-type' => 'Loại đối tác không hợp lệ'])->withInput();
        }

        $status = $role->name === 'admin' ? 'đã duyệt' : 'chờ duyệt';

        $user = User::create([
            'fullname' => $request->input('fullname'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'role_id' => $role->id,
            'status' => $status,
        ]);

        // Trả về lại trang đăng ký kèm session thông báo thành công
        return back()->with('success', 'Bạn đã đăng ký thành công. Chúng tôi sẽ kiểm tra thông tin và xét duyệt tài khoản. Nếu duyệt thành công, bạn sẽ nhận được email thông báo. Cảm ơn bạn!');
    }
    public function showLoginForm()
    {
        return view('admin.loginsign.login'); // view login bạn đã làm
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:8',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Kiểm tra trạng thái tài khoản
            if ($user->status === 'chờ duyệt') {
                Auth::logout();
                return back()->with('error', 'Tài khoản của bạn đang chờ duyệt.');
            }

            if ($user->status === 'khóa') {
                Auth::logout();
                return back()->with('error', 'Tài khoản của bạn đã bị khóa.');
            }

            // Nếu là đã duyệt -> kiểm tra role
            if ($user->status === 'đã duyệt') {
                switch ($user->role_id) {
                    case 1: // admin tổng
                        return redirect()->route('admin.main')->with('success', 'Đăng nhập thành công!');
                    case 2: // spa
                        return redirect()->route('adminspa.main')->with('success', 'Đăng nhập thành công!');
                    case 4: // affiliate
                        return redirect()->route('admin.allaff')->with('success', 'Đăng nhập thành công!');
                    default:
                        Auth::logout();
                        return back()->with('error', 'Bạn không có quyền truy cập.');
                }
            }

            // Nếu status không hợp lệ
            Auth::logout();
            return back()->with('error', 'Trạng thái tài khoản không hợp lệ.');
        }

        return back()->with('error', 'Email hoặc mật khẩu không đúng.');
    }
    public function index()
    {
        $user = Auth::user();

        return view('admin.main_admin', compact('user'));
    }
   // Hàm impersonate: giả lập đăng nhập user khác
    public function impersonate($id)
    {
        $currentUser = Auth::user();

        // Chỉ cho admin tổng (role_id = 1) được giả lập
        if ($currentUser->role_id !== 1) {
            abort(403, 'Bạn không có quyền.');
        }

        $user = User::findOrFail($id);

        // Lưu ID admin tổng để có thể quay lại
        session(['impersonate' => $currentUser->id]);

        // Đăng nhập vào tài khoản giả lập
        Auth::login($user);

        return $this->redirectByRole($user)
            ->with('success', 'Bạn đang đăng nhập với tư cách ' . $user->fullname);
    }

    // Hàm stop impersonate: quay lại admin tổng
    public function stopImpersonate()
    {
        if (session()->has('impersonate')) {
            $adminId = session('impersonate');
            $admin = User::findOrFail($adminId);

            // Đăng nhập lại vào admin tổng
            Auth::login($admin);

            // Xóa session impersonate
            session()->forget('impersonate');

            return redirect()->route('admin.main')
                ->with('success', 'Đã quay lại tài khoản Admin tổng');
        }

        return redirect()->route('login.form')
            ->with('error', 'Không có phiên impersonate nào');
    }

    // Helper chung: redirect theo role
    private function redirectByRole($user)
    {
        switch ($user->role_id) {
            case 1:
                return redirect()->route('admin.main');
            case 2:
                return redirect()->route('adminspa.main');
            case 4:
                return redirect()->route('admin.allaff');
            default:
                Auth::logout();
                return back()->with('error', 'Bạn không có quyền truy cập.');
        }
    }
}
