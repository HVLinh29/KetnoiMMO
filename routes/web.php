<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserSpaController;
use App\Http\Controllers\UserAffController;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\DichVuSpaController;
use App\Http\Controllers\SpaController;
use App\Http\Controllers\LoaiAffController;
use App\Http\Controllers\CategoryAffController;
use App\Http\Controllers\CategoryPostController;
use App\Http\Controllers\DailyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductAffController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ThongtinController;
use App\Http\Controllers\ShopController;


// impersonate user
Route::get('/impersonate/{id}', [RegisterController::class, 'impersonate'])
    ->name('admin.impersonate')
    ->middleware('auth');

// stop impersonate
Route::get('/stop-impersonate', [RegisterController::class, 'stopImpersonate'])
    ->name('admin.stopImpersonate')
    ->middleware('auth');
//trangchuaff
Route::get('/', [HomeController::class, 'showaff'])->name('home');
Route::get('/san-pham', [HomeController::class, 'sanphamaff'])->name('home.sanpham');

//cap nhật copy tiktok
Route::post('/product-aff/click/{id}', [HomeController::class, 'updateClick']);
Route::prefix('bai-viet')->name('post.')->group(function () {
    Route::get('/', [PostController::class, 'posthome'])->name('home');
    Route::get('/{slug}', [PostController::class, 'postdetail'])->name('detail');
});


//sanphamtiktok
Route::get('/san-pham-tiktok', [HomeController::class, 'sanphamaff_tiktok'])->name('home.sanpham.tiktok');
Route::get('/san-pham-tiktok/{slug}', [HomeController::class, 'productdetail'])->name('product.detail');
Route::get('/gian-hang-shop-tiktok/{id}', [ShopController::class, 'shopDetail'])->name('shop.detail');
// san pham shoppe
Route::get('/san-pham-shoppe', [HomeController::class, 'sanphamaff_shoppe'])->name('home.sanpham.shoppe');
Route::get('/san-pham-shoppe/{slug}', [HomeController::class, 'productdetailshoppe'])->name('product.detail.shoppe');
Route::get('/gian-hang-shop-shoppe/{id}', [ShopController::class, 'shopDetailShoppe'])->name('shop.detail.shoppe');

// dai ly
Route::get('/san-pham-dai-ly', [DailyController::class, 'sanphamaff_dai_ly'])->name('home.sanpham.dai_ly');
Route::get('/san-pham-dai-ly/{slug}', [DailyController::class, 'productdetaildai_ly'])->name('product.detail.dai_ly');
Route::get('/gian-hang-shop-dai-ly/{id}', [DailyController::class, 'shopDetailDaiLy'])->name('shop.detail.dai_ly');


