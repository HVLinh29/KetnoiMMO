<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CategoryPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class CategoryPostController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // Lấy danh sách danh mục bài viết với phân trang
        $categories = CategoryPost::orderBy('id', 'desc')->paginate(10);

        // Trả dữ liệu sang view
        return view('admin.admintong.danhmucbaiviet.alldanhmuc', compact('categories', 'user'));
    }
    public function create()
    {
        $user = Auth::user();
        return view('admin.admintong.danhmucbaiviet.adddanhmuc', compact('user'));
    }
     public function search(Request $request)
    {
        $keyword = $request->input('keyword');
        $query = CategoryPost::orderBy('id', 'desc');
        if (!empty($keyword)) {
            $query->where('name', 'LIKE', "%$keyword%");
        }
        // Dùng phân trang giống trang chính
        $categories = $query->paginate(10); // hoặc số bản ghi bạn muốn

        // Render lại view locseo với biến $seos là paginator
        $html = view('admin.admintong.danhmucbaiviet.locdanhmuc', compact('categories'))->render();

        // Render lại phần phân trang (nếu muốn AJAX luôn cả phân trang)
        $pagination = $categories->links()->render();

        return response()->json([
            'html' => $html,
            'pagination' => $pagination,
        ]);
    }

    public function store(Request $request)
    {
        try {
            // Validation rules
            $rules = [
                'name' => 'required|string|max:255|unique:tbl_category_post,name',
                'slug' => 'required|string|max:255|unique:tbl_category_post,slug|regex:/^[a-z0-9-]+$/',
                'description' => 'nullable|string|max:1000',
            ];

            // Custom error messages
            $messages = [
                'name.required' => 'Tên danh mục không được để trống',
                'name.string' => 'Tên danh mục phải là chuỗi ký tự',
                'name.max' => 'Tên danh mục không được vượt quá 255 ký tự',
                'name.unique' => 'Tên danh mục đã tồn tại trong hệ thống',

                'slug.required' => 'Slug không được để trống',
                'slug.string' => 'Slug phải là chuỗi ký tự',
                'slug.max' => 'Slug không được vượt quá 255 ký tự',
                'slug.unique' => 'Slug đã tồn tại trong hệ thống',
                'slug.regex' => 'Slug chỉ được chứa chữ cái thường, số và dấu gạch ngang',

                'description.string' => 'Mô tả phải là chuỗi ký tự',
                'description.max' => 'Mô tả không được vượt quá 1000 ký tự',
            ];

            // Validate request
            $validated = $request->validate($rules, $messages);

            // Prepare data
            $data = [
                'name' => trim($validated['name']),
                'slug' => trim($validated['slug']),
                'description' => isset($validated['description']) && !empty(trim($validated['description']))
                    ? trim($validated['description'])
                    : null,
                'post_count' => 0
            ];

            // Create category
            $category = CategoryPost::create($data);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thêm danh mục "' . $category->name . '" thành công!',
                    'data' => $category,
                    'redirect' => route('admin.category-post')
                ], 201);
            }

            return redirect()->route('admin.category-post')
                ->with('success', 'Thêm danh mục "' . $category->name . '" thành công!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dữ liệu không hợp lệ',
                    'errors' => $e->errors()
                ], 422);
            }

            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('CategoryPost Store Error: ' . $e->getMessage());

            $errorMessage = 'Có lỗi xảy ra khi thêm danh mục. Vui lòng thử lại sau.';

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }

            return back()->with('error', $errorMessage)->withInput();
        }
    }
    public function edit($id)
    {
        try {
            // Tìm user hiện tại
            $user = Auth::user();
            $category = CategoryPost::findOrFail($id);

            // Trả về view edit với dữ liệu category
            return view('admin.admintong.danhmucbaiviet.editdanhmuc', compact('category', 'user'));
        } catch (\Exception $e) {
            // Nếu không tìm thấy, redirect về list với thông báo lỗi
            return redirect()->route('admin.category-post')
                ->with('error', 'Không tìm thấy danh mục.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $category = CategoryPost::findOrFail($id);

            // Validation rules
            $rules = [
                'name' => 'required|string|max:255|unique:tbl_category_post,name,' . $id,
                'slug' => 'required|string|max:255|unique:tbl_category_post,slug,' . $id . '|regex:/^[a-z0-9-]+$/',
                'description' => 'nullable|string|max:1000',
            ];

            // Custom error messages
            $messages = [
                'name.required' => 'Tên danh mục không được để trống',
                'name.string' => 'Tên danh mục phải là chuỗi ký tự',
                'name.max' => 'Tên danh mục không được vượt quá 255 ký tự',
                'name.unique' => 'Tên danh mục đã tồn tại trong hệ thống',

                'slug.required' => 'Slug không được để trống',
                'slug.string' => 'Slug phải là chuỗi ký tự',
                'slug.max' => 'Slug không được vượt quá 255 ký tự',
                'slug.unique' => 'Slug đã tồn tại trong hệ thống',
                'slug.regex' => 'Slug chỉ được chứa chữ cái thường, số và dấu gạch ngang',

                'description.string' => 'Mô tả phải là chuỗi ký tự',
                'description.max' => 'Mô tả không được vượt quá 1000 ký tự',
            ];

            // Validate request
            $validated = $request->validate($rules, $messages);

            // Prepare data
            $data = [
                'name' => trim($validated['name']),
                'slug' => trim($validated['slug']),
                'description' => isset($validated['description']) && !empty(trim($validated['description']))
                    ? trim($validated['description'])
                    : null,
            ];

            // Update category
            $category->update($data);

            return redirect()->route('admin.category-post')
                ->with('success', 'Cập nhật danh mục "' . $category->name . '" thành công!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('CategoryPost Update Error: ' . $e->getMessage());

            return back()->with('error', 'Có lỗi xảy ra khi cập nhật danh mục. Vui lòng thử lại sau.')->withInput();
        }
    }
    public function destroy($id)
    {
        try {
            // Tìm category theo id
            $category = CategoryPost::findOrFail($id);

            // Xóa category
            $category->delete();

            // Redirect về danh sách với thông báo thành công
            return redirect()->route('admin.category-post')
                ->with('success', 'Xóa danh mục thành công.');
        } catch (\Exception $e) {
            // Nếu có lỗi hoặc không tìm thấy
            return redirect()->route('admin.category-post')
                ->with('error', 'Xóa danh mục thất bại hoặc không tìm thấy.');
        }
    }
}
