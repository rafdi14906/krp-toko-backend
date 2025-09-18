<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([BaseObserver::class])]
class Supplier extends Model
{
    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
