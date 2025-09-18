<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy([BaseObserver::class])]
class ItemBatch extends Model
{
    protected $fillable = [
        'item_id',
        'batch_number',
        'batch_date',
        'quantity',
        'cost_per_unit',
        'source_type',
        'source_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'quantity' => 'float',
        'cost_per_unit' => 'integer',
    ];

    /**
     *
     * @return BelongsTo<Item, ItemBatch>
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     *
     * @return HasOne<InventoryTransaction, ItemBatch>
     */
    public function inventory(): HasOne
    {
        return $this->hasOne(InventoryTransaction::class);
    }

    /**
     *
     * @return BelongsTo<ReceiveOrderItem, ItemBatch>
     */
    public function receiveOrderItem()
    {
        return $this->belongsTo(ReceiveOrderItem::class, 'source_id', 'id');
    }
}
