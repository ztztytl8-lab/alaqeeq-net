<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'distributor_id',
        'amount',
        'remaining_debt',
        'payment_method',
        'receipt_number',
        'notes',
    ];

    // علاقة البقالة
    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }

    // توليد رقم إيصال فريد
    public static function generateReceiptNumber()
    {
        $lastPayment = self::orderBy('id', 'desc')->first();
        $lastNumber = $lastPayment ? intval(substr($lastPayment->receipt_number, -6)) : 0;
        $newNumber = str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        return 'REC-' . date('Ymd') . '-' . $newNumber;
    }
}