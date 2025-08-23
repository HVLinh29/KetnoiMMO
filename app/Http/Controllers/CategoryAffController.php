<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoaiAff;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class CategoryAffController extends Controller
{
    // public function categoryaff()
    // {
    //     // Lấy danh mục, kèm loại sản phẩm và phân trang
    //     $categories = Category::with('productType')
    //         ->orderBy('id', 'desc')
    //         ->paginate(1); // Mỗi trang 5 bản ghi

    //     // 1. Tổng số danh mục
    //     $totalCategories = $categories->count();

    //     // 2. Số danh mục đang hoạt động
    //     $activeCategories = $categories->where('status', 1)->count();

    //     // 3. Số danh mục tạm dừng
    //     $inactiveCategories = $categories->where('status', 0)->count();

    //     // 4. Loại sản phẩm phổ biến nhất (dựa trên tổng product_count)
    //     $mostPopularType = $categories
    //         ->groupBy('product_type_id')
    //         ->map(function ($group) {
    //             return [
    //                 'total_products' => $group->sum('product_count'),
    //                 'type_name' => optional($group->first()->productType)->name
    //             ];
    //         })
    //         ->sortByDesc('total_products')
    //         ->first();

    //     $mostPopularTypeName = $mostPopularType['type_name'] ?? 'Không xác định';

    //     return view('admin.admintong.danhmucaff.alldanhmuc', compact(
    //         'categories',
    //         'totalCategories',
    //         'activeCategories',
    //         'inactiveCategories',
    //         'mostPopularTypeName'
    //     ));
    // }
    public function categoryaff()
    {
        // Lấy danh mục kèm loại sản phẩm và phân trang
        $categories = Category::with('productType')
            ->orderBy('id', 'desc')
            ->paginate(10);
        // Cập nhật số sản phẩm cho từng danh mục
        foreach (Category::all() as $category) {
            $count = \App\Models\ProductAff::whereJsonContains('categories', (string)$category->id)->count();
            if ($category->product_count != $count) {
                $category->product_count = $count;
                $category->save();
            }
        }
        $user = Auth::user();

        // Lấy tất cả loại sản phẩm để hiển thị trong dropdown filter
        $productTypes = LoaiAff::where('status', 1)->orderBy('name', 'asc')->get();

        // 1. Tổng số danh mục (toàn bộ)
        $totalCategories = Category::count();

        // 2. Số danh mục đang hoạt động (toàn bộ)
        $activeCategories = Category::where('status', 1)->count();

        // 3. Số danh mục tạm dừng (toàn bộ)
        $inactiveCategories = Category::where('status', 0)->count();

        // 4. Loại sản phẩm phổ biến nhất (dựa trên tổng product_count toàn bộ)
        $mostPopularType = Category::with('productType')
            ->get()
            ->groupBy('product_type_id')
            ->map(function ($group) {
                return [
                    'total_products' => $group->sum('product_count'),
                    'type_name' => optional($group->first()->productType)->name
                ];
            })
            ->sortByDesc('total_products')
            ->first();

        $mostPopularTypeName = $mostPopularType['type_name'] ?? 'Không xác định';

        return view('admin.admintong.danhmucaff.alldanhmuc', compact(
            'categories',
            'totalCategories',
            'activeCategories',
            'inactiveCategories',
            'mostPopularTypeName',
            'productTypes',
            'user'
        ));
    }

    public function searchCategoryAff(Request $request)
    {
        $keyword = $request->input('keyword');
        $status = $request->input('status');
        $type = $request->input('type'); // Thêm tham số lọc theo loại

        // Lấy tất cả bản ghi phù hợp (không phân trang để tìm trên toàn bộ dữ liệu)
        $query = Category::with('productType')->orderBy('id', 'desc');

        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'LIKE', "%$keyword%")
                    ->orWhere('keywords', 'LIKE', "%$keyword%")
                    ->orWhere('description', 'LIKE', "%$keyword%");
            });
        }

        if (!empty($status)) {
            $query->where('status', $status === 'hoạt động' ? 1 : 0);
        }

        // Thêm điều kiện lọc theo loại sản phẩm
        if (!empty($type)) {
            $query->where('product_type_id', $type);
        }

        $categories = $query->get(); // Lấy tất cả (không phân trang)

        // Trả về HTML table rows để replace cho desktop
        $html = view('admin.admintong.danhmucaff.locdanhmuc', compact('categories'))->render();

        // Trả về HTML cards để replace cho mobile
        $mobileHtml = view('admin.admintong.danhmucaff.locdanhmuc', compact('categories'))->render();

        return response()->json([
            'html' => $html,
            'mobileHtml' => $mobileHtml,
            'total' => $categories->count(),
            'active' => $categories->where('status', 1)->count(),
            'inactive' => $categories->where('status', 0)->count(),
        ]);
    }

    public function create()
    {
        // Lấy tất cả loại sản phẩm để hiển thị trong select box
        $loaiAffs = LoaiAff::where('status', 1)->orderBy('name', 'asc')->get();
        $user = Auth::user();
        // Trả về view tạo danh mục, truyền loại sản phẩm sang
        return view('admin.admintong.danhmucaff.adddanhmuc', compact('loaiAffs', 'user'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'name'            => 'required|min:2|max:255',
    //         'product_type_id' => 'required|exists:tbl_loaiaff,id',
    //         'description'     => 'nullable|string',
    //         'status'          => 'required|in:0,1',
    //     ]);

    //     Category::create([
    //         'name'            => $request->name,
    //         'keywords'        => $request->keywords,
    //         'description'     => $request->description,
    //         'product_type_id' => $request->product_type_id,
    //         'product_count'   => 0, // Mới tạo thì chưa có sản phẩm
    //         'status'          => $request->status,
    //     ]);

    //     return redirect()->route('admin.categoryaff')->with('success', 'Thêm danh mục thành công!');
    // }
    public function store(Request $request)
    {
        try {
            // Validation rules
            $request->validate([
                'name' => 'required|string|min:2|max:255|unique:tbl_category,name',
                'product_type_id' => 'required|exists:tbl_loaiaff,id',
                'keywords' => 'nullable|string|max:500',
                'description' => 'nullable|string|max:1000',
                'image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
                'status' => 'required|in:0,1',
              'sale' => 'nullable|string|max:500'
            ], [
                'name.required' => 'Tên danh mục là bắt buộc!',
                'name.min' => 'Tên danh mục phải có ít nhất 2 ký tự!',
                'name.max' => 'Tên danh mục không được vượt quá 255 ký tự!',
                'name.unique' => 'Tên danh mục này đã tồn tại!',
                'product_type_id.required' => 'Vui lòng chọn loại sản phẩm!',
                'product_type_id.exists' => 'Loại sản phẩm được chọn không hợp lệ!',
                'keywords.max' => 'Từ khóa SEO không được vượt quá 500 ký tự!',
                'description.max' => 'Mô tả không được vượt quá 1000 ký tự!',
                'image.image' => 'File phải là hình ảnh!',
                'image.mimes' => 'Chỉ chấp nhận file JPG, PNG, GIF!',
                'image.max' => 'Kích thước ảnh không được vượt quá 2MB!',
                'status.required' => 'Vui lòng chọn trạng thái!',
                'status.in' => 'Trạng thái không hợp lệ!'
            ]);

            // Xử lý upload ảnh
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('categories', 'public');
            }

            // Tạo danh mục mới
            $category = Category::create([
                'name' => trim($request->name),
                'product_type_id' => $request->product_type_id,
                'keywords' => $request->keywords ? trim($request->keywords) : null,
                'description' => $request->description ? trim($request->description) : null,
                'image' => $imagePath,
                'status' => $request->status,
                'sale' => $request->sale,
            ]);

            return redirect()->route('admin.categoryaff')
                ->with('success', 'Tạo danh mục "' . $category->name . '" thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi tạo danh mục!')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $service = Category::findOrFail($id);
        $service->delete();

        return redirect()->back()->with('success', 'Xóa danh mục thành công!');
    }
    public function edit($id)
    {

        try {
            // Tìm danh mục theo ID
            $category = Category::with('productType')->findOrFail($id);
            $user = Auth::user();
            // Lấy tất cả loại sản phẩm đang hoạt động
            $loaiAffs = LoaiAff::where('status', 1)->orderBy('name', 'asc')->get();

            return view('admin.admintong.danhmucaff.editdanhmuc', compact('category', 'loaiAffs', 'user'));
        } catch (\Exception $e) {
            return redirect()->route('admin.categoryaff')
                ->with('error', 'Không tìm thấy danh mục cần chỉnh sửa!');
        }
    }

    /**
     * Cập nhật thông tin danh mục
     */
    public function update(Request $request, $id)
    {
        try {
            // Tìm danh mục cần cập nhật
            $category = Category::findOrFail($id);

            // Validation rules
            $request->validate([
                'name' => 'required|string|min:2|max:255|unique:tbl_category,name,' . $id,
                'product_type_id' => 'required|exists:tbl_loaiaff,id',
                'keywords' => 'nullable|string|max:500',
                'description' => 'nullable|string|max:1000',
                'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
                'status' => 'required|in:0,1',
                'sale' => 'nullable|string|max:500'
            ], [
                'name.required' => 'Tên danh mục là bắt buộc!',
                'name.min' => 'Tên danh mục phải có ít nhất 2 ký tự!',
                'name.max' => 'Tên danh mục không được vượt quá 255 ký tự!',
                'name.unique' => 'Tên danh mục này đã tồn tại!',
                'product_type_id.required' => 'Vui lòng chọn loại sản phẩm!',
                'product_type_id.exists' => 'Loại sản phẩm được chọn không hợp lệ!',
                'keywords.max' => 'Từ khóa SEO không được vượt quá 500 ký tự!',
                'description.max' => 'Mô tả không được vượt quá 1000 ký tự!',
                'image.image' => 'File phải là hình ảnh!',
                'image.mimes' => 'Chỉ chấp nhận file JPG, PNG, GIF, WEBP!',
                'image.max' => 'Kích thước ảnh không được vượt quá 2MB!',
                'status.required' => 'Vui lòng chọn trạng thái!',
                'status.in' => 'Trạng thái không hợp lệ!'
            ]);

            // Xử lý upload ảnh
            $imagePath = $category->image; // Giữ ảnh cũ nếu không upload ảnh mới

            if ($request->hasFile('image')) {
                try {
                    // Xóa ảnh cũ nếu có
                    if ($category->image && Storage::disk('public')->exists($category->image)) {
                        Storage::disk('public')->delete($category->image);
                        Log::info('Old image deleted: ' . $category->image);
                    }

                    // Tạo tên file unique
                    $file = $request->file('image');
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                    // Upload ảnh mới với tên file custom
                    $imagePath = $file->storeAs('categories', $fileName, 'public');

                    // Kiểm tra file đã upload thành công chưa
                    if (!Storage::disk('public')->exists($imagePath)) {
                        throw new \Exception('Upload file thất bại!');
                    }

                    Log::info('New image uploaded: ' . $imagePath);
                } catch (\Exception $e) {
                    Log::error('Image upload failed: ' . $e->getMessage());
                    return redirect()->back()
                        ->with('error', 'Có lỗi xảy ra khi upload ảnh: ' . $e->getMessage())
                        ->withInput();
                }
            }

            // Cập nhật thông tin danh mục
            $updateData = [
                'name' => trim($request->name),
                'product_type_id' => $request->product_type_id,
                'keywords' => $request->keywords ? trim($request->keywords) : null,
                'description' => $request->description ? trim($request->description) : null,
                'image' => $imagePath,
                'status' => $request->status,
                'sale' => $request->sale,
                'updated_at' => now()
            ];

            $category->update($updateData);

            // Log thành công
            Log::info('Category updated successfully', [
                'id' => $category->id,
                'name' => $category->name,
                'image' => $imagePath,
                'user_id' => auth()->id() ?? 'system'
            ]);

            return redirect()->route('admin.categoryaff')
                ->with('success', 'Cập nhật danh mục "' . $category->name . '" thành công!');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Category not found: ' . $id);
            return redirect()->route('admin.categoryaff')
                ->with('error', 'Không tìm thấy danh mục cần cập nhật!');
        } catch (ValidationException $e) {
            Log::warning('Validation failed for category update', [
                'id' => $id,
                'errors' => $e->errors()
            ]);
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            Log::error('Category update failed', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi cập nhật danh mục!')
                ->withInput();
        }
    }
}
