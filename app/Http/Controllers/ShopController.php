<?php

namespace App\Http\Controllers;

use App\Models\SearchKeyword;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\Category;

use App\Models\ProductAff;
use App\Models\User;
use App\Models\LoaiAff;

class ShopController extends Controller
{
    public function shopDetail($id)
    {
        $shop = User::find($id);
        if (!$shop) {
            return redirect()->route('home')->withErrors(['Shop not found']);
        }

        $request = request();

        // Nếu là request lấy suggestion (autocomplete)
        if ($request->has('suggest')) {
            $kw = trim(mb_strtolower($request->get('q', '')));
            $normalized = trim(mb_strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', '', $kw)));
            // 3 lịch sử tìm kiếm gần nhất
            $history = SearchKeyword::where('user_id', Auth::id())
                ->orderByDesc('created_at')->pluck('keyword')->unique()->take(3)->values()->toArray();
            // 5 từ khóa gợi ý gần đúng
            $fuzzy_keywords = [];
            if ($normalized) {
                $fuzzy_keywords = SearchKeyword::where('keyword', 'like', "%$normalized%")
                    ->orderByDesc('created_at')->pluck('keyword')->unique()->take(5)->values()->toArray();
            }
            // 8 sản phẩm gợi ý: ưu tiên tên gần đúng nhất, rồi lượt click giảm dần
            $products = [];
            if ($normalized) {
                $products = ProductAff::where('user_id', $shop->id)
                    ->where('product_type_id', 1)
                    ->where('status', 1)
                    ->where('name', 'like', "%$normalized%")
                    ->orderByRaw('(CASE WHEN name LIKE ? THEN 0 ELSE 1 END), click DESC', ["%$normalized%"])
                    ->limit(8)
                    ->get(['id', 'name', 'short_description', 'main_image', 'price', 'commission_rate', 'click', 'view', 'slug']);
            }
            return response()->json([
                'history' => $history,
                'fuzzy_keywords' => $fuzzy_keywords,
                'products' => $products
            ]);
        }

        // Query sản phẩm TikTok của shop (lọc đúng user và loại TikTok)
        $query = ProductAff::where('user_id', $shop->id)
            ->where('product_type_id', 1)
            ->where('status', 1);

        // Lấy các danh mục TikTok
        $categories = Category::where('product_type_id', 1)
            ->where('status', 1)
            ->get();

        // Lọc theo category nếu có
        $selectedCategory = null;
        if ($request->has('category') && $request->category) {
            $selectedCategory = (int)$request->category;
            // Sản phẩm thuộc 1 trong các danh mục (categories là mảng json, kiểu chuỗi)
            $query->whereJsonContains('categories', [(string)$selectedCategory]);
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
            $normalized = trim(mb_strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', '', $search)));
            if ($normalized) {
                SearchKeyword::create([
                    'keyword' => $normalized,
                    'user_id' => Auth::id(),
                ]);
            }
            $query->where('name', 'like', "%$normalized%");
        }

        // Sắp xếp
        $sort = $request->get('sort', 'click_desc');
        switch ($sort) {
            case 'click_desc':
                $query->orderBy('click', 'desc');
                break;
            case 'click_day':
                $query->whereDate('updated_at', now()->toDateString());
                break;
            case 'click_week':
                $query->where('updated_at', '>=', now()->startOfWeek());
                break;
            case 'click_month':
                $query->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year);
                break;
            case 'view_desc':
                $query->orderBy('view', 'desc');
                break;
            case 'view_day':
                $query->whereDate('updated_at', now()->toDateString());
                break;
            case 'view_week':
                $query->where('updated_at', '>=', now()->startOfWeek());
                break;
            case 'view_month':
                $query->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year);
                break;
            case 'commission_desc':
                $query->orderBy('commission_rate', 'desc');
                break;
            case 'created_desc':
                $query->orderBy('created_at', 'desc');
                break;
            case 'created_day':
                $query->whereDate('created_at', now()->toDateString());
                break;
            case 'created_week':
                $query->where('created_at', '>=', now()->startOfWeek());
                break;
            case 'created_month':
                $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
        }




        // Lấy 10 sản phẩm hot nhất của shop
        $hotProducts = ProductAff::where('user_id', $shop->id)
            ->where('product_type_id', 1)
            ->where('status', 1)
            ->orderBy('click', 'desc')
            ->limit(10)
            ->get();

        // Top 10 sản phẩm được lấy link nhiều nhất của shop
        $top10Products = ProductAff::where('user_id', $shop->id)
            ->where('product_type_id', 1)
            ->orderBy('click', 'desc')
            ->take(10)
            ->get();

        // Phân trang: 30 sản phẩm/trang
        $products = $query->paginate(30);

        // Lấy tổng số sản phẩm, tổng view, tổng click, tỉ lệ chuyển đổi
        $totalProducts = ProductAff::where('user_id', $shop->id)->where('product_type_id', 1)->count();
        $totalViews = ProductAff::where('user_id', $shop->id)->where('product_type_id', 1)->sum('view');
        $totalClicks = ProductAff::where('user_id', $shop->id)->where('product_type_id', 1)->sum('click');
        $ctr = $totalViews > 0 ? round($totalClicks / $totalViews * 100, 2) : 0;

        // Lấy lịch sử và gợi ý từ khóa cho view (nếu có tìm kiếm)
        $history = SearchKeyword::where('user_id', Auth::id())
            ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
        $fuzzy_keywords = [];
        if ($search) {
            $fuzzy_keywords = SearchKeyword::where('keyword', 'like', "%$search%")
                ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
        }

        // Nếu là AJAX request (lọc danh mục, filter, search, sort, phân trang)
        if ($request->ajax()) {
            $html = '';
            foreach ($products as $product) {
                $html .= view('partials.shopaff-product-card', ['product' => $product, 'categories' => $categories])->render();
            }
            // Render lại phân trang giữ filter
            $pagination = $products->appends($request->except('page'))->links('pagination::bootstrap-4')->render();
            return response()->json([
                'html' => $html . $pagination,
                'selectedCategory' => $selectedCategory,
            ]);
        }

        $shopPhone = $shop && $shop->lien_he_tiktok ? $shop->lien_he_tiktok : 'Chưa cập nhật';

        // Trả về view shopaff với đầy đủ biến cho cả shopaff và shopaff_products
        return view('pages.affpage.shopaff', compact('shop', 'products', 'categories', 'selectedCategory', 'hotProducts', 'top10Products', 'totalProducts', 'totalViews', 'totalClicks', 'ctr', 'history', 'fuzzy_keywords', 'shopPhone'));
    }
    public function shopDetailShoppe($id)
    {
        $shop = User::find($id);
        if (!$shop) {
            return redirect()->route('home')->withErrors(['Shop not found']);
        }

        $request = request();

        // Nếu là request lấy suggestion (autocomplete)
        if ($request->has('suggest')) {
            $kw = trim(mb_strtolower($request->get('q', '')));
            $normalized = trim(mb_strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', '', $kw)));
            // 3 lịch sử tìm kiếm gần nhất
            $history = SearchKeyword::where('user_id', Auth::id())
                ->orderByDesc('created_at')->pluck('keyword')->unique()->take(3)->values()->toArray();
            // 5 từ khóa gợi ý gần đúng
            $fuzzy_keywords = [];
            if ($normalized) {
                $fuzzy_keywords = SearchKeyword::where('keyword', 'like', "%$normalized%")
                    ->orderByDesc('created_at')->pluck('keyword')->unique()->take(5)->values()->toArray();
            }
            // 8 sản phẩm gợi ý: ưu tiên tên gần đúng nhất, rồi lượt click giảm dần
            $products = [];
            if ($normalized) {
                $products = ProductAff::where('user_id', $shop->id)
                    ->where('product_type_id', 3)
                    ->where('status', 1)
                    ->where('name', 'like', "%$normalized%")
                    ->orderByRaw('(CASE WHEN name LIKE ? THEN 0 ELSE 1 END), click DESC', ["%$normalized%"])
                    ->limit(8)
                    ->get(['id', 'name', 'short_description', 'main_image', 'price', 'commission_rate', 'click', 'view', 'slug']);
            }
            return response()->json([
                'history' => $history,
                'fuzzy_keywords' => $fuzzy_keywords,
                'products' => $products
            ]);
        }

        // Query sản phẩm TikTok của shop (lọc đúng user và loại TikTok)
        $query = ProductAff::where('user_id', $shop->id)
            ->where('product_type_id', 3)
            ->where('status', 1);

        // Lấy các danh mục Shoppe
        $categories = Category::where('product_type_id', 3)
            ->where('status', 1)
            ->get();

        // Lọc theo category nếu có
        $selectedCategory = null;
        if ($request->has('category') && $request->category) {
            $selectedCategory = (int)$request->category;
            // Sản phẩm thuộc 1 trong các danh mục (categories là mảng json, kiểu chuỗi)
            $query->whereJsonContains('categories', [(string)$selectedCategory]);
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
            $normalized = trim(mb_strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', '', $search)));
            if ($normalized) {
                SearchKeyword::create([
                    'keyword' => $normalized,
                    'user_id' => Auth::id(),
                ]);
            }
            $query->where('name', 'like', "%$normalized%");
        }

        // Sắp xếp
        // Sắp xếp
        $sort = $request->get('sort', 'click_desc');
        switch ($sort) {
            case 'click_desc':
                $query->orderBy('click', 'desc');
                break;
            case 'click_day':
                $query->whereDate('updated_at', now()->toDateString());
                break;
            case 'click_week':
                $query->where('updated_at', '>=', now()->startOfWeek());
                break;
            case 'click_month':
                $query->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year);
                break;
            case 'view_desc':
                $query->orderBy('view', 'desc');
                break;
            case 'view_day':
                $query->whereDate('updated_at', now()->toDateString());
                break;
            case 'view_week':
                $query->where('updated_at', '>=', now()->startOfWeek());
                break;
            case 'view_month':
                $query->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year);
                break;
            case 'commission_desc':
                $query->orderBy('commission_rate', 'desc');
                break;
            case 'created_desc':
                $query->orderBy('created_at', 'desc');
                break;
            case 'created_day':
                $query->whereDate('created_at', now()->toDateString());
                break;
            case 'created_week':
                $query->where('created_at', '>=', now()->startOfWeek());
                break;
            case 'created_month':
                $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
        }


        // Lấy 10 sản phẩm hot nhất của shop
        $hotProducts = ProductAff::where('user_id', $shop->id)
            ->where('product_type_id', 3)
            ->where('status', 1)
            ->orderBy('click', 'desc')
            ->limit(10)
            ->get();

        // Top 10 sản phẩm được lấy link nhiều nhất của shop
        $top10Products = ProductAff::where('user_id', $shop->id)
            ->where('product_type_id', 3)
            ->orderBy('click', 'desc')
            ->take(10)
            ->get();

        // Phân trang: 30 sản phẩm/trang
        $products = $query->paginate(30);

        // Lấy tổng số sản phẩm, tổng view, tổng click, tỉ lệ chuyển đổi
        $totalProducts = ProductAff::where('user_id', $shop->id)->where('product_type_id', 3)->count();
        $totalViews = ProductAff::where('user_id', $shop->id)->where('product_type_id', 3)->sum('view');
        $totalClicks = ProductAff::where('user_id', $shop->id)->where('product_type_id', 3)->sum('click');
        $ctr = $totalViews > 0 ? round($totalClicks / $totalViews * 100, 2) : 0;

        // Lấy lịch sử và gợi ý từ khóa cho view (nếu có tìm kiếm)
        $history = SearchKeyword::where('user_id', Auth::id())
            ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
        $fuzzy_keywords = [];
        if ($search) {
            $fuzzy_keywords = SearchKeyword::where('keyword', 'like', "%$search%")
                ->orderByDesc('created_at')->limit(5)->pluck('keyword')->unique()->values()->toArray();
        }

        // Nếu là AJAX request (lọc danh mục, filter, search, sort, phân trang)
        if ($request->ajax()) {
            $html = '';
            foreach ($products as $product) {
                $html .= view('partials.shopaff-product-card', ['product' => $product, 'categories' => $categories])->render();
            }
            // Render lại phân trang giữ filter
            $pagination = $products->appends($request->except('page'))->links('pagination::bootstrap-4')->render();
            return response()->json([
                'html' => $html . $pagination,
                'selectedCategory' => $selectedCategory,
            ]);
        }

        $shopPhone = $shop && $shop->lien_he_shoppe ? $shop->lien_he_shoppe : 'Chưa cập nhật';
        // Trả về view shopaff với đầy đủ biến cho cả shopaff và shopaff_products
        return view('pages.affpage.shoppeaff', compact('shop', 'products', 'categories', 'selectedCategory', 'hotProducts', 'top10Products', 'totalProducts', 'totalViews', 'totalClicks', 'ctr', 'history', 'fuzzy_keywords', 'shopPhone'));
    }
}
