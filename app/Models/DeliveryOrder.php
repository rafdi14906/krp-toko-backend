<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([BaseObserver::class])]
class DeliveryOrder extends Model
{
    //
}
