<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Tạo role admin nếu chưa có
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Kiểm tra user admin đã tồn tại chưa
        $adminExists = User::where('role_id', $adminRole->id)->exists();

        if (!$adminExists) {
            User::create([
                'fullname' => 'Admin chính',
                'email' => 'admin@example.com',
                'phone' => '0123456789',
                'password' => Hash::make('hoangvulinh'),
                'role_id' => $adminRole->id,
            ]);

            $this->command->info('Admin user created successfully.');
        } else {
            $this->command->info('Admin user already exists. No action taken.');
        }
    }
}
