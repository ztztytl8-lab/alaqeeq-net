<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributorCard extends Model
{
    use HasFactory;

    protected $table = 'distributor_cards';

    protected $fillable = [
        'distributor_id',
        'card_type_id',
        'stock',
    ];

    public function distributor()
    {
        return $this->belongsTo(Distributor::class);
    }

    public function cardType()
    {
        return $this->belongsTo(CardType::class);
    }
}