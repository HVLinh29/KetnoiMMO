<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\UpdateStatusMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
class UserSpaController extends Controller
{
    // Hiển thị danh sách tài khoản Spa
    public function index()
    {
        $users = User::where('role_id', 2)
            ->orderBy('id', 'desc')
            ->paginate(15);
$user = Auth::user();
        // Tổng số tài khoản spa
        $total = User::where('role_id', 2)->count();

        // Đã duyệt
        $approved = User::where('role_id', 2)
            ->where('status', 'đã duyệt')
            ->count();

        // Chờ duyệt
        $pending = User::where('role_id', 2)
            ->where('status', 'chờ duyệt')
            ->count();

        // Đã khóa
        $blocked = User::where('role_id', 2)
            ->where('status', 'khóa')
            ->count();


        return view('admin.admintong.taikhoanspa', compact(
            'users',
            'total',
            'approved',
            'pending',
            'blocked',
            'user'
        ));
    }


    // Cập nhật trạng thái tài khoản
    public function updateStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $oldStatus = $user->status;
        $user->status = $request->status;
        $user->save();

        // Gửi email thông báo
        Mail::to($user->email)->send(new UpdateStatusMail($user, $request->status));

        return back()->with('success', 'Cập nhật trạng thái thành công và đã gửi email cho người dùng.');
    }

    // Xóa tài khoản
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'Xóa tài khoản thành công!');
    }
    // app/Http/Controllers/UserSpaController.php
    public function search(Request $request)
    {
        $query = User::where('role_id', 2);

        if ($request->keyword) {
            $query->where(function ($q) use ($request) {
                $q->where('fullname', 'like', '%' . $request->keyword . '%')
                    ->orWhere('email', 'like', '%' . $request->keyword . '%');
            });
        }

        if ($request->status !== null && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('id', 'desc')->get();

        return view('admin.admintong.spaloc', compact('users'));
    }
}
