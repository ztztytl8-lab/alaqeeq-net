<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'distributor_id',
        'card_type_id',
        'quantity',
        'unit_price',
        'total_amount',
        'invoice_number',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // علاقة البقالة
    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }

    // علاقة نوع الكرت
    public function cardType()
    {
        return $this->belongsTo(CardType::class);
    }

    // توليد رقم فاتورة فريد
    public static function generateInvoiceNumber()
    {
        $lastSale = self::orderBy('id', 'desc')->first();
        $lastNumber = $lastSale ? intval(substr($lastSale->invoice_number, -6)) : 0;
        $newNumber = str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        return 'INV-' . date('Ymd') . '-' . $newNumber;
    }
}