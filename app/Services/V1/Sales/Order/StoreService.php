<?php

namespace App\Services\V1\Sales\Order;

use App\Enums\Master\DiscountType;
use App\Enums\SalesOrder\ProgressStatus;
use App\Helpers\NumberingHelper;
use App\Repositories\V1\ContactRepository;
use App\Repositories\V1\PriceRepository;
use App\Repositories\V1\SalesOrderRepository;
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

    /**
     * Handle create sales order with detailed calculation (discount, PPN, PPh).
     *
     * @param array $request
     * @return array
     * @throws HttpException
     */
    public function __invoke(array $request): array
    {
        // separate header & items
        $salesOrderRequest = Arr::except($request, 'sales_order_items');
        // keep structure as array of items
        $salesOrderItemsRequest = Arr::flatten(Arr::only($request, 'sales_order_items'), 1);

        // normalize flag
        $priceIncTax = (bool) ($salesOrderRequest['price_inc_tax'] ?? false);

        // totals
        $subtotal = 0.0;
        $totalPpn = 0.0;
        $totalPph = 0.0;

        // prepare transformed items for DB insert
        $itemsToInsert = [];

        foreach ($salesOrderItemsRequest as $key => $salesOrderItemRequest) {
            // required fields assumed validated by FormRequest
            $itemId = (int) ($salesOrderItemRequest['item_id'] ?? 0);
            $taxId = isset($salesOrderItemRequest['tax_id']) ? (int) $salesOrderItemRequest['tax_id'] : null;
            $qty = isset($salesOrderItemRequest['quantity']) ? (float) $salesOrderItemRequest['quantity'] : 1.0;
            $priceInput = isset($salesOrderItemRequest['price']) ? (float) $salesOrderItemRequest['price'] : 0.0; // per unit input
            $discountTypeRaw = $salesOrderItemRequest['discount_type'] ?? null;
            $discountValue = isset($salesOrderItemRequest['discount_value']) ? (float) $salesOrderItemRequest['discount_value'] : 0.0;

            // determine tax policy (nullable)
            $masterTax = $taxId ? $this->getTax($taxId) : null;
            $taxRate = 0.0;
            $taxType = 'NONE';
            if ($masterTax) {
                $taxRate = is_numeric($masterTax->value) ? (float) $masterTax->value : (float) preg_replace('/[^0-9\.]/', '', (string) $masterTax->value);
                $nameLower = strtolower($masterTax->name ?? '');
                if (str_contains($nameLower, 'ppn')) {
                    $taxType = 'PPN';
                } elseif (str_contains($nameLower, 'pph') || str_contains($nameLower, 'withholding')) {
                    $taxType = 'PPH';
                } else {
                    // fallback: if numeric rate and name not explicit, assume PPN
                    if ($taxRate > 0) {
                        $taxType = 'PPN';
                    }
                }
            }

            /**
             * STEP 1: determine unit net price (price before PPN)
             * - If taxType is PPN AND priceIncTax true => extract net from inclusive price
             * - Otherwise unitNet = priceInput
             */
            if ($taxType === 'PPN' && $priceIncTax && $taxRate > 0) {
                $den = 1 + ($taxRate / 100.0);
                $unitNet = $this->round2($priceInput / $den);
            } else {
                $unitNet = $this->round2($priceInput);
            }

            /**
             * STEP 2: compute discount per unit (applied to unitNet)
             */
            try {
                $discountTypeEnum = DiscountType::tryFrom($discountTypeRaw);
            } catch (\Throwable $e) {
                $discountTypeEnum = null;
            }

            $discountPerUnit = 0.0;
            if ($discountTypeEnum && $discountTypeEnum->value === DiscountType::PERCENTAGE->value) {
                $discountPerUnit = $this->round2($unitNet * ($discountValue / 100.0));
            } elseif ($discountTypeEnum && $discountTypeEnum->value === DiscountType::FIXED->value) {
                $discountPerUnit = $this->round2($discountValue);
            }

            // clamp discount not exceed unitNet
            if ($discountPerUnit > $unitNet) {
                $discountPerUnit = $unitNet;
            }

            $unitAfterDiscount = $this->round2($unitNet - $discountPerUnit);
            $lineDiscountTotal = $this->round2($discountPerUnit * $qty);

            /**
             * STEP 3: compute tax per unit based on unitAfterDiscount
             * - PPN -> add to total
             * - PPH -> withholding (subtract from total), but store positive value in DB
             */
            $taxPerUnit = 0.0;
            if ($taxType === 'PPN' && $taxRate > 0) {
                $taxPerUnit = $this->round2($unitAfterDiscount * ($taxRate / 100.0));
            } elseif ($taxType === 'PPH' && $taxRate > 0) {
                $taxPerUnit = $this->round2($unitAfterDiscount * ($taxRate / 100.0));
            }

            $lineNet = $this->round2($unitAfterDiscount * $qty);
            $lineTax = $this->round2($taxPerUnit * $qty);

            if ($taxType === 'PPN') {
                $lineTotal = $this->round2($lineNet + $lineTax);
            } elseif ($taxType === 'PPH') {
                $lineTotal = $this->round2($lineNet - $lineTax);
            } else {
                $lineTotal = $lineNet;
            }

            // aggregate totals
            $subtotal += $lineNet;
            if ($taxType === 'PPN') {
                $totalPpn += $lineTax;
            } elseif ($taxType === 'PPH') {
                $totalPph += $lineTax;
            }

            $pricePerUnit = $lineTotal / $qty;

            // prepare item row for DB insert (match sales_order_items_table)
            $itemsToInsert[] = [
                'item_id' => $itemId,
                'tax_id' => $taxId,
                'quantity' => $qty,
                'price' => $this->round2($priceInput),            // input price per unit
                'discount' => $this->round2($lineDiscountTotal),  // total discount for the line
                'tax' => $this->round2($lineTax),                 // stored as positive value
                'price_per_unit' => $this->round2($pricePerUnit),
                'total' => $this->round2($lineTotal),             // final line total to be summed in order
                // optional: add readable debug fields if needed
                'meta' => json_encode([
                    'unit_net' => $unitNet,
                    'discount_per_unit' => $discountPerUnit,
                    'unit_after_discount' => $unitAfterDiscount,
                    'tax_per_unit' => $taxPerUnit,
                    'tax_type' => $taxType,
                    'tax_rate' => $taxRate,
                ]),
            ];
        }
        // dd($itemsToInsert);

        // compute grand total: subtotal + ppn - pph
        $grandTotal = $this->round2($subtotal + $totalPpn - $totalPph);

        // persist transactionally
        return DB::transaction(function () use ($salesOrderRequest, $itemsToInsert, $subtotal, $totalPpn, $totalPph, $grandTotal) {
            // prepare header fields (adjust columns on your sales_orders table)
            $salesOrderRequest['order_number'] = NumberingHelper::generate('sales_orders', 'PO/YY/MM/XXXX');
            // $salesOrderRequest['status'] = ProgressStatus::DRAFT->value;
            $salesOrderRequest['subtotal'] = $this->round2($subtotal);
            $salesOrderRequest['total_ppn'] = $this->round2($totalPpn);
            $salesOrderRequest['total_pph'] = $this->round2($totalPph);
            $salesOrderRequest['grand_total'] = $this->round2($grandTotal);
            $salesOrderRequest['outstanding'] = $this->round2($grandTotal);
            dd($salesOrderRequest, $itemsToInsert);

            // store header via repository
            $salesOrder = $this->salesOrderRepository->store($salesOrderRequest);

            // insert items
            // if repository returns Eloquent model with relation salesOrderItems()
            if (method_exists($salesOrder, 'salesOrderItems')) {
                $salesOrder->salesOrderItems()->createMany($itemsToInsert);
            } else {
                // fallback: try repository to create items if available
                foreach ($itemsToInsert as $itemRow) {
                    $itemRow['sales_order_id'] = $salesOrder->id;
                    // direct model insertion - adjust model namespace if needed
                    \DB::table('sales_order_items')->insert($itemRow);
                }
            }

            // reload and return as array (with items)
            $salesOrder = $this->salesOrderRepository
                ->with(['salesOrderItems'])
                ->show(['id' => $salesOrder->id]);

            return $salesOrder->toArray();
        });
    }

    /**
     * Helper to get TaxPolicy model by id
     *
     * @param int $taxId
     * @return Model
     */
    protected function getTax(int $taxId): Model
    {
        return $this->taxPolicyRepository
            ->throw()
            ->show(['id' => $taxId]);
    }

    /**
     * Helper to get price/cost by item id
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
     * Helper to get supplier (vendor)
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
     * Cached tax policies
     *
     * @return Collection
     */
    protected function getTaxPolicy(): Collection
    {
        return Cache::rememberForever('tax_policies', function () {
            return $this->taxPolicyRepository->all();
        });
    }

    /**
     * Round helper - 2 decimals
     *
     * @param float $value
     * @return float
     */
    protected function round2(float $value): float
    {
        return (float) round($value, 2);
    }
}
