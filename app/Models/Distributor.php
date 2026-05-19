<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'area',
        'phone',
        'debt',
    ];

    // علاقة المدفوعات
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // إضافة دين
    public function addDebt($amount)
    {
        $this->debt += $amount;
        $this->save();
    }

    // خصم دين
    public function removeDebt($amount)
    {
        $this->debt -= $amount;
        $this->save();
    }
}