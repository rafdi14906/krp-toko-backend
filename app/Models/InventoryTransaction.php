<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy([BaseObserver::class])]
class InventoryTransaction extends Model
{
    protected $fillable = [
        'item_batch_id',
        'transaction_date',
        'type',
        'quantity',
        'ref_type',
        'ref_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'quantity' => 'float',
    ];

    /**
     *
     * @return BelongsTo<ItemBatch, InventoryTransaction>
     */
    public function itemBatch(): BelongsTo
    {
        return $this->belongsTo(ItemBatch::class);
    }

    public function receiveOrderItem()
    {
        return $this->belongsTo(ReceiveOrderItem::class, 'ref_id', 'id');
    }
}
