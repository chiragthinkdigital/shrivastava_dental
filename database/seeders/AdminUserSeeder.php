<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => config('admin.email')],
            [
                'name' => 'Clinic Admin',
                'password' => config('admin.password'),
            ],
        );

        $user->forceFill(['is_admin' => true])->save();
    }
}
