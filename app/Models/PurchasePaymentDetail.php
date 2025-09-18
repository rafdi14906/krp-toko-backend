<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchasePaymentDetail extends Model
{
    protected $fillable = [
        'purchase_payment_id',
        'purchase_order_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    /**
     *
     * @return BelongsTo<PurchasePayment, PurchasePaymentDetail>
     */
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchasePayment::class);
    }
}
