<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 'subscription_plan_id', 'start_date', 'end_date',
        'paid_amount', 'payment_method', 'status', 'invoice_number', 'notes'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public static function generateInvoiceNumber()
    {
        $last = self::orderBy('id', 'desc')->first();
        $lastNumber = $last ? intval(substr($last->invoice_number, -6)) : 0;
        $newNumber = str_pad($lastNumber + 1, 6, '0', STR_PAD_LEFT);
        return 'SUB-' . date('Ymd') . '-' . $newNumber;
    }

    public function isExpired()
    {
        return $this->end_date < now();
    }

    public function daysRemaining()
    {
        if ($this->isExpired()) return 0;
        return now()->diffInDays($this->end_date, false);
    }
}