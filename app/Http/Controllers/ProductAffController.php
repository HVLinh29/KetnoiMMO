<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductAff;
use App\Models\LoaiAff;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProductAffController extends Controller
{
    public function indexaff()
    {
        $user = Auth::user();
        $period = request('period', '7d');

        // Tính toán ngày bắt đầu dựa trên period
        $startDate = match ($period) {
            '7d' => now()->subDays(7),
            '14d' => now()->subDays(14),
            '30d' => now()->subDays(30),
            '3m' => now()->subMonths(3),
            '6m' => now()->subMonths(6),
            '1y' => now()->subYear(),
            default => now()->subDays(7)
        };

        // Thống kê tổng quan
        $totalProducts = ProductAff::where('user_id', $user->id)->count();
        $totalViews = ProductAff::where('user_id', $user->id)->sum('view');
        $totalClicks = ProductAff::where('user_id', $user->id)->sum('click');
        $ctrRate = $totalViews > 0 ? round(($totalClicks / $totalViews) * 100, 2) : 0;

        // Thống kê theo thời gian
        $periodProducts = ProductAff::where('user_id', $user->id)
            ->where('created_at', '>=', $startDate)
            ->count();
        $periodViews = ProductAff::where('user_id', $user->id)
            ->where('updated_at', '>=', $startDate)
            ->sum('view');
        $periodClicks = ProductAff::where('user_id', $user->id)
            ->where('updated_at', '>=', $startDate)
            ->sum('click');

        // Top sản phẩm theo views
        $topViewProducts = ProductAff::where('user_id', $user->id)
            ->orderBy('view', 'desc')
            ->limit(5)
            ->get();

        // Top sản phẩm theo clicks
        $topClickProducts = ProductAff::where('user_id', $user->id)
            ->orderBy('click', 'desc')
            ->limit(5)
            ->get();

        // Thống kê theo loại sản phẩm - SỬA TÊN BẢNG
        $productsByType = ProductAff::where('user_id', $user->id)
            ->join('tbl_loaiaff', 'tbl_products_aff.product_type_id', '=', 'tbl_loaiaff.id')
            ->select('tbl_loaiaff.name', \DB::raw('count(*) as total'))
            ->groupBy('tbl_loaiaff.name')
            ->get();

        // Nếu không có dữ liệu, tạo dữ liệu mặc định
        if ($productsByType->isEmpty()) {
            $productsByType = collect([
                (object)['name' => 'Chưa phân loại', 'total' => $totalProducts]
            ]);
        }

        // Dữ liệu biểu đồ theo ngày (7 ngày gần nhất)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dayProducts = ProductAff::where('user_id', $user->id)
                ->whereDate('created_at', $date)
                ->count();
            $dayViews = ProductAff::where('user_id', $user->id)
                ->whereDate('updated_at', $date)
                ->sum('view');
            $dayClicks = ProductAff::where('user_id', $user->id)
                ->whereDate('updated_at', $date)
                ->sum('click');

            $chartData[] = [
                'date' => $date->format('d/m'),
                'products' => $dayProducts,
                'views' => $dayViews,
                'clicks' => $dayClicks
            ];
        }

        return view('admin.main_aff', compact(
            'totalProducts',
            'totalViews',
            'totalClicks',
            'ctrRate',
            'periodProducts',
            'periodViews',
            'periodClicks',
            'topViewProducts',
            'topClickProducts',
            'productsByType',
            'chartData',
            'period',
            'user'
        ));
    }
    public function index()
    {
        $userId = Auth::id();

        // Query danh sách sản phẩm để phân trang
        $products = ProductAff::where('user_id', $userId)
            ->with('productType')
            ->orderBy('id', 'desc')
            ->paginate(15);
        $productTypes = LoaiAff::all(); // bảng loại sản phẩm
        $categories   = Category::all(); // bảng danh mục (tuỳ tên model bạn đang dùng)

        // Thống kê (dùng query mới cho mỗi cái)
        $total = ProductAff::where('user_id', $userId)->count();
        $active = ProductAff::where('user_id', $userId)->where('status', 1)->count();
        $paused = ProductAff::where('user_id', $userId)->where('status', 0)->count();
        $avgPrice = ProductAff::where('user_id', $userId)->avg('price');
        $user = Auth::user();
        return view('admin.aff.sanphamaff.allproduct', compact(
            'products',
            'total',
            'active',
            'paused',
            'avgPrice',
            'productTypes',
            'categories',
            'user'
        ));
    }
    public function indextiktok()
    {
        $userId = Auth::id();

        // Query danh sách sản phẩm để phân trang (chỉ loại 1)
        $products = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 1)
            ->with('productType')
            ->orderBy('id', 'desc')
            ->paginate(15);

        // Thống kê (chỉ loại 1)
        $total = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 1)
            ->count();

        $active = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 1)
            ->where('status', 1)
            ->count();

        $paused = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 1)
            ->where('status', 0)
            ->count();

        $avgPrice = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 1)
            ->avg('price');

        $user = Auth::user();

        return view('admin.aff.sanphamaff.alltiktok', compact(
            'products',
            'total',
            'active',
            'paused',
            'avgPrice',
            'user'
        ));
    }
    public function indexshoppe()
    {
        $userId = Auth::id();

        // Query danh sách sản phẩm để phân trang (chỉ loại 1)
        $products = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 3)
            ->with('productType')
            ->orderBy('id', 'desc')
            ->paginate(15);

        // Thống kê (chỉ loại 1)
        $total = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 3)
            ->count();

        $active = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 3)
            ->where('status', 1)
            ->count();

        $paused = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 3)
            ->where('status', 0)
            ->count();

        $avgPrice = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 3)
            ->avg('price');

        $user = Auth::user();

        return view('admin.aff.sanphamaff.allshopee', compact(
            'products',
            'total',
            'active',
            'paused',
            'avgPrice',
            'user'
        ));
    }
    public function indexdaily()
    {
        $userId = Auth::id();

        // Query danh sách sản phẩm để phân trang (chỉ loại 1)
        $products = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 4)
            ->with('productType')
            ->orderBy('id', 'desc')
            ->paginate(15);

        // Thống kê (chỉ loại 1)
        $total = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 4)
            ->count();

        $active = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 4)
            ->where('status', 1)
            ->count();

        $paused = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 4)
            ->where('status', 0)
            ->count();

        $avgPrice = ProductAff::where('user_id', $userId)
            ->where('product_type_id', 4)
            ->avg('price');

        $user = Auth::user();

        return view('admin.aff.sanphamaff.alldaily', compact(
            'products',
            'total',
            'active',
            'paused',
            'avgPrice',
            'user'
        ));
    }

    public function getCategoriesByType($typeId)
    {
        $categories = Category::where('product_type_id', $typeId)->get();
        return response()->json($categories);
    }

    public function filter(Request $request)
    {
        $userId = Auth::id();

        $query = ProductAff::where('user_id', $userId)->with('productType');

        // Lọc theo loại sản phẩm
        if ($request->filled('product_type')) {
            $query->where('product_type_id', $request->product_type);
        }

        // Lọc theo danh mục
        if ($request->filled('category')) {
            $query->whereJsonContains('categories', $request->category);
        }

        // Tìm kiếm theo tên
        if ($request->filled('keyword')) {
            $query->where('name', 'LIKE', '%' . $request->keyword . '%');
        }

        // Phân trang (giữ nguyên page user đang chọn)
        $products = $query->orderBy('id', 'desc')->paginate(5);

        // Render lại phần table + pagination
        return response()->json([
            'html' => view('admin.aff.sanphamaff.locsanpham', compact('products'))->render(),
            'pagination' => view('admin.aff.sanphamaff.linksanpham', compact('products'))->render()
        ]);
    }
    public function getProductDetail($id)
    {
        $product = ProductAff::with('productType')->find($id);

        // categories
        $product->categoryNames = $product->categories ? Category::whereIn('id', $product->categories)->pluck('name')->toArray() : [];

        // loại sản phẩm
        $product->productTypeName = $product->productType ? $product->productType->name : null;

        return response()->json($product);
    }
    public function create()
    {
        $user = Auth::user();
        // Lấy tất cả loại sản phẩm có status = 1
        $productTypes = LoaiAff::where('status', 1)->get();

        return view('admin.aff.sanphamaff.addproduct', compact('productTypes', 'user'));
    }

    // API để lấy danh mục theo loại sản phẩm
    // public function getCategoriesByType(Request $request)
    // {
    //     $productTypeId = $request->get('product_type_id');

    //     if (!$productTypeId) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Vui lòng chọn loại sản phẩm'
    //         ]);
    //     }

    //     $categories = Category::where('product_type_id', $productTypeId)
    //         ->where('status', 1)
    //         ->select('id', 'name')
    //         ->get();

    //     return response()->json([
    //         'success' => true,
    //         'categories' => $categories
    //     ]);
    // }

    public function store(Request $request)
    {

        $request->validate([
            'productName' => 'required|string|max:255',
            'productType' => 'required|exists:tbl_loaiaff,id',
            'productPrice' => 'required|numeric|min:0',
            'commissionRate' => 'required|numeric|min:0|max:100',
            'productUrl' => 'required|url',
            'categories' => 'required|array|min:1|max:6',
            'categories.*' => 'required|exists:tbl_category,id',
            'mainImage' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
            'galleryImages.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'mainVideo' => 'required|mimes:mp4,mov,avi|max:51200', // 50MB
            'galleryVideos.*' => 'required|mimes:mp4,mov,avi|max:51200',
        ], [
            'productName.required' => 'Tên sản phẩm là bắt buộc',
            'productName.string' => 'Tên sản phẩm phải là chuỗi',
            'productName.max' => 'Tên sản phẩm không được vượt quá 255 ký tự',

            'productType.required' => 'Loại sản phẩm là bắt buộc',
            'productType.exists' => 'Loại sản phẩm không hợp lệ',

            'productPrice.required' => 'Giá sản phẩm là bắt buộc',
            'productPrice.numeric' => 'Giá sản phẩm phải là số',
            'productPrice.min' => 'Giá sản phẩm phải lớn hơn hoặc bằng 0',

            'commissionRate.required' => 'Tỷ lệ hoa hồng là bắt buộc',
            'commissionRate.numeric' => 'Tỷ lệ hoa hồng phải là số',
            'commissionRate.min' => 'Tỷ lệ hoa hồng phải lớn hơn hoặc bằng 0',
            'commissionRate.max' => 'Tỷ lệ hoa hồng không được vượt quá 100',

            'productUrl.required' => 'URL sản phẩm là bắt buộc',
            'productUrl.url' => 'URL sản phẩm không hợp lệ',

            'categories.required' => 'Vui lòng chọn ít nhất một danh mục',
            'categories.array' => 'Danh mục không hợp lệ',
            'categories.min' => 'Vui lòng chọn ít nhất một danh mục',
            'categories.max' => 'Bạn chỉ được chọn tối đa 6 danh mục',
            'categories.*.required' => 'Danh mục con là bắt buộc',
            'categories.*.exists' => 'Danh mục con không hợp lệ',

            'mainImage.required' => 'Ảnh chính là bắt buộc',
            'mainImage.image' => 'Ảnh chính phải là file ảnh',
            'mainImage.mimes' => 'Ảnh chính phải là jpeg, png, jpg hoặc gif',
            'mainImage.max' => 'Ảnh chính không được vượt quá 5MB',

            'galleryImages.*.required' => 'Ảnh gallery là bắt buộc',
            'galleryImages.*.image' => 'Ảnh gallery phải là file ảnh',
            'galleryImages.*.mimes' => 'Ảnh gallery phải là jpeg, png, jpg hoặc gif',
            'galleryImages.*.max' => 'Ảnh gallery không được vượt quá 5MB',

            'mainVideo.required' => 'Video chính là bắt buộc',
            'mainVideo.mimes' => 'Video chính phải là mp4, mov hoặc avi',
            'mainVideo.max' => 'Video chính không được vượt quá 50MB',

            'galleryVideos.*.required' => 'Video gallery là bắt buộc',
            'galleryVideos.*.mimes' => 'Video gallery phải là mp4, mov hoặc avi',
            'galleryVideos.*.max' => 'Video gallery không được vượt quá 50MB',
        ]);


        try {
            // Tạo slug từ tên sản phẩm
            $slug = Str::slug($request->productName);

            // Kiểm tra slug đã tồn tại chưa
            $originalSlug = $slug;
            $counter = 1;
            while (ProductAff::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            // Upload ảnh chính
            $mainImagePath = null;
            if ($request->hasFile('mainImage')) {
                $mainImagePath = $request->file('mainImage')->store('products/images', 'public');
            }

            // Upload gallery images
            $galleryImagePaths = [];
            if ($request->hasFile('galleryImages')) {
                foreach ($request->file('galleryImages') as $image) {
                    $galleryImagePaths[] = $image->store('products/gallery/images', 'public');
                }
            }
            $galleryImagePaths = array_slice($galleryImagePaths, 0, 15);

            // Upload video chính
            $mainVideoPath = null;
            if ($request->hasFile('mainVideo')) {
                $mainVideoPath = $request->file('mainVideo')->store('products/videos', 'public');
            }

            // Upload gallery videos
            $galleryVideoPaths = [];
            if ($request->hasFile('galleryVideos')) {
                foreach ($request->file('galleryVideos') as $video) {
                    $galleryVideoPaths[] = $video->store('products/gallery/videos', 'public');
                }
            }

            $galleryVideoPaths = array_slice($galleryVideoPaths, 0, 2);

            // Tạo sản phẩm mới
            $product = ProductAff::create([
                'name' => $request->productName,
                'slug' => $slug,
                'product_type_id' => $request->productType,
                'categories' => $request->categories,
                'short_description' => $request->shortDescription,
                'full_description' => $request->fullDescription,
                'price' => $request->productPrice,
                'commission_rate' => $request->commissionRate,
                'url' => $request->productUrl,
                'main_image' => $mainImagePath,
                'gallery_images' => $galleryImagePaths,
                'main_video' => $mainVideoPath,
                'gallery_videos' => $galleryVideoPaths,
                'status' => $request->productStatus ?? 1,
                'user_id' => Auth::id(),
            ]);

            return redirect()->route('admin.allproducts')->with('success', 'Tạo sản phẩm thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        // Lấy sản phẩm cần edit
        $product = ProductAff::findOrFail($id);

        // Lấy tất cả loại sản phẩm có status = 1
        $productTypes = LoaiAff::where('status', 1)->get();

        // Lấy categories theo product_type_id của sản phẩm
        $categories = Category::where('product_type_id', $product->product_type_id)
            ->where('status', 1)
            ->get();

        return view('admin.aff.sanphamaff.editproduct', compact('product', 'productTypes', 'categories', 'user'));
    }
    public function unactive_product($id)
    {
        $product = ProductAff::find($id);
        if ($product) {
            $product->status = 0; // Tạm dừng
            $product->save();
            return redirect()->route('admin.allproducts')->with('success', 'Đã tạm dừng sản phẩm');
        }
        return redirect()->route('admin.allproducts')->with('error', 'Không tìm thấy sản phẩm');
    }

    public function active_product($id)
    {
        $product = ProductAff::find($id);
        if ($product) {
            $product->status = 1; // Hoạt động
            $product->save();
            return redirect()->route('admin.allproducts')->with('success', 'Đã kích hoạt sản phẩm');
        }
        return redirect()->route('admin.allproducts')->with('error', 'Không tìm thấy sản phẩm');
    }

    public function update(Request $request, $id)
    {
        $product = ProductAff::findOrFail($id);

        // Validate dữ liệu
        $request->validate([
            'productName' => 'required|string|max:255',
            'productType' => 'required|exists:tbl_loaiaff,id',
            'productPrice' => 'required|numeric|min:0',
            'commissionRate' => 'required|numeric|min:0|max:100',
            'productUrl' => 'required|url',
            'categories' => 'required|array|min:1|max:6',
            'categories.*' => 'required|exists:tbl_category,id',
            'mainImage' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
            'galleryImages.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
            'mainVideo' => 'nullable|mimes:mp4,mov,avi|max:51200', // 50MB
            'galleryVideos.*' => 'mimes:mp4,mov,avi|max:51200',
        ], [
            'productName.required' => 'Tên sản phẩm là bắt buộc',
            'productType.required' => 'Loại sản phẩm là bắt buộc',
            'productPrice.required' => 'Giá sản phẩm là bắt buộc',
            'commissionRate.required' => 'Tỷ lệ hoa hồng là bắt buộc',
            'productUrl.required' => 'URL sản phẩm là bắt buộc',
            'categories.required' => 'Vui lòng chọn ít nhất một danh mục',
            'categories.max' => 'Bạn chỉ được chọn tối đa 6 danh mục',
            'mainImage.max' => 'Ảnh chính không được vượt quá 5MB',
            'mainVideo.max' => 'Video chính không được vượt quá 50MB',
        ]);

        try {
            // Xử lý xóa ảnh chính
            $mainImagePath = $product->main_image;
            if ($request->deleteMainImage == '1' && $product->main_image) {
                if (Storage::disk('public')->exists($product->main_image)) {
                    Storage::disk('public')->delete($product->main_image);
                }
                $mainImagePath = null;
            }

            // Upload ảnh chính mới (nếu có)
            if ($request->hasFile('mainImage')) {
                if ($product->main_image && Storage::disk('public')->exists($product->main_image)) {
                    Storage::disk('public')->delete($product->main_image);
                }
                $mainImagePath = $request->file('mainImage')->store('products/images', 'public');
            }

            // Xử lý gallery images
            $galleryImagePaths = $request->existingGalleryImages ?? [];

            // Xóa các ảnh đã được đánh dấu xóa
            if ($request->deletedGalleryImages) {
                $deletedImages = json_decode($request->deletedGalleryImages, true);
                foreach ($deletedImages as $deletedImage) {
                    if (Storage::disk('public')->exists($deletedImage)) {
                        Storage::disk('public')->delete($deletedImage);
                    }
                }
            }

            // Upload gallery images mới (nếu có)
            if ($request->hasFile('galleryImages')) {
                foreach ($request->file('galleryImages') as $image) {
                    $galleryImagePaths[] = $image->store('products/gallery/images', 'public');
                }
            }
            $galleryImagePaths = array_slice($galleryImagePaths, 0, 15);

            // Xử lý xóa video chính
            $mainVideoPath = $product->main_video;
            if ($request->deleteMainVideo == '1' && $product->main_video) {
                if (Storage::disk('public')->exists($product->main_video)) {
                    Storage::disk('public')->delete($product->main_video);
                }
                $mainVideoPath = null;
            }

            // Upload video chính mới (nếu có)
            if ($request->hasFile('mainVideo')) {
                if ($product->main_video && Storage::disk('public')->exists($product->main_video)) {
                    Storage::disk('public')->delete($product->main_video);
                }
                $mainVideoPath = $request->file('mainVideo')->store('products/videos', 'public');
            }

            // Xử lý gallery videos
            $galleryVideoPaths = $request->existingGalleryVideos ?? [];

            // Xóa các video đã được đánh dấu xóa
            if ($request->deletedGalleryVideos) {
                $deletedVideos = json_decode($request->deletedGalleryVideos, true);
                foreach ($deletedVideos as $deletedVideo) {
                    if (Storage::disk('public')->exists($deletedVideo)) {
                        Storage::disk('public')->delete($deletedVideo);
                    }
                }
            }

            // Upload gallery videos mới (nếu có)
            if ($request->hasFile('galleryVideos')) {
                foreach ($request->file('galleryVideos') as $video) {
                    $galleryVideoPaths[] = $video->store('products/gallery/videos', 'public');
                }
            }
            // Giữ tối đa 2 video gallery
            $galleryVideoPaths = array_slice($galleryVideoPaths, 0, 2);

            // Tạo slug từ tên sản phẩm nếu tên thay đổi
            $slug = $product->slug;
            if ($product->name !== $request->productName) {
                $slug = Str::slug($request->productName);

                // Kiểm tra slug đã tồn tại chưa (trừ sản phẩm hiện tại)
                $originalSlug = $slug;
                $counter = 1;
                while (ProductAff::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }
            }

            // Cập nhật sản phẩm
            $product->update([
                'name' => $request->productName,
                'slug' => $slug,
                'product_type_id' => $request->productType,
                'categories' => $request->categories,
                'short_description' => $request->shortDescription,
                'full_description' => $request->fullDescription,
                'price' => $request->productPrice,
                'commission_rate' => $request->commissionRate,
                'url' => $request->productUrl,
                'main_image' => $mainImagePath,
                'gallery_images' => array_values($galleryImagePaths), // Reset array keys
                'main_video' => $mainVideoPath,
                'gallery_videos' => array_values($galleryVideoPaths), // Reset array keys
                'status' => $request->productStatus ?? 1,
            ]);

            return redirect()->route('admin.allproducts')->with('success', 'Cập nhật sản phẩm thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage())->withInput();
        }
    }
    public function getCategories($productTypeId)
    {
        $categories = Category::where('product_type_id', $productTypeId)
            ->where('status', 1)
            ->get(['id', 'name']);

        return response()->json(['categories' => $categories]);
    }


    public function destroy($id)
    {
        $product = ProductAff::findOrFail($id);

        try {
            // Xóa ảnh chính
            if ($product->main_image && Storage::disk('public')->exists($product->main_image)) {
                Storage::disk('public')->delete($product->main_image);
            }

            // Xóa gallery images
            if ($product->gallery_images && is_array($product->gallery_images)) {
                foreach ($product->gallery_images as $image) {
                    if (Storage::disk('public')->exists($image)) {
                        Storage::disk('public')->delete($image);
                    }
                }
            }

            // Xóa video chính
            if ($product->main_video && Storage::disk('public')->exists($product->main_video)) {
                Storage::disk('public')->delete($product->main_video);
            }

            // Xóa gallery videos
            if ($product->gallery_videos && is_array($product->gallery_videos)) {
                foreach ($product->gallery_videos as $video) {
                    if (Storage::disk('public')->exists($video)) {
                        Storage::disk('public')->delete($video);
                    }
                }
            }

            // Xóa sản phẩm khỏi database
            $product->delete();

            return redirect()->back()->with('success', 'Xóa sản phẩm thành công!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi xóa sản phẩm: ' . $e->getMessage());
        }
    }
    public function account_aff()
    {
        $user = Auth::user(); // Lấy user hiện tại

        // Tính tổng view và click của tất cả sản phẩm của user
        $totalViews = \App\Models\ProductAff::where('user_id', $user->id)->sum('view');
        $totalClicks = \App\Models\ProductAff::where('user_id', $user->id)->sum('click');

        return view('admin.aff.taikhoanaff.taikhoan', compact('user', 'totalViews', 'totalClicks'));
    }
    public function editProfile()
    {
        $user = Auth::user(); // Lấy user hiện tại
        return view('admin.aff.taikhoanaff.editprofile', compact('user'));
    }
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'fullname' => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'ten_shop' => 'required|string|max:255',
            'mo_ta'    => 'required|string|max:255',
            'lien_he_tiktok'  => 'required|string|max:255',
            'lien_he_shoppe'  => 'required|string|max:255',
            'lien_he_daily'  => 'required|string|max:255',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->fullname = $request->fullname;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->ten_shop = $request->ten_shop;
        $user->mo_ta = $request->mo_ta;
        $user->lien_he_tiktok = $request->lien_he_tiktok;
        $user->lien_he_shoppe = $request->lien_he_shoppe;
        $user->lien_he_daily = $request->lien_he_daily;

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

        return redirect()->route('admin.account_aff')->with('success', 'Cập nhật thông tin thành công!');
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
    public function logout(Request $request)
    {
        Auth::logout(); // đăng xuất

        // Xóa session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form')->with('success', 'Bạn đã đăng xuất thành công!');
    }
}
