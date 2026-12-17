<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('name', 'lucas1')->where('is_admin', true)->first();

        if ($admin) {
            $admin->update(['password' => '123456']);
        } else {
            User::create([
                'name' => 'lucas1',
                'password' => '123456',
                'is_admin' => true,
            ]);
        }
    }
}
