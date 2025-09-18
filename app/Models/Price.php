<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([BaseObserver::class])]
class Price extends Model
{
    protected $fillable = [
        'item_id',
        'cost_price',
        'sell_price',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'cost_price' => 'integer',
        'sell_price' => 'integer',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
