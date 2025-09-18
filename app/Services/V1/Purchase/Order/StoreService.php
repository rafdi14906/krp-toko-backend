<?php

namespace App\Services\V1\Purchase\Order;

use App\Enums\PurchaseOrder\ProgressStatus;
use App\Helpers\NumberingHelper;
use App\Repositories\V1\ContactRepository;
use App\Repositories\V1\PriceRepository;
use App\Repositories\V1\PurchaseOrderRepository;
use App\Repositories\V1\SupplierRepository;
use App\Repositories\V1\TaxPolicyRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StoreService
{
    protected ContactRepository $contactRepository;
    protected PriceRepository $priceRepository;
    protected PurchaseOrderRepository $purchaseOrderRepository;
    protected TaxPolicyRepository $taxPolicyRepository;
    protected SupplierRepository $supplierRepository;
    public function __construct(
        ContactRepository $contactRepository,
        PriceRepository $priceRepository,
        PurchaseOrderRepository $purchaseOrderRepository,
        TaxPolicyRepository $taxPolicyRepository,
        SupplierRepository $supplierRepository
    )
    {
        $this->contactRepository = $contactRepository;
        $this->priceRepository = $priceRepository;
        $this->purchaseOrderRepository = $purchaseOrderRepository;
        $this->taxPolicyRepository = $taxPolicyRepository;
        $this->supplierRepository = $supplierRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     * @throws HttpException
     */
    public function __invoke(array $request): array
    {
        $purchaseOrderRequest = Arr::except($request, 'purchase_order_items');
        $purchaseOrderItemsRequest = Arr::flatten(Arr::only($request, 'purchase_order_items'), 1);
        $supplier = $this->getSupllier($purchaseOrderRequest['supplier_id']);
        $taxPolicies = $this->getTaxPolicy();
        $masterPpn = (int) ($taxPolicies->where('name', 'ppn')->first()->value ?? 0);
        $total = 0;
        foreach ($purchaseOrderItemsRequest as $key => $purchaseOrderItemRequest) {
            $itemPrice = $this->getPrice($purchaseOrderItemRequest['item_id']);
            $price = $costPerUnit = (int) $itemPrice->cost_price;
            $cost = $costPerUnit * $purchaseOrderItemRequest['quantity'];
            $purchaseOrderItemsRequest[$key]['price'] = $price;
            $purchaseOrderItemsRequest[$key]['cost_per_unit'] = $costPerUnit;
            $purchaseOrderItemsRequest[$key]['total'] = $cost;
            $total += $cost;
        }
        $ppnPercentage = $supplier->using_tax ? $masterPpn : 0;
        $ppnValue = ($ppnPercentage / 100) * $total;
        $grandTotal = $total + $ppnValue;
        $purchaseOrderRequest['total'] = $total;
        $purchaseOrderRequest['ppn_percentage'] = $ppnPercentage;
        $purchaseOrderRequest['ppn_value'] = $ppnValue;
        $purchaseOrderRequest['grand_total'] = $grandTotal;
        $purchaseOrderRequest['outstanding'] = 0;
        return DB::transaction(function () use ($purchaseOrderRequest, $purchaseOrderItemsRequest) {
            $purchaseOrderRequest['order_number'] = NumberingHelper::generate('purchase_orders', 'PO/YY/MM/XXXX');
            $purchaseOrderRequest['status'] = ProgressStatus::DRAFT->value;
            $purchaseOrder = $this->purchaseOrderRepository->store($purchaseOrderRequest);
            $purchaseOrder->purchaseOrderItems()->createMany($purchaseOrderItemsRequest);

            return $this->purchaseOrderRepository
                ->with(['purchaseOrderItems'])
                ->show(['id' => $purchaseOrder->id])
                ->toArray();
        });
    }

    /**
     *
     * @param int $itemId
     * @return Model
     * @throws HttpException
     */
    protected function getPrice(int $itemId): Model
    {
        $price = $this->priceRepository->show(['item_id' => $itemId]);
        if (!$price) {
            throw new HttpException(422, 'Price not yet determined');
        }
        return $price;
    }

    /**
     *
     * @param int $supplierId
     * @return Model
     */
    protected function getSupllier(int $supplierId): Model
    {
        return $this->contactRepository
            ->with(['detail'])
            ->throw()
            ->vendor(['id' => $supplierId]);
    }

    /**
     *
     * @return Collection
     */
    protected function getTaxPolicy(): Collection
    {
        return Cache::rememberForever('tax_policies', function () {
            return $this->taxPolicyRepository->all();
        });
    }
}