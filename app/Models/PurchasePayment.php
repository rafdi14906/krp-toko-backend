<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchasePayment extends Model
{
    protected $fillable = [
        'payment_number',
        'payment_date',
        'chart_of_account_id',
        'notes',
        'created_by',
        'updated_by',
    ];

    /**
     *
     * @return HasMany<PurchasePaymentDetail, PurchasePayment>
     */
    public function paymentDetails()
    {
        return $this->hasMany(PurchasePaymentDetail::class);
    }
}
