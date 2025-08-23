<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblProductsAffTable extends Migration
{
    public function up()
    {
        Schema::create('tbl_products_aff', function (Blueprint $table) {
            $table->id();

            // Thông tin cơ bản
            $table->string('name'); // Tên sản phẩm
            $table->string('slug')->unique();
            $table->unsignedBigInteger('product_type_id'); // Loại sản phẩm (LoaiAff)
            $table->json('categories')->nullable(); // Danh mục (nhiều category, dạng JSON)
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();

            // Giá & Hoa hồng
            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('commission_rate', 5, 2)->default(0);

            // Link sản phẩm
            $table->string('url');

            // Media
            $table->string('main_image')->nullable(); // Ảnh chính
            $table->json('gallery_images')->nullable(); // Gallery ảnh
            $table->string('main_video')->nullable(); // Video chính
            $table->json('gallery_videos')->nullable(); // Gallery video

            // Cài đặt
            $table->boolean('status')->default(1); // 1: hoạt động, 0: tạm dừng

            // Người đăng
            $table->unsignedBigInteger('user_id'); // user nào đăng
            $table->timestamps();

            // Khóa ngoại
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_type_id')->references('id')->on('tbl_loaiaff')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbl_products_aff');
    }
}
