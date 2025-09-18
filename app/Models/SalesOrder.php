<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([BaseObserver::class])]
class SalesOrder extends Model
{
    protected $fillable = [
        'order_number',
        'order_date',
        'due_date',
        'supplier_id',
        'status',
        'total',
        'ppn_percentage',
        'ppn_value',
        'discount',
        'global_discount',
        'grand_total',
        'paid',
        'outstanding',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'total' => 'integer',
        'ppn_percentage' => 'float',
        'ppn_value' => 'integer',
        'discount' => 'integer',
        'global_discount' => 'integer',
        'grand_total' => 'integer',
        'paid' => 'integer',
        'outstanding' => 'integer',
    ];

    /**
     *
     * @return HasMany<SalesOrderItem, SalesOrder>
     */
    public function purchaseOrderItems()
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    /**
     *
     * @return HasMany<ReceiveOrder, SalesOrder>
     */
    public function receiveOrders()
    {
        return $this->hasMany(ReceiveOrder::class);
    }

    /**
     *
     * @return BelongsTo<Supplier, SalesOrder>
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     *
     * @param Builder $query
     * @return Builder
     */
    public function scopeOutstanding(Builder $query): Builder
    {
        return $query->whereNotIn('status', ['draft', 'closed'])
            ->where('outstanding', '>', 0);
    }
}
