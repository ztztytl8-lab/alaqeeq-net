<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'address', 'identity_number', 'router_mac', 'ip_address', 'balance', 'is_active'
    ];

    public function subscriptions()
    {
        return $this->hasMany(CustomerSubscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(CustomerSubscription::class)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->latest();
    }
}