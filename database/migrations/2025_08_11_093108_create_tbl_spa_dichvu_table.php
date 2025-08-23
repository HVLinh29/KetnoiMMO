<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tbl_spa_dichvu', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('spa_id');
            $table->unsignedBigInteger('dichvu_id');
            $table->timestamps();

            $table->foreign('spa_id')->references('id')->on('tbl_spa')->onDelete('cascade');
            $table->foreign('dichvu_id')->references('id')->on('tbl_dichvuspa')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_spa_dichvu');
    }
};

