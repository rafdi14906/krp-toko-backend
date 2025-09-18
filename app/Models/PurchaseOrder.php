<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy([BaseObserver::class])]
class PurchaseOrder extends Model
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
     * @return HasMany<PurchaseOrderItem, PurchaseOrder>
     */
    public function purchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    /**
     *
     * @return HasMany<ReceiveOrder, PurchaseOrder>
     */
    public function receiveOrders()
    {
        return $this->hasMany(ReceiveOrder::class);
    }

    /**
     *
     * @return BelongsTo<Supplier, PurchaseOrder>
     */
    public function contact()
    {
        return $this->belongsTo(Contact::class, 'supplier_id', 'id');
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
