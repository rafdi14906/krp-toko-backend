<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy([BaseObserver::class])]
class ReceiveOrder extends Model
{
    protected $fillable = [
        'order_number',
        'order_date',
        'purchase_order_id',
        'notes',
        'created_by',
        'updated_by',
    ];

    /**
     *
     * @return BelongsTo<PurchaseOrder, ReceiveOrder>
     */
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    /**
     *
     * @return HasMany<ReceiveOrderItem, ReceiveOrder>
     */
    public function receiveOrderItems()
    {
        return $this->hasMany(ReceiveOrderItem::class);
    }
}
