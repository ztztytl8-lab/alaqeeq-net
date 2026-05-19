<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlan;

class SubscriptionPlansTableSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['name' => 'يومي', 'duration' => 'day', 'days' => 1, 'price' => 500, 'speed' => '5 Mbps', 'description' => 'اشتراك يومي 5 ميجا'],
            ['name' => 'أسبوعي', 'duration' => 'week', 'days' => 7, 'price' => 3000, 'speed' => '10 Mbps', 'description' => 'اشتراك أسبوعي 10 ميجا'],
            ['name' => 'شهري', 'duration' => 'month', 'days' => 30, 'price' => 10000, 'speed' => '20 Mbps', 'description' => 'اشتراك شهري 20 ميجا'],
            ['name' => 'ربع سنوي', 'duration' => 'quarter', 'days' => 90, 'price' => 25000, 'speed' => '30 Mbps', 'description' => 'اشتراك ربع سنوي 30 ميجا'],
            ['name' => 'نصف سنوي', 'duration' => 'half_year', 'days' => 180, 'price' => 45000, 'speed' => '40 Mbps', 'description' => 'اشتراك نصف سنوي 40 ميجا'],
            ['name' => 'سنوي', 'duration' => 'year', 'days' => 365, 'price' => 80000, 'speed' => '50 Mbps', 'description' => 'اشتراك سنوي 50 ميجا'],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::create($plan);
        }

        $this->command->info('✅ تم إضافة 6 خطط اشتراك');
    }
}