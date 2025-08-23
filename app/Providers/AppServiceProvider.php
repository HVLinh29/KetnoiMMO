<?php

namespace App\Providers;
use App\Models\Seo;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
     public function boot(): void
    {
        View::composer('*', function ($view) {
            // Gán admin nếu đang đăng nhập admin
        
            // SEO Meta
            $currentPath = '/' . trim(parse_url(request()->url(), PHP_URL_PATH), '/'); // Ví dụ: /tang-like-bai-viet
            $currentPath = $currentPath === '/' ? '/' : '/' . ltrim($currentPath, '/'); // Đảm bảo có dấu / đầu

            // Tìm SEO theo path hiện tại
            $seoData = Seo::where('page', $currentPath)->first();

            // Nếu không có thì fallback về trang chủ '/'
            if (!$seoData) {
                $seoData = Seo::where('page', '/')->first();
            }

            $view->with('seoData', $seoData);
        });
    }
}