//thong tin
Route::get('/ve-chung-toi', [ThongtinController::class, 'about'])->name('home.about');
Route::get('/dieu-khoan-su-dung', [ThongtinController::class, 'dieukhoansudung'])->name('home.dieukhoansudung');
Route::get('/chinh-sach-bao-mat', [ThongtinController::class, 'chinhSachBaoMat'])->name('home.chinhSachBaoMat');
Route::get('/chinh-sach-doi-tac', [ThongtinController::class, 'chinhSachDoiTac'])->name('home.chinhSachDoiTac');
Route::get('/hoi-dap-faq', [ThongtinController::class, 'hoiDapFaq'])->name('home.hoiDapFaq');
//admin
Route::middleware(['auth', CheckRole::class . ':1'])->group(function () {
    //admin
    Route::get('/admin', [RegisterController::class, 'index'])->name('admin.main');
    //taikhoanspa
    Route::get('/admin/tai-khoan-spa', [UserSpaController::class, 'index'])->name('admin.taikhoanspa');
    Route::post('/admin/tai-khoan-spa/{id}/status', [UserSpaController::class, 'updateStatus'])->name('admin.taikhoanspa.updateStatus');
    Route::delete('/admin/tai-khoan-spa/{id}', [UserSpaController::class, 'destroy'])->name('admin.taikhoanspa.destroy');
    Route::get('/admin/tai-khoan-spa/search', [UserSpaController::class, 'search'])->name('admin.taikhoanspa.search');
    //taikhoan aff
    Route::get('/admin/tai-khoan-aff', [UserAffController::class, 'index'])->name('admin.taikhoanaff');
    Route::post('/admin/tai-khoan-aff/{id}/status', [UserAffController::class, 'updateStatus'])->name('admin.taikhoanaff.updateStatus');
    Route::delete('/admin/tai-khoan-aff/{id}', [UserAffController::class, 'destroy'])->name('admin.taikhoanaff.destroy');
    Route::get('/admin/tai-khoan-aff/search', [UserAffController::class, 'search'])->name('admin.taikhoanaff.search');

    // Loại aff
    Route::get('/admin/loaiaff', [LoaiAffController::class, 'loaiaff'])->name('admin.loaiaff');
    Route::get('/admin/loaiaff/create', [LoaiAffController::class, 'create'])->name('admin.loaiaff.create');
    Route::post('/admin/loaiaff/store', [LoaiAffController::class, 'store'])->name('admin.loaiaff.store');
    Route::get('/admin/loaiaff/{id}/edit', [LoaiAffController::class, 'edit'])->name('admin.loaiaff.edit'); // Form sửa
    Route::put('/admin/loaiaff/{id}', [LoaiAffController::class, 'update'])->name('admin.loaiaff.update'); // Cập nhật
    Route::delete('/admin/loaiaff/{id}', [LoaiAffController::class, 'destroy'])->name('admin.loaiaff.destroy');

    // danh mục aff
    Route::get('/admin/categoryaff', [CategoryAffController::class, 'categoryaff'])->name('admin.categoryaff');
    Route::get('/admin/categoryaff/create', [CategoryAffController::class, 'create'])->name('admin.categoryaff.create');
    Route::post('/admin/categoryaff/store', [CategoryAffController::class, 'store'])->name('admin.categoryaff.store');
    Route::get('/admin/categoryaff/{id}/edit', [CategoryAffController::class, 'edit'])->name('admin.categoryaff.edit'); // Form sửa
    Route::put('/admin/categoryaff/{id}', [CategoryAffController::class, 'update'])->name('admin.categoryaff.update'); // Cập nhật
    Route::delete('/admin/categoryaff/{id}', [CategoryAffController::class, 'destroy'])->name('admin.categoryaff.destroy');
    Route::get('/admin/categoryaff/search', [CategoryAffController::class, 'searchCategoryAff'])->name('admin.categoryaff.search');

    //seo
    Route::get('/admin/seo', [SeoController::class, 'index'])->name('admin.seo');
    Route::get('/admin/seo/create', [SeoController::class, 'create'])->name('admin.seo.create');
    Route::post('/admin/seo/store', [SeoController::class, 'store'])->name('admin.seo.store');
    Route::get('/admin/seo/{id}/edit', [SeoController::class, 'edit'])->name('admin.seo.edit'); // Form sửa
    Route::put('/admin/seo/{id}', [SeoController::class, 'update'])->name('admin.seo.update'); // Cập nhật
    Route::delete('/admin/seo/{id}', [SeoController::class, 'destroy'])->name('admin.seo.destroy');
    Route::get('/admin/seo/search', [SeoController::class, 'searchSeo'])->name('admin.seo.search');
    //danh mục bài viết
    Route::get('/admin/category-post', [CategoryPostController::class, 'index'])->name('admin.category-post');
    Route::get('/admin/category-post/create', [CategoryPostController::class, 'create'])->name('admin.category-post.create');
    Route::post('/admin/category-post/store', [CategoryPostController::class, 'store'])->name('admin.category-post.store');
    Route::get('/admin/category-post/{id}/edit', [CategoryPostController::class, 'edit'])->name('admin.category-post.edit'); // Form sửa
    Route::put('/admin/category-post/{id}', [CategoryPostController::class, 'update'])->name('admin.category-post.update'); // Cập nhật
    Route::delete('/admin/category-post/{id}', [CategoryPostController::class, 'destroy'])->name('admin.category-post.destroy');
    Route::get('/admin/category-post/search', [CategoryPostController::class, 'search'])->name('admin.category-post.search');

    //bai viet
    Route::get('/admin/post', [PostController::class, 'index'])->name('admin.post');
    Route::get('/admin/post/create', [PostController::class, 'create'])->name('admin.post.create');
    Route::post('/admin/post/store', [PostController::class, 'store'])->name('admin.post.store');
    Route::get('/admin/post/{id}/edit', [PostController::class, 'edit'])->name('admin.post.edit'); // Form sửa
    Route::put('/admin/post/{id}', [PostController::class, 'update'])->name('admin.post.update'); // Cập nhật
    Route::delete('/admin/post/{id}', [PostController::class, 'destroy'])->name('admin.post.destroy');
    Route::get('/admin/post/search', [PostController::class, 'search'])->name('admin.post.search');



    //thongtin
    Route::get('/admin/thongtin', [ThongtinController::class, 'index'])->name('admin.thongtin');
    Route::get('/admin/thongtin/create', [ThongtinController::class, 'create'])->name('admin.thongtin.create');
    Route::post('/admin/thongtin/store', [ThongtinController::class, 'store'])->name('admin.thongtin.store');
    Route::get('/admin/thongtin/{id}/edit', [ThongtinController::class, 'edit'])->name('admin.thongtin.edit'); // Form sửa
    Route::put('/admin/thongtin/{id}', [ThongtinController::class, 'update'])->name('admin.thongtin.update'); // Cập nhật
    Route::delete('/admin/thongtin/{id}', [ThongtinController::class, 'destroy'])->name('admin.thongtin.destroy');
});


