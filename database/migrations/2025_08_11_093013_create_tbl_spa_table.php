<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_spa', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên spa
            $table->string('slug')->unique(); // Slug
            $table->string('address'); // Địa chỉ
            $table->text('description')->nullable(); // Mô tả
            $table->decimal('price', 15, 2); // Giá tiền
            $table->string('image')->nullable(); // Hình ảnh
            $table->string('email');
            $table->string('phone');
            $table->time('open_time'); // Giờ mở cửa
            $table->time('close_time'); // Giờ đóng cửa
            $table->string('open_day'); // Ngày mở cửa từ
            $table->string('close_day'); // Ngày đóng cửa đến
            $table->string('video')->nullable(); // Video giới thiệu
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_spa');
    }
};
