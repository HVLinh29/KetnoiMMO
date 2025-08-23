<?php

namespace App\Http\Controllers;

use App\Models\SearchKeyword;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\Category;

use App\Models\ProductAff;
use App\Models\User;
use App\Models\LoaiAff;

class HomeController extends Controller
{
    public function showaff()
    {
        // Lấy tất cả category đang hoạt động
        $categories = Category::where('status', 1)->get();

        return view('home', compact('categories'));
    }
    public function sanphamaff()
    {
        // Lấy tất cả category đang hoạt động
        $categories = Category::where('status', 1)->get();

        return view('pages.affpage.afflist', compact('categories'));
    }

    public function sanphamaff_tiktok(Request $request)
    {
        // Nếu là request lấy suggestion (autocomplete)
        if ($request->has('suggest')) {
            $kw = trim(mb_strtolower($request->get('q', '')));
            $history = [];
            $fuzzy_keywords = [];
            $products = [];
            // Lấy lịch sử tìm kiếm gần nhất của user (hoặc theo IP nếu chưa đăng nhập)
            $history = SearchKeyword::where('user_id', Auth::id())
                ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
            if ($kw) {
                // Từ khóa gợi ý gần đúng
                $fuzzy_keywords = SearchKeyword::where('keyword', 'like', "%$kw%")
                    ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
                // Gợi ý sản phẩm: tìm theo tên, slug, mô tả
                $products = ProductAff::where('product_type_id', 1)
                    ->where('status', 1)
                    ->where(function ($q) use ($kw) {
                        $q->where('name', 'like', "%$kw%")
                            ->orWhere('short_description', 'like', "%$kw%")
                            ->orWhere('full_description', 'like', "%$kw%")
                            ->orWhere('slug', 'like', "%$kw%")
                        ;
                    })
                    ->orderByDesc('click')
                    ->limit(8)
                    ->get(['id', 'name', 'short_description', 'main_image', 'price', 'commission_rate', 'click', 'view', 'slug']);
            }
            return response()->json([
                'history' => $history,
                'fuzzy_keywords' => $fuzzy_keywords,
                'products' => $products
            ]);
        } {
            $top10Products = ProductAff::orderBy('click', 'desc')->take(10)->get();
            // Lấy loại TikTok (id = 1)
            $tiktokType = LoaiAff::find(1);

            // Query sản phẩm TikTok
            $query = ProductAff::where('product_type_id', 1)
                ->where('status', 1);

            // Lấy các danh mục thuộc TikTok
            $categories = Category::where('product_type_id', 1)
                ->where('status', 1)
                ->get();

            // Lọc theo category nếu có (sản phẩm có thể thuộc nhiều danh mục)
            $selectedCategory = null;
            if ($request->has('category') && $request->category) {
                $selectedCategory = (int)$request->category;
                $query->whereJsonContains('categories', (string)$selectedCategory);
            }

            // Lọc theo mức giá nếu có
            if ($request->has('price') && $request->price) {
                $priceRange = explode('-', $request->price);
                if (count($priceRange) == 2) {
                    $query->whereBetween('price', [$priceRange[0], $priceRange[1]]);
                } elseif ($request->price == '1000000+') {
                    $query->where('price', '>=', 1000000);
                }
            }

            // Lọc theo hoa hồng nếu có
            if ($request->has('commission') && is_array($request->commission) && count($request->commission)) {
                $commissions = $request->commission;
                $query->where(function ($q) use ($commissions) {
                    foreach ($commissions as $commission) {
                        if ($commission == '25+') {
                            $q->orWhere('commission_rate', '>=', 25);
                        } else {
                            $range = explode('-', $commission);
                            if (count($range) == 2) {
                                $q->orWhereBetween('commission_rate', [$range[0], $range[1]]);
                            }
                        }
                    }
                });
            }

            // Xử lý tìm kiếm sản phẩm
            $search = $request->get('search', null);
            if ($search) {
                // Chuẩn hóa từ khóa
                $normalized = trim(mb_strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', '', $search)));
                // Lưu từ khóa vào DB (nếu khác rỗng)
                if ($normalized) {
                    SearchKeyword::create([
                        'keyword' => $normalized,
                        'user_id' => Auth::id(),
                    ]);
                }
                // Lọc sản phẩm theo từ khóa
                $query->where(function ($q) use ($normalized) {
                    $q->where('name', 'like', "%$normalized%")
                        ->orWhere('short_description', 'like', "%$normalized%")
                        ->orWhere('full_description', 'like', "%$normalized%")
                        ->orWhere('slug', 'like', "%$normalized%")
                    ;
                });
            }

            // Sắp xếp
            $sort = $request->get('sort', 'click_desc');
            switch ($sort) {
                case 'click_desc':
                    $query->orderBy('click', 'desc');
                    break;
                case 'commission_desc':
                    $query->orderBy('commission_rate', 'desc');
                    break;
                case 'view_desc':
                    $query->orderBy('view', 'desc');
                    break;
                case 'view_day':
                    $query->whereDate('updated_at', now()->toDateString())->orderBy('view', 'desc');
                    break;
                case 'view_week':
                    $query->where('updated_at', '>=', now()->startOfWeek())->orderBy('view', 'desc');
                    break;
                case 'view_month':
                    $query->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year)->orderBy('view', 'desc');
                    break;
                case 'click_day':
                    $query->whereDate('updated_at', now()->toDateString())->orderBy('click', 'desc');
                    break;
                case 'click_week':
                    $query->where('updated_at', '>=', now()->startOfWeek())->orderBy('click', 'desc');
                    break;
                case 'click_month':
                    $query->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year)->orderBy('click', 'desc');
                    break;
                case 'created_day':
                    $query->whereDate('created_at', now()->toDateString())->orderBy('created_at', 'desc');
                    break;
                case 'created_week':
                    $query->where('created_at', '>=', now()->startOfWeek())->orderBy('created_at', 'desc');
                    break;
                case 'created_month':
                    $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->orderBy('created_at', 'desc');
                    break;
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'created_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
            }

            // Lấy 10 sản phẩm hot nhất
            $hotProducts = ProductAff::where('product_type_id', 1)
                ->where('status', 1)
                ->orderBy('click', 'desc')
                ->limit(10)
                ->get();

            // Phân trang
            $products = $query->paginate(40);

            // Nếu là AJAX request, trả về HTML sản phẩm, category đang chọn, 3 từ khóa gần nhất
            if ($request->ajax()) {
                $html = '';
                foreach ($products as $product) {
                    $html .= view('partials.product-card', ['product' => $product, 'categories' => $categories])->render();
                }
                // Render lại phân trang giữ filter
                $pagination = $products->appends($request->except('page'))->links('pagination::bootstrap-4')->render();
                // Lấy 3 từ khóa gần nhất của user
                $keywords = SearchKeyword::where('user_id', Auth::id())
                    ->orderByDesc('created_at')->limit(3)->pluck('keyword')->toArray();
                return response()->json([
                    'html' => $html . $pagination,
                    'selectedCategory' => $selectedCategory,
                    'keywords' => $keywords
                ]);
            }

            // Lấy lịch sử và gợi ý từ khóa cho view (nếu có tìm kiếm)
            $history = SearchKeyword::where('user_id', Auth::id())
                ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
            $fuzzy_keywords = [];
            if ($search) {
                $fuzzy_keywords = SearchKeyword::where('keyword', 'like', "%$search%")
                    ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
            }
            return view('pages.affpage.producttiktok', compact('products', 'hotProducts', 'categories', 'tiktokType', 'selectedCategory', 'history', 'fuzzy_keywords', 'top10Products'));
        }
    }

    public function updateClick($id)
    {
        $product = ProductAff::find($id);
        if ($product) {
            $product->increment('click');
            return response()->json(['success' => true, 'click' => $product->click]);
        }
        return response()->json(['success' => false], 404);
    }
    public function productdetail($slug)
    {
        $product = ProductAff::where('slug', $slug)->first();
        if ($product) {
            // Cập nhật lượt xem
            $product->increment('view');

            // Lấy các danh mục của sản phẩm (mảng id)
            $productCategories = is_array($product->categories) ? $product->categories : json_decode($product->categories, true);
            if (!is_array($productCategories)) $productCategories = [];

            // Lấy 30 sản phẩm liên quan cùng danh mục (chỉ cần trùng 1 danh mục), loại trừ chính nó
            $relatedQuery = ProductAff::where('status', 1)
                ->where('id', '!=', $product->id)
                ->where(function ($q) use ($productCategories) {
                    foreach ($productCategories as $catId) {
                        $q->orWhereJsonContains('categories', (string)$catId);
                    }
                })
                ->orderByDesc('view')
                ->orderByDesc('click');

            $relatedProducts = $relatedQuery->paginate(30);

            // Lấy danh sách category để hiển thị tên danh mục
            $categories = Category::where('product_type_id', 1)->where('status', 1)->get();

            // Lấy số điện thoại chủ shop (nếu có)
            $shop = $product->user;
            $shopPhone = $shop && $shop->lien_he_tiktok ? $shop->lien_he_tiktok : 'Chưa cập nhật';

            return view('pages.affpage.affdetail', compact('product', 'relatedProducts', 'categories', 'shopPhone'));
        }
        return redirect()->route('home')->withErrors(['Product not found']);
    }

    public function sanphamaff_shoppe(Request $request)
    {
        // Nếu là request lấy suggestion (autocomplete)
        if ($request->has('suggest')) {
            $kw = trim(mb_strtolower($request->get('q', '')));
            $history = [];
            $fuzzy_keywords = [];
            $products = [];
            // Lấy lịch sử tìm kiếm gần nhất của user (hoặc theo IP nếu chưa đăng nhập)
            $history = SearchKeyword::where('user_id', Auth::id())
                ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
            if ($kw) {
                // Từ khóa gợi ý gần đúng
                $fuzzy_keywords = SearchKeyword::where('keyword', 'like', "%$kw%")
                    ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
                // Gợi ý sản phẩm: tìm theo tên, slug, mô tả
                $products = ProductAff::where('product_type_id', 3)
                    ->where('status', 1)
                    ->where(function ($q) use ($kw) {
                        $q->where('name', 'like', "%$kw%")
                            ->orWhere('short_description', 'like', "%$kw%")
                            ->orWhere('full_description', 'like', "%$kw%")
                            ->orWhere('slug', 'like', "%$kw%")
                        ;
                    })
                    ->orderByDesc('click')
                    ->limit(8)
                    ->get(['id', 'name', 'short_description', 'main_image', 'price', 'commission_rate', 'click', 'view', 'slug']);
            }
            return response()->json([
                'history' => $history,
                'fuzzy_keywords' => $fuzzy_keywords,
                'products' => $products
            ]);
        } {
            $top10Products = ProductAff::orderBy('click', 'desc')->take(10)->get();
            // Lấy loại TikTok (id = 3)
            $tiktokType = LoaiAff::find(3);

            // Query sản phẩm TikTok
            $query = ProductAff::where('product_type_id', 3)
                ->where('status', 1);

            // Lấy các danh mục thuộc TikTok
            $categories = Category::where('product_type_id', 3)
                ->where('status', 1)
                ->get();

            // Lọc theo category nếu có (sản phẩm có thể thuộc nhiều danh mục)
            $selectedCategory = null;
            if ($request->has('category') && $request->category) {
                $selectedCategory = (int)$request->category;
                $query->whereJsonContains('categories', (string)$selectedCategory);
            }

            // Lọc theo mức giá nếu có
            if ($request->has('price') && $request->price) {
                $priceRange = explode('-', $request->price);
                if (count($priceRange) == 2) {
                    $query->whereBetween('price', [$priceRange[0], $priceRange[1]]);
                } elseif ($request->price == '1000000+') {
                    $query->where('price', '>=', 1000000);
                }
            }

            // Lọc theo hoa hồng nếu có
            if ($request->has('commission') && is_array($request->commission) && count($request->commission)) {
                $commissions = $request->commission;
                $query->where(function ($q) use ($commissions) {
                    foreach ($commissions as $commission) {
                        if ($commission == '25+') {
                            $q->orWhere('commission_rate', '>=', 25);
                        } else {
                            $range = explode('-', $commission);
                            if (count($range) == 2) {
                                $q->orWhereBetween('commission_rate', [$range[0], $range[1]]);
                            }
                        }
                    }
                });
            }

            // Xử lý tìm kiếm sản phẩm
            $search = $request->get('search', null);
            if ($search) {
                // Chuẩn hóa từ khóa
                $normalized = trim(mb_strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', '', $search)));
                // Lưu từ khóa vào DB (nếu khác rỗng)
                if ($normalized) {
                    SearchKeyword::create([
                        'keyword' => $normalized,
                        'user_id' => Auth::id(),
                    ]);
                }
                // Lọc sản phẩm theo từ khóa
                $query->where(function ($q) use ($normalized) {
                    $q->where('name', 'like', "%$normalized%")
                        ->orWhere('short_description', 'like', "%$normalized%")
                        ->orWhere('full_description', 'like', "%$normalized%")
                        ->orWhere('slug', 'like', "%$normalized%")
                    ;
                });
            }

            // Sắp xếp
            $sort = $request->get('sort', 'click_desc');
            switch ($sort) {
                case 'click_desc':
                    $query->orderBy('click', 'desc');
                    break;
                case 'commission_desc':
                    $query->orderBy('commission_rate', 'desc');
                    break;
                case 'view_desc':
                    $query->orderBy('view', 'desc');
                    break;
                case 'view_day':
                    $query->whereDate('updated_at', now()->toDateString())->orderBy('view', 'desc');
                    break;
                case 'view_week':
                    $query->where('updated_at', '>=', now()->startOfWeek())->orderBy('view', 'desc');
                    break;
                case 'view_month':
                    $query->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year)->orderBy('view', 'desc');
                    break;
                case 'click_day':
                    $query->whereDate('updated_at', now()->toDateString())->orderBy('click', 'desc');
                    break;
                case 'click_week':
                    $query->where('updated_at', '>=', now()->startOfWeek())->orderBy('click', 'desc');
                    break;
                case 'click_month':
                    $query->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year)->orderBy('click', 'desc');
                    break;
                case 'created_day':
                    $query->whereDate('created_at', now()->toDateString())->orderBy('created_at', 'desc');
                    break;
                case 'created_week':
                    $query->where('created_at', '>=', now()->startOfWeek())->orderBy('created_at', 'desc');
                    break;
                case 'created_month':
                    $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->orderBy('created_at', 'desc');
                    break;
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'created_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
            }

            // Lấy 10 sản phẩm hot nhất
            $hotProducts = ProductAff::where('product_type_id', 3)
                ->where('status', 1)
                ->orderBy('click', 'desc')
                ->limit(10)
                ->get();

            // Phân trang
            $products = $query->paginate(40);

            // Nếu là AJAX request, trả về HTML sản phẩm, category đang chọn, 3 từ khóa gần nhất
            if ($request->ajax()) {
                $html = '';
                foreach ($products as $product) {
                    $html .= view('partials.shopaff-product-card', ['product' => $product, 'categories' => $categories])->render();
                }
                // Render lại phân trang giữ filter
                $pagination = $products->appends($request->except('page'))->links('pagination::bootstrap-4')->render();
                // Lấy 3 từ khóa gần nhất của user
                $keywords = SearchKeyword::where('user_id', Auth::id())
                    ->orderByDesc('created_at')->limit(3)->pluck('keyword')->toArray();
                return response()->json([
                    'html' => $html . $pagination,
                    'selectedCategory' => $selectedCategory,
                    'keywords' => $keywords
                ]);
            }

            // Lấy lịch sử và gợi ý từ khóa cho view (nếu có tìm kiếm)
            $history = SearchKeyword::where('user_id', Auth::id())
                ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
            $fuzzy_keywords = [];
            if ($search) {
                $fuzzy_keywords = SearchKeyword::where('keyword', 'like', "%$search%")
                    ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
            }
            return view('pages.affpage.productshope', compact('products', 'hotProducts', 'categories', 'tiktokType', 'selectedCategory', 'history', 'fuzzy_keywords', 'top10Products'));
        }
    }
     public function productdetailshoppe($slug)
    {
        $product = ProductAff::where('slug', $slug)->first();
        if ($product) {
            // Cập nhật lượt xem
            $product->increment('view');

            // Lấy các danh mục của sản phẩm (mảng id)
            $productCategories = is_array($product->categories) ? $product->categories : json_decode($product->categories, true);
            if (!is_array($productCategories)) $productCategories = [];

            // Lấy 30 sản phẩm liên quan cùng danh mục (chỉ cần trùng 1 danh mục), loại trừ chính nó
            $relatedQuery = ProductAff::where('status', 1)
                ->where('id', '!=', $product->id)
                ->where(function ($q) use ($productCategories) {
                    foreach ($productCategories as $catId) {
                        $q->orWhereJsonContains('categories', (string)$catId);
                    }
                })
                ->orderByDesc('view')
                ->orderByDesc('click');

            $relatedProducts = $relatedQuery->paginate(30);

            // Lấy danh sách category để hiển thị tên danh mục
            $categories = Category::where('product_type_id', 3)->where('status', 1)->get();

            // Lấy số điện thoại chủ shop (nếu có)
            $shop = $product->user;
            $shopPhone = $shop && $shop->lien_he_shoppe ? $shop->lien_he_shoppe : 'Chưa cập nhật';

            return view('pages.affpage.affdetail', compact('product', 'relatedProducts', 'categories', 'shopPhone'));
        }
        return redirect()->route('home')->withErrors(['Product not found']);
    }
  
}
