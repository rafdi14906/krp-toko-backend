<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id',
        'item_id',
        'quantity',
        'price',
        'discount',
        'cost_per_unit',
        'total',
    ];

    protected $casts = [
        'quantity' => 'float',
        'price' => 'integer',
        'discount' => 'integer',
        'cost_per_unit' => 'integer',
        'total' => 'integer',
    ];

    /**
     *
     * @return BelongsTo<PurchaseOrder, PurchaseOrderItem>
     */
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function receiveOrderItems()
    {
        return $this->hasMany(ReceiveOrderItem::class);
    }

    /**
     *
     * @return BelongsTo<Item, PurchaseOrderItem>
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
