<?php

namespace App\Services\V1\Purchase\Payment;

use App\Enums\PurchaseOrder\ProgressStatus;
use App\Helpers\NumberingHelper;
use App\Models\PurchaseOrder;
use App\Models\PurchasePayment;
use App\Repositories\V1\PurchaseOrderRepository;
use App\Repositories\V1\PurchasePaymentDetailRepository;
use App\Repositories\V1\PurchasePaymentRepository;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StoreService
{
    protected PurchaseOrderRepository $purchaseOrderRepository;
    protected PurchasePaymentRepository $purchasePaymentRepository;
    protected PurchasePaymentDetailRepository $purchasePaymentDetailRepository;
    public function __construct(
        PurchaseOrderRepository $purchaseOrderRepository,
        PurchasePaymentRepository $purchasePaymentRepository,
        PurchasePaymentDetailRepository $purchasePaymentDetailRepository
    ) {
        $this->purchaseOrderRepository = $purchaseOrderRepository;
        $this->purchasePaymentRepository = $purchasePaymentRepository;
        $this->purchasePaymentDetailRepository = $purchasePaymentDetailRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     * @throws InvalidArgumentException
     */
    public function __invoke(array $request): array
    {
        $request['payment_number'] = NumberingHelper::generate('purchase_payments', 'PP/YY/MM/XXXX');
        $purchaseOrdersRequest = Arr::flatten(Arr::only($request, 'payments'), 1);
        return DB::transaction(function () use ($request, $purchaseOrdersRequest) {
            $purchasePayment = $this->purchasePaymentRepository->store(Arr::except($request, 'payments'));
            foreach ($purchaseOrdersRequest as $purchaseOrderRequest) {
                $this->storePaymentDetail($purchasePayment, $purchaseOrderRequest);
                $purchaseOrder = $this->getPurchaseOrder($purchaseOrderRequest['purchase_order_id']);
                $this->updatePurchaseOrder($purchaseOrder, $purchaseOrderRequest['amount']);
            }

            return $this->purchasePaymentRepository
                ->with(['paymentDetails'])
                ->show(['id' => $purchasePayment->id])
                ->toArray();
        });
    }

    /**
     *
     * @param PurchasePayment $payment
     * @param array $paymentDetailRequest
     * @return PurchasePModelaymentDetail
     */
    protected function storePaymentDetail(
        PurchasePayment $payment,
        array $paymentDetailRequest
    ): Model {
        $paymentDetailRequest['purchase_payment_id'] = $payment->id;
        return $this->purchasePaymentDetailRepository->store($paymentDetailRequest);
    }

    /**
     *
     * @param int $purchaseOrderId
     * @return Model
     */
    protected function getPurchaseOrder(int $purchaseOrderId): Model
    {
        return $this->purchaseOrderRepository
            ->throw()
            ->show([
                'id' => $purchaseOrderId,
                'status' => [ProgressStatus::PARTIALLY_RECEIVED->value, ProgressStatus::RECEIVED->value]
            ]);
    }

    /**
     *
     * @param PurchaseOrder $purchaseOrder
     * @param int $paymentAmount
     * @return void
     * @throws MassAssignmentException
     */
    protected function updatePurchaseOrder(PurchaseOrder $purchaseOrder, int $paymentAmount): void
    {
        $status = $purchaseOrder->status;
        $totalPaid = $purchaseOrder->paid + $paymentAmount;
        $totalOutstanding = $purchaseOrder->outstanding - $paymentAmount;
        if (
            $purchaseOrder->status === ProgressStatus::RECEIVED->value &&
            $totalOutstanding <= 0
        ) {
            $status = ProgressStatus::CLOSED->value;
        }
        $purchaseOrder->update([
            'paid' => $totalPaid,
            'outstanding' => $totalOutstanding,
            'status' => $status,
        ]);
    }
}
