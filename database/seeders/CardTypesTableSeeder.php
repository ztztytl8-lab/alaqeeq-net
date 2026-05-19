<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CardType;

class CardTypesTableSeeder extends Seeder
{
    public function run(): void
    {
        $cards = [
            ['name' => 'كرت 100', 'purchase_price' => 75, 'selling_price' => 80, 'stock' => 50],
            ['name' => 'كرت 200', 'purchase_price' => 150, 'selling_price' => 160, 'stock' => 40],
            ['name' => 'كرت 250', 'purchase_price' => 190, 'selling_price' => 210, 'stock' => 30],
            ['name' => 'كرت 500', 'purchase_price' => 400, 'selling_price' => 450, 'stock' => 20],
        ];
        
        foreach ($cards as $card) {
            CardType::create($card);
        }
        
        $this->command->info('✅ تم إضافة 4 أنواع من الكروت');
    }
}