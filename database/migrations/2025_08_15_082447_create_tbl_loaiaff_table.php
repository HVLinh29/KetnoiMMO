<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_loaiaff', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255); // Tên loại sản phẩm
            $table->text('description')->nullable(); // Mô tả
            $table->integer('so_san_pham')->default(0); // Số sản phẩm
            $table->boolean('status')->default(1); // 1 = hoạt động, 0 = tạm dừng
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_loaiaff');
    }
};
