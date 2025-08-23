<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use App\Models\CategoryPost;

use App\Models\ProductAff;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // Lấy danh sách danh mục bài viết với phân trang
        $posts = Post::orderBy('id', 'desc')->paginate(10);
        // Lấy tất cả danh mục bài viết
        $categories = CategoryPost::orderBy('name', 'asc')->get();

        // Trả dữ liệu sang view
        return view('admin.admintong.baiviet.allpost', compact('posts', 'user', 'categories'));
    }
    public function create()
    {
        $user = Auth::user();
        $categories = CategoryPost::orderBy('name')->get();
        return view('admin.admintong.baiviet.addpost', compact('categories', 'user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation rules
        $request->validate([
            'category_id' => 'required|exists:tbl_category_post,id',
            'name' => 'required|string|min:5|max:255',
            'slug' => 'required|string|unique:tbl_post,slug',
            'short_description' => 'required|string|max:200',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,jpg,png,gif|max:10240', // 10MB
            'status' => 'required|in:0,1',
        ], [
            'category_id.required' => 'Vui lòng chọn danh mục',
            'category_id.exists' => 'Danh mục không tồn tại',
            'name.required' => 'Vui lòng nhập tên bài viết',
            'name.min' => 'Tên bài viết phải có ít nhất 5 ký tự',
            'name.max' => 'Tên bài viết không được vượt quá 255 ký tự',
            'slug.required' => 'Slug là bắt buộc',
            'slug.unique' => 'Slug đã tồn tại, vui lòng chọn slug khác',
            'short_description.required' => 'Vui lòng nhập mô tả ngắn',
            'short_description.max' => 'Mô tả ngắn không được vượt quá 200 ký tự',
            'description.required' => 'Vui lòng nhập nội dung bài viết',
            'image.required' => 'Vui lòng chọn hình ảnh',
            'image.image' => 'File phải là hình ảnh',
            'image.mimes' => 'Chỉ chấp nhận file ảnh định dạng: jpeg, jpg, png, gif',
            'image.max' => 'Kích thước ảnh không được vượt quá 10MB',
            'status.required' => 'Vui lòng chọn trạng thái',
            'status.in' => 'Trạng thái không hợp lệ',
        ]);

        try {
            // Handle image upload

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('imagepost', 'public');
            }

            // Create post
            $post = Post::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'slug' => $request->slug,
                'short_description' => $request->short_description,
                'description' => $request->description,
                'image' => $imagePath,
                'status' => $request->status,
            ]);

            // Update category post count
            $category = CategoryPost::find($request->category_id);
            if ($category) {
                $category->increment('post_count');
            }

            return redirect()->route('admin.post')
                ->with('success', 'Bài viết đã được tạo thành công!');
        } catch (\Exception $e) {
            // Delete uploaded image if post creation fails
            if ($imagePath && file_exists(public_path($imagePath))) {
                unlink(public_path($imagePath));
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi tạo bài viết: ' . $e->getMessage());
        }
    }
    public function destroy($id)
    {
        try {
            // Tìm bài viết theo ID
            $post = Post::findOrFail($id);

            // Xóa file ảnh nếu tồn tại
            if ($post->image && file_exists(public_path('storage/' . $post->image))) {
                unlink(public_path('storage/' . $post->image));
            }

            // Giảm số lượng bài viết của danh mục
            $category = CategoryPost::find($post->category_id);
            if ($category && $category->post_count > 0) {
                $category->decrement('post_count');
            }

            // Xóa bài viết
            $post->delete();

            return redirect()->route('admin.post')
                ->with('success', 'Bài viết đã được xóa thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi xóa bài viết: ' . $e->getMessage());
        }
    }
    public function edit($id)
    {
        $user = Auth::user();
        $post = Post::with('category')->findOrFail($id);
        $categories = CategoryPost::orderBy('name')->get();
        return view('admin.admintong.baiviet.editpost', compact('post', 'categories', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, $id)
    // {
    //     $post = Post::findOrFail($id);

    //     // Validation rules (similar to store but slug unique excludes current post)
    //     $request->validate([
    //         'category_id' => 'required|exists:tbl_category_post,id',
    //         'name' => 'required|string|min:5|max:255',
    //         'slug' => 'required|string|unique:tbl_post,slug,' . $post->id,
    //         'short_description' => 'required|string|max:200',
    //         'description' => 'required|string',
    //         'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:10240',
    //         'status' => 'required|in:0,1',
    //     ], [
    //         'category_id.required' => 'Vui lòng chọn danh mục',
    //         'category_id.exists' => 'Danh mục không tồn tại',
    //         'name.required' => 'Vui lòng nhập tên bài viết',
    //         'name.min' => 'Tên bài viết phải có ít nhất 5 ký tự',
    //         'name.max' => 'Tên bài viết không được vượt quá 255 ký tự',
    //         'slug.required' => 'Slug là bắt buộc',
    //         'slug.unique' => 'Slug đã tồn tại, vui lòng chọn slug khác',
    //         'short_description.required' => 'Vui lòng nhập mô tả ngắn',
    //         'short_description.max' => 'Mô tả ngắn không được vượt quá 200 ký tự',
    //         'description.required' => 'Vui lòng nhập nội dung bài viết',
    //         'image.image' => 'File phải là hình ảnh',
    //         'image.mimes' => 'Chỉ chấp nhận file ảnh định dạng: jpeg, jpg, png, gif',
    //         'image.max' => 'Kích thước ảnh không được vượt quá 10MB',
    //         'status.required' => 'Vui lòng chọn trạng thái',
    //         'status.in' => 'Trạng thái không hợp lệ',
    //     ]);

    //     try {
    //         $data = $request->only(['category_id', 'name', 'slug', 'short_description', 'description', 'status']);

    //         // Handle image upload if new image is provided
    //         if ($request->hasFile('image')) {
    //             // Delete old image
    //             if ($post->image && file_exists(public_path($post->image))) {
    //                 unlink(public_path($post->image));
    //             }

    //             $image = $request->file('image');
    //             $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();

    //             if (!file_exists(public_path('imagepost'))) {
    //                 mkdir(public_path('imagepost'), 0755, true);
    //             }

    //             $image->move(public_path('imagepost'), $imageName);
    //             $data['image'] = 'imagepost/' . $imageName;
    //         }

    //         // Update category post count if category changed
    //         if ($post->category_id != $request->category_id) {
    //             // Decrease old category count
    //             $oldCategory = CategoryPost::find($post->category_id);
    //             if ($oldCategory && $oldCategory->post_count > 0) {
    //                 $oldCategory->decrement('post_count');
    //             }

    //             // Increase new category count
    //             $newCategory = CategoryPost::find($request->category_id);
    //             if ($newCategory) {
    //                 $newCategory->increment('post_count');
    //             }
    //         }

    //         $post->update($data);

    //         return redirect()->route('admin.post')
    //             ->with('success', 'Bài viết đã được cập nhật thành công!');
    //     } catch (\Exception $e) {
    //         return redirect()->back()
    //             ->withInput()
    //             ->with('error', 'Có lỗi xảy ra khi cập nhật bài viết: ' . $e->getMessage());
    //     }
    // }
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        // Validation rules (slug unique loại trừ chính nó)
        $request->validate([
            'category_id' => 'required|exists:tbl_category_post,id',
            'name' => 'required|string|min:5|max:255',
            'slug' => 'required|string|unique:tbl_post,slug,' . $post->id,
            'short_description' => 'required|string|max:200',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:10240',
            'status' => 'required|in:0,1',
        ], [
            'category_id.required' => 'Vui lòng chọn danh mục',
            'category_id.exists' => 'Danh mục không tồn tại',
            'name.required' => 'Vui lòng nhập tên bài viết',
            'name.min' => 'Tên bài viết phải có ít nhất 5 ký tự',
            'name.max' => 'Tên bài viết không được vượt quá 255 ký tự',
            'slug.required' => 'Slug là bắt buộc',
            'slug.unique' => 'Slug đã tồn tại, vui lòng chọn slug khác',
            'short_description.required' => 'Vui lòng nhập mô tả ngắn',
            'short_description.max' => 'Mô tả ngắn không được vượt quá 200 ký tự',
            'description.required' => 'Vui lòng nhập nội dung bài viết',
            'image.image' => 'File phải là hình ảnh',
            'image.mimes' => 'Chỉ chấp nhận file ảnh định dạng: jpeg, jpg, png, gif',
            'image.max' => 'Kích thước ảnh không được vượt quá 10MB',
            'status.required' => 'Vui lòng chọn trạng thái',
            'status.in' => 'Trạng thái không hợp lệ',
        ]);

        try {
            $data = $request->only(['category_id', 'name', 'slug', 'short_description', 'description', 'status']);

            // Handle image upload giống store
            if ($request->hasFile('image')) {
                // Xóa ảnh cũ nếu có
                if ($post->image && file_exists(public_path('storage/' . $post->image))) {
                    unlink(public_path('storage/' . $post->image));
                }

                $imagePath = $request->file('image')->store('imagepost', 'public');
                $data['image'] = $imagePath;
            }

            // Cập nhật số lượng bài viết trong category nếu thay đổi
            if ($post->category_id != $request->category_id) {
                // Giảm số lượng category cũ
                $oldCategory = CategoryPost::find($post->category_id);
                if ($oldCategory && $oldCategory->post_count > 0) {
                    $oldCategory->decrement('post_count');
                }

                // Tăng số lượng category mới
                $newCategory = CategoryPost::find($request->category_id);
                if ($newCategory) {
                    $newCategory->increment('post_count');
                }
            }

            $post->update($data);

            return redirect()->route('admin.post')
                ->with('success', 'Bài viết đã được cập nhật thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi cập nhật bài viết: ' . $e->getMessage());
        }
    }

    public function search(Request $request)
    {
        $keyword = $request->input('keyword');
        $type = $request->input('type'); // id danh mục

        $query = Post::with('category')->orderBy('id', 'desc');

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'LIKE', "%$keyword%")
                    ->orWhere('slug', 'LIKE', "%$keyword%")
                    ->orWhere('short_description', 'LIKE', "%$keyword%");
            });
        }

        if (!empty($type)) {
            $query->where('category_id', $type);
        }

        $posts = $query->paginate(10);

        $html = view('admin.admintong.baiviet.locpost', compact('posts'))->render();

        return response()->json([
            'html' => $html,
        ]);
    }
    public function posthome(Request $request)
    {
        $category = $request->get('category'); // lấy category từ query string

        $query = Post::with('category')->orderBy('id', 'desc');

        if ($category && $category !== 'all') {
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        $posts = $query->paginate(20);

        return view('pages.baiviet.allpost', compact('posts', 'category'));
    }

    public function postdetail($slug)
    {
        $post = Post::with('category')->where('slug', $slug)->firstOrFail();
        $categorySlug = $post->category->slug ?? null;

        // Lấy 30 bài viết cùng danh mục (trừ bài hiện tại)
        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest()
            ->take(30)
            ->get();

        if ($categorySlug === 'affiliate') {
            // 👉 Lấy 3 sản phẩm random
            $randomProducts = ProductAff::with('productType')
                ->inRandomOrder()
                ->limit(3)
                ->get();

            return view('pages.baiviet.postdetail2', compact('post', 'relatedPosts', 'randomProducts'));
        }

        if (in_array($categorySlug, ['nha-khoa', 'spa'])) {
            return view('pages.baiviet.postdetail', compact('post', 'relatedPosts'));
        }

        abort(404);
    }
}
