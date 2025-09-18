<?php

namespace App\Repositories\V1;

use App\Models\PurchasePayment;

class PurchasePaymentRepository extends Repository
{
    public function __construct(PurchasePayment $purchasePayment)
    {
        $this->model = $purchasePayment;
    }
}