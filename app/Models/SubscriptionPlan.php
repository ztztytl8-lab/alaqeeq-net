<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'duration', 'days', 'price', 'speed', 'description', 'is_active'
    ];

    public function customerSubscriptions()
    {
        return $this->hasMany(CustomerSubscription::class);
    }
}