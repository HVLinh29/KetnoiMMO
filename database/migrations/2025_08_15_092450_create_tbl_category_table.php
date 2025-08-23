<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_category', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên danh mục sản phẩm
            $table->string('keywords')->nullable(); // Dòng mô tả nhỏ (Smartphone, iPhone...)
            $table->text('description')->nullable(); // Mô tả chi tiết

            // Liên kết tới LoaiAff
            $table->unsignedBigInteger('product_type_id')->nullable();
            $table->foreign('product_type_id')->references('id')->on('tbl_loaiaff')->onDelete('set null');

            $table->integer('product_count')->default(0); // Số sản phẩm

            // Trạng thái: 1 = hoạt động, 0 = tạm dừng
            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_category');
    }
};
