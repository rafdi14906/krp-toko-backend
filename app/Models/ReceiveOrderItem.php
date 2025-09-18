<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceiveOrderItem extends Model
{
    protected $fillable = [
        'receive_order_id',
        'purchase_order_item_id',
        'quantity',
    ];

    protected $casts = [
        'receive_order_id' => 'integer',
        'purchase_order_item_id' => 'integer',
        'quantity' => 'float',
    ];

    /**
     *
     * @return BelongsTo<ReceiveOrder, ReceiveOrderItem>
     */
    public function receiveOrder()
    {
        return $this->belongsTo(ReceiveOrder::class);
    }

    /**
     *
     * @return BelongsTo<PurchaseOrderItem, ReceiveOrderItem>
     */
    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }
}
