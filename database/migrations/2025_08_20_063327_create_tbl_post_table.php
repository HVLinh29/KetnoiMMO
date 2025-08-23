<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tbl_post', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('category_id')->constrained('tbl_category_post')->onDelete('cascade'); 
            // liên kết với tbl_category_post, nếu danh mục bị xóa thì xóa luôn bài viết
            
            $table->string('name'); // tên bài viết
            $table->string('slug')->unique(); // slug duy nhất
            $table->string('short_description')->nullable(); // mô tả ngắn
            $table->longText('description')->nullable(); // mô tả dài, text vô hạn ký tự
            $table->string('image')->nullable(); // ảnh
            $table->tinyInteger('status')->default(1); // 1 = hoạt động, 0 = ẩn
            
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbl_post');
    }
};
