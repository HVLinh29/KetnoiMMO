<?php

// database/migrations/2025_08_09_000000_create_roles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // admin, spa, dental, affiliate
            $table->string('display_name')->nullable(); // tên hiển thị
            $table->timestamps();
        });

        // Tạo dữ liệu mặc định roles
        DB::table('roles')->insert([
            ['name' => 'admin', 'display_name' => 'Quản trị viên tổng', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'spa', 'display_name' => 'Spa', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'dental', 'display_name' => 'Nha khoa', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'affiliate', 'display_name' => 'Affiliate Marketing', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('roles');
    }
};

