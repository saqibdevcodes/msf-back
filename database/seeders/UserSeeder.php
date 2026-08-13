<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('roles') || ! Schema::hasTable('users')) {
            return;
        }

        $adminRoleId = DB::table('roles')->where('name', 'ADMIN')->value('id');
        $shopperRoleId = DB::table('roles')->where('name', 'SHOPPER')->value('id');

        if (! $adminRoleId || ! $shopperRoleId) {
            return;
        }

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@example.com'],
            [
                'id' => (string) Str::uuid(),
                'first_name' => 'System',
                'last_name' => 'Admin',
                'password' => Hash::make('password'),
                'phone' => '+1000000000',
                'status' => 'ACTIVE',
                'role_id' => $adminRoleId,
                'created_at' => now(),
            ]
        );



        DB::table('users')->updateOrInsert(
            ['email' => 'shopper@example.com'],
            [
                'id' => (string) Str::uuid(),
                'first_name' => 'Default',
                'last_name' => 'Shopper',
                'password' => Hash::make('password'),
                'phone' => '+1000000001',
                'status' => 'ACTIVE',
                'role_id' => $shopperRoleId,
                'created_at' => now(),
            ]
        );
    }
}
