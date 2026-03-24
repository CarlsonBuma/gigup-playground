<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserAccess;
use App\Enums\AccessTokens;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// php artisan db:seed --class=UserSeeder
class UserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name'              => 'Owner',
                'email_verified_at' => now(),
                'password'          => Hash::make('admin'),
            ]
        );

        UserAccess::grantAccess(
            userId: $admin->id,
            accessToken: AccessTokens::ADMIN->value,
            quantity: AccessTokens::ADMIN->config()['access_quantity'],
            storageLimitGB: AccessTokens::ADMIN->config()['storage_limit_gb'],
            message: 'user.seeder',
            status: 'access.granted'
        );
    }
}