//taikhoanspa
Route::middleware(['auth', CheckRole::class . ':2'])->group(function () {
    // Route::get('/adminspa', function () {
    //     return view('admin.main_spa');
    // })->name('adminspa.main');
    Route::get('adminspa', [DichVuSpaController::class, 'indexspa'])->name('adminspa.main');
    Route::get('/spa/allbooking', [DichVuSpaController::class, 'indexspa'])->name('spa.index');

    Route::get('/spa/allbooking', function () {
        return view('admin.spa.allbooking');
    });


    Route::get('/spa/taikhoan', [DichVuSpaController::class, 'show'])->name('spa.taikhoan');
    Route::get('/spa/alldichvu', [DichVuSpaController::class, 'index'])->name('dichvu.index');
    //allspa
    Route::get('/spa/allspa', [DichVuSpaController::class, 'showspa'])->name('adminspa.showuspa');
    //thêm spa
    Route::get('/spa/addspa', [SpaController::class, 'create'])->name('adminspa.addspa');
    Route::post('/spa/store', [SpaController::class, 'store'])->name('adminspa.store');

    Route::get('dichvu/create', [DichVuSpaController::class, 'create'])->name('dichvu.create');
    Route::post('dichvu/store', [DichVuSpaController::class, 'store'])->name('dichvu.store');
    Route::delete('/spa/dichvu/{id}', [DichVuSpaController::class, 'destroy'])->name('dichvu.destroy');
    Route::get('/spa/dichvu/unactive/{id}', [DichVuSpaController::class, 'unactive_dichvu'])->name('dichvu.unactive');
    Route::get('/spa/dichvu/active/{id}', [DichVuSpaController::class, 'active_dichvu'])->name('dichvu.active');
    Route::put('/spa/dichvu/{id}', [DichVuSpaController::class, 'update'])->name('dichvu.update');
    Route::get('/spa/dichvu/{id}/edit', [DichVuSpaController::class, 'edit'])->name('dichvu.edit');
    Route::get('/spa/alldichvu/filter', [DichVuSpaController::class, 'filter'])->name('dichvu.filter');
    Route::post('/admin/change-password', [DichVuSpaController::class, 'changePassword'])->name('admin.change-password');
    Route::get('/profile/edit', [DichVuSpaController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update', [DichVuSpaController::class, 'updateProfile'])->name('profile.update');
    Route::post('/adminspa', [DichVuSpaController::class, 'showuser'])->name('adminspa.showuser');
});

//taikhoan aff
Route::middleware(['auth', CheckRole::class . ':4'])->group(function () {

    Route::get('/adminaff', [ProductAffController::class, 'indexaff'])->name('admin.allaff');
    //productaff
    Route::get('/adminaff/allproducts', [ProductAffController::class, 'index'])->name('admin.allproducts');
    Route::get('/adminaff/allproductstiktok', [ProductAffController::class, 'indextiktok'])->name('admin.allproductstiktok');
    Route::get('/adminaff/allproductsshopee', [ProductAffController::class, 'indexshoppe'])->name('admin.allproductsshopee');
    Route::get('/adminaff/allproductsdaily', [ProductAffController::class, 'indexdaily'])->name('admin.allproductsdaily');
    Route::get('/adminaff/addproducts', [ProductAffController::class, 'create'])->name('admin.addproducts');
    Route::post('/adminaff/addproducts/store', [ProductAffController::class, 'store'])->name('admin.storeproducts');
    // Thêm vào web.php

    Route::get('/adminaff/get-categories-by-type', [ProductAffController::class, 'getCategoriesByType'])->name('admin.getCategoriesByType');
    // loc tim kiem
    Route::get('/admin/products/filter', [ProductAffController::class, 'filter'])->name('admin.products.filter');

    // Thêm vào group route admin
    Route::get('/adminaff/editproduct/{id}', [ProductAffController::class, 'edit'])->name('admin.editproduct');
    Route::put('/adminaff/updateproduct/{id}', [ProductAffController::class, 'update'])->name('admin.updateproduct');
    Route::get('/admin/get-categories/{productTypeId}', [ProductAffController::class, 'getCategories'])->name('admin.getCategories');
    // Route::get('/categories-by-type/{typeId}', [ProductAffController::class, 'getCategoriesByType']);

    //chi tiet san pham
    Route::get('/product-detail/{id}', [ProductAffController::class, 'getProductDetail']);

    //xoa
    Route::delete('/adminaff/deleteproduct/{id}', [ProductAffController::class, 'destroy'])->name('admin.deleteproduct');

    //taikhoanaff
    Route::get('/adminaff/account_aff', [ProductAffController::class, 'account_aff'])->name('admin.account_aff');
    Route::get('/adminaff/account_aff/edit', [ProductAffController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update', [ProductAffController::class, 'updateProfile'])->name('profile.update');
    Route::post('/admin/change-password', [ProductAffController::class, 'changePassword'])->name('admin.change-password');

    //ẩn hiện sản phẩm
    Route::get('/unactive-product/{id}', [ProductAffController::class, 'unactive_product'])->name('product.unactive');
    Route::get('/active-product/{id}', [ProductAffController::class, 'active_product'])->name('product.active');
});

//dangki
Route::get('/sign', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/sign', [RegisterController::class, 'register'])->name('register');
//dangnhap
Route::get('/login', [RegisterController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [RegisterController::class, 'login'])->name('login.process');

Route::post('/logoutaff', [ProductAffController::class, 'logout'])->name('logoutaff');
Route::post('/logoutadmin', [ProductAffController::class, 'logout'])->name('logoutadmin');
