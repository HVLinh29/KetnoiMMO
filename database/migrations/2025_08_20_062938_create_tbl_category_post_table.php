<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tbl_category_post', function (Blueprint $table) {
            $table->id(); // id tự tăng
            $table->string('name'); // tên danh mục
            $table->string('slug')->unique(); // slug duy nhất
            $table->text('description')->nullable(); // mô tả, có thể null
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbl_category_post');
    }
};
