<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // التأكد من أن الجدول فارغ قبل الإضافة
        DB::table('users')->truncate();
        
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('12345678'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'assistant',
                'password' => Hash::make('12345678'),
                'role' => 'assistant',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
        
        $this->command->info('✅ تم إضافة حسابين: admin و assistant');
    }
}