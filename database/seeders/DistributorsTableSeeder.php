<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distributor;

class DistributorsTableSeeder extends Seeder
{
    public function run(): void
    {
        $distributors = [
            [
                'name' => 'بقالة النور',
                'area' => 'حي الروضة',
                'phone' => '771234567',
                'debt' => 5000,
            ],
            [
                'name' => 'بقالة السلام',
                'area' => 'حي النزهة',
                'phone' => '772345678',
                'debt' => 3500,
            ],
            [
                'name' => 'سوبر ماركت الأمان',
                'area' => 'حي الوادي',
                'phone' => '773456789',
                'debt' => 8000,
            ],
        ];
        
        foreach ($distributors as $distributor) {
            Distributor::create($distributor);
        }
        
        $this->command->info('✅ تم إضافة 3 بقالات بنجاح');
    }
}