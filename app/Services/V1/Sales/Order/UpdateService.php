<?php

namespace App\Services\V1\Sales\Order;

use App\Repositories\V1\ContactRepository;
use App\Repositories\V1\PriceRepository;
use App\Repositories\V1\SalesOrderRepository;
use App\Repositories\V1\SupplierRepository;
use App\Repositories\V1\TaxPolicyRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class UpdateService
{
    protected ContactRepository $contactRepository;
    protected PriceRepository $priceRepository;
    protected SalesOrderRepository $salesOrderRepository;
    protected TaxPolicyRepository $taxPolicyRepository;
    protected SupplierRepository $supplierRepository;
    public function __construct(
        ContactRepository $contactRepository,
        PriceRepository $priceRepository,
        SalesOrderRepository $salesOrderRepository,
        TaxPolicyRepository $taxPolicyRepository,
        SupplierRepository $supplierRepository
    )
    {
        $this->contactRepository = $contactRepository;
        $this->priceRepository = $priceRepository;
        $this->salesOrderRepository = $salesOrderRepository;
        $this->taxPolicyRepository = $taxPolicyRepository;
        $this->supplierRepository = $supplierRepository;
    }

    public function __invoke(array $request, array $where): array
    {
        $salesOrderRequest = Arr::except($request, 'sales_order_items');
        $salesOrderItemsRequest = Arr::flatten(Arr::only($request, 'sales_order_items'), 1);
        $supplier = $this->getSupllier($salesOrderRequest['supplier_id']);
        $taxPolicies = $this->getTaxPolicy();
        $masterPpn = (int) ($taxPolicies->where('name', 'ppn')->first()->value ?? 0);
        $total = 0;
        foreach ($salesOrderItemsRequest as $key => $salesOrderItemRequest) {
            $itemPrice = $this->getPrice($salesOrderItemRequest['item_id']);
            $price = $costPerUnit = (int) $itemPrice->cost_price;
            $cost = $costPerUnit * $salesOrderItemRequest['quantity'];
            $salesOrderItemsRequest[$key]['price'] = $price;
            $salesOrderItemsRequest[$key]['cost_per_unit'] = $costPerUnit;
            $salesOrderItemsRequest[$key]['total'] = $cost;
            $total += $cost;
        }
        $ppnPercentage = $supplier->using_tax ? $masterPpn : 0;
        $ppnValue = ($ppnPercentage / 100) * $total;
        $grandTotal = $total + $ppnValue;
        $salesOrderRequest['total'] = $total;
        $salesOrderRequest['ppn_percentage'] = $ppnPercentage;
        $salesOrderRequest['ppn_value'] = $ppnValue;
        $salesOrderRequest['grand_total'] = $grandTotal;
        return DB::transaction(function () use ($salesOrderRequest, $salesOrderItemsRequest, $where) {
            $salesOrder = $this->salesOrderRepository->update($salesOrderRequest, $where);
            $salesOrder->salesOrderItems()->delete();
            $salesOrder->salesOrderItems()->createMany($salesOrderItemsRequest);

            return $this->salesOrderRepository
                ->with(['salesOrderItems'])
                ->show(['id' => $salesOrder->id])
                ->toArray();
        });
    }

    protected function getPrice(int $itemId)
    {
        $price = $this->priceRepository->show(['item_id' => $itemId]);
        if (!$price) {
            throw new HttpException(422, 'Price not yet determined');
        }
        return $price;
    }

    protected function getSupllier(int $supplierId)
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