<?php

namespace App\Services\V1\Supplier;

use App\Repositories\V1\SupplierRepository;
use Illuminate\Support\Arr;

class IndexService
{
    protected SupplierRepository $supplierRepository;
    public function __construct(SupplierRepository $supplierRepository)
    {
        $this->supplierRepository = $supplierRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    public function __invoke(array $request): array
    {
        $hasOutstandingPO = null;
        if (isset($request['has_outstanding_po']) && $request['has_outstanding_po'] === true) {
            $hasOutstandingPO = true;
        } elseif (isset($request['has_outstanding_po']) && $request['has_outstanding_po'] === false) {
            $hasOutstandingPO = false;
        }
        if (isset($request['length'])) {
            $data = $this->paginate(Arr::except($request, ['length', 'has_outstanding_po']), $hasOutstandingPO, $request['length']);
        } else {
            $data = $this->all(Arr::except($request, ['has_outstanding_po']), $hasOutstandingPO);
        }
        return $data;
    }

    /**
     *
     * @param array $request
     * @param bool|null $hasOutstandingPO
     * @return array
     */
    protected function all(array $request, bool|null $hasOutstandingPO): array
    {
        if ($hasOutstandingPO === true) {
            return $this->supplierRepository
                ->with(['contact'])
                ->suppliersHasOutstandingPO($request)
                ->toArray();
        }
        return $this->supplierRepository
            ->with(['contact'])
            ->all($request)
            ->toArray();
    }

    /**
     *
     * @param array $request
     * @param bool|null $hasOutstandingPO
     * @param int $length
     * @return array
     */
    protected function paginate(array $request, bool|null $hasOutstandingPO, int $length = 10): array
    {
        if ($hasOutstandingPO === true) {
            $data = $this->supplierRepository
                ->with(['contact'])
                ->paginate($length)
                ->suppliersHasOutstandingPO($request);
        } else {
            $data = $this->supplierRepository
                ->with(['contact'])
                ->paginate($length)
                ->all($request);
        }
        $totalData = $data->total();
        return [
            'suppliers' => $data->suppliers(),
            'meta' => [
                'total' => $totalData,
                'from' => ($request['page'] * $request['length'] - $request['length']) + 1,
                'to' => ($request['page'] * $request['length']) > $totalData ? $totalData : $request['page'] * $request['length'],
                'current_page' => (int) $request['page'],
                'last_page' => (int) ceil($totalData / $request['length']),
                'per_page' => (int) $request['page'],
            ],
        ];
    }
}