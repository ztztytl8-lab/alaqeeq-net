<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardType extends Model
{
    use HasFactory;

    // ===== الحقول المسموح بإدخالها بشكل جماعي =====
    protected $fillable = [
        'name',
        'purchase_price',
        'selling_price',
        'stock',
    ];

    // ===== الحقول المخفية عند التحويل إلى JSON =====
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    // ===== دوال مساعدة =====
    
    // حساب هامش الربح للكرت الواحد
    public function profitMargin()
    {
        return $this->selling_price - $this->purchase_price;
    }

    // التحقق من أن المخزون منخفض
    public function isLowStock()
    {
        return $this->stock < 10;
    }

    // التحقق من أن المخزون فارغ
    public function isOutOfStock()
    {
        return $this->stock <= 0;
    }
}