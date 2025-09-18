<?php

namespace App\Repositories\V1;

use App\Models\PurchasePaymentDetail;

class PurchasePaymentDetailRepository extends Repository
{
    public function __construct(PurchasePaymentDetail $purchasePaymentDetail)
    {
        $this->model = $purchasePaymentDetail;
    }
}